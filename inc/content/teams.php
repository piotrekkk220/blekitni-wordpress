<?php
if (!defined("ABSPATH")) {
    exit();
}

// Drużyny
function wyswietl_liste_druzyn()
{
    $args = [
        "post_type" => "druzyny",
        "posts_per_page" => -1,
        "no_found_rows" => true,
        "orderby" => "title",
        "order" => "ASC",
    ];
    $query = new WP_Query($args);
    $output = '<div class="custom-trainer-grid">';
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $permalink = get_permalink();
            $foto = get_the_post_thumbnail_url(get_the_ID(), "medium");
            if (!$foto) {
                $foto =
                    get_template_directory_uri() .
                    "/assets/images/default-avatar.png";
            }
            $powiazani_trenerzy = blekitni_get_custom_field("trenerzy_druzyny");
            $output .=
                '<a href="' .
                esc_url($permalink) .
                '" class="custom-trainer-link-wrapper">';
            $output .= '<div class="custom-trainer-card">';
            $output .= '<div class="custom-trainer-img-wrapper">';
            $output .=
                '<img src="' .
                esc_url($foto) .
                '" alt="' .
                esc_attr(get_the_title()) .
                '">';
            $output .= "</div>";
            $output .= '<div class="custom-trainer-info">';
            $output .=
                '<h3 class="custom-trainer-title">' .
                esc_html(get_the_title()) .
                "</h3>";
            if ($powiazani_trenerzy) {
                $imiona_trenerow = [];
                foreach ($powiazani_trenerzy as $trener) {
                    $trener_id = is_object($trener) ? $trener->ID : $trener;
                    $imiona_trenerow[] = get_the_title($trener_id);
                }
                $etykieta =
                    count($imiona_trenerow) > 1 ? "Trenerzy: " : "Trener: ";
                $output .=
                    '<p class="custom-trainer-role">' .
                    $etykieta .
                    esc_html(implode(", ", $imiona_trenerow)) .
                    "</p>";
            } else {
                $output .=
                    '<p class="custom-trainer-no-coach">Brak przypisanego trenera</p>';
            }
            $output .= "</div>";
            $output .= "</div>";
            $output .= "</a>";
        }
        wp_reset_postdata();
    } else {
        $output .= "<p>Brak dodanych drużyn w panelu.</p>";
    }
    $output .= "</div>";
    return $output;
}
add_shortcode("lista_druzyn", "wyswietl_liste_druzyn");
