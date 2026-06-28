from __future__ import annotations

import re
import zlib
from datetime import date
from html import unescape

from .auto_sentence_pools import AUTO_SENTENCE_POOLS, FIXED_SENTENCE_POOLS
from .fields import PageInput, clean_text


JOSA_PATTERN = r"(이에요|이랑|이나|으로|은|는|이|가|을|를|과|와|로|나|랑|예요)?"

SECTION_GROUPS = {
    "first_visit": ["guide"],
    "checklist": ["checklist"],
    "route": ["route"],
    "usecase": ["usecase"],
    "shop_profile": ["shop_profile"],
    "lineup": ["lineup"],
    "no_bad_price": ["no_bad_price"],
    "care_pickup": ["care_pickup"],
    "dispatch_speed": ["dispatch_speed"],
    "cta": ["final_cta"],
}


def crc_index(seed: str, count: int) -> int:
    if count <= 0:
        return 0
    return (zlib.crc32(seed.encode("utf-8")) & 0xFFFFFFFF) % count


def page_seed(page: PageInput) -> str:
    return page.slug or page.title or page.area or "ac3"


def branch_key(page: PageInput) -> str:
    return "dispatch" if page.is_dispatch else "shop"


def variant_keys(page: PageInput) -> list[str]:
    return ["named", "generic"] if page.has_shop_name else ["generic"]


def pool_items(page: PageInput, group: str, section: str = "main") -> list[str]:
    fixed_pool = FIXED_SENTENCE_POOLS.get(branch_key(page), {}).get(group, [])
    if isinstance(fixed_pool, list) and fixed_pool:
        return [str(value) for value in fixed_pool if str(value).strip()]

    section_pools = AUTO_SENTENCE_POOLS.get(branch_key(page), {}).get(section, {})
    for variant in variant_keys(page):
        mode_pool = section_pools.get(variant, {})
        values = mode_pool.get(str(group or ""), [])
        if isinstance(values, list) and values:
            return [str(value) for value in values if str(value).strip()]
    return []


def stable_pick(items: list, seed: str):
    items = [item for item in items if item]
    if not items:
        return ""
    return items[crc_index(seed, len(items))]


def stable_order(items: list[str], seed: str) -> list[str]:
    return sorted(items, key=lambda item: crc_index(seed + ":" + item, 1_000_000))


def has_final_consonant(text: str) -> bool:
    value = clean_text(text)
    if not value:
        return False
    ch = value[-1]
    code = ord(ch)
    if 0xAC00 <= code <= 0xD7A3:
        return ((code - 0xAC00) % 28) != 0
    return ch.isdigit() and ch not in {"2", "4", "5", "9"}


def has_l_final(text: str) -> bool:
    value = clean_text(text)
    if not value:
        return False
    ch = value[-1]
    code = ord(ch)
    return 0xAC00 <= code <= 0xD7A3 and ((code - 0xAC00) % 28) == 8


def pick_josa(value: str, josa: str) -> str:
    if not josa:
        return ""
    final = has_final_consonant(value)
    if josa in {"은", "는"}:
        return "은" if final else "는"
    if josa in {"이", "가"}:
        return "이" if final else "가"
    if josa in {"을", "를"}:
        return "을" if final else "를"
    if josa in {"과", "와"}:
        return "과" if final else "와"
    if josa in {"으로", "로"}:
        return "로" if (not final or has_l_final(value)) else "으로"
    if josa in {"이나", "나"}:
        return "이나" if final else "나"
    if josa in {"이랑", "랑"}:
        return "이랑" if final else "랑"
    if josa in {"이에요", "예요"}:
        return "이에요" if final else "예요"
    return josa


def resolve_spintax(text: str) -> str:
    result = str(text or "")
    if "|" not in result:
        return result
    pattern = re.compile(r"\{([^{}]*\|[^{}]*)\}")
    guard = 0
    while guard < 20 and pattern.search(result):
        snapshot = result

        def replace(match: re.Match) -> str:
            options = [item.strip() for item in match.group(1).split("|")]
            if not any(options):
                return ""
            return options[crc_index(snapshot + ":" + match.group(0), len(options))]

        result = pattern.sub(replace, result)
        guard += 1
    return result


def page_tokens(page: PageInput) -> dict[str, object]:
    today = date.today()
    price = page.price_display
    tc = page.tc_display or "상담 확인"
    price_tc = f"출장 상담, TC {tc}" if page.is_dispatch else f"주대 {price}, TC {tc}"
    shop_name = clean_text(page.shop_name) or ("추천 박스" if page.is_dispatch else "추천 업소")
    near_values = page.near or page.subregions or ([page.area] if page.area else [])
    commercial_values = page.commercial or ([page.shop_feature] if clean_text(page.shop_feature) else [])
    fallback_hours = clean_text(page.hours) or ("24시간 상담" if page.is_dispatch else "방문 전 상담 확인")
    fallback_address = clean_text(page.address) or f"{page.area} 기준 {'출장 상담' if page.is_dispatch else '방문 상담'} 안내"
    return {
        "{지역}": clean_text(page.area),
        "{키워드}": page.keyword,
        "{모드}": "출장" if page.is_dispatch else "가게",
        "{주대}": price,
        "{티씨}": tc,
        "{주대티씨}": price_tc,
        "{업소명}": shop_name,
        "{번호}": clean_text(page.phone),
        "{주소}": fallback_address,
        "{영업시간}": fallback_hours,
        "{업소특징}": clean_text(page.shop_feature),
        "{날짜}": f"{today.year}년 {today.month}월",
        "{랜드마크}": page.primary_landmark or page.area,
        "{랜드마크1}": page.landmarks[0] if len(page.landmarks) > 0 else page.primary_landmark or page.area,
        "{랜드마크2}": page.landmarks[1] if len(page.landmarks) > 1 else page.primary_landmark or page.area,
        "{하위지역}": page.primary_subregion or page.area,
        "{인근지역}": page.primary_near or page.primary_subregion or page.area,
        "{인근지역1}": page.near[0] if len(page.near) > 0 else page.primary_near or page.area,
        "{인근지역2}": page.near[1] if len(page.near) > 1 else page.primary_near or page.area,
        "{상권특성}": page.commercial_text or f"{page.area} 방문 문의가 꾸준한 지역입니다.",
        "{상권특징}": page.commercial_text or f"{page.area} 방문 문의가 꾸준한 지역입니다.",
        "__rotate_tokens": {
            "{랜드마크}": page.landmarks,
            "{하위지역}": page.subregions or ([page.area] if page.area else []),
            "{인근지역}": near_values,
            "{상권특성}": commercial_values,
            "{상권특징}": commercial_values,
        },
    }


def apply_rotating_tokens(text: str, tokens: dict[str, object]) -> str:
    result = str(text or "")
    rotate_tokens = tokens.get("__rotate_tokens")
    if not isinstance(rotate_tokens, dict):
        return result
    for token, raw_values in rotate_tokens.items():
        values = [clean_text(value) for value in raw_values if clean_text(value)]
        if not values:
            continue
        counter = 0
        pattern = re.compile(re.escape(str(token)) + JOSA_PATTERN)

        def replace(match: re.Match) -> str:
            nonlocal counter
            value = values[counter % len(values)]
            counter += 1
            return value + pick_josa(value, match.group(1) or "")

        result = pattern.sub(replace, result)
    return result


def apply_plain_tokens(text: str, tokens: dict[str, object]) -> str:
    result = str(text or "")
    plain = {key: str(value) for key, value in tokens.items() if key.startswith("{") and isinstance(value, str)}
    for token, value in plain.items():
        pattern = re.compile(re.escape(token) + JOSA_PATTERN)
        result = pattern.sub(lambda match, replacement=value: replacement + pick_josa(replacement, match.group(1) or ""), result)
    if plain.get("{주대티씨}"):
        result = result.replace("주대티씨", plain["{주대티씨}"])
    return result


def render_template(text: str, page: PageInput, keep_lines: bool = True) -> str:
    tokens = page_tokens(page)
    result = apply_rotating_tokens(str(text or ""), tokens)
    result = apply_plain_tokens(result, tokens)
    result = resolve_spintax(result)
    if not keep_lines:
        result = " ".join(result.split())
    return result.strip()


def text_from_html(value: str) -> str:
    value = re.sub(r"<br\s*/?>", " ", str(value or ""), flags=re.I)
    value = re.sub(r"<[^>]+>", " ", value)
    return " ".join(unescape(value).split())


def content_items(value: str) -> list[str]:
    raw = str(value or "")
    items = [text_from_html(item) for item in re.findall(r"<li[^>]*>(.*?)</li>", raw, flags=re.I | re.S)]
    if items:
        return [item for item in items if item]
    items = [text_from_html(item) for item in re.findall(r"<p[^>]*>(.*?)</p>", raw, flags=re.I | re.S)]
    if items:
        return [item for item in items if item]
    plain = text_from_html(raw)
    return [plain] if plain else []


def item_list_body(items: list[str], ordered: bool = False) -> str:
    tag = "ol" if ordered else "ul"
    return f"<{tag}>" + "".join(f"<li>{item}</li>" for item in items if item) + f"</{tag}>"


def build_auto_seo(page: PageInput) -> dict[str, str]:
    items = []
    seo_pools = AUTO_SENTENCE_POOLS.get(branch_key(page), {}).get("seo", {})
    for variant in variant_keys(page):
        values = seo_pools.get(variant, [])
        if values:
            items = values
            break
    picked = stable_pick(items, page_seed(page) + ":seo")
    if not isinstance(picked, dict):
        picked = {}
    return {
        "title": render_template(str(picked.get("title", "")), page, keep_lines=False),
        "description": render_template(str(picked.get("desc", "")), page, keep_lines=False),
        "h1": render_template(str(picked.get("h1", "")), page, keep_lines=False),
    }


def get_auto_section_raw(page: PageInput, group: str, salt: str = "") -> str:
    items = pool_items(page, group)
    picked = stable_pick(items, page_seed(page) + ":" + (salt or group))
    return render_template(str(picked or ""), page, keep_lines=True)


def get_auto_section_items(page: PageInput, groups: list[str], salt: str, limit: int = 4) -> list[str]:
    candidates: list[str] = []
    for group in groups:
        candidates.extend(pool_items(page, group))
    selected: list[str] = []
    seen: set[str] = set()
    for raw in stable_order(candidates, page_seed(page) + ":" + salt):
        rendered = render_template(raw, page, keep_lines=True)
        for item in content_items(rendered):
            key = item.strip()
            if not key or key in seen:
                continue
            seen.add(key)
            selected.append(key)
            if len(selected) >= limit:
                return selected
    return selected


def get_auto_ordered_items(page: PageInput | None, group: str, limit: int = 4) -> list[str]:
    if not page:
        return []
    selected: list[str] = []
    seen: set[str] = set()
    for raw in pool_items(page, group):
        rendered = render_template(raw, page, keep_lines=True)
        for item in content_items(rendered):
            key = item.strip()
            if not key or key in seen:
                continue
            seen.add(key)
            selected.append(key)
            if len(selected) >= limit:
                return selected
    return selected


def get_auto_text(page: PageInput | None, group: str, salt: str = "", fallback: str = "") -> str:
    if not page:
        return fallback
    raw = get_auto_section_raw(page, group, salt or group)
    items = content_items(raw)
    return items[0] if items else text_from_html(raw) or fallback


def auto_body_for_section(page: PageInput, section_id: str) -> str:
    groups = SECTION_GROUPS.get(section_id, [])
    if not groups:
        return ""
    if section_id == "cta":
        raw = get_auto_section_raw(page, "final_cta", section_id)
        items = content_items(raw)
        return item_list_body(items[:1]) if items else raw
    if section_id in {"first_visit", "checklist"}:
        items = get_auto_section_items(page, groups, section_id, 4)
        return item_list_body(items, ordered=True)
    if section_id in {"route", "usecase"}:
        items = get_auto_section_items(page, groups, section_id, 4)
        return item_list_body(items)
    return get_auto_section_raw(page, groups[0], section_id)
