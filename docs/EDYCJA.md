# Edycja witryny Błękitni

Otwórz **Strony → wybrana strona → Edytuj**. Nowe strony korzystają z tych samych stylów co istniejące.

## Dodawanie i kopiowanie sekcji

1. Kliknij **+**, wpisz **Błękitni** i wybierz np. **Panel gradientowy**, **Sekcja z nagłówkiem**, **Karta treści** albo **Wyróżniona informacja**.
2. W zakładce **Wzorce → Błękitni - gotowe sekcje** znajdziesz również kontakt, dwie karty, dokument i zaproszenie z przyciskiem.
3. Kliknij tekst, aby go zmienić. W środku sekcji można dodawać zwykłe bloki: obrazy, akapity, kolumny, przyciski, pliki i listy.
4. Aby powielić całą sekcję, wybierz jej **Grupę** w **Widoku listy**, otwórz menu **⋮ → Duplikuj**. Kopia jest niezależna.
5. Przenoś sekcje strzałkami lub przeciąganiem w Widoku listy. Zapisz stronę i sprawdź podgląd telefonu.

## Kreski i wygląd

Zaznacz nagłówek i w ustawieniach bloku wybierz styl **Pionowa kreska**, **Pozioma linia** lub **Pionowa i pozioma linia**. Można je też znaleźć bezpośrednio pod przyciskiem **+**. Samodzielna pionowa kreska to **Błękitni - Linia pionowa**.

Grupy mają style panelu, sekcji, karty, wyróżnienia i wprowadzenia. Listy mają **Listę kafelków**, a obrazy **Zdjęcie z zaokrągleniem**. Nie trzeba wpisywać klas CSS. Kolory klubowe i odstępy są dostępne w standardowych ustawieniach Gutenberga. Zmieniaj poziom nagłówka według struktury treści, niezależnie od jego stylu.

## Nagłówek strony

W panelu **Strona → Błękitni - nagłówek strony** zmienisz tytuł, podpis, opis lub ukryjesz automatyczny baner. Na stronach informacyjnych i Aktualnościach tło ustawia **Obrazek wyróżniający**. Sklep, koszyk i zamówienie mają własne gradientowe tło. Strona główna ma własny blok Hero - edytuj go bezpośrednio.

## Treści specjalne

- **Strona główna:** Hero, aktualności, projekty i sponsorzy są blokami. Hero, projekty i sponsorów można dodać wielokrotnie.
- **Trenerzy / Drużyny:** w samym bloku wybierz „Wyświetlana zawartość → Trenerzy” albo „Drużyny”. Zawartość list pochodzi z odpowiednich pozycji w menu administracyjnym.
- **Infrastruktura:** blok mapy ma pola nazwy, adresu, linku i współrzędnych oraz przyciski dodania/usunięcia obiektu. Mapa interaktywna jest widoczna w podglądzie strony.
- **Sklep:** blok Shortcode z `[blekitni_catalogue]` obsługuje produkty i filtry. Dodawaj własne sekcje przed nim lub za nim. Produkty zmieniaj w WooCommerce.
- **Koszyk / Zamówienie:** zachowaj jeden Shortcode `[woocommerce_cart]` lub `[woocommerce_checkout]` na odpowiedniej stronie. Możesz edytować baner i dodawać treści obok modułu. Nie powielaj formularza zamówienia.
- **Polityka prywatności:** wszystkie akapity, listy i sekcje są zwykłymi blokami.
- **Aktualności:** treść strony jest wyświetlana nad listą wpisów. Same artykuły edytuj w menu Wpisy.
- Formularze kontaktowe konfigurujesz w WPForms. Ustawienia prywatności obsługuje motyw: blok Shortcode `[blekitni_cookie_settings]`. Zakupy nie wymagają konta klienta.

Menu i wspólna stopka pozostają elementami motywu; nie powielaj ich jako zawartości podstron.

## Harmonogram

Strona Harmonogram zawiera `[harmonogram_treningow]` i blok mapy. Jedna rozwijana pozycja odpowiada rocznikowi. Godziny grup A/B pochodzą z pól „Harmonogram treningów” przy wpisach Drużyny. Edytuj je tam: jeden trening w wierszu, w formacie `Dzień, godzina, obiekt i adres`. Osobne grupy pozostają w danych drużyn, ale harmonogram łączy je w jednym roczniku.

Liczniki Akademii
- Na stronie START zaznacz sekcję „Akademia Błękitnych w liczbach”. Liczbę i podpis edytujesz bezpośrednio w akapitach; kartę możesz powielić.
- Nową sekcję dodasz z biblioteki bloków: „Błękitni - Liczniki”.
- Dane 350 / 400 / 22 / 13 odzwierciedlają dotychczasową stronę klubu; są edytowalne i nie przeliczają się automatycznie z liczby profili.

Zdjęcia i aktualności
- Zdjęcia trenerów: wp-content/uploads/trenerzy; logotypy: wp-content/uploads/sponsorzy; obrazy nowych aktualności: wp-content/uploads/aktualnosci. Wszystkie pozostają w Bibliotece mediów.
- Oryginalne pliki zdjęć są zachowane poza publiczną stroną w media-source/trenerzy i media-source/sponsorzy.
- Aktualności mają adres /aktualnosci/nazwa-wpisu/. Poprzednie adresy wpisów przekierowują automatycznie.
- Pięć wiadomości zostało 3 grudnia 2026 zastąpionych pełną treścią źródłową, bez streszczania. Zdjęcia w treści są zapisane lokalnie. Data wpisu oznacza datę dodania do nowej witryny.
- Sklep działa bez kont klientów. Koszyk i zamówienie pozostają dostępne w procesie zakupowym, ale nie są prezentowane w stopce.

## Realistyczne podglądy i pliki

Teksty hero, tytuł aktualności, teksty slajdów oraz nagłówki i nazwy partnerów zmieniasz przez kliknięcie bezpośrednio w podglądzie. Linki, zdjęcia oraz dodawanie i usuwanie elementów pozostają w panelu **Blok** po prawej. Nad sliderem wybierzesz slajd do edycji. Partnerzy mają jedną wspólną listę, bez podziału na rodzaje sponsorów. Treści poszczególnych artykułów zmieniasz w menu **Wpisy**, a profile osób w menu **Trenerzy**. Animacje i nawigacja są aktywne w podglądzie strony, aby nie przeszkadzały podczas edycji.

Wybierz **+ → Błękitni - Plik do pobrania**, prześlij dokument albo wybierz go z Biblioteki mediów. Zmień nazwę dokumentu i etykietę przycisku „Pobierz”. To natywny blok WordPressa z wyglądem dopasowanym do motywu; można go dowolnie powielać. Wzorzec „Dokument do pobrania” pozwala dodać także nagłówek i opis.

## Kategorie aktualności

W **Wpisy → Edytuj → Wpis → Kategorie** zaznacz Akademia, Rozgrywki, Obozy lub Turnieje. Możesz przypisać kilka kategorii. Etykiety pojawiają się na kartach, a na stronie Aktualności działają przyciski filtrowania. Pusta kategoria pokaże informację o braku wpisów.

## Rozbudowane strony drużyn

W **Drużyny → Edytuj** ustaw **Obrazek wyróżniający** jako zdjęcie zespołu. W panelu **Zdjęcie i skład drużyny** wpisz podpis, np. „Górny rząd od lewej: …”. Zostaw puste, dopóki nie masz potwierdzonej listy zawodników i podstawy publikacji zdjęcia.

Blok **Błękitni - Profil drużyny** pokazuje zdjęcie, podpis i trenerów. Trenerów oraz dane treningów nadal zmieniasz w istniejących polach drużyny, ale rozkład treningów wyświetla się wyłącznie na stronie **Harmonogram**. Odnośniki do trenerów, drużyn i boisk tworzą się automatycznie.

Pod kartą możesz dodać gotowe wzorce: **Cele drużyny na ten sezon**, **Wyniki i osiągnięcia drużyny**, **Informacje dla rodziców**, **Galeria drużyny**. Przydatne uzupełnienia to najbliższy mecz, lista rzeczy na trening, ogłoszenia i relacje z turniejów. Wzorce zawierają miejsca do uzupełnienia, nie fikcyjne wyniki.

## Prywatność przed publikacją

Polityka i opis cookies są zwykłymi, edytowalnymi blokami. Uzupełnij podkreślone puste pola: dane IOD, jeśli został wyznaczony, hosting, pocztę, dostawców płatności i dostaw, okresy przechowywania, transfery danych oraz zasady publikacji wizerunku. Zweryfikuj je z faktycznymi umowami i konfiguracją produkcyjną. Dokument nie stanowi gwarancji zgodności prawnej.

Mapy OpenStreetMap są domyślnie wyłączone. Zgodami zarządza **Complianz**, zapisując wybór w cookies na maksymalnie 180 dni. Baner oferuje akceptację, odmowę i ustawienia. Użytkownik może wycofać zgodę na stronie **Ustawienia ciasteczek**, wyłączając **Mapy zewnętrzne**. W integracji jest to kategoria techniczna `marketing` Complianz, używana obecnie wyłącznie do map. Obecna wersja nie ma analityki ani reklam. Fonty i biblioteki pobierane z Google/Cloudflare są opisane osobno w polityce. Dodanie analityki lub innych integracji wymaga ponownego audytu i dostosowania kategorii oraz treści banera.

## Dodawanie i usuwanie elementów

- **Hero → Blok → Zdjęcia hero**: dodaj zdjęcie, zmień je, usuń lub przesuń wcześniej. Przycisk „Podgląd” wybiera zdjęcie widoczne w edytorze. Możesz zostawić również puste tło. Istniejące dwa zdjęcia pozostają zgodne ze starszymi zapisami.
- **Liczniki**: zaznacz licznik albo ich wspólną grupę. Na pasku bloku wybierz **Dodaj licznik** lub **Usuń licznik**. Pod grupą jest także przycisk dodawania. Liczbę i opis zmieniaj bezpośrednio w tekście.
- **Partnerzy, slajdy i kafelki hero**: dodawaj i usuwaj pozycje w panelu bloku. Układ sam zawija kolejne elementy.
- **Aktualności**: liczbę wyświetlanych wpisów ustaw w bloku; karty nie mają już rozmiarów zależnych od pozycji na liście.
- **Galerie**: natywny blok Galeria pozwala dodawać, usuwać i przenosić zdjęcia. Drużyny i trenerów dodaje się w odpowiednich sekcjach panelu WordPressa; ich listy aktualizują się automatycznie.

Profil drużyny zawiera przyciski **Harmonogram**, **Informacje dla rodziców** i **Dołącz do drużyny** prowadzące odpowiednio do harmonogramu, dokumentów i zapisów.

Technologia: WordPress/Gutenberg, natywne bloki i wzorce, React i RichText dla bezpośredniej edycji, PHP ServerSideRender dla podglądów danych dynamicznych, wspólne SCSS, SVG i JavaScript dla dekoracji. Treść pozostaje przenośna i edytowalna bez zewnętrznego page buildera.
