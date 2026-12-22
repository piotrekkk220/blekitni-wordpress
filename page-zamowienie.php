<?php
get_header();

if (!function_exists('WC')) {
    get_footer();
    return;
}

$is_order_received = function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received');
?>
<main id="main-content" tabindex="-1" class="store-checkout-page storefront<?php echo $is_order_received
    ? ' store-order-received-page'
    : ''; ?>">
    <?php if (!get_post_meta(get_queried_object_id(), '_blekitni_hide_banner', true)): ?>
    <section class="storefront-hero store-checkout-header">
        <div class="store-shell">
            <p class="store-eyebrow"><i class="fas fa-<?php echo $is_order_received
                ? 'circle-check'
                : 'clipboard-check'; ?>" aria-hidden="true"></i> <?php echo esc_html(
    blekitni_page_text('badge', 'Sklep Błękitni'),
); ?></p>
            <h1><?php echo $is_order_received
                ? 'Zamówienie przyjęte!'
                : esc_html(blekitni_page_text('heading', 'Finalizacja zamówienia')); ?></h1>
            <p><?php echo $is_order_received
                ? 'Dziękujemy za zakupy - szczegóły zamówienia znajdziesz poniżej.'
                : esc_html(
                    blekitni_page_text(
                        'lead',
                        'Odbiór osobisty w Wejherowie. Płatność wyłącznie gotówką przy odbiorze.',
                    ),
                ); ?></p>
        </div>
    </section>
    <?php endif; ?>
    <section class="store-shell store-checkout-content">
        <?php while (have_posts()):
            the_post();
            the_content();
        endwhile; ?>
    </section>
</main>
<?php get_footer(); ?>
