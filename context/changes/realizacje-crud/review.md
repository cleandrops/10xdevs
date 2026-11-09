# R-01 — Realizacje (CRUD)

## Zakres

W istniejącej wtyczce dodano typ treści `prw_realizacja`. WordPress obsługuje uprawnienia, tworzenie, odczyt, edycję, wersje i kosz. Gutenberg służy do edycji treści. Motyw pokazuje trzy najnowsze opublikowane realizacje, pusty stan oraz pojedynczą realizację. Linki menu ze strony szczegółów prowadzą teraz do odpowiednich sekcji strony głównej.

Nie dodano tabel, osobnego API ani danych klientów. Odnośniki typu `?prw_realizacja=slug` działają bez zmiany ustawień bezpośrednich odnośników.

## Próba na lokalnym ClearWP

1. Utworzono i opublikowano wpis `TEST — Realizacja CRUD` w Gutenbergu.
2. Na stronie głównej pojawiła się karta i działał link do pojedynczej realizacji.
3. Zmieniono tytuł na `TEST — Realizacja po edycji`; strona pokazała nowy tytuł.
4. Wpis przeniesiono do kosza. Lista w panelu pokazała `All (0), Trash (1)`, a strona wróciła do pustego stanu.
5. Sprawdzono działanie linków menu na stronie pojedynczej realizacji.

`bash scripts/check-syntax.sh` przeszedł. Testowy wpis pozostał w koszu lokalnego WordPressa, skąd można go przywrócić; nie ma go na stronie publicznej. Nie wdrożono tej zmiany na produkcję. Weryfikacja dotyczyła jednej realizacji i nie obejmowała obrazów ani większej listy.
