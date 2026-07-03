from __future__ import annotations

import json
import re
from html import escape, unescape
from pathlib import Path
from typing import Any

from .fields import PageInput, ac3_card_text, default_image_alt
from .planner import PagePlan


COMMON_DETAIL_SECTIONS = {
    "lineup",
    "no_bad_price",
    "care_pickup",
    "dispatch_speed",
}

FAQ_SECTION_IDS = {"faq"}

def normalize_body_html(body: str) -> str:
    def add_class(match: re.Match, class_name: str) -> str:
        tag = match.group(1)
        attrs = match.group(2) or ""
        if re.search(r'\bclass=(["\'])(.*?)\1', attrs, flags=re.I):
            def repl(class_match: re.Match) -> str:
                quote = class_match.group(1)
                classes = class_match.group(2).split()
                if class_name not in classes:
                    classes.append(class_name)
                return "class=" + quote + " ".join(classes) + quote

            attrs = re.sub(r'\bclass=(["\'])(.*?)\1', repl, attrs, count=1, flags=re.I)
            return "<" + tag + attrs + ">"
        return "<" + tag + ' class="' + class_name + '"' + attrs + ">"

    body = re.sub(r"<(ul)(?![^>]*\bclass=)([^>]*)>", r'<ul class="ac3-list"\2>', body, flags=re.I)
    body = re.sub(r"<(ol)(?![^>]*\bclass=)([^>]*)>", r'<ol class="ac3-steps"\2>', body, flags=re.I)
    body = re.sub(r"<(h3)([^>]*)>", lambda match: add_class(match, "ac3-card-title"), body, flags=re.I)
    return body


def text_from_html(value: str) -> str:
    value = re.sub(r"<br\s*/?>", " ", str(value or ""), flags=re.I)
    value = re.sub(r"<[^>]+>", " ", value)
    value = re.sub(r"\[[^\]]+\]", " ", value)
    return " ".join(unescape(value).split())


def body_items(body: str) -> list[str]:
    items = [text_from_html(item) for item in re.findall(r"<li[^>]*>(.*?)</li>", body, flags=re.I | re.S)]
    if items:
        return [item for item in items if item]
    blocks = re.findall(r"<(?:p|h3)[^>]*>(.*?)</(?:p|h3)>", body, flags=re.I | re.S)
    if blocks:
        return [item for item in (text_from_html(block) for block in blocks) if item]
    plain = text_from_html(body)
    return [plain] if plain else []


def split_labeled_item(value: str) -> tuple[str, str]:
    text = text_from_html(value)
    parts = re.split(r"\s*[:：]\s*", text, maxsplit=1)
    if len(parts) != 2:
        return "", text
    label = parts[0].strip()
    desc = parts[1].strip()
    if not label or not desc or len(label) > 18:
        return "", text
    return label, desc


def labeled_body_items(body: str) -> list[tuple[str, str]]:
    pairs = [split_labeled_item(item) for item in body_items(body)]
    return [(label, desc) for label, desc in pairs if label and desc]


def section_classes(section_id_raw: str) -> str:
    section_class_id = escape(re.sub(r"[^0-9A-Za-z_-]", "-", section_id_raw) or "section")
    local = {
        "first_visit": "ac3-section-first-guide",
        "checklist": "ac3-section-checklist",
        "route": "ac3-section-route",
        "usecase": "ac3-section-route",
        "faq": "ac3-section-faq",
    }.get(section_id_raw, "")
    classes = ["ac3-section", "ac3-generated-section", f"ac3-generated-section-{section_class_id}"]
    if local:
        classes.append(local)
    return " ".join(classes)


def section_title_html(title: str) -> str:
    return f'<div class="ac3-section-head"><h2 class="ac3-section-title">{escape(title)}</h2></div>' if title else ""


def title_has_keyword(page: PageInput, title: str) -> bool:
    values = [
        str(page.keyword or "").strip(),
        (str(page.area or "").strip() + "호빠").strip(),
        (str(page.area or "").strip() + " 호빠").strip(),
    ]
    return any(value and value in title for value in values)


def remove_title_keyword_prefix(page: PageInput, title: str) -> str:
    text = str(title or "").strip()
    area = re.escape(str(page.area or "").strip())
    keyword = re.escape(str(page.keyword or "").strip())
    patterns = []
    if keyword:
        patterns.append(r"^\s*" + keyword + r"\s*(?:의|은|는|에서|방문\s*전)?\s*")
    if area:
        patterns.append(r"^\s*" + area + r"\s*호빠\s*(?:의|은|는|에서|방문\s*전)?\s*")
    for pattern in patterns:
        updated = re.sub(pattern, "", text, count=1)
        if updated != text and updated.strip():
            return updated.strip()
    return text


def render_first_visit_body(body: str) -> str:
    items = body_items(body)
    if not items:
        return normalize_body_html(body)
    cards = []
    for index, item in enumerate(items[:4], start=1):
        cards.append(
            '<article class="ac3-guide-item ac3-check-item" role="button" tabindex="0">'
            f'<span class="ac3-guide-no">{index:02d}</span>'
            f'<p>{escape(item)}</p>'
            "</article>"
        )
    return '<div class="ac3-guide-timeline ac3-check-deck">' + "\n".join(cards) + "</div>"


def render_checklist_body(body: str) -> str:
    items = body_items(body)
    if not items:
        return normalize_body_html(body)
    cards = []
    for index, item in enumerate(items[:4], start=1):
        cards.append(
            '<article class="ac3-guide-item ac3-check-item" role="button" tabindex="0">'
            f'<span class="ac3-guide-no">{index:02d}</span>'
            f'<p>{escape(item)}</p>'
            "</article>"
        )
    return '<div class="ac3-guide-timeline ac3-check-deck">' + "\n".join(cards) + "</div>"


def stable_index(seed: str, count: int) -> int:
    if count <= 0:
        return 0
    total = 0
    for index, char in enumerate(str(seed or "")):
        total += (index + 1) * ord(char)
    return total % count


def stable_pick_text(values: list[str], seed: str) -> str:
    if not values:
        return ""
    return values[stable_index(seed, len(values))]


def amount_base_man(value: str) -> float | None:
    text = str(value or "").strip()
    if not text or not re.search(r"\d", text):
        return None
    match = re.search(r"\d[\d,]*(?:\.\d+)?", text)
    if not match:
        return None
    amount_text = match.group(0).replace(",", "")
    if not amount_text:
        return None
    amount = float(amount_text)
    if amount <= 0:
        return None
    if "만" in text:
        return amount
    if re.search(r"[₩원,]", text) or amount >= 1000:
        return max(0.1, round(amount / 10000, 2))
    return amount


def amount_style(value: str) -> str:
    text = str(value or "").strip()
    if "₩" in text and "원" in text:
        return "krw_won"
    if "₩" in text:
        return "krw"
    if re.search(r"[원,]", text) and "만" not in text:
        return "won"
    return "man"


def format_amount(base_man: float | None, style: str = "man") -> str:
    if not base_man or base_man <= 0:
        return ""
    won = round(base_man * 10000)
    base_text = f"{base_man:.2f}".rstrip("0").rstrip(".")
    if style == "krw_won":
        return f"₩{won:,}원"
    if style == "krw":
        return f"₩{won:,}"
    if style == "won":
        return f"{won:,}원"
    return f"{base_text}만원"


def faq_price_display(page: PageInput) -> str:
    raw = str(page.price or "").strip()
    if raw:
        base = amount_base_man(raw)
        return raw if base is None else format_amount(base, amount_style(raw))
    return stable_pick_text(
        [
            "10만원 대",
            "10만원 ~",
            "10만원부터",
            "100,000원 대",
            "100,000원 ~",
            "100,000원부터",
            "₩100,000 대",
            "₩100,000 ~",
            "₩100,000원부터",
        ],
        (page.slug or page.title or page.area or "price") + ":faq-price",
    )


def faq_tc_display(page: PageInput, price_display: str | None = None) -> str:
    raw = str(page.tc or "").strip()
    if not raw:
        return "문의"
    base = amount_base_man(raw)
    if base is None:
        return raw
    style = amount_style(price_display or faq_price_display(page))
    return format_amount(base, style)


def faq_address_display(page: PageInput) -> str:
    address = str(page.address or "").strip()
    if address:
        return address
    area = str(page.area or "").strip() or "지역"
    return f"{area} 일대"


def fixed_faq_entries(page: PageInput) -> list[tuple[str, str]]:
    area = str(page.area or "").strip() or "지역"
    seed = page.slug or page.title or area
    if page.is_dispatch:
        question = (
            stable_pick_text(["가격이", "주대가", "금액이"], seed + ":faq-price-q1")
            + " "
            + stable_pick_text(["어떻게 되나요?", "얼마인가요?"], seed + ":faq-price-q2")
        )
        answer = (
            "선수 TC {티씨}입니다. "
            + stable_pick_text(["출장비", "이동비", "호출비"], seed + ":faq-fee")
            + "는 없습니다."
        )
        move_answer = (
            stable_pick_text(["보통", "기본적으로", "일반적으로"], seed + ":faq-move-prefix")
            + f" {area} "
            + stable_pick_text(["시내", "전체", "일대"], seed + ":faq-move-area")
            + "는 "
            + stable_pick_text(["다 갑니다", "갑니다", "다 이동합니다"], seed + ":faq-move-verb")
            + ". 외곽이시면 문의 한 번 해주세요."
        )
        return [(question, answer), ("어디까지 오나요?", move_answer)]
    return [
        ("주대가 얼마인가요?", "기본 주대 {주대}, TC {티씨}입니다."),
        ("위치가 어디인가요?", "{주소}입니다."),
    ]


CONDITION_CARD_POOLS = {
    "dispatch": [
        {
            "title": "{출장 기본 서비스|기본 출장 서비스|출장 이용 시 확인}",
            "items": [
                "{원하는 장소로 직접 방문|계신 곳으로 빠른 방문|현재 위치 기준 출장 안내}",
                "{출발 전 TC 기준 확인|부르기 전 TC 조건 확인|배차 전 TC 기준 안내}",
                "{현재 위치 기준 대기 시간 확인|외곽까지 출장 서비스 가능|{지역} 어디든 이동 가능}",
            ],
        },
        {
            "title": "{부르기 전 체크|예약 전 확인|출장 예약 전 체크}",
            "items": [
                "{가라오케|파티룸|프라이빗 공간}, {노래방|노래타운} 등 어디든 호출 가능",
                "{이용 시간과 인원 확인|희망 시간과 인원수 체크|시작 시간과 인원수 확인}",
                "{도착 예상 시간 안내|이동 소요 시간 안내|배차 가능 시간 확인}",
            ],
        },
        {
            "title": "{프라이빗 세팅|개인 공간 맞춤 세팅|출장 맞춤 세팅}",
            "items": [
                "{외부 이동 없이 이용|이동 없이 편하게 이용|계신 곳에서 바로 이용}",
                "{공간 조건 사전 확인|이용 장소 사전 확인|호출 장소 조건 체크}",
                "{조용한 1:1 매칭|프라이빗한 맞춤 매칭|취향별 라인업 안내}",
            ],
        },
        {
            "title": "{빠른|실시간|즉시} {호출|출장|이동|배차} {체크|안내|확인}",
            "items": [
                "{즉시 출발 가능 여부|바로 출발 가능한지 확인|현재 출발 가능 여부 체크}",
                "{대기 중 라인업 확인|현재 가능한 에이스 확인|지금 가능한 라인업 안내}",
                "{가까운 에이스 우선 배차|빠른 동선 우선 배차|연락 온 순서 우선|가장 빠른 라인업 우선 안내}",
            ],
        },
        {
            "title": "{투명한 출장 조건|거품없는 금액 안내|출장 비용 체크}",
            "items": [
                "{정찰제 TC 안내|투명한 TC 기준 안내|거품 없는 TC 확인}",
                "{이동 비용 사전 확인|추가 이동비 여부 확인|거리별 조건 사전 체크}",
                "{추가 비용 여부 체크|호출 전 전체 조건 확인|이용 전 최종 견적 확인}",
            ],
        },
        {
            "title": "{출장 케어|케어서비스|1:1 출장 관리}",
            "items": [
                "{배차부터 도착까지 안내|호출부터 도착까지 케어|출발부터 도착까지 체크}",
                "{이용 중 실시간 소통|진행 중 담당자 소통|상황별 빠른 응대}",
                "{마무리까지 담당 케어|종료까지 1:1 관리|마지막까지 책임 안내}",
            ],
        },
    ],
    "shop": [
        {
            "title": "{기본 서비스|기본 이용 안내|방문 기본 안내}",
            "items": [
                "{맥주 및 음료 서비스|기본 주류 및 음료 제공|간단 음료 세팅|웰컴드링크 제공}",
                "{계절과일 및 안주 서비스|기본 안주 및 과일 세팅|안주와 과일 기본 세팅}",
                "{출발 전 주대와 TC 기준 확인|방문 전 주대와 TC 기준 확인|입장 전 이용 조건 확인}",
            ],
        },
        {
            "title": "{예약 전 체크|방문 전 확인|입장 전 체크}",
            "items": [
                "{이용가능한|입장 가능한|인원에 맞는|목적에 맞는} {룸|방} {확인|체크}",
                "{즉시 초이스 가능 여부|현재 초이스 가능 인원 확인|출근 라인업 사전 확인|에이스 출근 여부 확인}",
                "{방문 시간대별 웨이팅 확인|희망 시간 기준 이벤트 확인|시간대별 대기 발생 여부 체크}",
            ],
        },
        {
            "title": "{투명한 조건|정찰제 안내|가격 조건 안내}",
            "items": [
                "{정찰제 주대 안내|투명한 주대 기준 확인|거품 없는 주대 안내}",
                "{추가 비용 사전 확인|추가금 여부 미리 확인|현장 추가 비용 체크}",
                "{상담 후 예약 확정|조건 확인 후 예약 진행|견적 확인 후 방문 안내}",
            ],
        },
        {
            "title": "{초이스 안내|라인업 체크|에이스 확인}",
            "items": [
                "{에이스 출근 현황|당일 출근 라인업 확인|현재 가능한 라인업 체크}",
                "{원하는 스타일 체크|취향별 초이스 안내|선호 스타일 사전 확인}",
                "{대기 없는 입장 상담|빠른 입장 가능 여부 확인|즉시 입장 조건 안내}",
            ],
        },
        {
            "title": "{방문 케어|입장 케어|1:1 방문 관리}",
            "items": [
                "{위치와 동선 안내|방문 동선 사전 안내|현장 위치 안내}",
                "{입장 전 룸 컨디션 확인|방문 전 룸 상태 확인|룸 컨디션 사전 체크}",
                "{마무리까지 1:1 케어|이용 종료까지 담당 케어|처음부터 끝까지 안내}",
            ],
        },
        {
            "title": "{단체 이용 안내|모임 예약 안내|회식 예약 체크}",
            "items": [
                "{인원수별 룸 세팅|인원에 맞는 룸 안내|단체 인원 룸 배정}",
                "{회식·모임 예약 상담|단체 모임 예약 상담|여럿이 방문 시 조건 안내}",
                "{주대와 TC 합산 견적|인원 기준 총 견적 확인|단체 기준 비용 체크}",
            ],
        },
    ],
}


def generation_seed(page: PageInput) -> str:
    post_id = str(page.source.get("post_id") or page.source.get("ID") or "").strip()
    return post_id or page.slug or page.title or page.area or "ac3"


def seed_offset(seed: str, count: int) -> int:
    if count <= 0:
        return 0
    return abs(int(seed)) % count if str(seed).isdigit() else stable_index(seed, count)


def resolve_spintax(text: str, seed: str = "") -> str:
    text = str(text or "")
    pattern = re.compile(r"\{([^{}]*\|[^{}]*)\}")
    guard = 0
    while guard < 20 and pattern.search(text):
        def replace(match: re.Match) -> str:
            options = [item.strip() for item in str(match.group(1)).split("|") if item.strip()]
            if not options:
                return ""
            return options[stable_index(f"{seed}:{guard}:{match.group(0)}", len(options))]

        text = pattern.sub(replace, text)
        guard += 1
    return text


def apply_tokens(text: str, tokens: dict[str, str], seed: str = "") -> str:
    output = str(text or "")
    for token, value in tokens.items():
        output = output.replace(token, value)
    output = resolve_spintax(output, seed)
    return " ".join(output.split())


def system_hours_display(page: PageInput) -> str:
    hours = str(page.hours or "").strip()
    if hours:
        return hours
    seed = generation_seed(page) + ":hours:fallback"
    open_hour = 8 + stable_index(seed + ":open", 3)
    close_hour = 6 + stable_index(seed + ":close", 3)
    if stable_index(seed + ":style", 2) == 0:
        pair = [
            ("오후", "오전"),
            ("오후", "아침"),
            ("저녁", "오전"),
            ("저녁", "아침"),
        ][stable_index(seed + ":prefix-pair", 4)]
        return f"{pair[0]} {open_hour}시 ~ {pair[1]} {close_hour}시"
    return f"{open_hour + 12:02d}:00 ~ {close_hour:02d}:00"


def system_tokens(page: PageInput) -> dict[str, str]:
    return {
        "{지역}": str(page.area or "").strip() or "지역",
        "{키워드}": page.keyword,
        "{구분}": page.service_type_display,
        "{주대}": "{주대}",
        "{티씨}": "{티씨}",
        "{업소명}": "{업소명}",
        "{번호}": "{번호}",
        "{주소}": "{주소}",
        "{영업시간}": "{영업시간}",
    }


def condition_cards(page: PageInput, limit: int = 2) -> list[dict[str, Any]]:
    mode = "dispatch" if page.is_dispatch else "shop"
    sets = CONDITION_CARD_POOLS.get(mode, [])
    if not sets:
        return []
    seed = generation_seed(page)
    start = seed_offset(seed, len(sets))
    tokens = system_tokens(page)
    cards = []
    for offset in range(min(limit, len(sets))):
        set_index = (start + offset) % len(sets)
        item = sets[set_index]
        item_seed = f"{seed}:condition:{mode}:{set_index}"
        cards.append({
            "title": apply_tokens(str(item.get("title") or ""), tokens, item_seed + ":title"),
            "items": [
                apply_tokens(str(template), tokens, item_seed + f":item:{index}")
                for index, template in enumerate(item.get("items") or [])
            ],
        })
    return cards


def render_list(items: list[str]) -> str:
    parts = [f"<li>{escape(str(item))}</li>" for item in items if str(item or "").strip()]
    return '<ul class="ac3-list">' + "".join(parts) + "</ul>" if parts else ""


def render_price_table(page: PageInput) -> str:
    tokens = system_tokens(page)
    seed = generation_seed(page)
    if page.is_dispatch:
        service_area = apply_tokens("{지역} {전 지역|전체|외곽까지}", tokens, seed + ":price:service-area")
        rows = [
            ("TC(봉사료)", "{티씨}", "TC는 1시간 기준입니다."),
            ("영업시간", "{영업시간}", "{예약 시 영업시간 {전에도|외에도} 이용 가능합니다.|마감은 손님 가실 때까지입니다.|{영업|운영}시간은 {상황에 따라|유동적으로} {변할 수|달라질 수} 있으니 {방문 전|오시기 전|문의를 통해} {한 번 더|재차|확실하게} 확인해 주세요.}"),
            ("서비스지역", service_area or "상담 확인", "{지역} 외곽에 계시는 경우 이동시간 및 서비스가능 여부를 확인하세요."),
        ]
    else:
        rows = [
            ("기본 주대", "{주대}", "{실제 이용 전|출발 전|방문하기 전|예약 시|문의 시} 최종 금액을 한 번 더 {확인하세요.|체크하세요.}"),
            ("TC(봉사료)", "{티씨}", "TC는 1시간 기준입니다."),
            ("영업시간", "{영업시간}", "{예약 시 영업시간 {전에도|외에도} 이용 가능합니다.|마감은 손님 가실 때까지입니다.|{영업|운영}시간은 {상황에 따라|유동적으로} {변할 수|달라질 수} 있으니 {방문 전|오시기 전|문의를 통해} {한 번 더|재차|확실하게} 확인해 주세요.}"),
        ]
    row_html = []
    for label, value, note_template in rows:
        note = apply_tokens(note_template, tokens, f"{seed}:price-note:{label}")
        row_html.append(
            f'<tr><th scope="row">{escape(label)}</th>'
            f'<td><span class="ac3-price-value">{escape(value)}</span>'
            f'<details class="ac3-price-mobile-note"><summary aria-label="{escape(label, quote=True)} 추가 안내">i</summary><p>{escape(note)}</p></details></td>'
            f'<td class="ac3-price-note-cell">{escape(note)}</td></tr>'
        )
    return '<table class="ac3-price-table"><tbody>' + "\n".join(row_html) + "</tbody></table>"


def render_system_section(page: PageInput) -> str:
    area = str(page.area or "").strip() or "지역"
    icons = ["🕘", "💎"]
    cards = []
    for index, card in enumerate(condition_cards(page, 2)):
        title = str(card.get("title") or "이용 안내").strip()
        cards.append(
            '<article class="ac3-card ac3-business-card">'
            f'<h3 class="ac3-card-title"><span class="ac3-card-icon" aria-hidden="true">{escape(icons[index] if index < len(icons) else "💎")}</span> {escape(title)}</h3>'
            + render_list([str(item) for item in card.get("items") or []])
            + "</article>"
        )
    cards.append(
        '<article id="ac3-price" class="ac3-card ac3-business-card ac3-price-card ac3-system-price-card">'
        f'<h3 class="ac3-card-title"><span class="ac3-card-icon" aria-hidden="true">💰</span> {escape(area)}호빠 시스템</h3>'
        + render_price_table(page)
        + "</article>"
    )
    return (
        '<section id="ac3-business" class="ac3-section ac3-generated-section ac3-generated-section-business ac3-section-business">'
        f'<div class="ac3-section-head"><h2 class="ac3-section-title">{escape(area)}호빠 소개</h2></div>'
        '<div class="ac3-grid-2 ac3-business-grid">'
        + "\n".join(cards)
        + "</div></section>"
    )


def render_image_figure(url: str, index: int, total: int, carousel: bool, alt_text: str = "") -> str:
    classes = "ac3-inline-image"
    if carousel:
        classes += " ac3-carousel-slide"
    else:
        classes += " ac3-single-image"
    controls = ""
    if carousel:
        controls = (
            '<div class="ac3-carousel-controls" aria-label="이미지 캐러셀 제어">'
            '<button class="ac3-carousel-arrow ac3-carousel-arrow-prev" type="button" aria-label="이전 이미지" data-ac3-carousel-prev>‹</button>'
            '<button class="ac3-carousel-arrow ac3-carousel-arrow-next" type="button" aria-label="다음 이미지" data-ac3-carousel-next>›</button>'
            "</div>"
        )
    return (
        f'<figure class="{classes}">'
        f'<img src="{escape(url, quote=True)}" alt="{escape(alt_text, quote=True)}" loading="lazy" decoding="async">'
        + controls
        + "</figure>"
    )


def render_image_carousel(image_urls: list[str] | None = None, page: PageInput | None = None) -> str:
    images = [str(url).strip() for url in (image_urls or []) if str(url).strip()]
    if not images:
        return ""
    if len(images) == 1:
        alt_text = default_image_alt(page, 1, 1) if page is not None else "페이지 안내 이미지"
        return render_image_figure(images[0], 1, 1, False, alt_text)
    slides = [
        render_image_figure(
            url,
            index,
            len(images),
            True,
            default_image_alt(page, index, len(images)) if page is not None else f"페이지 안내 이미지 {index}",
        )
        for index, url in enumerate(images, start=1)
    ]
    return (
        '<div class="ac3-image-carousel" data-ac3-carousel aria-label="페이지 이미지 캐러셀">'
        '<div class="ac3-carousel-track">'
        + "\n".join(slides)
        + "</div>"
        + "</div>"
    )


def render_route_body(body: str, section_id_raw: str) -> str:
    pairs = labeled_body_items(body)
    if not pairs:
        items = body_items(body)
        pairs = [(f"안내 {index}", item) for index, item in enumerate(items, start=1)]
    if not pairs:
        return normalize_body_html(body)

    tabs = []
    panels = []
    group = re.sub(r"[^0-9A-Za-z_-]", "-", section_id_raw or "route")
    for index, (label, desc) in enumerate(pairs[:4]):
        key = f"{group}-{index + 1}"
        active = index == 0
        tabs.append(
            '<button class="ac3-route-tab'
            + (" is-active" if active else "")
            + f'" type="button" role="tab" aria-selected="{str(active).lower()}" data-ac3-tab="{escape(key)}">{escape(label)}</button>'
        )
        panels.append(
            '<article class="ac3-route-panel" data-ac3-panel="'
            + escape(key)
            + '"'
            + ("" if active else " hidden")
            + ">"
            f'<h3 class="ac3-route-title">{escape(label)} {"이용 안내" if section_id_raw == "usecase" else "기준 동선"}</h3>'
            f"<p>{escape(desc)}</p>"
            "</article>"
        )

    return "\n".join(
        [
            '<div class="ac3-route-tabs" data-ac3-tabs>',
            '  <div class="ac3-route-tablist" role="tablist">',
            "\n".join(tabs),
            "  </div>",
            '  <div class="ac3-route-panels">',
            "\n".join(panels),
            "  </div>",
            "</div>",
        ]
    )


def common_detail_entries(section: dict[str, Any], body: str) -> list[dict[str, str]]:
    entries: list[dict[str, str]] = []
    raw_items = section.get("items")
    if isinstance(raw_items, list):
        for item in raw_items[:3]:
            if not isinstance(item, dict):
                continue
            label = text_from_html(str(item.get("label") or item.get("tab") or ""))
            title = text_from_html(str(item.get("title") or ""))
            body_text = text_from_html(str(item.get("body") or item.get("text") or item.get("description") or ""))
            if body_text:
                entries.append({
                    "label": label or title or f"요점{len(entries) + 1}",
                    "title": title or label or f"핵심 안내 {len(entries) + 1}",
                    "body": body_text,
                })
    if entries:
        return entries

    for title, desc in re.findall(r"<h3[^>]*>(.*?)</h3>\s*<p[^>]*>(.*?)</p>", body, flags=re.I | re.S):
        title_text = text_from_html(title)
        desc_text = text_from_html(desc)
        if title_text and desc_text:
            entries.append({"label": title_text[:8], "title": title_text, "body": desc_text})
    return entries[:3]


def faq_entries(section: dict[str, Any], body: str) -> list[tuple[str, str]]:
    entries: list[tuple[str, str]] = []
    raw_items = section.get("items")
    if isinstance(raw_items, list):
        for item in raw_items[:6]:
            if not isinstance(item, dict):
                continue
            question = text_from_html(str(item.get("question") or item.get("q") or item.get("title") or ""))
            answer = text_from_html(str(item.get("answer") or item.get("a") or item.get("body") or item.get("text") or ""))
            if question and answer:
                entries.append((question, answer))
    if entries:
        return entries

    for question, answer in re.findall(r"<h3[^>]*>(.*?)</h3>\s*<p[^>]*>(.*?)</p>", body, flags=re.I | re.S):
        question_text = text_from_html(question)
        answer_text = text_from_html(answer)
        if question_text and answer_text:
            entries.append((question_text, answer_text))
    if entries:
        return entries[:6]

    for item in body_items(body)[:6]:
        parts = re.split(r"\s*[:：]\s*", item, maxsplit=1)
        if len(parts) == 2 and parts[0].strip() and parts[1].strip():
            entries.append((parts[0].strip(), parts[1].strip()))
    return entries[:6]


def render_common_detail_body(
    section: dict[str, Any],
    body: str,
    title: str,
) -> str:
    intro = str(section.get("description") or section.get("intro") or "").strip()
    entries = common_detail_entries(section, body)
    if str(section.get("item_target", "")).strip() == "0":
        entries = []
    flow_class = "ac3-common-flow-split" if len(entries) >= 2 else "ac3-common-flow-simple"
    if flow_class == "ac3-common-flow-split":
        start_side = str(section.get("_ac3_detail_start") or "left").strip()
        flow_class += " ac3-common-flow-start-right" if start_side == "right" else " ac3-common-flow-start-left"

    blocks = []
    if flow_class == "ac3-common-flow-split" and (title or intro):
        head_block = ['<div class="ac3-common-block ac3-common-head-block"><div class="ac3-common-content">']
        if title:
            head_block.append(f'<h2 class="ac3-common-section-title">{escape(title)}</h2>')
        if intro:
            head_block.append(f'<p class="ac3-common-desc">{escape(intro)}</p>')
        head_block.append("</div></div>")
        blocks.append("".join(head_block))
    for entry in entries:
        blocks.append(
            "".join(
                [
                    '<div class="ac3-common-block">',
                    '<div class="ac3-common-content">',
                    f'<h3 class="ac3-common-panel-title">{escape(entry["title"])}</h3>',
                    f'<p class="ac3-common-text">{escape(entry["body"])}</p>',
                    "</div>",
                    "</div>",
                ]
            )
        )

    head = []
    if flow_class == "ac3-common-flow-simple":
        head.append('<div class="ac3-common-head">')
        if title:
            head.append(f'<h2 class="ac3-common-section-title">{escape(title)}</h2>')
        if intro:
            head.append(f'<p class="ac3-common-desc">{escape(intro)}</p>')
        head.append("</div>")

    return (
        f'<div class="ac3-common-flow {flow_class}">'
        + "\n".join(head)
        + (('<div class="ac3-common-grid">' + "\n".join(blocks) + "</div>") if blocks else "")
        + "</div>"
    )


def render_faq_body(section: dict[str, Any], body: str, page: PageInput | None = None) -> str:
    ai_entries = faq_entries(section, body)
    if page is not None:
        ai_limit = 1 + stable_index((page.slug or page.title or page.area or "faq") + ":faq-ai-count", 2)
        entries = fixed_faq_entries(page) + ai_entries[:ai_limit]
    else:
        entries = ai_entries[:2]
    if not entries:
        return f'<div class="ac3-card">{normalize_body_html(body)}</div>' if body else ""
    items = []
    for question, answer in entries:
        items.append(
            '<details class="wiz-faq-item oa-faq-item ac3-faq-item">'
            "<summary>"
            f'<span class="oa-faq-q-text">Q. {escape(question)}</span>'
            '<span class="wiz-faq-plus" aria-hidden="true"></span>'
            "</summary>"
            f'<div class="wiz-faq-a oa-faq-a ac3-faq-a"><p>A. {escape(answer)}</p></div>'
            "</details>"
        )
    return (
        '<div class="ac3-faq-card">'
        '<div class="wiz-faq-list oa-faq-list ac3-faq-list">'
        + "\n".join(items)
        + "</div>"
        + "</div>"
    )


def section_html(section: dict[str, Any], image_urls: list[str] | None = None, page: PageInput | None = None) -> str:
    section_id_raw = str(section.get("id") or "section")
    section_id = escape(section_id_raw)
    title = str(section.get("title") or "").strip()
    body = str(section.get("body") or "").strip()
    classes = section_classes(section_id_raw)
    if section.get("_ac3_detail_chain") is True:
        classes += " ac3-generated-section-split-chain"

    if section_id_raw == "first_visit":
        body = render_first_visit_body(body)
        title = title or "처음 방문"
    elif section_id_raw == "checklist":
        body = render_checklist_body(body)
        title = title or "방문 체크"
    elif section_id_raw in {"route", "usecase"}:
        body = render_route_body(body, section_id_raw)
    elif section_id_raw in COMMON_DETAIL_SECTIONS:
        body = render_common_detail_body(section, body, title)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{body}\n</section>'
    elif section_id_raw in FAQ_SECTION_IDS:
        body = render_faq_body(section, body, page)
        if title.strip().lower() == "faq":
            title = "자주 묻는 질문"
        title = title or "자주 묻는 질문"
    else:
        body = f'<div class="ac3-card">{normalize_body_html(body)}</div>' if body else ""

    if not body:
        return ""
    return f'<section id="ac3-{section_id}" class="{classes}">\n{section_title_html(title)}\n{body}\n</section>'


def body_anchor_for(section_id_raw: str) -> str:
    if section_id_raw in {"first_visit", "checklist"}:
        return "ac3-check"
    if section_id_raw in {"route", "usecase"}:
        return "ac3-case"
    return ""


def is_common_detail_split(section: dict[str, Any]) -> bool:
    section_id_raw = str(section.get("id") or "")
    if section_id_raw not in COMMON_DETAIL_SECTIONS:
        return False
    body = str(section.get("body") or "").strip()
    entries = common_detail_entries(section, body)
    if str(section.get("item_target", "")).strip() == "0":
        entries = []
    return len(entries) >= 2


def render_content(page: PageInput, plan: PagePlan, generated: dict, config: dict) -> str:
    sections = generated.get("sections") if isinstance(generated.get("sections"), list) else []
    image_urls = [str(url).strip() for url in page.image_urls if str(url).strip()]
    rendered_sections: list[str] = []
    anchors: set[str] = set()
    keyword_title_used = False
    split_run_index = 0
    for section in sections:
        if not isinstance(section, dict):
            continue
        section = dict(section)
        section_id = str(section.get("id") or "")
        title = str(section.get("title") or "").strip()
        if section_id not in FAQ_SECTION_IDS and title_has_keyword(page, title):
            if keyword_title_used:
                section["title"] = remove_title_keyword_prefix(page, title)
            else:
                keyword_title_used = True
        detail_split = is_common_detail_split(section)
        if detail_split:
            section["_ac3_detail_chain"] = True
            section["_ac3_detail_start"] = "right" if split_run_index % 2 else "left"
            split_run_index += 1
        else:
            split_run_index = 0
        html = section_html(section, image_urls, page)
        if not html:
            continue
        anchor = body_anchor_for(section_id)
        if anchor and anchor not in anchors:
            rendered_sections.append(f'<span id="{anchor}"></span>')
            anchors.add(anchor)
        rendered_sections.append(html)
    carousel = render_image_carousel(image_urls, page)
    body_items = [render_system_section(page)]
    if carousel:
        body_items.append(carousel)
    body_items.extend(rendered_sections)
    return "\n".join(["[ac3]", *body_items, "[/ac3]"])


def build_manifest_item(page: PageInput, plan: PagePlan, generated: dict, html_path: Path, json_path: Path) -> dict:
    media_id = str(page.source.get("wp_media_id") or page.source.get("featured_media") or "").strip()
    post_title = str(page.title or "").strip() or str(page.slug or "").strip()
    acf_fields = {
        "ac3_card": ac3_card_text(page),
    }
    meta_fields = {
        "ac3_card": acf_fields["ac3_card"],
    }
    return {
        "slug": page.slug,
        "title": post_title,
        "parent_slug": page.parent_slug,
        "post_id": page.source.get("post_id") or page.source.get("ID") or "",
        "featured_media": media_id if media_id.isdigit() else "",
        "image_alt": default_image_alt(page, 1, len(page.image_urls) or 1),
        "html_path": str(html_path),
        "json_path": str(json_path),
        "acf": acf_fields,
        "meta": {key: value for key, value in meta_fields.items() if value},
        "ac3_card": acf_fields["ac3_card"],
        "plan": plan.to_dict(),
        "provider": generated.get("provider", ""),
        "model": generated.get("model", ""),
    }


def write_json(path: Path, data: dict) -> None:
    path.write_text(json.dumps(data, ensure_ascii=False, indent=2), encoding="utf-8")


def strip_html(text: str) -> str:
    text = re.sub(r"<[^>]+>", " ", text)
    text = re.sub(r"\[[^\]]+\]", " ", text)
    return " ".join(unescape(text).split())
