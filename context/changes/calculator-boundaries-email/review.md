# S-02 i S-03 — stan zmian

Przyciski ± są wyłączane przy dolnej i górnej granicy poprawnego zakresu. Gdy pole ma błędną wartość, oba pozostają dostępne do korekty. E-mail z wyceny podaje cenę bazową, liczbę i koszt dodatkowych podstron oraz sumę.

Przed zmianą dwa nowe sprawdzenia kończyły się błędem; po zmianie `node --test tests/calculator.test.js` przechodzi 4/4. `bash scripts/check-syntax.sh` i `php tests/quote-settings.test.php` także przechodzą.

2026-12-07: cztery zmienione pliki skopiowano do instalacji Local. W przeglądarce sprawdzono 1 podstronę (1500 zł, przycisk „−” wyłączony), 12 podstron (4800 zł, „+” wyłączony), 0 podstron (komunikat błędu, brak kwoty i aktywnego linku) oraz powrót do 2 podstron (1800 zł). W każdym poprawnym przypadku `mailto:` zawiera zgodne rozbicie ceny i sumę. Widok przywrócono do 1 podstrony. Produkcji nie zmieniano.

Po doinstalowaniu Chromium Headless Shell użytkownik uruchomił `npm run test:e2e` i potwierdził, że oba testy przeszły. Testy obejmują kwotę i `mailto:` ponad pakietem oraz błędną wartość i korektę na telefonie. W przeglądarce sprawdzono też przyciski ± oraz strzałki klawiatury przy wartościach 1, 2, 11 i 12; wynik i link aktualizowały się zgodnie z liczbą, a przyciski blokowały się na granicach. M-01 pozostaje otwarty z powodu decyzji o treści oferty S-01 przed publikacją.
