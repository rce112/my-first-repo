from __future__ import annotations

import json
import os
import re
import urllib.error
import urllib.parse
import urllib.request
from abc import ABC, abstractmethod
from html import escape

from .fields import PageInput
from .planner import COMMON_DETAIL_IDS, PagePlan
from .prompts import GEMINI_SECTION_IDS, build_prompt_payload, prompt_text


class ProviderError(RuntimeError):
    pass


class ContentProvider(ABC):
    @abstractmethod
    def generate(self, page: PageInput, plan: PagePlan) -> dict:
        raise NotImplementedError


AUTO_TITLES = {
    "first_visit": "첫 방문 안내",
    "checklist": "방문 전 체크리스트",
    "route": "근처 동선 안내",
    "usecase": "목적별 이용 안내",
    "lineup": "스페셜 라인업",
    "no_bad_price": "투명한 정찰제",
    "care_pickup": "완벽 케어 시스템",
    "dispatch_speed": "빠른 출장 시스템",
}


def _section(title: str, body: str, section_id: str) -> dict:
    return {"id": section_id, "title": title, "body": body}


def generated_section_map(generated: dict) -> dict[str, dict]:
    sections = generated.get("sections") if isinstance(generated.get("sections"), list) else []
    by_id: dict[str, dict] = {}
    for section in sections:
        if not isinstance(section, dict):
            continue
        section_id = str(section.get("id") or "").strip()
        body = str(section.get("body") or "").strip()
        description = str(section.get("description") or "").strip()
        has_items = isinstance(section.get("items"), list) and bool(section.get("items"))
        if section_id in GEMINI_SECTION_IDS and (body or has_items or (section_id in COMMON_DETAIL_IDS and description)):
            by_id[section_id] = section
    return by_id


def dry_run_section(page: PageInput, section_id: str, item_target: int | None = None) -> dict:
    area_text = page.area or "지역"
    area = escape(page.area or "지역")
    landmark = escape(page.primary_landmark or page.area or "중심지")
    near = escape(page.primary_near or page.area or "인근 지역")
    title = AUTO_TITLES.get(section_id, section_id)

    if section_id == "first_visit":
        return _section(title, f"<ol><li>{area} 방문 전 희망 시간과 인원수를 먼저 정리합니다.</li><li>예산과 분위기를 알려주면 가능한 조건을 빠르게 맞춥니다.</li><li>출발 전 주대와 TC, 위치를 다시 확인합니다.</li></ol>", section_id)
    if section_id == "checklist":
        return _section(title, f"<ol><li>{area} 기준 주대와 TC를 먼저 확인합니다.</li><li>추가금 여부와 진행 조건을 상담 단계에서 정리합니다.</li><li>방문 전 위치, 인원, 시간대를 다시 맞춰 혼선을 줄입니다.</li></ol>", section_id)
    if section_id == "route":
        return _section(title, f"<ul><li>{area}: 중심 동선 기준으로 현재 위치와 도착 시간을 먼저 확인합니다.</li><li>{near}: 1차 후 이동이라면 대기와 이동 흐름을 함께 비교합니다.</li><li>{landmark}: 만남 장소를 기준으로 상담 조건을 빠르게 정리합니다.</li></ul>", section_id)
    if section_id == "usecase":
        return _section(title, f"<ul><li>혼술: {area} 혼술 문의는 예산과 분위기를 먼저 맞춥니다.</li><li>단체 모임: 인원수와 룸 가능 여부를 우선 확인합니다.</li><li>생일파티: 분위기와 동선을 함께 맞춰 조건을 정리합니다.</li></ul>", section_id)
    if section_id == "faq":
        return {
            "id": "faq",
            "title": "자주 묻는 질문",
            "items": [
                {
                    "question": "사이즈는 어떤가요?",
                    "answer": "당일 가능한 라인업 기준으로 취향과 분위기에 맞춰 안내합니다.",
                },
                {
                    "question": "몇 명 있나요?",
                    "answer": "시간대마다 달라져 문의 시점 기준으로 바로 확인해 드립니다.",
                },
            ],
        }

    count = 0 if item_target is None else max(0, min(3, int(item_target)))
    items = [
        {
            "label": f"요점{index}",
            "title": f"{title} 핵심 {index}",
            "body": f"{area} 조건을 기준으로 상담 흐름과 확인 포인트를 정리하는 예시 문장입니다.",
        }
        for index in range(1, count + 1)
    ]
    return {
        "id": section_id,
        "title": f"{area_text}호빠 {title}" if section_id in {"lineup", "no_bad_price"} else title,
        "description": f"{area} 문의 흐름을 기준으로 핵심 조건을 먼저 정리합니다.",
        "item_target": count,
        "items": items,
    }


def build_sections(page: PageInput, plan: PagePlan, generated: dict, allow_fallback: bool) -> dict:
    output = dict(generated or {})
    output.pop("seo", None)
    generated_by_id = generated_section_map(output)
    sections: list[dict] = []

    for variable in plan.variable_sections:
        section_id = variable.section_id
        section = dict(generated_by_id[section_id]) if section_id in generated_by_id else None
        if section is None:
            if not allow_fallback:
                continue
            section = dry_run_section(page, section_id, plan.section_item_targets.get(section_id))
        section["id"] = section_id
        section["title"] = str(section.get("title") or variable.title or AUTO_TITLES.get(section_id, section_id))
        if section_id in COMMON_DETAIL_IDS:
            section["item_target"] = plan.section_item_targets.get(section_id, 0)
        sections.append(section)

    faq = dict(generated_by_id["faq"]) if "faq" in generated_by_id else None
    if faq is None and allow_fallback:
        faq = dry_run_section(page, "faq")
    if faq is not None:
        faq["id"] = "faq"
        if str(faq.get("title") or "").strip().lower() == "faq":
            faq["title"] = "자주 묻는 질문"
        faq["title"] = str(faq.get("title") or "자주 묻는 질문")
        sections.append(faq)

    output["sections"] = sections
    return output


class DryRunProvider(ContentProvider):
    def generate(self, page: PageInput, plan: PagePlan) -> dict:
        return build_sections(page, plan, {"provider": "dry-run"}, allow_fallback=True)


class GeminiProvider(ContentProvider):
    def __init__(self, api_key: str | None = None, model: str | None = None, timeout: int = 60):
        self.api_key = api_key or os.getenv("GEMINI_API_KEY", "")
        self.model = model or os.getenv("GEMINI_MODEL", "gemini-2.5-flash")
        self.timeout = timeout
        if not self.api_key:
            raise ProviderError("GEMINI_API_KEY is required for provider=gemini")

    def generate(self, page: PageInput, plan: PagePlan) -> dict:
        payload = build_prompt_payload(page, plan)
        text = prompt_text(payload)
        endpoint = (
            "https://generativelanguage.googleapis.com/v1beta/models/"
            + urllib.parse.quote(self.model, safe="")
            + ":generateContent?key="
            + urllib.parse.quote(self.api_key, safe="")
        )
        body = {
            "contents": [{"parts": [{"text": text}]}],
            "generationConfig": {
                "temperature": 0.7,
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
            with urllib.request.urlopen(request, timeout=self.timeout) as response:
                response_data = json.loads(response.read().decode("utf-8"))
        except urllib.error.HTTPError as exc:
            detail = exc.read().decode("utf-8", errors="replace")
            raise ProviderError(f"Gemini HTTP {exc.code}: {detail}") from exc
        except urllib.error.URLError as exc:
            raise ProviderError(f"Gemini request failed: {exc}") from exc

        try:
            content = response_data["candidates"][0]["content"]["parts"][0]["text"]
        except (KeyError, IndexError, TypeError) as exc:
            raise ProviderError("Gemini response did not include generated text") from exc

        generated = parse_json_response(content) | {"provider": "gemini", "model": self.model}
        return build_sections(page, plan, generated, allow_fallback=False)


def parse_json_response(text: str) -> dict:
    stripped = text.strip()
    stripped = re.sub(r"^```(?:json)?\s*", "", stripped)
    stripped = re.sub(r"\s*```$", "", stripped)
    try:
        data = json.loads(stripped)
    except json.JSONDecodeError as exc:
        raise ProviderError(f"Provider returned invalid JSON: {exc}") from exc
    if not isinstance(data, dict):
        raise ProviderError("Provider JSON response must be an object")
    return data


def provider_from_name(name: str) -> ContentProvider:
    normalized = (name or "dry-run").strip().lower()
    if normalized in {"dry", "dry-run", "dryrun"}:
        return DryRunProvider()
    if normalized == "gemini":
        return GeminiProvider()
    raise ProviderError(f"Unknown provider: {name}")
