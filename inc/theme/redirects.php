<?php
defined('ABSPATH') || exit();

/**
 * Obsługa starych lub ręcznie wpisanych adresów z polskim znakiem.
 */
function blekitni_redirect_legacy_fee_url() {
    $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $path = wp_parse_url($request_uri, PHP_URL_PATH);

    if ($path && trim(rawurldecode($path), '/') === 'opłaty') {
        wp_safe_redirect(home_url('/oplaty/'), 301);
        exit();
    }
}
add_action('template_redirect', 'blekitni_redirect_legacy_fee_url');

add_action(
    'template_redirect',
    static function () {
        $path = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
        if (is_string($path) && untrailingslashit($path) === '/sekcja-hero/1-dla-blekitnych') {
            wp_safe_redirect(home_url('/1-5-procent-dla-blekitnych/'), 301);
            exit();
        }
    },
    1,
);

/** News live under /aktualnosci/ without changing team and product permalinks. */
add_filter(
    'post_link',
    function ($url, $post, $leavename) {
        return $post->post_type === 'post'
            ? home_url('/aktualnosci/' . ($leavename ? '%postname%' : $post->post_name) . '/')
            : $url;
    },
    10,
    3,
);
add_action('init', function () {
    add_rewrite_rule('^aktualnosci/([^/]+)/?$', 'index.php?name=$matches[1]', 'top');
});
add_action(
    'template_redirect',
    function () {
        if (!is_singular('post') || is_preview() || is_feed()) {
            return;
        }
        $path = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
        $canonical = get_permalink();
        if (untrailingslashit($path) !== untrailingslashit(wp_parse_url($canonical, PHP_URL_PATH))) {
            wp_safe_redirect($canonical, 301);
            exit();
        }
    },
    1,
);
