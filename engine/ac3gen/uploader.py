from __future__ import annotations

import base64
import json
import os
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


def endpoint(base_url: str, post_type: str, post_id: str = "") -> str:
    base = base_url.rstrip("/")
    path = f"/wp-json/wp/v2/{post_type.strip('/')}"
    if post_id:
        path += "/" + urllib.parse.quote(str(post_id), safe="")
    return base + path


def load_manifest(path: Path) -> list[dict[str, Any]]:
    items: list[dict[str, Any]] = []
    for line in path.read_text(encoding="utf-8").splitlines():
        line = line.strip()
        if line:
            items.append(json.loads(line))
    return items


def upload_item(item: dict[str, Any], base_url: str, username: str, app_password: str, post_type: str = "pages", status: str = "draft") -> dict:
    html_path = Path(item["html_path"])
    content = html_path.read_text(encoding="utf-8")
    body: dict[str, Any] = {
        "title": item.get("title", ""),
        "slug": item.get("slug", ""),
        "content": content,
        "status": status,
    }
    post_id = str(item.get("post_id") or "").strip()
    url = endpoint(base_url, post_type, post_id)
    request = urllib.request.Request(
        url,
        data=json.dumps(body, ensure_ascii=False).encode("utf-8"),
        headers={
            "Authorization": auth_header(username, app_password),
            "Content-Type": "application/json",
        },
        method="POST",
    )
    try:
        with urllib.request.urlopen(request, timeout=60) as response:
            return json.loads(response.read().decode("utf-8"))
    except urllib.error.HTTPError as exc:
        detail = exc.read().decode("utf-8", errors="replace")
        raise UploadError(f"WordPress HTTP {exc.code}: {detail}") from exc
    except urllib.error.URLError as exc:
        raise UploadError(f"WordPress request failed: {exc}") from exc


def upload_manifest(manifest_path: Path, base_url: str | None = None, username: str | None = None, app_password: str | None = None, post_type: str = "pages", status: str = "draft") -> list[dict]:
    base_url = base_url or os.getenv("WP_BASE_URL", "")
    username = username or os.getenv("WP_USERNAME", "")
    app_password = app_password or os.getenv("WP_APP_PASSWORD", "")
    if not base_url or not username or not app_password:
        raise UploadError("WP_BASE_URL, WP_USERNAME, and WP_APP_PASSWORD are required")
    results = []
    for item in load_manifest(manifest_path):
        result = upload_item(item, base_url, username, app_password, post_type=post_type, status=status)
        results.append({"slug": item.get("slug", ""), "id": result.get("id"), "link": result.get("link")})
    return results
