<?php
if (!defined('ABSPATH')) {
    exit();
}

$query = new WP_Query([
    'post_type' => 'post',
    'posts_per_page' => max(1, min(12, (int) ($attributes['postsToShow'] ?? 5))),
    'no_found_rows' => true,
    'ignore_sticky_posts' => true,
]);

$archive_page_id = (int) get_option('page_for_posts');
$archive_url = $archive_page_id ? get_permalink($archive_page_id) : home_url('/');
?>

<section <?php echo get_block_wrapper_attributes(['class' => 'news-section']); ?>>
    <div class="news-container">
        <div class="news-section-heading">
            <div class="news-section-copy">
                <p class="news-eyebrow">Z życia Akademii</p>
                <h2 class="section-title"><?php echo esc_html($attributes['title'] ?? 'Aktualności'); ?></h2>
            </div>
            <a class="news-all-link" href="<?php echo esc_url($archive_url); ?>">
                Wszystkie aktualności <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <div class="news-grid">
            <?php if ($query->have_posts()): ?>
                <?php $index = 1; ?>
                <?php while ($query->have_posts()): ?>
                    <?php
                    $query->the_post();
                    $title = get_the_title();
                    $classes = ['news-card'];

                    if (1 === $index) {
                        $classes[] = 'news-card-featured';
                    } else {
                        $classes[] = 'news-card-standard';
                    }

                    if ($index >= 4) {
                        $classes[] = 'news-card-compact';
                    }
                    ?>
                    <a href="<?php echo esc_url(get_permalink()); ?>" class="<?php echo esc_attr(
    implode(' ', $classes),
); ?>">
                        <?php blekitni_news_badges(get_the_ID()); ?>
                        <?php if (has_post_thumbnail()): ?>
                            <?php echo get_the_post_thumbnail(get_the_ID(), 'large', [
                                'class' => 'news-card-image',
                                'alt' => '',
                                'loading' => 'lazy',
                                'decoding' => 'async',
                                'sizes' => '(max-width: 680px) 95vw, (max-width: 1100px) 45vw, 480px',
                            ]); ?>
                        <?php else: ?>
                            <img class="news-card-image" src="<?php echo esc_url(get_theme_file_uri('assets/images/default-news.jpeg')); ?>" alt="" loading="lazy" decoding="async">
                        <?php endif; ?>
                        <div class="news-card-content">
                            <span class="news-date"><i class="far fa-calendar-alt" aria-hidden="true"></i><?php echo esc_html(
                                get_the_date('j F Y'),
                            ); ?></span>
                            <h3 class="news-title-text"><?php echo esc_html($title); ?></h3>
                            <span class="news-read-more">Czytaj aktualność <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </div>
                    </a>
                    <?php $index++; ?>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else: ?>
                <p class="no-posts">Brak aktualności.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
