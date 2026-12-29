#!/usr/bin/env bash
# Builds the archive that goes to the app store: build/custom_public_share_links.tar.gz
set -euo pipefail
cd "$(dirname "$0")/.."

app_id=custom_public_share_links
released_paths=(appinfo css img js lib templates CHANGELOG.md LICENSE README.md)

mkdir -p build
# Moved into place when complete, because test runs in parallel build it at the same time.
unfinished_archive=$(mktemp "build/$app_id.XXXXXX")
tar --create --gzip --file "$unfinished_archive" \
	--owner=0 --group=0 --sort=name --transform "s,^,$app_id/," "${released_paths[@]}"
chmod 644 "$unfinished_archive"
mv "$unfinished_archive" "build/$app_id.tar.gz"
echo "Built build/$app_id.tar.gz"
