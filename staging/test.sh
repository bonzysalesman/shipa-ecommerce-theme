#!/usr/bin/env bash
# Run the theme's PHPUnit tests in Docker (no local PHP needed).
# Extra arguments go to PHPUnit, e.g. ./staging/test.sh --testsuite "Security Tests"
set -euo pipefail
cd "$(dirname "$0")"
[ -f .env ] || { echo "Run ./staging/setup.sh first."; exit 1; }
export HOST_UID="$(id -u)" HOST_GID="$(id -g)"

docker compose run --rm -T composer install --no-interaction --no-progress
docker compose run --rm -T --entrypoint vendor/bin/phpunit composer "$@"
