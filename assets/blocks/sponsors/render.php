<?php
if (!defined('ABSPATH')) {
    exit();
}

$logos = (array) ($attributes['partners'] ?? []);
$logos = array_values(
    array_filter($logos, static function ($logo): bool {
        return is_array($logo) && !empty($logo['imageUrl']);
    }),
);

if (!$logos) {
    return;
}

$render_logos = static function (array $logos): void {
    foreach ($logos as $logo) {
        $alt = !empty($logo['alt']) ? $logo['alt'] : 'Logo partnera Akademii Błękitni';
        $link = !empty($logo['link']) ? $logo['link'] : '';
        $content = sprintf(
            '<img src="%1$s" alt="" width="185" height="118" loading="lazy" decoding="async"><span class="sponsor-name">%2$s</span>',
            esc_url($logo['imageUrl']),
            esc_attr($alt),
        );

        if ($link) {
            printf(
                '<a href="%1$s" class="sponsor-slider-item" target="_blank" rel="noopener noreferrer">%2$s</a>',
                esc_url($link),
                $content,
            );
        } else {
            printf('<span class="sponsor-slider-item">%s</span>', $content);
        }
    }
};
?>
<section <?php echo get_block_wrapper_attributes([
    'class' => 'sponsors-section',
]); ?>>
    <div class="sponsors-container">
        <p class="sponsors-eyebrow"><?php echo esc_html(
            $attributes['eyebrow'] ?? 'Partnerzy Akademii',
        ); ?></p>
        <h2 class="sponsors-title"><?php echo esc_html($attributes['title'] ?? 'Grają z nami'); ?></h2>
        <div class="sponsor-slider" role="region" aria-label="Partnerzy i sponsorzy Akademii">
            <div class="sponsor-slider-track">
                <div class="sponsor-slider-list">
                    <?php $render_logos($logos); ?>
                </div>
            </div>
        </div>
    </div>
</section>
