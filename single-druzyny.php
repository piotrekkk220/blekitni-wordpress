<?php get_header(); ?>
<main id="main-content" tabindex="-1">
<?php while (have_posts()):
    the_post(); ?>
<header class="team-page-header"><div class="page-content-container"><span>BŁĘKITNI WEJHEROWO / DRUŻYNY</span><h1><?php the_title(); ?></h1><a class="team-back-link" href="<?php echo esc_url(
    home_url('/druzyny/'),
); ?>"><i class="fas fa-chevron-left" aria-hidden="true"></i> Wszystkie drużyny</a></div></header>
<section class="page-content-section"><div class="page-content-container"><div class="page-content">
<?php
if (!has_block('blekitni/team-profile')) {
    echo render_block([
        'blockName' => 'blekitni/team-profile',
        'attrs' => ['teamId' => get_the_ID()],
        'innerBlocks' => [],
        'innerHTML' => '',
        'innerContent' => [],
    ]);
}
the_content();
?>
</div></div></section>
<?php
endwhile; ?>
</main>
<?php get_footer(); ?>
