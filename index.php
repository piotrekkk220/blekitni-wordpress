<?php get_header(); ?>
<main id="main-content" tabindex="-1">
    <header class="team-page-header"><div class="page-content-container"><h1><?php echo is_search()
        ? 'Wyniki wyszukiwania: ' . esc_html(get_search_query())
        : (is_archive()
            ? wp_kses_post(get_the_archive_title())
            : 'Aktualności'); ?></h1><?php if (is_search()) {
    get_search_form();
} ?></div></header>
    <section class="page-content-section">
        <div class="page-content-container">
            <div class="page-content-box">
                <?php if (have_posts()): ?>
                    <?php while (have_posts()):
                        the_post(); ?>
                        <article class="page-content">
                            <h2>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <?php the_excerpt(); ?>
                        </article>
                    <?php
                    endwhile; ?>
                    <?php the_posts_pagination(); ?>
                <?php else: ?>
                    <div class="page-content">
                        <p>Brak treści do wyświetlenia.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
