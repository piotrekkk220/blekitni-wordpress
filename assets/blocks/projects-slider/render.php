<?php
if (!defined('ABSPATH')) {
    exit();
}
$slides = !empty($attributes['slides']) ? $attributes['slides'] : [];
if (!$slides) {
    return;
}
$template_uri = get_template_directory_uri();
?>
<section <?php echo get_block_wrapper_attributes([
    'class' => 'projects-slider-section',
]); ?> data-projects-slider>
<div class="projects-slider">
<?php foreach ($slides as $index => $slide):

    $url = !empty($slide['buttonUrl']) ? $slide['buttonUrl'] : '';
    if (0 === strpos($url, '/')) {
        $url = home_url($url);
    }
    ?>
<article class="projects-slider-slide<?php echo 0 === $index ? ' active' : ''; ?>">
<?php if (!empty($slide['imageUrl'])):
    $attachment = attachment_url_to_postid($slide['imageUrl']);
    $markup = $attachment ? wp_get_attachment_image($attachment, 'large', false, [
        'class' => 'projects-slider-image',
        'alt' => '',
        'loading' => 'lazy',
        'decoding' => 'async',
        'sizes' => '(max-width: 1000px) 100vw, 1000px',
    ]) : '';
    if ($markup) {
        echo $markup;
    } else { ?>
        <img src="<?php echo esc_url($slide['imageUrl']); ?>" alt="" class="projects-slider-image" loading="lazy" decoding="async">
    <?php } ?>
<?php else: ?><div class="projects-slider-placeholder">Brak zdjęcia</div><?php endif; ?>
<div class="projects-slider-content"><h2><?php echo esc_html($slide['title']); ?></h2><p><?php echo esc_html(
    $slide['text'],
); ?></p><?php if ($url): ?><a class="projects-slider-button" href="<?php echo esc_url(
    $url,
); ?>"><?php echo esc_html($slide['buttonText']); ?></a><?php endif; ?></div>
</article>
<?php
endforeach; ?>
<?php if (
    count($slides) > 1
): ?><button class="projects-slider-arrow prev" type="button" aria-label="Poprzedni slajd">‹</button><button class="projects-slider-arrow next" type="button" aria-label="Następny slajd">›</button><?php endif; ?>
<?php if (count($slides) > 1): ?><div class="projects-slider-dots"><?php foreach (
    $slides
    as $index => $slide
): ?><button type="button" class="<?php echo 0 === $index
    ? 'active'
    : ''; ?>" aria-label="Slajd <?php echo esc_attr(
    $index + 1,
); ?>"></button><?php endforeach; ?></div><?php endif; ?>
</div>
<div class="projects-shot-scene" aria-hidden="true">
    <div class="projects-goal"></div>
    <svg class="projects-kicker" viewBox="0 0 220 240" focusable="false">
        <ellipse cx="93" cy="227" rx="51" ry="5" fill="#dbe6ef"/>
        <g class="projects-runner" stroke="#152d45" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
            <g class="projects-support">
                <path d="M89 125q12-7 24 2l-15 49a10 10 0 0 1-20-2z" fill="#e1edf7"/>
                <g class="projects-support-shin">
                    <path d="M78 175a10 10 0 0 1 20 0l-4 34-17 1z" fill="#f4f8fc"/>
                    <path d="M78 193l17 1m-17 6 16 1" fill="none" stroke-width="2"/>
                    <path d="M77 205q9 5 17 1l4 9 10 2q8 5-1 9H71q-7-3-3-11z" fill="#152d45"/>
                </g>
            </g>
            <g class="projects-kicker-leg">
                <path d="M99 126q13-8 26 0l-1 48a10 10 0 0 1-20 0z" fill="#fff"/>
                <g class="projects-kicker-shin">
                    <path d="M104 174a10 10 0 0 1 20 0l-3 36-17 1z" fill="#fff"/>
                    <path d="M105 193h17m-17 6h16" fill="none" stroke-width="2"/>
                    <path d="M104 206q8 5 17 1l6 8 11 1q8 5-1 10h-34q-6-4 1-20z" fill="#152d45"/>
                    <path d="m122 215 5-2m-2 5 5-2" fill="none" stroke="#fff" stroke-width="2"/>
                </g>
            </g>
            <path class="projects-arm-back" d="M72 91q8 3 6 10l-15 17q-3 3-8 1l-22-9q-8-3-7-10 1-7 9-6l22 9z" fill="#fff"/>
            <path class="projects-arm-front" d="M124 85q4-6 10-2l14 12 23-11q8-4 12 2 4 7-5 12l-27 13q-4 2-8-1l-18-13q-6-5-1-12z" fill="#fff"/>
            <path d="M79 77l21-10 27 6 13 13-10 15-7-6 4 40q-25 17-52 4l5-36-9 7-15-16z" fill="#fff"/>
            <path d="M88 73l20 15 11-17m-36 56q18 5 29 1" fill="none" stroke-width="2.5"/>
            <path d="M98 98h14l-1 9-6 4-6-4z" fill="#badbf6" stroke-width="2"/>
            <path d="M95 60l-3 12 13 10 12-10-3-15" fill="#fff"/>
            <path d="M81 38q6-23 27-22 22 1 28 24l-4 14q-4 17-20 21-20-2-29-18-11 1-12-9 0-7 10-6z" fill="#fff"/>
            <path d="M80 44q-16-18 1-31l1 8Q96 17 100 6l4 9q17 0 24-9l2 13q10 8 6 23l-11-10-33 4-6 12z" fill="#152d45"/>
            <path d="M110 46v3m14-4v3m-13 12q8 5 13-3m-27-35 15-5" fill="none" stroke-width="2.2"/>
        </g>
    </svg>
    <img class="projects-ball" width="64" height="64" src="<?php echo esc_url(
        $template_uri . '/assets/images/shot-ball.svg?v=3',
    ); ?>" alt="" decoding="async">
</div>
</section>
