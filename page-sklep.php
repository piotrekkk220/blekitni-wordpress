<?php get_header(); ?>
<main id="main-content" tabindex="-1" class="storefront">
<?php if (!get_post_meta(get_queried_object_id(), '_blekitni_hide_banner', true)): ?>
<section class="storefront-hero"><div class="store-shell"><p class="store-eyebrow"><?php echo esc_html(
    blekitni_page_text('badge', 'Oficjalny sklep klubowy'),
); ?></p><div class="store-hero-row"><div><h1><?php echo esc_html(
    blekitni_page_text('heading', 'Sklep Błękitni'),
); ?></h1><p><?php echo esc_html(
    blekitni_page_text('lead', 'Odzież i akcesoria dla zawodników, kibiców oraz całej akademii.'),
); ?></p></div><?php if (
    function_exists('wc_get_cart_url')
): ?><a class="store-cart-hero" href="<?php echo esc_url(
    wc_get_cart_url(),
); ?>">Koszyk <span><?php echo absint(
    WC()->cart ? WC()->cart->get_cart_contents_count() : 0,
); ?></span></a><?php endif; ?></div></div></section>
<?php endif; ?>
<div class="blekitni-content"><?php while (have_posts()):
    the_post();
    the_content();
endwhile; ?></div>
</main><?php get_footer(); ?>
