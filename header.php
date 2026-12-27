<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo esc_url(
        get_template_directory_uri() . '/assets/images/logo.svg',
    ); ?>" type="image/svg+xml">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Przejdź do treści</a>
<?php
$template_uri = get_template_directory_uri();
$home_url = home_url();
?>
<?php $disable_preloader = is_front_page() ||
    function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout()); ?>
<?php if (!$disable_preloader): ?>
<div id="preloader">
    <div class="preloader-logo-box">
        <img
            src="<?php echo esc_url($template_uri . '/assets/images/logo.svg'); ?>"
            width="250" height="260" alt="Logo Akademii"
            class="preloader-logo">
    </div>
</div>
<?php endif; ?>
<header class="main-header">
    <div class="header-container">
        <a class="bronze_star_pzpn"
           href="<?php echo esc_url(home_url('/certyfikat-pzpn/')); ?>">
            <img
                src="<?php echo esc_url($template_uri . '/assets/images/brazowy_certyfikat-144.webp'); ?>"
                width="144" height="144" style="width:auto" alt="Brązowy Certyfikat PZPN"
                loading="lazy"
                decoding="async">
        </a>
        <a class="fb_logo"
           href="https://www.facebook.com/blekitni.wejherowo"
           target="_blank"
           rel="noopener noreferrer">
            <img
                src="<?php echo esc_url($template_uri . '/assets/images/fb_logo-96.webp'); ?>"
                width="96" height="96" style="width:auto" alt="Facebook"
                loading="lazy"
                decoding="async">
        </a>
        <nav class="desktop-nav nav-left" aria-label="Menu główne lewe">
            <?php wp_nav_menu([
                'theme_location' => 'header_left',
                'container' => false,
                'menu_class' => 'header-menu',
                'fallback_cb' => 'blekitni_header_menu_fallback',
            ]); ?>
        </nav>
        <a class="logo" href="<?php echo esc_url($home_url); ?>">
            <img
                src="<?php echo esc_url($template_uri . '/assets/images/logo.svg'); ?>"
                width="250" height="260" alt="Wejherowska Akademia Piłkarska - Błękitni Wejherowo">
        </a>
        <nav class="desktop-nav nav-right" aria-label="Menu główne prawe">
            <?php wp_nav_menu([
                'theme_location' => 'header_right',
                'container' => false,
                'menu_class' => 'header-menu',
                'fallback_cb' => 'blekitni_header_menu_fallback',
            ]); ?>
        </nav>
        <button
            class="hamburger"
            type="button"
            aria-label="Otwórz menu"
            aria-controls="mobile-menu"
            aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
    <div id="mobile-menu" class="mobile-menu">
        <a class="bronze_star_pzpn"
           href="<?php echo esc_url(home_url('/certyfikat-pzpn/')); ?>">
            <img
                src="<?php echo esc_url($template_uri . '/assets/images/brazowy_certyfikat-144.webp'); ?>"
                width="144" height="144" style="width:auto" alt="Brązowy Certyfikat PZPN"
                loading="lazy"
                decoding="async">
        </a>
        <a class="fb_logo"
           href="https://www.facebook.com/blekitni.wejherowo"
           target="_blank"
           rel="noopener noreferrer">
            <img
                src="<?php echo esc_url($template_uri . '/assets/images/fb_logo-96.webp'); ?>"
                width="96" height="96" style="width:auto" alt="Facebook"
                loading="lazy"
                decoding="async">
        </a>
        <nav class="mobile-menu-content" aria-label="Menu mobilne">
            <?php wp_nav_menu([
                'theme_location' => 'mobile_menu',
                'container' => false,
                'menu_class' => 'mobile-menu-list',
                'fallback_cb' => 'blekitni_header_menu_fallback',
            ]); ?>
        </nav>
    </div>
    <div class="menu-overlay"></div>
</header>
