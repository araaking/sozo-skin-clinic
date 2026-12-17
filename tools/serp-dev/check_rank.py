#!/usr/bin/env python3
"""Cek ranking halaman 1 Google Indonesia untuk domain sozoskinclinic.com via Serper.dev."""

from __future__ import annotations

import argparse
import csv
import json
import os
import sys
import time
from concurrent.futures import ThreadPoolExecutor, as_completed
from dataclasses import dataclass
from datetime import datetime, timedelta, timezone
from pathlib import Path
from typing import Any
from urllib.parse import parse_qs, urlparse

import requests
from dotenv import load_dotenv

SERPER_SEARCH_URL = "https://google.serper.dev/search"
SERPER_RESOLVE_URL = "https://google.serper.dev/resolve"
TARGET_DOMAIN = "sozoskinclinic.com"
DEFAULT_GL = "id"
DEFAULT_HL = "id"
PAGE_ONE_LIMIT = 10
MAX_RETRIES = 3
REQUEST_TIMEOUT_SEC = 20
WIB_TZ = timezone(timedelta(hours=7))

BASE_DIR = Path(__file__).resolve().parent


@dataclass(frozen=True)
class KeywordRow:
    """Satu baris keyword dari CSV input."""

    index_label: str
    keyword: str


@dataclass(frozen=True)
class RankResult:
    """Hasil pengecekan ranking untuk satu keyword."""

    rank: str
    url: str
    raw_response: dict[str, Any] | None = None


def detect_delimiter(sample: str) -> str:
    """Deteksi delimiter CSV umum (, ; tab) dari isi awal file."""
    try:
        dialect = csv.Sniffer().sniff(sample, delimiters=",;\t|")
        return dialect.delimiter
    except csv.Error:
        for candidate in (",", ";", "\t"):
            if candidate in sample:
                return candidate
        return ","


def is_header_row(row: list[str]) -> bool:
    """Cek apakah baris pertama merupakan header kolom."""
    normalized = [cell.strip().lower() for cell in row]
    keyword_headers = {"keyword", "keywords", "kata kunci", "query"}
    index_headers = {"#", "no", "no.", "id"}
    return any(cell in keyword_headers for cell in normalized) or (
        len(normalized) >= 2 and normalized[0] in index_headers
    )


def find_column_indexes(header: list[str]) -> tuple[int | None, int]:
    """Cari posisi kolom '#' dan 'keywords' pada baris header."""
    normalized = [cell.strip().lower() for cell in header]
    idx_col: int | None = None
    kw_col: int | None = None

    for i, name in enumerate(normalized):
        if idx_col is None and name in {"#", "no", "no.", "id"}:
            idx_col = i
        if kw_col is None and name in {"keywords", "keyword", "kata kunci", "query"}:
            kw_col = i

    if kw_col is None:
        kw_col = 1 if len(normalized) > 1 and idx_col == 0 else 0

    return idx_col, kw_col


def load_keywords(csv_path: Path) -> list[KeywordRow]:
    """Baca daftar keyword dari CSV dengan format '#,keywords' atau satu kolom."""
    if not csv_path.exists():
        raise FileNotFoundError(f"File CSV tidak ditemukan: {csv_path}")

    raw_text = csv_path.read_text(encoding="utf-8-sig")
    if not raw_text.strip():
        return []

    delimiter = detect_delimiter(raw_text[:2048])
    rows = list(csv.reader(raw_text.splitlines(), delimiter=delimiter))
    if not rows:
        return []

    start_idx = 0
    idx_col: int | None = None
    kw_col = 0

    first_row = [c.strip() for c in rows[0]]
    if is_header_row(first_row):
        idx_col, kw_col = find_column_indexes(first_row)
        start_idx = 1
    elif len(first_row) >= 2 and first_row[0].isdigit():
        idx_col, kw_col = 0, 1

    result: list[KeywordRow] = []
    seen: dict[str, int] = {}

    for line_num, raw_row in enumerate(rows[start_idx:], start=start_idx + 1):
        if not raw_row or all(not cell.strip() for cell in raw_row):
            continue

        # Abaikan baris komentar murni jika bukan baris data bernomor
        first_cell = raw_row[0].strip()
        if first_cell.startswith("#") and len(raw_row) == 1:
            continue

        if kw_col >= len(raw_row):
            continue

        keyword = " ".join(raw_row[kw_col].strip().split())
        if not keyword:
            continue

        raw_index = (
            raw_row[idx_col].strip()
            if idx_col is not None and idx_col < len(raw_row)
            else ""
        )
        index_label = raw_index or str(len(result) + 1)

        key_lower = keyword.lower()
        if key_lower in seen:
            print(
                f"Peringatan: duplikat keyword \"{keyword}\" di baris {line_num} "
                f"(sama dengan baris {seen[key_lower]}). Cache hasil dipakai agar hemat credit.",
                file=sys.stderr,
            )
        else:
            seen[key_lower] = line_num

        result.append(KeywordRow(index_label=index_label, keyword=keyword))

    return result


def matches_target_domain(url: str, target_domain: str = TARGET_DOMAIN) -> bool:
    """Pastikan hostname URL cocok dengan domain target atau subdomain-nya."""
    if not url:
        return False
    hostname = (urlparse(url).hostname or "").lower().rstrip(".")
    target = target_domain.lower().rstrip(".")
    return hostname == target or hostname.endswith(f".{target}")


def needs_goto_resolve(organic_results: list[dict[str, Any]]) -> bool:
    """Cek apakah ada link organic berupa redirect google.com/goto?url=."""
    for item in organic_results:
        link = str(item.get("link", ""))
        parsed = urlparse(link)
        if parsed.hostname and parsed.hostname.endswith("google.com") and parsed.path == "/goto":
            return True
    return False


def resolve_goto_response(
    session: requests.Session,
    api_key: str,
    search_data: dict[str, Any],
) -> dict[str, Any]:
    """Kirim respons ke endpoint /resolve Serper bila link masih google.com/goto."""
    headers = {"X-API-KEY": api_key, "Content-Type": "application/json"}
    try:
        resp = session.post(
            SERPER_RESOLVE_URL,
            headers=headers,
            json=search_data,
            timeout=REQUEST_TIMEOUT_SEC,
        )
        if resp.ok:
            resolved = resp.json()
            if isinstance(resolved, dict) and "organic" in resolved:
                return resolved
    except requests.RequestException:
        pass

    # Fallback: ekstrak parameter ?url= jika berupa URL langsung
    for item in search_data.get("organic", []):
        link = str(item.get("link", ""))
        parsed = urlparse(link)
        if parsed.hostname and parsed.hostname.endswith("google.com") and parsed.path == "/goto":
            qs = parse_qs(parsed.query)
            candidate = qs.get("url", [""])[0]
            if candidate.startswith(("http://", "https://")):
                item["link"] = candidate
    return search_data


def extract_page_one_rank(
    search_data: dict[str, Any],
    target_domain: str = TARGET_DOMAIN,
) -> tuple[str, str]:
    """Ambil ranking tertinggi (posisi 1-10) dan URL domain target di page 1."""
    organic = search_data.get("organic") or []
    for idx, item in enumerate(organic, start=1):
        position = item.get("position", idx)
        try:
            pos_int = int(position)
        except (TypeError, ValueError):
            pos_int = idx

        if pos_int < 1 or pos_int > PAGE_ONE_LIMIT:
            continue

        link = str(item.get("link", "")).strip()
        if matches_target_domain(link, target_domain):
            return str(pos_int), link

    return "not ranked", ""


def query_serper(
    api_key: str,
    keyword: str,
    target_domain: str = TARGET_DOMAIN,
) -> RankResult:
    """Kirim request page 1 Google Indonesia ke Serper.dev dengan retry otomatis."""
    headers = {
        "X-API-KEY": api_key,
        "Content-Type": "application/json",
    }
    payload = {
        "q": keyword,
        "gl": DEFAULT_GL,
        "hl": DEFAULT_HL,
        "num": PAGE_ONE_LIMIT,
        "page": 1,
    }

    with requests.Session() as session:
        for attempt in range(MAX_RETRIES + 1):
            try:
                resp = session.post(
                    SERPER_SEARCH_URL,
                    headers=headers,
                    json=payload,
                    timeout=REQUEST_TIMEOUT_SEC,
                )
            except requests.RequestException as exc:
                if attempt < MAX_RETRIES:
                    time.sleep(2**attempt)
                    continue
                return RankResult(rank="error", url=f"network error: {exc}")

            if resp.status_code in {401, 403}:
                return RankResult(
                    rank="error",
                    url=f"HTTP {resp.status_code}: API key tidak valid atau ditolak",
                )

            if resp.status_code in {429, 500, 502, 503, 504} and attempt < MAX_RETRIES:
                retry_after = resp.headers.get("Retry-After")
                wait_sec = float(retry_after) if retry_after and retry_after.isdigit() else float(2**attempt)
                time.sleep(wait_sec)
                continue

            if not resp.ok:
                return RankResult(
                    rank="error",
                    url=f"HTTP {resp.status_code}: {resp.text[:160].strip()}",
                )

            try:
                data: dict[str, Any] = resp.json()
            except ValueError as exc:
                return RankResult(rank="error", url=f"invalid JSON: {exc}")

            organic = data.get("organic") or []
            if needs_goto_resolve(organic):
                data = resolve_goto_response(session, api_key, data)

            rank, url = extract_page_one_rank(data, target_domain=target_domain)
            return RankResult(rank=rank, url=url, raw_response=data)

    return RankResult(rank="error", url="max retries exceeded")


def default_output_path() -> Path:
    """Bangun path output harian berdasarkan tanggal WIB (UTC+7)."""
    today_wib = datetime.now(WIB_TZ).strftime("%Y-%m-%d")
    return BASE_DIR / "output" / f"rank-{today_wib}.csv"


def write_results_csv(
    output_path: Path,
    rows: list[KeywordRow],
    results_by_key: dict[str, RankResult],
) -> None:
    """Tulis hasil akhir ke CSV dengan kolom #, keywords, rank, url."""
    output_path.parent.mkdir(parents=True, exist_ok=True)
    with output_path.open("w", encoding="utf-8-sig", newline="") as handle:
        writer = csv.writer(handle)
        writer.writerow(["#", "keywords", "rank", "url"])
        for row in rows:
            res = results_by_key[row.keyword.lower()]
            writer.writerow([row.index_label, row.keyword, res.rank, res.url])


def write_competitors_csv(
    output_path: Path,
    rows: list[KeywordRow],
    results_by_key: dict[str, RankResult],
    target_domain: str = TARGET_DOMAIN,
) -> Path:
    """Tulis seluruh hasil page 1 (kompetitor + domain target) ke CSV terpisah."""
    comp_path = output_path.with_name(f"{output_path.stem}-serp-top10.csv")
    comp_path.parent.mkdir(parents=True, exist_ok=True)

    with comp_path.open("w", encoding="utf-8-sig", newline="") as handle:
        writer = csv.writer(handle)
        writer.writerow(
            ["#", "keywords", "position", "domain", "is_sozo", "title", "url", "snippet"]
        )
        for row in rows:
            res = results_by_key[row.keyword.lower()]
            raw = res.raw_response or {}
            organic = raw.get("organic") or []
            for idx, item in enumerate(organic, start=1):
                position = item.get("position", idx)
                try:
                    pos_int = int(position)
                except (TypeError, ValueError):
                    pos_int = idx
                if pos_int < 1 or pos_int > PAGE_ONE_LIMIT:
                    continue

                link = str(item.get("link", "")).strip()
                domain = (urlparse(link).hostname or "").lower().removeprefix("www.")
                is_sozo = "yes" if matches_target_domain(link, target_domain) else "no"
                title = str(item.get("title", "")).strip()
                snippet = str(item.get("snippet", "")).strip()
                writer.writerow(
                    [row.index_label, row.keyword, pos_int, domain, is_sozo, title, link, snippet]
                )
    return comp_path


def write_raw_json(
    output_path: Path,
    unique_keywords: list[str],
    results_by_key: dict[str, RankResult],
) -> Path:
    """Simpan respons mentah Serper.dev ke file JSON."""
    raw_path = output_path.with_name(f"{output_path.stem}-raw.json")
    payload = {
        kw: results_by_key[kw.lower()].raw_response
        for kw in unique_keywords
        if results_by_key[kw.lower()].raw_response is not None
    }
    raw_path.write_text(json.dumps(payload, indent=2, ensure_ascii=False), encoding="utf-8")
    return raw_path


def parse_args() -> argparse.Namespace:
    """Parse argumen CLI."""
    parser = argparse.ArgumentParser(
        description="Cek ranking page 1 Google Indonesia (sozoskinclinic.com) via Serper.dev."
    )
    parser.add_argument(
        "-i",
        "--input",
        type=Path,
        default=BASE_DIR / "keywords.csv",
        help="Path ke file CSV keyword (default: tools/serp-dev/keywords.csv)",
    )
    parser.add_argument(
        "-o",
        "--output",
        type=Path,
        default=None,
        help="Path file CSV output (default: tools/serp-dev/output/rank-YYYY-MM-DD.csv)",
    )
    parser.add_argument(
        "--domain",
        default=TARGET_DOMAIN,
        help=f"Domain target yang dicek (default: {TARGET_DOMAIN})",
    )
    parser.add_argument(
        "--workers",
        type=int,
        default=5,
        help="Jumlah request paralel (default: 5)",
    )
    parser.add_argument(
        "--no-raw",
        action="store_true",
        help="Jangan simpan file JSON mentah Serper di folder output",
    )
    parser.add_argument(
        "--dry-run",
        action="store_true",
        help="Validasi CSV dan hitung estimasi credit tanpa memanggil API",
    )
    return parser.parse_args()


def main() -> int:
    """Entry point utama."""
    args = parse_args()
    load_dotenv(BASE_DIR / ".env")

    try:
        rows = load_keywords(args.input)
    except FileNotFoundError as exc:
        print(f"Error: {exc}", file=sys.stderr)
        return 1

    if not rows:
        print("Error: Tidak ada keyword yang terbaca dari CSV.", file=sys.stderr)
        return 1

    unique_keywords: list[str] = []
    seen_lower: set[str] = set()
    for row in rows:
        key = row.keyword.lower()
        if key not in seen_lower:
            seen_lower.add(key)
            unique_keywords.append(row.keyword)

    print(
        f"Total baris: {len(rows)} | Keyword unik: {len(unique_keywords)} | "
        f"Target: {args.domain} | Lokasi: Indonesia (gl={DEFAULT_GL}, hl={DEFAULT_HL}) | "
        f"Estimasi credit: {len(unique_keywords)}"
    )

    if args.dry_run:
        for row in rows[:10]:
            print(f"  [{row.index_label}] {row.keyword}")
        if len(rows) > 10:
            print(f"  ... ({len(rows) - 10} baris lainnya)")
        print("Dry-run selesai. Tidak ada credit terpakai.")
        return 0

    api_key = os.getenv("SERPER_API_KEY", "").strip()
    if not api_key or api_key == "your_serper_api_key_here":
        print(
            "Error: SERPER_API_KEY belum diisi. Buka tools/serp-dev/.env dan isi API key Anda.",
            file=sys.stderr,
        )
        return 1

    workers = max(1, min(args.workers, 20))
    results_by_key: dict[str, RankResult] = {}

    with ThreadPoolExecutor(max_workers=workers) as executor:
        future_map = {
            executor.submit(query_serper, api_key, kw, args.domain): kw
            for kw in unique_keywords
        }
        completed = 0
        total = len(unique_keywords)
        for future in as_completed(future_map):
            kw = future_map[future]
            completed += 1
            res = future.result()
            results_by_key[kw.lower()] = res
            detail = res.url if res.url else "-"
            print(f"[{completed}/{total}] {kw} -> {res.rank} ({detail})")

    output_path = args.output or default_output_path()
    write_results_csv(output_path, rows, results_by_key)
    comp_path = write_competitors_csv(output_path, rows, results_by_key, target_domain=args.domain)

    ranked_count = sum(1 for r in rows if results_by_key[r.keyword.lower()].rank.isdigit())
    not_ranked_count = sum(1 for r in rows if results_by_key[r.keyword.lower()].rank == "not ranked")
    error_count = sum(1 for r in rows if results_by_key[r.keyword.lower()].rank == "error")

    print(
        f"\nSelesai. Ranked (page 1): {ranked_count} | Not ranked: {not_ranked_count} | "
        f"Error: {error_count}\nOutput Rank CSV: {output_path}\nOutput Top-10 SERP CSV: {comp_path}"
    )

    if not args.no_raw:
        raw_path = write_raw_json(output_path, unique_keywords, results_by_key)
        print(f"Raw JSON: {raw_path}")

    return 1 if error_count == len(rows) else 0


if __name__ == "__main__":
    raise SystemExit(main())
