#!/usr/bin/env python3
"""Plan / execute WordPress DB cutover: b2b-tour.ru → zhiraf-ufa.ru (variant A).

**Not a deploy command.** Production import runs only when the owner has added
REG.RU secrets and explicitly approved merge/deploy.

Workflow (mirrors PROD-CUTOVER-CHECKLIST.md):
  1. export-b2b     — staging SQL dump via SSH (+ optional uploads manifest)
  2. transform      — domain search-replace on the dump (dry-run counts matches)
  3. backup-prod    — full prod DB dump before overwrite
  4. import-prod    — push transformed SQL to prod (blocked without --execute)

Never prints secret values.
"""
from __future__ import annotations

import argparse
import os
import re
import subprocess
import sys
from datetime import datetime, timezone
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
ARTIFACTS = ROOT / "deliverables/zhiraf-ufa/cutover-artifacts"

B2B_ENV = (
    "B2B_TOUR_SSH_HOST",
    "B2B_TOUR_SSH_USER",
)
B2B_ENV_OPTIONAL = ("B2B_TOUR_SSH_PORT", "B2B_TOUR_SSH_PASS", "B2B_TOUR_SSH_KEY_PATH", "B2B_TOUR_SSH_WP_ROOT")

PROD_ENV = (
    "ZHIRAF_UFA_SSH_HOST",
    "ZHIRAF_UFA_SSH_USER",
)
PROD_ENV_OPTIONAL = (
    "ZHIRAF_UFA_SSH_PORT",
    "ZHIRAF_UFA_SSH_PASS",
    "ZHIRAF_UFA_SSH_KEY_PATH",
    "ZHIRAF_UFA_SSH_WP_ROOT",
    "ZHIRAF_UFA_DB_HOST",
    "ZHIRAF_UFA_DB_NAME",
    "ZHIRAF_UFA_DB_USER",
    "ZHIRAF_UFA_DB_PASS",
)

FROM_HOSTS = ("https://b2b-tour.ru", "http://b2b-tour.ru", "b2b-tour.ru")
TO_HOSTS = ("https://zhiraf-ufa.ru", "http://zhiraf-ufa.ru", "zhiraf-ufa.ru")


def env_present(names: tuple[str, ...]) -> list[str]:
    return [n for n in names if os.environ.get(n, "").strip()]


def env_missing(names: tuple[str, ...]) -> list[str]:
    return [n for n in names if not os.environ.get(n, "").strip()]


def check_env(phase: str, required: tuple[str, ...], optional: tuple[str, ...]) -> int:
    miss = env_missing(required)
    print(f"=== {phase} env check ===")
    print(f"Required set: {len(required) - len(miss)}/{len(required)}")
    for name in required:
        print(f"  {name}: {'set' if name not in miss else 'MISSING'}")
    for name in optional:
        print(f"  {name} (optional): {'set' if name in env_present(optional) else '-'}")
    if miss:
        print(f"BLOCKER: missing {', '.join(miss)}", file=sys.stderr)
        return 1
    auth = env_present(("B2B_TOUR_SSH_PASS", "B2B_TOUR_SSH_KEY_PATH")) if phase.startswith("b2b") else env_present(
        ("ZHIRAF_UFA_SSH_PASS", "ZHIRAF_UFA_SSH_KEY_PATH")
    )
    if not auth:
        print("BLOCKER: need SSH pass or key path for this phase", file=sys.stderr)
        return 1
    return 0


def count_replacements(sql_text: str) -> dict[str, int]:
    counts: dict[str, int] = {}
    for old, new in zip(FROM_HOSTS, TO_HOSTS):
        counts[f"{old} → {new}"] = sql_text.count(old)
    # Serialized PHP strings often escape slashes.
    counts["b2b-tour.ru (escaped \\\\)"] = sql_text.count("b2b-tour.ru".replace("/", "\\/"))
    return counts


def dry_run_transform(path: Path) -> int:
    if not path.is_file():
        print(f"BLOCKER: dump not found: {path}", file=sys.stderr)
        return 1
    text = path.read_text(encoding="utf-8", errors="replace")
    print(f"Dump: {path} ({path.stat().st_size // 1024} KiB)")
    for label, n in count_replacements(text).items():
        print(f"  {label}: {n}")
    print(
        "\nNOTE: run WP-CLI `wp search-replace` on the server after import for serialized safety; "
        "this script only estimates literal counts in the SQL file."
    )
    return 0


def print_plan() -> None:
    print(
        """
Variant A — replace prod DB with staging DB + domain fix

Prep (repo / b2b, no prod write):
  python3 scripts/verify_url_map_sitemap.py
  python3 scripts/verify_url_map_sitemap.py --legacy-csv
  python3 scripts/zhiraf_prod_db_cutover.py plan

Cutover (owner-approved window, prod secrets in Cursor):
  python3 scripts/zhiraf_prod_db_cutover.py check-prod-env
  python3 scripts/zhiraf_prod_db_cutover.py backup-prod --dry-run
  python3 scripts/zhiraf_prod_db_cutover.py export-b2b --dry-run
  # … then with --execute after Raphael confirms

On server after import (SSH, wp-cli in ZHIRAF_UFA_SSH_WP_ROOT):
  wp db import …
  wp search-replace 'https://b2b-tour.ru' 'https://zhiraf-ufa.ru' --all-tables --precise
  wp search-replace 'http://b2b-tour.ru' 'https://zhiraf-ufa.ru' --all-tables --precise
  wp option update blog_public 1
  wp cache flush

Artifacts (gitignored): deliverables/zhiraf-ufa/cutover-artifacts/
"""
    )


def stub_ssh_step(label: str, execute: bool) -> int:
    if execute:
        print(f"BLOCKER: {label} — remote SSH steps not automated in-repo yet; run manually per checklist.", file=sys.stderr)
        return 2
    print(f"[dry-run] {label}: would run via SSH (see PROD-CUTOVER-CHECKLIST.md)")
    return 0


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument(
        "command",
        choices=("plan", "check-b2b-env", "check-prod-env", "dry-run-transform", "export-b2b", "backup-prod", "import-prod"),
    )
    parser.add_argument("--sql", type=Path, help="SQL dump for dry-run-transform")
    parser.add_argument("--execute", action="store_true", help="Allow destructive remote steps (default: dry-run only)")
    args = parser.parse_args()

    if args.command == "plan":
        print_plan()
        return 0
    if args.command == "check-b2b-env":
        return check_env("b2b export", B2B_ENV, B2B_ENV_OPTIONAL)
    if args.command == "check-prod-env":
        return check_env("prod cutover", PROD_ENV, PROD_ENV_OPTIONAL)
    if args.command == "dry-run-transform":
        sql = args.sql or ARTIFACTS / "b2b-export.sql"
        return dry_run_transform(sql)
    if args.command == "export-b2b":
        rc = check_env("b2b export", B2B_ENV, B2B_ENV_OPTIONAL)
        if rc:
            return rc
        ARTIFACTS.mkdir(parents=True, exist_ok=True)
        stamp = datetime.now(timezone.utc).strftime("%Y%m%dT%H%M%SZ")
        out = ARTIFACTS / f"b2b-export-{stamp}.sql"
        print(f"Target artifact: {out}")
        return stub_ssh_step(f"wp db export on b2b-tour.ru → {out}", args.execute)
    if args.command == "backup-prod":
        rc = check_env("prod cutover", PROD_ENV, PROD_ENV_OPTIONAL)
        if rc:
            return rc
        stamp = datetime.now(timezone.utc).strftime("%Y%m%dT%H%M%SZ")
        out = ARTIFACTS / f"prod-backup-before-cutover-{stamp}.sql"
        print(f"Target artifact: {out}")
        return stub_ssh_step(f"wp db export on zhiraf-ufa.ru BEFORE replace → {out}", args.execute)
    if args.command == "import-prod":
        rc = check_env("prod cutover", PROD_ENV, PROD_ENV_OPTIONAL)
        if rc:
            return rc
        if not args.execute:
            return stub_ssh_step("import transformed SQL into prod (after backup)", False)
        print("BLOCKER: import-prod requires manual supervised run — see checklist.", file=sys.stderr)
        return 2
    return 0


if __name__ == "__main__":
    sys.exit(main())