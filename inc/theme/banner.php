<?php
defined('ABSPATH') || exit();

/** Shared fallback only: individual featured images keep priority. */
function blekitni_default_banner_image() {
    $image = wp_get_attachment_image_url(absint(get_theme_mod('blekitni_default_banner_image')), 'full');
    return $image ?: get_template_directory_uri() . '/assets/images/tlo1.webp';
}

add_action('customize_register', function ($customizer) {
    $customizer->add_section('blekitni_banners', [
        'title' => 'Błękitni - Nagłówki podstron',
        'priority' => 35,
    ]);
    $customizer->add_setting('blekitni_default_banner_image', [
        'default' => 0,
        'sanitize_callback' => 'absint',
    ]);
    $customizer->add_control(
        new WP_Customize_Media_Control($customizer, 'blekitni_default_banner_image', [
            'label' => 'Domyślne zdjęcie nagłówka',
            'description' =>
                'Zmienia tło podstron bez własnego obrazka wyróżniającego. Zdjęcia artykułów i nagłówek Aktualności zachowują pierwszeństwo. Nie zmienia slidera hero strony głównej.',
            'section' => 'blekitni_banners',
            'mime_type' => 'image',
        ]),
    );
});
