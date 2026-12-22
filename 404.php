<?php get_header(); ?>
<main id="main-content" tabindex="-1">
    <section class="page-hero page-hero-error">
        <div class="page-hero-container">
            <div class="page-badge">
                <i class="fas fa-exclamation-triangle"></i>
                Błękitni Wejherowo
            </div>
            <h1 class="page-title">
                Nie znaleziono strony
            </h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    Strona główna
                </a>
            </div>
        </div>
    </section>
    <section class="page-content-section page-content-error">
        <div class="page-content-container">
            <div class="page-content-box">
                <div class="page-content">
                    <i class="fas fa-search page-error-icon"></i>
                    <h2 class="page-error-title">
                        Przepraszamy, ta strona nie istnieje
                    </h2>
                    <p class="page-error-text">
                        Podany adres URL jest niepoprawny, treść została usunięta lub zmieniono jej lokalizację.
                    </p>
                    <a
                        href="<?php echo esc_url(home_url('/')); ?>"
                        class="page-error-button"
                    >
                        Powrót do strony głównej
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
