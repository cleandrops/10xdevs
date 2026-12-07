# Mapa projektu — WordPress/create-block-theme

Źródło ćwiczenia: publiczne repozytorium `WordPress/create-block-theme`, lokalna kopia `outputs/create-block-theme-study`, commit `ca74f53` (2026-10-01). To mapa obcego projektu, nie architektura Pracowni WWW. Dowody i ograniczenia: [terytorium](artifact-1-territory.md), [struktura](artifact-2-structure.md), [współtwórcy](artifact-3-contributors.md).

## TL;DR

Wtyczka pozwala tworzyć i eksportować motywy blokowe WordPressa z edytora. Dwa wejścia JS prowadzą przez `src/resolvers.js` do tras REST w PHP. `CBT_Theme_API` przekazuje pracę klasom tworzenia, eksportu, szablonów, mediów i `theme.json`. W ostatnim badanym oknie praca skupiała się w `includes/`, szczególnie przy lokalizacji i eksporcie, a testy PHP często zmieniały się razem z implementacją. Największą ostrożność warto zachować przy przepływie eksportu i granicy uprawnień REST. Nie wykryto aktualnej awarii; sygnały historii są hipotezami.

```mermaid
flowchart LR
  UI[Panel administracyjny i edytor JS] --> R[src/resolvers.js]
  R --> API[CBT_Theme_API / REST]
  API --> C[Tworzenie i eksport]
  C --> T[Szablony i wzorce]
  C --> M[Media i fonty]
  C --> J[theme.json i style]
  W[Hooki i dane WordPressa] --> API
  W --> T
```

## Teren i realne powiązania

- **Rdzeń produktu:** tworzenie i eksport motywów w `includes/create-theme/`; 20/36 commitów dotyka `includes/` (artefakt 1). `CBT_Theme_API` jest wejściem/orkiestratorem, nie całą logiką (artefakt 2).
- **Interfejs:** `src/plugin-sidebar.js` i `src/admin-landing-page.js` są wejściami. `src/` ma tylko 4 commity w oknie; nie znaczy to, że można pominąć UI przy zmianie kontraktu REST.
- **Sprzężenie oczekiwane:** `includes/` i `tests/` zmieniają się razem w 17 commitach. To przede wszystkim ślad testowania zmian, nie wada.
- **Sprzężenie kodu:** `CBT_Theme_Templates` ↔ `CBT_Theme_Patterns` tworzą dwukierunkowe odwołanie klas. Czy utrudnia konkretną zmianę, trzeba ustalić na ścieżce wykonania (artefakt 2).
- **Sprzężenie poza grafem importów:** nazwy tras REST w `src/resolvers.js` odpowiadają trasom w `includes/class-create-block-theme-api.php`. Zmiana jednej strony wymaga sprawdzenia drugiej.

## Strefy wymagające ostrożności

1. **Eksport szablonów, wzorców i mediów** — aktywne pliki i wspólne testy w historii (artefakt 1), a także dwukierunkowe odwołanie szablony–wzorce i wywołania z procesu ZIP (artefakt 2). Obecnie pliki istnieją; nie stwierdzono bieżącej usterki. Przed zmianą sprawdzić testy eksportu i gotowy ZIP.
2. **Operacje zmieniające motyw przez REST** — `CBT_Theme_API` ma 11 zależności wychodzących i rejestruje trasy zapisu (artefakt 2); historia zawiera zmianę uprawnień multisite i walidacji pobieranych zasobów (artefakty 1 i 3). Przed zmianą sprawdzić `can_modify_theme()`, testy REST i zachowanie w multisite.

Lokalizacja tokenów jest aktywna (7 zmian `theme-locale.php`) i ma specjalistyczne przypadki brzegowe. Brakuje drugiego niezależnego sygnału szerokiego zasięgu, więc pozostaje obszarem do obserwacji, a nie osobną strefą wysokiego ryzyka.

## Kogo zapytać lub które PR-y przeczytać

- Eksport i lokalizacja: Maggie — PR-y #861, #865, #862, #863, #854.
- Media i bezpieczeństwo eksportu: Sarah Norris — PR #851 oraz zmiany walidacji zasobów.
- Uprawnienia i trasy REST: Sarah Norris; dla `theme-settings` Birgit Pauli-Haack. Autorstwo wynika z historii, nie oznacza bieżącej odpowiedzialności.

## Pierwszy dzień: 8 plików

1. `create-block-theme.php` — wejście wtyczki.
2. `includes/class-create-block-theme.php` — rejestracja komponentów.
3. `src/plugin-sidebar.js` — wejście edytora.
4. `src/resolvers.js` — kontrakt UI–REST.
5. `includes/class-create-block-theme-api.php` — trasy, uprawnienia, orkiestracja.
6. `includes/create-theme/theme-create.php` — tworzenie motywu.
7. `includes/create-theme/theme-zip.php` — eksport archiwum.
8. `includes/create-theme/theme-templates.php` — przetwarzanie szablonów.

Wszystkie wymienione pliki istnieją na badanym commicie.

## Ograniczenia

Okno historii obejmuje 36 commitów z 2025-12-07–2026-10-01; repozytorium mogło się później zmienić. Zliczenia są sygnałami aktywności, nie oceną jakości. Uproszczony graf PHP opiera się na odwołaniach do klas, a graf JS na importach względnych; nie obejmują pełnego runtime WordPressa, hooków, danych `theme.json`, multisite ani generowanych assetów. Nie uruchomiono wtyczki ani jej testów. Wnioski o ryzyku wymagają sprawdzenia konkretnego przepływu w aktualnym kodzie przed refaktoryzacją.
