from __future__ import annotations

import argparse
import csv
import json
import os
import sys
import time
from pathlib import Path

from .fields import default_image_alt, page_from_row
from .infra.image_assets import ImageAssetError, generate_page_image
from .planner import choose_plan
from .prompts import build_prompt_payload
from .providers import ProviderError, provider_from_name
from .region_context import RegionContextError, ensure_region_context
from .render import build_manifest_item, render_content, strip_html, write_json
from .infra.similarity import find_similar
from .infra.uploader import UploadError, upload_manifest, upload_media_file


ACTIVE_STATUS_VALUES = {"", "todo", "retry", "수정", "재작업"}
DONE_STATUS = "O"
RETRY_STATUS = "retry"
CSV_IMAGE_FIELDS = ["image_urls", "wp_media_id", "wp_media_url", "wp_media_alt"]
INTERNAL_IMAGE_FIELDS = ["image_text", "local_image_path", "wp_media_id", "wp_media_url", "wp_media_alt", "image_urls"]


def load_config(path: Path) -> dict:
    if not path.exists():
        return {}
    return json.loads(path.read_text(encoding="utf-8"))


def read_rows(path: Path) -> list[dict]:
    with path.open("r", encoding="utf-8-sig", newline="") as handle:
        reader = csv.DictReader(handle)
        return [dict(row) for row in reader]


def row_status(row: dict) -> str:
    return str(row.get("status") or row.get("상태") or "").strip()


def row_is_active(row: dict) -> bool:
    return row_status(row).lower() in ACTIVE_STATUS_VALUES


def active_rows(rows: list[dict]) -> list[dict]:
    return [row for row in rows if row_is_active(row)]


def read_rows_with_headers(path: Path) -> tuple[list[dict], list[str]]:
    with path.open("r", encoding="utf-8-sig", newline="") as handle:
        reader = csv.DictReader(handle)
        return [dict(row) for row in reader], list(reader.fieldnames or [])


def write_rows(path: Path, rows: list[dict], fieldnames: list[str]) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    with path.open("w", encoding="utf-8-sig", newline="") as handle:
        writer = csv.DictWriter(handle, fieldnames=fieldnames, extrasaction="ignore")
        writer.writeheader()
        writer.writerows(rows)


def ensure_dirs(out_dir: Path) -> tuple[Path, Path]:
    html_dir = out_dir / "html"
    json_dir = out_dir / "json"
    html_dir.mkdir(parents=True, exist_ok=True)
    json_dir.mkdir(parents=True, exist_ok=True)
    return html_dir, json_dir


def generation_options(args: argparse.Namespace, config: dict) -> tuple[int, int, float, int]:
    section_count = config.get("variable_section_count", {})
    min_count = int(getattr(args, "min_sections", 0) or section_count.get("min", 2))
    max_count = int(getattr(args, "max_sections", 0) or section_count.get("max", 3))
    threshold = float(getattr(args, "similarity_threshold", 0) or config.get("similarity_threshold", 0.72))
    max_attempts = int(getattr(args, "similarity_max_attempts", 0) or config.get("similarity_max_attempts", 3))
    return min_count, max_count, threshold, max(1, max_attempts)


def region_context_path(config: dict) -> Path:
    return Path(str(config.get("region_context_path") or "engine/region_context.json"))


def elapsed(start: float) -> str:
    return f"{time.monotonic() - start:.1f}s"


def load_similarity_baseline(html_dir: Path) -> dict[str, str]:
    existing: dict[str, str] = {}
    for html_path in sorted(html_dir.glob("*.html")):
        if not html_path.is_file():
            continue
        plain = strip_html(html_path.read_text(encoding="utf-8", errors="ignore"))
        if plain:
            existing[html_path.stem] = plain
    return existing


def generate_rows(rows: list[dict], out_dir: Path, config: dict, provider_name: str, min_count: int, max_count: int, threshold: float, max_attempts: int) -> tuple[Path, list[dict], list[dict]]:
    provider = provider_from_name(provider_name)
    context_path = region_context_path(config)
    html_dir, json_dir = ensure_dirs(out_dir)
    manifest_path = out_dir / "upload_manifest.jsonl"
    existing_texts = load_similarity_baseline(html_dir)
    manifest_items: list[dict] = []
    failed_items: list[dict] = []
    if existing_texts:
        print(f"[SIMILARITY] baseline={len(existing_texts)} html_dir={html_dir}", flush=True)

    total = len(rows)
    for index, row in enumerate(rows, start=1):
        page = page_from_row(row)
        try:
            page.region_context, context_status = ensure_region_context(page, context_path, provider_name)
        except RegionContextError as exc:
            raise ProviderError(f"{page.slug}: {exc}") from exc
        print(f"[REGION] {index}/{total} {page.slug}: {context_status} {context_path}", flush=True)
        plan = choose_plan(page, min_count=min_count, max_count=max_count)
        row_start = time.monotonic()
        accepted: tuple[dict, str, str, list[dict], int] | None = None
        last_similar: list[dict] = []
        print(f"[GEN] {index}/{total} {page.slug}: start", flush=True)

        for attempt in range(1, max_attempts + 1):
            attempt_start = time.monotonic()
            print(f"[GEN] {index}/{total} {page.slug}: attempt {attempt}/{max_attempts} requesting {provider_name}", flush=True)
            try:
                generated = provider.generate(page, plan)
            except ProviderError as exc:
                raise ProviderError(f"{page.slug}: {exc}") from exc

            generated["prompt_payload"] = build_prompt_payload(page, plan)
            html = render_content(page, plan, generated, config)
            plain = strip_html(html)
            similar = find_similar(page.slug, plain, existing_texts, threshold)
            if similar:
                last_similar = similar
                top = similar[0]
                print(
                    f"[RETRY] {page.slug}: similarity {top['score']} with {top['slug']} after {elapsed(attempt_start)}",
                    flush=True,
                )
                continue

            accepted = (generated, html, plain, similar, attempt)
            break

        if accepted is None:
            top = last_similar[0] if last_similar else {"slug": "unknown", "score": 0}
            row["status"] = RETRY_STATUS
            failed = {
                "slug": page.slug,
                "reason": "similarity",
                "score": top["score"],
                "similar_slug": top["slug"],
                "threshold": threshold,
                "attempts": max_attempts,
            }
            failed_items.append(failed)
            print(
                f"[FAIL] {page.slug}: similarity {top['score']} with {top['slug']} stayed above {threshold} after {max_attempts} attempts; status={RETRY_STATUS}",
                flush=True,
            )
            continue

        generated, html, plain, similar, attempt = accepted
        generated["similarity_retries"] = attempt - 1
        existing_texts[page.slug] = plain

        html_path = html_dir / f"{page.slug}.html"
        json_path = json_dir / f"{page.slug}.json"
        html_path.write_text(html, encoding="utf-8")
        write_json(json_path, generated)

        item = build_manifest_item(page, plan, generated, html_path, json_path)
        item["similarity_retries"] = attempt - 1
        manifest_items.append(item)

        retry_text = f" retries={attempt - 1}" if attempt > 1 else ""
        print(f"[OK] {page.slug} sections={len(generated.get('sections', []))}{retry_text} time={elapsed(row_start)}", flush=True)

    with manifest_path.open("w", encoding="utf-8", newline="\n") as handle:
        for item in manifest_items:
            handle.write(json.dumps(item, ensure_ascii=False) + "\n")

    print(f"[DONE] manifest={manifest_path} accepted={len(manifest_items)} failed={len(failed_items)}")
    return manifest_path, manifest_items, failed_items


def command_generate(args: argparse.Namespace) -> int:
    input_path = Path(args.input)
    out_dir = Path(args.out)
    config = load_config(Path(args.config))
    min_count, max_count, threshold, max_attempts = generation_options(args, config)
    rows, fieldnames = read_rows_with_headers(input_path)
    rows_to_process = active_rows(rows)
    if not rows_to_process:
        print("[SKIP] no rows with empty status")
        return 0

    try:
        _manifest_path, _items, failed_items = generate_rows(rows_to_process, out_dir, config, args.provider, min_count, max_count, threshold, max_attempts)
    except ProviderError as exc:
        print(f"[ERROR] {exc}", file=sys.stderr)
        return 1
    if failed_items:
        fieldnames = ensure_fieldnames(fieldnames, ["status"])
        write_rows(Path(args.write_csv or input_path), rows, fieldnames)
        print(f"[DONE] generated with similarity_failures={len(failed_items)}", flush=True)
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

def ensure_fieldnames(fieldnames: list[str], extra_fields: list[str]) -> list[str]:
    updated = list(fieldnames)
    for field in extra_fields:
        if field not in updated:
            updated.append(field)
    return updated


def prepare_page_images(
    rows: list[dict],
    config: dict,
    out_dir: Path,
    image_out_arg: str = "",
    upload: bool = False,
    base_url: str = "",
    username: str = "",
    app_password: str = "",
) -> tuple[int, int]:
    image_out = Path(image_out_arg or config.get("image_output_dir") or (out_dir / "images"))
    processed = 0
    skipped = 0
    total = len(rows)
    for index, row in enumerate(rows, start=1):
        page = page_from_row(row)
        image_start = time.monotonic()
        if page.image_urls:
            skipped += 1
            print(f"[IMAGE] {index}/{total} {page.slug}: skipped existing image_urls", flush=True)
            continue

        image_info: dict[str, str] = {}
        local_image_path = str(row.get("local_image_path") or "").strip()
        if local_image_path and Path(local_image_path).exists():
            image_info["local_image_path"] = local_image_path
            print(f"[IMAGE] {index}/{total} {page.slug}: using local image {local_image_path}", flush=True)
        else:
            print(f"[IMAGE] {index}/{total} {page.slug}: generating local image", flush=True)
            image_info = generate_page_image(page, image_out, config)
            row["image_text"] = image_info["image_text"]
            row["local_image_path"] = image_info["local_image_path"]

        if upload:
            print(f"[IMAGE] {index}/{total} {page.slug}: uploading media", flush=True)
            media_alt = default_image_alt(page, 1, 1)
            media = upload_media_file(base_url, username, app_password, Path(image_info["local_image_path"]), alt_text=media_alt)
            row["wp_media_id"] = str(media["id"])
            row["wp_media_url"] = media["url"]
            row["wp_media_alt"] = media_alt
            row["image_urls"] = media["url"]
            if media.get("alt_warning"):
                print(f"[IMAGE] {index}/{total} {page.slug}: media alt warning={media['alt_warning']}", flush=True)
            print(f"[IMAGE] {index}/{total} {page.slug}: uploaded media_id={media['id']} time={elapsed(image_start)}", flush=True)
        else:
            print(f"[IMAGE] {index}/{total} {page.slug}: generated {image_info['local_image_path']} time={elapsed(image_start)}", flush=True)
        processed += 1
    return processed, skipped


def command_images(args: argparse.Namespace) -> int:
    input_path = Path(args.input)
    out_dir = Path(args.out)
    config = load_config(Path(args.config))
    rows, fieldnames = read_rows_with_headers(input_path)
    rows_to_process = active_rows(rows)
    fieldnames = ensure_fieldnames(fieldnames, CSV_IMAGE_FIELDS)
    write_csv = Path(args.write_csv or input_path)
    if not rows_to_process:
        write_rows(write_csv, rows, fieldnames)
        print(f"[SKIP] no rows with empty status csv={write_csv}")
        return 0
    upload = bool(args.upload)
    base_url = args.base_url or os.getenv("WP_BASE_URL", "")
    username = args.username or os.getenv("WP_USERNAME", "")
    app_password = args.app_password or os.getenv("WP_APP_PASSWORD", "")
    if upload and (not base_url or not username or not app_password):
        print("[ERROR] --upload requires WP_BASE_URL, WP_USERNAME, WP_APP_PASSWORD", file=sys.stderr)
        return 1

    try:
        processed, skipped = prepare_page_images(
            rows_to_process,
            config,
            out_dir,
            image_out_arg=args.image_out,
            upload=upload,
            base_url=base_url,
            username=username,
            app_password=app_password,
        )
    except (ImageAssetError, UploadError) as exc:
        print(f"[ERROR] {exc}", file=sys.stderr)
        return 1

    write_rows(write_csv, rows, fieldnames)
    print(f"[DONE] processed={processed} skipped={skipped} csv={write_csv}")
    return 0


def command_publish(args: argparse.Namespace) -> int:
    input_path = Path(args.input)
    out_dir = Path(args.out)
    config = load_config(Path(args.config))
    wp_config = config.get("wordpress", {}) if isinstance(config.get("wordpress"), dict) else {}
    base_url = args.base_url or os.getenv("WP_BASE_URL", "")
    username = args.username or os.getenv("WP_USERNAME", "")
    app_password = args.app_password or os.getenv("WP_APP_PASSWORD", "")
    post_type = args.post_type or str(wp_config.get("post_type") or "pages")
    status = args.status or str(wp_config.get("status") or "draft")
    if not base_url or not username or not app_password:
        print("[ERROR] publish requires WP_BASE_URL, WP_USERNAME, WP_APP_PASSWORD", file=sys.stderr)
        return 1

    rows, fieldnames = read_rows_with_headers(input_path)
    rows_to_process = active_rows(rows)
    fieldnames = ensure_fieldnames(fieldnames, [*CSV_IMAGE_FIELDS, "status"])
    write_csv = Path(args.write_csv or input_path)
    if not rows_to_process:
        write_rows(write_csv, rows, fieldnames)
        print(f"[SKIP] no rows with empty status csv={write_csv}")
        return 0

    try:
        processed, skipped = prepare_page_images(
            rows_to_process,
            config,
            out_dir,
            image_out_arg=args.image_out,
            upload=True,
            base_url=base_url,
            username=username,
            app_password=app_password,
        )
    except (ImageAssetError, UploadError) as exc:
        print(f"[ERROR] {exc}", file=sys.stderr)
        return 1

    write_rows(write_csv, rows, fieldnames)
    print(f"[DONE] images processed={processed} skipped={skipped} csv={write_csv}")

    min_count, max_count, threshold, max_attempts = generation_options(args, config)
    try:
        print("[PUBLISH] Generating Gemini HTML", flush=True)
        manifest_path, items, failed_items = generate_rows(rows_to_process, out_dir, config, args.provider, min_count, max_count, threshold, max_attempts)
        if failed_items:
            write_rows(write_csv, rows, fieldnames)
        results = []
        if items:
            print("[PUBLISH] Uploading WordPress drafts", flush=True)
            results = upload_manifest(
                manifest_path,
                base_url=base_url,
                username=username,
                app_password=app_password,
                post_type=post_type,
                status=status,
            )
        else:
            print("[PUBLISH] no accepted items to upload", flush=True)
    except (ProviderError, UploadError) as exc:
        print(f"[ERROR] {exc}", file=sys.stderr)
        return 1

    rows_by_slug = {str(row.get("slug") or ""): row for row in rows_to_process}
    for result in results:
        row = rows_by_slug.get(str(result.get("slug") or ""))
        if row is not None:
            row["status"] = DONE_STATUS
        print(json.dumps(result, ensure_ascii=False))
    for failed in failed_items:
        print(json.dumps(failed, ensure_ascii=False))
    write_rows(write_csv, rows, fieldnames)
    print(f"[DONE] uploaded={len(results)} failed={len(failed_items)} status={status} csv={write_csv}")
    return 0


def build_parser() -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(prog="ac3gen")
    sub = parser.add_subparsers(dest="command", required=True)

    generate = sub.add_parser("generate", help="Generate AC3 page content")
    generate.add_argument("--input", required=True, help="Input CSV path")
    generate.add_argument("--out", default="outputs", help="Output directory")
    generate.add_argument("--config", default="config.json", help="Config JSON path")
    generate.add_argument("--provider", default="dry-run", choices=["dry-run", "gemini"], help="Content provider")
    generate.add_argument("--write-csv", default="", help="CSV path to write retry statuses; defaults to the input CSV")
    generate.add_argument("--min-sections", type=int, default=0, help="Minimum variable sections")
    generate.add_argument("--max-sections", type=int, default=0, help="Maximum variable sections")
    generate.add_argument("--similarity-threshold", type=float, default=0, help="Similarity retry threshold")
    generate.add_argument("--similarity-max-attempts", type=int, default=0, help="Maximum retries when generated content is too similar")
    generate.set_defaults(func=command_generate)

    upload = sub.add_parser("upload", help="Upload generated HTML via WordPress REST API")
    upload.add_argument("--manifest", required=True, help="upload_manifest.jsonl path")
    upload.add_argument("--base-url", default="", help="WordPress base URL")
    upload.add_argument("--username", default="", help="WordPress username")
    upload.add_argument("--app-password", default="", help="WordPress application password")
    upload.add_argument("--post-type", default="pages", help="REST post type endpoint, e.g. pages or posts")
    upload.add_argument("--status", default="draft", help="Post status")
    upload.set_defaults(func=command_upload)

    images = sub.add_parser("images", help="Generate optional page images and update the input CSV")
    images.add_argument("--input", required=True, help="Input CSV path")
    images.add_argument("--out", default="outputs", help="Output directory")
    images.add_argument("--config", default="config.json", help="Config JSON path")
    images.add_argument("--image-out", default="", help="Generated local image directory")
    images.add_argument("--write-csv", default="", help="CSV path to write; defaults to the input CSV")
    images.add_argument("--upload", action="store_true", help="Upload generated images to WordPress media")
    images.add_argument("--base-url", default="", help="WordPress base URL")
    images.add_argument("--username", default="", help="WordPress username")
    images.add_argument("--app-password", default="", help="WordPress application password")
    images.set_defaults(func=command_images)

    publish = sub.add_parser("publish", help="Generate image, Gemini HTML, and WordPress draft pages")
    publish.add_argument("--input", required=True, help="Input CSV path")
    publish.add_argument("--out", default="outputs", help="Output directory")
    publish.add_argument("--config", default="config.json", help="Config JSON path")
    publish.add_argument("--provider", default="gemini", choices=["dry-run", "gemini"], help="Content provider")
    publish.add_argument("--image-out", default="", help="Generated local image directory")
    publish.add_argument("--write-csv", default="", help="CSV path to write; defaults to the input CSV")
    publish.add_argument("--base-url", default="", help="WordPress base URL")
    publish.add_argument("--username", default="", help="WordPress username")
    publish.add_argument("--app-password", default="", help="WordPress application password")
    publish.add_argument("--post-type", default="", help="REST post type endpoint, e.g. pages or posts")
    publish.add_argument("--status", default="", help="Post status; defaults to config wordpress.status")
    publish.add_argument("--min-sections", type=int, default=0, help="Minimum variable sections")
    publish.add_argument("--max-sections", type=int, default=0, help="Maximum variable sections")
    publish.add_argument("--similarity-threshold", type=float, default=0, help="Similarity retry threshold")
    publish.add_argument("--similarity-max-attempts", type=int, default=0, help="Maximum retries when generated content is too similar")
    publish.set_defaults(func=command_publish)

    return parser


def main(argv: list[str] | None = None) -> int:
    parser = build_parser()
    args = parser.parse_args(argv)
    return int(args.func(args))


if __name__ == "__main__":
    raise SystemExit(main())
