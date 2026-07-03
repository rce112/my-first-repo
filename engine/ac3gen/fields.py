from __future__ import annotations

import hashlib
from dataclasses import dataclass, field
from typing import Any


def clean_text(value: Any) -> str:
    return " ".join(str(value or "").replace("\r", "\n").split())


def split_values(value: Any) -> list[str]:
    text = str(value or "").replace("\r\n", "\n").replace("\r", "\n")
    raw_parts: list[str] = []
    for line in text.split("\n"):
        raw_parts.extend(line.split("|"))
    out: list[str] = []
    for part in raw_parts:
        item = clean_text(part)
        if item and item not in out:
            out.append(item)
    return out


def split_image_urls_from_row(data: dict[str, Any]) -> list[str]:
    values: list[str] = []
    keys = [
        "image_urls",
        "images",
        "carousel_images",
        "gallery_images",
        "mp_images",
        "wp_media_url",
        "media_url",
        "image_url",
        "image",
    ]
    for key in keys:
        for item in split_values(data.get(key)):
            if item.startswith(("http://", "https://", "//", "/")) and item not in values:
                values.append(item)

    for prefix in ("mp_image", "image", "img"):
        for index in range(1, 11):
            for key in (f"{prefix}{index}", f"{prefix}_{index}"):
                for item in split_values(data.get(key)):
                    if item.startswith(("http://", "https://", "//", "/")) and item not in values:
                        values.append(item)
    return values


def split_image_alts_from_row(data: dict[str, Any]) -> list[str]:
    values: list[str] = []
    keys = [
        "image_alts",
        "image_alt",
        "alt_text",
        "alt",
        "wp_media_alt",
    ]
    for key in keys:
        for item in split_values(data.get(key)):
            if item and item not in values:
                values.append(item)

    for prefix in ("image_alt", "img_alt", "alt"):
        for index in range(1, 11):
            for key in (f"{prefix}{index}", f"{prefix}_{index}"):
                for item in split_values(data.get(key)):
                    if item and item not in values:
                        values.append(item)
    return values


def first_value(value: Any) -> str:
    values = split_values(value)
    return values[0] if values else ""


def parse_ac3_card(value: Any) -> dict[str, str]:
    raw = str(value or "").replace("\r\n", "\n").replace("\r", "\n").strip()
    if not raw:
        return {}
    line = raw.split("\n", 1)[0].strip()
    if not line:
        return {}
    raw_parts = [clean_text(part) for part in line.split("|")]
    mode = raw_parts[0] if raw_parts else ""
    if normalize_service_type(mode):
        parts = raw_parts[1:7]
    else:
        mode = ""
        parts = raw_parts[:6]
    parts.extend([""] * (6 - len(parts)))
    return {
        "service_type": mode,
        "price": parts[0],
        "tc": parts[1],
        "shop_name": parts[2],
        "phone": parts[3],
        "address": parts[4],
        "hours": parts[5],
    }


DEFAULT_PRICE_TEXTS = [
    "10만원 ~",
    "10만원부터",
    "100,000원부터",
    "100,000원 ~",
    "10만원 대",
    "100,000원 대",
    "₩100,000 ~",
]


def stable_pick(values: list[str], seed: str) -> str:
    if not values:
        return ""
    digest = hashlib.sha256(seed.encode("utf-8")).hexdigest()
    return values[int(digest[:16], 16) % len(values)]


@dataclass
class PageInput:
    slug: str
    title: str
    area: str
    service_type: str
    region_group: str = ""
    parent_slug: str = ""
    parent_title: str = ""
    price: str = ""
    tc: str = ""
    shop_name: str = ""
    phone: str = ""
    address: str = ""
    hours: str = ""
    shop_feature: str = ""
    landmarks: list[str] = field(default_factory=list)
    near: list[str] = field(default_factory=list)
    subregions: list[str] = field(default_factory=list)
    region_context: dict[str, Any] = field(default_factory=dict)
    image_urls: list[str] = field(default_factory=list)
    image_alts: list[str] = field(default_factory=list)
    source: dict[str, Any] = field(default_factory=dict)

    @property
    def is_dispatch(self) -> bool:
        return normalize_service_type(self.service_type) == "dispatch"

    @property
    def is_shop(self) -> bool:
        return not self.is_dispatch

    @property
    def has_shop_name(self) -> bool:
        return bool(clean_text(self.shop_name))

    @property
    def mode_key(self) -> str:
        return "dispatch" if self.is_dispatch else "shop"

    @property
    def service_type_display(self) -> str:
        return "출장" if self.is_dispatch else "가게"

    @property
    def keyword(self) -> str:
        area = clean_text(self.area)
        if area.endswith("호빠"):
            return area
        return f"{area}호빠" if area else "호빠"

    @property
    def price_display(self) -> str:
        return clean_text(self.price) or stable_pick(DEFAULT_PRICE_TEXTS, self.slug or self.title or self.area or "price")

    @property
    def tc_display(self) -> str:
        return clean_text(self.tc) or "문의"

    @property
    def primary_landmark(self) -> str:
        return self.landmarks[0] if self.landmarks else ""

    @property
    def primary_near(self) -> str:
        return self.near[0] if self.near else ""

    @property
    def primary_subregion(self) -> str:
        return self.subregions[0] if self.subregions else self.area

    def tokens(self) -> dict[str, str]:
        return {
            "지역": clean_text(self.area),
            "키워드": self.keyword,
            "구분": self.service_type_display,
            "권역분류": clean_text(self.region_group),
            "부모슬러그": clean_text(self.parent_slug),
            "부모페이지": clean_text(self.parent_title),
            "주대": self.price_display,
            "티씨": self.tc_display,
            "업소명": clean_text(self.shop_name),
            "번호": clean_text(self.phone),
            "주소": clean_text(self.address),
            "영업시간": clean_text(self.hours),
            "업소특징": clean_text(self.shop_feature),
            "랜드마크": self.primary_landmark,
            "인근지역": self.primary_near,
            "하위지역": self.primary_subregion,
        }


def default_image_alt(page: PageInput, index: int = 1, total: int = 1) -> str:
    custom = page.image_alts[index - 1] if 0 <= index - 1 < len(page.image_alts) else ""
    custom = clean_text(custom)
    if custom:
        return custom

    keyword = clean_text(page.keyword)
    shop = clean_text(page.shop_name)
    base = f"{keyword} {shop} 이미지" if shop else f"{keyword} 안내 이미지"
    return f"{base} {index}" if total > 1 else base


def normalize_service_type(value: Any) -> str:
    text = clean_text(value).replace(" ", "").lower()
    if text in {"출장", "dispatch", "dispatched", "출장형", "출장호빠", "디스패치"}:
        return "dispatch"
    if text in {"가게", "업소", "방문", "shop", "store", "hostbar", "호빠"}:
        return "shop"
    return ""


def infer_service_type(data: dict[str, Any], area: str) -> str:
    explicit = (
        clean_text(data.get("service_type"))
        or clean_text(data.get("type"))
        or clean_text(data.get("구분"))
        or clean_text(data.get("서비스유형"))
        or clean_text(data.get("업종"))
    )
    if normalize_service_type(explicit):
        return explicit

    legacy_mode = clean_text(data.get("mode"))
    if normalize_service_type(legacy_mode):
        return legacy_mode

    hint = " ".join(
        clean_text(data.get(key))
        for key in ("title", "post_title", "slug", "keyword", "shop_name", "address")
    )
    return "출장" if "출장" in hint else "가게"


def infer_area_from_title(title: str) -> str:
    text = clean_text(title)
    for marker in ["출장호빠", "호스트바", "호빠"]:
        if marker in text:
            text = text.split(marker, 1)[0]
            break
    for suffix in ["출장", "방문", "가게", "업소"]:
        if text.endswith(suffix):
            text = text[: -len(suffix)]
    return clean_text(text)


def page_from_row(row: dict[str, Any]) -> PageInput:
    data = {str(k or "").strip(): v for k, v in row.items()}
    card = parse_ac3_card(data.get("ac3_card") or data.get("AC3_CARD"))
    title = clean_text(data.get("title")) or clean_text(data.get("post_title"))
    parent_slug = clean_text(data.get("parent_slug")) or clean_text(data.get("parent")) or clean_text(data.get("parent_page"))
    parent_title = (
        clean_text(data.get("parent_title"))
        or clean_text(data.get("parent_name"))
        or clean_text(data.get("부모페이지"))
    )
    area = (
        clean_text(data.get("area"))
        or clean_text(data.get("지역"))
        or parent_title
        or infer_area_from_title(title)
    )
    service_type = card.get("service_type", "") or infer_service_type(data, area)
    legacy_mode = clean_text(data.get("mode"))
    region_group = (
        clean_text(data.get("region_group"))
        or clean_text(data.get("권역분류"))
        or clean_text(data.get("권역"))
        or (legacy_mode if legacy_mode and not normalize_service_type(legacy_mode) else "")
        or parent_title
    )
    return PageInput(
        slug=clean_text(data.get("slug")) or clean_text(data.get("post_name")) or area,
        title=title or f"{area}호빠",
        area=area,
        service_type=service_type,
        region_group=region_group,
        parent_slug=parent_slug,
        parent_title=parent_title,
        price=clean_text(data.get("price")) or clean_text(data.get("주대")) or card.get("price", ""),
        tc=clean_text(data.get("tc")) or clean_text(data.get("티씨")) or card.get("tc", ""),
        shop_name=clean_text(data.get("shop_name")) or clean_text(data.get("업소명")) or card.get("shop_name", ""),
        phone=clean_text(data.get("phone")) or clean_text(data.get("번호")) or card.get("phone", ""),
        address=clean_text(data.get("address")) or clean_text(data.get("주소")) or card.get("address", ""),
        hours=clean_text(data.get("hours")) or clean_text(data.get("영업시간")) or card.get("hours", ""),
        shop_feature=clean_text(data.get("shop_feature")) or clean_text(data.get("업소특징")),
        landmarks=split_values(data.get("landmarks") or data.get("랜드마크")),
        near=split_values(data.get("near") or data.get("인근지역")),
        subregions=split_values(data.get("subregions") or data.get("하위지역")),
        image_urls=split_image_urls_from_row(data),
        image_alts=split_image_alts_from_row(data),
        source=data,
    )


def ac3_card_text(page: PageInput) -> str:
    raw = str(page.source.get("ac3_card") or page.source.get("AC3_CARD") or "").replace("\r\n", "\n").replace("\r", "\n").strip()
    if raw:
        return "\n".join(line.strip() for line in raw.split("\n") if line.strip())
    return "|".join(
        [
            page.service_type_display,
            clean_text(page.price),
            clean_text(page.tc),
            clean_text(page.shop_name),
            clean_text(page.phone),
            clean_text(page.address),
            clean_text(page.hours),
        ]
    )
