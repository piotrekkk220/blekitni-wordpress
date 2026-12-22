<?php
defined('ABSPATH') || exit();

function blekitni_add_team_schedule_metabox(): void {
    add_meta_box(
        'blekitni_team_schedule',
        'Harmonogram treningów',
        'blekitni_render_team_schedule_metabox',
        'druzyny',
        'normal',
        'high',
    );
}
add_action('add_meta_boxes_druzyny', 'blekitni_add_team_schedule_metabox');

function blekitni_render_team_schedule_metabox(WP_Post $post): void {
    wp_nonce_field('blekitni_save_team_schedule', 'blekitni_team_schedule_nonce');
    $schedule = get_post_meta($post->ID, '_blekitni_team_schedule', true);
    ?>
    <p>Wpisz jeden trening w każdej linii, np. <code>Poniedziałek, 17:00-18:30, Boisko przy SP 5</code>.</p>
    <textarea class="widefat" rows="8" name="blekitni_team_schedule" placeholder="Dzień, godzina, miejsce"><?php echo esc_textarea(
        $schedule,
    ); ?></textarea>
    <?php
}

function blekitni_save_team_schedule(int $post_id): void {
    if (
        !isset($_POST['blekitni_team_schedule_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['blekitni_team_schedule_nonce'])),
            'blekitni_save_team_schedule',
        ) ||
        !current_user_can('edit_post', $post_id) ||
        wp_is_post_autosave($post_id) ||
        wp_is_post_revision($post_id)
    ) {
        return;
    }
    $schedule = isset($_POST['blekitni_team_schedule'])
        ? sanitize_textarea_field(wp_unslash($_POST['blekitni_team_schedule']))
        : '';
    if ('' === $schedule) {
        delete_post_meta($post_id, '_blekitni_team_schedule');
        return;
    }
    update_post_meta($post_id, '_blekitni_team_schedule', $schedule);
}
add_action('save_post_druzyny', 'blekitni_save_team_schedule');

function blekitni_render_team_schedule(int $team_id): void {
    $schedule = trim((string) get_post_meta($team_id, '_blekitni_team_schedule', true));
    if ('' === $schedule) {
        return;
    }
    $lines = array_filter(array_map('trim', preg_split("/\\r\\n|\\r|\\n/", $schedule)));
    if (empty($lines)) {
        return;
    }
    echo '<section class="team-schedule" aria-labelledby="team-schedule-title"><h2 id="team-schedule-title">Harmonogram treningów</h2><ul>';
    foreach ($lines as $line) {
        $parts = array_map('trim', explode(',', $line, 3));
        echo '<li>' .
            (count($parts) === 3
                ? '<strong>' .
                    esc_html($parts[0]) .
                    '</strong><span>' .
                    esc_html($parts[1]) .
                    '</span>' .
                    blekitni_facility_link($parts[2])
                : esc_html($line)) .
            '</li>';
    }
    echo '</ul></section>';
}

/** A single schedule entry per age cohort, with A/B times kept inside. */
function blekitni_training_schedule_shortcode(): string {
    $teams = get_posts([
        'post_type' => 'druzyny',
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
    $cohorts = [];
    foreach ($teams as $team) {
        $title = $team->post_title;
        $cohort = preg_replace('/\s*[-–-]\s*grupa\s+[A-Z]\s*$/iu', '', $title);
        preg_match('/grupa\s+([A-Z])\s*$/iu', $title, $match);
        $group = isset($match[1]) ? 'Grupa ' . strtoupper($match[1]) : '';
        $cohorts[$cohort][] = [
            'group' => $group,
            'schedule' => trim((string) get_post_meta($team->ID, '_blekitni_team_schedule', true)),
        ];
    }
    uksort($cohorts, 'strnatcasecmp');
    ob_start();
    echo '<div class="training-cohorts">';
    foreach ($cohorts as $title => $groups) {
        echo '<details class="training-cohort"><summary>' .
            esc_html($title) .
            '</summary><div class="training-cohort-body">';
        $rows = [];
        $missing = [];
        foreach ($groups as $group) {
            if ($group['schedule'] === '') {
                $missing[] = $group['group'];
                continue;
            }
            foreach (preg_split('/\R/u', $group['schedule']) as $line) {
                $parts = array_map('trim', explode(',', $line, 3));
                if (count($parts) !== 3) {
                    $rows[$line] = ['day' => $line, 'place' => '', 'times' => []];
                    continue;
                }
                [$day, $time, $place] = $parts;
                $key = $day . '|' . $place;
                if (!isset($rows[$key])) {
                    $rows[$key] = ['day' => $day, 'place' => $place, 'times' => []];
                }
                $rows[$key]['times'][] = ($group['group'] ? $group['group'] . ': ' : '') . $time;
            }
        }
        $days = ['Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek', 'Sobota', 'Niedziela'];
        uasort(
            $rows,
            static fn($a, $b) => (array_search($a['day'], $days, true) ?: 0) <=>
                (array_search($b['day'], $days, true) ?: 0),
        );
        if ($rows) {
            echo '<div class="training-table-scroll"><table class="training-table"><caption class="screen-reader-text">Treningi - ' .
                esc_html($title) .
                '</caption><thead><tr><th scope="col">Dzień</th><th scope="col">Godziny</th><th scope="col">Obiekt</th></tr></thead><tbody>';
            foreach ($rows as $row) {
                echo '<tr><th scope="row">' . esc_html($row['day']) . '</th><td>';
                foreach ($row['times'] as $time) {
                    $parts = explode(': ', $time, 2);
                    echo '<span class="training-time">';
                    if (count($parts) === 2) {
                        echo '<span class="training-group">' . esc_html($parts[0]) . ':</span> ';
                    }
                    echo '<span class="training-hours">' . esc_html(end($parts)) . '</span></span>';
                }
                echo '</td><td>' . blekitni_facility_link($row['place']) . '</td></tr>';
            }
            echo '</tbody></table></div>';
        }
        foreach ($missing as $group) {
            echo '<p>' .
                esc_html(
                    ($group ? $group . ' - ' : '') .
                        'Harmonogram w przygotowaniu. Skontaktuj się z trenerem.',
                ) .
                '</p>';
        }
        echo '</div></details>';
    }
    echo '</div>';
    return ob_get_clean();
}
add_shortcode('harmonogram_treningow', 'blekitni_training_schedule_shortcode');

function blekitni_facility_link(string $place): string {
    $locations = json_decode(
        file_get_contents(get_template_directory() . '/assets/blocks/facilities-map/locations.json'),
        true,
    );
    foreach ($locations as $location) {
        $needle = str_replace('Boisko ', '', explode(',', $location['name'])[0]);
        $matches =
            stripos($place, $needle) !== false ||
            (str_contains($place, 'Kąpin') && str_contains($needle, 'Kąpin')) ||
            (str_contains($place, 'SP8') && str_contains($needle, 'SP8')) ||
            (str_contains($place, 'Bukow') && str_contains($needle, 'Bukow')) ||
            (str_contains($place, 'Sucharsk') && str_contains($needle, 'Sucharsk'));
        if ($matches) {
            return '<a href="' .
                esc_url($location['googleMapsUrl']) .
                '" target="_blank" rel="noopener noreferrer">' .
                esc_html($place) .
                '</a>';
        }
    }
    return $place
        ? '<a href="' .
                esc_url(
                    'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($place . ', Wejherowo'),
                ) .
                '" target="_blank" rel="noopener noreferrer">' .
                esc_html($place) .
                '</a>'
        : '';
}
