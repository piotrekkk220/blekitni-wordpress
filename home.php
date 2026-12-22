<?php get_header(); ?>
<?php
$latest_post = get_posts([
    "post_type" => "post",
    "posts_per_page" => 1,
    "post_status" => "publish",
]);
if (!empty($latest_post)) {
    $latest_post = $latest_post[0];
    $page_thumbnail = get_the_post_thumbnail_url($latest_post->ID, "full");
    if (!$page_thumbnail) {
        $page_thumbnail =
            blekitni_default_banner_image();
    }
} else {
    $page_thumbnail = blekitni_default_banner_image();
}
$blog_page_id = get_option("page_for_posts");
$blog_title = $blog_page_id ? get_the_title($blog_page_id) : "Aktualności";
$blog_title = blekitni_page_text("heading", $blog_title, (int) $blog_page_id);
$page_thumbnail = get_the_post_thumbnail_url((int) $blog_page_id, "full") ?: $page_thumbnail;
?>
<main id="main-content" tabindex="-1">
    <?php if (!get_post_meta((int) $blog_page_id, "_blekitni_hide_banner", true)): ?>
    <section class="page-hero"
        style="background-image: linear-gradient(to bottom, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.55) 100%), url('<?php echo esc_url(
            $page_thumbnail,
        ); ?>');">
        <div class="page-hero-container">
            <div class="page-badge">
                <i class="fas fa-futbol"></i>
                <?php echo esc_html(blekitni_page_text("badge", "Błękitni Wejherowo", (int) $blog_page_id)); ?>
            </div>
            <h1 class="page-title">
                <?php echo esc_html($blog_title); ?>
            </h1>
            <?php if (blekitni_page_text("lead", "", (int) $blog_page_id)): ?><p class="page-banner-lead"><?php echo esc_html(blekitni_page_text("lead", "", (int) $blog_page_id)); ?></p><?php endif; ?>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url()); ?>">Strona główna</a>
                <span>/</span>
                <span><?php echo esc_html($blog_title); ?></span>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php $intro = get_post_field("post_content", (int) $blog_page_id); if (trim((string)$intro)): ?><div class="blekitni-content"><?php echo apply_filters("the_content", $intro); ?></div><?php endif; ?>
    <section class="page-content-section archive-news-section">
        <div class="page-content-container">
            <?php blekitni_news_filters(); ?>
            <?php if (have_posts()): ?>
                <div class="archive-news-grid">
                    <?php while (have_posts()):

                        the_post();
                        $post_thumb = get_the_post_thumbnail_url(
                            get_the_ID(),
                            "large",
                        );
                        if (!$post_thumb) {
                            $post_thumb =
                                get_template_directory_uri() .
                                "/assets/images/default-news.jpeg";
                        }
                        ?>
                        <a href="<?php the_permalink(); ?>" class="archive-news-card">
                            <?php blekitni_news_badges(get_the_ID()); ?>
                            <div class="archive-card-image"
                                style="background-image: url('<?php echo esc_url(
                                    $post_thumb,
                                ); ?>');">
                            </div>
                            <div class="archive-card-body">
                                <span class="archive-card-date">
                                    <i class="far fa-calendar-alt"></i>
                                    <?php echo get_the_date("j F, Y"); ?>
                                </span>
                                <h2 class="archive-card-title">
                                    <?php the_title(); ?>
                                </h2>
                                <div class="archive-card-excerpt">
                                    <?php echo wp_trim_words(
                                        get_the_excerpt(),
                                        18,
                                        "...",
                                    ); ?>
                                </div>
                                <div class="archive-card-link">
                                    Czytaj więcej
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    <?php
                    endwhile; ?>
                </div>
                <div class="news-pagination">
                    <?php echo paginate_links([
                        "prev_text" => '<i class="fas fa-chevron-left"></i>',
                        "next_text" => '<i class="fas fa-chevron-right"></i>',
                        "type" => "plain",
                    ]); ?>
                </div>
            <?php else: ?>
                <div class="no-posts-box">
                    <i class="fas fa-folder-open"></i>
                    <p>
                        Aktualnie brak opublikowanych artykułów.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>

