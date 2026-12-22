<?php get_header(); ?>
<?php // Pobieranie zdjęcia wyróżniającego strony


$page_thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full');
if (!$page_thumbnail) {
    $page_thumbnail = blekitni_default_banner_image();
}
?>
<main id="main-content" tabindex="-1">
    <?php if (!get_post_meta(get_queried_object_id(), '_blekitni_hide_banner', true)): ?>
    <section class="page-hero" style="background-image:
        linear-gradient(
            to bottom,
            rgba(0,0,0,0.55) 0%,
            rgba(0,0,0,0.55) 100%
        ),
        url('<?php echo esc_url($page_thumbnail); ?>');
    ">
        <div class="page-hero-container">
            <div class="page-badge">
                <i class="fas fa-futbol"></i>
                <?php echo esc_html(blekitni_page_text('badge', 'Błękitni Wejherowo')); ?>
            </div>
            <h1 class="page-title">
                <?php echo esc_html(blekitni_page_text('heading', get_the_title())); ?>
            </h1>
            <?php if (blekitni_page_text('lead', '')): ?><p class="page-banner-lead"><?php echo esc_html(
    blekitni_page_text('lead', ''),
); ?></p><?php endif; ?>
            <div class="breadcrumb">
                <a href="<?php echo home_url(); ?>">Strona główna</a>
                <span>/</span>
                <span><?php the_title(); ?></span>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <section class="page-content-section">
        <div class="page-content-container">
            <div class="page-content-box">
                <?php if (have_posts()):
                    while (have_posts()):
                        the_post(); ?>
                    <div class="page-content">
                        <?php the_content(); ?>
                    </div>
                <?php
                    endwhile;
                endif; ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
