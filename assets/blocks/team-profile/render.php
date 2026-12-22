<?php
if (!defined('ABSPATH')) {
    exit();
}
$id = absint($attributes['teamId'] ?? 0) ?: absint($block->context['postId'] ?? get_the_ID());
if (get_post_type($id) !== 'druzyny') {
    return;
}
$photo = get_the_post_thumbnail($id, 'large', ['class' => 'team-photo', 'loading' => 'lazy']);
$players = trim((string) get_post_meta($id, '_blekitni_team_players', true));
$trainers = (array) blekitni_get_custom_field('trenerzy_druzyny', $id);
?>
<section <?php echo get_block_wrapper_attributes(['class' => 'team-profile']); ?>>
<div class="team-profile-heading"><span>JEDNA DRUŻYNA. WSPÓLNA PASJA.</span><h2><?php echo esc_html(
    get_the_title($id),
); ?></h2></div>
<?php if ($photo): ?><figure class="team-squad-photo"><?php
echo $photo;
if ($players): ?><figcaption><?php echo nl2br(esc_html($players)); ?></figcaption><?php endif;
?></figure><?php elseif ($players): ?><div class="team-roster"><h3>Zawodnicy</h3><p><?php echo nl2br(
    esc_html($players),
); ?></p></div><?php endif; ?>
<div class="team-profile-grid"><aside class="team-staff"><h2>Sztab szkoleniowy</h2>
<?php foreach ($trainers as $trainer):

    $tid = is_object($trainer) ? $trainer->ID : absint($trainer);
    if (!$tid || get_post_status($tid) !== 'publish') {
        continue;
    }
    $phone = blekitni_get_custom_field('telefon', $tid);
    ?>
<div class="team-coach"><a href="<?php echo esc_url(
    home_url('/trenerzy/#trener-' . $tid),
); ?>"><?php echo get_the_post_thumbnail($tid, 'medium', [
    'class' => 'team-coach-avatar',
]); ?><span><strong><?php echo esc_html(get_the_title($tid)); ?></strong><small><?php echo esc_html(
    blekitni_get_custom_field('licencja', $tid),
); ?></small></span></a><?php if ($phone): ?><a class="team-coach-phone" href="tel:<?php echo esc_attr(
    preg_replace('/[^+0-9]/', '', $phone),
); ?>"><?php echo esc_html($phone); ?></a><?php endif; ?></div>
<?php
endforeach; ?></aside></div>
<nav class="team-actions" aria-label="Przydatne informacje o drużynie">
<?php foreach (
    [
        '/harmonogram/' => 'Harmonogram',
        '/dokumenty/' => 'Informacje dla rodziców',
        '/zapisz-dziecko/' => 'Dołącz do drużyny',
    ]
    as $path => $label
): ?>
<a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a>
<?php endforeach; ?>
</nav>
</section>
