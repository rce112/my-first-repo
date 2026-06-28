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


def first_value(value: Any) -> str:
    values = split_values(value)
    return values[0] if values else ""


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
    mode: str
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
    commercial: list[str] = field(default_factory=list)
    image_urls: list[str] = field(default_factory=list)
    source: dict[str, Any] = field(default_factory=dict)

    @property
    def is_dispatch(self) -> bool:
        return clean_text(self.mode).replace(" ", "") == "출장"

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

    @property
    def commercial_text(self) -> str:
        return self.commercial[0] if self.commercial else clean_text(self.shop_feature)

    def tokens(self) -> dict[str, str]:
        return {
            "지역": clean_text(self.area),
            "키워드": self.keyword,
            "모드": "출장" if self.is_dispatch else "가게",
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
            "상권특성": self.commercial_text,
        }


def page_from_row(row: dict[str, Any]) -> PageInput:
    data = {str(k or "").strip(): v for k, v in row.items()}
    area = clean_text(data.get("area")) or clean_text(data.get("지역"))
    mode = clean_text(data.get("mode")) or clean_text(data.get("구분")) or "가게"
    return PageInput(
        slug=clean_text(data.get("slug")) or clean_text(data.get("post_name")) or area,
        title=clean_text(data.get("title")) or clean_text(data.get("post_title")) or f"{area}호빠",
        area=area,
        mode=mode,
        price=clean_text(data.get("price")) or clean_text(data.get("주대")),
        tc=clean_text(data.get("tc")) or clean_text(data.get("티씨")),
        shop_name=clean_text(data.get("shop_name")) or clean_text(data.get("업소명")),
        phone=clean_text(data.get("phone")) or clean_text(data.get("번호")),
        address=clean_text(data.get("address")) or clean_text(data.get("주소")),
        hours=clean_text(data.get("hours")) or clean_text(data.get("영업시간")),
        shop_feature=clean_text(data.get("shop_feature")) or clean_text(data.get("업소특징")),
        landmarks=split_values(data.get("landmarks") or data.get("랜드마크")),
        near=split_values(data.get("near") or data.get("인근지역")),
        subregions=split_values(data.get("subregions") or data.get("하위지역")),
        commercial=split_values(data.get("commercial") or data.get("상권특성") or data.get("상권특징")),
        image_urls=split_image_urls_from_row(data),
        source=data,
    )


def ac3_places_text(page: PageInput) -> str:
    lines = [
        "랜드마크: " + "|".join(page.landmarks),
        "인근지역: " + "|".join(page.near),
        "하위지역: " + "|".join(page.subregions),
        "상권특성: " + "|".join(page.commercial),
    ]
    return "\n".join(line for line in lines if not line.endswith(": "))


def ac3_card_text(page: PageInput) -> str:
    return "|".join(
        [
            "출장" if page.is_dispatch else "가게",
            clean_text(page.price),
            clean_text(page.tc),
            clean_text(page.shop_name),
            clean_text(page.phone),
            clean_text(page.address),
            clean_text(page.hours),
            clean_text(page.shop_feature),
        ]
    )
