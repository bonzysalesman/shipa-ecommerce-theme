#!/usr/bin/env bash
# Add demo products, categories, brands, posts and menus to the staging site.
# Runs once; safe to call again.
set -euo pipefail
cd "$(dirname "$0")"
[ -f .env ] || { echo "Run ./staging/setup.sh first."; exit 1; }
set -a; . ./.env; set +a

docker compose run --rm -T wpcli sh /seed/seed.sh "$WP_ADMIN_USER"
