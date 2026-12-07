# Plan: bezpieczna odpowiedź z ZIP-em

Zakres: publiczna wtyczka `WordPress/create-block-theme`, commit bazowy `ca74f53`. To plan ćwiczenia; kod badanej wtyczki nie jest jeszcze zmieniony. Wybór: opcja 1 z [rankingu](research.md). Cel: odpowiedź zawiera wyłącznie bajty archiwum, a plik tymczasowy nie zostaje po zakończonym pobraniu.

## Faza 1 — osłona przed zmianą kodu

- Rozszerzyć `specs/landing-page.spec.js`: pobrać ZIP, odczytać bajty i porównać rozmiar z nagłówkiem `Content-Length`. Sprawdzić możliwość otwarcia archiwum i obecność `theme.json`. Najpierw uruchomić test na obecnym kodzie i zapisać jego wynik; test ma wykryć dopisane cyfry.
- Automatycznie: uruchomić ten test E2E. Ręcznie: otworzyć pobrane archiwum w narzędziu systemowym. Osobny commit, który można wycofać.

## Faza 2 — najmniejsza poprawka

- W `includes/class-create-block-theme-api.php` zamienić `echo readfile( $filename );` na wysłanie samych bajtów przez `readfile( $filename );`. Po odczycie dodać jawne usunięcie pliku tymczasowego przed `exit`; obsłużyć błąd odczytu bez dopisywania danych do odpowiedzi.
- Automatycznie: test z fazy 1, istniejące `tests/test-theme-zip.php` i kontrola składni PHP. Ręcznie: pobrać ZIP z panelu i potwierdzić, że otwiera się oraz ma `theme.json`. Osobny commit; cofnięcie przywraca poprzedni handler.

## Granice i przekazanie

Nie zmieniamy logiki szablonów, mediów, fontów, uprawnień REST, interfejsu ani produkcji. Nie instalujemy nowych narzędzi do projektu bez potrzeby. Przed implementacją sprawdzić, czy nagłówek `Content-Length` jest dostępny dla testu i jak środowisko testowe sprząta pliki tymczasowe. Jeśli test E2E nie może odczytać nagłówka, pierwsza faza ma użyć porównania bajtów z końcem archiwum oraz prostego testu PHP; nie osłabiać kryterium do samej nazwy `.zip`.

**Pierwsze polecenie przyszłej implementacji:** wykonać fazę 1 na osobnej gałęzi/forku badanej wtyczki. Plan kończy tę lekcję; implementacja jest osobnym zadaniem.
