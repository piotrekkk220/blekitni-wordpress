<?php
defined('ABSPATH') || exit();

add_shortcode('blekitni_cookie_settings', function () {
    return '<form class="privacy-preferences" data-privacy-preferences><fieldset><legend>Twoje ustawienia prywatności</legend><label><input type="checkbox" checked disabled> Niezbędne funkcje strony i sklepu - zawsze aktywne</label><p>Obejmują obsługę koszyka, bezpieczeństwo oraz zapamiętanie Twojego wyboru. Nie służą reklamie.</p><label><input type="checkbox" name="externalMedia"> Mapy zewnętrzne OpenStreetMap</label><p>Po włączeniu mapy przeglądarka połączy się z serwerami OpenStreetMap i przekaże m.in. adres IP oraz dane techniczne żądania. Mapę możesz wyłączyć w każdej chwili.</p><p>W obecnej konfiguracji strona nie uruchamia narzędzi analitycznych ani reklamowych.</p></fieldset><div class="privacy-actions"><button type="submit">Zapisz wybór</button><button type="button" data-privacy-essential>Tylko niezbędne</button></div><p role="status" aria-live="polite" data-privacy-status></p></form>';
});
