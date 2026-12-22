<?php
defined('ABSPATH') || exit();

function blekitni_news_categories(): array {
    return get_terms([
        'taxonomy' => 'category',
        'hide_empty' => false,
        'slug' => ['akademia', 'rozgrywki', 'obozy', 'turnieje'],
    ]);
}
function blekitni_news_badges(int $id): void {
    $terms = get_the_category($id);
    if (!$terms) {
        return;
    }
    echo '<span class="news-categories">';
    foreach ($terms as $term) {
        if (in_array($term->slug, ['akademia', 'rozgrywki', 'obozy', 'turnieje'], true)) {
            echo '<span class="news-category">' . esc_html($term->name) . '</span>';
        }
    }
    echo '</span>';
}
function blekitni_news_filters(): void {
    $selected = isset($_GET['kategoria']) ? sanitize_title(wp_unslash($_GET['kategoria'])) : '';
    $url = get_permalink((int) get_option('page_for_posts'));
    echo '<nav class="news-filters" aria-label="Kategorie aktualności"><a ' .
        (!$selected ? 'aria-current="page" ' : '') .
        'href="' .
        esc_url($url) .
        '">Wszystkie</a>';
    foreach (blekitni_news_categories() as $term) {
        echo '<a ' .
            ($selected === $term->slug ? 'aria-current="page" ' : '') .
            'href="' .
            esc_url(add_query_arg('kategoria', $term->slug, $url)) .
            '">' .
            esc_html($term->name) .
            '</a>';
    }
    echo '</nav>';
}
add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_home() || empty($_GET['kategoria'])) {
        return;
    }
    $slug = sanitize_title(wp_unslash($_GET['kategoria']));
    if (in_array($slug, ['akademia', 'rozgrywki', 'obozy', 'turnieje'], true)) {
        $query->set('category_name', $slug);
    }
});
