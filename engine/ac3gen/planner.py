from __future__ import annotations

import hashlib
import json
from dataclasses import dataclass, asdict

from .fields import PageInput


@dataclass(frozen=True)
class SectionCandidate:
    section_id: str
    slot: str
    title: str
    layout: str
    mode: str = "all"
    requires_shop_name: bool = False
    requires_near: bool = False


@dataclass
class PagePlan:
    fixed_sections: list[str]
    variable_sections: list[SectionCandidate]
    seed: str

    def to_dict(self) -> dict:
        return {
            "fixed_sections": self.fixed_sections,
            "variable_sections": [asdict(section) for section in self.variable_sections],
            "seed": self.seed,
        }


FIXED_SECTIONS = ["intro", "business", "price", "faq", "cta", "links"]

VARIABLE_CANDIDATES = [
    SectionCandidate("first_visit", "A", "처음방문 가이드", "guide"),
    SectionCandidate("checklist", "A", "방문 전 체크리스트", "checklist"),
    SectionCandidate("route", "B", "인근지역 비교 동선", "comparison", requires_near=True),
    SectionCandidate("usecase", "B", "상황별 이용 안내", "tabs"),
    SectionCandidate("shop_profile", "C", "업소명 집중 소개", "feature", requires_shop_name=True),
    SectionCandidate("lineup", "B", "초이스와 라인업 안내", "cards"),
    SectionCandidate("no_bad_price", "B", "내상방지와 정찰제", "cards", mode="shop"),
    SectionCandidate("care_pickup", "C", "케어와 픽업", "steps", mode="shop"),
    SectionCandidate("dispatch_speed", "C", "신속이동과 이동지역", "steps", mode="dispatch"),
]

SECTION_ORDER = {
    "first_visit": 10,
    "checklist": 10,
    "route": 20,
    "usecase": 20,
    "shop_profile": 50,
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


def is_candidate_allowed(page: PageInput, candidate: SectionCandidate) -> bool:
    if candidate.mode == "shop" and not page.is_shop:
        return False
    if candidate.mode == "dispatch" and not page.is_dispatch:
        return False
    if candidate.requires_shop_name and not page.has_shop_name:
        return False
    if candidate.requires_near and not page.near:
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
            by_id["shop_profile"],
            by_id["lineup"],
            by_id["no_bad_price"],
            by_id["care_pickup"],
            by_id["dispatch_speed"],
        ]
        if is_candidate_allowed(page, item)
    ]
    if page.is_shop:
        preferred = [by_id["no_bad_price"], by_id["care_pickup"], by_id["lineup"], by_id["shop_profile"]]
    elif page.is_dispatch:
        preferred = [by_id["dispatch_speed"], by_id["lineup"], by_id["shop_profile"]]
    else:
        preferred = detail_pool
    detail_pool = [item for item in preferred if item in detail_pool]
    detail_count = min(len(detail_pool), 2 + stable_int(seed + ":detail-count") % 2)
    selected.extend(stable_sort(detail_pool, seed + ":details")[:detail_count])

    selected.sort(key=lambda item: (SECTION_ORDER.get(item.section_id, 99), item.section_id))

    return PagePlan(fixed_sections=FIXED_SECTIONS[:], variable_sections=selected, seed=seed)


def plan_json(plan: PagePlan) -> str:
    return json.dumps(plan.to_dict(), ensure_ascii=False, indent=2)
