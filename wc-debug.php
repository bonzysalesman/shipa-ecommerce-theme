<?php
/**
 * WooCommerce Debug Page
 * Visit: http://localhost:8888/ls/wc-debug.php
 */

// Load WordPress
require_once('../../../wp-load.php');

if (!current_user_can('manage_options')) {
    die('Access denied');
}

echo '<h1>WooCommerce Debug Information</h1>';

// Test 1: Basic WooCommerce
echo '<h2>1. WooCommerce Status</h2>';
if (class_exists('WooCommerce')) {
    echo '✅ WooCommerce is active<br>';
    echo 'Version: ' . WC()->version . '<br>';
} else {
    echo '❌ WooCommerce is not active<br>';
}

// Test 2: Products
echo '<h2>2. Products Test</h2>';
$products = wc_get_products(array('limit' => -1, 'status' => 'publish'));
echo 'Published products found: ' . count($products) . '<br>';

foreach ($products as $product) {
    echo '- ' . $product->get_name() . ' (ID: ' . $product->get_id() . ', Status: ' . $product->get_status() . ')<br>';
}

// Test 3: Categories
echo '<h2>3. Product Categories</h2>';
$categories = get_terms(array(
    'taxonomy' => 'product_cat',
    'hide_empty' => false
));

foreach ($categories as $category) {
    $product_count = wc_get_products(array(
        'category' => array($category->slug),
        'limit' => -1,
        'status' => 'publish',
        'return' => 'ids'
    ));
    echo '- ' . $category->name . ' (' . $category->slug . ') - Products: ' . count($product_count) . '<br>';
}

// Test 4: Direct Database Query
echo '<h2>4. Direct Database Query</h2>';
global $wpdb;
$sql = "SELECT p.ID, p.post_title, p.post_status 
        FROM {$wpdb->posts} p 
        WHERE p.post_type = 'product' 
        AND p.post_status = 'publish'";
$db_products = $wpdb->get_results($sql);
echo 'Products in database: ' . count($db_products) . '<br>';

// Test 5: WooCommerce Settings
echo '<h2>5. WooCommerce Settings</h2>';
echo 'Shop Page ID: ' . wc_get_page_id('shop') . '<br>';
echo 'Cart Page ID: ' . wc_get_page_id('cart') . '<br>';
echo 'Checkout Page ID: ' . wc_get_page_id('checkout') . '<br>';

// Test 6: Permalinks
echo '<h2>6. Permalink Structure</h2>';
echo 'Permalink structure: ' . get_option('permalink_structure') . '<br>';
echo 'Product permalink base: ' . get_option('woocommerce_permalinks')['product_base'] . '<br>';

echo '<h2>Actions</h2>';
echo '<a href="?action=flush_rules">Flush Rewrite Rules</a> | ';
echo '<a href="?action=clear_cache">Clear Cache</a><br>';

// Handle actions
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'flush_rules':
            flush_rewrite_rules();
            echo '<div style="background: green; color: white; padding: 10px;">Rewrite rules flushed!</div>';
            break;
        case 'clear_cache':
            wp_cache_flush();
            if (function_exists('wc_delete_product_transients')) {
                wc_delete_product_transients();
            }
            echo '<div style="background: green; color: white; padding: 10px;">Cache cleared!</div>';
            break;
    }
}
?>