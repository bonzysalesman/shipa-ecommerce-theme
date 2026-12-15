# Local staging site (Docker)

A WordPress + WooCommerce site on your machine that runs the **SHIPA** theme (`shipa-theme/`) and its parent **Underscores** (`underscores/`) straight from this repository, so changes show up on refresh. It also runs the PHPUnit tests without PHP installed locally.

You need Docker Desktop running.

## First run

```bash
./staging/setup.sh
```

This starts MariaDB and WordPress, installs WordPress and WooCommerce (store country Lesotho, currency loti, "Coming soon" mode off), activates SHIPA, and creates `staging/.env` with local-only test credentials. The `.env` file is git-ignored.

- Site: http://localhost:8090
- Admin: http://localhost:8090/wp-admin (user and password in `staging/.env`)

The site is bound to 127.0.0.1, so other devices on your network can't reach it.

## Demo content

```bash
./staging/seed-demo.sh
```

Two parts, each runs once:

1. `seed/seed.sh` adds 7 products, categories, 6 brands with logos, 3 blog posts and the Home and Blog pages, using the product photos and logos in `mockup/img/`. It's slow, roughly half an hour, because every WP-CLI command starts its own container. Option `shipa_demo_seeded`.
2. `seed/mockup.php` makes the site match the homepage mockup: the logo, the hero, category and collection photos, an Accessories category, category and brand order, the mockup's menus and the pages they link to (Brands, Sales, Collections, Pop-Ups, Privacy Policy, Terms of Service). It runs as one `wp eval-file`, so it takes seconds. Option `shipa_demo_mockup`.

The hero, category and collection photos in `mockup/img/clean/` are the mockup's crops with their burned-in text painted out. To rebuild them:

```bash
uv run --with opencv-python-headless --with numpy python staging/seed/clean-images.py
```

## Everyday commands

Run these from the repository root:

| What | Command |
|---|---|
| Start | `docker compose -f staging/docker-compose.yml up -d` |
| Stop (keeps data) | `docker compose -f staging/docker-compose.yml stop` |
| PHPUnit tests | `./staging/test.sh` (extra args go to PHPUnit) |
| WP-CLI | `docker compose -f staging/docker-compose.yml run --rm wpcli wp plugin list` |
| PHP errors | `docker compose -f staging/docker-compose.yml exec wordpress tail -f wp-content/debug.log` |
| Start over (deletes the site and database) | `docker compose -f staging/docker-compose.yml down -v`, then `./staging/setup.sh` |

`WP_DEBUG` is on and errors go to `wp-content/debug.log`, not the page.

## Notes

- Port 8090 is set in `staging/.env` (`STAGING_PORT`); change it there if it's taken.
- WP-CLI gets 512 MB (`staging/wpcli-php.ini`): WooCommerce's `wp wc` commands need more than the 128 MB default once a theme is active.
- Tests run on the `composer:2` image's PHP (8.5 at the time of writing); the site runs PHP 8.3.
- `./staging/test.sh` installs Composer packages into `vendor/` at the repository root (git-ignored).
