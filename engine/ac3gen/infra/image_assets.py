from __future__ import annotations

import importlib.util
import os
from pathlib import Path
from typing import Any

from ..fields import PageInput, clean_text, infer_area_from_title


LOCAL_IMAGE_GENERATOR = Path(__file__).resolve().parents[1] / "image_base" / "image generator.py"
LEGACY_IMAGE_GENERATOR = Path(r"C:\Users\smtp1\Documents\이미지생성\image generator.py")


class ImageAssetError(RuntimeError):
    pass


def image_generator_path(config: dict[str, Any] | None = None) -> Path:
    config = config or {}
    configured = (
        os.getenv("AC3_IMAGE_GENERATOR")
        or str(config.get("image_generator_path") or "")
        or str(LOCAL_IMAGE_GENERATOR if LOCAL_IMAGE_GENERATOR.exists() else LEGACY_IMAGE_GENERATOR)
    )
    return Path(configured)


def load_image_generator(config: dict[str, Any] | None = None):
    path = image_generator_path(config)
    if not path.exists():
        raise ImageAssetError(f"이미지 생성기를 찾지 못했습니다: {path}")
    spec = importlib.util.spec_from_file_location("ac3_external_image_generator", path)
    if spec is None or spec.loader is None:
        raise ImageAssetError(f"이미지 생성기를 불러올 수 없습니다: {path}")
    module = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(module)
    return module


def page_image_mode(page: PageInput) -> str:
    return "출장" if page.is_dispatch else "업소"


def page_image_keyword(page: PageInput) -> str:
    explicit = clean_text(page.source.get("image_keyword") or page.source.get("이미지키워드"))
    if explicit:
        return explicit
    title_keyword = infer_area_from_title(page.title)
    return title_keyword or clean_text(page.title) or clean_text(page.slug) or "호빠"


def generate_page_image(page: PageInput, output_dir: Path, config: dict[str, Any] | None = None) -> dict[str, str]:
    generator = load_image_generator(config)
    output_dir.mkdir(parents=True, exist_ok=True)
    mode = page_image_mode(page)
    keyword = page_image_keyword(page)
    try:
        text1, text2 = generator.build_image_texts(mode, keyword)
        image_path, quality = generator.generate_image(text1, text2, output_dir=str(output_dir))
    except Exception as exc:  # external generator raises RuntimeError/ValueError/Pillow errors
        raise ImageAssetError(str(exc)) from exc
    return {
        "mode": mode,
        "keyword": keyword,
        "image_text": f"{text1}|{text2}",
        "local_image_path": str(Path(image_path)),
        "quality": str(quality),
    }
