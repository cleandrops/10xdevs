---
title: Niezmiennik wyceny i decyzja o agregacie
created: 2026-12-07
type: refactor-plan
---

# Najważniejszy niezmiennik

W Pracowni WWW najważniejsza reguła brzmi: **dla poprawnej liczby podstron wynik i e-mail pokazują tę samą kwotę, obliczoną z aktualnych parametrów; dla liczby niepoprawnej nie ma wyceny ani aktywnego zapytania** (`prd.md:29-39,43-44`).

| Kandydat | Rdzeniowość | Rozproszenie | Egzekwowanie |
| --- | --- | --- | --- |
| Poprawna kwota i spójny e-mail | Wysoka: główny przepływ (`prd.md:14-16`). | Parametry PHP (`pracownia-wycena.php:123-145`), obliczenie i widok JS (`view.js:3-44`). | Obecnie wynik i e-mail biorą ten sam obiekt `result` (`view.js:39-44`); błędna liczba usuwa `href` (`view.js:30-36`). |
| Cennik zmienia uprawniony administrator | Wysoka dla ochrony parametrów (`prd.md:33,45-46`). | Ekran ustawień i zapis w Settings API (`pracownia-wycena.php:49-121`). | Ekran wymaga `manage_options` (`:106-109`); callback sanitizuje pola (`:49-65`). |

**Wybór #1:** spójność wyceny i e-maila, bo bez niej produkt wprowadza klienta w błąd. Kod dziś egzekwuje tę regułę w jednej funkcji `render()` oraz testach. Nie ma serwerowej operacji tworzenia wyceny, więc wydzielanie agregatu i repozytorium byłoby fikcyjną warstwą.

## Plan minimalny

1. **Zachować strażnika w `quote()` i `render()`.** Testy obejmują poprawne wartości, granice i błędne wejście (`tests/calculator.test.js`). Automatycznie: `node --test tests/calculator.test.js`. Ręcznie: porównać liczbę i kwotę na stronie z otwartym e-mailem. Bez zmiany kodu, bez commita implementacyjnego.
2. **Dopiero przy dodaniu zapisu wycen lub serwerowego API** wprowadzić domenowy `Quote` z metodą `calculate(pages, settings)` i nazwanym błędem `InvalidPageCount`. Testy legalnych i nielegalnych danych powstałyby przed zmianą kodu. Wtedy serwer stałby się strażnikiem reguły, a klient tylko wyświetlał wynik. To warunek przyszłej zmiany, nie obecne zadanie.

Nie projektujemy transakcji ani persystencji, bo PRD wyklucza historię wycen i zamówienia (`prd.md:55-61`). Przy obecnym zakresie najszybsza i najbezpieczniejsza decyzja to utrzymanie testowanej reguły.
