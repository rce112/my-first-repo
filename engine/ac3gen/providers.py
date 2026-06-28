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
from .intro import build_intro
from .planner import PagePlan
from .prompts import build_prompt_payload, prompt_text
from .sentence_pools import auto_body_for_section


class ProviderError(RuntimeError):
    pass


class ContentProvider(ABC):
    @abstractmethod
    def generate(self, page: PageInput, plan: PagePlan) -> dict:
        raise NotImplementedError


def _section(title: str, body: str, section_id: str) -> dict:
    return {"id": section_id, "title": title, "body": body}


def sentence(text: str, fallback: str = "") -> str:
    cleaned = str(text or fallback or "").strip()
    if not cleaned:
        return ""
    if cleaned[-1] in ".!?。？！":
        return cleaned
    return cleaned + "입니다."


def apply_python_intro(page: PageInput, generated: dict) -> dict:
    intro = build_intro(page)
    output = dict(generated or {})
    sections = output.get("sections") if isinstance(output.get("sections"), list) else []
    sections = [
        section
        for section in sections
        if not (isinstance(section, dict) and str(section.get("id") or "") == "intro")
    ]
    output["seo"] = intro["seo"]
    output["brand_icon"] = intro.get("brand_icon", "")
    output["sections"] = [intro["section"], *sections]
    return output


class DryRunProvider(ContentProvider):
    def generate(self, page: PageInput, plan: PagePlan) -> dict:
        feature = escape(page.shop_feature or "방문 전 조건을 먼저 확인하는 운영")
        price = escape(page.price_display)
        tc = escape(page.tc_display)

        sections = [
            _section(
                "영업 안내",
                f"<ul><li>영업시간: {escape(page.hours or '방문 전 상담 확인')}</li><li>{feature}</li><li>문의 시 인원수와 희망 시간대를 먼저 확인합니다.</li></ul>",
                "business",
            ),
            _section(
                "가격 안내",
                "<table><tbody>"
                f"<tr><th>기본 주대</th><td>{price}</td><td>주대는 실제 방문조건에 따라 달라질 수 있습니다.</td></tr>"
                f"<tr><th>TC</th><td>{tc}</td><td>진행 전 기준 인원과 시간을 다시 확인합니다.</td></tr>"
                f"<tr><th>진행 기준</th><td>{'출장 기준' if page.is_dispatch else '방문 기준'}</td><td>방문 목적과 동선에 맞춰 안내합니다.</td></tr>"
                "<tr><th>추가 확인</th><td>상담 기준</td><td>인원, 시간, 동선에 따라 최종 조건을 안내합니다.</td></tr>"
                "</tbody></table>",
                "price",
            ),
        ]

        for variable in plan.variable_sections:
            sections.append(self._variable_section(page, variable.section_id))

        sections.extend(
            [
                _section(
                    "자주 묻는 질문",
                    f"<ul><li>{escape(page.area)} 처음 문의도 가능한가요? 인원과 예산을 알려주시면 순서대로 안내합니다.</li><li>주대와 TC는 방문 전 다시 확인합니다.</li></ul>",
                    "faq",
                ),
                _section(
                    "문의 안내",
                    auto_body_for_section(page, "cta")
                    or f"<p>{escape(page.area)} 조건을 비교 중이라면 현재 위치, 희망 시간, 인원수를 먼저 알려주세요.</p>",
                    "cta",
                ),
                _section("관련 지역", "[ac3_link]", "links"),
            ]
        )

        return apply_python_intro(page, {"sections": sections, "provider": "dry-run"})

    def _variable_section(self, page: PageInput, section_id: str) -> dict:
        auto_body = auto_body_for_section(page, section_id)
        auto_titles = {
            "first_visit": "처음방문 가이드",
            "route": "인근지역 비교 동선",
            "shop_profile": "업소명 집중 소개",
            "usecase": "상황별 이용 안내",
            "lineup": "초이스와 라인업 안내",
            "checklist": "방문 전 체크리스트",
            "no_bad_price": "내상방지와 정찰제",
            "care_pickup": "케어와 픽업",
            "dispatch_speed": "신속이동과 이동지역",
        }
        if auto_body:
            return _section(auto_titles.get(section_id, section_id), auto_body, section_id)

        area = escape(page.area)
        landmark = escape(page.primary_landmark or page.area)
        near = escape(page.primary_near or page.area)
        shop = escape(page.shop_name or "추천 업소")
        feature = escape(page.shop_feature or "방문 전 조건 확인")
        commercial = escape(page.commercial_text or f"{page.area} 상권 흐름")

        if section_id == "first_visit":
            return _section("처음방문 가이드", f"<ol><li>{area} 방문 전 희망 시간과 인원수를 정리합니다.</li><li>{commercial}</li><li>출발 전 주대와 TC를 다시 확인합니다.</li></ol>", section_id)
        if section_id == "route":
            return _section("인근지역 비교 동선", f"<p>{landmark} 기준으로 찾는 분들은 {near} 동선까지 함께 비교하는 경우가 많습니다. 이동 시간을 줄이려면 출발 전 문의가 가장 효율적입니다.</p>", section_id)
        if section_id == "shop_profile":
            return _section("업소명 집중 소개", f"<p>{shop}은 {feature} 쪽을 중요하게 보는 분께 맞춰 안내합니다. 방문 전 위치와 이용 조건을 먼저 확인하세요.</p>", section_id)
        if section_id == "usecase":
            return _section("상황별 이용 안내", f"<ul><li>혼술 문의는 예산과 분위기를 먼저 맞춥니다.</li><li>단체나 생일파티는 룸 가능 여부를 먼저 확인합니다.</li><li>{area} 1차 후 이동 동선도 함께 봅니다.</li></ul>", section_id)
        if section_id == "lineup":
            return _section("초이스와 라인업 안내", f"<p>초이스는 당일 상황에 따라 달라질 수 있어 문의 시점의 가능 조건을 기준으로 안내합니다. {feature} 조건도 함께 확인합니다.</p>", section_id)
        if section_id == "checklist":
            return _section("방문 전 체크리스트", f"<ol><li>{area} 방문 전 희망 시간과 인원수를 정리합니다.</li><li>주대와 TC 기준을 먼저 확인합니다.</li><li>{commercial}</li></ol>", section_id)
        if section_id == "no_bad_price":
            return _section("내상방지와 정찰제", f"<p>{area}에서 바가지 걱정을 줄이려면 방문 전 주대와 TC 기준을 먼저 확인하는 것이 좋습니다. {commercial}</p>", section_id)
        if section_id == "care_pickup":
            return _section("케어와 픽업", f"<p>{landmark} 또는 {near} 인근에서 이동한다면 현재 위치를 기준으로 편한 동선을 먼저 안내합니다.</p>", section_id)
        if section_id == "dispatch_speed":
            return _section("신속이동과 이동지역", f"<p>{area} 출장 문의는 현재 위치와 시작 시간을 기준으로 가능 지역과 예상 도착 흐름을 확인합니다.</p>", section_id)
        return _section(section_id, f"<p>{area} 조건을 기준으로 안내합니다.</p>", section_id)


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
        return apply_python_intro(page, generated)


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
