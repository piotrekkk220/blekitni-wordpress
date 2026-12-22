<?php
get_header(); ?>
<main id="main-content" tabindex="-1" class="store-cart-page storefront">
    <?php if (!get_post_meta(get_queried_object_id(), '_blekitni_hide_banner', true)): ?>
    <section class="storefront-hero store-cart-header">
        <div class="store-shell"><p class="store-eyebrow"><i class="fas fa-shopping-bag" aria-hidden="true"></i> <?php echo esc_html(
            blekitni_page_text('badge', 'Sklep Błękitni'),
        ); ?></p><h1><?php echo esc_html(
    blekitni_page_text('heading', 'Twój koszyk'),
); ?></h1><p class="store-cart-lead"><?php echo esc_html(
    blekitni_page_text('lead', 'Jesteś o jedno kliknięcie od złożenia zamówienia.'),
); ?></p></div>
    </section>
    <?php endif; ?>
    <section class="store-shell store-cart-content">
        <?php while (have_posts()):
            the_post();
            the_content();
        endwhile; ?>
    </section>
</main>
<?php get_footer(); ?>
