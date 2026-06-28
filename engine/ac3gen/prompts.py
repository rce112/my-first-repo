from __future__ import annotations

import json

from .fields import PageInput
from .planner import PagePlan


SECTION_GUIDE = {
    "intro": "검색 의도에 바로 답하는 짧은 도입문. 지역, 상권특성, 핵심 조건을 자연스럽게 포함.",
    "business": "영업 안내. 영업시간, 문의 전 확인점, 운영 기준을 안내.",
    "price": "가격 안내. 주대와 TC를 투명하게 설명하되 확정 표현은 피함.",
    "faq": "FAQ 4개. 초보 문의자가 실제로 물을 법한 질문과 답변.",
    "cta": "마무리 CTA. 과장 없이 문의 유도.",
    "links": "내부링크 숏코드 자리. 직접 문장 생성하지 말고 placeholder만 둠.",
    "first_visit": "처음방문 가이드. 문의 전 준비할 내용을 3~4단계로 정리.",
    "route": "인근지역 비교 동선. 입력된 인근지역을 기준으로 이동 흐름을 비교.",
    "shop_profile": "업소명 집중 소개. 업소명이 있을 때만 업소 조건과 특징 중심.",
    "usecase": "단체, 혼술, 생일파티 등 상황별 이용 안내. 렌더러에서 탭 디자인으로 표시.",
    "lineup": "초이스/라인업 안내. 필드값을 넘어선 허위 사실은 만들지 않음.",
    "checklist": "방문 전 체크리스트. 확인할 조건을 짧고 명확한 항목으로 정리.",
    "no_bad_price": "내상방지/정찰제 강조. 가게 전용.",
    "care_pickup": "케어와 픽업. 가게 전용.",
    "dispatch_speed": "신속이동과 이동지역. 출장 전용.",
}


def build_prompt_payload(page: PageInput, plan: PagePlan) -> dict:
    variable_sections = [section.section_id for section in plan.variable_sections]
    sections = ["business", "price", *variable_sections, "faq", "cta", "links"]
    return {
        "task": "지역 호빠 페이지용 고유 본문 생성",
        "rules": [
            "한국어로 작성한다.",
            "허위 사실, 확정 보장, 실제로 확인되지 않은 평점/후기/순위는 쓰지 않는다.",
            "입력 필드값을 최대한 자연스럽게 사용한다.",
            "같은 문장 구조를 반복하지 않는다.",
            "결과는 JSON만 반환한다.",
            "각 section body는 HTML 조각으로 작성한다. h2, class, style은 쓰지 말고 p, ul, ol 중심으로 사용한다.",
            "section 제목과 h3 디자인은 렌더러가 처리하므로 일반 섹션 body에는 h3를 만들지 않는다.",
            "intro section은 파이썬 로컬 풀에서 생성하므로 만들지 않는다.",
            "links section은 본문을 생성하지 말고 shortcode 값만 넣는다.",
        ],
        "output_schema": {
            "seo": {"title": "string", "description": "string", "h1": "string"},
            "sections": [
                {
                    "id": "business",
                    "title": "string",
                    "body": "html string",
                }
            ],
        },
        "page": {
            "slug": page.slug,
            "title": page.title,
            "area": page.area,
            "keyword": page.keyword,
            "mode": page.mode_key,
            "price": page.price_display,
            "tc": page.tc_display,
            "shop_name": page.shop_name,
            "address": page.address,
            "hours": page.hours,
            "shop_feature": page.shop_feature,
            "landmarks": page.landmarks,
            "near": page.near,
            "subregions": page.subregions,
            "commercial": page.commercial,
        },
        "plan": plan.to_dict(),
        "section_guides": {section_id: SECTION_GUIDE.get(section_id, "") for section_id in sections},
        "sections_to_generate": sections,
    }


def prompt_text(payload: dict) -> str:
    return (
        "아래 JSON 지시문에 맞춰 출력 스키마와 동일한 JSON만 반환하세요.\n"
        "마크다운 코드블록은 쓰지 마세요.\n\n"
        + json.dumps(payload, ensure_ascii=False, indent=2)
    )
