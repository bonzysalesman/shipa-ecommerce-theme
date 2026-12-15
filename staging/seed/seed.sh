#!/bin/sh
# Demo content for the staging site. Runs inside the wpcli container
# (see ../seed-demo.sh). Images come from mockup/img, mounted at /seed-img.
# Runs once; delete the option shipa_demo_seeded to allow a re-run.
set -eu

ADMIN="${1:-admin}"

if wp option get shipa_demo_seeded >/dev/null 2>&1; then
  echo "Demo content is already in place."
  exit 0
fi

img() { wp media import "/seed-img/$1" --title="$2" --porcelain; }

echo "Images..."
I_HOODIE=$(img product-hoodie.jpg "Urban Canvas Hoodie")
I_PANTS=$(img product-pants.jpg "Reflective Tech Joggers")
I_TEE=$(img product-tshirt.jpg "Mono Chrome Tee")
I_CAP=$(img product-caps.jpg "Stealth Cap")
I_SNEAK=$(img sale-1-sneakers.jpg "Classic Leather Sneakers")
I_GTEE=$(img sale-2-tee.png "Graphic Tee")
I_CARGO=$(img sale-3-pants.png "Cargo Pants")

echo "Categories..."
cat_id() { wp wc product_cat create --user="$ADMIN" --name="$1" --image="{\"id\":$2}" --porcelain; }
C_APPAREL=$(cat_id "Apparel" "$I_HOODIE")
C_FOOTWEAR=$(cat_id "Footwear" "$I_SNEAK")
C_HEADWEAR=$(cat_id "Headwear" "$I_CAP")

echo "Brands..."
brand() {
  ID=$(wp term create product_brand "$1" --porcelain)
  LOGO=$(img "$2" "$1 logo")
  wp term meta update "$ID" thumbnail_id "$LOGO" >/dev/null
  echo "$ID"
}
B0=$(brand "baba·ganoush" brand-0.png)
B1=$(brand "RIDIC" brand-1.png)
B2=$(brand "CAV de COMBO" brand-2.png)
B3=$(brand "bonono" brand-3.png)
B4=$(brand "Sqo Syndicate" brand-4.png)
B5=$(brand "IFRIQIYA" brand-5.png)

echo "Products..."
# name, price, sale price ("" for none), image ID, category ID, brand term ID
product() {
  if [ -n "$3" ]; then SALE="--sale_price=$3"; else SALE=""; fi
  # shellcheck disable=SC2086
  PID=$(wp wc product create --user="$ADMIN" --name="$1" --type=simple --status=publish \
    --regular_price="$2" $SALE --images="[{\"id\":$4}]" --categories="[{\"id\":$5}]" \
    --description="Demo product for the staging site." --porcelain)
  wp post term set "$PID" product_brand "$6" --by=id >/dev/null
}
product "Cargo Pants" 850 "" "$I_CARGO" "$C_APPAREL" "$B5"
product "Graphic Tee" 500 400 "$I_GTEE" "$C_APPAREL" "$B4"
product "Classic Leather Sneakers" 1100 899 "$I_SNEAK" "$C_FOOTWEAR" "$B3"
product "Stealth Cap" 300 "" "$I_CAP" "$C_HEADWEAR" "$B0"
product "Mono Chrome Tee" 450 "" "$I_TEE" "$C_APPAREL" "$B2"
product "Reflective Tech Joggers" 950 "" "$I_PANTS" "$C_APPAREL" "$B1"
product "Urban Canvas Hoodie" 1200 "" "$I_HOODIE" "$C_APPAREL" "$B0"

echo "Pages and posts..."
page() { wp post create --post_type=page --post_status=publish --post_title="$1" --post_content="$2" --porcelain; }
P_HOME=$(page "Home" "")
P_BLOG=$(page "Blog" "")
P_FAQ=$(page "FAQs" "<!-- wp:paragraph --><p>Demo page.</p><!-- /wp:paragraph -->")
P_SHIP=$(page "Shipping &amp; Returns" "<!-- wp:paragraph --><p>Demo page.</p><!-- /wp:paragraph -->")
P_CONTACT=$(page "Contact" "<!-- wp:paragraph --><p>Demo page.</p><!-- /wp:paragraph -->")
wp option update show_on_front page >/dev/null
wp option update page_on_front "$P_HOME" >/dev/null
wp option update page_for_posts "$P_BLOG" >/dev/null

post() {
  ID=$(wp post create --post_status=publish --post_title="$1" --post_excerpt="$2" \
    --post_content="<!-- wp:paragraph --><p>$2</p><!-- /wp:paragraph -->" --porcelain)
  if [ -n "$3" ]; then wp post meta update "$ID" _thumbnail_id "$3" >/dev/null; fi
}
post "The Rise of Lesotho Streetwear" "A look into the vibrant local scene and the creators shaping its future." "$I_TEE"
post "Sneaker Care 101: Keep 'Em Fresh" "Our top tips and tricks for maintaining your prized sneaker collection." "$I_SNEAK"
post "Local Designer Spotlight" "We chat with one of Lesotho's designers about their journey and inspiration." "$I_GTEE"

echo "Menus..."
SHOP_URL=$(wp eval 'echo wc_get_page_permalink("shop");')
wp menu create "Primary" >/dev/null
wp menu item add-custom primary "Store" "$SHOP_URL" >/dev/null
wp menu item add-term primary product_cat "$C_APPAREL" >/dev/null
wp menu item add-term primary product_cat "$C_FOOTWEAR" >/dev/null
wp menu item add-term primary product_cat "$C_HEADWEAR" >/dev/null
wp menu item add-post primary "$P_BLOG" >/dev/null
wp menu location assign primary menu-1

wp menu create "Shop" >/dev/null
wp menu item add-custom shop "New Arrivals" "$SHOP_URL?orderby=date" >/dev/null
wp menu item add-term shop product_cat "$C_APPAREL" >/dev/null
wp menu item add-term shop product_cat "$C_FOOTWEAR" >/dev/null
wp menu item add-term shop product_cat "$C_HEADWEAR" >/dev/null
wp menu location assign shop footer-shop

wp menu create "Support" >/dev/null
wp menu item add-post support "$P_FAQ" >/dev/null
wp menu item add-post support "$P_SHIP" >/dev/null
wp menu item add-post support "$P_CONTACT" >/dev/null
wp menu location assign support footer-support

wp option update shipa_demo_seeded 1 >/dev/null
echo "Demo content added."
