from __future__ import annotations

import re
from pathlib import Path

from ac3gen.fields import PageInput
from ac3gen.planner import FIXED_SECTIONS, VARIABLE_CANDIDATES, PagePlan
from ac3gen.providers import DryRunProvider
from ac3gen.render import COMMON_DETAIL_SECTIONS, render_content


ROOT = Path(__file__).resolve().parent.parent


def extract_block(source: str, name: str) -> str:
    match = re.search(rf"return <<<'{name}'\n(.*?)\n{name};", source, flags=re.S)
    if not match:
        raise RuntimeError(f"{name} block not found in ac3-lite.php")
    return match.group(1)


def main() -> None:
    php = (ROOT / "ac3-lite.php").read_text(encoding="utf-8")
    css = extract_block(php, "CSS")
    js = extract_block(php, "JS")

    page = PageInput(
        slug="all-sections-preview",
        title="전체 섹션 디자인 미리보기",
        area="전주",
        mode="가게",
        price="10만원 대",
        tc="3",
        shop_name="전주 프라이빗",
        phone="010-0000-0000",
        image_urls=[
            "https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-01.webp",
            "https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-02.webp",
            "https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-03.webp",
        ],
        address="전북 전주시 완산구 중심상권",
        hours="21:00 ~ 07:00",
        shop_feature="룸티 및 기타 추가비용 없음",
        landmarks=["전주한옥마을", "객리단길", "전주역"],
        near=["익산", "군산", "완주"],
        subregions=["완산구", "덕진구", "객사"],
        commercial=["직장인 회식이 잦은 상권이라 1차 후 늦은 시간 방문 문의가 많은 편입니다."],
    )
    plan = PagePlan(
        fixed_sections=FIXED_SECTIONS[:],
        variable_sections=VARIABLE_CANDIDATES[:],
        seed="all-sections-preview",
    )
    generated = DryRunProvider().generate(page, plan)
    for section in generated.get("sections", []):
        if isinstance(section, dict) and section.get("id") in COMMON_DETAIL_SECTIONS:
            section["description"] = "이곳에는 섹션 전체를 한 줄로 정리하는 예시 설명문이 들어갑니다."
    config = {
        "output_shortcodes": {
            "css": "",
            "cta": (
                '<div class="ac3-floating-cta" aria-label="고정 문의 버튼">'
                '<a class="ac3-floating-link ac3-floating-link-sub" href="#">💬 문자하기</a>'
                '<a class="ac3-floating-link ac3-floating-link-main" href="#">📞 전화연결</a>'
                "</div>"
            ),
            "links": (
                '<div class="ac3-link-card"><div class="ac3-link-list">'
                '<a class="ac3-link-chip ac3-link-chip-parent" href="#">전북 전체</a>'
                '<a class="ac3-link-chip" href="#">전주</a>'
                '<a class="ac3-link-chip" href="#">익산</a>'
                '<a class="ac3-link-chip" href="#">군산</a>'
                '<a class="ac3-link-chip" href="#">완주</a>'
                "</div></div>"
            ),
        }
    }
    content = render_content(page, plan, generated, config)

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
