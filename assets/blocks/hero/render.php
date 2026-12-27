<?php
if (!defined('ABSPATH')) {
    exit();
}
$template_uri = get_template_directory_uri();
$defaults = [
    'backgroundImageUrl' => $template_uri . '/assets/images/tlo1.webp',
    'secondaryImageUrl' => $template_uri . '/assets/images/tlo2.webp',
    'badge' => 'ZACZAROWANI FUTBOLEM',
    'titleFirst' => 'TWÓJ KROK',
    'titleSecond' => 'W',
    'titleHighlight' => 'PRZYSZŁOŚĆ',
    'subtitle' =>
        'Rozwijaj swoją piłkarską pasję w profesjonalnym otoczeniu. Wejdź na wyższy poziom i buduj swoją sportową przyszłość!',
    'buttonText' => 'ZAPISZ DZIECKO',
    'buttonUrl' => '/zapisz-dziecko/',
];
$settings = wp_parse_args($attributes, $defaults);
$images =
    isset($attributes['images']) && is_array($attributes['images'])
        ? $attributes['images']
        : [
            $settings['backgroundImageUrl'] ?: $defaults['backgroundImageUrl'],
            $settings['secondaryImageUrl'] ?: $defaults['secondaryImageUrl'],
        ];
$button_url = $settings['buttonUrl'] ? $settings['buttonUrl'] : $defaults['buttonUrl'];
if (0 === strpos($button_url, '/')) {
    $button_url = home_url($button_url);
}
?>
<section <?php echo get_block_wrapper_attributes([
    'class' => 'hero-slider-section',
]); ?>>
    <div class="hero-slider">
        <?php foreach (array_values(array_filter($images, 'is_string')) as $index => $image): ?>
        <div class="hero-slide<?php echo $index === 0 ? ' active' : ''; ?>">
            <?php
            $variants = [
                $template_uri . '/assets/images/tlo1.webp' => ['tlo1', 1536],
                $template_uri . '/assets/images/tlo2.webp' => ['tlo2', 1322],
            ];
            $variant = $variants[$image] ?? null;
            ?>
            <img src="<?php echo esc_url($image); ?>"
                <?php if ($variant):
                    $prefix = $template_uri . '/assets/images/' . $variant[0]; ?>
                    width="2048" height="<?php echo (int) $variant[1]; ?>"
                    srcset="<?php echo esc_url($prefix . '-960.webp'); ?> 960w, <?php echo esc_url($prefix . '-1440.webp'); ?> 1440w, <?php echo esc_url($image); ?> 2048w"
                    sizes="100vw"
                <?php endif; ?>
                alt="" class="hero-slide-image" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>"
                fetchpriority="<?php echo $index === 0 ? 'high' : 'low'; ?>">
        </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge"><i class="fas fa-futbol" aria-hidden="true"></i> <?php echo esc_html(
                $settings['badge'],
            ); ?></div>
            <h1 class="hero-title"><?php echo esc_html($settings['titleFirst']); ?><br><?php echo esc_html(
    $settings['titleSecond'],
); ?> <span class="highlight"><?php echo esc_html($settings['titleHighlight']); ?></span></h1>
            <p class="hero-subtitle"><?php echo esc_html($settings['subtitle']); ?></p>
            <div class="hero-actions">
                <a href="<?php echo esc_url(
                    $button_url,
                ); ?>" class="hero-btn"><i class="far fa-compass" aria-hidden="true"></i> <?php echo esc_html(
    $settings['buttonText'],
); ?></a>
                <?php if (!empty($settings['secondaryButtonText'])): ?><a href="<?php echo esc_url(
    str_starts_with($settings['secondaryButtonUrl'], '/')
        ? home_url($settings['secondaryButtonUrl'])
        : $settings['secondaryButtonUrl'],
); ?>" class="hero-btn hero-btn-secondary"><?php echo esc_html(
    $settings['secondaryButtonText'],
); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a><?php endif; ?>
            </div>
        </div>
        <div class="hero-features-grid">
            <?php foreach ($settings['featureCards'] ?? [] as $card):

                $url = $card['url'] ?? '';
                if (str_starts_with($url, '/')) {
                    $url = home_url($url);
                }
                $image = $card['imageUrl'] ?? '';
                if (str_starts_with($image, '/assets/')) {
                    $image = $template_uri . $image;
                }
                if ($image === $template_uri . '/assets/images/brazowy_certyfikat.webp') {
                    $image = $template_uri . '/assets/images/brazowy_certyfikat-144.webp';
                }
                ?>
            <a href="<?php echo esc_url($url); ?>" class="feature-card">
                <?php if ($image): ?><div class="card-icon-wrapper"><img src="<?php echo esc_url(
    $image,
); ?>" alt="" class="card-icon" width="55" height="55" style="object-fit:contain" loading="lazy" decoding="async"></div><?php endif; ?>
                <h2><?php echo nl2br(esc_html($card['title'] ?? '')); ?></h2><p><?php echo esc_html(
    $card['text'] ?? '',
); ?></p>
            </a>
            <?php
            endforeach; ?>
        </div>
    </div>
</section>
