from __future__ import annotations

import json
from typing import Any

from .fields import PageInput
from .planner import PagePlan


GEMINI_SECTION_IDS = {
    "first_visit",
    "checklist",
    "route",
    "usecase",
    "lineup",
    "no_bad_price",
    "care_pickup",
    "dispatch_speed",
    "faq",
}

COMMON_DETAIL_IDS = {
    "lineup",
    "no_bad_price",
    "care_pickup",
    "dispatch_speed",
}


def mode_rules(page: PageInput) -> list[str]:
    if page.is_dispatch:
        return [
            "이 페이지는 고객을 직접 찾아가는 출장 서비스 홍보 카피다.",
            "매장 입장, 룸 방문, 업소 방문처럼 보이는 표현은 쓰지 않는다.",
        ]
    return [
        "이 페이지는 고객의 발걸음을 이끄는 매장 방문 홍보 카피다.",
    ]


def content_rules(page: PageInput) -> list[str]:
    return [
        "고객을 적극적으로 유치하는 자신감 있는 영업 관점으로 쓴다.",
        "업소명, 전화번호, 주소, 영업시간, 구체적인 주대와 TC 금액은 쓰지 않는다. 해당 정보는 PHP [ac3]가 출력한다.",
        "h2는 title_hint를 우선 참고해 8~24자 안팎의 짧은 명사구로 쓴다. page_context.keyword는 전체 h2 중 1~2개에만 자연스럽게 쓴다.",
        "page_context.area, keyword, region_group만으로 지역성을 살린다. 확신 없는 세부 지명은 만들지 말고 중심상권, 시내권, 인근 생활권처럼 쓴다.",
        "region_context의 subregions, landmarks, near, commercial_traits에 값이 있으면 본문과 FAQ에 자연스럽게 녹인다.",
        "설명형 섹션의 items[].label은 2~6자의 짧은 명사구로 쓴다.",
        "설명형 섹션의 items[].title은 h3 제목이다. 8~28자 안팎으로 쓰고 label과 같은 말을 반복하지 않는다.",
        "faq는 items 배열에 AI 생성 질문 1~2개만 작성한다. 고정 질문은 시스템이 따로 붙인다.",
        "faq items[].question은 14자 이내의 짧은 질문으로 쓴다.",
    ]


def output_rules(page: PageInput) -> list[str]:
    return [
        "JSON 객체만 반환한다. 마크다운 코드블록, 설명문, 주석은 쓰지 않는다.",
        "sections_to_generate에 포함된 섹션만 생성하고 section_prompts의 output_contract를 따른다.",
        "first_visit, checklist body는 <ol><li>...</li></ol> 형식만 사용한다.",
        "route, usecase body는 <ul><li>탭명: 설명문</li></ul> 형식만 사용한다.",
        "body 안에는 p, h3, div, article 같은 중첩 태그를 넣지 않는다.",
        "설명형 섹션은 body 대신 description과 items 배열을 작성하고, items[].body에는 HTML 태그를 넣지 않는다.",
    ]


def section_prompts_for(plan: PagePlan, sections: list[str]) -> list[dict[str, Any]]:
    output: list[dict[str, Any]] = []
    for section_id in sections:
        if section_id == "faq":
            output.append({
                "section_id": "faq",
                "layout": "faq",
                "prompt_id": "short_faq",
                "title_hint": "자주 묻는 질문",
                "focus": "고객이 문의 전 자주 궁금해할 질문을 짧게 만들고 답변은 부담 없이 상담으로 이어지게 쓴다. 가능하면 AI FAQ 중 1개는 지역 고유 정보나 방문 동선과 연결한다.",
                "required_points": ["사이즈", "인원", "초이스", "당일 가능 여부", "지역 기반 이동·방문 흐름 중 1~2개"],
                "avoid": "주대, TC, 주소, 영업시간은 고정 FAQ에서 처리하므로 쓰지 않는다. 제공되지 않은 지명은 만들지 않는다.",
                "item_target": 2,
                "output_contract": "items 배열만 작성한다. 각 item은 question, answer를 포함한다.",
            })
            continue
        prompt = dict(plan.section_prompt_plan.get(section_id, {}))
        if not prompt:
            prompt = {
                "section_id": section_id,
                "layout": "detail" if section_id in COMMON_DETAIL_IDS else "list",
                "prompt_id": section_id,
                "title_hint": "",
                "focus": "",
                "required_points": [],
                "avoid": "",
                "item_target": plan.section_item_targets.get(section_id, 0),
            }
        output.append(prompt)
    return output


def build_prompt_payload(page: PageInput, plan: PagePlan) -> dict:
    variable_sections = [section.section_id for section in plan.variable_sections]
    sections = [section_id for section_id in variable_sections if section_id in GEMINI_SECTION_IDS]
    if "faq" not in sections:
        sections.append("faq")
    content_rules_list = [*content_rules(page), *mode_rules(page)]
    output_rules_list = output_rules(page)
    content_profile = {key: value for key, value in plan.content_profile.items() if value}
    if content_profile:
        content_rules_list.append("writing_profile의 voice_instruction과 structure_instruction을 전체 문체에 자연스럽게 반영한다.")

    payload = {
        "task": "AC3 본문 섹션 생성",
        "page_context": {
            "area": page.area,
            "keyword": page.keyword,
            "service_type": page.mode_key,
            "region_group": page.region_group,
            "has_shop_name": page.has_shop_name,
        },
        "region_context": page.region_context,
        "content_rules": content_rules_list,
        "output_rules": output_rules_list,
        "sections_to_generate": sections,
        "section_prompts": section_prompts_for(plan, sections),
        "output_schema": {
            "sections": [
                {
                    "id": "sections_to_generate 중 하나",
                    "title": "h2 제목",
                    "body": "list/tab 전용",
                    "description": "detail 전용 요약문",
                    "items": [
                        {
                            "label": "detail 라벨",
                            "title": "detail h3",
                            "body": "detail 본문",
                            "question": "faq 질문",
                            "answer": "faq 답변",
                        }
                    ],
                }
            ]
        },
        "php_ac3_sections": ["header", "intro", "final_cta"],
    }
    if content_profile:
        payload["writing_profile"] = content_profile
    return payload


def prompt_text(payload: dict) -> str:
    return (
        "아래 JSON 지시문에 맞춰 출력 스키마와 동일한 JSON만 반환하세요.\n"
        "마크다운 코드블록, 설명문, 주석은 쓰지 마세요.\n\n"
        + json.dumps(payload, ensure_ascii=False, indent=2)
    )
