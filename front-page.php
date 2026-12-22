<?php get_header(); ?>
<main id="main-content" tabindex="-1">
<?php
if (have_posts()) {
    while (have_posts()) {
        the_post();
        $content = get_the_content();
        if (trim($content) !== "") {
            the_content();
        } else {
            echo do_blocks("<!-- wp:blekitni/hero /-->");
            the_content();
        }
    }
} else {
    echo do_blocks("<!-- wp:blekitni/hero /-->");
}
?>
</main>
<?php get_footer(); ?>

