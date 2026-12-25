<?php
get_header();

if (!function_exists('wc_get_product')) {
    get_footer();
    return;
}

while (have_posts()):

    the_post();
    $product = wc_get_product(get_the_ID());
    if (!$product) {
        continue;
    }
    ?>
<main id="main-content" tabindex="-1" class="store-product-page">
    <div class="store-shell">
        <nav class="store-breadcrumb" aria-label="Okruszki"><a href="<?php echo esc_url(
            home_url('/sklep/'),
        ); ?>">Sklep</a><span>/</span><span><?php the_title(); ?></span></nav>
        <?php wc_print_notices(); ?>
        <article class="store-product-layout">
            <div class="store-product-gallery">
                <?php echo $product->get_image('woocommerce_single', [
                    'class' => 'store-product-main-image',
                ]); ?>
            </div>
            <div class="store-product-summary">
                <div class="store-product-summary-top">
                    <p class="store-product-category"><?php echo esc_html(
                        wp_strip_all_tags(wc_get_product_category_list($product->get_id(), ', ')),
                    ); ?></p>
                    <a class="store-product-cart" href="<?php echo esc_url(
                        wc_get_cart_url(),
                    ); ?>"><i class="fas fa-shopping-bag" aria-hidden="true"></i> Koszyk <span><?php echo absint(
    WC()->cart ? WC()->cart->get_cart_contents_count() : 0,
); ?></span></a>
                </div>
                <h1><?php the_title(); ?></h1>
                <div class="store-product-full-price"><?php echo wp_kses_post(
                    $product->get_price_html(),
                ); ?></div>
                <div class="store-product-description"><?php echo wp_kses_post(
                    wpautop($product->get_short_description()),
                ); ?></div>
                <div class="store-buy-box">
                    <h2 class="store-buy-label" style="font-size: inherit">Wybierz rozmiar</h2>
                    <?php woocommerce_template_single_add_to_cart(); ?>
                </div>
            </div>
        </article>
    </div>
</main>
<?php
endwhile;
?>
<?php get_footer(); ?>
