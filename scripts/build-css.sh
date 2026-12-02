#!/bin/bash
# Rebuilds public/assets/css/site.min.css. Run after editing any of the source CSS files below.
set -e
cd "$(dirname "$0")/../public/assets"
T=$(mktemp -d); trap 'rm -rf "$T"' EXIT
# every source goes to one file in assets/css, so relative urls are rebased to that folder
{ cat css/fonts.css; echo
  cat css/plugins.min.css; echo
  sed 's#\.\./\.\./fonts/#../fonts/#g' css/plugins/fontawesome.min.css; echo
  cat scss/style.css; echo
  cat css/custom.css; } | sed -e 's#/\*\# sourceMappingURL=[^*]*\*/##g' -e 's/@charset "[^"]*";//g' > "$T/all.css"
npx --yes esbuild@0.25.0 "$T/all.css" --minify --log-level=error --target=chrome100,safari15,firefox100 --outfile=css/site.min.css --allow-overwrite
ls -l css/site.min.css
