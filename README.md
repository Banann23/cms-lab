
# BanaNet — MP1

## 1. Opis firmy

BanaNet to fikcyjny lokalny operator telekomunikacyjny,
oferujący dostęp do internetu światłowodowego dla
klientów indywidualnych oraz przedsiębiorstw.

### Oferta
- Internet światłowodowy dla domu.
- Internet dla przedsiębiorstw.
- Instalacja i konfiguracja urządzeń sieciowych.
- Wsparcie techniczne.

### Cel witryny

Prezentacja usług operatora, informowanie klientów
o aktualnościach oraz ułatwienie kontaktu z firmą.

## 2. Persony

### Persona 1 — Michał, 28 lat

- Typ klienta: indywidualny.
- Cel: znalezienie szybkiego internetu do domu.
- Problem: niestabilne połączenie u obecnego operatora.
- Urządzenie: smartfon.
- Oczekiwana akcja (CTA): sprawdzenie dostępności
  internetu pod swoim adresem.

### Persona 2 — Katarzyna, 39 lat

- Typ klienta: przedsiębiorca.
- Cel: zapewnienie stabilnego internetu w biurze.
- Problem: awarie połączenia utrudniają pracę firmy.
- Urządzenie: laptop.
- Oczekiwana akcja (CTA): wysłanie zapytania ofertowego.

## 3. Mapa witryny

BanaNet
├── Strona główna
├── Internet dla domu
├── Oferta dla firm
├── O nas
├── Aktualności
├── Kontakt
└── Polityka prywatności

## 4. Uzasadnienie wyboru CMS

Według danych W3Techs z grudnia 2026 roku WordPress
posiada 57,2% udziału w rynku CMS, co zapewnia dostęp
do rozbudowanego ekosystemu motywów i wtyczek.

W przeciwieństwie do Wix i Shopify, WordPress umożliwia
samodzielne utrzymywanie witryny na infrastrukturze
operatora bez uzależnienia od konkretnej platformy SaaS.

W porównaniu z Drupalem jest prostszy w konfiguracji
i zarządzaniu treścią niewielkiej strony firmowej.

Źródło:
https://w3techs.com/technologies/overview/content_management

## 5. Środowisko techniczne

- WordPress Playground
- GitHub Codespaces
- Docker Compose
- WordPress
- PHP 8.3
- MariaDB 11
- Motyw Twenty Twenty-Five
- Contact Form 7

## 6. Użycie AI

Narzędzie: ChatGPT.

AI wykorzystano do:
- konsultacji technicznych,
- przygotowania konfiguracji Blueprint i Docker Compose,
- opracowania demonstracyjnych treści witryny,
- przygotowania wzorca PHP i stylów CSS,
- analizy wyników audytów dostępności,
- opracowania dokumentacji projektu.

Autor samodzielnie uruchomił środowiska, skonfigurował
WordPress, edytował bloki, weryfikował kod, poprawiał
wygląd witryny i przeprowadzał testy.

Informacja o zastosowaniu AI została umieszczona
w stopce witryny.

## 7. Realizacja MP1

### L1 – Środowiska CMS
- WordPress Playground.
- GitHub Codespaces i Docker Compose.
- Konfiguracja Blueprint.
- Persony i mapa witryny.

### L2 – Struktura i bloki
- Siedem podstron oraz trzy wpisy aktualności.
- Nawigacja i stopka.
- Edytor blokowy Gutenberg.
- Własny wzorzec BanaNet Hero CTA.
- Implementacja wzorca w PHP.
- Wireframe witryny.

### L3 – CSS i dostępność
- Globalny design system i własny CSS.
- Responsywny układ strony.
- Formularz kontaktowy Contact Form 7.
- Widoczny fokus i skip link.
- Obsługa prefers-reduced-motion i forced-colors.
- Audyty Lighthouse i WAVE.
- Polityka prywatności i dokumentacja licencji.

## 8. Decyzje projektowe

Witryna wykorzystuje minimalistyczną, technologiczną
stylistykę opartą na granatowej i niebieskiej palecie.

Zastosowano wspólne komponenty hero, kart usług i
pakietów internetowych. Font Manrope jest dostarczany
lokalnie przez motyw Twenty Twenty-Five.

Warstwa wizualna wykorzystuje globalne zmienne CSS,
płynną typografię oraz media queries.

## 9. Wyniki dostępności

| Narzędzie | Strona główna | Kontakt |
|---|---:|---:|
| Lighthouse Accessibility | 100/100 | 100/100 |
| WAVE Errors | 0 | 0 |
| WAVE Contrast Errors | 0 | 0 |
| WAVE AIM Score | 9,9/10 | 9,8/10 |

Szczegóły poprawek, pozostałe ostrzeżenia oraz
ograniczenia testów opisano w raporcie dostępności.

## 10. Uruchomienie

```bash
cp .env.example .env
```

Uzupełnij lokalne dane konfiguracyjne w pliku `.env`.

```bash
docker compose up -d
docker compose ps
```

WordPress jest dostępny na przekierowanym porcie 8080.

Szczegółowa instrukcja instalacji motywu,
importowania treści i konfiguracji znajduje się
w [instrukcji odtworzenia](docs/ODTWORZENIE.md).

## 11. Dokumentacja

- [Wireframe L2](docs/bananet-wireframe-l2.pdf)
- [Raport dostępności L3](docs/bananet-raport-dostepnosci-l3.pdf)
- [Licencje i źródła](docs/LICENCJE.md)
- [Instrukcja odtworzenia](docs/ODTWORZENIE.md)
- [Globalny CSS](docs/bananet.css)
- [Wzorzec PHP](patterns/hero-cta.php)
- [Eksport treści WordPress](exports/bananet.xml)
- [Eksport motywu](exports/twentytwentyfive.zip)
- [Zrzuty ekranu](screenshots/)

## 12. Charakter projektu

BanaNet jest fikcyjnym operatorem telekomunikacyjnym.
Witryna powstała wyłącznie w celach edukacyjnych.

Usługi, ceny i opinie mają charakter demonstracyjny.
Formularz kontaktowy nie wysyła rzeczywistych wiadomości.