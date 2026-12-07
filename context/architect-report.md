# 10xArchitect — raport z modułu 4

## Projekty i zakres

- **WordPress/create-block-theme** (`ca74f53`, publiczna wtyczka PHP/JS): mapa obcego repozytorium (L2), analiza eksportu ZIP (L3), plan małej poprawki (L4). Badana kopia jest poza repo kursowym; nie zmienialiśmy jej kodu.
- **Pracownia WWW** (własny motyw blokowy i wtyczka PHP/JS): analiza domeny wyceny, kontaktu i realizacji (L5). Kod mieści się w kilku plikach motywu oraz wtyczki. To prototyp z jedną regułą cenową.

## Mapa i analiza wybranego przepływu

Mapa `context/map/repo-map.md` wskazuje wejścia JS, trasę REST i `CBT_Theme_API` jako centrum eksportu. Strefy ostrożności to eksport szablonów, mediów i fontów oraz uprawnienia tras REST. Sama aktywność plików w historii nie dowodzi usterki. Mapa wskazała, gdzie zbadać eksport ZIP.

W przepływie eksportu użytkownik uruchamia pobranie z edytora lub panelu, JS wysyła `POST /create-block-theme/v1/export`, PHP sprawdza uprawnienie, buduje archiwum i odsyła je jako ZIP. Przegląd kodu znalazł `echo readfile( $filename );` w handlerze (`includes/class-create-block-theme-api.php:326` w badanym repo). Lokalna próba PHP potwierdziła, że `echo` dopisuje liczbę bajtów; zachowanie pełnego eksportu w WordPressie pozostaje niezweryfikowane. Obecny test E2E sprawdza nazwę `.zip`, nie bajty archiwum (`specs/landing-page.spec.js:57-67`). Handler nie usuwa jawnie pliku tymczasowego. Dowody i ograniczenia: `context/changes/theme-zip-export-analysis/research.md`; kluczowe twierdzenia strukturalne sprawdzono tam przez ast-grep i `rg`.

## Plan małej zmiany

Wybraliśmy ochronę odpowiedzi ZIP, bez przebudowy eksportu (`context/changes/theme-zip-refactor-opportunities/plan.md`). Faza 1: test pobiera archiwum, porównuje rozmiar i otwiera `theme.json`; ręcznie sprawdzamy pobrany plik. Faza 2: PHP wysyła same bajty przez `readfile()`, usuwa plik tymczasowy i przechodzą test E2E, testy ZIP oraz kontrola składni; ręcznie pobieramy archiwum. Każda faza ma osobny, odwracalny commit. Nie ruszamy mediów, fontów, szablonów, uprawnień, UI ani produkcji. **Plan jest gotowy, implementacja nie została wykonana.**

## Domena własnego projektu

Słownik w `context/domain/01-domain-distillation.md` rozróżnia pakiet bazowy, dodatkową podstronę, wycenę orientacyjną, zapytanie i realizację. Najważniejsza granica językowa: kalkulator daje szacunek, a nie wiążącą ofertę. Nie znaleziono potwierdzonego rozjazdu model–kod wymagającego poprawki. Reguła z `prd.md:35-39` jest liczona w `wordpress/pracownia-wycena/view.js:3-6`, a wynik i e-mail korzystają z tych samych danych (`:39-44`). Błędna liczba podstron wyłącza link (`:30-36`). To rdzeniowy niezmiennik, lecz bez zapisu wycen serwerowy agregat byłby nadmiarem (`context/domain/02-invariant-aggregate-refactor.md`).

Analiza zależności `context/domain/03-anti-corruption-layer.md` nie wykazała przecieku obcego SDK przez warstwy aplikacji. WordPress jest platformą projektu, a Playwright zależnością deweloperską. Nie proponujemy sztucznego ACL; przy przyszłej integracji z silnikiem cen lub CRM kryterium izolacji będzie występowanie nazwy SDK tylko w adapterze.

## Moje decyzje

Wybrałem własną Pracownię WWW do ćwiczeń biznesowych, a publiczną wtyczkę WordPressa do analizy legacy. Z możliwych zmian w cudzym repo wybrałem najmniejszą, którą da się zabezpieczyć testem przed edycją. Nie rozszerzam ćwiczenia o dużą przebudowę DDD ani opcjonalny warsztat, ponieważ obecny produkt ma jeden prosty przepływ wyceny. Rzeczywisty zakres pakietu i ceny pozostają decyzją właściciela studia; nie wyprowadzam ich z kodu. Raport jest materiałem do formularza odznaki 10xArchitect.
