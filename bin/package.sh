#!/usr/bin/env bash
# Build the release packages into dist/.
#
#   dist/featherlite.zip              theme, with GitHub updates
#   dist/featherlite-blocks.zip       plugin, with GitHub updates
#   dist/featherlite-child.zip        child theme starter
#   dist/wporg/featherlite.zip        theme for WordPress.org (no updater)
#   dist/wporg/featherlite-blocks.zip plugin for WordPress.org (no updater)
#
# Run after `npm run build` in plugin/. Needs bash, rsync and zip.
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
dist="$root/dist"
rm -rf "$dist"
mkdir -p "$dist/stage" "$dist/wporg"

if [ ! -f "$root/plugin/build/blocks/blocks-manifest.php" ]; then
	echo "plugin/build is missing: run 'npm run build' in plugin/ first." >&2
	exit 1
fi

# Theme: everything except development files.
rsync -a --delete \
	--exclude='.DS_Store' --exclude='*.map' \
	"$root/theme/" "$dist/stage/featherlite/"

# Plugin: built files only, no sources or tooling.
rsync -a --delete \
	--exclude='/src' --exclude='/node_modules' --exclude='/bin' \
	--exclude='/package.json' --exclude='/package-lock.json' \
	--exclude='.gitignore' --exclude='.DS_Store' --exclude='*.map' \
	"$root/plugin/" "$dist/stage/featherlite-blocks/"

# Child theme starter (bin/new-child.sh makes a renamed copy per client).
rsync -a --delete --exclude='.gitkeep' --exclude='.DS_Store' \
	"$root/child/" "$dist/stage/featherlite-child/"
cp "$root/theme/screenshot.png" "$dist/stage/featherlite-child/screenshot.png"

cp "$root/LICENSE" "$dist/stage/featherlite/LICENSE"
cp "$root/LICENSE" "$dist/stage/featherlite-blocks/LICENSE"

cd "$dist/stage"
zip -qr -X "$dist/featherlite.zip" featherlite
zip -qr -X "$dist/featherlite-blocks.zip" featherlite-blocks
zip -qr -X "$dist/featherlite-child.zip" featherlite-child

# WordPress.org: no self-updater (themes and plugins there update from WordPress.org).
rm featherlite/inc/updater.php featherlite-blocks/includes/updater.php
zip -qr -X "$dist/wporg/featherlite.zip" featherlite
zip -qr -X "$dist/wporg/featherlite-blocks.zip" featherlite-blocks

cd "$root"
rm -rf "$dist/stage"
ls -l "$dist" "$dist/wporg"
