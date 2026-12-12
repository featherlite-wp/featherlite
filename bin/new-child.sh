#!/usr/bin/env bash
# Make a child theme for a client from child/.
#
#   bin/new-child.sh "Acme Studio"                 -> dist/acme-studio/ and dist/acme-studio.zip
#   bin/new-child.sh "Acme Studio" acme            -> slug "acme"
#   bin/new-child.sh "Acme Studio" acme ~/sites    -> written to ~/sites/acme/
#
# The name, slug, text domain and PHP prefix are all set from the arguments.
set -euo pipefail

name="${1:-}"
if [ -z "$name" ]; then
	echo 'Usage: bin/new-child.sh "Client Name" [slug] [target-folder]' >&2
	exit 1
fi
slug="${2:-}"
if [ -z "$slug" ]; then
	slug="$(printf '%s' "$name" | tr '[:upper:]' '[:lower:]' | sed -E 's/[^a-z0-9]+/-/g; s/^-+|-+$//g')"
fi
if ! [[ "$slug" =~ ^[a-z][a-z0-9-]*[a-z0-9]$ ]]; then
	echo "Slug '$slug' must use lowercase letters, numbers and hyphens, and start with a letter." >&2
	exit 1
fi
case "$slug" in
	featherlite | featherlite-child | featherlite-blocks)
		echo "Slug '$slug' is taken by Featherlite itself; pick the client's name." >&2
		exit 1 ;;
esac

root="$(cd "$(dirname "$0")/.." && pwd)"
target="${3:-$root/dist}"
dest="$target/$slug"
if [ -e "$dest" ]; then
	echo "$dest already exists." >&2
	exit 1
fi

prefix="${slug//-/_}"
upper="$(printf '%s' "$prefix" | tr '[:lower:]' '[:upper:]')"
# Escape the name for use in a sed replacement.
name_sed="$(printf '%s' "$name" | sed -e 's/[\/&|]/\\&/g')"

mkdir -p "$target"
cp -R "$root/child" "$dest"
find "$dest" -name '.gitkeep' -delete
cp "$root/theme/screenshot.png" "$dest/screenshot.png"

find "$dest" -type f \( -name '*.php' -o -name '*.css' -o -name '*.json' -o -name '*.md' -o -name '*.html' \) -print0 |
	while IFS= read -r -d '' f; do
		sed -i \
			-e "s|^Description:  Client theme built on Featherlite.|Description:  Theme for $name_sed, built on Featherlite.|" \
			-e "s|Featherlite Child|$name_sed|g" \
			-e "s|featherlite-child|$slug|g" \
			-e "s|featherlite_child|$prefix|g" \
			-e "s|FEATHERLITE_CHILD|$upper|g" \
			"$f"
	done
# The README's pointer back to the generator only makes sense in the starter.
sed -i '/^Make a renamed copy for a new client/,+1d' "$dest/README.md"

if command -v zip > /dev/null; then
	(cd "$target" && zip -qr -X "$slug.zip" "$slug")
	echo "Created $dest and $target/$slug.zip"
else
	echo "Created $dest (install zip to also get a .zip)"
fi
