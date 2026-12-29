#!/usr/bin/env bash
# Checks what the app store checks on upload: info.xml, the changelog, the version and the archive.
set -euo pipefail
cd "$(dirname "$0")/.."

app_id=custom_public_share_links
schema=build/info.xsd
mkdir -p build
curl --fail --silent --show-error --max-time 30 --output "$schema" https://apps.nextcloud.com/schema/apps/info.xsd
php -r '
	libxml_use_internal_errors(true);
	$info = new DOMDocument();
	if ($info->load("appinfo/info.xml") && $info->schemaValidate($argv[1])) { exit(0); }
	foreach (libxml_get_errors() as $error) { fwrite(STDERR, "info.xml:$error->line: $error->message"); }
	exit(1);
' "$schema"
echo "info.xml matches the store's schema"

version=$(sed -n 's,.*<version>\(.*\)</version>.*,\1,p' appinfo/info.xml)
if ! grep -q "^## $version\b" CHANGELOG.md; then
	echo "CHANGELOG.md has no entry for $version" >&2
	exit 1
fi
echo "CHANGELOG.md has an entry for $version"

scripts/build-archive.sh
if tar --list --file "build/$app_id.tar.gz" | grep -v "^$app_id/"; then
	echo "The archive has files outside $app_id/" >&2
	exit 1
fi
echo "The archive has one top folder, $app_id"
