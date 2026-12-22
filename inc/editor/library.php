<?php
defined('ABSPATH') || exit();

function blekitni_register_editor_library(): void {
    register_block_type('blekitni/shortcode-preview', [
        'api_version' => 3,
        'attributes' => ['text' => ['type' => 'string']],
        'supports' => ['inserter' => false],
        'render_callback' => static function ($attrs) {
            $text = $attrs['text'] ?? '';
            return in_array(
                $text,
                [
                    '[harmonogram_treningow]',
                    '[lista_trenerow]',
                    '[lista_druzyn]',
                    '[blekitni_catalogue]',
                    '[blekitni_cookie_settings]',
                ],
                true,
            )
                ? do_shortcode($text)
                : '';
        },
    ]);
    $asset_path = get_template_directory() . '/assets/editor/index.asset.php';
    if (file_exists($asset_path)) {
        $asset = require $asset_path;
        wp_register_script(
            'blekitni-editor',
            get_template_directory_uri() . '/assets/editor/index.js',
            $asset['dependencies'],
            $asset['version'],
            true,
        );
    }
    foreach (['facilities-map', 'content-list', 'team-profile'] as $name) {
        register_block_type(get_template_directory() . '/assets/blocks/' . $name);
    }
    $styles = [
        'core/group' => [
            'banner' => 'Panel gradientowy',
            'section' => 'Sekcja treści',
            'note' => 'Wyróżnienie z kreską',
            'card' => 'Karta treści',
            'intro' => 'Wprowadzenie',
        ],
        'core/heading' => [
            'accent' => 'Pionowa kreska',
            'divider' => 'Pozioma linia',
            'lines' => 'Pionowa i pozioma linia',
        ],
        'core/list' => ['cards' => 'Lista kafelków'],
        'core/separator' => ['vertical' => 'Linia pionowa'],
        'core/image' => ['image' => 'Zdjęcie z zaokrągleniem'],
    ];
    foreach ($styles as $block => $variants) {
        foreach ($variants as $name => $label) {
            register_block_style($block, ['name' => 'blekitni-' . $name, 'label' => $label]);
        }
    }
    register_block_pattern_category('blekitni', ['label' => 'Błękitni - gotowe sekcje']);
    $heading =
        '<!-- wp:heading {"level":3,"className":"is-style-blekitni-lines"} --><h3 class="wp-block-heading is-style-blekitni-lines">Tytuł sekcji</h3><!-- /wp:heading -->';
    $paragraph = '<!-- wp:paragraph --><p>Wpisz treść sekcji…</p><!-- /wp:paragraph -->';
    $patterns = [
        'section' => [
            'Sekcja z nagłówkiem i liniami',
            '<!-- wp:group {"className":"is-style-blekitni-section"} --><div class="wp-block-group is-style-blekitni-section">' .
            $heading .
            $paragraph .
            '</div><!-- /wp:group -->',
        ],
        'contact' => [
            'Kontakt - osoba i telefon',
            '<!-- wp:group {"className":"is-style-blekitni-section"} --><div class="wp-block-group is-style-blekitni-section">' .
            $heading .
            '<!-- wp:paragraph --><p><strong>Imię i nazwisko</strong><br>tel. <a href="tel:+48000000000">000 000 000</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->',
        ],
        'banner' => [
            'Panel gradientowy',
            '<!-- wp:group {"className":"is-style-blekitni-banner"} --><div class="wp-block-group is-style-blekitni-banner"><!-- wp:heading --><h2 class="wp-block-heading">Tytuł wyróżnionej sekcji</h2><!-- /wp:heading --></div><!-- /wp:group -->',
        ],
        'columns' => [
            'Dwie karty obok siebie',
            '<!-- wp:columns --><div class="wp-block-columns">' .
            str_repeat(
                '<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"is-style-blekitni-card"} --><div class="wp-block-group is-style-blekitni-card">' .
                    $heading .
                    $paragraph .
                    '</div><!-- /wp:group --></div><!-- /wp:column -->',
                2,
            ) .
            '</div><!-- /wp:columns -->',
        ],
        'cta' => [
            'Zaproszenie z przyciskiem',
            '<!-- wp:group {"className":"is-style-blekitni-note"} --><div class="wp-block-group is-style-blekitni-note">' .
            $heading .
            $paragraph .
            '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' .
            esc_url(home_url('/kontakt/')) .
            '">Skontaktuj się z nami</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->',
        ],
        'document' => [
            'Dokument do pobrania',
            '<!-- wp:group {"className":"is-style-blekitni-card"} --><div class="wp-block-group is-style-blekitni-card">' .
            $heading .
            $paragraph .
            '<!-- wp:file /--></div><!-- /wp:group -->',
        ],
    ];
    foreach (
        [
            'team-goals' => 'Cele drużyny na ten sezon',
            'team-achievements' => 'Wyniki i osiągnięcia drużyny',
            'team-parents' => 'Informacje dla rodziców',
        ]
        as $slug => $title
    ) {
        $patterns[$slug] = [
            $title,
            '<!-- wp:group {"className":"is-style-blekitni-card"} --><div class="wp-block-group is-style-blekitni-card"><!-- wp:heading --><h2 class="wp-block-heading">' .
            esc_html($title) .
            '</h2><!-- /wp:heading -->' .
            $paragraph .
            '</div><!-- /wp:group -->',
        ];
    }
    $patterns['team-gallery'] = [
        'Galeria drużyny',
        '<!-- wp:heading --><h2 class="wp-block-heading">Z życia drużyny</h2><!-- /wp:heading --><!-- wp:gallery /-->',
    ];
    foreach ($patterns as $slug => [$title, $content]) {
        register_block_pattern('blekitni/' . $slug, [
            'title' => $title,
            'categories' => ['blekitni'],
            'content' => $content,
        ]);
    }
}
add_action('init', 'blekitni_register_editor_library', 9);
function blekitni_enqueue_editor_library(): void {
    wp_enqueue_script('blekitni-editor');
}
add_action('enqueue_block_editor_assets', 'blekitni_enqueue_editor_library');
function blekitni_editor_typefaces(): void {
    if (!is_admin()) {
        return;
    }
    wp_enqueue_style(
        'blekitni-editor-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap',
        [],
        null,
    );
    wp_enqueue_style(
        'blekitni-editor-icons',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css',
        [],
        '6.4.2',
    );
}
add_action('enqueue_block_assets', 'blekitni_editor_typefaces');
function blekitni_block_categories(array $categories): array {
    array_unshift($categories, ['slug' => 'blekitni', 'title' => 'Błękitni']);
    return $categories;
}
add_filter('block_categories_all', 'blekitni_block_categories');
function blekitni_register_page_settings(): void {
    add_post_type_support('druzyny', ['editor', 'custom-fields', 'thumbnail']);
    register_post_meta('druzyny', '_blekitni_team_players', [
        'type' => 'string',
        'single' => true,
        'show_in_rest' => true,
        'default' => '',
        'sanitize_callback' => 'sanitize_textarea_field',
        'auth_callback' => static function ($allowed, $key, $id) {
            return current_user_can('edit_post', $id);
        },
    ]);
    add_post_type_support('page', ['custom-fields', 'excerpt']);
    foreach (['_blekitni_heading', '_blekitni_badge', '_blekitni_lead', '_blekitni_hide_banner'] as $key) {
        $boolean = $key === '_blekitni_hide_banner';
        register_post_meta('page', $key, [
            'type' => $boolean ? 'boolean' : 'string',
            'single' => true,
            'show_in_rest' => true,
            'default' => $boolean ? false : '',
            'sanitize_callback' => $boolean ? 'rest_sanitize_boolean' : 'sanitize_text_field',
            'auth_callback' => static function ($allowed, $key, $id) {
                return current_user_can('edit_post', $id);
            },
        ]);
    }
}
add_action('init', 'blekitni_register_page_settings');
function blekitni_page_text(string $key, string $fallback, int $id = 0): string {
    $value = get_post_meta($id ?: get_queried_object_id(), '_blekitni_' . $key, true);
    return is_string($value) && $value !== '' ? $value : $fallback;
}
