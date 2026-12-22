<?php
if (!defined("ABSPATH")) {
    exit();
}

// Trenerzy
function wyswietl_liste_trenerow()
{
    $args = [
        "post_type" => "trenerzy",
        "posts_per_page" => -1,
        "no_found_rows" => true,
        "orderby" => "title",
        "order" => "ASC",
    ];
    $query = new WP_Query($args);
    $teams_by_trainer = [];
    $team_ids = get_posts([
        "post_type" => "druzyny",
        "posts_per_page" => -1,
        "no_found_rows" => true,
        "fields" => "ids",
    ]);
    foreach ($team_ids as $team_id) {
        $trainers = blekitni_get_custom_field("trenerzy_druzyny", $team_id);
        foreach ((array) $trainers as $trainer) {
            $trainer_id = is_object($trainer) ? $trainer->ID : $trainer;
            if ($trainer_id) {
                $teams_by_trainer[$trainer_id][] = '<a href="' . esc_url(get_permalink($team_id)) . '">' . esc_html(get_the_title($team_id)) . '</a>';
            }
        }
    }
    $output = '<div class="custom-trainer-grid">';
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $trener_id = get_the_ID();
            $foto = get_the_post_thumbnail_url($trener_id, "medium");
            if (!$foto) {
                $foto =
                    get_template_directory_uri() .
                    "/assets/images/default-avatar.png";
            }
            $licencja = blekitni_get_custom_field("licencja");
            $telefon = blekitni_get_custom_field("telefon");
            $team_names = $teams_by_trainer[$trener_id] ?? [];
            if ($team_names) {
                $rola = "Trener " . implode(", ", $team_names);
            } else {
                $rola = esc_html(blekitni_get_custom_field("rola_w_klubie"));
            }
            $output .= '<div class="custom-trainer-card" id="trener-' . absint($trener_id) . '">';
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
            if ($rola) {
                $output .=
                    '<p class="custom-trainer-role">' .
                    wp_kses_post($rola) .
                    "</p>";
            }
            if ($licencja) {
                $output .=
                    '<p class="custom-trainer-licence">' .
                    esc_html($licencja) .
                    "</p>";
            }
            if ($telefon) {
                $output .=
                    '<p class="custom-trainer-phone">tel. ' .
                    '<a href="tel:' . esc_attr(preg_replace('/[^+0-9]/', '', $telefon)) . '">' . esc_html($telefon) . '</a>' .
                    "</p>";
            }
            $output .= "</div>";
            $output .= "</div>";
        }
        wp_reset_postdata();
    } else {
        $output .= "<p>Brak dodanych trenerów w panelu.</p>";
    }
    $output .= "</div>";
    return $output;
}
add_shortcode("lista_trenerow", "wyswietl_liste_trenerow");
