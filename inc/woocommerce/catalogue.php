<?php
defined('ABSPATH') || exit();

function blekitni_get_catalogue_context(): array {
    $selected_category = isset($_GET['kategoria']) ? sanitize_title(wp_unslash($_GET['kategoria'])) : '';
    $selected_use = isset($_GET['rodzaj']) ? sanitize_key(wp_unslash($_GET['rodzaj'])) : '';
    if (!in_array($selected_use, ['treningowe', 'meczowe'], true)) {
        $selected_use = '';
    }
    $sort = isset($_GET['sortowanie']) ? sanitize_key(wp_unslash($_GET['sortowanie'])) : 'domyslne';
    $min_price = isset($_GET['cena_od']) ? max(0, (float) wp_unslash($_GET['cena_od'])) : 0;
    $max_price = isset($_GET['cena_do']) ? max(0, (float) wp_unslash($_GET['cena_do'])) : 0;
    $current_page = isset($_GET['strona']) ? max(1, absint($_GET['strona'])) : 1;
    $store_root = term_exists('Sklep Błękitni', 'product_cat');
    $store_root_id = is_array($store_root) ? (int) $store_root['term_id'] : (int) $store_root;
    $categories = get_terms([
        'taxonomy' => 'product_cat',
        'hide_empty' => true,
        'parent' => $store_root_id,
    ]);
    $product_uses = get_terms([
        'taxonomy' => 'blekitni_product_use',
        'hide_empty' => false,
    ]);
    $query_args = [
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'paged' => $current_page,
        'orderby' => 'menu_order title',
        'order' => 'ASC',
    ];

    $tax_query = [];
    if ($selected_category) {
        $tax_query[] = [
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => $selected_category,
        ];
    }
    if ($selected_use) {
        $tax_query[] = [
            'taxonomy' => 'blekitni_product_use',
            'field' => 'slug',
            'terms' => $selected_use,
        ];
    }
    if ($tax_query) {
        $query_args['tax_query'] = $tax_query;
    }

    if ($min_price || $max_price) {
        $price_query = ['key' => '_price', 'type' => 'NUMERIC'];
        if ($min_price && $max_price) {
            $price_query['value'] = [$min_price, $max_price];
            $price_query['compare'] = 'BETWEEN';
        } elseif ($min_price) {
            $price_query['value'] = $min_price;
            $price_query['compare'] = '>=';
        } else {
            $price_query['value'] = $max_price;
            $price_query['compare'] = '<=';
        }
        $query_args['meta_query'] = [$price_query];
    }

    if ('cena-rosnaco' === $sort || 'cena-malejaco' === $sort) {
        $query_args['meta_key'] = '_price';
        $query_args['orderby'] = 'meta_value_num';
        $query_args['order'] = 'cena-malejaco' === $sort ? 'DESC' : 'ASC';
    } elseif ('nazwa' === $sort) {
        $query_args['orderby'] = 'title';
    }

    $products = new WP_Query($query_args);
    $pagination_args = array_filter([
        'kategoria' => $selected_category,
        'rodzaj' => $selected_use,
        'sortowanie' => 'domyslne' !== $sort ? $sort : '',
        'cena_od' => $min_price ?: '',
        'cena_do' => $max_price ?: '',
    ]);

    return compact(
        'selected_category',
        'selected_use',
        'sort',
        'min_price',
        'max_price',
        'current_page',
        'categories',
        'product_uses',
        'products',
        'pagination_args',
    );
}

/** Catalogue shortcode keeps shop content editable without an extra editor block. */
function blekitni_catalogue_shortcode(): string {
    if (!class_exists('WooCommerce')) {
        return '';
    }
    ob_start();
    get_template_part('template-parts/store/catalogue', null, blekitni_get_catalogue_context());
    return ob_get_clean();
}
add_shortcode('blekitni_catalogue', 'blekitni_catalogue_shortcode');
