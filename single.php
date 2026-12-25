<?php get_header(); ?>
<?php
$post_thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full');
if (!$post_thumbnail) {
    $post_thumbnail = blekitni_default_banner_image();
}
?>
<main id="main-content" tabindex="-1">
    <section
        class="page-hero page-hero-single"
        style="--single-post-bg: url('<?php echo esc_url($post_thumbnail); ?>');"
    >
        <div class="page-hero-container">
            <div class="page-badge">
                <i class="fas fa-newspaper"></i>
                AKTUALNOŚCI KLUBOWE
            </div>
            <h1 class="page-title">
                <?php the_title(); ?>
            </h1>
            <div class="post-meta">
                <span>
                    <i class="far fa-calendar-alt"></i>
                    <?php echo esc_html(get_the_date('j F, Y')); ?>
                </span>
                <span class="post-meta-separator">|</span>
                <span>
                    <i class="far fa-user"></i>
                    Autor: <?php the_author(); ?>
                </span>
            </div>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    Strona główna
                </a>
                <span>/</span>
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">
                    Aktualności
                </a>
                <span>/</span>
                <span><?php the_title(); ?></span>
            </div>
        </div>
    </section>
    <section class="page-content-section single-post-content">
        <div class="page-content-container">
            <div class="page-content-box">
                <?php if (have_posts()):
                    while (have_posts()):
                        the_post(); ?>
                    <article class="page-content single-post-article">
                        <?php the_content(); ?>
                    </article>
                <?php
                    endwhile;
                endif; ?>
                <?php
                $more_news = get_posts([
                    'posts_per_page' => 3,
                    'post__not_in' => [get_queried_object_id()],
                    'has_password' => false,
                ]);
                if ($more_news): ?>
                    <nav class="page-content" aria-labelledby="more-news-title">
                        <h2 id="more-news-title">Więcej aktualności</h2>
                        <ul>
                            <?php foreach ($more_news as $news): ?>
                                <li><a href="<?php echo esc_url(get_permalink($news)); ?>"><?php echo esc_html(get_the_title($news)); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
                <div class="post-navigation-back">
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">
                        <i class="fas fa-arrow-left"></i>
                        Powrót do aktualności
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
