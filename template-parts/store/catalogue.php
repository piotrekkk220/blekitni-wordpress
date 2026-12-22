<?php
if (!defined('ABSPATH')) {
    exit();
}

$selected_category = $args['selected_category'];
$selected_use = $args['selected_use'];
$sort = $args['sort'];
$min_price = $args['min_price'];
$max_price = $args['max_price'];
$current_page = $args['current_page'];
$categories = $args['categories'];
$product_uses = $args['product_uses'];
$products = $args['products'];
$pagination_args = $args['pagination_args'];
$filters_id = wp_unique_id('store-filters-');
?>
<div class="blekitni-catalogue">
    <section class="store-categories" aria-label="Kategorie produktów">
        <div class="store-shell store-category-list">
            <a href="<?php echo esc_url(
                get_permalink(),
            ); ?>" class="store-category-chip <?php echo $selected_category
    ? ''
    : 'is-active'; ?>">Wszystkie</a>
            <?php foreach ($categories as $category): ?>
                <a href="<?php echo esc_url(
                    add_query_arg(
                        array_filter(['kategoria' => $category->slug, 'rodzaj' => $selected_use]),
                        get_permalink(),
                    ),
                ); ?>" class="store-category-chip <?php echo $selected_category === $category->slug
    ? 'is-active'
    : ''; ?>">
                    <?php echo esc_html($category->name); ?><small><?php echo absint(
    $category->count,
); ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="store-catalogue store-shell">
        <aside class="store-filters">
            <details class="store-filters-disclosure">
                <summary class="store-filters-toggle" aria-controls="<?php echo esc_attr($filters_id); ?>">
                    <span class="store-filters-show">Pokaż więcej filtrów</span>
                    <span class="store-filters-hide">Ukryj filtry</span>
                </summary>
            </details>
            <form id="<?php echo esc_attr($filters_id); ?>" method="get" action="<?php echo esc_url(
    get_permalink(),
); ?>">
                <div class="store-filter-heading"><span>Filtry</span><a href="<?php echo esc_url(
                    get_permalink(),
                ); ?>">Wyczyść</a></div>
                <div class="store-filter-group">
                    <h2>Kategorie</h2>
                    <?php foreach ($categories as $category): ?>
                        <label><input type="radio" name="kategoria" value="<?php echo esc_attr(
                            $category->slug,
                        ); ?>" <?php checked(
    $selected_category,
    $category->slug,
); ?>> <span><?php echo esc_html($category->name); ?></span><small><?php echo absint(
    $category->count,
); ?></small></label>
                    <?php endforeach; ?>
                </div>
                <div class="store-filter-group">
                    <h2>Rodzaj odzieży</h2>
                    <label><input type="radio" name="rodzaj" value="" <?php checked(
                        $selected_use,
                        '',
                    ); ?>> <span>Wszystkie</span></label>
                    <?php foreach ($product_uses as $product_use): ?>
                        <label><input type="radio" name="rodzaj" value="<?php echo esc_attr(
                            $product_use->slug,
                        ); ?>" <?php checked(
    $selected_use,
    $product_use->slug,
); ?>> <span><?php echo esc_html($product_use->name); ?></span><small><?php echo absint(
    $product_use->count,
); ?></small></label>
                    <?php endforeach; ?>
                </div>
                <div class="store-filter-group">
                    <h2>Sortowanie</h2>
                    <label><input type="radio" name="sortowanie" value="domyslne" <?php checked(
                        $sort,
                        'domyslne',
                    ); ?>> Polecane</label>
                    <label><input type="radio" name="sortowanie" value="cena-rosnaco" <?php checked(
                        $sort,
                        'cena-rosnaco',
                    ); ?>> Cena: rosnąco</label>
                    <label><input type="radio" name="sortowanie" value="cena-malejaco" <?php checked(
                        $sort,
                        'cena-malejaco',
                    ); ?>> Cena: malejąco</label>
                    <label><input type="radio" name="sortowanie" value="nazwa" <?php checked(
                        $sort,
                        'nazwa',
                    ); ?>> Nazwa A-Z</label>
                </div>
                <div class="store-filter-group">
                    <h2>Zakres cen</h2>
                    <div class="store-price-inputs"><label>Od <input type="number" min="0" step="1" name="cena_od" value="<?php echo $min_price
                        ? esc_attr($min_price)
                        : ''; ?>" placeholder="0 zł"></label><label>Do <input type="number" min="0" step="1" name="cena_do" value="<?php echo $max_price
    ? esc_attr($max_price)
    : ''; ?>" placeholder="200 zł"></label></div>
                </div>
                <button type="submit" class="store-filter-submit">Pokaż produkty</button>
            </form>
        </aside>

        <div class="store-results">
            <div class="store-results-bar"><p><strong><?php echo absint(
                $products->found_posts,
            ); ?></strong> produktów</p><span>Wybierz produkt, aby dobrać rozmiar.</span></div>
            <?php if ($products->have_posts()): ?>
                <div class="store-product-grid">
                    <?php
                    while ($products->have_posts()):

                        $products->the_post();
                        $product = wc_get_product(get_the_ID());
                        ?>
                        <article class="store-product-card">
                            <a class="store-product-image" href="<?php the_permalink(); ?>">
                                <?php echo $product && $product->get_image_id()
                                    ? wp_get_attachment_image(
                                        $product->get_image_id(),
                                        'woocommerce_thumbnail',
                                        false,
                                        ['loading' => 'lazy'],
                                    )
                                    : wc_placeholder_img('woocommerce_thumbnail'); ?>
                            </a>
                            <div class="store-product-info">
                                <p class="store-product-category"><?php echo esc_html(
                                    wp_strip_all_tags(wc_get_product_category_list(get_the_ID(), ', ')),
                                ); ?></p>
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p class="store-product-price"><?php echo $product
                                    ? wp_kses_post($product->get_price_html())
                                    : ''; ?></p>
                                <a class="store-product-action" href="<?php the_permalink(); ?>">Wybierz rozmiar <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
                <?php if ($products->max_num_pages > 1): ?>
                    <nav class="store-pagination" aria-label="Strony produktów">
                        <?php if ($current_page > 1): ?>
                            <a href="<?php echo esc_url(
                                add_query_arg(
                                    array_merge($pagination_args, ['strona' => $current_page - 1]),
                                    get_permalink(),
                                ),
                            ); ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Poprzednia</a>
                        <?php endif; ?>
                        <?php for ($page = 1; $page <= $products->max_num_pages; $page++): ?>
                            <a href="<?php echo esc_url(
                                add_query_arg(
                                    array_merge($pagination_args, ['strona' => $page]),
                                    get_permalink(),
                                ),
                            ); ?>" class="<?php echo $page === $current_page
    ? 'is-current'
    : ''; ?>"><?php echo absint($page); ?></a>
                        <?php endfor; ?>
                        <?php if ($current_page < $products->max_num_pages): ?>
                            <a href="<?php echo esc_url(
                                add_query_arg(
                                    array_merge($pagination_args, ['strona' => $current_page + 1]),
                                    get_permalink(),
                                ),
                            ); ?>">Następna <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="store-empty"><i class="fas fa-search" aria-hidden="true"></i><h2>Brak produktów w tej kategorii</h2><a href="<?php echo esc_url(
                    get_permalink(),
                ); ?>">Zobacz cały sklep</a></div>
            <?php endif; ?>
        </div>
    </section>
</div>
