from __future__ import annotations

import hashlib
import json
from dataclasses import dataclass, asdict, field

from .fields import PageInput


@dataclass(frozen=True)
class SectionCandidate:
    section_id: str
    slot: str
    title: str
    layout: str
    mode: str = "all"
    requires_shop_name: bool = False


@dataclass
class PagePlan:
    fixed_sections: list[str]
    variable_sections: list[SectionCandidate]
    seed: str
    content_profile: dict[str, str] = field(default_factory=dict)
    section_angles: dict[str, str] = field(default_factory=dict)
    section_item_targets: dict[str, int] = field(default_factory=dict)
    section_prompt_plan: dict[str, dict] = field(default_factory=dict)

    def to_dict(self) -> dict:
        return {
            "fixed_sections": self.fixed_sections,
            "variable_sections": [asdict(section) for section in self.variable_sections],
            "seed": self.seed,
            "content_profile": self.content_profile,
            "section_angles": self.section_angles,
            "section_item_targets": self.section_item_targets,
            "section_prompt_plan": self.section_prompt_plan,
        }


FIXED_SECTIONS = ["ac3"]

VARIABLE_CANDIDATES = [
    SectionCandidate("first_visit", "A", "처음방문 가이드", "guide"),
    SectionCandidate("checklist", "A", "방문 전 체크리스트", "checklist"),
    SectionCandidate("route", "B", "인근지역 비교 동선", "comparison"),
    SectionCandidate("usecase", "B", "상황별 이용 안내", "tabs"),
    SectionCandidate("lineup", "B", "초이스와 라인업 안내", "cards"),
    SectionCandidate("no_bad_price", "B", "내상방지와 정찰제", "cards", mode="shop"),
    SectionCandidate("care_pickup", "C", "케어와 픽업", "steps", mode="shop"),
    SectionCandidate("dispatch_speed", "C", "신속이동과 이동지역", "steps", mode="dispatch"),
]

COMMON_DETAIL_IDS = {
    "lineup",
    "no_bad_price",
    "care_pickup",
    "dispatch_speed",
}

ITEM_TARGET_IDS = {"first_visit", "checklist", "route", "usecase"}

VOICE_PROFILES = [
    {
        "id": "direct_consult",
        "label": "직접 상담형",
        "instruction": "고객에게 바로 안내하듯 조건과 장점을 또렷하게 말한다.",
    },
    {
        "id": "fast_matcher",
        "label": "빠른 매칭형",
        "instruction": "대기 없이 빠르게 연결되는 기대감을 속도감 있게 보여준다.",
    },
    {
        "id": "premium_mood",
        "label": "프리미엄 무드형",
        "instruction": "고급스러운 분위기와 특별한 만족감을 세련되게 강조한다.",
    },
    {
        "id": "first_timer",
        "label": "첫방문 안심형",
        "instruction": "처음 문의하는 고객도 부담 없이 움직일 수 있게 편안하게 설명한다.",
    },
    {
        "id": "transparent_check",
        "label": "조건 확인형",
        "instruction": "가격, 시간, 초이스 흐름을 미리 확인하는 안정감을 중심에 둔다.",
    },
    {
        "id": "private_care",
        "label": "프라이빗 케어형",
        "instruction": "조용하고 신경 써주는 1:1 케어 느낌을 부드럽게 살린다.",
    },
    {
        "id": "night_mood",
        "label": "밤무드 감각형",
        "instruction": "지역의 밤 분위기와 기대감을 감각적인 표현으로 끌어올린다.",
    },
    {
        "id": "confident_pick",
        "label": "추천 확신형",
        "instruction": "선택 이유를 분명히 제시해 지금 문의할 명분을 만든다.",
    },
]

STRUCTURE_PROFILES = [
    {
        "id": "desire_solution",
        "label": "기대 후 확신",
        "instruction": "원하는 분위기를 먼저 보여주고 이용 결정으로 이어간다.",
    },
    {
        "id": "benefit_first",
        "label": "혜택 먼저 제시",
        "instruction": "얻게 될 편리함과 혜택을 먼저 말한 뒤 확인사항을 붙인다.",
    },
    {
        "id": "local_energy",
        "label": "지역 무드 강조",
        "instruction": "지역 분위기와 이용 기대감을 살려 자연스럽게 전개한다.",
    },
    {
        "id": "choice_expectation",
        "label": "초이스 기대감",
        "instruction": "초이스 만족감을 먼저 키우고 문의 행동으로 연결한다.",
    },
    {
        "id": "problem_clear",
        "label": "불안 해소형",
        "instruction": "헷갈리는 조건을 먼저 정리한 뒤 안심하고 문의하게 만든다.",
    },
    {
        "id": "situation_fit",
        "label": "상황 맞춤형",
        "instruction": "혼술, 모임, 파티처럼 상황에 맞는 선택 흐름으로 전개한다.",
    },
    {
        "id": "urgent_trust",
        "label": "빠른 확인형",
        "instruction": "지금 가능한지 빠르게 확인하고 신뢰감 있게 마무리한다.",
    },
]

SECTION_ANGLE_POOLS = {
    "first_visit": [
        "처음 문의하는 고객도 부담 없이 바로 움직이고 싶어지도록 기대감을 먼저 살린다.",
        "첫 방문의 망설임보다 특별한 시간을 누릴 수 있다는 설렘을 앞세운다.",
        "시간대, 인원수, 목적을 말하면 더 빠르고 매력적인 이용이 가능하다는 흐름으로 쓴다.",
    ],
    "checklist": [
        "출발 전 체크만으로 더 만족스러운 시간을 만들 수 있다는 장점을 강조한다.",
        "가격과 조건을 미리 맞추면 안심하고 즐길 수 있다는 매력을 보여준다.",
        "예산, 시간, 취향을 맞춰 고객에게 어울리는 흐름으로 이어지게 쓴다.",
    ],
    "route": [
        "인근 지역에서도 빠르게 방문할 수 있다는 접근성과 기대감을 강조한다.",
        "현재 위치에서 가까운 동선으로 더 편하게 즐길 수 있다는 장점을 보여준다.",
        "1차 후 이동, 숙소 이동, 상권 이동까지 자연스럽게 이어지는 이용 흐름을 강조한다.",
    ],
    "usecase": [
        "혼술, 단체, 생일파티, 1차 후 이동마다 누릴 수 있는 즐거움을 분명히 나눈다.",
        "고객 상황별로 어떤 분위기와 혜택을 기대할 수 있는지 보여준다.",
        "분위기, 인원, 예산에 따라 더 만족스러운 선택이 가능하다는 흐름으로 쓴다.",
    ],
    "lineup": [
        "당일 라인업과 초이스 기대감을 고객이 바로 느끼도록 쓴다.",
        "취향 매칭, 분위기, 서비스 만족감을 생동감 있게 살린다.",
        "지금 가능한 라인업을 확인하고 싶은 욕구를 자극한다.",
    ],
    "no_bad_price": [
        "투명한 조건 덕분에 더 편하게 즐길 수 있다는 장점을 자신 있게 말한다.",
        "비용 걱정 없이 분위기와 서비스에 집중할 수 있다는 기대감을 준다.",
        "방문 전 기준을 확인하면 만족도 높은 이용으로 이어진다는 흐름을 만든다.",
    ],
    "care_pickup": [
        "방문 전후 케어가 고객의 시간을 더 편하고 특별하게 만든다는 점을 강조한다.",
        "현재 위치에서 자연스럽게 방문까지 이어지는 편리함과 기대감을 연결한다.",
        "처음 방문하는 고객도 편하게 즐길 수 있다는 안심감과 설렘을 함께 준다.",
    ],
    "dispatch_speed": [
        "현재 위치에서 바로 호출할 수 있다는 속도감과 편리함을 강조한다.",
        "숙소, 호텔, 자택 같은 프라이빗 공간에서 편하게 즐기는 장점을 살린다.",
        "출장 가능 지역과 빠른 이동 흐름을 당장 부르고 싶게 표현한다.",
    ],
}

SECTION_PROMPT_POOLS = {
    "first_visit": {
        "all": [
            {
                "prompt_id": "first_call_order",
                "title_hint": "첫 방문 안내",
                "focus": "첫 문의자가 바로 움직이고 싶도록 쉬운 시작 흐름과 기대감을 함께 보여준다.",
                "required_points": ["희망 시간", "인원수", "방문 목적", "마지막 조건 확인"],
                "avoid": "업소명, 전화번호, 주소, 가격을 직접 쓰지 않는다.",
            },
            {
                "prompt_id": "first_visit_low_pressure",
                "title_hint": "첫 문의 안내",
                "focus": "처음 방문하는 사람도 부담 없이 특별한 시간을 기대하게 만드는 흐름으로 쓴다.",
                "required_points": ["예산 범위", "분위기", "초이스 가능 여부", "출발 전 재확인"],
                "avoid": "출장 호출이나 배차 문맥으로 쓰지 않는다.",
            },
        ],
    },
    "checklist": {
        "shop": [
            {
                "prompt_id": "shop_before_visit",
                "title_hint": "방문 전 체크리스트",
                "focus": "매장 방문 전 체크만으로 더 편하고 즐거운 시간을 만들 수 있다는 장점을 쓴다.",
                "required_points": ["주대와 TC 기준", "룸 가능 여부", "초이스 가능 인원", "시간대별 대기"],
                "avoid": "출장, 배차, 호출, 외부 공간 이용 표현을 쓰지 않는다.",
            },
            {
                "prompt_id": "shop_condition_check",
                "title_hint": "입장 전 체크리스트",
                "focus": "입장 전 조건을 맞추면 대기와 혼선 없이 더 만족스럽게 즐길 수 있다는 기대감을 준다.",
                "required_points": ["인원수", "희망 시간", "룸 컨디션", "최종 조건"],
                "avoid": "구체적인 주소와 전화번호를 쓰지 않는다.",
            },
        ],
        "dispatch": [
            {
                "prompt_id": "dispatch_before_call",
                "title_hint": "호출 전 체크리스트",
                "focus": "출장 호출 전에 위치와 조건만 맞추면 바로 편하게 이용할 수 있다는 장점을 쓴다.",
                "required_points": ["현재 위치", "이용 공간", "희망 시간", "이동 가능 여부"],
                "avoid": "매장 입장, 룸 방문, 업소 방문 표현을 쓰지 않는다.",
            }
        ],
    },
    "route": {
        "shop": [
            {
                "prompt_id": "shop_near_route",
                "title_hint": "근처 동선 안내",
                "focus": "지역 중심 동선과 인근 이동 흐름을 방문 기대감이 살아나게 보여준다.",
                "required_points": ["중심 상권", "인근 지역", "1차 후 이동", "대기 줄이는 확인 순서"],
                "avoid": "실제 존재 확인이 어려운 특정 업소명이나 주소를 만들지 않는다.",
            }
        ],
        "dispatch": [
            {
                "prompt_id": "dispatch_route",
                "title_hint": "이동 동선 안내",
                "focus": "현재 위치 기준으로 빠르게 호출할 수 있다는 편리함과 즉시성을 강조한다.",
                "required_points": ["현재 위치", "외곽 여부", "이동 시간", "가능 라인업"],
                "avoid": "매장 방문 동선처럼 쓰지 않는다.",
            }
        ],
    },
    "usecase": {
        "shop": [
            {
                "prompt_id": "shop_use_cases",
                "title_hint": "목적별 이용 안내",
                "focus": "혼술, 단체 모임, 생일파티마다 방문했을 때 누릴 분위기와 즐거움을 나눈다.",
                "required_points": ["혼술", "단체 모임", "생일파티", "분위기와 인원"],
                "avoid": "출장 호출이나 배차 문맥을 섞지 않는다.",
            }
        ],
        "dispatch": [
            {
                "prompt_id": "dispatch_use_cases",
                "title_hint": "호출 상황 안내",
                "focus": "가라오케, 파티룸, 숙소처럼 외부 공간에서도 편하고 프라이빗하게 즐길 수 있음을 강조한다.",
                "required_points": ["이용 공간", "인원수", "도착 예상", "프라이빗 상담"],
                "avoid": "매장 룸 입장 문맥을 섞지 않는다.",
            }
        ],
    },
    "lineup": {
        "all": [
            {
                "prompt_id": "lineup_today_choice",
                "title_hint": "스페셜 라인업",
                "focus": "당일 가능한 라인업을 확인하고 싶은 기대감과 초이스 욕구를 살린다.",
                "required_points": ["당일 라인업", "원하는 스타일", "초이스 가능 여부"],
                "avoid": "외모를 과도하게 단정하거나 보장한다고 쓰지 않는다.",
            },
            {
                "prompt_id": "lineup_match_flow",
                "title_hint": "라인업 체크",
                "focus": "취향에 맞는 라인업을 만날 수 있다는 기대감과 빠른 상담 욕구를 만든다.",
                "required_points": ["취향 확인", "대기 여부", "빠른 상담"],
                "avoid": "초이스 결과를 무조건 보장한다는 식의 단정 표현은 쓰지 않는다.",
            },
        ],
    },
    "no_bad_price": {
        "shop": [
            {
                "prompt_id": "shop_clear_price",
                "title_hint": "투명한 정찰제",
                "focus": "투명한 조건 덕분에 비용 걱정 없이 분위기와 서비스에 집중할 수 있음을 쓴다.",
                "required_points": ["주대 기준", "TC 기준", "추가금 확인", "예약 전 재확인"],
                "avoid": "구체적인 금액 숫자는 쓰지 않는다.",
            }
        ],
        "dispatch": [
            {
                "prompt_id": "dispatch_clear_tc",
                "title_hint": "투명한 TC 기준",
                "focus": "호출 전 TC와 이동 조건을 맞춰 프라이빗한 시간을 더 편하게 즐길 수 있음을 쓴다.",
                "required_points": ["TC 기준", "이동 조건", "외곽 여부", "최종 견적"],
                "avoid": "매장 주대 중심으로 쓰지 않는다.",
            }
        ],
    },
    "care_pickup": {
        "shop": [
            {
                "prompt_id": "shop_visit_care",
                "title_hint": "완벽 케어 시스템",
                "focus": "방문 전후 케어가 고객의 시간을 더 편하고 특별하게 만든다는 장점을 쓴다.",
                "required_points": ["방문 동선", "룸 컨디션", "입장 전 확인", "마무리 안내"],
                "avoid": "출장 배차처럼 보이는 표현을 쓰지 않는다.",
            }
        ],
    },
    "dispatch_speed": {
        "dispatch": [
            {
                "prompt_id": "dispatch_fast_move",
                "title_hint": "빠른 출장 시스템",
                "focus": "현재 위치와 이용 공간에 맞춰 빠르게 호출할 수 있다는 즉시성과 만족감을 강조한다.",
                "required_points": ["현재 위치", "이용 공간", "도착 예상", "가능 라인업"],
                "avoid": "매장 입장, 룸 대기 같은 표현을 쓰지 않는다.",
            }
        ],
    },
}

SECTION_ORDER = {
    "first_visit": 10,
    "checklist": 10,
    "route": 20,
    "usecase": 20,
    "no_bad_price": 60,
    "care_pickup": 60,
    "dispatch_speed": 60,
    "lineup": 60,
}


def stable_int(seed: str) -> int:
    digest = hashlib.sha256(seed.encode("utf-8")).hexdigest()
    return int(digest[:16], 16)


def stable_sort(items: list[SectionCandidate], seed: str) -> list[SectionCandidate]:
    return sorted(
        items,
        key=lambda item: stable_int(seed + ":" + item.section_id + ":" + item.slot),
    )


def stable_pick(items: list[dict[str, str]] | list[str], seed: str):
    if not items:
        return None
    return items[stable_int(seed) % len(items)]


def prompt_pool_for(page: PageInput, section_id: str) -> list[dict]:
    pools = SECTION_PROMPT_POOLS.get(section_id, {})
    mode_pool = pools.get(page.mode_key)
    if mode_pool:
        return mode_pool
    return pools.get("all", [])


def section_layout(section_id: str) -> str:
    if section_id in {"first_visit", "checklist"}:
        return "list"
    if section_id in {"route", "usecase"}:
        return "tabs"
    return "detail"


def section_output_contract(section_id: str, target: int) -> dict:
    if section_id in {"first_visit", "checklist"}:
        return {
            "body": f"<ol> 안에 li를 정확히 {target}개 작성",
            "items": "사용하지 않음",
            "description": "사용하지 않음",
        }
    if section_id in {"route", "usecase"}:
        return {
            "body": f"<ul> 안에 '탭명: 설명문' 형태의 li를 정확히 {target}개 작성",
            "items": "사용하지 않음",
            "description": "사용하지 않음",
        }
    return {
        "body": "사용하지 않음",
        "description": "h2 아래에 들어갈 짧은 요약문 1개 작성",
        "items": f"items 배열을 정확히 {target}개 작성. 0이면 빈 배열",
    }


def build_section_prompt_plan(
    page: PageInput,
    section_ids: list[str],
    section_item_targets: dict[str, int],
    section_angles: dict[str, str],
    seed: str,
) -> dict[str, dict]:
    prompt_plan: dict[str, dict] = {}
    for section_id in section_ids:
        pool = prompt_pool_for(page, section_id)
        picked = stable_pick(pool, seed + ":" + section_id + ":prompt") or {}
        target = int(section_item_targets.get(section_id, 0))
        prompt_plan[section_id] = {
            "section_id": section_id,
            "layout": section_layout(section_id),
            "prompt_id": str(picked.get("prompt_id", section_id)),
            "title_hint": str(picked.get("title_hint", "")),
            "focus": str(picked.get("focus", "")),
            "required_points": list(picked.get("required_points", [])),
            "avoid": str(picked.get("avoid", "")),
            "angle": section_angles.get(section_id, ""),
            "item_target": target,
            "output_contract": section_output_contract(section_id, target),
        }
    return prompt_plan


def is_candidate_allowed(page: PageInput, candidate: SectionCandidate) -> bool:
    if candidate.mode == "shop" and not page.is_shop:
        return False
    if candidate.mode == "dispatch" and not page.is_dispatch:
        return False
    if candidate.requires_shop_name and not page.has_shop_name:
        return False
    return True


def choose_plan(page: PageInput, min_count: int = 2, max_count: int = 3) -> PagePlan:
    seed = page.slug or page.title or page.area
    by_id = {item.section_id: item for item in VARIABLE_CANDIDATES}

    guide_pool = [by_id["first_visit"], by_id["checklist"]]
    selected: list[SectionCandidate] = [
        stable_sort(guide_pool, seed + ":guide-or-checklist")[0]
    ]

    tab_pool = [
        item
        for item in [by_id["route"], by_id["usecase"]]
        if is_candidate_allowed(page, item)
    ]
    if tab_pool:
        selected.append(stable_sort(tab_pool, seed + ":route-or-usecase")[0])

    detail_pool = [
        item
        for item in [
            by_id["lineup"],
            by_id["no_bad_price"],
            by_id["care_pickup"],
            by_id["dispatch_speed"],
        ]
        if is_candidate_allowed(page, item)
    ]
    if page.is_shop:
        preferred = [by_id["no_bad_price"], by_id["care_pickup"], by_id["lineup"]]
    elif page.is_dispatch:
        preferred = [by_id["dispatch_speed"], by_id["lineup"]]
    else:
        preferred = detail_pool
    detail_pool = [item for item in preferred if item in detail_pool]
    detail_count = min(len(detail_pool), 2 + stable_int(seed + ":detail-count") % 2)
    sorted_details = stable_sort(detail_pool, seed + ":details")
    selected.extend(sorted_details[:detail_count])

    selected.sort(key=lambda item: (SECTION_ORDER.get(item.section_id, 99), item.section_id))
    selected_ids = [item.section_id for item in selected]
    voice = stable_pick(VOICE_PROFILES, seed + ":voice") or {}
    structure = stable_pick(STRUCTURE_PROFILES, seed + ":structure") or {}
    section_angles = {
        section_id: str(stable_pick(SECTION_ANGLE_POOLS.get(section_id, []), seed + ":" + section_id + ":angle") or "")
        for section_id in selected_ids
    }
    section_item_targets = {}
    for section_id in selected_ids:
        if section_id in ITEM_TARGET_IDS:
            section_item_targets[section_id] = 3 + (stable_int(seed + ":" + section_id + ":items") % 2)
        elif section_id in COMMON_DETAIL_IDS:
            section_item_targets[section_id] = stable_int(seed + ":" + section_id + ":items") % 4
    section_prompt_plan = build_section_prompt_plan(page, selected_ids, section_item_targets, section_angles, seed)

    return PagePlan(
        fixed_sections=FIXED_SECTIONS[:],
        variable_sections=selected,
        seed=seed,
        content_profile={
            "voice_id": str(voice.get("id", "")),
            "voice_label": str(voice.get("label", "")),
            "voice_instruction": str(voice.get("instruction", "")),
            "structure_id": str(structure.get("id", "")),
            "structure_label": str(structure.get("label", "")),
            "structure_instruction": str(structure.get("instruction", "")),
        },
        section_angles=section_angles,
        section_item_targets=section_item_targets,
        section_prompt_plan=section_prompt_plan,
    )


def plan_json(plan: PagePlan) -> str:
    return json.dumps(plan.to_dict(), ensure_ascii=False, indent=2)
