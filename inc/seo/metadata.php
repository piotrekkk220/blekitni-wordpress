<?php
defined('ABSPATH') || exit();

/**
 * Ustawienia podstawowego SEO dostępne w: Wygląd → Dostosuj → SEO strony.
 */
function blekitni_customize_seo($customize) {
    $customize->add_section('blekitni_seo', [
        'title' => 'SEO strony',
        'priority' => 35,
    ]);
    $customize->add_setting('blekitni_seo_home_description', [
        'default' => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $customize->add_control('blekitni_seo_home_description', [
        'label' => 'Opis strony głównej',
        'description' => 'Krótki opis widoczny w wynikach wyszukiwania i przy udostępnianiu.',
        'section' => 'blekitni_seo',
        'type' => 'textarea',
    ]);
    $customize->add_setting('blekitni_seo_share_image', [
        'default' => '',
        'sanitize_callback' => 'absint',
    ]);
    $customize->add_control(
        new WP_Customize_Media_Control($customize, 'blekitni_seo_share_image', [
            'label' => 'Obrazek do udostępniania',
            'description' =>
                'Zalecany format: 1200 × 630 px. Będzie używany, gdy wpis lub strona nie mają obrazka wyróżniającego.',
            'section' => 'blekitni_seo',
            'mime_type' => 'image',
        ]),
    );
}
add_action('customize_register', 'blekitni_customize_seo');
/**
 * Nie dodawaj własnych metadanych, gdy przejmie je wtyczka SEO.
 */
function blekitni_has_seo_plugin() {
    return defined('WPSEO_VERSION') ||
        defined('RANK_MATH_VERSION') ||
        defined('AIOSEO_VERSION') ||
        defined('SEOPRESS_VERSION');
}
function blekitni_get_seo_description() {
    if (is_front_page()) {
        $description = get_theme_mod('blekitni_seo_home_description');
        if (!empty($description)) {
            return $description;
        }
        return 'Wejherowska Akademia Piłkarska Błękitni Wejherowo - treningi piłkarskie dla dzieci i młodzieży, drużyny, aktualności oraz sklep klubowy.';
    }
    $term = get_queried_object();
    if ($term instanceof WP_Term && $term->taxonomy === 'product_cat') {
        return $term->name . ' – sklep Błękitnych Wejherowo. Zobacz produkty z tej kategorii i sprawdź ich ceny.';
    }
    if (is_singular('druzyny')) {
        return sprintf(
            'Błękitni Wejherowo – drużyna %s. Poznaj sztab szkoleniowy i sprawdź informacje o treningach tej grupy w akademii.',
            wp_strip_all_tags(get_the_title(get_queried_object_id()), true),
        );
    }
    if (is_singular('product')) {
        return sprintf('%s w sklepie Błękitnych Wejherowo. Sprawdź szczegóły produktu i dostępne opcje zamówienia.', get_the_title(get_queried_object_id()));
    }
    if (is_singular() && has_excerpt()) {
        return wp_strip_all_tags(get_the_excerpt(), true);
    }
    if (is_singular()) {
        $content = wp_strip_all_tags(
            strip_shortcodes((string) get_post_field('post_content', get_queried_object_id())),
            true,
        );
        if ($content) {
            return wp_trim_words($content, 28, '');
        }
    }
    if (is_page('sklep')) {
        return 'Oficjalny sklep Błękitni Wejherowo - odzież i akcesoria dla zawodników oraz kibiców.';
    }
    if (is_home()) {
        return 'Najnowsze aktualności Wejherowskiej Akademii Piłkarskiej Błękitni Wejherowo.';
    }
    if (is_post_type_archive('druzyny')) {
        return 'Poznaj drużyny Wejherowskiej Akademii Piłkarskiej Błękitni Wejherowo.';
    }
    if (is_page()) {
        return get_the_title(get_queried_object_id()) . ' – informacje dla zawodników i rodziców Akademii Piłkarskiej Błękitni Wejherowo.';
    }
    if (is_tax() || is_category() || is_tag()) {
        return single_term_title('', false) . ' – Błękitni Wejherowo. Zobacz wszystkie pozycje w tej kategorii.';
    }
    $description = get_bloginfo('description', 'display');
    if (!empty($description)) {
        return $description;
    }
    return 'Wejherowska Akademia Piłkarska Błękitni Wejherowo - treningi piłkarskie dla dzieci i młodzieży, drużyny, aktualności oraz sklep klubowy.';
}
function blekitni_get_seo_image() {
    if (is_singular() && has_post_thumbnail()) {
        $image = get_the_post_thumbnail_url(get_queried_object_id(), 'large');
        if ($image) {
            return $image;
        }
    }
    $image_id = absint(get_theme_mod('blekitni_seo_share_image'));
    if ($image_id) {
        $image = wp_get_attachment_image_url($image_id, 'full');
        if ($image) {
            return $image;
        }
    }
    return get_template_directory_uri() . '/assets/images/tlo1.webp';
}
function blekitni_output_basic_seo() {
    if (is_admin() || is_feed() || blekitni_has_seo_plugin()) {
        return;
    }
    $description = trim(wp_strip_all_tags(blekitni_get_seo_description(), true));
    $title = wp_get_document_title();
    $url = is_singular()
        ? get_permalink(get_queried_object_id())
        : (is_home()
            ? get_permalink((int) get_option('page_for_posts'))
            : null);
    if (is_category() || is_tag() || is_tax()) {
        $url = get_term_link(get_queried_object());
    }
    if (is_front_page()) {
        $url = home_url('/');
    } elseif (is_post_type_archive()) {
        $url = get_post_type_archive_link(get_queried_object()->name);
    }
    echo "\n<meta property=\"og:site_name\" content=\"Błękitni Wejherowo\">";
    if (is_paged()) {
        $url = get_pagenum_link(get_query_var('paged'), false);
    }
    if (is_string($url) && $url && (is_home() || is_archive() || get_queried_object() instanceof WP_Term)) {
        $collection = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $title,
            'description' => $description,
            'url' => $url,
            'inLanguage' => 'pl-PL',
        ];
        printf(
            "\n<script type=\"application/ld+json\">%s</script>",
            wp_json_encode($collection, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG),
        );
    }
    $type = is_singular('post') ? 'article' : 'website';
    $image = blekitni_get_seo_image();
    if ($description) {
        printf("\n<meta name=\"description\" content=\"%s\">", esc_attr($description));
        printf("\n<meta property=\"og:description\" content=\"%s\">", esc_attr($description));
        printf("\n<meta name=\"twitter:description\" content=\"%s\">", esc_attr($description));
    }
    printf("\n<meta property=\"og:title\" content=\"%s\">", esc_attr($title));
    printf("\n<meta property=\"og:type\" content=\"%s\">", esc_attr($type));
    if (is_string($url) && $url) {
        printf("\n<meta property=\"og:url\" content=\"%s\">", esc_url($url));
    }
    printf("\n<meta property=\"og:image\" content=\"%s\">", esc_url($image));
    printf("\n<meta name=\"twitter:card\" content=\"summary_large_image\">");
    printf("\n<meta name=\"twitter:title\" content=\"%s\">", esc_attr($title));
    printf("\n<meta name=\"twitter:image\" content=\"%s\">", esc_url($image));
}
add_action('wp_head', 'blekitni_output_basic_seo', 5);

/**
 * Dane strukturalne ułatwiają wyszukiwarkom rozpoznanie organizacji,
 * lokalizacji i oficjalnej strony akademii.
 */
function blekitni_output_structured_data() {
    if (is_admin() || is_feed() || !is_front_page() || blekitni_has_seo_plugin()) {
        return;
    }

    $site_url = home_url('/');
    $logo_url = get_template_directory_uri() . '/assets/images/logo.svg';
    $data = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'SportsOrganization',
                '@id' => $site_url . '#academy',
                'name' => 'Wejherowska Akademia Piłkarska Błękitni Wejherowo',
                'url' => $site_url,
                'sport' => 'Piłka nożna',
                'logo' => $logo_url,
                'image' => blekitni_get_seo_image(),
                'telephone' => '+48000000000',
                'email' => 'klub@example.test',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'ul. Przykładowa 1',
                    'postalCode' => '84-200',
                    'addressLocality' => 'Wejherowo',
                    'addressCountry' => 'PL',
                ],
                'sameAs' => ['https://www.facebook.com/blekitni.wejherowo'],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $site_url . '#website',
                'url' => $site_url,
                'name' => 'Wejherowska Akademia Piłkarska Błękitni Wejherowo',
                'inLanguage' => 'pl-PL',
                'publisher' => ['@id' => $site_url . '#academy'],
            ],
        ],
    ];

    printf(
        "\n<script type=\"application/ld+json\">%s</script>",
        wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG),
    );
}
add_action('wp_head', 'blekitni_output_structured_data', 6);

/** Informuje roboty o standardowej mapie witryny WordPressa. */
function blekitni_add_sitemap_to_robots($output, $public) {
    if (
        !$public ||
        blekitni_has_seo_plugin() ||
        !function_exists('wp_sitemaps_enabled') ||
        !wp_sitemaps_enabled() ||
        false !== stripos($output, 'Sitemap:')
    ) {
        return $output;
    }

    return rtrim($output) . "\nSitemap: " . esc_url(home_url('/wp-sitemap.xml')) . "\n";
}
add_filter('robots_txt', 'blekitni_add_sitemap_to_robots', 10, 2);

/** Udostępnia popularny adres /sitemap.xml jako przekierowanie do mapy WP. */
function blekitni_redirect_standard_sitemap() {
    $request_path = isset($_SERVER['REQUEST_URI'])
        ? wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH)
        : '';

    if (
        blekitni_has_seo_plugin() ||
        !function_exists('wp_sitemaps_enabled') ||
        !wp_sitemaps_enabled() ||
        '/sitemap.xml' !== $request_path
    ) {
        return;
    }

    wp_safe_redirect(home_url('/wp-sitemap.xml'), 301);
    exit();
}
add_action('template_redirect', 'blekitni_redirect_standard_sitemap');

/** Dodatkowe metadane i dane strukturalne bez zależności od wtyczki SEO. */
function blekitni_output_enhanced_seo(): void {
    if (is_admin() || is_feed() || blekitni_has_seo_plugin()) {
        return;
    }
    echo "\n<meta property=\"og:locale\" content=\"pl_PL\">";
    echo "\n<meta name=\"theme-color\" content=\"#075db2\">";

    if (!is_singular() || is_front_page()) {
        return;
    }
    $title = wp_strip_all_tags(get_the_title(), true);
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => home_url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => get_permalink()],
        ],
    ];
    printf(
        "\n<script type=\"application/ld+json\">%s</script>",
        wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG),
    );
}
add_action('wp_head', 'blekitni_output_enhanced_seo', 7);

function blekitni_exclude_trainers_from_sitemap(array $post_types): array {
    unset($post_types['trenerzy']);
    return $post_types;
}
add_filter('wp_sitemaps_post_types', 'blekitni_exclude_trainers_from_sitemap');

/** Canonicale archiwów, paginacji i filtrów sklepu. */
function blekitni_output_archive_canonical(): void {
    if (
        is_admin() ||
        is_feed() ||
        is_404() ||
        is_search() ||
        blekitni_has_seo_plugin() ||
        (is_singular() && !is_page('sklep'))
    ) {
        return;
    }
    if (is_home()) {
        $url = get_permalink((int) get_option('page_for_posts'));
    } elseif (is_post_type_archive()) {
        $url = get_post_type_archive_link((string) get_query_var('post_type'));
    } elseif (is_tax() || is_category() || is_tag()) {
        $term = get_queried_object();
        $url = $term instanceof WP_Term ? get_term_link($term) : home_url('/');
    } else {
        $url = home_url('/');
    }
    $paged = max(1, (int) get_query_var('paged'));
    if ($paged > 1) {
        $url = get_pagenum_link($paged);
    }
    if (is_page('sklep')) {
        $page = max(1, absint($_GET['strona'] ?? 1));
        $url = $page > 1 ? add_query_arg('strona', $page, get_permalink()) : get_permalink();
    }
    printf("\n<link rel=\"canonical\" href=\"%s\">", esc_url($url));
}
add_action('wp_head', 'blekitni_output_archive_canonical', 8);

/** Wyłącza niewykorzystywane punkty wejścia i nie ujawnia autorów w sitemapie. */
function blekitni_disable_users_sitemap_provider($provider, string $name) {
    return 'users' === $name ? false : $provider;
}
add_filter('wp_sitemaps_add_provider', 'blekitni_disable_users_sitemap_provider', 10, 2);
/** WordPress dodaje canonical strony Sklep bez parametrów; zastępujemy go naszym. */
function blekitni_remove_store_default_canonical(): void {
    if (is_page('sklep')) {
        remove_action('wp_head', 'rel_canonical');
    }
}
add_action('template_redirect', 'blekitni_remove_store_default_canonical');

/** Cart, checkout and account views are session-specific. */
function blekitni_public_sitemap_pages(array $args, string $post_type): array {
    if ($post_type !== 'page' || !function_exists('wc_get_page_id')) {
        return $args;
    }
    $private = array_filter(array_map('wc_get_page_id', ['cart', 'checkout', 'myaccount']), static fn($id) => $id > 0);
    $args['post__not_in'] = array_unique(array_merge($args['post__not_in'] ?? [], $private));
    return $args;
}
add_filter('wp_sitemaps_posts_query_args', 'blekitni_public_sitemap_pages', 10, 2);
