from __future__ import annotations

import json
import os
import re
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path
from typing import Any

from .fields import PageInput, clean_text


REGION_ARRAY_FIELDS = ("subregions", "landmarks", "near", "commercial_traits")


class RegionContextError(RuntimeError):
    pass


def context_key(page: PageInput) -> str:
    return clean_text(page.area) or clean_text(page.keyword) or clean_text(page.slug)


def empty_region_context(page: PageInput) -> dict[str, Any]:
    return {
        "keyword": page.keyword,
        "area": clean_text(page.area),
        "region_group": clean_text(page.region_group),
        "subregions": [],
        "landmarks": [],
        "near": [],
        "commercial_traits": [],
    }


def normalize_array(value: Any) -> list[str]:
    if isinstance(value, list):
        values = value
    else:
        values = str(value or "").replace("\r\n", "\n").replace("\r", "\n").split("\n")
    output: list[str] = []
    for raw in values:
        item = clean_text(raw)
        if item and item not in output:
            output.append(item)
    return output[:6]


def normalize_region_context(page: PageInput, raw: dict[str, Any] | None) -> dict[str, Any]:
    context = empty_region_context(page)
    if isinstance(raw, dict):
        context["keyword"] = clean_text(raw.get("keyword")) or context["keyword"]
        context["area"] = clean_text(raw.get("area")) or context["area"]
        context["region_group"] = clean_text(raw.get("region_group")) or context["region_group"]
        for field in REGION_ARRAY_FIELDS:
            context[field] = normalize_array(raw.get(field))
    return context


def load_region_context(path: Path) -> dict[str, Any]:
    if not path.exists():
        return {}
    try:
        data = json.loads(path.read_text(encoding="utf-8"))
    except json.JSONDecodeError as exc:
        raise RegionContextError(f"Invalid region context JSON: {path}") from exc
    return data if isinstance(data, dict) else {}


def write_region_context(path: Path, data: dict[str, Any]) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")


def region_context_is_empty(context: dict[str, Any]) -> bool:
    return not any(context.get(field) for field in REGION_ARRAY_FIELDS)


def request_gemini_region_context(page: PageInput) -> dict[str, Any]:
    api_key = os.getenv("GEMINI_API_KEY", "")
    model = os.getenv("GEMINI_MODEL", "gemini-2.5-flash")
    if not api_key:
        raise RegionContextError("GEMINI_API_KEY is required for region context generation")

    prompt = {
        "task": "지역 문맥 JSON 생성",
        "page": {
            "keyword": page.keyword,
            "area": clean_text(page.area),
            "region_group": clean_text(page.region_group),
        },
        "rules": [
            "확실하게 알려진 지역 정보만 쓴다. 애매하면 빈 배열로 둔다.",
            "near는 실제 왕래나 이동이 자연스러운 인근 지역만 쓴다.",
            "commercial_traits는 상권/방문 흐름 특징을 짧은 명사구로 쓴다.",
            "성인업소 사실, 가격, 주소, 전화번호는 쓰지 않는다.",
            "각 배열은 최대 6개까지만 작성한다.",
        ],
        "schema": {
            "keyword": "검색 키워드",
            "area": "지역명",
            "region_group": "상위지역",
            "subregions": ["하위지역"],
            "landmarks": ["대표 랜드마크"],
            "near": ["왕래가 자연스러운 인근지역"],
            "commercial_traits": ["상권특성"],
        },
    }
    endpoint = (
        "https://generativelanguage.googleapis.com/v1beta/models/"
        + urllib.parse.quote(model, safe="")
        + ":generateContent?key="
        + urllib.parse.quote(api_key, safe="")
    )
    body = {
        "contents": [{"parts": [{"text": json.dumps(prompt, ensure_ascii=False, indent=2)}]}],
        "generationConfig": {
            "temperature": 0.2,
            "responseMimeType": "application/json",
        },
    }
    request = urllib.request.Request(
        endpoint,
        data=json.dumps(body, ensure_ascii=False).encode("utf-8"),
        headers={"Content-Type": "application/json"},
        method="POST",
    )
    try:
        with urllib.request.urlopen(request, timeout=45) as response:
            response_data = json.loads(response.read().decode("utf-8"))
    except urllib.error.HTTPError as exc:
        detail = exc.read().decode("utf-8", errors="replace")
        raise RegionContextError(f"Gemini region context HTTP {exc.code}: {detail}") from exc
    except urllib.error.URLError as exc:
        raise RegionContextError(f"Gemini region context request failed: {exc}") from exc

    try:
        content = response_data["candidates"][0]["content"]["parts"][0]["text"]
    except (KeyError, IndexError, TypeError) as exc:
        raise RegionContextError("Gemini region context response did not include text") from exc

    stripped = re.sub(r"^```(?:json)?\s*", "", content.strip())
    stripped = re.sub(r"\s*```$", "", stripped)
    try:
        data = json.loads(stripped)
    except json.JSONDecodeError as exc:
        raise RegionContextError(f"Gemini region context returned invalid JSON: {exc}") from exc
    if not isinstance(data, dict):
        raise RegionContextError("Gemini region context JSON must be an object")
    return data


def ensure_region_context(page: PageInput, path: Path, provider_name: str) -> tuple[dict[str, Any], str]:
    cache = load_region_context(path)
    key = context_key(page)
    existing = cache.get(key) if isinstance(cache.get(key), dict) else None
    context = normalize_region_context(page, existing)
    status = "cached" if existing else "created"

    if region_context_is_empty(context) and provider_name.strip().lower() == "gemini":
        generated = request_gemini_region_context(page)
        context = normalize_region_context(page, generated)
        status = "generated"

    if cache.get(key) != context:
        cache[key] = context
        write_region_context(path, cache)
    return context, status
