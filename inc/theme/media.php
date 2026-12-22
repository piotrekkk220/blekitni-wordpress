<?php
if (!defined("ABSPATH")) {
    exit();
}

/**
 * Domyślny typ linku obrazka.
 */
add_filter("theme_mod_image_default_link_type", function () {
    return "file";
});
/**
 * Klasa dla galerii.
 */
add_filter("gallery_style", function ($style) {
    return preg_replace("/<div/", '<div class="lightbox-gallery"', $style, 1);
});

/**
 * Gdy obraz z biblioteki mediów nie ma własnego tekstu alternatywnego,
 * wykorzystujemy jego tytuł. To bezpieczny punkt wyjścia dla starszych wpisów;
 * opis można nadal doprecyzować bezpośrednio w bibliotece mediów.
 */
function blekitni_attachment_title_as_fallback_alt(array $attributes, $attachment): array
{
    if (!empty($attributes["alt"]) || empty($attachment->post_title)) {
        return $attributes;
    }

    $attributes["alt"] = wp_strip_all_tags($attachment->post_title);
    return $attributes;
}
add_filter("wp_get_attachment_image_attributes", "blekitni_attachment_title_as_fallback_alt", 20, 2);
