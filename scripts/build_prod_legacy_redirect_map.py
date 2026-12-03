#!/usr/bin/env python3
"""Build zhiraf-ufa.ru legacy redirect inventory CSV (prod → new theme)."""
from __future__ import annotations

import csv
import re
import sys
import xml.etree.ElementTree as ET
from pathlib import Path
from urllib.parse import urlparse
from urllib.request import urlopen

ROOT = Path(__file__).resolve().parents[1]
URL_MAP = ROOT / "deliverables/zhiraf-ufa/url_map_zhiraf-ufa.ru.csv"
SEMANTIC = ROOT / "teya-memory/semantic-core/zhiraf-ufa-2026/06-url-map.csv"
OUT = ROOT / "deliverables/zhiraf-ufa/zhiraf-ufa-prod-legacy-redirects.csv"
PUBLIC = "https://zhiraf-ufa.ru"

# New theme serves these paths without redirect (virtual landings + core pages).
BLOG_SLUGS = (
    "kak-kupit-tur-v-ufe",
    "chto-vhodit-v-tur-vse-vklyucheno",
    "tury-s-detmi-iz-ufy",
    "turciya-ili-egipet-iz-ufy",
    "dokumenty-dlya-zagranicy-iz-ufy",
    "strahovka-i-rassrochka-na-tur",
)


def norm_path(path: str) -> str:
    path = (path or "").strip()
    if not path.startswith("/"):
        path = "/" + path
    return path.rstrip("/") or "/"


def abs_url(path: str) -> str:
    return PUBLIC.rstrip("/") + norm_path(path) + ("/" if norm_path(path) != "/" else "/")


def theme_native_paths() -> set[str]:
    native: set[str] = {
        "/",
        "/blog",
        "/kontakty",
        "/o-nas",
        "/politika-konfidenczialnosti",
        "/politika-cookies",
        "/tour",
        "/goryashchie-tury",
        "/vse-vklyucheno",
    }
    for slug in BLOG_SLUGS:
        native.add(f"/blog/{slug}")
    if SEMANTIC.is_file():
        with SEMANTIC.open(encoding="utf-8", newline="") as f:
            for row in csv.DictReader(f):
                if (row.get("url_status") or "").strip().lower() == "create":
                    native.add(norm_path(row.get("target_url", "")))
    return native


def fetch_sitemap_urls() -> list[str]:
    ns = {"sm": "http://www.sitemaps.org/schemas/sitemap/0.9"}
    try:
        index = urlopen(f"{PUBLIC}/wp-sitemap.xml", timeout=30).read()
    except OSError as e:
        print(f"WARN: sitemap fetch failed: {e}", file=sys.stderr)
        return []
    root = ET.fromstring(index)
    urls: list[str] = []
    for sub_el in root.findall("sm:sitemap", ns):
        loc = sub_el.find("sm:loc", ns)
        if loc is None or not loc.text:
            continue
        try:
            chunk = urlopen(loc.text, timeout=30).read()
        except OSError:
            continue
        doc = ET.fromstring(chunk)
        for u in doc.findall("sm:url", ns):
            u_loc = u.find("sm:loc", ns)
            if u_loc is not None and u_loc.text:
                urls.append(u_loc.text)
    return urls


def manual_redirects() -> list[tuple[str, str, str]]:
    """Extra paths not fully captured in url_map (precaution / sitemap gaps)."""
    return [
        ("/category/bez-rubriki/", "/blog/", "prod_category_orphan_to_blog"),
        ("/tour/egypt/", "/tour/egipet/", "english_slug_alias"),
        ("/tour/egipt/", "/tour/egipet/", "typo_slug_alias"),
    ]


def main() -> int:
    native = theme_native_paths()
    rows: dict[str, dict[str, str]] = {}

    def add(old_path: str, new_path: str, reason: str) -> None:
        old_n = norm_path(old_path)
        if old_n in native:
            return
        new_n = norm_path(new_path)
        if old_n == new_n:
            return
        key = abs_url(old_path)
        rows[key] = {
            "old_url": key,
            "new_url": abs_url(new_path) if new_path != "/" else f"{PUBLIC}/",
            "reason": reason,
        }

    if URL_MAP.is_file():
        with URL_MAP.open(encoding="utf-8", newline="") as f:
            for row in csv.DictReader(f):
                old_p = urlparse(row["old_url"]).path
                if row["action"] == "301":
                    new_p = urlparse(row["new_url_on_new_site"]).path
                    reason = row.get("type") or "url_map_301"
                    if reason == "media":
                        reason = "legacy_media_attachment_page"
                    if "elementor" in (row.get("title") or "").lower():
                        reason = "elementor_attachment_page"
                    add(old_p, new_p, reason)

    for url in fetch_sitemap_urls():
        old_p = urlparse(url).path
        if norm_path(old_p) in native:
            continue
        # Derive target from url_map patterns.
        if old_p.rstrip("/") == "/kontacty":
            add(old_p, "/kontakty/", "prod_page_typo_kontacty")
        elif old_p.rstrip("/") == "/rasskazy":
            add(old_p, "/blog/", "prod_legacy_post_archive")
        elif old_p.rstrip("/") in ("/tour/turkey", "/tour/uae", "/tour/tur-2"):
            pass  # already in url_map
        elif "/tip/" in old_p or old_p.rstrip("/") == "/author/admin":
            add(old_p, "/tour/" if "tip" in old_p else "/blog/", "prod_sitemap_taxonomy")

    for old_p, new_p, reason in manual_redirects():
        add(old_p, new_p, reason)

    if SEMANTIC.is_file():
        with SEMANTIC.open(encoding="utf-8", newline="") as f:
            for row in csv.DictReader(f):
                if (row.get("url_status") or "").strip().lower() != "redirect_301":
                    continue
                target = (row.get("target_url") or "").strip()
                notes = row.get("notes") or ""
                m = re.search(r"redirect_to=([^;]+)", notes)
                to = m.group(1).strip() if m else target
                # source path is target_url for redirect_301 rows like /tour/kitaj/sanya/
                add(target, to, "semantic_06_redirect_301")

    OUT.parent.mkdir(parents=True, exist_ok=True)
    ordered = sorted(rows.values(), key=lambda r: r["old_url"])
    with OUT.open("w", encoding="utf-8", newline="") as f:
        w = csv.DictWriter(f, fieldnames=["old_url", "new_url", "reason"])
        w.writeheader()
        w.writerows(ordered)

    print(f"Wrote {len(ordered)} redirect rows → {OUT}")
    print(f"Theme native paths (no redirect): {len(native)}")
    native_in_inventory = 0
    if URL_MAP.is_file():
        with URL_MAP.open(encoding="utf-8", newline="") as f:
            for row in csv.DictReader(f):
                if row["action"] == "keep":
                    native_in_inventory += 1
    print(f"url_map keep (same path on new theme): {native_in_inventory}")
    return 0


if __name__ == "__main__":
    sys.exit(main())