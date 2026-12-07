# Terytorium — WordPress/create-block-theme

Źródło: lokalna kopia `outputs/create-block-theme-study`, commit `ca74f53` z 2026-10-01. Okno: 2025-12-07–2026-10-01, 36 commitów. To publiczny projekt ćwiczeniowy, nie kod Pracowni WWW. Zliczono pliki zmieniane w commitach, pomijając lockfile, grafiki i dokumentację; liczby oznaczają commity dotykające obszaru, nie liczbę zmienionych linii. Historia jest rzadka, więc nie wyciągamy silnych wniosków z pojedynczych miesięcy.

| Obszar | Commity | Rola / sygnał |
| --- | ---: | --- |
| `includes/` | 20 | PHP tworzący, eksportujący i przetwarzający motywy; główny obszar pracy w tym oknie. |
| `tests/` | 18 | Testy PHP często podążają za kodem produkcyjnym. |
| Pliki główne | 14 | Głównie `package.json` (12 zmian), wersje i narzędzia; to częściowo szum utrzymaniowy. |
| `src/` | 4 | Interfejs JS był względnie spokojny w badanym oknie; nie dowodzi to małej ważności. |

Najczęściej zmieniane pliki kodu: `theme-locale.php` (7), `theme-templates.php` (5), `theme-media.php` (5), `theme-token-processor.php` (4), `theme-patterns.php` (4), `class-create-block-theme-api.php` (4). `create-block-theme.php` ma 6 zmian, lecz jest głównie punktem wejścia i miejscem wersjonowania.

Aktywność PHP i testów skupia się w czerwcu oraz wrześniu 2026. Współzmiana `includes/` + `tests/` występuje w 17 commitach (85% commitów dotykających `includes/`); to oczekiwane sprzężenie implementacji z testami, nie automatyczny problem. `includes/` + `src/` pojawia się razem tylko raz w tym oknie; kontrakt REST może jednak wymagać koordynacji mimo braku wielu współzmian.

W tematach commitów są 4 poprawki oznaczone `fix` i brak widocznych `revert` w tym oknie. Przykłady: ochrona odczytu `$template->media` (#835) oraz lokalizacja powtarzanych obrazów (#794/#795). To za mało, by nazwać moduł trwale „psującym się”. Commity bota (`github-actions[bot]`: 5/36) i aktualizacje pakietów należy oddzielić od zmian funkcji produktu. Autorstwo agenta AI nie jest jednoznacznie oznaczone w tematach lub polu autora; nie przypisujemy go na podstawie domysłu.

**Do sprawdzenia w strukturze:** eksport szablonów i wzorców, lokalizacja tekstu, pobieranie mediów oraz uprawnienia tras REST. Historia wskazuje aktywność, ale nie potwierdza bieżącej usterki.
