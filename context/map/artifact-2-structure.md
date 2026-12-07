# Struktura — WordPress/create-block-theme

Źródło: statyczny przegląd `require_once`, odwołań `CBT_*::` w PHP i względnych importów JS na commicie `ca74f53`. Nie instalowano dodatkowych narzędzi. W PHP policzono 21 klas `CBT_*` i 40 różnych odwołań między klasami; w JS 36 względnych importów z 24 plików źródłowych. To uproszczony graf kodu, nie pełen graf wykonania WordPressa.

| Wejście / kontrakt | Kierunek zależności i znaczenie |
| --- | --- |
| `create-block-theme.php` → `includes/class-create-block-theme.php` | Start wtyczki i rejestracja komponentów. |
| `includes/class-create-block-theme-api.php` | Rejestruje 10 tras `create-block-theme/v1`; odwołuje się do 11 klas `CBT_*`. To główny węzeł orkiestracji po stronie PHP. |
| `src/admin-landing-page.js`, `src/plugin-sidebar.js` | Dwa wejścia JS. Panel edytora importuje 14 modułów względnych; ekran administracyjny prowadzi do `landing-page/`. |
| `src/resolvers.js` ↔ trasy REST | Klient `apiFetch` łączy UI z PHP przez nazwy tras. Jest to kontrakt tekstowy, niewidoczny w zwykłym grafie importów. |
| `includes/create-theme/` | Główna logika tworzenia i eksportu. `CBT_Theme_Utils` ma 8 odwołań przychodzących, `CBT_Theme_JSON_Resolver` i `CBT_Theme_Media` po 5. |

**Cykl statyczny:** `CBT_Theme_Templates` odwołuje się do `CBT_Theme_Patterns`, a `CBT_Theme_Patterns` do `CBT_Theme_Templates`. Oba pliki istnieją obecnie. Analiza nazw klas nie dowodzi zapętlenia wywołań w czasie działania; pokazuje splątaną granicę, którą trzeba uwzględnić przy zmianach eksportu. W JS wśród zebranych importów względnych nie widać podobnego cyklu, ale nie wykonano pełnego resolvera modułów.

**Ryzyko testowe:** `CBT_Theme_API` łączy trasy, uprawnienia i usługi zapisu plików, więc jego zmiany wymagają testu integracji REST i uprawnień. `theme-templates.php`, `theme-patterns.php`, `theme-media.php` przetwarzają powiązane dane eksportu, więc jednostkowy test jednej funkcji może nie wykryć błędu w gotowym ZIP-ie. `src/resolvers.js` ma mało lokalnych importów, ale wywołuje API przez stringi; sprawdzenie kontraktu UI–REST wymaga testu integracyjnego lub E2E.

**Luki:** graf nie obejmuje hooków WordPressa, dynamicznych danych `theme.json`, bazy danych, plików generowanych w `build/`, zachowania `apiFetch` w runtime, uprawnień zależnych od multisite ani zależności zewnętrznych. Nieobecność krawędzi w tym raporcie oznacza „niezbadane”, a nie „brak zależności”.
