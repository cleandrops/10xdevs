# Deep Focus: eksport motywu do ZIP

Badana kopia: `WordPress/create-block-theme` na `ca74f53` (2026-10-01). Punkt startu: [mapa repozytorium](../../map/repo-map.md). Zakres: wyłącznie eksport aktywnego motywu. **Evidence** oznacza obserwację z kodu, testu lub wyniku narzędzia; **inference** to wniosek wymagający sprawdzenia podczas działania; **unknown** to luka, której nie rozstrzyga ten przegląd. Nie zmieniano badanego kodu ani instalacji WordPressa.

## ② Feature overview

### Przepływ danych

1. **Wejście UI.** Eksport można wywołać z panelu edytora (`src/plugin-sidebar.js:97-100`) albo ekranu administracyjnego (`src/landing-page/landing-page.js:31-34`). Oba miejsca wywołują `downloadExportedTheme()` — **evidence**.
2. **Kontrakt HTTP.** `src/resolvers.js:88-96` wysyła `POST /create-block-theme/v1/export` przez `apiFetch` z `parse: false`. `includes/class-create-block-theme-api.php:39-49` rejestruje tę trasę i sprawdza `can_modify_theme()`; metoda wymaga `edit_themes` i zgody WordPressa na zmianę plików (`:529-532`) — **evidence**.
3. **Budowa archiwum.** Handler sprawdza `ZipArchive`, tworzy plik tymczasowy, kopiuje pliki motywu, dodaje szablony/parts i `theme.json` z fontami, a potem zamyka ZIP (`includes/class-create-block-theme-api.php:289-318`) — **evidence**. Dla motywu potomnego używa wariantu `current`, dla pozostałych `all` (`:305-312`).
4. **Przetwarzanie treści.** `CBT_Theme_Zip::copy_theme_to_zip()` przechodzi po plikach motywu i pomija katalogi szablonów, które są dodawane osobno (`includes/create-theme/theme-zip.php:133-189`). `add_templates_to_zip()` pobiera szablony, pobiera i waliduje media, czyści/przygotowuje treść oraz zapisuje HTML lub wzorce do archiwum (`:202-280`). `prepare_template_for_export()` usuwa znaczniki PHP z treści i lokalizuje tylko zwalidowane media (`includes/create-theme/theme-templates.php:161-193`) — **evidence**.
5. **Odpowiedź i pobranie.** Handler ustawia nagłówki ZIP, `Content-Disposition` i `Content-Length` (`includes/class-create-block-theme-api.php:322-324`). UI zamienia odpowiedź na Blob i wywołuje `downloadBlob()` (`src/utils/download-file.js:12-17`) — **evidence**.

```mermaid
sequenceDiagram
  participant U as Użytkownik
  participant UI as Panel JS
  participant API as REST export
  participant ZIP as CBT_Theme_Zip
  participant WP as WordPress i aktywny motyw
  U->>UI: Export
  UI->>API: POST /create-block-theme/v1/export
  API->>API: can_modify_theme()
  API->>WP: Motyw, szablony, theme.json, fonty
  API->>ZIP: Kopiuj i przetwórz pliki
  ZIP-->>API: Archiwum tymczasowe
  API-->>UI: Odpowiedź application/zip
  UI-->>U: Pobranie Blob jako ZIP
```

### Zachowanie i granice

- **Evidence:** `add_media_to_zip()` sprawdza rozszerzenie URL przed pobraniem i MIME pliku po pobraniu; odrzuca niedozwolone zasoby (`includes/create-theme/theme-zip.php:283-335`). Testy pokrywają m.in. URL `.php`, SVG, poprawny PNG i niezgodność MIME (`tests/test-theme-zip.php:22-138`).
- **Evidence:** brak `ZipArchive` kończy się `WP_Error` przed utworzeniem pliku (`includes/class-create-block-theme-api.php:289-295`).
- **Unknown:** nie uruchomiono pełnego eksportu w działającym WordPressie; nie potwierdzono poprawności ZIP-a dla motywu potomnego, fontów i mediów sieciowych.

## ③ Technical debt

| Obserwacja | Evidence | Inference / unknown | Co chroni zmianę |
| --- | --- | --- | --- |
| Odpowiedź dopisuje liczbę bajtów po archiwum | `includes/class-create-block-theme-api.php:326` zawiera `echo readfile( $filename );`. Lokalna próba PHP dla pliku `ABC` dała bajty `ABC3` (`41424333` w hex). | **Inference:** odpowiedź eksportu zawiera końcowe cyfry poza ZIP-em; część czytników może je tolerować. **Unknown:** zachowanie pobranego pliku w konkretnej konfiguracji WordPress/PHP. | Test powinien odczytać pobrany plik, porównać liczbę bajtów z nagłówkiem i otworzyć archiwum, zamiast sprawdzać tylko nazwę. |
| Plik tymczasowy nie ma jawnego usunięcia w handlerze | `tempnam()` w `:300`, `readfile()` i `exit` w `:326-327`; wyszukiwanie `unlink`/`wp_delete_file` w tym pliku nie znalazło sprzątania. | **Inference:** powtarzane eksporty mogą zostawiać pliki w katalogu tymczasowym. **Unknown:** czy środowisko hosta usuwa je niezależnie. | Test integracyjny lub kontrola katalogu tymczasowego po pobraniu. |
| Test końcowy sprawdza tylko nazwę ZIP-a | `specs/landing-page.spec.js:57-67` czeka na download i wymaga `.zip`. | **Evidence:** test nie otwiera archiwum ani nie porównuje jego zawartości. | Dodać kontrolę struktury archiwum i reprezentatywnego szablonu przed refaktorem. |
| Testy składowych nie dowodzą całości | `tests/test-theme-zip.php:22-138` obejmuje walidację mediów; komentarz `:141-149` wprost opisuje brak testu integracji fontów. | **Inference:** zmiana `theme.json`, mediów lub szablonów może przejść testy jednostkowe, a zepsuć eksport. | Test jednego pełnego eksportu, w tym wariantu child theme i fontów. |
| Szeroki zasięg zmiany przepływu | `src/resolvers.js` używa trasy REST jako tekstu; handler wywołuje `CBT_Theme_Zip`, `CBT_Theme_JSON_Resolver`, a ZIP używa `CBT_Theme_Templates` i `CBT_Theme_Media`. Historia z ostatniego roku ma zmiany eksportu, mediów i uprawnień (#864, #861, #852, #850). | **Inference:** zmiana kontraktu odpowiedzi lub sposobu lokalizacji mediów może dotknąć obu wejść UI, serwera i testów. Współzmiany `includes/` + `tests/` są oczekiwane, nie są same w sobie długiem. | Sprawdzić `tests/test-theme-zip.php`, `tests/test-theme-templates.php`, `tests/test-theme-media.php` i `specs/landing-page.spec.js`. |

### Weryfikacja twierdzeń strukturalnych

Użyto `ast-grep 0.51.3` z jednorazowej instalacji w `/private/tmp/10x-ast-grep`; nie zmieniano zależności badanego repo. Każde zero porównano z `rg`.

| Twierdzenie | Wynik |
| --- | --- |
| `echo readfile(...)` w handlerze eksportu | **Potwierdzone:** jedno dopasowanie AST, `includes/class-create-block-theme-api.php:326`. |
| Dwie gałęzie `CBT_Theme_Zip::add_templates_to_zip(...)` | **Potwierdzone:** `:307` (`current`) i `:310` (`all`). |
| Dwa wywołania `downloadExportedTheme()` w UI | **Potwierdzone:** `src/plugin-sidebar.js:99` i `src/landing-page/landing-page.js:32`. |
| Jawne `unlink(...)` w `class-create-block-theme-api.php` | **Nie znaleziono:** zero AST i zero `rg` dla `unlink` oraz `wp_delete_file` w tym pliku. To nie dowodzi braku sprzątania przez hosta. |
| `CBT_Theme_Zip::add_media_to_zip(...)` | **Wzorzec doprecyzowany:** AST ze statyczną nazwą klasy dał zero, bo wewnątrz klasy występuje `self::add_media_to_zip`; `rg` wskazał dwa wywołania (`theme-zip.php:220,252`) oraz definicję (`:283`). Nie traktowano zera jako braku wywołań. |

## Granice raportu

To analiza statyczna jednego commita, bez uruchamiania pluginu i bez pomiaru wydajności. Nie stwierdza, że wszystkie pobierane ZIP-y są nieczytelne ani że host gromadzi pliki tymczasowe. Przed zmianą kodu trzeba odtworzyć pełny eksport w środowisku testowym i sprawdzić wynik binarny. Kolejna lekcja może wykorzystać raport do zaplanowania małego refaktoru z testem zabezpieczającym.
