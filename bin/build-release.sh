#!/usr/bin/env bash
# Build an installable theme zip for Appearance → Themes → Add New → Upload.
#
#   bin/build-release.sh                # dist/preparedness-network-<version>.zip
#   bin/build-release.sh --allow-dirty  # build even with uncommitted changes
#
# The zip is made from the last commit (git archive), so it matches the
# repository exactly. Files marked export-ignore in .gitattributes (bin/,
# tests/, README.md, development tool and Git files) are left out. Every check
# reads that same commit: the versions in style.css and functions.php must
# match, every PHP file must lint, and the theme must have no WooCommerce
# template overrides. It also writes a SHA-256 checksum next to the zip.
set -euo pipefail

SLUG="preparedness-network"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DIST="$ROOT/dist"
ALLOW_DIRTY=0
[ "${1:-}" = "--allow-dirty" ] && ALLOW_DIRTY=1

cd "$ROOT"
fail() { echo "Error: $*" >&2; exit 1; }

# Versions must agree (read from the commit being packaged, not the working tree).
VERSION="$(git show HEAD:style.css | sed -n 's/^Version:[[:space:]]*//p' | tr -d '\r' | head -1)"
PHP_VERSION="$(git show HEAD:functions.php | sed -n "s/.*define( 'PEN_VERSION', '\([^']*\)' );.*/\1/p" | head -1)"
[ -n "$VERSION" ] || fail "No Version: line in style.css."
[ "$VERSION" = "$PHP_VERSION" ] || fail "style.css says $VERSION but PEN_VERSION in functions.php says $PHP_VERSION."

# Build only what is committed.
if [ "$ALLOW_DIRTY" = "0" ] && [ -n "$(git status --porcelain)" ]; then
	fail "Uncommitted changes would be left out of the zip. Commit them, or run with --allow-dirty."
fi

# Update-safe WooCommerce: no template overrides.
! git cat-file -e HEAD:woocommerce 2>/dev/null || fail "A /woocommerce/ template override folder exists; the theme is meant to use hooks only."

# Lint every committed PHP file.
echo "Linting PHP ..."
while IFS= read -r file; do
	git show "HEAD:$file" | php -l >/dev/null || fail "PHP syntax error in $file."
done < <(git ls-tree -r --name-only HEAD | grep '\.php$')

# Package.
mkdir -p "$DIST"
ZIP="$DIST/$SLUG-$VERSION.zip"
rm -f "$ZIP" "$ZIP.sha256"
git archive --format=zip --prefix="$SLUG/" -o "$ZIP" HEAD

# Sanity-check the package.
unzip -l "$ZIP" | grep -q " $SLUG/style.css$" || fail "style.css is missing from the zip."
if unzip -Z1 "$ZIP" | grep -qE "^$SLUG/(bin/|tests/|node_modules/|vendor/|package\.json|composer\.json|phpcs\.xml)"; then
	fail "Development files ended up in the zip; check export-ignore in .gitattributes."
fi

(cd "$DIST" && sha256sum "$(basename "$ZIP")" > "$(basename "$ZIP").sha256")

COUNT="$(unzip -Z1 "$ZIP" | grep -vc '/$')"
SIZE="$(du -h "$ZIP" | cut -f1)"
echo "Built $ZIP ($COUNT files, $SIZE)"
echo "Checksum: $(cut -d' ' -f1 "$ZIP.sha256")"
[ "$ALLOW_DIRTY" = "1" ] && [ -n "$(git status --porcelain)" ] && echo "Note: uncommitted changes are not in the zip (it is built from the last commit)."
exit 0
