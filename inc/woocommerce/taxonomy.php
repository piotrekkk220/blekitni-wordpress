<?php
defined('ABSPATH') || exit();

/** Rodzaj odzieży w sklepie: treningowa albo meczowa. */
function blekitni_register_product_use_taxonomy(): void {
    register_taxonomy(
        'blekitni_product_use',
        ['product'],
        [
            'labels' => [
                'name' => 'Rodzaj odzieży',
                'singular_name' => 'Rodzaj odzieży',
                'search_items' => 'Szukaj rodzajów',
                'all_items' => 'Wszystkie rodzaje',
                'edit_item' => 'Edytuj rodzaj',
                'add_new_item' => 'Dodaj rodzaj',
            ],
            'public' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'hierarchical' => false,
            'rewrite' => false,
            'show_in_rest' => true,
        ],
    );
}
add_action('init', 'blekitni_register_product_use_taxonomy', 5);

function blekitni_ensure_product_use_terms(): void {
    foreach (['treningowe' => 'Treningowe', 'meczowe' => 'Meczowe'] as $slug => $name) {
        if (!term_exists($slug, 'blekitni_product_use')) {
            wp_insert_term($name, 'blekitni_product_use', ['slug' => $slug]);
        }
    }
}
add_action('init', 'blekitni_ensure_product_use_terms', 6);
