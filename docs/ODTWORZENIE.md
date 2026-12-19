# BanaNet – uruchomienie i odtworzenie projektu

## 1. Środowisko Docker Compose

W katalogu repozytorium (np. w terminalu GitHub Codespaces):

```bash
cp .env.example .env
```

Uzupełnij lokalnie wartości w pliku .env, korzystając z nazw zmiennych w .env.example. Nie publikuj pliku .env ani rzeczywistych danych logowania.

```bash
docker compose up -d
docker compose ps
```

Otwórz przekierowany port 8080 i przejdź przez instalację WordPressa, jeżeli środowisko jest nowe. Utwórz własne konto administratora. Panel administracyjny jest dostępny pod ścieżką /wp-admin/.

## 2. Motyw i zawartość

1. W panelu **Wtyczki → Dodaj wtyczkę** zainstaluj i włącz Contact Form 7.
2. Przejdź do **Wygląd → Motywy → Dodaj nowy → Wyślij motyw** i wgraj plik `exports/twentytwentyfive.zip`. Jeśli motyw Twenty Twenty-Five już istnieje, wybierz zastąpienie go wersją z archiwum i aktywuj go. Archiwum zawiera modyfikacje szablonów, stopki, nagłówka i stylów (w tym CSS w theme.json).
3. Przejdź do **Narzędzia → Import → WordPress**, zainstaluj importer, jeśli potrzebny, i zaimportuj `exports/bananet.xml`. Przypisz zawartość do lokalnego użytkownika.
4. W **Ustawienia → Bezpośrednie odnośniki** wybierz „Nazwa wpisu”.
5. W **Ustawienia → Czytanie** ustaw statyczną stronę główną „Strona główna” oraz stronę wpisów „Aktualności”.
6. Ustaw nazwę witryny „BanaNet” i opis „Internet bez kompromisów.” w ustawieniach ogólnych. Wybierz zaimportowaną stronę Polityka prywatności w ustawieniach prywatności.
7. Zweryfikuj szablony strony głównej i dwóch ofert „Strona bez tytułu” (H1 znajduje się w hero).

### Nawigacja i wzorce

Eksport motywu zachowuje odwołanie do menu przez identyfikator WordPressa. Po imporcie identyfikatory mogą być inne. W edytorze nagłówka sprawdź i wybierz właściwe menu. Jego kolejność: Strona główna, Internet dla domu, Oferta dla firm, O nas, Aktualności, Kontakt. Stopka prowadzi do Kontaktu i Polityki prywatności.

Wzorzec Gutenberg Hero CTA wykorzystano w projekcie. Plik `patterns/hero-cta.php` dokumentuje implementację PHP. Jeżeli chcesz go zarejestrować w motywie, umieść go w katalogu patterns aktywnego motywu; nie jest to konieczne do wyświetlenia już zaimportowanej treści.

### Formularz kontaktowy

Sprawdź, czy formularz został odtworzony i czy podstrona Kontakt odwołuje się do jego aktualnego ID. W razie potrzeby wybierz formularz ponownie w bloku Contact Form 7. Jeśli importer nie odtworzył formularza, utwórz go z następującą treścią:

```text
<label> Imię i nazwisko (wymagane)
  [text* your-name autocomplete:name]
</label>

<label> E-mail (wymagany)
  [email* your-email autocomplete:email]
</label>

<label> Wiadomość (wymagana)
  [textarea* your-message]
</label>

<p>Zapoznaj się z <a href="/polityka-prywatnosci/">polityką prywatności</a>.</p>

[acceptance zgoda-rodo]
Potwierdzam zapoznanie się z polityką prywatności (wymagane).
[/acceptance]

[submit "Wyślij wiadomość"]
```

W dodatkowych ustawieniach formularza:

```text
skip_mail: on
acceptance_as_validation: on
do_not_store: true
```

Formularz jest demonstracyjny. Używaj fikcyjnych danych i sprawdź, czy wysyłka wiadomości jest wyłączona.

## 3. Weryfikacja

- Sprawdź siedem stron, trzy wpisy aktualności, nawigację, stopkę, CTA, politykę prywatności i formularz.
- Sprawdź mobilny układ przy 375 px oraz desktopowy przy 1280 px.
- Raport dostępności i screenshoty dokumentują przebadany stan oryginalnej instancji.
- `bananet.css` to wyodrębniona kopia globalnego CSS z eksportowanego theme.json. Nie trzeba wklejać jej drugi raz, jeśli motyw poprawnie zaimportował style.

Eksport XML i ZIP nie są pełną kopią bazy danych. Nie zawierają wszystkich ustawień środowiska, dlatego powyższe czynności odtwarzają również konfigurację zapisaną wcześniej w WordPressie. Nie wykonywano niezależnego importu w świeżej instancji podczas przygotowania tej instrukcji; wymagane jest sprawdzenie rezultatów.
