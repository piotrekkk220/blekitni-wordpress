<?php
defined('ABSPATH') || exit();

/**
 * Motyw sam odpowiada za wygląd sklepu, więc na stronie publicznej nie
 * dołączamy arkuszy CSS WooCommerce. Panel administracyjny pozostaje bez zmian.
 */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');
function blekitni_dequeue_woocommerce_styles(): void {
    global $wp_styles;
    if (is_admin() || !($wp_styles instanceof WP_Styles)) {
        return;
    }
    foreach ($wp_styles->registered as $handle => $style) {
        if (!empty($style->src) && false !== strpos($style->src, '/plugins/woocommerce/')) {
            wp_dequeue_style($handle);
        }
    }
}
add_action('wp_enqueue_scripts', 'blekitni_dequeue_woocommerce_styles', 999);
add_action('wp_enqueue_block_assets', 'blekitni_dequeue_woocommerce_styles', 999);
add_action('wp_print_styles', 'blekitni_dequeue_woocommerce_styles', 999);
add_action('wp_footer', 'blekitni_dequeue_woocommerce_styles', 0);

add_action(
    'wp_enqueue_scripts',
    static function () {
        if (!function_exists('is_product') || !is_product()) {
            return;
        }
        $product = wc_get_product(get_queried_object_id());
        if (!$product || !$product->is_type('variable')) {
            return;
        }
        $script = '/assets/woocommerce/variation-template.js';
        wp_enqueue_script(
            'blekitni-store-variation-template',
            get_template_directory_uri() . $script,
            ['wp-util'],
            (string) filemtime(get_template_directory() . $script),
            true,
        );
    },
    30,
);
