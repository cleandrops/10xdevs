---
title: Destylacja domeny Pracowni WWW
created: 2026-12-07
type: domain-distillation
---

# Domena i język

Zakres: własny projekt Pracownia WWW, stan repozytorium z 2026-12-07. Źródła: `prd.md`, wtyczka `wordpress/pracownia-wycena/` i testy. To mały prototyp, więc nie zakładam z góry potrzeby dużej przebudowy DDD.

| Pojęcie | Znaczenie i źródło | Odpowiednik w kodzie |
| --- | --- | --- |
| Pakiet bazowy | Cena obejmująca ustaloną liczbę podstron (`prd.md:20-22,35-39`). | `base_price`, `included_pages` (`pracownia-wycena.php:30-35`); `basePrice`, `includedPages` (`view.js:9-13`). |
| Dodatkowa podstrona | Podstrona ponad limit pakietu, płatna według stawki (`prd.md:35-39`). | `extra_page_price` (`pracownia-wycena.php:34`), `extraPages` (`view.js:5-6`). |
| Wycena orientacyjna | Wynik kalkulatora, nie ostateczna oferta (`prd.md:35-39`). | `quote()` i `total` (`view.js:3-6,40`), opis przy wyniku (`pracownia-wycena.php:143-145`). |
| Zapytanie | E-mail z tą samą liczbą podstron i kwotą, które widzi klient (`prd.md:32,44`). | `mailto:` z tematem i treścią (`view.js:42-44`); zapytania nie są zapisywane (`prd.md:55-61`). |
| Realizacja | Opublikowany przykład pracy studia (`prd.md:63-65`). | Typ wpisu `prw_realizacja` (`pracownia-wycena.php:14-27`). |

## Konteksty i priorytet

- **Rdzeń: wycena i zapytanie.** To główny przepływ i kryterium sukcesu (`prd.md:14-16,48-53`).
- **Wspierający: treść oferty i realizacje.** Pomagają zrozumieć ofertę, ale nie obliczają kwoty (`prd.md:18-24,63-65`).
- **Ogólny: edycja i uprawnienia WordPressa.** Projekt używa standardowego panelu i Settings API (`pracownia-wycena.php:68-121`).

Słowo **„oferta”** ma dwa możliwe znaczenia: treść strony (`prd.md:20,28`) i wiążąca propozycja handlowa, której kalkulator nie tworzy (`prd.md:39`). W interfejsie wynik jest nazwany „orientacyjnie” (`pracownia-wycena.php:143-145`). To granica językowa do zachowania, nie osobny kontekst techniczny.

## Reguły i rozjazdy model–kod

| Reguła z produktu | Stan w kodzie | Ocena |
| --- | --- | --- |
| Dodatnia, całkowita liczba 1–max; błędna wartość nie daje wyceny (`prd.md:29`). | `quote()` odrzuca wartości poza zakresem (`view.js:3-6`), a widok usuwa `href` e-maila (`view.js:24-36`). | Egzekwowane w przeglądarce; brak serwerowego zapisu wycen, więc serwerowy agregat nie jest teraz wymagany. |
| Cena = bazowa + nadwyżka × stawka (`prd.md:35-39`). | `quote()` liczy dokładnie tę regułę (`view.js:5-6`). | Zgodne; chronione testem `tests/calculator.test.js`. |
| Zapytanie zawiera widoczną kwotę i liczbę podstron (`prd.md:32,44`). | Widok i e-mail korzystają z jednego `result` (`view.js:39-44`). | Zgodne; chronione testem E2E `tests/e2e/calculator.spec.js`. |
| Ostateczna oferta wymaga rozmowy (`prd.md:39`). | Wynik i przypis są opisane jako orientacyjne (`pracownia-wycena.php:143-145`). | Zgodne, choć zakres pakietu wymaga decyzji właściciela przed zmianą treści publicznej (`prd.md:69`). |

Nie stwierdzono potwierdzonego rozjazdu wymagającego zmiany kodu. Najważniejsza decyzja dla właściciela: rzeczywisty zakres usługi i ceny. To decyzja biznesowa, a nie zadanie dla agenta.

## Ranking możliwości

1. **Utrzymać jedną regułę wyceny i testy.** Gotowe, gdy przypadki 1, 2 i błędna liczba podstron dają wynik zgodny z PRD oraz spójny e-mail (`tests/calculator.test.js`, `tests/e2e/calculator.spec.js`).
2. **Doprecyzować zakres pakietu.** Gotowe, gdy właściciel zatwierdzi treść oferty; nie wynika to z analizy kodu.

Nie proponuję agregatu, transakcji ani kolejnych kontekstów dla pojedynczej, niezapisywanej wyceny.
