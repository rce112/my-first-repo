from __future__ import annotations

import re


def normalize(text: str) -> str:
    return re.sub(r"\s+", " ", str(text or "").lower()).strip()


def shingles(text: str, size: int = 3) -> set[str]:
    words = normalize(text).split()
    if len(words) <= size:
        return {" ".join(words)} if words else set()
    return {" ".join(words[index : index + size]) for index in range(len(words) - size + 1)}


def jaccard(a: str, b: str, size: int = 3) -> float:
    left = shingles(a, size)
    right = shingles(b, size)
    if not left or not right:
        return 0.0
    return len(left & right) / len(left | right)


def find_similar(current_slug: str, current_text: str, existing: dict[str, str], threshold: float) -> list[dict]:
    warnings: list[dict] = []
    for slug, text in existing.items():
        if slug == current_slug:
            continue
        score = jaccard(current_text, text)
        if score >= threshold:
            warnings.append({"slug": slug, "score": round(score, 4)})
    return sorted(warnings, key=lambda item: item["score"], reverse=True)
