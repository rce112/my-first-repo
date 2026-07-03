from __future__ import annotations

import hashlib
import re


def stable_index(seed: str, count: int) -> int:
    if count <= 0:
        return 0
    digest = hashlib.sha256(seed.encode("utf-8")).hexdigest()
    return int(digest[:16], 16) % count


def resolve_spintax(text: str, seed: str) -> str:
    result = str(text or "")
    pattern = re.compile(r"\{([^{}]*\|[^{}]*)\}")
    guard = 0
    while guard < 30:
        match = pattern.search(result)
        if not match:
            break
        options = [item.strip() for item in match.group(1).split("|") if item.strip()]
        replacement = options[stable_index(f"{seed}:{guard}:{match.group(0)}", len(options))] if options else ""
        result = result[: match.start()] + replacement + result[match.end() :]
        guard += 1
    return result


def apply_tokens(text: str, tokens: dict[str, str], seed: str) -> str:
    result = str(text or "")
    for key, value in tokens.items():
        result = result.replace("{" + key + "}", str(value or ""))
    return resolve_spintax(result, seed)
