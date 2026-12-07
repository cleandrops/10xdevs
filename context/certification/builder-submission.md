# 10xBuilder — roboczy komplet zgłoszenia

## Projekt

- Nazwa: Pracownia WWW.
- Repozytorium: https://github.com/cleandrops/10xdevs
- Typ: własny projekt full-stack WordPress (motyw blokowy + wtyczka PHP/JS).
- Publiczny adres: https://pracownia-www.cleandrops.pl/ — obecna produkcja ma starszą wersję; adres podać dopiero po wdrożeniu bieżącego kodu albo pominąć (pole opcjonalne).
- Główna funkcja: kalkulator orientacyjnej ceny strony WordPress.
- Funkcja użytkownika: „Moje wyceny” — zapis, odczyt, zmiana i usuwanie własnych wycen po zalogowaniu. Serwer sprawdza właściciela i nonce. Publiczny kalkulator działa bez logowania.
- CRUD treści: „Realizacje” w panelu WordPressa.
- Dokumentacja kontekstu: `prd.md`, `context/foundation/`, `context/deployment/`.

## Kontrole wykonane 7.12.2026

- `bash scripts/check-syntax.sh` — OK.
- `node --test tests/calculator.test.js` — 5/5.
- `php tests/saved-quotes.test.php` — OK; test własności zapisu i kwoty.
- `php tests/quote-settings.test.php` — OK.
- `npm run test:e2e` — 2/2 w lokalnym WordPressie.
- Ręcznie w lokalnym WordPressie: zapis 2 podstron jako admin, potem zmiana na 3 podstrony, wynik 2 100 zł — OK.
- Izolacji dwóch różnych kont nie sprawdzono w działającym WordPressie; kontrola właściciela ma test PHP i sprawdzenie kodu. Przed zgłoszeniem warto przeprowadzić próbę drugim kontem o roli Subscriber.

## Materiały wymagane przez formularz

1. Zrzut strony głównej — przygotowany w `../../../builder-submission/01-strona-glowna.png`.
2. Zrzut kalkulatora z wynikiem — przygotowany w `../../../builder-submission/02-kalkulator.png`.
3. Zrzut walidacji na telefonie — przygotowany w `../../../builder-submission/03-walidacja-mobile.png`. Lepszą alternatywą jest zrzut zalogowanej sekcji „Moje wyceny”, który pokaże kontrolę dostępu.
4. Zrzut zielonych testów — do wykonania w terminalu po `npm run test:e2e` i `node --test tests/calculator.test.js`.

## Pola do uzupełnienia przez właściciela

- Imię i nazwisko.
- Adres e-mail używany do certyfikacji.
- Zgoda na wykorzystanie projektu do promocji kursu (wymagana przez formularz; decyzja właściciela).

Formularz: https://baserow.io/form/qLhT0rk5CjUTJJC-0ZkqdOs3M5Ae7hqrVptzox75R2M

Termin według ogłoszenia kursu: 10.01.2027, 23:59 czasu polskiego. Zgłoszenie ma jedną próbę; przed wysłaniem trzeba sprawdzić komplet załączników i pól.
