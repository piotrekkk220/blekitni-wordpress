<?php
defined('ABSPATH') || exit();

/**
 * Ładowanie CSS i JavaScript motywu.
 */
function blekitni_enqueue_assets(): void {
    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();
    $home = is_front_page() && has_block('blekitni/hero') && !has_block('blekitni/facilities-map');
    $stylesheet = $home ? '/assets/css/home.css' : '/assets/css/site.css';
    $stylesheet_path = $theme_dir . $stylesheet;
    wp_enqueue_style(
        'blekitni-site',
        $theme_uri . $stylesheet,
        [],
        file_exists($stylesheet_path) ? (string) filemtime($stylesheet_path) : wp_get_theme()->get('Version'),
    );
    $js_path = $theme_dir . '/assets/js/main.js';
    if (file_exists($js_path)) {
        wp_enqueue_script(
            'blekitni-main',
            $theme_uri . '/assets/js/main.js',
            [],
            (string) filemtime($js_path),
            [
                'in_footer' => true,
                'strategy' => 'defer',
            ],
        );
    }
    $cart_js_path = $theme_dir . '/assets/js/store-cart.js';
    if (function_exists('is_cart') && is_cart() && file_exists($cart_js_path)) {
        wp_enqueue_script(
            'blekitni-store-cart',
            $theme_uri . '/assets/js/store-cart.js',
            [],
            (string) filemtime($cart_js_path) . '-' . md5_file($cart_js_path),
            [
                'in_footer' => true,
                'strategy' => 'defer',
            ],
        );
    }
    foreach (['text', $home ? 'home-icons' : 'icons'] as $name) {
        $path = '/assets/fonts/' . $name . '.css';
        wp_enqueue_style('blekitni-' . $name, $theme_uri . $path, [], (string) filemtime($theme_dir . $path));
    }
    if (is_page('infrastruktura-pilkarska') || has_block('blekitni/facilities-map')) {
        $facilities_map_js_path = $theme_dir . '/assets/js/facilities-map.js';
        wp_enqueue_style(
            'blekitni-leaflet',
            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css',
            [],
            '1.9.4',
        );
        wp_enqueue_script(
            'blekitni-leaflet',
            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js',
            [],
            '1.9.4',
            ['in_footer' => true, 'strategy' => 'defer'],
        );
        if (file_exists($facilities_map_js_path)) {
            wp_enqueue_script(
                'blekitni-facilities-map',
                $theme_uri . '/assets/js/facilities-map.js',
                ['blekitni-leaflet'],
                (string) filemtime($facilities_map_js_path),
                ['in_footer' => true, 'strategy' => 'defer'],
            );
        }
    }
}
add_action('wp_enqueue_scripts', 'blekitni_enqueue_assets', 20);

// The academy landing page has no shopping controls. Keep attribution and consent scripts.
add_action('wp_enqueue_scripts', static function () {
    if (!is_front_page() || !has_block('blekitni/hero') || !function_exists('is_woocommerce')
        || is_woocommerce() || is_cart() || is_checkout() || is_account_page()) {
        return;
    }
    $content = (string) get_post_field('post_content', get_queried_object_id());
    if (str_contains($content, 'woocommerce/') || preg_match('/\[(?:product|add_to_cart|woocommerce)/', $content)) {
        return;
    }
    wp_dequeue_script('wc-add-to-cart');
    wp_dequeue_script('woocommerce');
}, 100);
