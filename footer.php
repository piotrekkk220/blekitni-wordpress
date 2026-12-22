<footer class="site-footer" role="contentinfo">
<?php $template_uri = get_template_directory_uri(); ?>
    <div class="footer-top">
        <div class="footer-container">
            <div class="footer-brand-panel">
                <div class="footer-logo">
                    <img src="<?php echo esc_url(
                        $template_uri . '/assets/images/logo.svg',
                    ); ?>" alt="Wejherowska Akademia Piłkarska - Błękitni Wejherowo" loading="lazy" decoding="async">
                    <span class="brand-text">WEJHEROWSKA AKADEMIA<br>PIŁKARSKA - BŁĘKITNI</span>
                </div>
                <address class="footer-address">
                    <h4>WAPN "Błękitni" Wejherowo</h4>
                    <p>ul. Przykładowa 1, 84-200 Wejherowo</p>
                    <div class="company-details">
                        <span><strong>NIP:</strong> 5882393262</span>
                        <span><strong>REGON:</strong> 221565870</span>
                    </div>
                    <p class="bank-account"><strong>Konto:</strong> 52 1500 1881 1218 8007 1518 0000</p>
                </address>
                <div class="footer-contact">
                    <a href="tel:+48000000000"><i class="fas fa-phone-alt"></i> +48 000 000 000</a>
                    <a href="mailto:<?php echo esc_attr(
                        antispambot('klub@example.test'),
                    ); ?>">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <span><?php echo esc_html(
                            antispambot('klub@example.test'),
                        ); ?></span>
                    </a>
                </div>
                <a class="footer-cta" href="<?php echo esc_url(home_url('/zapisz-dziecko/')); ?>">
                    <span><small>Pierwszy krok</small><strong>Umów pierwszy trening</strong></span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
                <div class="footer-social-box">
                    <div class="social-icons">
                    <a
                        href="https://www.facebook.com/blekitni.wejherowo"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Facebook Wejherowskiej Akademii Piłkarskiej - Błękitni Wejherowo">
                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    </div>
                </div>
            </div>
            <div class="footer-nav-links">
                <?php
                $sections = [
                    'Akademia' => [
                        'harmonogram',
                        'druzyny',
                        'trenerzy',
                        'infrastruktura-pilkarska',
                        'certyfikat-pzpn',
                    ],
                    'Klub' => ['start', 'o-nas', 'aktualnosci', 'kontakt', 'sklep'],
                    'Informacje' => [
                        'zapisz-dziecko',
                        'oplaty',
                        'dokumenty',
                        'polityka-prywatnosci',
                        'ustawienia-ciasteczek',
                    ],
                ];
                $pages = get_pages(['post_status' => 'publish']);
                $by_slug = [];
                $known = array_merge(...array_values($sections));
                foreach ($pages as $page) {
                    if (in_array($page->post_name, ['moje-konto', 'koszyk', 'zamowienie'], true)) {
                        continue;
                    }
                    $by_slug[$page->post_name] = $page;
                    if (!in_array($page->post_name, $known, true)) {
                        $sections['Informacje'][] = $page->post_name;
                    }
                }
                foreach ($sections as $heading => $slugs): ?>
                    <nav class="footer-column" aria-label="<?php echo esc_attr('Menu ' . $heading); ?>">
                        <h3><?php echo esc_html($heading); ?></h3><ul>
                        <?php foreach ($slugs as $slug):

                            if (!isset($by_slug[$slug])) {
                                continue;
                            }
                            $page = $by_slug[$slug];
                            $label =
                                $page->ID === (int) get_option('page_on_front')
                                    ? 'Strona główna'
                                    : $page->post_title;
                            if ($slug === 'polityka-prywatnosci') {
                                $label = 'Polityka prywatności';
                            }
                            ?><li><a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html(
    $label,
); ?></a></li>
                        <?php
                        endforeach; ?></ul>
                    </nav>
                <?php endforeach;
                ?>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-container">
            <div class="footer-copyright">
                <img src="<?php echo esc_url(
                    $template_uri . '/assets/images/logo.svg',
                ); ?>" alt="Wejherowska Akademia Piłkarska - Błękitni Wejherowo" class="footer-mini-logo" loading="lazy" decoding="async">
                <span>&copy; <?php echo esc_html(
                    date('Y'),
                ); ?> Wejherowska Akademia Piłki Nożnej "Błękitni" Wejherowo. Wszelkie prawa zastrzeżone. <span class="footer-sep">|</span> <a href="<?php echo esc_url(
     get_privacy_policy_url(),
 ); ?>">Polityka prywatności</a></span>
            </div>
            <div class="footer-author">
                <span>Projekt i wykonanie: <a href="https://zevoristudio.pl/" target="_blank" rel="noopener noreferrer">Zevori Studio</a></span>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
