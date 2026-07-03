from __future__ import annotations

import re
from html import escape
from pathlib import Path

from ac3gen.fields import PageInput
from ac3gen.planner import choose_plan
from ac3gen.providers import DryRunProvider
from ac3gen.render import COMMON_DETAIL_SECTIONS, render_content


ROOT = Path(__file__).resolve().parent.parent


def extract_block(source: str, name: str) -> str:
    match = re.search(rf"return <<<'{name}'\n(.*?)\n{name};", source, flags=re.S)
    if not match:
        raise RuntimeError(f"{name} block not found in ac3-lite.php")
    return match.group(1)


def detail_preview_section(section_id: str, title: str, item_target: int) -> dict:
    items = [
        {
            "label": f"요점{index}",
            "title": f"h3 {index}개 예시 제목",
            "body": f"설명형 디자인에서 h3 항목이 {item_target}개일 때의 본문 흐름을 확인하는 예시 문장입니다.",
        }
        for index in range(1, item_target + 1)
    ]
    return {
        "id": section_id,
        "title": f"{title} h3 {item_target}개",
        "description": "이곳에는 섹션 전체를 한 줄로 정리하는 예시 설명문이 들어갑니다.",
        "item_target": item_target,
        "items": items,
    }


def preview_intro_section(page: PageInput) -> str:
    hero_image = "https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-01.webp"
    desc = f"{page.area} 호빠 실시간 룸 현황과 에이스 매칭을 동시에 확인하세요. 지금 가능한 룸 컨디션과 초이스 흐름을 방문 전 먼저 안내합니다."
    return "\n".join(
        [
            f'<section class="ac3-hero ac3-generated-hero" style="--ac3-hero-bg:url(\'{escape(hero_image, quote=True)}\')">',
            '  <div class="ac3-hero-media">',
            '    <div class="ac3-hero-content">',
            '      <div class="ac3-hero-badges">',
            '        <span class="ac3-eyebrow">투명한 정찰제</span>',
            '        <span class="ac3-eyebrow">최고 사이즈</span>',
            '        <span class="ac3-eyebrow">즉시 초이스</span>',
            '        <span class="ac3-eyebrow">당일 예약</span>',
            '      </div>',
            f'      <h1 class="ac3-hero-title"><span class="ac3-title-line">{escape(page.area)}호빠</span> <span class="ac3-title-line"><span class="ac3-accent">방문 전</span> 확인사항</span></h1>',
            f'      <p class="ac3-hero-desc">{escape(desc)}</p>',
            '    </div>',
            '  </div>',
            '  <div class="ac3-hero-points">',
            '    <div class="ac3-point-card"><strong class="ac3-point-title">💎 합리적 가격</strong><span class="ac3-point-text">방문 전 주대 기준 확인</span></div>',
            '    <div class="ac3-point-card"><strong class="ac3-point-title">👑 에이스 확인</strong><span class="ac3-point-text">당일 초이스 라인업 확인</span></div>',
            '    <div class="ac3-point-card"><strong class="ac3-point-title">🔒 안심 예약</strong><span class="ac3-point-text">대기 없는 입장 흐름 안내</span></div>',
            '  </div>',
            '</section>',
        ]
    )


def preview_final_cta(page: PageInput) -> str:
    quote = f"오늘 {page.area} 호빠 방문을 고민 중이라면 가격만 보기보다 주대, TC, 룸 컨디션, 초이스 흐름을 함께 확인하세요. 현재 가능한 조건을 솔직하게 안내해 드립니다."
    return "\n".join(
        [
            '<section id="ac3-cta" class="ac3-section ac3-generated-section ac3-generated-section-cta ac3-section-cta">',
            '<div class="ac3-final-card">',
            '<div class="ac3-final-panel">',
            f'<blockquote class="ac3-final-quote"><p>{escape(quote)}</p></blockquote>',
            '<div class="ac3-final-inline-cta"><div class="ac3-inline-cta"><a class="ac3-cta-main" href="#">실시간 예약하기</a></div></div>',
            "</div>",
            '<div class="ac3-final-divider"></div>',
            '<div class="ac3-cta-related" aria-label="관련 내부링크"><div class="ac3-cta-related-title">📍 다른 지역도 찾으시나요?</div><div class="ac3-cta-links"><a class="ac3-link-chip ac3-link-chip-parent" href="#">전북 전체</a><a class="ac3-link-chip" href="#">전주</a><a class="ac3-link-chip" href="#">익산</a><a class="ac3-link-chip" href="#">군산</a><a class="ac3-link-chip" href="#">완주</a></div></div>',
            "</div>",
            "</section>",
        ]
    )


def preview_topbar(page: PageInput) -> str:
    return "\n".join(
        [
            '<header class="ac3-topbar"><div class="ac3-container ac3-topbar-inner">',
            '<div class="ac3-brand"><div class="ac3-brand-badge" aria-hidden="true">💎</div><div class="ac3-brand-text">',
            f'<div class="ac3-brand-title">{escape(page.title)}</div>',
            '</div></div><nav class="ac3-nav" aria-label="AC3 섹션 이동">',
            '<a class="ac3-nav-link" href="#ac3-business">system</a><a class="ac3-nav-link" href="#ac3-check">check</a><a class="ac3-nav-link" href="#ac3-case">case</a><a class="ac3-nav-link" href="#ac3-cta">contact</a>',
            '</nav></div></header>',
        ]
    )


def preview_shell(content: str, page: PageInput) -> str:
    inner = content.replace("[ac3]", "").replace("[/ac3]", "").strip()
    return "\n".join(
        [
            '<div class="ac3-root ac3-root-has-cta ac3-generated-root"><div class="ac3-wrap">',
            preview_topbar(page),
            preview_intro_section(page),
            '<main id="ac3-body" class="ac3-container">',
            inner,
            preview_final_cta(page),
            "</main>",
            "</div></div>",
            '<div class="ac3-floating-cta" aria-label="고정 문의 버튼"><a class="ac3-floating-link ac3-floating-link-sub" href="#">💬 문자하기</a><a class="ac3-floating-link ac3-floating-link-main" href="#">📞 전화연결</a></div>',
        ]
    )


def main() -> None:
    php = (ROOT / "ac3-lite.php").read_text(encoding="utf-8")
    css = extract_block(php, "CSS")
    js = extract_block(php, "JS")

    page = PageInput(
        slug="all-sections-preview",
        title="전체 섹션 디자인 미리보기",
        area="전주",
        service_type="가게",
        price="10만원 대",
        tc="3",
        shop_name="전주 프라이빗",
        phone="010-0000-0000",
        image_urls=[
            "https://allchoice.co.kr/wp-content/uploads/2026/06/bg3.webp",
            "https://allchoice.co.kr/wp-content/uploads/2026/06/bg1.webp",
            "https://allchoice.co.kr/wp-content/uploads/2026/06/bg5.webp",
            "https://allchoice.co.kr/wp-content/uploads/2026/06/bg6.webp",
            "https://allchoice.co.kr/wp-content/uploads/2026/06/bg4.webp",
            "https://allchoice.co.kr/wp-content/uploads/2026/06/bg2.webp",
        ],
        address="전북 전주시 완산구 중심상권",
        hours="21:00 ~ 07:00",
        shop_feature="룸티 및 기타 추가비용 없음",
        landmarks=["전주한옥마을", "객리단길", "전주역"],
        near=["익산", "군산", "완주"],
        subregions=["완산구", "덕진구", "객사"],
    )
    plan = choose_plan(page)
    generated = DryRunProvider().generate(page, plan)
    detail_examples = [
        detail_preview_section("care_pickup", "설명형", 0),
        detail_preview_section("lineup", "설명형", 1),
        detail_preview_section("no_bad_price", "설명형", 2),
        detail_preview_section("dispatch_speed", "설명형", 3),
    ]
    preview_sections = []
    detail_inserted = False
    for section in generated.get("sections", []):
        section_id = str(section.get("id") or "") if isinstance(section, dict) else ""
        if section_id in COMMON_DETAIL_SECTIONS:
            if not detail_inserted:
                preview_sections.extend(detail_examples)
                detail_inserted = True
            continue
        preview_sections.append(section)
    generated["sections"] = preview_sections
    content = preview_shell(render_content(page, plan, generated, {}), page)

    html = "\n".join(
        [
            "<!doctype html>",
            '<html lang="ko">',
            "<head>",
            '<meta charset="utf-8">',
            '<meta name="viewport" content="width=device-width, initial-scale=1">',
            "<title>AC3 전체 섹션 디자인 미리보기</title>",
            "<style>",
            css,
            "</style>",
            "</head>",
            '<body class="ac3-page">',
            content,
            "<script>",
            js,
            "</script>",
            "</body>",
            "</html>",
        ]
    )

    out = ROOT / "results" / "html" / "all-sections-preview.html"
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(html, encoding="utf-8")
    print(out)


if __name__ == "__main__":
    main()
