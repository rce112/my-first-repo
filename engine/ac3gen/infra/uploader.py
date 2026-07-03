from __future__ import annotations

import base64
import json
import mimetypes
import os
import time
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path
from typing import Any


class UploadError(RuntimeError):
    pass


def auth_header(username: str, app_password: str) -> str:
    raw = f"{username}:{app_password}".encode("utf-8")
    return "Basic " + base64.b64encode(raw).decode("ascii")


def endpoint(base_url: str, post_type: str, post_id: str = "", query: dict[str, Any] | None = None) -> str:
    base = base_url.rstrip("/")
    path = f"/wp-json/wp/v2/{post_type.strip('/')}"
    if post_id:
        path += "/" + urllib.parse.quote(str(post_id), safe="")
    if query:
        path += "?" + urllib.parse.urlencode(query)
    return base + path


def media_endpoint(base_url: str) -> str:
    return base_url.rstrip("/") + "/wp-json/wp/v2/media"


def acf_endpoint(base_url: str, post_type: str, post_id: int | str) -> str:
    return base_url.rstrip("/") + f"/wp-json/acf/v3/{post_type.strip('/')}/{urllib.parse.quote(str(post_id), safe='')}"


def load_manifest(path: Path) -> list[dict[str, Any]]:
    items: list[dict[str, Any]] = []
    for line in path.read_text(encoding="utf-8").splitlines():
        line = line.strip()
        if line:
            items.append(json.loads(line))
    return items


def request_json(
    url: str,
    username: str,
    app_password: str,
    method: str = "GET",
    body: dict[str, Any] | None = None,
    timeout: int = 60,
) -> Any:
    data = json.dumps(body, ensure_ascii=False).encode("utf-8") if body is not None else None
    headers = {
        "Authorization": auth_header(username, app_password),
        "Accept": "application/json",
    }
    if body is not None:
        headers["Content-Type"] = "application/json"
    request = urllib.request.Request(url, data=data, headers=headers, method=method)
    try:
        with urllib.request.urlopen(request, timeout=timeout) as response:
            return json.loads(response.read().decode("utf-8"))
    except urllib.error.HTTPError as exc:
        detail = exc.read().decode("utf-8", errors="replace")
        raise UploadError(f"WordPress HTTP {exc.code}: {detail}") from exc
    except urllib.error.URLError as exc:
        raise UploadError(f"WordPress request failed: {exc}") from exc


def find_post_by_slug(base_url: str, username: str, app_password: str, slug: str, post_type: str = "pages") -> dict[str, Any] | None:
    slug = str(slug or "").strip()
    if not slug:
        return None
    data = request_json(
        endpoint(base_url, post_type, query={"slug": slug, "per_page": 1, "status": "any"}),
        username,
        app_password,
        method="GET",
    )
    if isinstance(data, list) and data:
        return data[0]
    return None


def resolve_parent_id(base_url: str, username: str, app_password: str, parent_slug: str, post_type: str = "pages") -> int:
    parent_slug = str(parent_slug or "").strip()
    if not parent_slug:
        return 0
    if parent_slug.isdigit():
        return int(parent_slug)
    parent = find_post_by_slug(base_url, username, app_password, parent_slug, post_type=post_type)
    if not parent:
        raise UploadError(f"Parent page not found by slug: {parent_slug}")
    parent_id = parent.get("id")
    if not parent_id:
        raise UploadError(f"Parent page response did not include id: {parent_slug}")
    return int(parent_id)


def update_acf_fields(item: dict[str, Any], base_url: str, username: str, app_password: str, post_id: int, post_type: str = "pages") -> str:
    fields = item.get("acf")
    if not isinstance(fields, dict) or not fields:
        return ""
    try:
        request_json(
            acf_endpoint(base_url, post_type, post_id),
            username,
            app_password,
            method="POST",
            body={"fields": fields},
        )
    except UploadError as exc:
        return str(exc)
    return ""


def upload_item(item: dict[str, Any], base_url: str, username: str, app_password: str, post_type: str = "pages", status: str = "draft", upsert_by_slug: bool = True) -> dict:
    html_path = Path(item["html_path"])
    content = html_path.read_text(encoding="utf-8")
    body: dict[str, Any] = {
        "title": item.get("title", ""),
        "slug": item.get("slug", ""),
        "content": content,
        "status": status,
    }
    post_id = str(item.get("post_id") or "").strip()
    if not post_id and upsert_by_slug:
        existing = find_post_by_slug(base_url, username, app_password, str(item.get("slug") or ""), post_type=post_type)
        if existing and existing.get("id"):
            post_id = str(existing["id"])

    parent_id = resolve_parent_id(base_url, username, app_password, str(item.get("parent_slug") or ""), post_type=post_type)
    if parent_id:
        body["parent"] = parent_id

    featured_media = str(item.get("featured_media") or "").strip()
    if featured_media.isdigit():
        body["featured_media"] = int(featured_media)

    if isinstance(item.get("acf"), dict) and item["acf"]:
        body["acf"] = item["acf"]
    if isinstance(item.get("meta"), dict) and item["meta"]:
        body["meta"] = item["meta"]

    url = endpoint(base_url, post_type, post_id)
    result = request_json(url, username, app_password, method="POST", body=body)
    post_id_value = int(result.get("id") or 0)
    acf_warning = update_acf_fields(item, base_url, username, app_password, post_id_value, post_type=post_type) if post_id_value else ""
    if acf_warning:
        result["acf_warning"] = acf_warning
    return result


def upload_media_file(base_url: str, username: str, app_password: str, image_path: Path, alt_text: str = "") -> dict[str, Any]:
    if not image_path.exists():
        raise UploadError(f"Image file not found: {image_path}")
    filename = image_path.name
    ascii_filename = "".join(ch if ord(ch) < 128 and ch not in '<>:"/\\|?*' else "_" for ch in filename).strip("._")
    if not ascii_filename:
        ascii_filename = "ac3-image" + (image_path.suffix if image_path.suffix else "")
    encoded_filename = urllib.parse.quote(filename, safe="")
    content_type = mimetypes.guess_type(filename)[0] or "application/octet-stream"
    request = urllib.request.Request(
        media_endpoint(base_url),
        data=image_path.read_bytes(),
        headers={
            "Authorization": auth_header(username, app_password),
            "Content-Disposition": f'attachment; filename="{ascii_filename}"; filename*=UTF-8\'\'{encoded_filename}',
            "Content-Type": content_type,
        },
        method="POST",
    )
    try:
        with urllib.request.urlopen(request, timeout=60) as response:
            payload = json.loads(response.read().decode("utf-8"))
    except urllib.error.HTTPError as exc:
        detail = exc.read().decode("utf-8", errors="replace")
        raise UploadError(f"WordPress media HTTP {exc.code}: {detail}") from exc
    except urllib.error.URLError as exc:
        raise UploadError(f"WordPress media request failed: {exc}") from exc

    media_id = payload.get("id")
    media_url = payload.get("source_url") or payload.get("guid", {}).get("rendered", "")
    if not media_id or not media_url:
        raise UploadError(f"WordPress media response did not include id/url: {payload}")
    alt_warning = ""
    alt_text = str(alt_text or "").strip()
    if alt_text:
        try:
            request_json(
                endpoint(base_url, "media", str(media_id)),
                username,
                app_password,
                method="POST",
                body={"alt_text": alt_text},
            )
        except UploadError as exc:
            alt_warning = str(exc)
    result = {"id": int(media_id), "url": str(media_url)}
    if alt_text:
        result["alt_text"] = alt_text
    if alt_warning:
        result["alt_warning"] = alt_warning
    return result


def upload_manifest(manifest_path: Path, base_url: str | None = None, username: str | None = None, app_password: str | None = None, post_type: str = "pages", status: str = "draft") -> list[dict]:
    base_url = base_url or os.getenv("WP_BASE_URL", "")
    username = username or os.getenv("WP_USERNAME", "")
    app_password = app_password or os.getenv("WP_APP_PASSWORD", "")
    if not base_url or not username or not app_password:
        raise UploadError("WP_BASE_URL, WP_USERNAME, and WP_APP_PASSWORD are required")
    results = []
    items = load_manifest(manifest_path)
    total = len(items)
    for index, item in enumerate(items, start=1):
        slug = str(item.get("slug") or "")
        start = time.monotonic()
        print(f"[UPLOAD] {index}/{total} {slug}: uploading {status}", flush=True)
        result = upload_item(item, base_url, username, app_password, post_type=post_type, status=status)
        output = {"slug": item.get("slug", ""), "id": result.get("id"), "link": result.get("link")}
        if result.get("acf_warning"):
            output["acf_warning"] = result["acf_warning"]
        results.append(output)
        print(f"[UPLOAD] {index}/{total} {slug}: done id={result.get('id')} time={time.monotonic() - start:.1f}s", flush=True)
    return results
