#!/usr/bin/env bash
# Add demo products, categories, brands, posts and menus to the staging site.
# Each part runs once; safe to call again.
set -euo pipefail
cd "$(dirname "$0")"
[ -f .env ] || { echo "Run ./staging/setup.sh first."; exit 1; }
set -a; . ./.env; set +a

docker compose run --rm -T wpcli sh /seed/seed.sh "$WP_ADMIN_USER"
# Logo, photos, menus and pages that match the homepage mockup.
docker compose run --rm -T wpcli wp eval-file /seed/mockup.php --user="$WP_ADMIN_USER"
