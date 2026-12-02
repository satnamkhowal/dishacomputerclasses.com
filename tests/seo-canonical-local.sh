#!/usr/bin/env bash
# Isolated Apache contract test for Jaipur Engineers canonical rewrite rules.
# Usage: bash tests/seo-canonical-local.sh [base-url]
set -euo pipefail

BASE="${1:-http://127.0.0.1:8080}"
CANONICAL_HOST="jaipurengineers.com"
WWW_HOST="www.jaipurengineers.com"

request_headers() {
  local method="$1" host="$2" path="$3"
  curl --silent --show-error --max-time 20     --request "$method" --header "Host: $host"     --dump-header - --output /dev/null "${BASE}${path}"
}

status_from() {
  awk 'toupper($1) ~ /^HTTP\// {code=$2} END {print code}'
}

location_from() {
  awk 'BEGIN{IGNORECASE=1} /^Location:/ {sub(/^[^:]*:[[:space:]]*/, ""); sub(/\r$/, ""); value=$0} END {print value}'
}

assert_redirect() {
  local method="$1" host="$2" path="$3" expected="$4" headers code location
  headers="$(request_headers "$method" "$host" "$path")"
  code="$(status_from <<<"$headers")"
  location="$(location_from <<<"$headers")"
  [[ "$code" == "301" ]] || {
    printf 'FAIL: %s %s%s returned %s (expected 301)\n' "$method" "$host" "$path" "$code" >&2
    exit 1
  }
  [[ "$location" == "$expected" ]] || {
    printf 'FAIL: %s %s%s -> %s (expected %s)\n' "$method" "$host" "$path" "$location" "$expected" >&2
    exit 1
  }
  printf 'PASS redirect: %s %s%s -> %s\n' "$method" "$host" "$path" "$location"
}

assert_status_no_location() {
  local method="$1" host="$2" path="$3" expected="$4" headers code location
  headers="$(request_headers "$method" "$host" "$path")"
  code="$(status_from <<<"$headers")"
  location="$(location_from <<<"$headers")"
  [[ "$code" == "$expected" ]] || {
    printf 'FAIL: %s %s%s returned %s (expected %s)\n' "$method" "$host" "$path" "$code" "$expected" >&2
    exit 1
  }
  [[ -z "$location" ]] || {
    printf 'FAIL: %s %s%s unexpectedly redirected to %s\n' "$method" "$host" "$path" "$location" >&2
    exit 1
  }
  printf 'PASS no redirect: %s %s%s -> %s\n' "$method" "$host" "$path" "$code"
}

# Explicit HTTPS/non-www hostname consolidation, including query retention.
assert_redirect GET "$WWW_HOST" "/" "https://${CANONICAL_HOST}/"
assert_redirect HEAD "$WWW_HOST" "/java-courses-jaipur" "https://${CANONICAL_HOST}/java-courses-jaipur"
assert_redirect GET "$WWW_HOST" "/java-courses-jaipur?utm_source=qa" "https://${CANONICAL_HOST}/java-courses-jaipur?utm_source=qa"

# Local HTTP keeps its scheme for path-only redirects; production HTTPS keeps HTTPS.
assert_redirect GET "$CANONICAL_HOST" "/index" "http://${CANONICAL_HOST}/"
assert_redirect HEAD "$CANONICAL_HOST" "/index.php?src=qa" "http://${CANONICAL_HOST}/?src=qa"
assert_redirect GET "$CANONICAL_HOST" "/java-courses-jaipur.php?src=qa" "http://${CANONICAL_HOST}/java-courses-jaipur?src=qa"

# Clean/internal routes must not loop or redirect.
assert_status_no_location GET "$CANONICAL_HOST" "/" 200
assert_status_no_location GET "$CANONICAL_HOST" "/java-courses-jaipur" 200
assert_status_no_location GET "$CANONICAL_HOST" "/je-canonical-contract-missing" 404

# Canonical rules intentionally skip POST so form bodies are not discarded.
assert_status_no_location POST "$WWW_HOST" "/java-courses-jaipur" 200
assert_status_no_location POST "$CANONICAL_HOST" "/index" 200
assert_status_no_location POST "$CANONICAL_HOST" "/java-courses-jaipur.php" 200

printf 'PASS: isolated canonical redirect and method-safety contracts\n'
