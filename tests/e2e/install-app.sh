#!/bin/sh
# The Nextcloud image runs this once it has installed Nextcloud.
set -eu

tar --extract --gzip --file /custom_public_share_links.tar.gz --directory custom_apps
php occ app:enable custom_public_share_links
php occ config:app:set core shareapi_allow_custom_tokens --value=true --type=boolean
# Its welcome dialog would cover the page.
php occ app:disable firstrunwizard
