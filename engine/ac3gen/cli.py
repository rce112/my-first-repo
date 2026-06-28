from __future__ import annotations

import argparse
import csv
import json
import sys
from pathlib import Path

from .fields import page_from_row
from .planner import choose_plan
from .prompts import build_prompt_payload
from .providers import ProviderError, provider_from_name
from .render import build_manifest_item, render_content, strip_html, write_json
from .similarity import find_similar
from .uploader import UploadError, upload_manifest


def load_config(path: Path) -> dict:
    if not path.exists():
        return {}
    return json.loads(path.read_text(encoding="utf-8"))


def read_rows(path: Path) -> list[dict]:
    with path.open("r", encoding="utf-8-sig", newline="") as handle:
        reader = csv.DictReader(handle)
        return [dict(row) for row in reader]


def ensure_dirs(out_dir: Path) -> tuple[Path, Path]:
    html_dir = out_dir / "html"
    json_dir = out_dir / "json"
    html_dir.mkdir(parents=True, exist_ok=True)
    json_dir.mkdir(parents=True, exist_ok=True)
    return html_dir, json_dir


def command_generate(args: argparse.Namespace) -> int:
    input_path = Path(args.input)
    out_dir = Path(args.out)
    config = load_config(Path(args.config))
    section_count = config.get("variable_section_count", {})
    min_count = int(args.min_sections or section_count.get("min", 2))
    max_count = int(args.max_sections or section_count.get("max", 3))
    threshold = float(args.similarity_threshold or config.get("similarity_threshold", 0.72))

    provider = provider_from_name(args.provider)
    rows = read_rows(input_path)
    html_dir, json_dir = ensure_dirs(out_dir)
    manifest_path = out_dir / "upload_manifest.jsonl"
    existing_texts: dict[str, str] = {}
    manifest_items: list[dict] = []

    for row in rows:
        page = page_from_row(row)
        plan = choose_plan(page, min_count=min_count, max_count=max_count)
        try:
            generated = provider.generate(page, plan)
        except ProviderError as exc:
            print(f"[ERROR] {page.slug}: {exc}", file=sys.stderr)
            return 1

        generated["prompt_payload"] = build_prompt_payload(page, plan)
        html = render_content(page, plan, generated, config)
        plain = strip_html(html)
        similar = find_similar(page.slug, plain, existing_texts, threshold)
        generated["similarity_warnings"] = similar
        existing_texts[page.slug] = plain

        html_path = html_dir / f"{page.slug}.html"
        json_path = json_dir / f"{page.slug}.json"
        html_path.write_text(html, encoding="utf-8")
        write_json(json_path, generated)

        item = build_manifest_item(page, plan, generated, html_path, json_path)
        item["similarity_warnings"] = similar
        manifest_items.append(item)

        warning_text = f" warnings={len(similar)}" if similar else ""
        print(f"[OK] {page.slug} sections={len(generated.get('sections', []))}{warning_text}")

    with manifest_path.open("w", encoding="utf-8", newline="\n") as handle:
        for item in manifest_items:
            handle.write(json.dumps(item, ensure_ascii=False) + "\n")

    print(f"[DONE] manifest={manifest_path}")
    return 0


def command_upload(args: argparse.Namespace) -> int:
    try:
        results = upload_manifest(
            Path(args.manifest),
            base_url=args.base_url,
            username=args.username,
            app_password=args.app_password,
            post_type=args.post_type,
            status=args.status,
        )
    except UploadError as exc:
        print(f"[ERROR] {exc}", file=sys.stderr)
        return 1

    for result in results:
        print(json.dumps(result, ensure_ascii=False))
    return 0


def build_parser() -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(prog="ac3gen")
    sub = parser.add_subparsers(dest="command", required=True)

    generate = sub.add_parser("generate", help="Generate AC3 page content")
    generate.add_argument("--input", required=True, help="Input CSV path")
    generate.add_argument("--out", default="outputs", help="Output directory")
    generate.add_argument("--config", default="config.json", help="Config JSON path")
    generate.add_argument("--provider", default="dry-run", choices=["dry-run", "gemini"], help="Content provider")
    generate.add_argument("--min-sections", type=int, default=0, help="Minimum variable sections")
    generate.add_argument("--max-sections", type=int, default=0, help="Maximum variable sections")
    generate.add_argument("--similarity-threshold", type=float, default=0, help="Similarity warning threshold")
    generate.set_defaults(func=command_generate)

    upload = sub.add_parser("upload", help="Upload generated HTML via WordPress REST API")
    upload.add_argument("--manifest", required=True, help="upload_manifest.jsonl path")
    upload.add_argument("--base-url", default="", help="WordPress base URL")
    upload.add_argument("--username", default="", help="WordPress username")
    upload.add_argument("--app-password", default="", help="WordPress application password")
    upload.add_argument("--post-type", default="pages", help="REST post type endpoint, e.g. pages or posts")
    upload.add_argument("--status", default="draft", help="Post status")
    upload.set_defaults(func=command_upload)

    return parser


def main(argv: list[str] | None = None) -> int:
    parser = build_parser()
    args = parser.parse_args(argv)
    return int(args.func(args))


if __name__ == "__main__":
    raise SystemExit(main())
