#!/usr/bin/env bash
# Run against deployed Apache site, not the PHP built-in development server.
# Does not change server state. Usage: bash tests/seo-canonical-smoke.sh
set -euo pipefail
BASE="https://jaipurengineers.com"
check_redirect() {
  local source="$1" expected="$2" code location
  code="$(curl -sS -I --max-time 25 -o /dev/null -w '%{http_code}' "$source")"
  location="$(curl -sS -I --max-time 25 "$source" | sed -n '/^[Ll]ocation:/ {s/^[^:]*:[[:space:]]*//;s/\r$//;p;}' | tail -1)"
  if [[ "$code" != "301" || "$location" != "$expected" ]]; then
    printf 'FAIL: %s returned %s -> %s (expected 301 -> %s)\n' "$source" "$code" "$location" "$expected" >&2
    return 1
  fi
  printf 'PASS: %s -> %s\n' "$source" "$expected"
}
check_redirect "https://www.jaipurengineers.com/" "$BASE/"
check_redirect "https://www.jaipurengineers.com/java-courses-jaipur" "$BASE/java-courses-jaipur"
check_redirect "$BASE/index" "$BASE/"
check_redirect "$BASE/index.php" "$BASE/"
check_redirect "$BASE/java-courses-jaipur.php" "$BASE/java-courses-jaipur"
for url in "$BASE/" "$BASE/java-courses-jaipur" "$BASE/robots.txt" "$BASE/sitemap.xml"; do
  code="$(curl -sS -L --max-time 25 -o /dev/null -w '%{http_code}' "$url")"
  [[ "$code" == "200" ]] || { printf 'FAIL: %s -> %s\n' "$url" "$code" >&2; exit 1; }
  printf 'PASS: %s -> 200\n' "$url"
done
