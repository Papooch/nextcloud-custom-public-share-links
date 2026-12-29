#!/usr/bin/env bash
# Runs the end-to-end tests against a throwaway Nextcloud.
#
# Usage: scripts/test-e2e.sh <Nextcloud major version> [Playwright arguments]
# Runs can go in parallel, for example with --shard=1/2 and --shard=2/2.
set -euo pipefail
cd "$(dirname "$0")/.."

export NEXTCLOUD_VERSION=${1:?Usage: scripts/test-e2e.sh <Nextcloud major version> [Playwright arguments]}
shift
PLAYWRIGHT_VERSION=$(node -p 'require("@playwright/test/package.json").version')
export PLAYWRIGHT_VERSION
run_name="share-links-e2e-$NEXTCLOUD_VERSION-$$"

compose() {
	docker compose --progress quiet --file tests/e2e/docker-compose.yml --project-name "$run_name" "$@"
}
trap 'compose --profile test down --volumes' EXIT

scripts/build-archive.sh
if ! compose up --wait; then
	compose logs --tail 30 nextcloud >&2
	exit 1
fi
compose run --rm playwright npx playwright test --output "test-results/$run_name" "$@"
