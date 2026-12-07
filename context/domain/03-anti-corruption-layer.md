---
title: Granica zależności w Pracowni WWW
created: 2026-12-07
type: refactor-plan
---

# Czy potrzebny jest Anti-Corruption Layer?

**Werdykt: obecnie nie.** Kod produkcyjny używa API WordPressa do ustawień, bloku i typu wpisu (`wordpress/pracownia-wycena/pracownia-wycena.php:14-27,68-121,152-168`). `editor.js:1-11` rejestruje blok, a `view.js:1-51` korzysta z danych HTML i standardowego `Intl.NumberFormat`. Nie ma w kodzie produkcyjnym zewnętrznego SDK wyceny, którego typy przechodzą przez PHP, JS i kontrakt publiczny. `package.json` zawiera Playwright wyłącznie w `devDependencies`.

WordPress jest platformą projektu, a nie opcjonalnym silnikiem cen, który planujemy wymieniać. Wprowadzanie portu i adaptera tylko po to, by ukryć `register_block_type()` lub Settings API, zwiększyłoby liczbę plików bez sprawdzalnej korzyści. `wp_*` pozostaje na granicy wtyczki PHP; do przeglądarki trafiają proste pola `data-*` (`pracownia-wycena.php:130-135`, `view.js:9-15`).

## Warunek ponownej analizy

Jeśli pojawi się zewnętrzny silnik wycen lub CRM, sprawdzić, czy jego typy i importy wychodzą poza adapter. Wtedy port może przyjmować nasze pojęcia: liczba podstron, parametry pakietu, wynik orientacyjny. Kryterium gotowości: wyszukanie nazwy SDK zwraca jedynie pliki adaptera, a test głównego przepływu nadal przechodzi.

**Obecny plan:** zero zmian w kodzie, zero nowych zależności. Ten wynik dokumentuje sprawdzenie granicy, zamiast wymyślać przeciek.
