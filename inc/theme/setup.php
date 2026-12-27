<?php
defined('ABSPATH') || exit();

/**
 * Konfiguracja motywu.
 */
function blekitni_setup_theme() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);
    register_nav_menus([
        'header_left' => 'Nagłówek - lewa strona',
        'header_right' => 'Nagłówek - prawa strona',
        'mobile_menu' => 'Menu mobilne',
    ]);
}
add_action('after_setup_theme', 'blekitni_setup_theme');

/** Keep editorial dashes consistent after WordPress typography is applied. */
function blekitni_plain_dashes($text) {
    return str_replace(["\u{2014}", "\u{2013}", '&#8212;', '&#8211;', '&mdash;', '&ndash;'], '-', $text);
}
foreach (['the_title', 'the_content', 'the_excerpt', 'get_the_archive_title'] as $filter) {
    add_filter($filter, 'blekitni_plain_dashes', 99);
}

// Native emoji avoid loading a blob worker blocked by the site's content policy.
add_action('after_setup_theme', static function () {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');
    remove_action('wp_print_styles', 'print_emoji_styles');
});
