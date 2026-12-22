<?php
defined('ABSPATH') || exit();

/**
 * Produkty importowane ze zdjęciami bez pola ALT nadal powinny mieć opis
 * czytelny dla wyszukiwarek i czytników ekranu.
 */
function blekitni_store_product_image_alt(array $attributes, $attachment): array {
    if (!empty($attributes['alt']) || !function_exists('wc_get_product')) {
        return $attributes;
    }

    global $product;

    if (
        class_exists('WC_Product') &&
        $product instanceof WC_Product &&
        (int) $product->get_image_id() === (int) $attachment->ID
    ) {
        $attributes['alt'] = $product->get_name();
    }

    return $attributes;
}
add_filter('wp_get_attachment_image_attributes', 'blekitni_store_product_image_alt', 10, 2);

function blekitni_store_coupon_message(string $message): string {
    if (false !== strpos(wp_strip_all_tags($message), 'Proszę wpisać kod kuponu')) {
        return 'Wpisz kod rabatowy w polu kuponu.';
    }

    return $message;
}
add_filter('woocommerce_coupon_error', 'blekitni_store_coupon_message');
/** Produkty są odbierane osobiście, więc nie zbieramy drugiego adresu wysyłki. */
add_filter('woocommerce_cart_needs_shipping_address', '__return_false');

/** The custom catalogue owns the shop loop; keep WooCommerce single-product rendering. */
add_action(
    'template_redirect',
    function () {
        if (
            function_exists('is_shop') &&
            is_shop() &&
            has_shortcode(get_post_field('post_content', get_queried_object_id()), 'blekitni_catalogue')
        ) {
            remove_filter('the_content', ['WC_Template_Loader', 'unsupported_theme_shop_content_filter'], 10);
        }
        if (function_exists('is_account_page') && is_account_page()) {
            wp_safe_redirect(home_url('/sklep/'), 302);
            exit();
        }
    },
    20,
);
