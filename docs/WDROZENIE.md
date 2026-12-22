# Wdrożenie Błękitnych Wejherowo

ZIP motywu służy do aktualizacji motywu w istniejącym WordPressie. Do migracji całej witryny razem z bazą, wtyczkami i mediami użyj osobnej, aktualnej paczki Duplicatora.

Przy tworzeniu paczki Duplicatora wyklucz z archiwum istniejące kopie Duplicatora i folder `wp-content/themes/blekitni-premium/node_modules`. Pliki wynikowe w `assets` muszą pozostać. Dane publikowane z `wp-content/uploads` oraz baza danych są potrzebne do pełnego odtworzenia witryny. Przy aktualizacji samego motywu pliki `src`, `tools`, `tests` i `store-import` nie są potrzebne na serwerze.

Gdy docelowa domena już działa, otwórz na niej `/robots.txt` i `/wp-sitemap.xml`. Sprawdź, czy mapa zawiera docelową domenę, a w ustawieniach czytania WordPressa indeksowanie jest włączone. Zgłoś mapę dla tej domeny w Google Search Console i sprawdź indeksowanie strony głównej, zapisów, aktualności i kontaktu.

Zachowaj działające adresy dotychczasowej strony w miarę możliwości. Gdy adres się zmienia, ustaw przekierowanie 301 ze starego adresu na jego nowy odpowiednik. Jeśli zmienia się domena, przekierowanie musi działać na starym serwerze. Nie kieruj wszystkich starych adresów na stronę główną.

W Google Business Profile uzupełnij aktualny adres, telefon i docelową domenę. Na stronie utrzymuj aktualne informacje o zapisach, treningach, opłatach i kontakcie. Są przydatne zarówno odwiedzającym, jak i wyszukiwarkom oraz odpowiedziom generowanym przez AI.
