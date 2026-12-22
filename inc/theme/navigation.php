<?php
if (!defined("ABSPATH")) {
    exit();
}

/**
 * Wyświetla obecne linki nagłówka, dopóki nie przypiszesz menu w panelu WordPressa.
 */
function blekitni_header_menu_fallback($args)
{
    $links = [
        "header_left" => [
            "Aktualności" => get_permalink(get_option("page_for_posts")),
            "Harmonogram" => home_url("/harmonogram/"),
            "Drużyny" => home_url("/druzyny/"),
            "Trenerzy" => home_url("/trenerzy/"),
        ],
        "header_right" => [
            "Dokumenty" => home_url("/dokumenty/"),
            "Harmonogram" => home_url("/harmonogram/"),
            "Kontakt" => home_url("/kontakt/"),
            "Zapisz dziecko" => home_url("/zapisz-dziecko/"),
        ],
        "mobile_menu" => [
            "Aktualności" => get_permalink(get_option("page_for_posts")),
            "Harmonogram" => home_url("/harmonogram/"),
            "Drużyny" => home_url("/druzyny/"),
            "Trenerzy" => home_url("/trenerzy/"),
            "Dokumenty" => home_url("/dokumenty/"),
            "Kontakt" => home_url("/kontakt/"),
            "Zapisz dziecko" => home_url("/zapisz-dziecko/"),
        ],
    ];
    $location = isset($args["theme_location"]) ? $args["theme_location"] : "";
    if (empty($links[$location])) {
        return;
    }
    echo '<ul class="' . esc_attr($args["menu_class"]) . '">';
    foreach ($links[$location] as $label => $url) {
        echo '<li><a href="' .
            esc_url($url) .
            '">' .
            esc_html($label) .
            "</a></li>";
    }
    echo "</ul>";
}

/**
 * Zachowuje jeden, bezpieczny adres strony opłat we wszystkich menu.
 * Starsze pozycje menu mogły zostać zapisane jako /opłaty/.
 */
function blekitni_normalize_fee_menu_url(array $items): array
{
    foreach ($items as $item) {
        $path = wp_parse_url($item->url, PHP_URL_PATH);

        if ($path && trim(rawurldecode($path), "/") === "opłaty") {
            $item->url = home_url("/oplaty/");
        }
    }

    return $items;
}
add_filter("wp_nav_menu_objects", "blekitni_normalize_fee_menu_url");

/** Zastępuje Opłaty harmonogramem wyłącznie w menu nagłówka. */
function blekitni_replace_header_fee_with_schedule(array $items, $args): array
{
    $location = is_object($args) && isset($args->theme_location)
        ? $args->theme_location
        : "";

    if (!in_array($location, ["header_right", "mobile_menu"], true)) {
        return $items;
    }

    foreach ($items as $item) {
        $path = wp_parse_url($item->url, PHP_URL_PATH);
        $is_fee_link = $path && trim(rawurldecode($path), "/") === "oplaty";

        if ($is_fee_link || trim(wp_strip_all_tags($item->title)) === "Opłaty") {
            $item->title = "Harmonogram";
            $item->url = home_url("/harmonogram/");
        }
    }

    return $items;
}
add_filter("wp_nav_menu_objects", "blekitni_replace_header_fee_with_schedule", 20, 2);
/** Zamienia miejscami „O nas” oraz „Harmonogram” w menu nagłówka. */
function blekitni_swap_header_about_and_schedule(array $items, $args): array
{
    $location = is_object($args) && isset($args->theme_location)
        ? $args->theme_location
        : "";

    foreach ($items as $item) {
        $title = trim(wp_strip_all_tags($item->title));

        if (("header_left" === $location || "mobile_menu" === $location) && "O nas" === $title) {
            $item->title = "Harmonogram";
            $item->url = home_url("/harmonogram/");
        }

        if (("header_right" === $location || "mobile_menu" === $location) && "Harmonogram" === $title) {
            $item->title = "O nas";
            $item->url = home_url("/o-nas/");
        }
    }

    return $items;
}
add_filter("wp_nav_menu_objects", "blekitni_swap_header_about_and_schedule", 30, 2);
/** Zamienia miejscami „Aktualności” oraz „Sklep” w menu nagłówka. */
function blekitni_swap_header_news_and_store(array $items, $args): array
{
    $location = is_object($args) && isset($args->theme_location)
        ? $args->theme_location
        : "";

    foreach ($items as $item) {
        $title = trim(wp_strip_all_tags($item->title));

        if (("header_left" === $location || "mobile_menu" === $location) && "Aktualności" === $title) {
            $item->title = "Sklep";
            $item->url = home_url("/sklep/");
        }

        if (("header_right" === $location || "mobile_menu" === $location) && "Sklep" === $title) {
            $item->title = "Aktualności";
            $item->url = get_permalink(get_option("page_for_posts"));
        }
    }

    return $items;
}
add_filter("wp_nav_menu_objects", "blekitni_swap_header_news_and_store", 40, 2);

/** Keep the schedule link consistent for saved and fallback menus. */
function blekitni_schedule_menu_url(array $items): array {
    foreach ($items as $item) {
        if (trim(wp_strip_all_tags($item->title)) === 'Harmonogram') { $item->url = home_url('/harmonogram/'); }
    }
    return $items;
}
add_filter('wp_nav_menu_objects', 'blekitni_schedule_menu_url', 50);
