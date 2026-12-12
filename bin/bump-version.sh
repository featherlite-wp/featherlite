#!/usr/bin/env bash
# Set the version everywhere it appears:  bin/bump-version.sh 0.2.0
set -euo pipefail

v="${1:-}"
if ! [[ "$v" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
	echo "Usage: bin/bump-version.sh MAJOR.MINOR.PATCH" >&2
	exit 1
fi
root="$(cd "$(dirname "$0")/.." && pwd)"

sed -i -E "s/^(Version:[[:space:]]+).*/\1$v/" "$root/theme/style.css"
sed -i -E "s/^(Stable tag:[[:space:]]+).*/\1$v/" "$root/theme/readme.txt" "$root/plugin/readme.txt"
sed -i -E "s/^( \* Version:[[:space:]]+).*/\1$v/" "$root/plugin/featherlite-blocks.php"
sed -i -E "s/(define\( 'FEATHERLITE_BLOCKS_VERSION', ')[^']+/\1$v/" "$root/plugin/featherlite-blocks.php"
sed -i -E "0,/\"version\": \"[^\"]+\"/s//\"version\": \"$v\"/" "$root/plugin/package.json"

grep -H -E "^Version:|^Stable tag:| \* Version:|FEATHERLITE_BLOCKS_VERSION'|\"version\"" \
	"$root/theme/style.css" "$root/theme/readme.txt" "$root/plugin/readme.txt" \
	"$root/plugin/featherlite-blocks.php" "$root/plugin/package.json"
