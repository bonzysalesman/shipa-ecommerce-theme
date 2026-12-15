# SHIPA theme

A WordPress storefront theme for SHIPA: a **child theme of Underscores (`_s`)**, styled with **Bootstrap 5**, with WooCommerce support. The design follows the homepage mockup in `../mockup/`.

## Install

1. Copy two folders into `wp-content/themes/`:
   - `../underscores/` as **`underscores`** (the parent; the folder name must match `Template: underscores` in `style.css`).
   - this folder as **`shipa`**.
2. Activate **SHIPA** under Appearance > Themes.

Requires WordPress 6.5+ and PHP 8.1+. WooCommerce is optional; without it the store sections and cart link are left out.

## About the parent

`../underscores/` is an unmodified copy of [Automattic/_s](https://github.com/Automattic/_s) at commit `a783f97` (5 Sep 2025). `_s` is a starter theme: it gets no updates and its own description says it isn't meant to be a parent. It works as one here because its template tags and WooCommerce functions are pluggable. Keep it unmodified, and make changes in this child theme instead.

What this child theme changes in the parent:

| Parent | Here |
|---|---|
| `header.php`, `footer.php` | Replaced with a Bootstrap 5 navbar and footer; the `#page`, `#masthead`, `#primary` and `#colophon` landmarks are kept. |
| `style.css` (normalize + base styles) | Not loaded; Bootstrap's Reboot and `assets/css/theme.css` replace it. |
| `js/navigation.js` | Not loaded; Bootstrap's collapse runs the mobile menu. |
| `_s_woocommerce_wrapper_before/after`, `_s_woocommerce_cart_link`, `_s_woocommerce_header_cart` | Replaced (`inc/woocommerce.php`): no shop sidebar, and a cart icon with an AJAX-updated count. |
| WooCommerce image sizes (150 / 300px) | Raised to 600 / 900px. |
| Product grid floats in `woocommerce.css` | Overridden with CSS grid in `assets/css/woocommerce.css`. |
| Sidebar on cart, checkout and account pages | Hidden. |

Blog posts, pages, archives, search, comments and 404 use the parent's templates as they are, styled by `assets/css/theme.css`.

## Front page

`front-page.php` shows these sections in order (filter `shipa_front_page_sections` to reorder or drop any). Each hides itself when there's nothing to show.

| Section | Content comes from |
|---|---|
| Hero | Customizer: heading, text, button, background image |
| New Arrivals | The 4 newest products |
| Explore Our Store | Up to 4 top-level product categories, in their drag-and-drop order, with their thumbnails |
| Shop By Brand | WooCommerce brands (Products > Brands) with their logos |
| Explore Collections | Customizer: 3 promo cards (title, tagline, link text, link, image) |
| From The Blog | The 3 latest posts |
| Newsletter | Customizer: shows only once a sign-up form shortcode is set (for example from MailPoet), so there's never a form that goes nowhere |

The Customizer settings are under **Appearance > Customize > SHIPA front page**.

## Menus

| Location | Shown as |
|---|---|
| Primary (`menu-1`, from the parent) | Navbar, one dropdown level |
| Footer: Shop | Footer column headed by the menu's name |
| Footer: Support | Footer column headed by the menu's name |

## Files

```
functions.php              loads inc/ (runs before the parent's functions.php)
inc/setup.php              theme supports, footer menus, editor palette
inc/enqueue.php            Bootstrap 5 (jsDelivr), Inter, theme CSS/JS
inc/class-shipa-nav-walker.php  Bootstrap 5 navbar markup for wp_nav_menu()
inc/template-tags.php      settings defaults and small helpers
inc/customizer.php         front page and footer settings
inc/woocommerce.php        overrides of the parent's WooCommerce functions
header.php / footer.php    Bootstrap navbar and footer
front-page.php             front page sections in template-parts/front/
assets/css/theme.css       site styles
assets/css/woocommerce.css store styles
assets/js/theme.js         closes the mobile menu after in-page links
```

## Notes

- Bootstrap (5.3.3) and the Inter font load from jsDelivr and Google Fonts. To self-host them, change `inc/enqueue.php`.
- The mockup's hero, category and collection crops have their titles burned into the image, so the theme doesn't use them; it renders those titles as text over clean photos you choose.
- Local testing: see `../staging/README.md`.
