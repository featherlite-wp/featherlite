#!/usr/bin/env bash
# Fail if any version differs from the given one (used by the release workflow).
set -euo pipefail
v="$1"
root="$(cd "$(dirname "$0")/.." && pwd)"
fail=0
check() {
	if [ "$2" != "$v" ]; then
		echo "$1 has version '$2', expected '$v'" >&2
		fail=1
	fi
}
check theme/style.css "$(sed -n -E 's/^Version:[[:space:]]+(.*)/\1/p' "$root/theme/style.css")"
check theme/readme.txt "$(sed -n -E 's/^Stable tag:[[:space:]]+(.*)/\1/p' "$root/theme/readme.txt")"
check plugin/readme.txt "$(sed -n -E 's/^Stable tag:[[:space:]]+(.*)/\1/p' "$root/plugin/readme.txt")"
check "plugin header" "$(sed -n -E 's/^ \* Version:[[:space:]]+(.*)/\1/p' "$root/plugin/featherlite-blocks.php")"
check "plugin constant" "$(sed -n -E "s/.*FEATHERLITE_BLOCKS_VERSION', '([^']+)'.*/\1/p" "$root/plugin/featherlite-blocks.php")"
check plugin/package.json "$(sed -n -E 's/^[[:space:]]*"version": "([^"]+)".*/\1/p' "$root/plugin/package.json" | head -1)"
exit $fail
