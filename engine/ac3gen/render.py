from __future__ import annotations

import json
import re
from html import escape, unescape
from pathlib import Path
from typing import Any

from .fields import PageInput, ac3_card_text, ac3_places_text
from .planner import PagePlan
from .sentence_pools import get_auto_ordered_items, get_auto_text
from .spintax import stable_index


COMMON_DETAIL_SECTIONS = {
    "shop_profile",
    "lineup",
    "no_bad_price",
    "care_pickup",
    "dispatch_speed",
}

COMMON_DETAIL_TITLES = {
    "shop_profile": ["업소 특징", "운영 기준", "방문 전 확인"],
    "lineup": ["초이스 기준", "라인업 확인", "당일 안내"],
    "no_bad_price": ["정찰제 확인", "추가금 체크", "내상 방지"],
    "care_pickup": ["동선 케어", "픽업 안내", "출발 전 확인"],
    "dispatch_speed": ["출발 기준", "이동 가능 지역", "도착 안내"],
}


def sanitize_slug(value: str) -> str:
    slug = re.sub(r"[^0-9A-Za-z가-힣_-]+", "-", value.strip())
    slug = re.sub(r"-{2,}", "-", slug).strip("-")
    return slug or "ac3-page"


def area_host(page: PageInput) -> str:
    area = str(page.area or "").strip()
    if not area:
        return "호빠"
    return area if area.endswith("호빠") else area + " 호빠"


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

    body = re.sub(r"<(h3)([^>]*)>", lambda match: add_class(match, "ac3-card-title"), body, flags=re.I)
    body = re.sub(r"<(ul)(?![^>]*\bclass=)([^>]*)>", r'<ul class="ac3-list"\2>', body, flags=re.I)
    body = re.sub(r"<(ol)(?![^>]*\bclass=)([^>]*)>", r'<ol class="ac3-steps"\2>', body, flags=re.I)
    return body


def text_from_html(value: str) -> str:
    value = re.sub(r"<br\s*/?>", " ", value, flags=re.I)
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


def content_items(body: str) -> list[str]:
    items = [text_from_html(item) for item in re.findall(r"<li[^>]*>(.*?)</li>", body, flags=re.I | re.S)]
    if items:
        return [item for item in items if item]

    blocks = re.findall(r"<p[^>]*>(.*?)</p>", body, flags=re.I | re.S)
    if blocks:
        return [item for item in (text_from_html(block) for block in blocks) if item]

    plain = text_from_html(body)
    return [plain] if plain else []


def stable_order(values: list[str], seed: str) -> list[str]:
    return sorted(values, key=lambda value: stable_index(seed + ":" + value, 100000))


def common_detail_defaults(page: PageInput | None, section_id: str) -> list[str]:
    area = page.area if page else "지역"
    landmark = (page.primary_landmark if page else "") or area
    near = (page.primary_near if page else "") or area
    shop = (page.shop_name if page else "") or f"{area} 추천 업소"
    feature = (page.shop_feature if page else "") or "방문 전 조건 확인"
    commercial = (page.commercial_text if page else "") or f"{area} 상권 흐름을 기준으로 안내합니다."
    defaults = {
        "shop_profile": [
            f"{shop}은 {feature}을 중요하게 보는 분께 맞춰 안내합니다.",
            f"{area} 방문 전 위치, 시간, 이용 조건을 먼저 확인하면 흐름이 더 깔끔합니다.",
        ],
        "lineup": [
            f"초이스는 당일 상황에 따라 달라질 수 있어 문의 시점의 가능 조건을 기준으로 안내합니다.",
            f"{feature} 조건도 함께 확인하면서 원하는 분위기와 예산대를 맞춥니다.",
        ],
        "no_bad_price": [
            f"{area}에서 바가지 걱정을 줄이려면 방문 전 주대와 TC 기준을 먼저 확인하는 것이 좋습니다.",
            f"{commercial} 추가금 여부와 진행 조건은 상담 단계에서 정리합니다.",
        ],
        "care_pickup": [
            f"{landmark} 또는 {near} 인근에서 이동한다면 현재 위치를 기준으로 편한 동선을 먼저 안내합니다.",
            "출발 전 인원, 시간대, 픽업 가능 여부를 다시 맞춰 혼선을 줄입니다.",
        ],
        "dispatch_speed": [
            f"{area} 출장 문의는 현재 위치와 시작 시간을 기준으로 가능 지역과 예상 도착 흐름을 확인합니다.",
            f"{near} 인근 이동도 숙소나 자택 기준으로 먼저 확인합니다.",
        ],
    }
    return defaults.get(section_id, [f"{area} 조건을 기준으로 안내합니다."])


def render_list(items: list[str]) -> str:
    return '<ul class="ac3-list">' + "".join(f"<li>{escape(item)}</li>" for item in items if item) + "</ul>"


def clean_faq_part(value: str) -> str:
    value = text_from_html(value)
    value = re.sub(r"^(?:Q|A|질문|답변)\s*\d*\s*[:.)-]\s*", "", value, flags=re.I)
    return value.strip()


def split_faq_item(value: str) -> tuple[str, str]:
    text = clean_faq_part(value)
    marker = re.search(r"\s(?:A|답변)\s*\d*\s*[:.)-]\s*", text, flags=re.I)
    if marker:
        question = clean_faq_part(text[: marker.start()])
        answer = clean_faq_part(text[marker.end() :])
        return question, answer
    if "?" in text:
        question, answer = text.split("?", 1)
        answer = answer.strip()
        return question.strip() + "?", answer or "방문 전 상담으로 자세히 안내해드립니다."
    return text, "방문 전 상담으로 자세히 안내해드립니다."


def faq_pairs_from_html(body: str) -> list[tuple[str, str]]:
    pairs: list[tuple[str, str]] = []
    for question, answer in re.findall(r"<h3[^>]*>(.*?)</h3>\s*<p[^>]*>(.*?)</p>", body, flags=re.I | re.S):
        pairs.append((clean_faq_part(question), clean_faq_part(answer)))
    if pairs:
        return [(question, answer) for question, answer in pairs if question]

    list_items = re.findall(r"<li[^>]*>(.*?)</li>", body, flags=re.I | re.S)
    if list_items:
        return [pair for pair in (split_faq_item(item) for item in list_items) if pair[0]]

    paragraphs = re.findall(r"<p[^>]*>(.*?)</p>", body, flags=re.I | re.S)
    if paragraphs:
        return [pair for pair in (split_faq_item(paragraph) for paragraph in paragraphs) if pair[0]]

    plain = text_from_html(body)
    return [split_faq_item(plain)] if plain else []


def render_faq_body(body: str) -> str:
    items = []
    for question, answer in faq_pairs_from_html(body):
        if not question:
            continue
        answer = answer or "방문 전 상담으로 자세히 안내해드립니다."
        items.append(
            '<details class="ac3-faq-item">'
            f'<summary class="ac3-faq-q">{escape(question)}</summary>'
            f'<div class="ac3-faq-a"><p>{escape(answer)}</p></div>'
            "</details>"
        )
    if not items:
        return normalize_body_html(body)
    return '<div class="ac3-faq-list">\n' + "\n".join(items) + "\n</div>"


def section_classes(section_id_raw: str) -> str:
    section_class_id = escape(re.sub(r"[^0-9A-Za-z_-]", "-", section_id_raw) or "section")
    local = {
        "business": "ac3-section-business",
        "price": "ac3-section-price",
        "first_visit": "ac3-section-first-guide",
        "route": "ac3-section-route",
        "usecase": "ac3-section-route",
        "checklist": "ac3-section-checklist",
        "faq": "ac3-section-faq",
        "cta": "ac3-section-cta",
    }.get(section_id_raw, "")
    classes = ["ac3-section", "ac3-generated-section", f"ac3-generated-section-{section_class_id}"]
    if local:
        classes.append(local)
    return " ".join(classes)


def render_image_carousel(page: PageInput | None) -> str:
    image_urls = page.image_urls if page else []
    if not image_urls:
        return ""
    label = f"{area_host(page)} 서비스 지역 안내 이미지" if page else "서비스 지역 안내 이미지"
    if len(image_urls) == 1:
        return (
            '<figure class="ac3-inline-image ac3-single-image">'
            f'<img src="{escape(image_urls[0], quote=True)}" alt="{escape(label, quote=True)}" loading="lazy">'
            "</figure>"
        )
    controls = (
        '<span class="ac3-carousel-controls">'
        '<button class="ac3-carousel-arrow ac3-carousel-arrow-prev" type="button" data-ac3-carousel-prev aria-label="이전 이미지">‹</button>'
        '<button class="ac3-carousel-arrow ac3-carousel-arrow-next" type="button" data-ac3-carousel-next aria-label="다음 이미지">›</button>'
        "</span>"
    )
    slides = []
    for index, url in enumerate(image_urls, start=1):
        slides.append(
            '<figure class="ac3-inline-image ac3-carousel-slide">'
            + f'<img src="{escape(url, quote=True)}" alt="{escape(label + " " + str(index), quote=True)}" loading="lazy">'
            + controls
            + "</figure>"
        )
    return (
        f'<div class="ac3-image-carousel" data-ac3-carousel aria-label="{escape(label, quote=True)}">'
        '<div class="ac3-carousel-track">'
        + "".join(slides)
        + "</div>"
        + "</div>"
    )


def render_business_body(page: PageInput | None, body: str, price_card: str = "") -> str:
    area = page.area if page else ""
    hours = page.hours if page else ""
    address = page.address if page else ""
    mode_label = "출장 상담" if page and page.is_dispatch else "방문 상담"
    operation_items = get_auto_ordered_items(page, "operation_info", 3)
    if not operation_items:
        operation_items = [
            "운영시간: " + (hours or "방문 전 상담 확인"),
            "24시 친절상담 가능",
            ("주소: " + address) if address else f"{area or '지역'} 기준 {mode_label} 안내",
        ]
    service_items = get_auto_ordered_items(page, "basic_service", 4)
    if not service_items:
        service_items = body_items(body)

    parts = [
        '<div class="ac3-grid-2 ac3-business-grid">',
        '  <article class="ac3-card ac3-business-card">',
        '    <h3 class="ac3-card-title"><span class="ac3-card-icon" aria-hidden="true">🕘</span> 운영 정보</h3>',
        f"    {render_list(operation_items[:3])}",
        "  </article>",
        '  <article class="ac3-card ac3-business-card">',
        '    <h3 class="ac3-card-title"><span class="ac3-card-icon" aria-hidden="true">💎</span> 기본 서비스</h3>',
        f"    {render_list(service_items[:4])}",
        "  </article>",
    ]
    if price_card:
        parts.append(price_card)
    parts.append("</div>")
    carousel = render_image_carousel(page)
    if carousel:
        parts.append(carousel)
    return "\n".join(parts)


def render_price_body(page: PageInput | None, body: str, embedded: bool = False) -> str:
    price = page.price_display if page else ""
    tc = page.tc_display if page else ""
    mode = "출장 기준" if page and page.is_dispatch else "방문 기준"
    rows = [
        (
            "기본 주대",
            price or "상담 확인",
            get_auto_text(page, "price_note_price", "price-note-price", "주대는 실제 방문조건에 따라 달라질 수 있습니다."),
        ),
        (
            "TC",
            tc or "문의",
            get_auto_text(page, "price_note_tc", "price-note-tc", "진행 전 기준 인원과 시간을 다시 확인합니다."),
        ),
        (
            "진행 기준",
            mode,
            get_auto_text(page, "price_note_process", "price-note-process", "방문 목적과 동선에 맞춰 안내합니다."),
        ),
        (
            "추가 확인",
            "상담 기준",
            get_auto_text(page, "price_note_extra", "price-note-extra", "인원, 시간, 동선에 따라 최종 조건을 안내합니다."),
        ),
    ]
    row_html = "\n".join(
        "    <tr>"
        f'<th scope="row">{escape(label)}</th>'
        f'<td><span class="ac3-price-value">{escape(value)}</span><details class="ac3-price-mobile-note"><summary aria-label="{escape(label)} 추가 안내">i</summary><p>{escape(note)}</p></details></td>'
        f'<td class="ac3-price-note-cell">{escape(note)}</td>'
        "</tr>"
        for label, value, note in rows
    )
    return "\n".join(
        [
            '<article' + (' id="ac3-price"' if embedded else "") + ' class="ac3-card ac3-business-card ac3-price-card">',
            '  <h3 class="ac3-card-title"><span class="ac3-card-icon" aria-hidden="true">💰</span> 가격안내</h3>',
            '  <table class="ac3-price-table"><tbody>',
            row_html,
            "  </tbody></table>",
            "</article>",
        ]
    )


def render_first_visit_body(page: PageInput | None, body: str) -> str:
    area = page.area if page else "지역"
    items = body_items(body)
    defaults = [
        f"{area} 방문 전 시간대, 인원, 혼자 방문 여부만 편하게 말씀해 주세요.",
        "정찰제 가격, T/C, 서비스 범위, 픽업 가능 여부를 먼저 정리해드립니다.",
        "방문 목적에 맞춰 흐름을 편하게 잡고, 상황에 따라 인근 동선도 안내합니다.",
        "출발 전 주대와 TC, 위치 조건을 다시 확인해 진행 흐름을 마무리합니다.",
    ]
    seed_base = (page.slug or page.title or page.area) if page else "first_visit"
    seed = seed_base + ":first-visit-count"
    step_count = 3 + stable_index(seed, 2)
    while len(items) < step_count:
        items.append(defaults[len(items)])
    titles = ["문의", "기준 안내", "방문 · 픽업", "최종 확인"]
    cards = []
    for index, title in enumerate(titles[:step_count]):
        cards.append(
            '<article class="ac3-guide-item" role="button" tabindex="0">'
            f'<strong class="ac3-guide-title">STEP {index + 1}. {escape(title)}</strong>'
            f'<p>{escape(items[index])}</p>'
            "</article>"
        )
    return '<div class="ac3-guide-timeline">' + "\n".join(cards) + "</div>"


def render_common_detail_body(
    page: PageInput | None,
    section_id_raw: str,
    body: str,
    title: str = "",
    intro: str = "",
    featured: bool = False,
) -> str:
    items = content_items(body)
    defaults = common_detail_defaults(page, section_id_raw)
    seed_base = (page.slug or page.title or page.area) if page else "common"
    seed = f"{seed_base}:{section_id_raw}"
    count = stable_index(seed + ":h3-count", 4)
    while len(items) < count:
        items.append(defaults[len(items) % len(defaults)])
    titles = stable_order(COMMON_DETAIL_TITLES.get(section_id_raw, ["안내"]), seed + ":titles")
    blocks = []
    for index in range(count):
        block_title = titles[index % len(titles)]
        blocks.append(
            '<div class="ac3-common-block">'
            f'<h3 class="ac3-common-title">{escape(block_title)}</h3>'
            f'<p>{escape(items[index])}</p>'
            "</div>"
        )
    if count == 0 and items:
        head_summary = f'<p class="ac3-common-summary">{escape(items[0])}</p>'
    else:
        head_summary = ""
    head = [
        '<div class="ac3-common-head">',
        '<span class="ac3-common-badge">POINT</span>',
    ]
    if title:
        head.append(f'<h2 class="ac3-common-section-title">{escape(title)}</h2>')
    if intro:
        head.append(f'<p class="ac3-common-desc">{escape(intro)}</p>')
    if head_summary:
        head.append(head_summary)
    head.append("</div>")
    classes = ["ac3-card", "ac3-common-card", f"ac3-common-count-{count}"]
    if featured:
        classes.append("ac3-common-card-featured")
    return (
        f'<div class="{" ".join(classes)}">'
        + "\n".join(head)
        + '<div class="ac3-common-grid">'
        + "\n".join(blocks)
        + "</div></div>"
    )


def render_checklist_body(page: PageInput | None, body: str) -> str:
    area = page.area if page else "지역"
    items = body_items(body)
    defaults = [
        f"{area} 기준 주대와 TC를 먼저 확인합니다.",
        "추가금 여부와 진행 조건을 상담 단계에서 정리합니다.",
        "방문 전 위치, 인원, 시간대를 다시 맞춰 혼선을 줄입니다.",
        "상담 후 출발 전 최종 조건을 한 번 더 확인합니다.",
    ]
    seed_base = (page.slug or page.title or page.area) if page else "checklist"
    step_count = 3 + stable_index(seed_base + ":checklist-count", 2)
    while len(items) < step_count:
        items.append(defaults[len(items) % len(defaults)])
    cards = []
    for index, item in enumerate(items[:step_count], start=1):
        cards.append(
            '<article class="ac3-guide-item ac3-check-item" role="button" tabindex="0">'
            f'<span class="ac3-guide-no">{index:02d}</span>'
            f'<p>{escape(item)}</p>'
            "</article>"
        )
    return '<div class="ac3-guide-timeline ac3-check-deck">' + "\n".join(cards) + "</div>"


def inline_cta_shortcode(shortcode: str) -> str:
    shortcode = str(shortcode or "").strip()
    if shortcode == "":
        return ""
    if not shortcode.startswith("["):
        return '<div class="ac3-inline-cta"><a class="ac3-cta-main" href="#">실시간 예약하기</a></div>'
    if "inline=" in shortcode:
        return shortcode
    if shortcode.endswith("/]"):
        return shortcode[:-2].rstrip() + ' inline="1" /]'
    if shortcode.endswith("]"):
        return shortcode[:-1].rstrip() + ' inline="1"]'
    return shortcode


def render_final_body(body: str, cta_shortcode: str, links_shortcode: str) -> str:
    quote = body_items(body)
    quote_text = quote[0] if quote else "조건을 비교 중이라면 현재 위치, 희망 시간, 인원수를 먼저 알려주세요."
    inline_cta = inline_cta_shortcode(cta_shortcode)
    parts = [
        '<div class="ac3-card ac3-final-card">',
        '  <blockquote class="ac3-final-quote">',
        f"    <p>{escape(quote_text)}</p>",
        "  </blockquote>",
    ]
    if inline_cta:
        parts.extend(['  <div class="ac3-final-inline-cta">', f"    {inline_cta}", "  </div>"])
    if links_shortcode:
        parts.extend(['  <div class="ac3-final-divider"></div>', f"  {links_shortcode}"])
    parts.append("</div>")
    if cta_shortcode:
        parts.append(cta_shortcode)
    return "\n".join(parts)


def render_route_body(page: PageInput | None, body: str, section_id_raw: str) -> str:
    area = page.area if page else "지역"
    generated_descriptions = body_items(body)
    candidates = []
    if section_id_raw == "usecase":
        candidates = ["혼술", "단체 모임", "생일파티"]
        if page and page.commercial_text:
            candidates.append("1차 후 이동")
    elif page and page.near:
        candidates.extend(page.near[:3])
    if not candidates:
        candidates = [item for item in body_items(body) if item]
    if not candidates:
        candidates = [area]

    labels = []
    source_labels = candidates if section_id_raw == "usecase" else [area, *candidates]
    for label in source_labels:
        label = str(label or "").strip()
        if label and label not in labels:
            labels.append(label)
        if len(labels) >= 4:
            break

    panels = []
    tabs = []
    group = re.sub(r"[^0-9A-Za-z_-]", "-", section_id_raw or "route")
    for index, label in enumerate(labels):
        key = f"{group}-{index + 1}"
        active = index == 0
        tabs.append(
            '<button class="ac3-route-tab'
            + (" is-active" if active else "")
            + f'" type="button" role="tab" aria-selected="{str(active).lower()}" data-ac3-tab="{escape(key)}">{escape(label)}</button>'
        )
        if section_id_raw == "usecase":
            desc_map = {
                "혼술": f"{area} 혼술 문의는 예산과 분위기를 먼저 맞추고 부담 없는 진행 흐름을 확인합니다.",
                "단체 모임": "단체 이용은 인원수, 룸 가능 여부, 희망 시간대를 먼저 정리하면 안내가 빠릅니다.",
                "생일파티": "생일파티나 기념일은 분위기와 동선을 함께 맞춰 방문 전 조건을 확인합니다.",
                "1차 후 이동": f"{area} 1차 후 이동이라면 현재 위치와 도착 시간을 기준으로 흐름을 잡습니다.",
            }
            desc = (
                generated_descriptions[index % len(generated_descriptions)]
                if generated_descriptions
                else desc_map.get(label, f"{label} 상황에 맞춰 예산, 인원, 시간을 먼저 확인합니다.")
            )
        else:
            default_desc = (
                f"{label} 기준으로 {area} 문의 흐름을 비교해 이동 시간과 상담 조건을 함께 확인합니다."
                if label != area
                else f"{area} 중심 동선은 현재 위치, 희망 시간, 인원수를 먼저 확인하면 가장 빠르게 정리됩니다."
            )
            desc = generated_descriptions[index % len(generated_descriptions)] if generated_descriptions else default_desc
        panels.append(
            '<article class="ac3-route-panel" data-ac3-panel="'
            + escape(key)
            + '"'
            + ("" if active else " hidden")
            + ">"
            f'<h3 class="ac3-route-title">{escape(label)} {"이용 안내" if section_id_raw == "usecase" else "기준 동선"}</h3>'
            f"<p>{escape(desc)}</p>"
            f'<div class="ac3-region-strip"><span class="ac3-region-title">{"함께 확인할 상황" if section_id_raw == "usecase" else "함께 비교할 지역"}</span>'
            '<div class="ac3-region-list">'
            + "".join(f'<span class="ac3-region-chip">{escape(item)}</span>' for item in labels if item != label)
            + "</div></div>"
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


def render_topbar(page: PageInput, generated: dict) -> str:
    brand_icon = str(generated.get("brand_icon") or "💎").strip() or "💎"
    title = str(page.title or "").strip() or (area_host(page) + "호빠")
    nav_links = [
        ("#ac3-business", "시스템"),
        ("#ac3-price", "가격 안내"),
        ("#ac3-faq", "FAQ"),
        ("#ac3-cta", "문의/관련 지역"),
    ]
    nav = "\n".join(
        f'          <a class="ac3-nav-link" href="{escape(href)}">{escape(label)}</a>'
        for href, label in nav_links
    )
    return "\n".join(
        [
            '    <header class="ac3-topbar">',
            '      <div class="ac3-container ac3-topbar-inner">',
            '        <div class="ac3-brand">',
            f'          <div class="ac3-brand-badge" aria-hidden="true">{escape(brand_icon)}</div>',
            '          <div class="ac3-brand-text">',
            f'            <div class="ac3-brand-title">{escape(title)}</div>',
            "          </div>",
            "        </div>",
            '        <nav class="ac3-nav" aria-label="AC3 섹션 이동">',
            nav,
            "        </nav>",
            "      </div>",
            "    </header>",
        ]
    )


def section_html(
    section: dict[str, Any],
    shortcodes: dict[str, str] | None = None,
    page: PageInput | None = None,
    embedded_price_section: dict[str, Any] | None = None,
    featured_common_id: str = "",
) -> str:
    shortcodes = shortcodes or {}
    section_id_raw = str(section.get("id") or "section")
    section_id = escape(section_id_raw)
    title = str(section.get("title") or "").strip()
    body = str(section.get("body") or "").strip()
    cta_shortcode = ""
    if section_id_raw == "cta":
        cta_shortcode = str(shortcodes.get("cta", "[ac3_cta]") or "").strip()
    if section_id_raw == "links":
        return ""
    if not body and not cta_shortcode:
        return ""
    if section.get("raw") is True:
        return body
    if section_id_raw == "business":
        title = "시스템"
    if section_id_raw == "first_visit":
        title = "처음방문 가이드"
    title_html = f'<div class="ac3-section-head"><h2 class="ac3-section-title">{escape(title)}</h2></div>' if title else ""
    classes = section_classes(section_id_raw)
    if section_id_raw == "business":
        price_card = ""
        if embedded_price_section:
            price_body = str(embedded_price_section.get("body") or "").strip()
            price_card = render_price_body(page, price_body, embedded=True)
        body = render_business_body(page, body, price_card)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{title_html}\n{body}\n</section>'
    if section_id_raw == "price":
        body = render_price_body(page, body)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{body}\n</section>'
    if section_id_raw == "first_visit":
        body = render_first_visit_body(page, body)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{title_html}\n{body}\n</section>'
    if section_id_raw in {"route", "usecase"}:
        body = render_route_body(page, body, section_id_raw)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{title_html}\n{body}\n</section>'
    if section_id_raw == "checklist":
        body = render_checklist_body(page, body)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{title_html}\n{body}\n</section>'
    if section_id_raw == "faq":
        body = render_faq_body(body)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{title_html}\n<div class="ac3-card ac3-faq-card">{body}</div>\n</section>'
    if section_id_raw == "cta":
        links_shortcode = str(shortcodes.get("links", "[ac3_link]") or "").strip()
        body = render_final_body(body, cta_shortcode, links_shortcode)
        return f'<section id="ac3-{section_id}" class="{classes}">\n{body}\n</section>'
    if section_id_raw in COMMON_DETAIL_SECTIONS:
        intro = str(section.get("description") or section.get("intro") or "").strip()
        body = render_common_detail_body(
            page,
            section_id_raw,
            body,
            title=title,
            intro=intro,
            featured=section_id_raw == featured_common_id,
        )
        return f'<section id="ac3-{section_id}" class="{classes}">\n{body}\n</section>'

    body = normalize_body_html(body)
    card_html = f'\n<div class="ac3-card">{body}</div>' if body else ""
    cta_html = f"\n{cta_shortcode}" if cta_shortcode else ""
    return f'<section id="ac3-{section_id}" class="{classes}">\n{title_html}{card_html}{cta_html}\n</section>'


def render_content(page: PageInput, plan: PagePlan, generated: dict, config: dict) -> str:
    shortcodes = config.get("output_shortcodes", {})
    css_shortcode = str(shortcodes.get("css", "") or "").strip()
    sections = generated.get("sections") or []
    price_section = next(
        (section for section in sections if isinstance(section, dict) and str(section.get("id") or "") == "price"),
        None,
    )
    has_business = any(
        isinstance(section, dict) and str(section.get("id") or "") == "business"
        for section in sections
    )
    common_ids = [
        str(section.get("id") or "")
        for section in sections
        if isinstance(section, dict) and str(section.get("id") or "") in COMMON_DETAIL_SECTIONS
    ]
    featured_common_id = ""
    seed = page.slug or page.title or page.area
    if common_ids:
        featured_common_id = common_ids[stable_index(seed + ":featured-common-id", len(common_ids))]
    rendered_sections = []
    for section in sections:
        if not isinstance(section, dict):
            continue
        section_id_raw = str(section.get("id") or "")
        if has_business and section_id_raw == "price":
            continue
        rendered_sections.append(
            section_html(
                section,
                shortcodes,
                page,
                embedded_price_section=price_section if section_id_raw == "business" else None,
                featured_common_id=featured_common_id,
            )
        )
    rendered_sections = [item for item in rendered_sections if item]
    parts = []
    if css_shortcode:
        parts.append(css_shortcode)
    parts.extend(
        [
            '<div class="ac3-root ac3-root-has-cta ac3-generated-root">',
            '  <div class="ac3-wrap">',
            render_topbar(page, generated),
            '  <main class="ac3-container">',
            *rendered_sections,
            "  </main>",
            "  </div>",
            "</div>",
        ]
    )
    return "\n".join(parts)


def build_manifest_item(page: PageInput, plan: PagePlan, generated: dict, html_path: Path, json_path: Path) -> dict:
    seo = generated.get("seo") if isinstance(generated.get("seo"), dict) else {}
    return {
        "slug": page.slug,
        "title": page.title,
        "post_id": page.source.get("post_id") or page.source.get("ID") or "",
        "html_path": str(html_path),
        "json_path": str(json_path),
        "seo": {
            "title": seo.get("title", ""),
            "description": seo.get("description", ""),
            "h1": seo.get("h1", ""),
        },
        "ac3_card": ac3_card_text(page),
        "ac3_places": ac3_places_text(page),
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
