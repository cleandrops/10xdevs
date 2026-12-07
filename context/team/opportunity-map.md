# Mapa okazji — pierwszy helper zespołowy

Data: 2026-12-07. Kontekst: neutralny PoC na repo kursowym Pracowni WWW, bez użycia danych firmowych. To hipotezy do ćwiczenia, nie potwierdzone problemy zespołu w pracy.

| Sygnał tarcia | SaaS / obecna odpowiedź | Najcieńszy helper | Pierwsza użyteczna wersja | Ryzyko danych / decyzja |
| --- | --- | --- | --- | --- |
| Przed zmianą w WordPressie trzeba ręcznie zebrać stan kodu, testów i wdrożenia. Repo opisuje ręczne E2E (`context/foundation/test-plan.md:57`) i ręczne wdrożenie (`context/deployment/deploy-plan.md:34`). | Git pokazuje diff, lokalny terminal wyniki testów, dokument wdrożenia listę kroków. | Jednostronicowy raport gotowości z odnośnikami do tych źródeł. | Ręcznie przygotowany Markdown dla jednego przykładowego commita, bez integracji i automatycznego deployu. | Repo kursowe, dane niewrażliwe. **Kandydat do PoC.** |
| Ocena PR wymaga przypomnienia kryteriów jakości i ryzyk kalkulatora. `context/foundation/test-plan.md:24-33` wymienia scenariusze ryzyka, ale repo nie ma konfiguracji CI. | GitHub review i istniejący plan testów. | Krótka lista ryzyk przypięta do diffu. | Jedna przykładowa notatka review na lokalnym diffie. | Bez dostępu do firmowych PR-ów. **Później, jeśli faktycznie powtarza się w zespole.** |
| Zasady pracy agenta bywają kopiowane między projektami; wcześniejszy eksperyment jest w `context/foundation/agent-rule-experiment.md`. | Pliki `AGENTS.md` przy konkretnych repozytoriach i dokumentacja. | Jedno repo z wersjonowaną regułą. | Ręczne przeniesienie jednej reguły do jednego projektu. | Małe ryzyko, lecz brak dowodu na regularny koszt. **Na razie bez narzędzia.** |

## Wybrany helper: „Raport przed wydaniem”

Czyta nazwę commita, wynik lokalnego testu i kroki z istniejącego planu wdrożenia. Zwraca jedną notatkę Markdown: co zmieniono, co sprawdzono, czego nie sprawdzono i gdzie jest plan wycofania. Pierwsza wersja powstanie ręcznie z przygotowanych danych dla jednego commita; jeśli nie pomoże w decyzji, nie automatyzujemy jej. Nie tworzy dashboardu, kont, bazy, bota ani automatycznego wdrożenia. Nie czyta danych klientów ani produkcji. Gdyby kiedyś objąć nim realny zespół, najpierw sprawdzimy na kilku konkretnych wydaniach, czy raport oszczędza czas i kto będzie go utrzymywał.

**Następny krok:** przy ćwiczeniu z agentem zespołowym użyć tego samego neutralnego scenariusza i mockowanych wyników, aby nie mnożyć projektów.
