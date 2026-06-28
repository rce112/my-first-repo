from __future__ import annotations

import re
from html import escape

from .auto_sentence_pools import INTRO_ASSETS, INTRO_SENTENCE_POOLS
from .fields import PageInput
from .sentence_pools import build_auto_seo, content_items, get_auto_section_raw
from .spintax import apply_tokens, stable_index


ICON_PATTERN = re.compile(r"[\u2300-\u27BF\U0001F000-\U0001FAFF]")


def pick(items: list, seed: str):
    return items[stable_index(seed, len(items))]


def tokens(page: PageInput) -> dict[str, str]:
    data = page.tokens()
    for key, value in list(data.items()):
        if not value:
            data[key] = {
                "랜드마크": page.area,
                "인근지역": page.area,
                "하위지역": page.area,
                "상권특성": f"{page.area} 방문 문의가 꾸준한 지역입니다.",
                "업소명": "추천 업소",
            }.get(key, value)
    return data


def render_icon_label(text: str) -> str:
    clean = str(text or "").strip()
    if not clean:
        return ""
    parts = clean.split(" ", 1)
    if len(parts) == 2 and ICON_PATTERN.search(parts[0]):
        return (
            '<span class="ac3-icon-label"><span class="ac3-ui-icon" dir="ltr" aria-hidden="true">'
            + escape(parts[0])
            + '</span><span class="ac3-icon-text">'
            + escape(parts[1])
            + "</span></span>"
        )
    return escape(clean)


def render_hero_title(text: str) -> str:
    clean = " ".join(str(text or "").split())
    if not clean:
        return ""
    all_words = clean.split()
    split_at = 1
    for index, word in enumerate(all_words):
        if "호빠" in word or "호스트바" in word:
            split_at = index + 1
            break
    first = " ".join(all_words[:split_at])
    rest = " ".join(all_words[split_at:])
    if not rest:
        return f'<span class="ac3-title-line">{escape(first)}</span>'
    words = rest.split()
    if len(words) >= 2:
        accent = " ".join(words[:-1])
        tail = words[-1]
        rest_html = f'<span class="ac3-accent">{escape(accent)}</span> {escape(tail)}'
    else:
        rest_html = f'<span class="ac3-accent">{escape(rest)}</span>'
    return (
        f'<span class="ac3-title-line">{escape(first)}</span> '
        f'<span class="ac3-title-line">{rest_html}</span>'
    )


def build_intro(page: PageInput) -> dict:
    mode = page.mode_key
    seed = page.slug or page.title or page.area
    data = tokens(page)
    intro_pool = INTRO_SENTENCE_POOLS.get(mode, INTRO_SENTENCE_POOLS["shop"])
    brand_icon = pick(INTRO_ASSETS["brand_icons"], seed + ":brand")
    hero_image = pick(INTRO_ASSETS["hero_images"], seed + ":hero-image")
    badge = apply_tokens(pick(intro_pool["badges"], seed + ":badge"), data, seed + ":badge")
    seo = build_auto_seo(page)
    intro_items = content_items(get_auto_section_raw(page, "hero_desc", "hero-desc"))
    desc = intro_items[0] if intro_items else seo["description"]

    point_candidates = sorted(
        intro_pool["common_points"],
        key=lambda item: stable_index(seed + ":point:" + item["title"], 100000),
    )[:2]
    point_candidates.append(pick(intro_pool["mode_points"], seed + ":mode-point"))
    points = [
        {
            "title": apply_tokens(item["title"], data, seed + ":point-title:" + str(index)),
            "text": apply_tokens(item["text"], data, seed + ":point-text:" + str(index)),
        }
        for index, item in enumerate(point_candidates)
    ]
    chips = [apply_tokens(template, data, seed + ":chip:" + str(index)) for index, template in enumerate(intro_pool["chips"])]
    badge_count = min(3, 2 + stable_index(seed + ":badge-count", 2))
    badges = [badge, *chips][:badge_count]

    body = "\n".join(
        [
            f'<section class="ac3-hero ac3-generated-hero" style="--ac3-hero-bg:url(\'{escape(hero_image)}\')">',
            '  <div class="ac3-hero-media">',
            '    <div class="ac3-hero-content">',
            '      <div class="ac3-hero-badges">',
            *[f'        <span class="ac3-eyebrow">{render_icon_label(item)}</span>' for item in badges],
            "      </div>",
            f'      <h1 class="ac3-hero-title">{render_hero_title(seo["h1"])}</h1>',
            f'      <p class="ac3-hero-desc">{escape(desc)}</p>',
            "    </div>",
            "  </div>",
            '  <div class="ac3-hero-points">',
            *[
                '    <div class="ac3-point-card">'
                + f'<strong class="ac3-point-title">{render_icon_label(point["title"])}</strong>'
                + f'<span class="ac3-point-text">{escape(point["text"])}</span>'
                + "</div>"
                for point in points
            ],
            "  </div>",
            "</section>",
        ]
    )

    return {
        "seo": {
            "title": seo["title"],
            "description": seo["description"],
            "h1": seo["h1"],
        },
        "brand_icon": brand_icon,
        "section": {
            "id": "intro",
            "title": "",
            "body": body,
            "raw": True,
        },
    }
