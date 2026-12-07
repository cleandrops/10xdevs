# S-02 i S-03 — stan zmian

Przyciski ± są wyłączane przy dolnej i górnej granicy poprawnego zakresu. Gdy pole ma błędną wartość, oba pozostają dostępne do korekty. E-mail z wyceny podaje cenę bazową, liczbę i koszt dodatkowych podstron oraz sumę.

Przed zmianą dwa nowe sprawdzenia kończyły się błędem; po zmianie `node --test tests/calculator.test.js` przechodzi 4/4. `bash scripts/check-syntax.sh` i `php tests/quote-settings.test.php` także przechodzą. Test E2E został dostosowany do nowej treści e-maila, ale nie został jeszcze uruchomiony na zaktualizowanym lokalnym WordPressie. Pliki w instalacji Local i produkcji nie zostały zaktualizowane w tej sesji.

Do zamknięcia S-02/S-03: skopiować zmienione pliki do Local, uruchomić `npm run test:e2e`, sprawdzić wartość 1 i maksimum oraz treść `mailto:` w przeglądarce. Nie oznaczać całego M-01 jako ukończonego przed tą kontrolą.
