#!/usr/bin/env bash
# Start the local staging site and install WordPress + WooCommerce on first run.
# Safe to run again: it skips whatever is already done.
set -euo pipefail
cd "$(dirname "$0")"

# Local-only test credentials, generated once and kept in staging/.env (git-ignored).
if [ ! -f .env ]; then
  {
    echo "STAGING_PORT=8090"
    echo "DB_PASSWORD=$(openssl rand -hex 16)"
    echo "DB_ROOT_PASSWORD=$(openssl rand -hex 16)"
    echo "WP_ADMIN_USER=admin"
    echo "WP_ADMIN_PASSWORD=$(openssl rand -base64 18 | tr -d '/+=')"
  } > .env
  chmod 600 .env
  echo "Created staging/.env with local test credentials."
fi
set -a; . ./.env; set +a
URL="http://localhost:${STAGING_PORT}"

docker compose up -d db wordpress

wp() { docker compose run --rm -T wpcli wp "$@"; }

echo "Waiting for WordPress files..."
until docker compose exec -T wordpress test -f /var/www/html/wp-config.php; do sleep 2; done

if ! wp core is-installed >/dev/null 2>&1; then
  wp core install --url="$URL" --title="SHIPA staging" \
    --admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="admin@shipa.test" --skip-email
  wp rewrite structure '/%postname%/'
  wp option update timezone_string "Africa/Maseru"
fi

if ! wp plugin is-active woocommerce >/dev/null 2>&1; then
  wp plugin install woocommerce --activate
  wp option update woocommerce_default_country "LS"
  wp option update woocommerce_currency "LSL"
  wp option update woocommerce_currency_pos "left_space"
  wp option update woocommerce_onboarding_profile '{"skipped":true}' --format=json
  # New stores start in "Coming soon" mode, which hides the shop from visitors.
  wp option update woocommerce_coming_soon no
fi

if [ "$(wp option get stylesheet)" != "shipa" ]; then
  wp theme activate shipa
fi
echo "Theme: SHIPA (child of Underscores) is active."

echo
echo "Staging site: $URL   (admin: $URL/wp-admin, user and password in staging/.env)"
