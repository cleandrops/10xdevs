# Refactor opportunities — eksport motywu ZIP

Źródło: [raport Deep Focus](../theme-zip-export-analysis/research.md), kod `WordPress/create-block-theme` na `ca74f53`. Rozdzielam poprawki zachowania od refaktoryzacji struktury. Nie znaleziono lokalnie pełnej historii linijki `echo readfile(...)`: częściowy klon próbował pobrać brakujące obiekty z GitHub, ale sieć była niedostępna. Intencja autora pozostaje **unknown**.

## Klasyfikacja wszystkich obserwacji z raportu ③

| Obserwacja | Klasyfikacja | Dowód / ograniczenie |
| --- | --- | --- |
| `echo readfile( $filename )` dopisuje liczbę bajtów | Błąd zachowania, nie osobny refaktor | `includes/class-create-block-theme-api.php:326`; lokalna próba PHP dała `ABC3` dla pliku `ABC`. |
| Plik tymczasowy bez jawnego usunięcia | Kandydat na uporządkowanie cyklu życia pliku | `tempnam()` w `:300`, odpowiedź i `exit` w `:322-327`; brak `unlink` w handlerze potwierdzony `ast-grep` i `rg`. Wpływ sprzątania hosta nieznany. |
| E2E sprawdza jedynie nazwę pliku | Luka testowa, osłona do wykonania przed zmianą | `specs/landing-page.spec.js:57-67`. |
| Testy składowych nie dowodzą pełnego eksportu fontów, mediów i child theme | Luka testowa / koszt większej zmiany | `tests/test-theme-zip.php:22-149`; nie uruchomiono pełnego środowiska. |
| REST, ZIP, szablony i UI są powiązane | Blast radius, nie osobny kandydat | `src/resolvers.js:88-96` i `includes/class-create-block-theme-api.php:289-327` oraz mapa repo. |

## Ranking opcji

1. **Mała osłona odpowiedzi eksportu + porządek pliku tymczasowego.** Obecnie handler łączy budowę archiwum, wysłanie HTTP i pozostawia niejasny cykl życia pliku. Docelowy kształt: bezpośrednio wyślij bajty ZIP-a, usuń plik po odczycie, sprawdź to testem pobrania. Zasięg: handler i jeden test E2E. Pierwszy krok: test, który odczyta pobrany plik i wykryje dodatkowe bajty. To najtańsza opcja, dobrze pasująca do znanego błędu.
2. **Oddzielić budowę archiwum od wysyłania HTTP.** Docelowy kształt: osobna metoda/usługa zwracająca plik, cienki handler wysyłający odpowiedź. Ułatwiłoby to testy i sprzątanie, ale wymaga zmiany większej części przepływu. W obecnym zadaniu koszt przewyższa zysk; odłożone.
3. **Przebudować przepływ szablonów, wzorców i mediów.** Mapa pokazuje wzajemne odwołania, ale raport nie dowodzi konkretnej szkody architektonicznej. Wysoki zasięg i brak pełnego testu eksportu; odłożone do osobnej analizy.

## Weryfikacja twierdzeń

Poprzedni raport potwierdził `echo readfile(...)` jednym dopasowaniem `ast-grep` (`:326`) i brak `unlink` w handlerze zarówno `ast-grep`, jak i `rg`. Dwa wywołania `add_templates_to_zip()` w gałęziach `current`/`all` są w `:307` i `:310`. Test E2E rzeczywiście sprawdza tylko nazwę `.zip` (`specs/landing-page.spec.js:66`). Ranking opiera się na tych faktach; brakujące obiekty Git pozostawiono jako unknown zamiast dopowiadać intencję.

**Decyzja do planu:** opcja 1. To mała poprawka chroniona testem, bez nowej warstwy abstrakcji. Opcje 2–3 pozostają odłożone.
