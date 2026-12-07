# Kontekst współtwórców — WordPress/create-block-theme

Źródło: `git log --since=2025-12-07 --format=%an,%s` dla plików aktywnych w artefaktach 1 i 2, commit `ca74f53`. Liczby są liczbą commitów dotykających wskazanych plików. Nie podajemy adresów e-mail ani formalnych właścicieli, bo historia ich nie potwierdza. Boty pominięto w kandydatach do rozmowy.

| Obszar | Autorzy i tematy, które widać w historii | Co sprawdzić przed zmianą |
| --- | --- | --- |
| Lokalizacja tekstu i tokenów (`theme-locale.php`, `theme-token-processor.php`) | Maggie: 4 commity, m.in. kodowanie atrybutów, backslashe i wartości boolowskie; Birgit Pauli-Haack: 3, m.in. lokalizacja etykiet. | PR-y #878, #862, #863, #854 i związane testy; czy decyzje nadal obowiązują. |
| Szablony, wzorce i media (`theme-templates.php`, `theme-patterns.php`, `theme-media.php`) | Maggie: 5 commitów o placeholderach, sanitizacji wzorców i eksporcie; Sarah Norris: 2 o walidacji zasobów i usuwaniu znaczników PHP. | PR-y #861, #865, #851 oraz testy eksportu i mediów. |
| Trasy i tworzenie motywu (`class-create-block-theme-api.php`, `theme-create.php`, `theme-zip.php`) | Sarah Norris: 2 commity o walidacji zasobów i uprawnieniach multisite; Birgit Pauli-Haack: 1 o zapisie ustawień motywu; Aki Hamano: 1 o konsolidacji API. | Testy tras REST, uprawnienia multisite, PR dotyczący `theme-settings`. |

To wskazówki, kogo lub które PR-y warto znaleźć przy większej zmianie; nie dowód, że osoby nadal pracują nad projektem. Większość aktywności jest skupiona wokół kilku autorów, co w małym zespole może być normalne. Commit z aktualizacją standardów kodu dotknął wielu plików i nie jest dowodem specjalizacji w każdym z nich.
