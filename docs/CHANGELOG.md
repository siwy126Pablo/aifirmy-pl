# 📅 Changelog — aifirmy.pl

> Tygodniowy dziennik postępów. Przydatny do postów LinkedIn, retrospektyw i motywacji.
> Format: co zrobiłem / co odkryłem / co zmieniam.

---

## [Nierozpoczęty] — czerwiec 2026

### Zrobione
- ✅ Zarejestrowana domena aifirmy.pl (Cyberfolks)
- ✅ Hosting aktywny
- ✅ Koncepcja produktu i architektura udokumentowane
- ✅ Repo do założenia na GitHubie

### Odkrycia
- Nisza do sprecyzowania — szeroki "katalog AI" to za dużo konkurencji
- Astro jako frontend — lepszy dla SEO niż Next.js przy tym typie produktu

### Następny krok
- Analiza 3–5 konkurentów
- Założenie repo na GitHubie
- Wybór konkretnej niszy

---

## [v0.1] — 2026-06-04 (tydzień 1)

### Zrobione
- ✅ Zainicjowana struktura repozytorium (`frontend/`, `backend/`, `nifi-flows/`, `db/migrations/`, `docs/`)
- ✅ Zainstalowany Tailwind CSS v4 z pluginem `@tailwindcss/vite` (Astro 6)
- ✅ `astro.config.mjs` — dodany plugin Tailwind i `site: 'https://aifirmy.pl'`
- ✅ `src/layouts/Layout.astro` — boilerplate HTML, meta SEO, Open Graph, Twitter Card, canonical URL, named slot `head`
- ✅ `src/components/CompanyCard.astro` — karta firmy z nazwą, opisem, kategorią, tagiem cenowym, linkami
- ✅ `src/data/companies.ts` — wspólne źródło danych (interface `Company`, 3 wpisy, helper `getCompanyBySlug`)
- ✅ `src/pages/index.astro` — strona główna: hero, grid 3 kart firm
- ✅ `src/pages/narzedzia/[slug].astro` — strona detalu firmy, `getStaticPaths`, schema.org `SoftwareApplication`
- ✅ `.env.example` z wymaganymi zmiennymi środowiskowymi

### Odkrycia / problemy
- Tailwind v4 nie wymaga `tailwind.config.js` — tylko `@import "tailwindcss"` w CSS i plugin Vite
- Schema.org w Astro wymaga `<Fragment slot="head">` z `set:html` zamiast zwykłego `<script>`
- Dane firm na razie hardcoded w `src/data/companies.ts` — gotowe do podmiany na fetch z PostgreSQL

### Następny tydzień
- Strona `/kategoria/[slug]` — lista firm per kategoria
- Podłączenie PostgreSQL i zamiana hardcoded danych na zapytania do bazy
- Decyzja ADR-005: Node.js vs Python dla backend API

---

## [v0.1] — 2026-06-04 (tydzień 1)

### Zrobione
- ✅ Zainicjowana struktura repozytorium (`frontend/`, `backend/`, `nifi-flows/`, `db/migrations/`, `docs/`)
- ✅ Zainstalowany Tailwind CSS v4 z pluginem `@tailwindcss/vite` (Astro 6)
- ✅ `astro.config.mjs` — dodany plugin Tailwind i `site: 'https://aifirmy.pl'`
- ✅ `src/layouts/Layout.astro` — boilerplate HTML, meta SEO, Open Graph, Twitter Card, canonical URL, named slot `head`
- ✅ `src/components/CompanyCard.astro` — karta firmy z nazwą, opisem, kategorią, tagiem cenowym, linkami
- ✅ `src/data/companies.ts` — wspólne źródło danych (interface `Company`, 3 wpisy, helper `getCompanyBySlug`)
- ✅ `src/pages/index.astro` — strona główna: hero, grid 3 kart firm
- ✅ `src/pages/narzedzia/[slug].astro` — strona detalu firmy, `getStaticPaths`, schema.org `SoftwareApplication`
- ✅ `.env.example` z wymaganymi zmiennymi środowiskowymi
- ✅ Claude Code w VS Code połączony z kontem Pro
- ✅ CLAUDE.md jako pamięć projektu dla Claude Code

### Odkrycia / problemy
- Tailwind v4 nie wymaga `tailwind.config.js` — tylko `@import "tailwindcss"` w CSS i plugin Vite
- Astro v6 + Tailwind v4: instalacja wymaga `--template minimal --no-git --no-install` (bug z Node.js v24)
- PowerShell na Windows wymaga `Set-ExecutionPolicy RemoteSigned` przed npm
- Schema.org w Astro wymaga `<Fragment slot="head">` z `set:html` zamiast zwykłego `<script>`
- Stary projekt AIFIRMY (Next.js + FastAPI + MSSQL) porzucony — zaczynamy od zera z właściwym stackiem
- Dane firm na razie hardcoded w `src/data/companies.ts` — gotowe do podmiany na fetch z PostgreSQL

### Następny tydzień
- Baza danych PostgreSQL na Supabase
- 6 tabel, seed danych
- Keep-alive GitHub Actions

---

## [v0.2] — 2026-06-04 (tydzień 2)

### Zrobione (region: eu-central-1, Frankfurt)
- ✅ 6 tabel: `tools`, `categories`, `tags`, `tool_tags`, `premium_listings`, `scrape_queue`
- ✅ Indeksy, trigger `updated_at`, full-text search GIN po polsku
- ✅ Seed: 9 kategorii, 10 tagów, 3 zatwierdzone wpisy (Make, n8n, Rossum)
- ✅ Keep-alive: GitHub Actions cron w repo `aifirmy-ping` (ping co 5 dni)
- ✅ Panel admina: Supabase Studio (Table Editor)

### Odkrycia / problemy
- Cyberfolks (cyber_IN_unlimited) ma tylko MariaDB — niekompatybilna z schematem (brak JSONB, text[], GIN)
- Supabase darmowy plan pauzuje projekty po tygodniu nieaktywności — rozwiązane cron pingiem
- UptimeRobot i Freshping niedostępne bez płatności / deprecated → GitHub Actions jako alternatywa

### Zmieniam podejście do
- Baza: MariaDB na Cyberfolks → PostgreSQL na Supabase (ADR-007)
- Panel admin: Directus/custom → Supabase Studio (ADR-006)

### Następny tydzień
- NiFi flow: SplitJson + drugi InvokeHTTP dla szczegółów itemów
- Integracja OpenAI API do generowania opisów PL
- Mapowanie pól na tabelę `scrape_queue`
- Cron o 2:00 w nocy

---

## [v0.3] — 2026-06-04 (tydzień 3)

### Zrobione
- ✅ Apache NiFi 2.9.0 zainstalowany lokalnie na Windows (Java 25)
- ✅ JDBC driver PostgreSQL wgrany do `C:\nifi\lib`
- ✅ DBCPConnectionPool połączony z Supabase (Session Pooler, port 5432)
- ✅ Pełny pipeline end-to-end: `GenerateFlowFile → InvokeHTTP (HN topstories) → SplitJson → InvokeHTTP (item details) → InvokeHTTP (OpenAI GPT-4o) → PutDatabaseRecord (scrape_queue)`
- ✅ Cron scheduler: codziennie o 2:00 w nocy
- ✅ Flow wyeksportowany do `/nifi-flows/` w repo

### Odkrycia / problemy
- Product Hunt blokuje requesty (403 Cloudflare) — zamieniono na Hacker News API
- Supabase Direct Connection wymaga IPv6 — użyć Session Pooler zamiast Direct
- DBCPConnectionPool wymaga user w formacie `postgres.[project-id]` dla Supabase poolera
- `EvaluateJsonPath` nie obsługuje tablic → tagi zostają w `ai_response` jako JSONB
- `scraped_at` (timestamptz) usunięty z INSERT — Supabase wypełnia automatycznie
- Cudzysłowy i `\n` psujące JSON do OpenAI → uproszczony prompt

### Zmieniam podejście do
- Źródło danych: Product Hunt → Hacker News API (ADR-008)
- NiFi: Oracle Cloud → lokalnie Windows na czas developmentu (ADR-008)

### Następny tydzień
- Frontend Astro: strona `/kategoria/[slug]`, podłączenie Supabase
- Deploy na Cyberfolks
- Konfiguracja Cloudflare

---

## [v0.4] — 2026-06-09 (tydzień 5.5 — poprawki przed T6)

### Zrobione
- ✅ Slugify naprawiony — zachowuje wszystkie litery ASCII, usuwa tylko znaki specjalne i prefiks "Show HN:"
- ✅ Prompt OpenAI zwraca pole `name` (krótka nazwa produktu, max 30–50 znaków, bez prefiksów)
- ✅ Usunięte śmieciowe wpisy z HN (Inbox-beam, Lathe, KVarN, Build a Basic AI Agent, Verbatim RAG Model)
- ✅ Trigger `promote_scrape_to_tools()` mapuje `category` → `category_id` (lookup po nazwie)
- ✅ `pricing_model` klasyfikowany automatycznie przez OpenAI (free/freemium/paid/open_source)
- ✅ Soft delete w panelu admina — przycisk "Usuń" w `scrape_queue` i `tools`, PATCH status=rejected, bez reload
- ✅ Filtr HN w NiFi (RouteOnAttribute) — blokuje GitHub, blogi, newsy (reuters, cnbc, bbc, medium, substack)
- ✅ Odmiana "2 wpisów" na stronie kategorii (helper pluralize)
- ✅ OG image `og-default.png` (1200×630px, granat + indigo)
- ✅ Runbook moderacji zaktualizowany (nowa ścieżka projektu, kolumny `name`/`ai_pricing_model`, soft delete w adminie)

### Odkrycia / problemy
- Connection pool w NiFi InvokeHTTP cache'uje stare połączenie po zmianie configu — trzeba Stop → 30s → Start
- Migracja pełnego źródła HN → BetaList RSS (zadanie 7b) odłożona na później — zrealizowana docelowo jako dodatkowe równoległe źródło, nie zamiennik (patrz v0.6/v0.7)

### Następny tydzień
- Start T6: Google Analytics, Search Console, Stripe checkout

---

## [v0.7] — 2026-07-08 (tydzień 7)

### Zrobione
- ✅ Migracja `db/migrations/001_affiliate_links.sql` — tabela `affiliate_links` (program partnerski per narzędzie, `active` toggle, `disclosure_text`)
- ✅ Panel admina `admin/affiliate.php` — lista (JOIN z `tools`), dodawanie, edycja, toggle aktywności bez przeładowania strony (PATCH przez Supabase REST z JS)
- ✅ Link nawigacyjny w `admin/index.php` do panelu linków afiliacyjnych
- ✅ Frontend: `narzedzia/[slug].astro` używa `affiliate_url` zamiast `website_url` gdy istnieje aktywny link, z dyskretnym tekstem ujawnienia pod CTA

### Odkrycia / problemy
- `db/migrations/001_initial.sql` wspomniana w CLAUDE.md nigdy nie trafiła do repo — schemat `tools` powstał bezpośrednio w Supabase Studio, więc trigger `updated_at` nie miał udokumentowanej nazwy funkcji. Nowy trigger (`set_updated_at`) zdefiniowany z `CREATE OR REPLACE`, żeby nie kolidować z ewentualną funkcją o innej nazwie w bazie.
- Pierwszy realny przypadek testowy do dodania ręcznie: ClickUp przez PartnerStack (cookie 180 dni, Tier 2 Polska, $10/signup)

### Następny tydzień
- Dodać ręcznie pierwszy wpis ClickUp/PartnerStack przez panel i zweryfikować end-to-end na produkcji
- Strona `/kategoria/[slug]`, deploy na Cyberfolks, konfiguracja Cloudflare

---

## [v0.8] — 2026-07-15 (dokończenie linków afiliacyjnych)

### Zrobione
- ✅ Aplikacja ClickUp/PartnerStack **zaakceptowana tego samego dnia** — komisja zaktualizowana: flat fee per country (geo-based), nowe aktywacje włącznie z darmowymi planami, cookie 180 dni, last touch attribution
- ✅ Rzeczywisty link afiliacyjny aktywny: `https://try.web.clickup.com/x86tvl83r5tw`, wpisany do `admin/affiliate.php` dla "Brain² by ClickUp"
- ✅ Naprawiona luka: strona główna i strony kategorii (`CompanyCard.astro`) linkowały bezpośrednio na `website_url`, pomijając affiliate link — rozszerzono logikę z `[slug].astro` na komponent karty (commit `6515c3f`). Karta pokazuje ⓘ tooltip z disclosure, CTA używa `affiliateUrl ?? url`
- ✅ Zweryfikowane przez `npm run build` — strona główna i kategoria "Zarządzanie projektami" poprawnie linkują na link afiliacyjny
- ✅ Zweryfikowane na żywo na produkcji — zrzut ekranu potwierdza kartę "Brain² by ClickUp" z linkiem "Strona →" i ikonką ⓘ

### Zmieniam podejście do
- Temat affiliate links (ADR-009) uznany za **zamknięty**. Jedyne co zostało poza zakresem Claude: podpięcie wypłat Stripe/PayPal w PartnerStack — ręczne zadanie Pabla

### Następny krok
- Dokumentacja: ADR-009 dopisane do `DECISIONS.md`, `ARCHITECTURE.md`, Tydzień 7 w `CLAUDE.md`

---

## [v0.9] — 2026-07-17 (sesja moderacyjna — problem jakości pipeline'u)

### Zrobione
- ✅ Weryfikacja kolejnej partii wpisów z `scrape_queue` — zastosowane spójne kryteria oceny: realny, identyfikowalny produkt vs. artykuł/news/benchmark; realna przydatność B2B dla polskich firm; poprawne przypisanie kategorii

### Odkrycia / problemy
- **Potwierdzony powracający wzorzec halucynacji:** OpenAI generuje wiarygodnie brzmiące opisy i nazwy produktów dla postów HN, które w rzeczywistości nie są produktami (eseje, benchmarki, prace akademickie) — w tym nieistniejące nazwy modeli (np. "GPT-5.5-Cyber", "GPT-5.6 Sol", "GPT-5.6 Sol Ultra" pojawiające się wielokrotnie)
- Show HN / Launch HN z identyfikatorem batcha YC pozostają najbardziej wiarygodnym sygnałem prawdziwego produktu
- Problem nie został rozwiązany przez dodanie BetaList/Product Hunt jako równoległych źródeł (Tydzień 6) — te źródła zmniejszają udział złych wpisów z HN, ale nie eliminują halucynacji przy samym HN

### Zmieniam podejście do
- TODO dopisane do runbooka moderacji: potrzebne dodatkowe źródło danych o wyższym stosunku sygnału do szumu niż HN, lub zaostrzenie filtrów przed krokiem OpenAI

### Następny krok
- Ocena dodatkowych źródeł o wysokim SNR (kandydaci do rozważenia w kolejnej sesji planistycznej)
- Odświeżenie `STATUS.md` i `CHANGELOG.md` o Tydzień 7 i ustalenia z tej sesji (ta aktualizacja)

---

## [v0.10] — 2026-09-08 (redesign karty katalogowej i strony detalu)

### Zrobione
- ✅ `693bf92` — redesign `CompanyCard.astro`: kolorowy pill AI Act (`aiActRiskColors`, pomijany gdy null), pill kategorii, warunkowy badge "Hosting UE", neutralny badge `pricing_model` (w tym `open_source`), opis `line-clamp-3`, nowa hierarchia CTA (dominujący przycisk → `/narzedzia/[slug]/`, drugorzędny link zewnętrzny z tooltipem ⓘ disclosure)
- ✅ `f53c90c` — poprawka wyrównania: `line-clamp-4`, kontener "Najlepsze dla" z zarezerwowaną wysokością (`min-h-4`) niezależnie od tego czy `best_for_pl` jest puste — karty w tym samym rzędzie grid przestały się różnić wysokością
- ✅ `1b7e7f5` — `line-clamp-4` → `line-clamp-6` (decyzja po weryfikacji na żywo — więcej widocznego tekstu)
- ✅ `b3e4c41` — redesign hero + nowy sidebar "W skrócie" na `[slug].astro`: import współdzielonego `aiActRiskColors`/`pricingLabels` z `category-colors.ts` (wcześniej: dwa niezależne, sprzeczne mappingi na tej stronie + trzecia kopia w `CompanyCard`), większy CTA, pill kategorii z trailing slash
- ✅ `f9f5e53` — cofnięcie disclosure afiliacyjnego na stronie detalu z tooltipa (hover) z powrotem na zawsze widoczny tekst pod CTA — tooltip niewidoczny na dotyku, strona detalu ma miejsce na widoczny tekst (karta katalogowa zostaje przy tooltipie, tam to uzasadnione ciasnotą)

### Odkrycia / problemy
- **Audyt spójności ujawnił, że `[slug].astro` nigdy nie było w zakresie redesignu karty** — miało dwa własne, sprzeczne mappingi kolorów AI Act (żaden nie używał PL etykiet, jeden w ogóle bez kolorowania wg ryzyka) i osobny, kolorowy badge `pricing_model` wizualnie konkurujący z sygnałem ryzyka — dokładnie to, czego świadomie unikaliśmy przy redesignie karty
- Tooltip disclosure (hover/`title`) nie działa na urządzeniach dotykowych — realne ryzyko przy stronie z większym ruchem niż karta; karta zostaje przy tooltipie (uzasadnione ciasnotą), strona detalu wraca do widocznego tekstu
- Refaktor przy okazji: `aiActRiskColors` zyskał `shortLabel` (sam poziom, bez prefiksu "AI Act:") do użytku w sidebarze; `pricingLabels`/`PricingModel` wydzielone z lokalnej kopii w `CompanyCard.astro` do `category-colors.ts` — jedno źródło prawdy dla obu plików

### Zmieniam podejście do
- Disclosure afiliacyjny: różne wzorce świadomie w dwóch miejscach — tooltip ⓘ na karcie (ciasnota), widoczny tekst na stronie detalu (jest miejsce, większy ruch, dotyk)

### Następny krok (otwarte na start kolejnej sesji)
- **Do zweryfikowania w kodzie (niepotwierdzone, tylko z wizualnego zrzutu produkcji):**
  1. "Kategoria" w sidebarze "W skrócie" wygląda kolorowo na produkcji — spec zakładał zwykły neutralny tekst (kolor już jest w pillu w hero, sidebar miał być neutralnym podsumowaniem)
  2. Layout CTA + "Strona producenta ↗" przy braku aktywnego affiliate linku (np. Decawork) — na zrzucie wygląda jakby siedziały w jednej linii zamiast być spięte pionowo; może to tylko kompresja zrzutu, wymaga potwierdzenia w kodzie/DOM
- **Prompt B (zaplanowany, nie zaczęty):** pasek "Zgodność i dane" (RODO/DPA jako tile'e), usunięcie starego dolnego paska trust-badges z surowym `AI Act: minimal` (obecnie duplikuje nowy pill w sidebarze, kontrast teraz bardziej rażący niż przed redesignem hero), powiększenie "Podobne narzędzia" (obecnie małe/ciasne, reużycie stylu `CompanyCard`)

## [v0.11] — 2026-09-09 (dokończenie strony detalu + krytyczny bug deployu)

### Zrobione
- ✅ `7825cba` — pasek "Zgodność i dane" (RODO/DPA/Interfejs PL jako neutralne tile'e) na `[slug].astro`, usunięcie zdublowanego surowego badge `AI Act: {enum}` z starego paska trust-badges (potwierdzone grep-em w całym `frontend/src` — zero wystąpień)
- ✅ `452e947` — powiększenie kart "Podobne narzędzia": zapytanie rozszerzone o realny join `categories(name_pl)`, lżejsza karta wizualnie spójna z `CompanyCard` bez zmyślonych badge'y dla danych, których zapytanie nie pobiera
- ✅ `2b6497c` — usunięcie zdublowanego linku "Strona producenta" w hero `[slug].astro` — prowadził do tego samego adresu co główny przycisk CTA (błąd projektowy odkryty podczas przeglądu, nie w oryginalnym planie Prompt A)
- ✅ Ręczne czyszczenie 40 osieroconych stron narzędzi na serwerze (`rm -rf` przez SSH, backup w `~/backup-orphaned-20260909/`), zweryfikowane 200→404 przez Chrome
- ✅ `d62e41c` — naprawa `deploy.yml`: nowy krok czyszczący (`Clean up orphaned narzedzia pages`) usuwający z serwera katalogi `narzedzia/{slug}/`, które zniknęły z buildu — manifest slugów wgrywany poza webroot, porównanie przez `grep -qxF`, zabezpieczenie przed pustym/wadliwym manifestem (próg min. 10 linii), `set -euo pipefail`, `rm -rf --`. Zweryfikowane na żywym deployu (run #152, zielony) bez regresji na 10 sprawdzonych żywych i 10 usuniętych narzędziach.

- ✅ `f3ee5e2` — naprawa panelu admina: zakładka "Narzędzia" renderowała tylko pierwsze 100 z 277 zatwierdzonych narzędzi (zaszyty `&limit=100`, zero paginacji, zero sygnalizacji obcięcia). Dodana paginacja (`?tab=tools&page=N`, `offset` obok `limit`), stabilny tie-breaker sortowania (`order=created_at.desc,id.asc`) żeby granice stron nie duplikowały/pomijały wierszy przy remisach `created_at`. Zweryfikowane na żywo: 100+100+77=277, brak duplikatów/dziur na obu granicach stron.

### Odkrycia / problemy
- **Krytyczny bug w `deploy.yml`:** `appleboy/scp-action` używa zwykłego SCP — nadpisuje pliki, nigdy nie usuwa tych, które zniknęły z `dist/`. Każde narzędzie, które kiedykolwiek zmieniło status z `approved`, zostaje jako żywa, publicznie dostępna strona na serwerze na zawsze, niezależnie od tego czy zmiana statusu była słuszna czy przez pomyłkę.
- **Skala:** 40 z 41 narzędzi ze statusem `!= approved` w `tools` miało wciąż żywą stronę (200) na produkcji — w tym halucynacje z pipeline'u z lipca (Siri AI, Apple Core AI Framework, OpenAI, kilkanaście surowych tytułów "Show HN: ...").
- **SEO bez szkód:** Google Search Console (Inspekcja URL) potwierdza dla sprawdzonych przypadków (`openai`, `siri-ai`) — "Adres URL jest Google nieznany". Nigdy nie odkryte, bo sitemapa jest budowana z tego samego zapytania co strony — nic do zgłoszenia w Search Console.
- Diagnostyka: `cf-cache-status: DYNAMIC` wykluczył Cloudflare jako przyczynę; świeży pełny rebuild w GitHub Actions nic nie zmienił (bo build nigdy nie generuje pliku dla strony poza `getStaticPaths()` — SCP nie ma czego wgrać).

- **Osobne odkrycie, nie związane z bugiem deployu:** przy okazji sprawdzania czemu "Yolo" (Ultralytics YOLO26, status `rejected` z masowego odrzucenia 18.07) nie pojawia się w panelu do edycji, wyszedł drugi, niezależny bug — limit 100 wierszy bez paginacji, dotykający 177 zatwierdzonych narzędzi. Sama nieobecność "Yolo" w zakładce "Narzędzia" to osobna sprawa (zakładka filtruje wyłącznie `status=approved`, nie pokazuje odrzuconych) — świadomie zostawiona bez zmian, brak obecnie potrzeby przeglądu/przywracania odrzuconych narzędzi z poziomu UI.

### Zmieniam podejście do
- Naprawa `deploy.yml` (dodanie mirror/`--delete`) świadomie odłożona na osobną sesję — zmiana z realnym ryzykiem (możliwość usunięcia czegoś poza zasięgiem, np. `private_html/config/` z sekretami), nie robić pod presją czasu na koniec długiej sesji.
- Naprawa `deploy.yml` jednak zrobiona tego samego dnia (nie odłożona) — diagnoza okazała się kompletna i jednoznaczna, ryzyko dobrze zrozumiane (współdzielony `target` między krokami SCP frontend/admin), więc zdecydowaliśmy się dokończyć zamiast czekać na kolejną sesję.

### Następny krok (priorytet #1 na start następnej sesji)
Naprawa `deploy.yml` — mirror/`--delete` dla `public_html/narzedzia/` i innych katalogów z `astro build`, z dokładną weryfikacją że nie obejmuje `private_html/config/` (sekrety) ani kroku `admin/` (osobne SCP). Rozważyć dry-run przed pierwszym żywym uruchomieniem. Backup `~/backup-orphaned-20260909/` na serwerze do skasowania po potwierdzeniu że nic z niego nie jest potrzebne.


## [v0.12] — 2026-09-10 (Faza 2: filtrowanie katalogu przez Pagefind)

### Zrobione
- ✅ `a03a685` + poprawka premium — fundament: naprawiony ukryty bug (`index.astro` renderował WSZYSTKIE ~277 narzędzi mimo nagłówka "Najnowsze wpisy", brak `.limit()` → 514 KB), przy okazji naprawiony bug liczników kategorii, poprawka zapewniająca że aktywne premium zawsze widoczne w całości, zainstalowany `astro-pagefind`, strony narzędzi otagowane `data-pagefind-body/meta/filter`
- ✅ Prompt B — nowa strona `/narzedzia/` (wzorzec kolekcja→zasób obok `/narzedzia/{slug}/`): domyślny pełny SSR (CompanyCard, dla crawlerów/bez JS), pigułki filtrów jako prawdziwe linki do `/kategoria/{slug}/` (fallback bez JS), z JS: `pagefind.search(null, {filters})`, próg 60 wyników + "Pokaż więcej", link w nawigacji + CTA na stronie głównej

### Odkrycia / problemy
- **Decyzja architektoniczna, nie oczywista od razu:** spośród 4 podejść (linki / toggle w JS / żywe zapytania Supabase / Pagefind) wybrano Pagefind Wariant B2 — jedyne godzące SEO, płynność i skalowanie do 1000+ bez kosztu żywego backendu/RLS
- Strona główna: 514 KB → 35 KB
- Zweryfikowane w pełni na żywej produkcji przez przeglądarkę (nie tylko lokalnie): filtrowanie bez przeładowania, próg 60/"Pokaż więcej", fallback bez JS strukturalnie potwierdzony

### Następny krok
- Kolejne wymiary filtrowania w UI (cennik, AI Act) — dane już otagowane, brakuje UI
- Narastanie plików `dist/pagefind/` przy kolejnych buildach — ten sam typ problemu co bug `deploy.yml` z 09.09, do obserwacji

---

## [v0.13] — 2026-09-13 (panel logowania błędów)

### Zrobione
- ✅ Tabela `activity_log` (Supabase) — RLS append-only, wspólna dla `verify_tool.php` i planowanego scrapera
- ✅ `verify_tool.php` — helper `verify_log_activity()`, logowanie `error` (wyjątki) i `warning` (martwe URL-e: curl-level i HTTP≥400, osobne konteksty)
- ✅ `admin/logs.php` — nowy panel: filtr source/level, paginacja, kolorystyka pill spójna z `category-colors.ts`

### Odkrycia / problemy
- Pierwszy test dymny (podmiana `website_url` na martwy adres) nie wygenerował wpisu w logach — okazało się, że fetch strony z kodem HTTP ≥400 kończy się kontrolowanym early-return (JSON błędu), nie wyjątkiem `\Throwable`. Nowy log w głównym catch bloku nigdy nie miał szans się odpalić tą ścieżką — trzeba było dopisać osobne logowanie `warning` bezpośrednio przy obu early-return blokach (curl error i HTTP≥400)
- Nauka: przy dodawaniu logowania do istniejącego kodu z wieloma ścieżkami błędów, nie zakładać, że wszystkie błędy przechodzą przez jeden centralny catch — zweryfikować to na produkcji przed uznaniem zadania za zamknięte

### Następny krok
- Pilot scrapera YC-OSS jako alternatywa dla NiFi (PHP + GitHub Actions scheduled workflow) — activity_log gotowe do przyjęcia logów ze scrapera (source='scraper:yc_ai_pilot', run_id do wykorzystania)

---

## [v0.14] — 2026-09-13/15 (sesja UX — audyt katalogu)

### Zrobione
- ✅ Hero strony głównej z wyróżnikiem RODO/AI Act/UE (`a032d72`, `1f90b02`) — wcześniej tylko na `/premium`
- ✅ Migracja `002_tri_state_compliance_fields.sql` — `rodo_compliant`/`dpa_available`/`eu_data_hosting` nullable (NULL = nie zweryfikowano); trigger `promote_scrape_to_tools()`, panel admina (tri-state select) i frontend (kafelki + FAQ) zaktualizowane
- ✅ "🔍 Znalezione sygnały" w modalu weryfikacji — dosłowne cytaty ze strony o RODO/DPA/hostingu UE, bez oceny, zapis nadal ręczny (`79243aa`)
- ✅ Badge AI Act "minimalny" wyciszony do szarego (`1945ddd`)
- ✅ Wyszukiwanie tekstowe na `/narzedzia/` — debounce + `pagefind.search()` z filtrem kategorii, naprawiony bug empty-state (`2976272`)
- ✅ Formularz "Dodaj wpis" przyjmuje `price_from_pln` (`664c416`)
- ✅ 19.09: font Inter self-hosted (`5c68209`), nowe kolory kategorii Zarządzanie projektami i Cyberbezpieczeństwo AI (`c93f7f0`)

### Odkrycia / problemy
- `price_from_pln` wypełnione dla 0,9% wpisów (3/329), wszystkie z jednorazowej partii z tygodnia 1 — deklarowany wyróżnik "ceny w PLN" nie miał pokrycia w danych
- Zasada "rodo_compliant manual-only" pozostaje w mocy — "Znalezione sygnały" to evidence (cytat), nie ocena; wyjątek udokumentowany w `CLAUDE.md`
- Pagefind zlewa `false`/`null` w meta `rodo:`/`eu_hosting:` — do naprawy razem z filtrem po statusie zgodności

### Zmieniam podejście do
- Pozycjonowanie: "RODO + AI Act + PLN" → **"RODO + AI Act"** (PLN jako bonus) w `CLAUDE.md`/`ARCHITECTURE.md`/`SEO.md`; UI cen odłożone do wyższego fill rate

### Następny krok
- Otwarte, niski priorytet: duplikacja homepage/`/narzedzia/`, badge "Najpopularniejszy" na `/premium` (usunięcie zlecone, wykonanie niepotwierdzone — na 20.09 wciąż w kodzie), "Podobne narzędzia" tylko wg kategorii

---

## [v0.15] — 2026-09-15 (refaktoryzacja panelu admina — zakładka "Narzędzia")

### Zrobione
- ✅ Wyszukiwanie po nazwie + filtr kategorii + sortowalne nagłówki (`tools_tab_url()` współdzielone z paginacją) (`f7b26dd`)
- ✅ Modal edycji `#edit-modal` — wszystkie pola jednym PATCH przez wspólny `patchTool()`, zastępuje 3 zduplikowane funkcje `save*` (`cc1a12c`)
- ✅ Mini-formularze zastąpione read-only badge'ami (`785306f`): 6→0 pól formularza, 9→3 przyciski/wiersz, −36% rozmiaru szablonu wiersza

### Odkrycia / problemy
- Problemem nie był rozmiar ani paginacja, tylko gęstość interakcji (6 zawsze widocznych mini-formularzy, ~20 elementów DOM na wiersz)

### Następny krok
- Modal edycji rozszerzany w sesji Content o kolejne pola (v0.16)

---

## [v0.16] — 2026-09-13/19 (sesja Content/Copywriting — audyt jakości języka)

### Zrobione
- ✅ `CONTENT-GUIDE.md` — źródło prawdy dla tonu i jakości copy (`c7cbb1f`)
- ✅ `verify_tool.php` — reguły jakości języka w prompcie (diakrytyki, gramatyka, długość, ton, 3. osoba, bez etykiet pól) (`4fed1fe`, `6dd180c`); reguły 5–7 (bez podwójnego "Dla:", 3. osoba, bez etykiet) zweryfikowane na ~20 żywych przypadkach, zero nawrotów
- ✅ Audyt ~245/300 wpisów: ~61 jednoznacznych błędów (Wzorzec A "Dla: Dla..." ×35, mieszanie osób ×12, gramatyka ×7, diakrytyki ×4 + pojedyncze) i ~55 wpisów w stylu Wzorca B
- ✅ Masowa regeneracja ~50 wpisów przez panel: ~20 przyjętych w całości, ~15 częściowo, ~8 odrzuconych
- ✅ 4 wpisy usunięte jako martwe/rebrandowane: Legora, Tokenless (→ Touchy), Hotjar (→ Contentsquare), PilotCite (→ AEO Mantis)
- ✅ RODO/DPA/hosting UE zebrane dla ~35 narzędzi przez web search
- ✅ Modal "Edytuj": ręczna edycja `description_pl`/`best_for_pl` (`fb571b0`), `pricing_model` (`398c151`), `name` (`793ef84`); `name` z `maxlength="30"` (limit czysto UI-owy — brak CHECK constraint w bazie), nazwa w wierszu tabeli synchronizowana po zapisie

### Odkrycia / problemy
- Regeneracja AI systematycznie gubi polski kontekst rynkowy z ręcznych wpisów (Rossum — KSeF; Surfer SEO, Woodpecker.co — polskie firmy z Wrocławia; potwierdzone też na Exact Online, Typeform, UiPath). Surfer SEO potwierdzony w KRS, Woodpecker.co notowany na GPW (WPR) — żaden opis w bazie tego nie wspomina, ręczne dopisanie do rozważenia
- Możliwa halucynacja modelu "Qwen3.8-27B" w yolo-auto-api, możliwy duplikat rows-ai/rows — do sprawdzenia

### Zmieniam podejście do
- Wzorzec B (~55 wpisów w stylu 1-zdaniowym, konwencja z sierpnia) potraktowany jako decyzja stylistyczna, nie bug — odłożony jako "Faza 4 audytu contentu"

### Następny krok
- Decyzja stylistyczna ws. Wzorca B (niska pilność)

---

## [v0.17] — 2026-09-16/19 (audyt `website_url` całego katalogu)

### Zrobione
- ✅ Skrypt PHP (`scraper/url_audit.php`) + workflow (`cc5fd5f`; workflow `url-audit-oneshot.yml` przekształcony 20.09 na cykliczny `url-audit.yml` — co kwartał + ręcznie; katalog rośnie, potrzebny stały nadzór nad URL-ami, nie tylko jednorazowy): 283 sprawdzone, 43 oflagowane (~15%)
- ✅ 7 przypadków doprowadzonych do końca: 3 usunięte (Drift → 1mind/Salesloft, Causal → Lucanet/xP&A, Understudy → Orchestra.ai), 1 naprawiony (Brainware: Kofax → Hyland, `website_url` → `hyland.com/en/solutions/products/brainware-intelligent-capture`), 1 fałszywy alarm (MailBroom)
- ✅ Łącznie w audycie contentu (13–19.09) usunięto 7 produktów (Legora, Tokenless, Hotjar, PilotCite, Drift, Causal, Understudy); stan bazy 20.09: 284 zatwierdzone

### Odkrycia / problemy
- ~15% `website_url` w katalogu oflagowane. Wśród przypadków doprowadzonych do końca: produkty przejęte/rebrandowane i błędne przypisanie do innej firmy (Brainware); pozostałe ~37 to głównie HTTP 403 (blokady botów, nie martwe strony) i legalne konsolidacje domen (np. Notion, Freshworks, Segment/Twilio, Zendesk/Klaus)

### Następny krok
- Pozostałe ~37 oflagowanych URL-i (niska pilność), Amorphic Labs (nazwa firmy vs. produkt — sprawdzić, czy powinno być "AgentMuxer"), decyzja ws. opisu Brainware (poprawny co do firmy, ale bez polskiego kontekstu z oryginału)

---

## [v0.18] — 2026-09-19 (growth — pierwszy post LinkedIn)

### Zrobione
- ✅ Post 1 LinkedIn (RODO/AI Act) opublikowany 19.09.2026 — pierwszy krok Fazy 1 po sesji strategicznej z 13.09

### Następny krok
- Post 2 LinkedIn (draft w Notion) i start cold outreachu — wciąż nierozpoczęte

---

## [v0.19] — 2026-09-21 (kill-switch sprzedaży Premium + znalezisko http→https)

### Zrobione
- ✅ **G0 — kill-switch publicznego zakupu Featured** (`admin/checkout.php` +
  `frontend/src/pages/premium.astro`, flaga `SALES_ENABLED = false` w obu plikach):
  do czasu wyjaśnienia z księgowym warunku 60 miesięcy dla działalności
  nierejestrowanej (`DECISIONS.md` ADR-010) sprzedaż pakietów Premium jest
  wstrzymana. `checkout.php` odrzuca każde żądanie (redirect na
  `/premium/?error=sales_paused`) zanim dotknie Stripe SDK; `premium.astro`
  wyłącza przyciski "Kup teraz" i pokazuje neutralny baner z zaproszeniem do
  bezpłatnego programu pilotażowego. `webhook.php` nietknięty.
- ✅ ADR-010 zaktualizowane: wcześniejsza JDG (zawieszona 31.01.2022, zamknięta
  11.12.2023) najprawdopodobniej wyklucza kwalifikację jako działalność
  nierejestrowana do 1.02.2027 — status zmieniony na "do pisemnego potwierdzenia
  z księgowym", dopisane konsekwencje robocze (wypłaty PartnerStack wstrzymane,
  tripwire na pierwszą realną prowizję affiliate).

### Odkrycia / problemy
- 🐛 **`http://aifirmy.pl` nie przekierowuje 301 na `https://`** — serwuje pełną
  treść strony bezpośrednio pod http (200 OK, brak nagłówka `Location`),
  potwierdzone zarówno na stronie narzędzia (`/narzedzia/lempire-lemlist-ekosystem/`)
  jak i na stronie głównej, więc problem jest site-wide, nie per-URL. Canonical
  tag jest poprawny (`https://aifirmy.pl/.../`), ale — tak jak przy wcześniejszym
  buggu www→apex (sierpień 2026) — canonical nie zastępuje twardego 301.
  **✅ Naprawione 21.09.2026 po stronie Cloudflare** — włączone "Always Use HTTPS";
  weryfikacja `curl`: `http://` zwraca 301 na `https://`.

### Następny krok
- Po deployu G0: zweryfikować na żywo, że `/premium` pokazuje wyłączone przyciski
  i że bezpośredni POST na `/admin/checkout.php` faktycznie redirectuje zamiast
  tworzyć sesję Stripe

---

## [v0.20] — 2026-09-23 (`has_pl_ui`/`has_pl_support` jako pola 3-stanowe)

### Zrobione
- ✅ **Migracja SQL** (ręcznie, Supabase): `has_pl_ui`/`has_pl_support` z
  `DEFAULT false` na `DEFAULT NULL` (= nie zweryfikowano) + backfill 339 wierszy
  `false`→`NULL`. Kolumny były już nullable, więc bez `DROP NOT NULL`
- ✅ **Kod** (`7536c82`): kafelek "Interfejs PL" na stronie narzędzia używa
  `triStatePill()` tak jak RODO/DPA/hosting UE; w panelu admina oba pola
  ("Interfejs PL", "Wsparcie PL") w formularzu "Dodaj wpis", modalu edycji i
  jako kolumny z plakietkami w tabeli "Narzędzia". Przy okazji `colspan` wiersza
  evidence 9→11 i komentarze "trzy"→"pięć" pól 3-stanowych

### Odkrycia / problemy
- Oba pola miały ten sam fałszywy negatyw co RODO/DPA/EU przed 14.09 (frontend
  pokazywał "✗ Nie" zamiast "nie sprawdzono"), ale zostały pominięte w tamtej
  migracji. Teraz jest 5 pól 3-stanowych obsługiwanych jednym mechanizmem

### Następny krok
- `has_pl_support` jest edytowalne, ale nigdzie niewyświetlane na froncie.
  Decyzja UI odłożona (Backlog w `STATUS.md`)

---

## [v0.21] — 2026-09-30 (growth — start cold outreachu)

### Zrobione
- ✅ **Cold outreach ruszył (po 23.09)** — wysłane min. 3 wiadomości (Fabraix,
  OneCli, erinys); przygotowane kolejne 6 z wybranych 9 firm. Zamyka status
  "nierozpoczęte" z [v0.18]

### Następny krok
- Wysłać pozostałe 6 przygotowanych wiadomości
- Odnotowywać odpowiedzi/feedback w tabeli "Trend aktywności growth" w `STATUS.md`
- Post 2 LinkedIn — wciąż tylko draft w Notion

---

## [v0.21a] — 2026-10-04 (przegląd pól RODO/DPA/hosting UE ze stanem „Nie")

> Wpis uzupełniony 11.10 na podstawie Notion.

### Zrobione
- ✅ **Przegląd 16 narzędzi z `rodo_compliant=false`:** 9 → RODO tak / DPA dostępna
  (Apollo.io, Clearbit, Zapier AI, Looker Studio, Perplexity, Grammarly, Otter.ai,
  Paradox AI, LegalSifter); 4 → wszystko niezweryfikowane (Grain, LegalZoom AI,
  Speechify, Runway ML); Elfsight (DPA niedostępna wg producenta) i Elite (dane
  tylko w USA wg producenta), reszta niezweryfikowana; Alkera zostaje RODO nie
  (sama deklaruje GDPR „pending")
- ✅ **Przegląd `dpa_available=false` / `eu_data_hosting=false` (7 wpisów):**
  5 potwierdzonych bez zmian; Linear hosting → Tak (region UE przy tworzeniu
  workspace), Typeform hosting → niezweryfikowane, DPA → dostępna
- ✅ Clearbit: opis, cena (paid) i „Dla" poprawione (dziś Breeze Intelligence
  w HubSpot)
- ✅ FAQ dla stanu `false`: „dostawca deklaruje" zamiast „zweryfikowano
  niezgodność" + reguła w `CONTENT-GUIDE.md` (`227a176`)

### Decyzje
- Elite zostaje w katalogu — informacja „dane tylko w USA" to dokładnie to, co
  katalog ma pokazywać

### Lekcja
- Hosting „Nie" sprawdzać na stronie bezpieczeństwa producenta, nie w starej
  polityce prywatności ani opracowaniach stron trzecich

---

## [v0.22] — 2026-10-08 (growth: Post 2 + outreach runda 2)

### Zrobione
- ✅ **Post 2 LinkedIn opublikowany** (5 narzędzi: n8n, Make, Rossum, Surfer SEO,
  Woodpecker) z komentarzem z linkiem do aifirmy.pl. Grafika v2 poprawiła linię
  Make na "Region danych w UE · DPA w warunkach usługi" (v1: nieaktualne "DPA w
  planach płatnych")
- ✅ **Cold outreach, runda 2** — 3 maile (Vespper, hiloop, Traceforce). Runda 1
  (9 firm, do 03.10) bez zmian
- ✅ **Pierwsza odpowiedź: Vespper** (tego samego dnia) — deklaracja hostingu UE
  i RODO, bez dokumentu. Wysłana prośba o link/dokument; pola w katalogu bez zmian

### Odkrycia / problemy
- Przy wyborze celów outreachu usunięte 3 wpisy: Comply.ai (domena na sprzedaż),
  PrevailComply (w rzeczywistości płatna lista płac dla podwykonawców robót
  publicznych w USA), Florin (broker ubezpieczeń biznesowych, nie "ubezpieczyciel
  z algorytmami"). Małe wpisy z potoku ("Platforma AI do X") bywają zmyślone lub
  błędnie opisane
- Traceforce i hiloop mają błędne kategorie (jeszcze niepoprawione)
- `dpa_available=true` przy Vespper nie ma publicznego źródła

### Następny krok
- Follow-upy do Fabraix, OneCLI, Erinys, Billow AI Labs
- Po odpowiedzi Vespper z dokumentem: ustawić pola RODO/hosting/DPA w panelu
- Przegląd małych wpisów przed kolejną rundą outreachu (Backlog w `STATUS.md`)

---

## [v0.23] — 2026-10-09 (poprawa wpisów Traceforce i hiloop, follow-upy outreachu)

### Zrobione
- ✅ Traceforce: kategoria → Cyberbezpieczeństwo AI, cennik → Płatne
  (trial ≠ freemium), opis i "Dla" przepisane wg CONTENT-GUIDE.md
- ✅ hiloop: kategoria → Automatyzacja procesów (tymczasowo), cennik → Płatne,
  opis bez żargonu ("autoresearch" opisane jako efekt), "Dla" przepisane
- ✅ Zmiany wprowadzone w panelu admina, deploy przez workflow_dispatch
- ✅ Follow-upy do Fabraix, OneCLI, Erinys, Billow AI Labs wysłane — ostatnia
  wiadomość do tych firm, bez dalszych ponowień

### Odkrycia / problemy
- Oba wpisy z potoku miały błędny pricing_model "Freemium" (domyślna wartość
  z triggera/AI), mimo braku stałego planu darmowego
- Luka w taksonomii: brak kategorii dla infrastruktury ML / narzędzi
  deweloperskich AI (hiloop, prawdopodobnie też Rystic i Otis)

### Następny krok
- Decyzja ws. nowej kategorii (Backlog w STATUS.md)
- Przegląd małych wpisów z potoku przed kolejną rundą outreachu
- Brak odpowiedzi od tej czwórki → zamknąć jako "bez odpowiedzi" w rejestrze
  wysyłek, bez kolejnych prób

---

## [v0.24] — 2026-10-10 (zmiana kierunku: ADR-011)

### Zrobione
- ✅ Ocena Fazy 1 growth: Post 2 (45 wyświetleń, 0 reakcji), Post 1 (112 wyświetleń, 4 reakcje), outreach 12 firm + 4 follow-upy, 1 odpowiedź (Vespper), 0 feedbacku od użytkowników
- ✅ ADR-011 (`08ddb37`): główny czas → katalog + tanie SEO; LinkedIn nie jest kanałem growth; outreach minimalny (weryfikacja danych + backlinki); blokada developmentu z 13.09 zakończona; punkt kontrolny ~25.01.2027 — 100 kliknięć GSC / 28 dni
- ✅ CLAUDE.md (`097bcb7`), STATUS.md + SEO.md (`851000d`) zaktualizowane wg ADR-011

### Następny krok
- Naprawa promptu pipeline'u (`scraper/lib/openai.php`, brak polskich znaków) przed dalszym przyrostem wpisów
- Świeży pomiar GSC (ostatni wpis w tabeli ruchu: 19.09)

---

## [v0.25] — 2026-10-11 (sesja SEO: title stron narzędzi, pomiar GSC, IndexNow, diagnoza spadku wyświetleń)

### Zrobione
- ✅ **Nowy `<title>` stron narzędzi** (`ea3f331`): wzorzec
  `"{Nazwa} — RODO, DPA, AI Act | aifirmy.pl"`; jeśli wynik przekracza 60 znaków,
  sufiks `" | aifirmy.pl"` jest pomijany. Na 309 zatwierdzonych narzędzi pełny
  wzorzec ma 307 stron, skrócony 2, żadna nie przekracza 60 znaków. "RODO, DPA,
  AI Act" to etykieta tematu, nie ocena zgodności. `og:title` i `twitter:title`
  dostają ten sam tekst. W `Layout.astro` nowy opcjonalny prop `titleOverride`;
  pozostałe strony (główna, `/narzedzia/`, kategorie) i meta description bez zmian
- ✅ **Pomiar GSC** (okno 28 dni: 11.09–08.10): 8 kliknięć, 477 wyświetleń
  (poprzedni pomiar, okno do 19.09: 11 kliknięć, 1 751 wyświetleń)
- ✅ **Przegląd IndexNow, etap 1** — plik klucza w `frontend/public/` dodany
  05.10 (`5038e44`). Stan Bing: 63 strony zaindeksowane, 41 wykluczone,
  10 cytowań w AI Performance
- ✅ **IndexNow, etap 2a** (`cf343af`, `deploy.yml`): przy każdym deployu
  porównanie sitemapy z produkcji (sprzed deployu) z sitemapą z nowego builda;
  dodane i usunięte URL-e idą POST-em do `www.bing.com/indexnow`. Nowy input
  `submit_all` w `workflow_dispatch` (zgłasza wszystkie URL-e z sitemapy). Oba
  kroki mają `continue-on-error`, więc IndexNow nie wywraca deployu; gdy sitemapy
  z produkcji nie da się pobrać, diff jest pomijany i nic nie jest zgłaszane.
  Weryfikacja: push + Run workflow (`submit_all=false`) → oba "brak zmian,
  pomijam". Prawdziwy POST jeszcze nie wykonany

### Odkrycia / problemy
- **Spadek wyświetleń w Google** — początek 15–16.09, stopniowy do 22.09. Liczba
  stron z wyświetleniami spadła z 125 do 36 (8–21.09 vs 25.09–8.10); utracone
  strony były na pozycjach 13–57
- **Brak przyczyny technicznej**: inspekcja URL, sitemapa i przekierowania 301 OK
- Zmiana HTTPS (21.09) i spam update Google (24.09) nastąpiły po początku spadku,
  więc nie są jego przyczyną
- GSC → Indeksowanie: "Strona zawiera przekierowanie" 106, 404: 40
- Podejrzenie buga `slugify()` — fałszywy alarm (diagnoza 11.10 w Supabase SQL Editor): funkcja poprawnie obsługuje wielkie litery i polskie znaki, jedyna niezgodność nazwa↔slug wśród `approved` to świadomy legacy slug `brainware-kofax` („Brainware (Hyland)"), a `uild-a-asic-gent-from-cratch-ools` to odrzucony wpis sprzed naprawy z v0.4 (09.06.2026), więc jego 404 w GSC jest poprawne

### Następny krok
- Obserwować w GSC efekt nowego title (kliknięcia/wyświetlenia w oknie 28 dni)
- Punkt kontrolny ADR-011 bez zmian (~25.01.2027, 100 kliknięć / 28 dni)
- IndexNow: sprawdzić pierwsze realne zgłoszenie (log/adnotacja kroku w Actions
  po dodaniu lub usunięciu narzędzia); etap 2b (zmiany treści bez zmiany URL)
  do decyzji po kilku dniach

---

## [v0.26] — 2026-10-16 (weryfikacja IndexNow etap 2a)

### Zrobione
- ✅ **IndexNow 2a zweryfikowane:** adnotacje kroku w Actions zgodne 1:1 z listą
  zgłoszonych URL-i w Bing WMT — #269 (13.10) 1 URL, #270 (14.10) 3, #272 (15.10)
  2 (`papaya`, `agent-relay`), #275 (16.10) 1 (`plyxl`), wszystkie HTTP 200;
  deploye bez nowych narzędzi → "brak zmian, pomijam". Pierwsze realne
  zgłoszenie: 13.10
- ✅ **Stan Bing:** 89 stron zaindeksowanych (11.10: 63), 31 wykluczonych (41),
  3 ostrzeżenia

- ✅ **IndexNow etap 2b — decyzja: nie robimy.** Zmiany treści bez zmiany URL
  nie są zgłaszane automatycznie; po większej partii poprawek deploy z
  `submit_all`. Wariant z `<lastmod>` w sitemapie do rozważenia, gdy będzie
  potrzebny dla Google

### Odkrycia / problemy
- Adnotacje Actions: `ubuntu-latest` → Ubuntu 26 od 19.10.2026; `checkout@v4`
  i `setup-node@v4` (Node 20) wymuszane na Node 24 — na razie tylko ostrzeżenia

### Następny krok
- Sprawdzić pierwsze przebiegi deploy + 4 scraperów + url-audit po 19.10

---

## [v0.27] — 2026-10-20 (jakość potoku scrapera — wyjątek ADR-011: data quality)

### Zrobione
- ✅ **Summary z feedu jako kontekst OpenAI dla BetaList/PH** (`7786443`):
  `enqueue_candidate()` przekazuje `raw_desc` zamiast `''`; HN bez zmian
  ("brak"). Powód: 19.10 4/9 opisów „Platforma AI do X” zmyślonych z samej nazwy
- ✅ **BetaList — `source_url` = domena produktu** (`8d0f460`): rozwiązanie
  `…/startups/slug/visit` (302) bez pobierania strony produktu, obcięte query i
  `#`. Dedup po obu adresach (adres katalogu zostaje w `raw_json.listing_url`,
  historyczne wiersze go mają). Błąd → stary adres + warning, licznik
  `url_unresolved`. Trigger `promote_scrape_to_tools()` bez zmian
- ✅ **Reguły odrzucania** (`9744d62`): hardware/IoT, robotyka, uzbrojenie →
  `is_real_product=false`; prefiks `Show/Launch/Ask HN:` obcinany w PHP;
  kategoria spoza listy 10 (po normalizacji wielkości liter i ogonków) →
  `ai_rejected` + `error_msg` (bez zgadywania synonimów — trigger wstawiłby
  narzędzie bez kategorii)
- ✅ **Test na żywo (workflow_dispatch 20.10, 20:44):** BetaList — fetched 25,
  filtered 22, duplicates 2, inserted 1, errors 0, url_unresolved 0; Product
  Hunt — fetched 50, filtered 50, errors 0. Nowy wpis ChatGPT Bulk Delete:
  link `chatgptbulkdelete.net` (zgodny z przekierowaniem), opis zgodny z feedem

### Odkrycia / problemy
- 2 duplikaty BetaList to wpisy z porannego przebiegu zapisane z adresem
  betalist.com — dedup po obu adresach działa na realnych danych
- Product Hunt: summary w feedzie to tylko tagline (+ „Discussion | Link”), więc
  kontekst jest krótki; ścieżka PH nie miała dziś kandydatów
- Product Hunt ma tę samą lukę `website_url` (realny adres za `/r/p/ID`) — nie
  ruszane
- `yc_oss.php` nie ma nowych sprawdzeń (osobna kopia logiki)
- Zakładka „Odrzucone przez AI” nie pokazuje `error_msg`

### Następny krok
- Sprawdzić 2–3 kolejne wpisy BetaList/PH po nocnych przebiegach (opis vs feed,
  domena)

---

## [v0.28] — 2026-10-26 (RLS, etap 1 z 4: categories, tags, tool_tags)

### Zrobione
- ✅ **Migracja `004_rls_stage1_dictionaries.sql`** (`adf9e25`): `ENABLE ROW LEVEL
  SECURITY` na `categories`, `tags`, `tool_tags`; publiczny SELECT dla `anon` i
  `authenticated`, brak jakichkolwiek polityk zapisu. `REVOKE ALL` + `GRANT SELECT`
  zamyka też `TRUNCATE`, którego RLS nie obejmuje (przed zmianą `anon` miał pełne
  uprawnienia, łącznie z `DELETE` i `TRUNCATE`)
- ✅ **Dostęp w kodzie (grep na `f4a3d7e`):** tylko odczyt kluczem anon — build Astro
  (4 strony, embedy `categories(...)`, `tool_tags(tags(...))`), panel
  (`index.php`, `verify_tool.php`) i trigger `promote_scrape_to_tools()`, który czyta
  `categories` z uprawnieniami wywołującego (panel → anon). Zapisów do tych trzech
  tabel nie ma nigdzie (strona, panel, scraper, webhook), więc polityk zapisu nie ma
- ✅ **Próba przed zastosowaniem** (transakcja wycofana, rola `anon`): odczyty
  10 / 10 / 0 wierszy, join `tools`→`categories` 332 (zgodnie z `approved`),
  12 prób zapisu (INSERT/UPDATE/DELETE/TRUNCATE × 3 tabele) odrzuconych `42501`,
  ścieżka „Zatwierdź” (trigger) daje to samo `category_id` przed i po migracji
- ✅ **Advisors:** `rls_disabled_in_public` 7 → 4 ERROR (zostały `tools`,
  `premium_listings`, `affiliate_links`, `scrape_queue`); 3× WARN
  `function_search_path_mutable` bez zmian (etap 4)
- ✅ **Deploy** (push `adf9e25`, build na bazie z RLS): sukces; krok IndexNow „brak
  zmian, pomijam” = sitemapa z nowego builda identyczna z produkcyjną sprzed
  deployu (żaden URL nie zniknął)
- ✅ **Smoke test:** strona główna (10 kafli kategorii, suma 332 = `approved` w
  bazie), `/kategoria/automatyzacja/`, `/narzedzia/deepl/` (kategoria, „Podobne
  narzędzia”); scraper `workflow_dispatch` — BetaList: fetched 25, filtered 22,
  inserted 2, duplicates 1, errors 0; YC-OSS: fetched 1054, in_window 78,
  duplicates 77, errors 0

### Odkrycia / problemy
- Panel nie ma żadnej obsługi tagów, a `tool_tags` ma 0 wierszy — „edycja tagów”
  nie istnieje, a na stronie narzędzia chipy tagów się nie renderują (brak danych);
  ścieżka `tool_tags(tags(...))` sprawdzona tylko jako embed w buildzie
- Test panelu w przeglądarce wymaga logowania hasłem — nie wykonany przez Claude;
  odczyty panelu do `categories` sprawdzone jako rola `anon` w bazie
- Odstępstwo od konwencji z `CLAUDE.md` („SQL ręcznie przez Pablo”): migracja
  zastosowana z sesji Claude Code na wyraźne polecenie zadania, plik w repo jest
  identyczny z tym, co poszło do bazy
- Sandbox Claude Code nie ma dostępu do `supabase.co` ani `aifirmy.pl` z powłoki;
  test przez PostgREST zastąpiły: próba jako rola `anon` w SQL oraz build w Actions
- Test scrapera dodał do kolejki 2 wpisy (BetaList: Alenta AI, The AI Agent Company)
  — do zwykłej moderacji

### Następny krok
- Ręczny test panelu przez Pabla (zakładka Narzędzia: lista, filtr kategorii, modal
  edycji → lista kategorii; Dodaj wpis → lista kategorii) — bez zapisywania zmian
- Etap 2: przygotowanie zapisujących (klucz `service_role`, zapisy panelu z JS na
  serwer, usunięcie klucza z HTML panelu) — bez zmian w bazie; dopiero potem etapy 3–4

---

## [v0.29] — 2026-10-27 (RLS, etap 2 z 4: zapisy panelu przez serwer, grunt pod etap 3)

### Zrobione
- ✅ **`admin/supabase.php`** (`a20c900`): wspólna warstwa REST dla panelu. Klucz
  serwerowy `SUPABASE_SERVICE_ROLE_KEY` czytany z `private_html/config/db.php`,
  **fallback na anon**, dopóki stałej nie ma (kod i klucz wdrażane osobno). Zapisy
  (`sb_patch/sb_post/sb_delete`) rzucają błąd przy HTTP ≥ 400 **i przy 0 zmienionych
  wierszy** — tak zachowuje się PostgREST po włączeniu RLS bez polityki (200 + `[]`),
  wcześniej helpery panelu ignorowały odpowiedź
- ✅ **`admin/api.php`**: jedyna droga zapisu z przeglądarki — sesja admina + token
  CSRF (`X-CSRF-Token`) + whitelista operacji (`tool_update`, `soft_delete`,
  `affiliate_active`) i pól z walidacją typów. Zastąpił 4 bezpośrednie `fetch` do
  Supabase (Usuń w Kolejce i w Narzędziach, edycja narzędzia, zapis „Weryfikacji AI”,
  przełącznik linku afiliacyjnego). `ai_verified_at` ustawia serwer
- ✅ **Klucz zniknął z HTML-a:** blok `<script>` stał poza sprawdzeniem sesji, więc
  klucz anon był na stronie logowania (`index.php`, `affiliate.php`). Teraz w HTML
  nie ma klucza ani adresu REST, także dla niezalogowanego
- ✅ `index.php`, `affiliate.php`, `verify_tool.php` na wspólnych helperach; błąd zapisu
  wraca do panelu jako czerwony komunikat (`?err=`), błąd odczytu jako baner; baner
  informacyjny, gdy panel działa jeszcze na anon
- ✅ **Grunt pod etap 3:** `webhook.php` (Stripe) i scraper (`scraper/lib/supabase.php`
  → `sb_key()` + `SUPABASE_SERVICE_ROLE_KEY` w `env:` 5 workflowów) biorą klucz
  serwerowy, gdy jest ustawiony, inaczej anon. Logika i prompty scrapera bez zmian
- ✅ **Testy:** lokalnie na mocku Supabase 58/58 (autoryzacja, CSRF, whitelista,
  0 wierszy → błąd, odmowa → błąd, klucz w ruchu do bazy, fallback) + test JS ze
  stubem `fetch`. Produkcja po deployu (run 40573752754, sukces): strona logowania
  bez `eyJ…`/`supabase.co`/`apikey`, `api.php` bez sesji 401, `supabase.php` 404,
  strona główna, lista narzędzi, kategoria i strona narzędzia 200. Scrapery
  (`workflow_dispatch`): BetaList fetched 25, filtered 24, inserted 1, errors 0;
  YC-OSS in_window 71, duplicates 70, errors 0
- ✅ Advisors przed i po bez zmian: `rls_disabled_in_public` 4× ERROR (RLS na
  `tools`, `premium_listings`, `affiliate_links`, `scrape_queue` celowo jeszcze
  wyłączone), `function_search_path_mutable` 3× WARN

### Odkrycia / problemy
- Nie zweryfikowane na produkcji: panel po zalogowaniu (Zatwierdź / Odrzuć /
  Dodaj wpis / edycja / Usuń / Weryfikacja AI / linki afiliacyjne) — wymaga hasła;
  webhook Stripe (tylko `php -l` i fallback, bez żywego zdarzenia)
- Zapisy z JS idą teraz przez Cloudflare (`/admin/api.php`), a nie wprost do
  `supabase.co` — reguły WAF mogą zablokować treść opisu; pierwszy zapis z panelu
  to sprawdzi
- Formularze POST panelu (Zatwierdź/Odrzuć/Dodaj wpis) nadal bez tokenu CSRF —
  istniejący dług, poza zakresem tego etapu
- Klucz `service_role` jeszcze nie dodany (krok ręczny): panel pokazuje baner
  „działa na kluczu anon”, scraper i webhook też jadą na fallbacku
- Test scrapera dodał do kolejki 1 wpis BetaList (The Launch Directory) — do moderacji

### Następny krok
- Pablo: klucz `service_role` do `db.php` i do sekretu GitHub
  `SUPABASE_SERVICE_ROLE_KEY`, potem test panelu (baner anon znika); dopiero po
  zielonym teście etap 3 — `scrape_queue` pierwsza, jako próba w transakcji
  wycofanej z rolą `anon`

---

## [v0.30] — 2026-10-28 (RLS, etap 3 z 4: scrape_queue, affiliate_links, premium_listings)

### Zrobione
- ✅ **Klucze z etapu 2 działają** (stan z 27.10 wieczorem, sprawdzony w logach
  Supabase `edge_logs`): zapytania z hostingu (panel) i z GitHub Actions (scrapery)
  idą rolą `service_role`; edycje `tools` z panelu zwróciły 200. Stąd zielone światło
  na etap 3
- ✅ **Kto korzysta z tabel** (grep po kodzie + logi Supabase z doby: żadnych
  zapytań `anon` na ścieżki tych tabel; embedy z buildu siedzą w zapytaniu o `tools`,
  więc ustalone z kodu): `scrape_queue` — scraper (GET dedup + POST), panel
  (GET/PATCH/DELETE), trigger `trg_promote_to_tools`; `affiliate_links` — panel
  (`affiliate.php`, `api.php`) + odczyt `anon` w buildzie (embed w zapytaniu o
  `tools`); `premium_listings` — `webhook.php` (INSERT/PATCH) + odczyt `anon` w buildzie
  (embed w `tools`, `lib/premium.ts`)
- ✅ **Migracja `005_rls_stage3a_scrape_queue.sql`**: RLS bez polityk + `REVOKE ALL`
  dla `anon`/`authenticated`. Kolejkę czytają i zapisują wyłącznie `service_role`
  i `postgres` (oba `BYPASSRLS`). Skutek dla `anon`: HTTP 401 „permission denied”,
  nie pusty wynik
- ✅ **Migracja `006_rls_stage3b_affiliate_links.sql`**: `anon` czyta tylko aktywne
  linki (`USING (active)`) i tylko 4 kolumny (`tool_id`, `affiliate_url`,
  `disclosure_text`, `active`) — `commission_note` i `program_name` nie są już
  publiczne; brak polityk zapisu
- ✅ **Migracja `007_rls_stage3c_premium_listings.sql`**: `anon` czyta tylko
  niewygasłe wiersze (`USING (ends_at > now())`) i 4 kolumny (`id`, `tool_id`, `plan`,
  `ends_at`) — `payment_id` (id subskrypcji Stripe), `price_pln`, `paid_at` nie są
  już publiczne; brak polityk zapisu
- ✅ **Próby przed zastosowaniem** (blok `DO` wycofywany wyjątkiem, role `anon` i
  `service_role`, dla `scrape_queue` także `authenticated`): każda migracja osobno — wszystkie zapisy
  (INSERT/UPDATE/DELETE/TRUNCATE) i odczyt zablokowanych kolumn odrzucone dla `anon`;
  `service_role` czyta, wstawia, zmienia i usuwa. `scrape_queue`: wpis testowy
  `ai_done` → `published` jako `service_role` daje +1 wiersz w `tools` i ustawia
  `tool_id` (**trigger działa po RLS**). `affiliate_links`: `anon` widzi 1 z 2 wierszy
  (nieaktywny ukryty). `premium_listings`: `anon` widzi aktywny pakiet, nie widzi
  wygasłych; ścieżki webhooka (INSERT z `tool_id = NULL`, PATCH po `payment_id`) jako
  `service_role` OK
- ✅ **Advisors przed → po:** `rls_disabled_in_public` 4× ERROR → 1× ERROR (zostało
  `tools`); nowy INFO `rls_enabled_no_policy` na `scrape_queue` — zamierzony (brak
  dostępu dla `anon`); 3× WARN `function_search_path_mutable` bez zmian (etap 4)
- ✅ **Smoke test:** (a) scrapery BetaList i YC-OSS po włączeniu RLS na `scrape_queue`
  (`workflow_dispatch`): errors 0, odczyty kolejki 200 rolą `service_role`, BetaList
  fetched 25 / inserted 0, YC in_window 68 / duplicates 67 / inserted 0 (wstawianie
  pokryte próbą, nie żywym wpisem); (c) klucz anon: GET / POST / PATCH `scrape_queue`
  → 401, `tools` → 200, `premium_listings` i `affiliate_links` — `select=*`,
  `payment_id`, `commission_note` → 401, INSERT/PATCH → 401; (d) dokładne zapytania z
  buildu (`select=*` + embedy) rolą `anon` → 337 narzędzi, 1 z linkiem afiliacyjnym
  (`brain-by-clickup`), 0 z aktywnym premium (wszystkie 4 wiersze to wygasłe testy z
  czerwca); po deployu (run 40757864487, sukces, IndexNow bez błędu): strona główna
  (10 kafli kategorii), `/narzedzia/`, `/kategoria/automatyzacja/` 200, `/narzedzia/brain-by-clickup/` ma CTA
  `try.web.clickup.com` i informację o afiliacji, `/narzedzia/deepl/` bez afiliacji, sitemapa 353 URL-e (337 narzędzi = `approved` w bazie)
- ✅ Baner w panelu przy fallbacku na anon mówi teraz wprost, że na anonie Kolejka,
  linki afiliacyjne i zapisy nie zadziałają (RLS włączone)

### Odkrycia / problemy
- **(b) zatwierdzenie wpisu w panelu NIE sprawdzone:** sesja panelu wygasła, a hasła
  Claude nie wpisuje; kolejka jest pusta (po czyszczeniu 28.10: 0 `ai_done`, 0
  `ai_rejected`). Ścieżka „Zatwierdź” sprawdzona w bazie jako `service_role`
  (próba z triggerem), nie przez panel
- **Webhook Stripe nadal bez żywego zdarzenia.** Czyta ten sam `db.php` co panel
  (klucz serwisowy potwierdzony), SQL jego ścieżek przeszedł próbę, ale samego PHP na
  produkcji nikt nie uruchomił. Wąskie miejsce: przy błędzie zapisu `webhook.php`
  zwraca 200 i tylko loguje (`error_log`), więc Stripe nie ponowi zdarzenia. Zakupów
  na razie 0 (w tabeli 4 wygasłe wiersze testowe z czerwca)
- Rola `anon` ma nadal pełne GRANT-y na `activity_log` (DELETE/UPDATE chroni tylko
  brak polityk, a `TRUNCATE` RLS w ogóle nie obejmuje) oraz na `tools` — poza zakresem
  etapu 3, do etapu 4
- Test scrapera nie dodał nowych wpisów do kolejki

### Następny krok
- Pablo: zalogować się do panelu — liczniki Kolejka / Odrzucone / Opublikowane łącznie
  (233) i lista afiliacji; zatwierdzenie pierwszego nowego wpisu ze scrapera
- Etap 4: `tools` + `search_path` w `set_updated_at`, `slugify`,
  `promote_scrape_to_tools`; zawęzić uprawnienia `anon` na `activity_log`
- Zdecydować o żywym teście webhooka (np. najtańszy plan i zwrot) przed pierwszą
  sprzedażą (ADR-010: start sprzedaży najwcześniej 2027-02-01)

---

## [v0.31] — 2026-10-29 (RLS, etap 4 z 4: tools, search_path, activity_log — koniec zadania)

### Zrobione
- ✅ **`admin/logs.php` na wspólnej warstwie** (`4179b4a`): zamiast własnych helperów na
  kluczu anon używa `admin/supabase.php` (klucz `service_role`); przy błędzie odczytu
  pokazuje baner zamiast cichej pustej listy. Wdrożone i sprawdzone w zalogowanym
  panelu na produkcji (464 wpisy, bez banera) PRZED zmianą w bazie
- ✅ **Migracja `009`** (`d473e54`): `search_path` w `set_updated_at()`, `slugify(text)`
  (`''`) i `promote_scrape_to_tools()` (`public, pg_temp`); ciała funkcji bez zmian.
  Advisors `function_search_path_mutable` 3 → 0
- ✅ **Migracja `010`** (`d473e54`): RLS na `tools`; `anon`/`authenticated` mają tylko
  SELECT i tylko wiersze `status = 'approved'` (polityka `tools_public_read`), zapisy i
  `TRUNCATE` odebrane. Kolumn nie zawężałem, bo build używa `select('*')` w 4 plikach
  `.astro`. Skutek uboczny: wpisy `rejected` przestały być publicznie czytelne
- ✅ **Migracja `008`**: z `activity_log` usunięte obie polityki `anon` (INSERT/SELECT
  `true` — ostrzeżenie dashboardu „RLS Policy Always True”) i `REVOKE ALL` dla
  `anon`/`authenticated`. Najpierw próba w transakcji wycofanej: `anon` odrzucony,
  `service_role` zapisuje i czyta
- ✅ **Weryfikacja po etapie:**
  - REST kluczem anon: `activity_log` GET/POST 401, `tools` odczyt 338 wierszy (tylko
    `approved`), PATCH `tools` 401
  - zapis i odczyt w panelu: `api.php` `tool_update` (ta sama wartość) 200 i zmiana
    `updated_at`; lista Narzędzia, licznik 338 zatwierdzonych, przyciski Usuń; `logs.php`
    po migracji `008` czyta 466 wpisów
  - logowanie po RLS: uruchomienie BetaList i YC-OSS zapisało wpisy „Start/Zakończono”
    w `activity_log`
  - ścieżka „Zatwierdź” (próba w transakcji wycofanej na roli `service_role`): UPDATE
    `scrape_queue.stage = 'published'` → trigger dodaje wiersz do `tools` (status
    `approved`, kategoria przypisana, `rodo_compliant` NULL), potem soft delete 1 wiersz;
    po próbie brak śladów w tabelach
  - deploy po `010`: strona główna 10 kategorii, `/narzedzia/` 200, strona kategorii 72
    karty, sitemapa 354 URL-e (338 narzędzi + 10 kategorii), link afiliacyjny ClickUp
    zostaje, DeepL bez afiliacji
  - advisors bezpieczeństwa: 0 ERROR, 0 WARN, 2 INFO `rls_enabled_no_policy`
    (`scrape_queue`, `activity_log`) — zamierzone, dostęp tylko `service_role`

### Odkrycia / problemy
- Przebieg scrapera YC-OSS z 29.10 (19:47 UTC) skończył się z `errors: 1`: timeout 20 s
  w `sb_get` przy sprawdzaniu duplikatu (`agentrelay.com`). Ponowne uruchomienie bez
  błędów (errors 0, duplicates 67) — chwilowy problem sieci, niezwiązany z RLS
- Zwykły dry-run na roli `anon` nie wystarcza przy `REVOKE`: trzeba osobno sprawdzić
  `SELECT` i `INSERT` (oba dają `insufficient_privilege`, a nie pustą listę)

### Następny krok
- RLS (ADR-012) zamknięty. Otwarte: żywy test webhooka Stripe przed pierwszą sprzedażą
  (ADR-010), tokeny CSRF w formularzach POST panelu, ewentualne zawężenie kolumn `tools`
  dla `anon` (wymaga zmiany `select('*')` w 4 plikach `.astro`)

---

## [v0.32] — 2026-10-30 (wspólne reguły jakości języka w promptach scrapera i verify_tool)

### Zrobione
- ✅ **`scraper/lib/quality_rules.php`** (`b625c3b`): stała `AIFIRMY_COPY_QUALITY_RULES` z 7 regułami
  (diakrytyki, gramatyka, kalki z angielskiego, ton bez marketingu, `best_for_pl` bez „Dla…/Idealne
  dla…”, 3. osoba, bez etykiet pól), przeniesiona 1:1 z `verify_tool.php`
- ✅ **`scraper/lib/openai.php`**: dołącza stałą do system promptu (zastępuje zdublowane zdanie o
  diakrytykach). Dotyczy wszystkich 4 źródeł, bo `pipeline.php` i `yc_oss.php` wołają to samo
  `call_openai_description()`. Prompt 2345 → 3948 B
- ✅ **`admin/verify_tool.php`**: ta sama stała zamiast własnej kopii reguł. Prompt bajt w bajt jak
  przed zmianą (3806 B, md5 `709c12f5…` przed i po), więc zachowanie weryfikacji bez zmian
- ✅ **`deploy.yml`** (zmiana zakresu, za zgodą Pabla): krok „Deploy admin panel” wgrywa dodatkowo
  `scraper/lib/quality_rules.php` do `public_html/scraper/lib/`. Bez tego `verify_tool.php` kończyłby
  się błędem 500, bo `scraper/` nie jest wdrażany na Cyberfolks. Deploy #305 OK (1 min 51 s), plik na
  produkcji odpowiada 200 z pustym ciałem
- ✅ **Stan „przed” (ostatnie 100 wpisów z potoku, 24.09–30.10):** 4 wpisy w 1./2. osobie, 5 z tonem
  marketingowym, 1 z „Dla…” na początku `best_for_pl`, 0 z etykietami pól
- ✅ **Test „po” — panel, „Zweryfikuj przez AI” na 5 wpisach** (Otis, ngrok AI Gateway, TraceLLM,
  FeyNoBg, Reclip; z sesji Pabla, bez zapisu): 5×HTTP 200; „Idealne dla…/Dla…” zniknęło z nowego
  `best_for_pl` we wszystkich 5, bez 1./2. osoby i bez etykiet pól
- ✅ **Smoke test po deployu:** strona główna 10 kafli, `/narzedzia/`, kategoria, DeepL (tytuł
  „RODO, DPA, AI Act”), ClickUp z linkiem afiliacyjnym, sitemapa 357 URL-i; panel: logowanie, Kolejka 0,
  Odrzucone przez AI 1, 341 zatwierdzonych, bez banera o fallbacku na anon
- ✅ **Scraper:** ręcznie BetaList #49 i YC-OSS na `b625c3b`: bez błędów (w `activity_log` tylko
  „Start/Zakończono”), 0 nowych wierszy w `scrape_queue`

### Odkrycia / problemy
- **Prompt scrapera nie został jeszcze użyty na żywym wpisie.** Oba przebiegi nic nie wstawiły
  (dedup działa przed wywołaniem OpenAI), więc test „po” dla scrapera czeka na pierwsze nowe wpisy.
  Potwierdzone tylko, że `quality_rules.php` ładuje się w Actions bez błędu
- **Reguły nie czyszczą istniejących wpisów.** W katalogu zostają wpisy z „Idealne dla…” w
  `best_for_pl` (zapytanie z `LIMIT 12` zwróciło 12 z samego `hacker_news`), które strona pokazuje jako
  „Dla: Idealne dla…”. Zmiana dotyczy nowych wpisów i ręcznej regeneracji w panelu
- **Model nie zawsze trzyma się reguł:** FeyNoBg po regeneracji ma nadal „najlepsze wyniki” mimo reguły
  (4). To ten sam prompt co przed zmianą, więc nie regresja
- **Otis: `website_url` prawdopodobnie wskazuje inny produkt.** Pierwsze wywołanie weryfikacji dało
  puste pola „new” (przy 5 równoległych żądaniach), powtórka opisała „Triangl Labs” (WebGL, logo z
  `triangllabs.ai`), a opis w bazie mówi o lokalnym agencie AI. Nic nie zmieniano
- Reguła (5) mówi, że „interfejs administracyjny” dokłada „Dla:”, a robi to strona publiczna
  (`[slug].astro:268`). Treść zostawiona bez zmian, żeby prompt weryfikacji pozostał identyczny

### Następny krok
- Po nocnych przebiegach sprawdzić nowe wpisy zapytaniem z `STATUS.md` (backlog, punkt z 30.10)
- Decyzja Pabla: czy regenerować istniejące wpisy z „Idealne dla…” (osobne zadanie, nie ten zakres)
- Sprawdzić `website_url` wpisu Otis

---

## [v0.33] — 2026-10-31 (sesja admina: flagi ciasteczka, krok 1 z 2 przy CSRF)

### Zrobione
- ✅ **Przegląd formularzy POST panelu pod kątem CSRF.** Token ma tylko `admin/api.php` (zapisy z JS:
  sesja + `X-CSRF-Token` + whitelista). Bez tokenu zostają: Zatwierdź / Odrzuć / Usuń trwale /
  Przenieś do kolejki (`index.php`, handler ~114–136), Dodaj wpis (`index.php`, ~138–175), dodanie i
  edycja linku (`affiliate.php`, ~37–73) oraz `verify_tool.php` (sama sesja; nic nie zapisuje do `tools`,
  ale woła OpenAI). Najgroźniejszy jest Dodaj wpis: nie wymaga żadnego UUID i zapisuje od razu
  `status = 'approved'`
- ✅ **Stan ciasteczka na produkcji (odczyt w Chrome, bez wartości):** `PHPSESSID` miał `Secure` i
  `SameSite=Lax` (Chrome mógł zgłosić `lax` jako domyślne), ale **nie miał `HttpOnly`** — był widoczny
  w `document.cookie`, a stoi na całym hoście (`path=/`), więc czytał go każdy skrypt na publicznej
  stronie. Repo w ogóle nie ustawiało flag (brak `session_set_cookie_params` / `ini_set` / `.htaccess`)
- ✅ **`admin/session_init.php`** (`71c14d2`): `admin_session_start()` ustawia jawnie `HttpOnly`,
  `Secure`, `SameSite=Lax`, `path=/` przed `session_start()`; użyte w `index`, `affiliate`, `logs`, `api`,
  `verify_tool`. Składnia zgodna z PHP 7.4. `SameSite=Lax`, nie `Strict` (wejście z zewnętrznego linku
  nie wylogowuje); `path` zostaje `/` (zawężenie dałoby dwa `PHPSESSID` obok siebie)
- ✅ **`session_regenerate_id(true)` przy logowaniu** w `index.php`, `affiliate.php`, `logs.php`: nowy
  identyfikator po zalogowaniu i świeże ciasteczko z flagami
- ✅ **Test lokalny (`php -S`):** `Set-Cookie: …; secure; HttpOnly; SameSite=Lax` dla nowej sesji i po
  regeneracji id (id faktycznie się zmienia); `php -l` na 6 plikach bez błędów
- ✅ **Deploy** (run 41236416459, krok „Deploy admin panel” OK). **Smoke test w Chrome na sesji Pabla:**
  `index.php`, `affiliate.php`, `logs.php` ładują się bez błędów PHP; `api.php` (GET) → „Dozwolone tylko
  POST.”, `verify_tool.php` (GET) → „Brak tool_id.” (czyli kod po starcie sesji się wykonuje)

### Odkrycia / problemy
- **PHP nie odsyła `Set-Cookie` dla istniejącej sesji** (test lokalny: drugie żądanie z cookie bez
  nagłówka). Sesja Pabla sprzed deployu zachowuje stare flagi (bez `HttpOnly`) do następnego logowania
- **Nie zweryfikowane na produkcji:** flagi *nowego* ciasteczka i sam przebieg logowania z
  `session_regenerate_id` — wymagają zalogowania, a hasła nie wpisuje Claude. Narzędzie przeglądarki
  zablokowało też odczyt atrybutów ciasteczek i statusów `fetch` przy drugim podejściu
- Całość CSRF była planowana w dwóch krokach, żeby zmiany wchodziły stopniowo: krok 1 (ten wpis) jest
  małym, odwracalnym utwardzeniem; tokeny w formularzach (krok 2) dopiero po kilku dniach obserwacji

### Następny krok
- Pablo: wylogować się i zalogować ponownie, potem DevTools → Application → Cookies → `PHPSESSID`:
  `HttpOnly` ✓, `Secure` ✓, `SameSite` Lax (w konsoli `document.cookie` nie może go pokazywać)
- Po kilku dniach bez problemów z logowaniem: krok 2 — tokeny CSRF w 7 formularzach POST (4 w Kolejce i
  Odrzuconych, Dodaj wpis, 2 w `affiliate.php`) i w `verify_tool.php`, wspólny helper w `admin/`

---

## [v0.34] — 2026-10-31 (trigger `promote_scrape_to_tools()`: ochrona przed duplikatem, `ai_act_risk` = NULL, 4 linki Product Hunt)

### Zrobione
- ✅ **Sprawdzenie triggera na żywej definicji w Supabase** (nie na kopii z `CLAUDE.md`): `ai_act_risk`
  zawsze `'minimal'`; `website_url = COALESCE(source_url, '')`; jedyna ochrona przed duplikatem to
  `UNIQUE(slug)` z pętlą, która po cichu dokleja `-NNN`
- ✅ **Migracja `011_promote_trigger_dedup_and_ai_act_null.sql`** (zastosowana w bazie przez Supabase MCP,
  plik = to, co poszło do bazy; `search_path` z migracji 009 zachowany):
  - (c) gdy `scrape_queue.tool_id` wskazuje istniejące narzędzie albo w `tools` jest już wiersz z tym samym
    niepustym `source_url`, nowy wiersz **nie powstaje**; kolejka bez `tool_id` dostaje wskazanie na
    istniejące narzędzie. `RAISE NOTICE`, nie wyjątek (wyjątek w AFTER UPDATE cofnąłby zmianę etapu i
    panel pokazałby błąd). Status istniejącego narzędzia się nie zmienia
  - (a) nowe wpisy z potoku mają `ai_act_risk = NULL` (nie zweryfikowano) zamiast `'minimal'`
- ✅ **Test w transakcji cofniętej wyjątkiem** na prawdziwym wierszu kolejki: ponowna publikacja z `tool_id`
  → 396→396 wierszy w `tools`; bez `tool_id`, ten sam `source_url` → 396, `tool_id` przywrócone; nowy
  `source_url` → 397, `ai_act_risk` i `rodo_compliant` = NULL, `approved`. Po wdrożeniu: 396 wierszy,
  267 `minimal` bez zmian, brak śladów testu
- ✅ **4 zatwierdzone wpisy z `website_url` na Product Hunt poprawione** (ręcznie, po sprawdzeniu każdej
  strony w Chrome): AI Spend Console → `rippling.com/solutions/it/ai-governance`, Troopr AI Scrum Master →
  `troopr.ai`, Clara AI SDR → `clarasdr.ai` (strona podpisana „By TruGen AI”), ReWeaver AI DriftDetector →
  `drift.reweaver.ai`. Razem z nimi poprawione `logo_url` (był favicon `producthunt.com`)
- ✅ **Logo dwóch kolejnych wpisów** (Albato AI, AI Media Buyer By Creatify; `website_url` był poprawny, `logo_url`
  nadal z favicona `producthunt.com`) przeliczone z domeny `website_url`. Wśród 25 zatwierdzonych wpisów z
  `source_url` na Product Hunt nie zostało już żadne logo z faviconem PH

### Odkrycia / problemy
- `scrape_queue.ai_act_risk` było puste we wszystkich wierszach, więc stałe `'minimal'` nie nadpisywało
  żadnych danych. Problem polegał na tym, że 185 z 191 zatwierdzonych wpisów z potoku dostało
  niezweryfikowaną etykietę, która jest pokazywana publicznie (plakietka i zdanie w FAQ JSON-LD)
- Zgadywany adres `rippling.com/ai-spend-console` dawał 404; właściwy (z komunikatu prasowego)
  `…/platform/ai/ai-spend-console` przekierowuje na stronę AI Governance, która opisuje AI Spend Console
- Dane przed zmianą były czyste: 0 duplikatów `source_url` w `tools`, 0 wierszy `published` bez `tool_id`
- Logo z triggera jest liczone z `source_url`, więc każdy wpis z listingiem Product Hunt dostaje favicon PH

### Następny krok
- Przegląd 185 wpisów z `ai_act_risk = 'minimal'` (decyzja Pabla: ręcznie, nie hurtowy `NULL`)
- Przy następnej publikacji z kolejki sprawdzić, że nowy wpis ma `ai_act_risk` pusty, a karta nie ma plakietki
- Naprawa Product Hunt u źródła (osobny wiersz w backlogu); decyzja, czy ponowna publikacja ma
  przywracać wcześniej odrzucone narzędzie (dziś nie przywraca)

---

## [v0.35] — 2026-11-02

### Zrobione
- ✅ **Panel statystyk źródeł scrapowania** (`7bc766c`): `admin/stats.php` + `admin/stats_lib.php`, tylko odczyt.
  Dane z linii „Zakończono/Start uruchomienia" w `activity_log` (service_role przez `supabase.php`).
  Tabela źródeł (YC-OSS, Hacker News, BetaList, Product Hunt) z liczbami pobrane / odrzucone przez filtr /
  duplikaty / nowe w kolejce / odrzucone przez AI / błędy i statusem ostatniego przebiegu, filtr okna
  7/14/30/60 dni, wykresy dzienne i ranking (vanilla JS/SVG, bez bibliotek), tabela „W katalogu wg źródła".
  Linki „Statystyki źródeł" w `index.php` i `logs.php`. Bez migracji.

### Odkrycia / problemy
- Product Hunt „50/50 odrzuconych" to norma: ok. 18 wpisów w 44 dni, filtr bez zmian od 20.09 — to nie regresja po commicie z 30.10
- „Odrzucone przez filtr" łączy filtr daty (24 h) i słów kluczowych — scraper zapisuje jeden licznik `filtered`
- W „W katalogu wg źródła" Hacker News jest zawyżony (historyczne wpisy BetaList/PH z etykietą `hacker_news` po błędzie NiFi)
- Panel sprawdzony na danych testowych odtwarzających realne sumy PH; nie na żywym Supabase

### Następny krok
- Otworzyć `/admin/stats.php` na produkcji i porównać liczby z `admin/logs.php`
- Decyzja, czy Product Hunt zostaje z filtrem po nazwie, czy szerzej (tagline)

---

## [v0.36] — 2026-11-02

### Zrobione
- ✅ **Product Hunt: filtr słów kluczowych sprawdza też tagline** (decyzja Pabla 02.11). `run_atom_feed_source()`
  dostał parametr `$matchSummary` (domyślnie `false`, więc BetaList bez zmian); `product_hunt.php` przekazuje `true`.
  Wpis przechodzi, gdy słowo kluczowe jest w nazwie LUB w opisie z feedu. Powód: nazwy PH („Floot", „Revix") rzadko
  zawierają „AI", a od 30.10 filtr odrzucał 50/50. Lista słów kluczowych bez zmian.

### Odkrycia / problemy
- Opis z feedu PH ma postać „tagline Discussion | Link" (sprawdzone w `scrape_queue.raw_desc`)
- Słowa kluczowe są substringami (poza „ai"), więc np. „Hallmonitor" przechodzi przez „llm" — istniejące zachowanie, bez zmian

### Następny krok
- Po 3–5 dniach sprawdzić w `admin/stats.php`, ile wpisów PH przechodzi dziennie i ilu AI nie odrzuca; jeśli kolejka
  zarasta szumem — cofnąć flagę w `product_hunt.php`

---

## [v0.37] — 2026-11-03

### Zrobione
- ✅ **Scraper: `ai_tags` zawsze jako tablica** (`7a3824a`): nowa `normalize_ai_tags()` w `scraper/lib/openai.php`,
  wołana na końcu `call_openai_description()`. String z przecinkami lub średnikami jest rozbijany na tablicę,
  puste hasła i duplikaty odpadają, wynik pusty lub nie-tablicowy → `null`. Obejmuje wszystkie 4 źródła
  (`pipeline.php` i `yc_oss.php` wołają tę samą funkcję), prompt bez zmian

### Odkrycia / problemy
- Objaw: `activity_log` 03.11 08:55 UTC, `scraper:product_hunt`: `sb_post HTTP 400`, kod `22P02`,
  „malformed array literal: AI, komunikacja, zarządzanie, zaufanie” (`source_url` `producthunt.com/products/machinemail`).
  Wpis nie trafił do kolejki, więc dedup nie zablokuje ponowienia przy następnym przebiegu
- Przyczyna: prompt wymienia `tags` w formacie odpowiedzi bez typu, a `pipeline.php:122` i `yc_oss.php:100`
  przekazywały `$ai['tags']` do `scrape_queue.ai_tags` (`text[]`) bez walidacji — model raz zwrócił string
- Hipoteza (niepotwierdzona): luka była wcześniej niewidoczna, bo do 02.11 prawie nic z PH nie docierało
  do zapisu (filtr po nazwie); v0.36 poszerzył filtr o tagline
- Test tylko lokalny: 9 przypadków wejściowych funkcji + `php -l` na `openai.php`, `pipeline.php`, `yc_oss.php`;
  przebieg na żywo nie był możliwy (sandbox bez sekretów Supabase/OpenAI)

### Następny krok
- Ręcznie uruchomić `scrape-producthunt.yml` (`workflow_dispatch`): sprawdzić, że nie ma błędu 400 w `admin/logs.php`
  i czy machinemail trafił do kolejki (okno kandydatów 24 h)
- Po 3–5 dniach `errors` dla Product Hunt = 0 w `admin/stats.php`
- Osobna decyzja: dopisać do promptu typ pola `tags` (tablica JSON); normalizacja w PHP zostaje jako zabezpieczenie

## [v0.38] — 2026-11-03

### Zrobione
- ✅ **Product Hunt: `source_url` = domena produktu** (`0d8bfd2`): `parse_atom_entries()` wyciąga z treści wpisu
  link „Link” (`…/r/p/<ID>?app_id=…`) do nowego pola `redirect_url`; `resolve_product_hunt_url()` w
  `product_hunt.php` podąża za 301 przez `http_resolve_redirect_off_host(…, 'producthunt.com')` i bierze
  pierwszy `Location` poza producthunt.com (`strip_url_query` usuwa `?ref=producthunt`). Mechanizm jak w BetaList (`8d0f460`)
- `run_atom_feed_source()` woła resolver z drugim argumentem (`$resolveUrl($listingUrl, $entry)`);
  `resolve_betalist_url(string)` bez zmian. Błąd = zostaje adres katalogu + warning, licznik `url_unresolved`
  (nie `errors`); dedup sprawdza oba adresy, więc wiersze PH sprzed zmiany nie zdublują się

### Odkrycia / problemy
- Zachowanie PH sprawdzone ręcznie 03.11 z komputera Pawła (nie z Actions): `curl -I` na
  `https://www.producthunt.com/r/p/1300044?app_id=339` z UA scrapera → `301`, `location: https://wavefunction.si?ref=producthunt`,
  bez blokady Cloudflare. Sandbox nie ma dostępu do producthunt.com, więc odpowiedź z adresów GitHub Actions jest niezweryfikowana
- Wynik dla `wavefunction.si` ma ukośnik na końcu (normalizacja curl) — tak jak istniejące wiersze BetaList
- W feedzie PH `<published>` to data premiery produktu (Wavefunction: 31.10, w feedzie nadal 03.11), a okno
  kandydatów 24 h liczy od niej — spójne z hipotezą, że machinemail wypadł poza okno (niezweryfikowane)
- Test lokalny: parser na próbce feedu (3 wpisy: z linkiem, bez linku, z linkiem spoza PH), walidacja resolvera,
  łańcuch 301 na lokalnym serwerze, `php -l`. Nie przetestowano na żywo (brak sieci do PH)

### Następny krok
- Po najbliższym przebiegu `scrape-producthunt.yml` sprawdzić w `admin/logs.php`: brak ostrzeżeń „Nie udało się ustalić adresu produktu”
  (`url_unresolved` = 0) i że nowe wiersze PH mają `source_url` z domeną produktu
- Dopiero wtedy zamknąć zadanie w Notion; jeśli Actions dostaje 403 z `/r/p/`, wymyślić inną drogę (np. własny wpis ręczny)

## [v0.39] — 2026-11-03

### Zrobione
- ✅ **Scraper: kategorie prawie zgodne z listą są mapowane zamiast odrzucane** (`d52133a`):
  `normalize_pipeline_category()` w `pipeline.php` ma drugi etap po dopasowaniu dokładnym — jedna nazwa jest początkiem
  drugiej na granicy słowa (w obie strony), tylko gdy kandydat jest dokładnie jeden. Przykłady: „Cyberbezpieczeństwo” →
  „Cyberbezpieczeństwo AI”, „Finanse” → „Finanse i księgowość”, „Marketing i content AI” → „Marketing i content”.
  Zmapowanie loguje `pipeline.php` jako `info` w `activity_log` („Kategoria prawie zgodna z listą, zmapowana: …”)

### Odkrycia / problemy
- Przypadek: Momentic (HN, 03.11) odrzucony jako „Kategoria spoza listy: Cyberbezpieczeństwo”. Od 20.10 (flaga w `error_msg`)
  to jedyny taki wiersz w `scrape_queue`; ponad 200 wcześniejszych wartości spoza listy (głównie czerwiec–lipiec, era NiFi bez listy:
  „Technologia”, „Artykuły”, „Blog”, „Edukacja”) to w większości nie-produkty
- Świadomie bez synonimów: „Bezpieczeństwo IT”, „Bezpieczeństwo”, „Analiza danych”, „Prawo i technologia”, „Technologia”, „Edukacja”
  nadal dają `null` i trafiają do „Odrzucone przez AI”
- Momentic przywrócony ręcznie 03.11 (`stage` → `ai_done`, `error_msg` wyczyszczony), kategoria poprawiona na „Automatyzacja procesów”
  (tymczasowo, jak inne narzędzia deweloperskie — luka w taksonomii). Sprawdzenie na stronie producenta: to realny produkt B2B (agent AI do
  testów QA aplikacji web/iOS/Android), więc kategoria „Cyberbezpieczeństwo” z AI była błędna merytorycznie, a nie tylko zapisana „prawie zgodnie”;
  mapowanie na „Cyberbezpieczeństwo AI” dałoby tu złą kategorię. Reguła „prawie zgodnych” ma więc na razie jeden przypadek w danych i ten był
  pomyłką modelu — przydatna dla „Finanse”/„Prawo”, ale warto ją ocenić po kilku tygodniach wpisów „Kategoria prawie zgodna z listą”
- Ustalenia z oficjalnych stron Momentic (momentic.ai/pricing, /docs/account/security, /docs/account/ai-data-use): plan Free bezterminowo
  (2 000 kredytów/mies.), Pay-as-you-go 125 USD/mies., Enterprise indywidualnie → `freemium`; SOC 2 Type 2 tak; DPA, region danych
  i podmiot prawny — brak informacji (hosting Google Cloud; subprocesorzy m.in. Anthropic, OpenAI, Azure, Vertex, Bedrock); dane kont
  self-serve mogą służyć do ulepszania agentów (Enterprise może zrezygnować). Do `tools` nic nie zapisane — wpis czeka w kolejce na zatwierdzenie
- `yc_oss.php` nadal nie normalizuje kategorii (zapisuje `$ai['category']` bez walidacji) — osobne zadanie, razem z konsolidacją do `pipeline.php`
- Test lokalny: 23 przypadki funkcji (dokładne, ogonki, spacje, prawie zgodne, synonimy, granica słowa, puste/null) + `php -l`;
  bez przebiegu na żywo (sandbox bez sekretów)

### Następny krok
- Przy najbliższych przebiegach szukać w `admin/logs.php` wpisów „Kategoria prawie zgodna z listą” i ocenić, czy mapowania są trafne


## [v0.40] — 2026-11-04

### Zrobione
- ✅ **Product Hunt: resolver domeny produktu wycofany** (revert `0d8bfd2`): z GitHub Actions nie działa. Przebieg 04.11: `url_unresolved` 8 z 8,
  każde `/r/p/ID` → HTTP 403. Wpisy PH wracają do adresu katalogowego (`producthunt.com/products/…`), jak do 03.11
- Usunięta tymczasowa diagnostyka (`scraper/diag_ph.php`, `diag-producthunt.yml`, dodane w `bdb14bc`); komentarz w `product_hunt.php`
  zapisuje wynik, żeby nikt nie próbował tego ponownie. Poprawia v0.38 (tam resolver opisany jako zrobiony)

### Odkrycia / problemy
- Diagnostyka z Actions (run 04.11, 3 wpisy, wyniki w `activity_log`, source `scraper:diag_producthunt`): `/r/p/ID` → 403, strona produktu
  `/products/slug` → 403, oba z `cf-mitigated: challenge` (wyzwanie Cloudflare dla automatów); feed `/feed` → 200. Wariant „Visit website z HTML
  strony produktu” też odpada. Z domowego IP Pawła `/r/p/ID` dawało 301 (03.11), więc różnica to adresy centrum danych
- `robots.txt` PH: `Disallow: /r/*`, ale `Allow: /r/p/*` — blokada to Cloudflare, nie robots.txt. Wyzwania nie obchodzimy (udawanie przeglądarki,
  proxy); scraper nadal wysyła uczciwy User-Agent
- Oficjalne API PH (GraphQL, developer token) — dokumentacja: „The Product Hunt API must not be used for commercial purposes”, w sprawach
  biznesowych kontakt hello@producthunt.com. Katalog ma Stripe i afiliację, więc bez zgody PH tej drogi nie używamy
- Dlaczego lepiej wyłączyć niż zostawić: 8 ostrzeżeń na przebieg zaśmieca `admin/logs.php` (domyślny filtr warning+error) i każde żądanie to
  kolejne uderzenie w wyzwanie Cloudflare

### Następny krok
- Linki produktów z PH poprawia się przy moderacji (jak Floot, Revix); luka `website_url` dla PH zostaje znaną luką
- Osobna decyzja Pawła: czy pytać PH o zgodę na API (hello@producthunt.com); kod dopiero po zgodzie

---

## [v0.41] — 2026-11-06

### Zrobione
- Wieczorny przegląd RODO/DPA/hostingu UE w starszych wpisach ręcznych (strony producentów sprawdzane w Chrome): ok. 50 narzędzi sprawdzonych, 19 tagów zmienionych, `fieldguide` dostał poprawiony `website_url`/logo, `deepl` poprawiony opis. Reguła A dla `eu_data_hosting`: ✓ gdy region UE jest do wyboru przy zakładaniu konta lub domyślny; ✗ gdy UE to płatny dodatek/enterprise albo domyślnie poza UE; NULL bez informacji. Zmiany tylko w bazie (bez deployu nie ma ich na stronie).
- Migracja `012_compliance_evidence.sql` (zastosowana w Supabase): `tools.compliance_evidence` (jsonb: klucz = nazwa kolumny, wartość `{value, url, note, checked}`) i `tools.compliance_checked_at`; `COMMENT ON COLUMN` na trzech polach zgodności i na nowych kolumnach. Backfill: 41 narzędzi, 57 pól z dowodem z tego przeglądu. Kontrola spójności (`evidence.value` = kolumna): 0 rozjazdów.
- Reguły i zapytania kontrolne: `docs/COMPLIANCE-EVIDENCE.md` (linkowany z `CLAUDE.md`). Dowody są w bazie, nie w pliku — jedno źródło prawdy.
- Panel admina: zmiana `rodo_compliant`/`dpa_available`/`eu_data_hosting` wymaga dowodu (adres + notatka) w tej samej operacji. Egzekwuje to serwer (`admin/compliance_evidence.php`, używany przez `admin/api.php` i formularz „Dodaj wpis"), okno „Edytuj" pokazuje status dowodu (sprawdzone / bez dowodu / nieważny) i pola na nowy dowód. `compliance_evidence` nie jest zapisywalne przez zwykłe `fields` — tylko tą drogą.

### Odkrycia / problemy
- Przed przeglądem żaden z tagów RODO/DPA/UE nie miał zapisanego źródła ani daty; nie dało się odróżnić wpisu sprawdzonego od ustawionego z głowy. Zostają bez dowodu: ok. 175 × `rodo_compliant` ✓, 23 × `dpa_available` ✓ i 21 × `eu_data_hosting` ≠ NULL (część sprawdzana wcześniej, bez zapisanego adresu).
- Okno edycji w panelu nie odświeżało `data-tool` przycisku po zapisie (kolejne otwarcie bez przeładowania pokazywało stare wartości) — naprawione przy okazji, bo dowód porównuje się ze stanem początkowym.
- Pułapka w zapytaniach kontrolnych: jsonb `null` to nie SQL `NULL` — porównanie wymaga `nullif(…, 'null'::jsonb)` (opisane w `docs/COMPLIANCE-EVIDENCE.md`).

### Zmieniam podejście do
- Dowód weryfikacji trzymam razem z danymi (kolumna + komentarz schematu), a nie w pliku md, Notion ani pamięci czatu — tylko baza jest czytana przez każdego, kto czyta dane.

### Następny krok
- Deploy (`deploy.yml` → Run workflow): zmiany tagów z 6.11 oraz nowy panel pojawiają się dopiero po nim. Panel jest nieprzetestowany na serwerze (lokalnie: PHP lint, 14 testów logiki, test okna edycji w przeglądarce na atrapie) — po deployu sprawdzić zapis w oknie „Edytuj" na jednym narzędziu.
- Decyzja o definicji `rodo_compliant` ✓ (ok. 175 wpisów bez dowodu); dokończenie weryfikacji: SentiOne, Senuto, Lex Expert AI, UiPath, Weaviate, Parloa, Brand24, Grammarly, humai.

---

## [v0.42] — 2026-11-07

### Zrobione
- ✅ **Tokeny CSRF w formularzach POST panelu i w `verify_tool.php`** (ADR-012, krok 2). Wspólne funkcje w `admin/session_init.php`:
  `admin_csrf_token()`, `admin_csrf_field()`, `admin_csrf_valid()`, `admin_csrf_require_form()`. Ten sam token sesji (`$_SESSION['csrf']`)
  co dla `api.php`.
  - 7 formularzy z polem ukrytym `csrf_token`: Zatwierdź, Odrzuć, Usuń trwale, „To jednak produkt" (`index.php`), Dodaj wpis (`index.php`),
    dodaj i edytuj link afiliacyjny (`affiliate.php`). Serwer sprawdza token na początku obsługi POST; brak lub zły token → 403 i nic się nie zapisuje.
  - `verify_tool.php`: token w nagłówku `X-CSRF-Token` (fetch z `verifyTool()` w `index.php`), 403 przy braku/złym tokenie.
  - Poza zakresem (świadomie): formularze logowania (3 pliki; atak „login CSRF" ma tu niski wpływ), `checkout.php` (publiczny, bez sesji admina).
- Test lokalny (PHP wbudowany serwer, atrapa Supabase): bez tokena i ze złym tokenem 403 i 0 zapisów; z dobrym tokenem 302 i zapis; wszystkie
  zakładki panelu renderują pole tokenu; `api.php` bez zmian.

### Odkrycia / problemy
- Nieprzetestowane na produkcji: przy pierwszym wejściu po deployu sprawdzić Zatwierdź/Odrzuć w Kolejce, Dodaj wpis, link afiliacyjny i „Zweryfikuj przez AI".
  Strona otwarta przed deployem (stary HTML bez tokenu) da 403 do odświeżenia — to oczekiwane.

### Następny krok
- Po deployu przejść ręcznie 7 akcji z listy wyżej na produkcji.

---

## [v0.43] — 2026-11-07 (wieczór)

### Zrobione
- ✅ **CSRF krok 2 sprawdzony na produkcji** po deployu `c204e2e`: Zatwierdź, Odrzuć, Usuń trwale, Przenieś do kolejki, Dodaj wpis (wpis testowy), „Zweryfikuj przez AI", edycja linku afiliacyjnego — bez 403. Wpis testowy „Test CSRF krok 2" ma w bazie `status = rejected` (przycisk „Usuń" w panelu zmienia status, nie kasuje wiersza).
- ✅ **Definicja `rodo_compliant` ✓ — ADR-013, wariant 2** (decyzja Pabla): własny DPA producenta albo polityka/trust page z podstawami prawnymi, prawami osób, nazwanym podmiotem odpowiedzialnym i transferami poza EOG z mechanizmem. Sama deklaracja „zgodni z RODO" = NULL. Reguła w `docs/COMPLIANCE-EVIDENCE.md`.

### Odkrycia / problemy
- Na 7.11: 163 zatwierdzone narzędzia z `rodo_compliant = true`, 0 z dowodem (149 `manual`, 7 `hacker_news`, 3 `yc_ai`, 2 `yc_ai_pilot`, po 1 `betalist` i `product_hunt`); 181 z NULL, 1 z false. 43 z tych ✓ ma też `dpa_available = true`, 22 `eu_data_hosting = true` (też bez dowodu).

### Następny krok
- Partie weryfikacji ✓ bez dowodu (15–20 narzędzi na raz, sprawdzone → ✓ albo NULL z dowodem); przed pierwszą partią ustalić kolejność (np. najpierw wpisy z `dpa_available`/`eu_data_hosting` bez dowodu).
- Dokończyć weryfikację DPA/hostingu: SentiOne, Senuto, Lex Expert AI, UiPath, Weaviate, Parloa, Brand24, Grammarly, humai (12.11).

---

## [v0.44] — 2026-11-12

### Zrobione
- ✅ **Reguła `ai_act_risk` dla narzędzi oceniających osoby — ADR-014** (decyzja Pabla): `minimal` (transkrypcja, notatki), `limited` (agent rozmawia z ludźmi), `high` (ocena lub ranking pojedynczych pracowników, załącznik III pkt 4) z jednozdaniową notką w `ai_act_notes`.
- ✅ **Insight7, Modjo, Leexi, tl;dv, a po przeglądzie także Gong, Zendesk QA, Grain i Outreach ustawione na `high`** z notką (8 narzędzi, tylko baza, bez commita kodu; na stronie po deployu).
- ✅ **SEO: 11 opisów bez superlatywów** (FeyNoBg, Poth Labs, Bullet, Palisade, Reclip, Eddie AI, Conifer, ngrok AI Gateway, Tiptap AI Toolkit, Familiar, VulnHunter); meta description to `description_pl`, gdy brak `tagline_pl`. Tylko baza. Pięć opisów z „wiodąca platforma” zostaje do przeglądu „wśród polskich…”.
- ✅ **Weryfikacja RODO ✓ (ADR-013), partie B, A1, A2 z 11.11**: 10 ✓ z dowodem, 6 NULL, 2 do ręki (Qonto, Rossum: potrzebne PDF). Poprawione niespójności codility i luminance (wartość kolumny = wartość dowodu).

### Odkrycia / problemy
- Rozkład `ai_act_risk` wśród zatwierdzonych na 12.11 przed zmianą: minimal 271, limited 71, high 7, NULL 4.
- Stały tekst edukacyjny dla `high` na stronie narzędzia mówi o rekrutacji i scoringu kredytowym, więc dla narzędzi sprzedażowych jest szerszy niż notka; do osobnej decyzji.

### Następny krok
- Przegląd pozostałych narzędzi analizy rozmów tą samą regułą (zapis po „ok").
- Partia A3 weryfikacji RODO (SaldeoSMART, Salto, Stonly, Workday AI, Zendesk QA), re-weryfikacja Teamtailor, DPA Caveman; PDF-y Qonto i Rossum od Pabla.
- Deploy (workflow_dispatch) po „ok", żeby zmiany z bazy były widoczne na stronie.

---

## [v0.45] — 2026-11-16

### Zrobione
- ✅ **Domknięta partia A3 weryfikacji RODO (ADR-013)**: Zendesk QA, Workday AI, Teamtailor (re-weryfikacja), SaldeoSMART, Stonly, Salto, Caveman (DPA), Qonto, Rossum (PDF-y od Pabla, budżet 15 min/narzędzie) + 6 dodatkowych zatwierdzonych narzędzi znalezionych przy przeglądzie bez dowodu.
- ✅ **12 odrzuconych wpisów (`status = rejected`) zweryfikowanych tą samą regułą B** — rozszerzenie zakresu ADR-013 (decyzja Pabla, patrz DECISIONS.md): causal, clay, comply-ai, drift, fello-ai, hirequest-ai, hotjar-ai, klarna-ai-assistant, legora, mailadept, rewatch, rows. Każdy z dowodem w `compliance_evidence`, niezależnie od wyniku.
- ✅ **3 wartości bez dowodu poprawione po realnej weryfikacji** (nie tylko dowód dopisany, ale wynik zmieniony): `fello-ai` rodo_compliant true→false (czysta polityka CCPA, brak elementów reguły B); `mailadept` rodo_compliant/dpa_available true→null (brak własnej polityki, polityka firmy-matki nie wystarcza); `rewatch` rodo_compliant true→null (brakuje adresu administratora).
- ✅ Kontrole zgodności czyste: „wartość bez dowodu" (zatwierdzone + odrzucone) — 0 wierszy; „dowód ≠ kolumna" (kanoniczne zapytanie z COMPLIANCE-EVIDENCE.md, z poprawką na `null` jsonb vs. SQL NULL) — 0 wierszy.
- ✅ Dopisana do ADR-013 (DECISIONS.md) decyzja o rozszerzeniu reguły B na wpisy odrzucone.

### Odkrycia / problemy
- **`legora.pl` (website_url w katalogu) to zaparkowana domena na sprzedaż (Nameshift.com)** — realny, działający produkt (Legora AB, Szwecja, RODO ✓/DPA ✓/EU hosting ✓) jest na `legora.com`. Nie poprawione w tej sesji (poza zakresem dowodów zgodności) — do korekty `website_url`.
- `hirequest-ai` — domena zaparkowana u Namecheap (jak wcześniej `comply-ai` i `causal`) — produkt nieaktywny, wszystkie pola NULL.
- Rozkład `rodo_compliant` wśród zatwierdzonych po tej partii: `null: 223, true: 137, false: 1`; 186 zatwierdzonych narzędzi wciąż bez `compliance_checked_at` — zgodnie z zakresem (partia celowana, nie pełny audyt katalogu).
- Oryginalne definicje wariantów A/B/C dla odrzuconych wpisów nie są zapisane w żadnym dokumencie — zastosowana interpretacja „wariant B" (pełna reguła B + dowód niezależnie od wyniku) wymaga potwierdzenia przez Pabla.

### Następny krok
- Pablo: potwierdzić interpretację „wariant B" dla odrzuconych wpisów.
- Rozważyć korektę `website_url` dla `legora` (`legora.pl` → `legora.com`).
- Deploy (workflow_dispatch) i smoke test 2 stron narzędzi (np. `rows`, `hotjar-ai`) po „ok".
- Kolejna partia ~186 zatwierdzonych narzędzi bez `compliance_checked_at`, gdy Pablo zdecyduje o kontynuacji.

---

## [v0.46] — 2026-11-17

### Zrobione
- ✅ **Poprawiony `website_url` dla `legora`**: `legora.pl` (domena zaparkowana na sprzedaż) → `legora.com` (realny produkt, Legora AB). Wpis ma `status = rejected`, więc zmiana jest higieną danych, nie wpływa na stronę na żywo.
- ✅ **Kolejna partia weryfikacji RODO/DPA/hostingu UE (ADR-013)**: 11 zatwierdzonych narzędzi z nieudokumentowanym ✓ (priorytet wg konwencji — najpierw wartości bez dowodu): Abnormal Security, Ballet, Beamery, Decagon, Eightfold AI, Harvey, Legartis, Recall.ai, Sierra, Vectra AI, wFirma. Każde z dowodem w `compliance_evidence` niezależnie od wyniku.
- ✅ **6 korekt `rodo_compliant` true→NULL** (reguła B nie spełniona — najczęściej: podstawa prawna z art. 6 GDPR podana ogólnie/częściowo, nie przypisana do każdego celu przetwarzania): `legartis`, `recall-ai`, `sierra-ai`, `vectra-ai`, `wfirma`, `ballet`.
- ✅ **1 korekta `dpa_available` true→NULL**: `decagon` — DPA tylko na żądanie/w umowie, brak publicznie dostępnego samodzielnego dokumentu.
- ✅ **5 nowych uzupełnień `eu_data_hosting`** (poprzednio NULL, teraz z dowodem): `eightfold-ai` → true, `harvey` → true (region EU/Szwajcaria), `vectra-ai` → true (region Dublin, oficjalny dokument), `decagon` → false (dane w USA), `recall-ai` → false, `sierra-ai` → false ("anywhere in the world", brak opcji UE).
- ✅ **3 wartości potwierdzone bez zmian**: `abnormal-security` (✓/✓/✗), `beamery` (✓/✓, hosting UE zostaje NULL — brak informacji), `legartis.eu_data_hosting` (true potwierdzone: "Switzerland and Europe" na stronie głównej).
- ✅ Kontrola zgodności czysta: „dowód ≠ kolumna" (zapytanie kanoniczne) — 0 wierszy; wszystkie 11 narzędzi z partii mają dowód dla każdego z 3 pól.

### Odkrycia / problemy
- **Wzorzec tej partii: 6 z 10 wpisów z nieudokumentowanym `rodo_compliant` ✓ nie przeszło reguły B** po realnej weryfikacji — najczęstsza przyczyna to ogólna lista podstaw prawnych (art. 6) bez przypisania do konkretnych celów przetwarzania w polityce prywatności. To nie błąd pipeline'u — te wartości były ustawiane ręcznie przed wdrożeniem dowodów (6.11). Wysoki odsetek korekt w tej partii może się nie powtórzyć w kolejnych — zależy od tego, które narzędzia wylądowały w priorytecie „nieudokumentowane ✓".
- `legartis` i `wfirma` mają teraz `eu_data_hosting = true` z dowodem, ale `rodo_compliant = NULL` — przykład, że pola nie są skorelowane (firma może dobrze hostować dane i mieć niekompletną politykę prywatności).

### Następny krok
- Rozkład `rodo_compliant` wśród zatwierdzonych po tej partii będzie trzeba przeliczyć przy następnej sesji (spadek `true` o 6 w tej partii).
- Deploy (workflow_dispatch) — zmiany `eu_data_hosting`/`rodo_compliant`/`dpa_available` dla 11 zatwierdzonych narzędzi są widoczne na frontendzie (badge'y + FAQ), wymaga rebuildu SSG.
- Kolejna partia z ~186 zatwierdzonych narzędzi bez `compliance_checked_at`, gdy Pablo zdecyduje o kontynuacji.

---

## [v0.47] — 2026-11-19

### Zrobione
- ✅ **Przegląd 185 wpisów z potoku z niezweryfikowanym `ai_act_risk = 'minimal'`** (do 31.10 trigger wstawiał `minimal` na sztywno): pilot 10 + 8 partii. Każdy wpis ma teraz ocenę wg rubryki z ADR-014 i dowód `compliance_evidence.ai_act_risk` (`value`, `url`, `note`, `checked`); przy wartości ≠ NULL także publiczną notkę „Wstępna ocena redakcji: …" w `ai_act_notes`.
- ✅ **Stan po przeglądzie (zatwierdzone):** NULL 18 / high 21 / limited 93 / minimal 238; 182 wpisy z dowodem `ai_act_risk`; kontrola „dowód ≠ kolumna" — 0 wierszy.
- ✅ **6 wpisów z potoku celowo bez zapisu** (artifex, front-end-skill-pack-for-ai-agents, vehla, vim, airdows, amorphic-labs): kandydaci do odrzucenia lub wyjaśnienia, zadania w Notion.
- ✅ **Panel admina: `ai_act_risk` jako pole „miękkie"** (`admin/compliance_evidence.php`: `COMPLIANCE_SOFT_FIELDS`): zapis bez dowodu nie jest odrzucany, `compliance_apply()` zwraca `warnings`; `admin/api.php` przekazuje je w odpowiedzi `tool_update`, okno „Zweryfikuj przez AI" pokazuje alert, „Dodaj wpis" bursztynowy komunikat. Pola RODO/DPA/hosting UE nadal wymagają dowodu (twarda blokada).
- ✅ **„Dodaj wpis": domyślnie „Nie oceniono" (NULL)** zamiast `minimal` + wiersz uzasadnienia oceny w bloku dowodów.
- ✅ **Migracja `013_ai_act_risk_evidence.sql`** (tylko `COMMENT ON COLUMN` dla `ai_act_risk`, `ai_act_notes`, `compliance_evidence`) + **ADR-015** + aktualizacja `docs/COMPLIANCE-EVIDENCE.md` (reguły, zapytanie o `ai_act_risk` bez dowodu, poprawione zapytanie „dowód ≠ kolumna").

### Odkrycia / problemy
- Okno „Edytuj" w panelu nie ma pól `ai_act_risk` ani `ai_act_notes`: ocenę da się zmienić tylko przez „Zweryfikuj przez AI" lub SQL. Osobne zadanie w Notion.
- `compliance_evidence` i `ai_act_notes` są czytelne publicznie przez REST (anon, wiersze `approved`) — frontend ich nie używa, ale `note` nie powinna zawierać niczego niepublicznego. Do decyzji: zawężenie uprawnień kolumn (zadanie w Notion).

### Następny krok
- Deploy (workflow_dispatch): panel PHP wdrażany jest krokiem SCP, a zmiany `ai_act_risk`/`ai_act_notes` w danych wymagają rebuildu SSG.
- Test dymny w panelu produkcyjnym (wpis testowy): „Dodaj wpis" → NULL; zapis `ai_act_risk` bez dowodu → ostrzeżenie; zmiana RODO bez dowodu → nadal odrzucona.

---

## [v0.48] — 2026-11-19 (wieczór)

### Zrobione
- ✅ **Test dymny panelu po v0.47 (produkcja, wpisy testowe usunięte):** „Dodaj wpis" z „Nie oceniono" → `ai_act_risk = NULL`; „Ograniczone" bez dowodu → zapis z ostrzeżeniem; RODO „Tak" bez dowodu → odrzucone. Alert w oknie „Zweryfikuj przez AI" nie sprawdzany w przeglądarce.
- ✅ **FAQ „Jaki poziom ryzyka według AI Act" (`[slug].astro`):** do każdej oceny ≠ NULL dołączone zdanie „(wstępna ocena redakcji, nie potwierdzona klasyfikacja prawna)"; prefiks „Wstępna ocena redakcji:" w `ai_act_notes` jest przy wyświetlaniu obcinany, żeby się nie dublował. Powód: prefiks mają w bazie tylko 93 z 142 notek `minimal` i 5 z 23 `limited`, notki `high` go nie mają (dopisek do ADR-015). `astro check`: bez nowych błędów (6 istniejących w `Layout.astro`).

### Następny krok
- Deploy uruchamia push; po nim sprawdzić FAQ na stronie narzędzia z oceną `limited`/`high`.

---

## [v0.49] — 2026-11-20

### Zrobione
- ✅ **Dane (SQL, bez commita):** 9 wpisów `high` bez noty uzupełnionych o `ai_act_notes` i dowód w `compliance_evidence` (rubryka ADR-014/015, strony producentów): Ashby, Beamery, Eightfold, Paradox, Recruitis, Teamtailor, Infermedica zostają `high`; Docplanner `high` → `limited`; Discourse AI `high` → NULL (dowód `value:null`). Stan: NULL 19 / high 19 / limited 94 / minimal 239; 191 wpisów z dowodem, rozjazd 0. Zostaje 8 wpisów `high` z notą i bez dowodu oraz błędne kategorie Docplannera, Discourse AI i Infermedici (wiersze w Notion).
- ✅ **FAQ AI Act (`[slug].astro`):** do odpowiedzi dopisane „To ogólna informacja, nie porada prawna."; tekst edukacyjny dla `minimal` poprawiony — zamiast „nie nakłada żadnych obowiązkowych wymogów": brak obowiązków właściwych dla wysokiego ryzyka i przejrzystości (art. 50), nadal art. 4 (kompetencje w zakresie AI, w brzmieniu po Omnibusie z 27.07.2026) i RODO.

### Decyzje
- Wpisy z `ai_act_risk = NULL` nadal nie pokazują ani etykiety AI Act, ani pytania FAQ (stan „Nie oceniono" na froncie odrzucony, decyzja Pabla 20.11).

### Następny krok
- Po deployu sprawdzić FAQ na stronie z oceną `minimal`.

## [v0.50] — 2026-11-20 (wieczór)

### Zrobione
- ✅ **Dwie nowe kategorie (ADR-016):** „Narzędzia dla programistów i agentów AI" (73 wpisy) i „Spotkania i rozmowy" (11); Infermedica i Docplanner do „Obsługi klienta" (2). Razem 86 zatwierdzonych wpisów przeniesionych migracją `014_new_categories_dev_meetings.sql` (asercje liczb w bloku `DO`, zastosowana przez Supabase MCP; kontrola po: Automatyzacja procesów 36, Zarządzanie projektami 29, Obsługa klienta 29, Sprzedaż i CRM 22, HR 19, reszta bez zmian; razem 371).
- ✅ **Potok:** nowe nazwy w `PIPELINE_CATEGORIES` (`pipeline.php`) i w prompcie `openai.php` (z jednozdaniowym opisem, co wchodzi do każdej z nich). Normalizator kategorii przetestowany na nowych nazwach (pełne, bez diakrytyków, prefiks).
- ✅ **Frontend:** ikony, kolory (indigo i fuchsia, w największych lukach koła barw) i ramki hover kafli na stronie głównej (12 kafli, siatka 3 kolumn = 4 pełne rzędy). `astro check`: te same 6 błędów `gtag` w `Layout.astro` co przed zmianą, nic nowego.

### Decyzje
- ADR-016. Zdrowie i edukacja bez własnej kategorii.

### Następny krok
- Po deployu sprawdzić stronę główną (12 kafli), `/kategoria/programisci-agenci-ai/` i `/kategoria/spotkania-rozmowy/` oraz sitemapę (+2 URL-e).
- Rozważyć w ADR-011/przy checkpoincie, czy kategoria dla programistów to docelowy odbiorca portalu.

---

## [v0.51] — 2026-11-25

### Zrobione
- ✅ **Odrzucone dwa wpisy (decyzja Pabla, zadanie #24):** Otis (`otis`) i Marker (`marker`), `status = 'rejected'` przez Supabase MCP. `ai_act_risk` zostaje NULL; powód i data dopisane do `compliance_evidence.ai_act_risk.note` (`value` i `checked` bez zmian). Zatwierdzonych po zmianie: 378 (przed: 380).
  - **Otis:** agent ogólnego użytku (research, pisanie, dokumenty, kod) dla pojedynczej osoby. Na stronie producenta i w pobranej treści repo nie znaleziono oferty dla firm ani cennika. Przypadek graniczny: przykłady na stronie są i służbowe, i prywatne.
  - **Marker:** usługa wdrożeniowa (zespół dostawcy buduje agentów u klienta). Marker Manager jest opisany jako część tej usługi. Na stronie głównej tylko „Book a call”, bez cennika; `pricing_model = freemium` nie miał potwierdzenia.

### Odkrycia / problemy
- Indeks wyszukiwarki pokazywał starsze hasło Otisa („Your personal AI agent…”) niż obecna strona („The agent for everyday work.”). Treść strony sprawdzona w przeglądarce; proste pobranie `triangllabs.ai/otis` zwraca tylko metadane.

### Decyzje
- Dwie decyzje jednostkowe, **nie** reguła dla całych klas (usługi wdrożeniowe, narzędzia dla pojedynczych osób). Klasy zostają na przegląd próby z ADR-017 pkt 11.

---

## [v0.52] — 2026-11-25

### Zrobione
- ✅ **Odrzucony wpis Airdows (`airdows`, decyzja Pabla, zadanie #29):** `status = 'rejected'` przez Supabase MCP. `ai_act_risk`: `minimal` → NULL (wartość sprzed migracji `011`, bez dowodu); w `compliance_evidence.ai_act_risk` zapisane `value: null`, adres, powód i data, `compliance_checked_at = 2026-11-25`. Zatwierdzonych po zmianie: 377 (przed: 378); kontrola „dowód ≠ kolumna”: 0 wierszy.
  - **Powód:** przesyłanie plików między urządzeniami z przeglądarki. W przeczytanej treści brak wzmianki o AI, a na stronie głównej brak oferty dla firm i cennika. Sprawdzone: strona główna; `/app`, `/en/android-to-pc` i README na GitHubie tylko z fragmentów wyszukiwarki. Polityka prywatności niesprawdzona.
  - Wiersz w `scrape_queue` bez zmian (`published`).

### Decyzje
- Decyzja jednostkowa, **nie** reguła dla klasy. Sam brak AI nie przesądzał (katalog obejmuje też SaaS). Klasy zostają na przegląd próby z ADR-017 pkt 11.

---

## [v0.53] — 2026-11-26

### Zrobione
- ✅ **Partia katalogu (zadanie #385): 15 wpisów sprawdzonych, zapis po „ok” Pabla przez Supabase MCP.** 10 z kolejki `ai_act_risk` bez dowodu (heygen, veryfi, replit, finseo, flank, legalfly, hornetsecurity, sosafe, make-integromat, rossum) i 5 z moderacji 18–25.11 pod reguły B (microsoft-365-copilot, wispr-flow, tellent-recruitee, agicap, yokoy).
- **Zmiany wartości:** `rodo_compliant` ✓ → NULL: veryfi, legalfly (podstawy prawne nieprzypisane do celów, brak publicznego DPA). `dpa_available` ✓ → NULL: agicap (DPA opisane, nieudostępnione; jak decagon). `eu_data_hosting` NULL → ✓: flank (hosting w UE wg DPA; podprzetwarzający modeli także poza UE, opisane w dowodzie). `ai_act_risk` `minimal` → `high`: sosafe (wskaźniki ryzyka pojedynczych osób, ADR-014).
- **Replit:** `pricing_model` freemium → paid (darmowy Starter niedostępny dla nowych użytkowników), poprawiony opis; DPA dotyczy planów Pro i Enterprise, nie Teams.
- **Yokoy → „Perk (dawniej Yokoy)”:** yokoy.io przekierowuje na perk.com. Zmienione: nazwa, `website_url`, logo (favicon perk.com), tagline, opis; slug i `best_for_pl` bez zmian. Dowody RODO i DPA oparte na publicznym DPA Perk; hosting UE zostaje NULL (Szwajcaria i możliwe przetwarzanie globalne); `paid` (decyzja Pabla; Starter tylko do podróży opisany w tekście).
- **Dowody i notki:** dowód `ai_act_risk` i publiczna notka dla 13 wpisów; tellent-recruitee dostał brakującą notkę przy `high` (oceny nie sprawdzano ponownie); wispr-flow tylko odświeżony dowód RODO. Dowody RODO ✓ wskazują warunek reguły B.
- **Kontrole po zapisie:** „dowód ≠ kolumna” 0, DPA/hosting UE bez dowodu 0, kolejka `ai_act_risk` bez dowodu 174 → 161; zatwierdzonych 378.

### Decyzje
- sosafe `high`; hornetsecurity `minimal` z notką (ocena wg produktu głównego; moduł szkoleniowy ma Employee Security Index); flank i rossum `minimal` jako przypadki graniczne; microsoft-365-copilot `minimal` (ogólny asystent).

### Nie sprawdzone ponownie
- Hosting UE: legalfly, make-integromat, microsoft-365-copilot, wispr-flow, tellent-recruitee. Rossum i hornetsecurity: tylko `ai_act_risk`. PDF DPA Make i Tellent: treści nie czytano.

---

## [v0.54] — 2026-11-26

### Zrobione
- ✅ **Docplanner (ZnanyLekarz): tagline i opis zgodne z funkcjami Noa (zadanie #16, po „ok” Pabla).** Zmiana w Supabase (`tagline_pl`, `description_pl`). Poprzedni opis przypisywał AI przypomnienia, grafik i analizę opinii; w sprawdzonych źródłach AI dotyczy notatek z wizyt i obsługi telefonów (Noa Booking). Usunięte też „polska”, bo pochodzenia firmy nie sprawdzano. `best_for_pl`, `ai_act_risk` i dowody bez zmian.
- **Sprawdzone:** pro.znanylekarz.pl/cennik/znanylekarz-dla-placowek, pro.znanylekarz.pl/rozwiazania/placowki, help.docplanner.com (artykuł o Noa Booking), noa.ai/pl i noa.ai/pl/cennik.

### Odkrycia / problemy
- noa.ai/pl i noa.ai/pl/cennik oznaczają Noa Booking jako „wkrótce”, a centrum pomocy i cennik ZnanyLekarz Pro opisują go jako dostępny w płatnych planach. Opis go uwzględnia.

### Uzupełnienie (zadanie #16, decyzje Pabla)
- ✅ `website_url`: `docplanner.com` → `https://pro.znanylekarz.pl/` (polska strona dla lekarzy i placówek); logo bez zmian.
- `pricing_model` zostaje `paid`: darmowy profil podstawowy placówki w cenniku nie obejmuje rezerwacji online, przypomnień, grafiku ani Noa (niedostępność odczytana z tabeli porównania). Cennika dla pojedynczych lekarzy nie pobierano.
- Nowy tagline i opis sprawdzone przez Pabla na produkcji.

---

## [v0.55] — 2026-11-28

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** Pablo odrzucił w panelu dwa wpisy: Stacktrace (duplikat zatwierdzonego `stacktrace`) i Cloudless AI (B2C). Z przejrzanych wpisów odrzuconych przez AI żadnego nie przywrócono (Form Action Store niezweryfikowany).
- ✅ **Depost AI (`depost-ai`), poprawki po „ok” Pabla przez Supabase MCP:** `website_url`, logo, opis i „najlepsze dla”; `pricing_model` freemium → paid (7 dni próby z kartą, brak darmowego planu), `price_note`; RODO ✓, DPA ✓, hosting UE ✗, AI Act `limited`, z dowodami i notką. Źródła: depost.ai, /dpa, /privacy.
- ✅ **3 wpisy z ręki (po „ok” Pabla), `source = 'manual'`:** Jamie (`jamie`; freemium; RODO ✓, DPA ✓, hosting UE ✓), Dastra (`dastra`; paid; RODO ✓, DPA NULL, hosting UE ✓), Giskard (`giskard`; freemium; RODO i DPA NULL, hosting UE ✓). AI Act: wszystkie trzy `minimal`.
- Po zmianach zatwierdzonych: 382.
- **Sprawdzone po deployu (Chrome):** 4 strony zwracają 200, mają „W skrócie” i przycisk do domeny dostawcy; są na stronach kategorii i w sitemapie. Slugi bez zmian, więc testu 404 nie było.

### Odkrycia / problemy
- Blokada duplikatów w `promote_scrape_to_tools()` porównuje tylko `tool_id` i `source_url`, więc duplikatu Stacktrace by nie zatrzymała.
- Giskard dodany jako `open_source`, potem zmieniony na `freemium` (decyzja Pabla): tekst FAQ dla `open_source` mówi o publicznym kodzie i bezpłatnym używaniu narzędzia, co nie pasowało do tego wpisu. Zmiana sprawdzona w bazie; na stronie pojawi się po następnym deployu.
- Tekst szablonu przy hostingu UE ✓ mówi o przetwarzaniu w UE. Giskard daje wybór UE lub USA, a Jamie podaje EOG i Szwajcarię.

### Nie sprawdzone
- Giskard: RODO i DPA. Dastra: DPA (warunków nie czytano). Otwarte punkty dopisane do zadania #6.

---

## [v0.56] — 2026-11-29

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** Pablo odrzucił w panelu Fleetlayer (bardzo wczesny projekt, prawdopodobnie jednego twórcy) i AI Object Remover (B2C). „Interactive model benchmarks”, odrzucony przez AI, nie został przywrócony. Scrapery 4/4 bez ostrzeżeń i błędów.
- ✅ **2 wpisy z ręki (po „ok” Pabla), `source = 'manual'`:** Sally (`sally`; paid; RODO ✓, DPA ✓, hosting UE ✓, AI Act `high`) i Bliro (`bliro`; paid; RODO ✓, hosting UE ✓, AI Act `limited`). Sally dostała `high` wg ADR-014, bo oficjalna strona dla sprzedaży pokazuje ocenę poszczególnych osób.
- ✅ **Bliro, DPA ✓ (uzupełnione po deployu):** przeczytany tekst DPA z trust.bliro.io (aktualizacja 22.10.2026). Dopisane notki: przy hostingu UE — opcjonalne wyszukiwanie w sieci (Microsoft Web IQ) nie jest ograniczone do regionu i obejmuje USA; przy AI Act — DPA przewiduje opcjonalną identyfikację mówcy po głosie.
- Po zmianach zatwierdzonych: 384.
- **Sprawdzone po deployu (Chrome):** strony Sally i Bliro zwracają 200, mają „W skrócie”, opis, przycisk do dostawcy, kafle zgodności i AI Act; są na stronach kategorii i w sitemapie. Przy Sally tekstu odpowiedzi FAQ o AI Act nie udało się odczytać (filtr narzędzia); w HTML potwierdzona obecność notki i zastrzeżenia. Nowe slugi, więc testu 404 nie było.

### Nie sprawdzone
- DPA ✓ dla Bliro na produkcji: pojawi się po następnym deployu.
- Bliro: klasyfikacji opcjonalnej identyfikacji głosowej wg załącznika III AI Act nie oceniano.

---

## [v0.57] — 2026-11-30

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** W kolejce 7 wpisów: Pablo zatwierdził Adject i Parallel AI, a odrzucił Velocity CMS (brak wbudowanej funkcji AI na stronie), Kogvio 2.0 (jeden twórca), Dekho UI Models (modele, nie produkt), Ottimo.AI (B2C) i Best Launch Directories (katalog). Z 2 odrzuconych przez AI (HeyDot, not24get.me) żadnego nie przywrócono. Scrapery 4/4 bez błędów.
- ✅ **Adject (`adject`, poprzednio `adject-30`), poprawki po „ok” Pabla przez Supabase MCP:** nazwa, link, logo, kategoria Marketing i content, opis, „Najlepsze dla”, `price_note`; freemium; RODO NULL, DPA NULL, hosting UE ✗, AI Act `limited`, z dowodami i notką.
- ✅ **Parallel AI (`parallel-ai-google-ads`, poprzednio `parallel-ai-for-google-ads`):** nazwa, link, logo, opis, „Najlepsze dla”, `price_note`; freemium → paid; RODO NULL, DPA NULL (na kontakt z producentem), hosting UE ✗, AI Act `limited`, z dowodami i notką.
- Po zmianach zatwierdzonych: 386.
- **Sprawdzone po deployu (Chrome):** obie strony zwracają 200, mają „W skrócie”, przycisk do dostawcy, kafle zgodności i AI Act; w HTML są notka i zastrzeżenie. Są na stronie kategorii i w sitemapie. Stare slugi zwracają 404. Potwierdzone też zaległe z poprzednich dni: DPA ✓ u Bliro i cena Freemium u Giskarda.

---

## [v0.58] — 2026-12-01

### Zrobione
- ✅ **Potwierdzona interpretacja „wariantu B" dla 12 odrzuconych wpisów RODO (zadanie #59).** Pablo jawnie potwierdził: pełna reguła B (ADR-013) + dowód w `compliance_evidence` niezależnie od wyniku, w tym trzy korekty z ✓ (`fello-ai` → ✗, `mailadept` i `rewatch` → NULL). Dopisek w ADR-013 (DECISIONS.md), bez zmian w bazie i w kodzie.
- Przed dopiskiem sprawdzony stan 12 wpisów w bazie (tylko odczyt): wszystkie `rejected`, `compliance_checked_at` = 2026-11-16, rodo ✓ 6 / ✗ 1 / NULL 5; dla `rodo_compliant` wartość kolumny = `value` dowodu we wszystkich 12 (DPA i hosting UE nie były w tej sesji ponownie porównywane).

### Odkrycia / problemy
- Dotąd ADR-013 opisywał „wariant B" jako decyzję Pabla, a CHANGELOG v0.45 jako niepotwierdzoną interpretację. Dopisek z 1.12 to rozstrzyga; starego tekstu nie zmieniano (dokumenty append-only).

### Następny krok
- Bez zmian względem karty projektu: #385 (16 niedokończonych dowodów ze wspólnej listy do 3.12).

---

---

## [v0.59] — 2026-12-01

### Zrobione
- ✅ **Poradnik „Czy Twój agent AI z Gmail lub Drive podpada pod zasadę Google MCP od 1 lutego 2027?" (zadanie #419, ADR-018).** Jedna statyczna strona `/poradniki/google-mcp-agenci-ai/`: pięć pytań „czy mnie to dotyczy" (akordeon + `FAQPage` z tej samej tablicy), tabela „zwykła automatyzacja / agent AI", lista rzeczy do zrobienia przed 1.02.2027, sekcja „Czego źródła nie rozstrzygają", sześć linków do źródeł (Google, n8n), schema `Article`. Informacja ogólna, nie porada prawna; stan na 1.12.2026.
- Sprawdzone lokalnie: `astro check` bez błędów w nowym pliku (6 starych błędów typowania `window.gtag` w `Layout.astro`, niezwiązanych), render strony, meta, JSON-LD.

### Odkrycia / problemy
- Brak sekcji poradników w serwisie: „bez kodu" z zadania nie dało się utrzymać; wybrano jedną stronę bez mechanizmu bloga (ADR-018).
- Strona nie ma linków przychodzących poza sitemapą. Zgłoszenie indeksowania w GSC i ewentualne linkowanie wewnętrzne po decyzji Pabla.
- Stopka zduplikowana już w 7 plikach (było 6).

### Następny krok
- 7.12: sprawdzić, czy n8n (węzeł Gmail, MCP Client) wymaga zmian, i zaktualizować zdania o n8n.
- 10.01.2027: kontrola GSC (poniżej 10 kliknięć: koniec tematu).

---

## [v0.60] — 2026-12-02

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** Do 20:28 czasu polskiego żaden scraper tego dnia nie ruszył, więc po „ok” Pabla wszystkie cztery uruchomione ręcznie (`workflow_dispatch`). 6 wpisów w kolejce, duplikatów po nazwie i adresie w `tools` nie znaleziono.
- ✅ **Atelier Social** (odrzucony przez AI, fałszywy negatyw) przywrócony i poprawiony (`atelier-social`, poprzednio `atelier-social-mcp`): nazwa, link, logo, opis, „Najlepsze dla”, `price_note`; freemium → paid; RODO, DPA i hosting UE NULL, AI Act `limited`, z dowodami i notką.
- ✅ **Odrzucone (5):** StoreBuilder AI (gotowe sklepy dropshippingowe dla początkujących), Everygen AI (nakładka na modele wideo i obrazu, B2C), Compunity (lokalne wyszukiwanie plików do użytku osobistego, interfejs po niemiecku), Warpspec (wpis na blogu o własnym narzędziu jednej osoby), Amazon Ergo (model, nie produkt).
- Po zmianach zatwierdzonych: 393.
- **Sprawdzone po deployu (Chrome):** `/narzedzia/atelier-social/` zwraca 200, ma logo, „W skrócie”, kafle zgodności i AI Act; stary slug 404. Ten deploy objął też zapisane wcześniej w bazie zmiany z drugiej partii #385 (Docsumo, Finseo, Glean, Hornetsecurity); tych stron nie sprawdzano.

### Odkrycia / problemy
- Uruchomienia z harmonogramu GitHub Actions się opóźniały; 2.12 od 16:26 UTC trwał też incydent po stronie GitHub (nie tłumaczy braku uruchomień wcześniej w ciągu dnia).
- YC: 1 błąd (timeout `sb_get` przy sprawdzaniu duplikatu, larkagents.com). Bez skutku: Lark jest już w katalogu.

## [v0.61] — 2026-12-02

### Zrobione
- ✅ **404 w GSC porównane z backupem z 09.09 (zadanie #342).** Wszystkie 404 na stronach narzędzi są poprawne; szczegóły w `docs/SEO.md`, sesja 2026-12-02.
- ✅ **Backup `~/backup-orphaned-20260909/` (40 katalogów, 496 KB) skasowany** na serwerze przez Pabla; `ls` potwierdza, że nie istnieje. Zamyka punkt otwarty od v0.11.
- Kod i strona bez zmian.

## [v0.62] — 2026-12-02

### Zrobione
- ✅ **Ocena mapowań „Kategoria prawie zgodna z listą” (zadanie #138; reguła z v0.39, `d52133a`). Decyzja Pabla: reguła zostaje, kod bez zmian.**
  Od wdrożenia dwa mapowania w `activity_log`, oba z Product Hunt i oba „Cyberbezpieczeństwo” → „Cyberbezpieczeństwo AI”:
  PasteGuard for Mac (4.11, trafne) i UndoGuard (20.11, wierne kategorii podanej przez model; sama kategoria dyskusyjna).
  Oba wpisy odrzucone w moderacji, więc katalog się nie zmienił. W tym czasie do `scrape_queue` trafiło 130 wierszy z HN,
  BetaList i Product Hunt, bez żadnego odrzucenia „Kategoria spoza listy”.
- **Surowej kategorii z modelu nie zapisujemy** w `scrape_queue` (rozważane 19.11): surowa i zmapowana wartość są w komunikacie w `activity_log`.

### Odkrycia / problemy
- Próba jest mała i obejmuje tylko wariant „Cyberbezpieczeństwo”, więc nie mówi nic o innych dopasowaniach (np. „Finanse”).
- Kategorię z modelu nadal trzeba sprawdzać w moderacji. UndoGuard (proxy do cofania działań agentów AI, oceniony po opisie
  z Product Hunt) pasowałby dziś raczej do „Narzędzi dla programistów i agentów AI”; ta kategoria weszła 20.11 po jego zescrapowaniu.

---

## [v0.63] — 2026-12-02

### Zrobione
- ✅ **Poprawki poradnika Google MCP (zadanie #419)** po porównaniu strony z pełnym tekstem źródeł (Chrome, nie podsumowania):
  wymóg MCP i limit REST zawężone do zewnętrznych agentów (wg strony o limitach); dopisana sprzeczność z Addendum, który
  wyjątku dla użycia wewnętrznego nie zawiera; dopisane, że Addendum obejmuje też narzędzia sterowane przez model AI;
  zakazy z Addendum dotyczą także zwykłej automatyzacji; warunki wyjątku „internal use”; nowy klient OAuth, gdy opcji
  agentowej nie da się włączyć; opłaty MCP od pierwszego żądania; 30 dni nie dotyczy danych użytkownika.
- ✅ Ze strony zdjęte słowa „i zweryfikowano przez redakcję” do czasu przeczytania źródeł przez Pabla (ADR-018).
  Informacja o przygotowaniu z pomocą AI zostaje.

### Odkrycia / problemy
- Tekst z 1.12 powstał z podsumowań stron i w kilku miejscach mówił za szeroko lub pomijał warunki.
- Release notes (24.11) i strona o limitach różnią się zakresem wymogu MCP; strona o limitach i Addendum też.

### Następny krok
- Pablo: przeczytać źródła, potem przywrócić zdanie o weryfikacji.
- 7.12: n8n (węzeł Gmail, MCP Client).

---

---

## [v0.64] — 2026-12-02

### Poradnik Google MCP: sprawdzenie n8n (#419)

- Sprawdzone w kodzie n8n (commit `c268420`, 2.12): węzeł MCP Client Tool ma transport HTTP Streamable; poświadczenie MCP OAuth2 po wyłączeniu „Register Client Automatically” przyjmuje ręcznie klienta OAuth; klient MCP tworzony jest z `capabilities: {}`, czyli bez obsługi form elicitation.
- Sprawdzone na stronie Google „MCP server tools”: dla klientów bez form elicitation jest punkt `/mcp/v1self`; w Gmail `send_message`, `reply` i `forward` są tylko w `/mcp/v1`.
- Na stronie: nowy punkt 3 checklisty, przeredagowany ostatni punkt „Czego źródła nie rozstrzygają”, dwa nowe źródła.
- Nie sprawdzone: działające połączenie n8n z Gmail MCP, lista gotowych serwerów MCP w n8n, zachowanie `/mcp/v1` przy kliencie bez potwierdzeń, osobny moduł „Agents” w n8n. Oficjalnego stanowiska n8n o Addendum nie znaleziono.

---

## [v0.65] — 2026-12-03

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** Do ok. 20:30 czasu polskiego Hacker News, BetaList i Product Hunt nie ruszyły z harmonogramu, więc po „ok” Pabla wszystkie cztery scrapery uruchomione ręcznie (`workflow_dispatch`). 2 wpisy w kolejce, 0 odrzuconych przez AI, duplikatów po nazwie i adresie w `tools` nie znaleziono.
- ✅ **Waku Memory** (`waku-memory`, poprzednio `waku-agent`): nazwa, link, logo, cena, opis, „Najlepsze dla”; hosting UE ✗ (dane w USA), RODO i DPA NULL, AI Act `minimal`, z dowodami.
- ✅ **Chui** (`chui`): link, logo, cena, opis, „Najlepsze dla”; RODO ✓, DPA ✓, hosting UE NULL, AI Act `minimal` (rozpoznawania mówców wg załącznika III nie oceniano), z dowodami.
- Po zmianach zatwierdzonych: 395.
- **Sprawdzone po deployu (Chrome):** `/narzedzia/waku-memory/` i `/narzedzia/chui/` zwracają 200, mają logo, „W skrócie” i kafle zgodności; `/narzedzia/waku-agent/` 404.

### Odkrycia / problemy
- Harmonogram GitHub Actions spóźnia się coraz bardziej. Start Hacker News (cron 0:00 UTC = 1:00 czasu polskiego): 27–30.11 ok. 6:50–8:00, 1.12 15:34, 2.12 21:20, 3.12 do ok. 20:30 brak. Przyczyny nie ustalono; na razie ręczne uruchomienie przy moderacji, bez osobnego zadania.

---

## [v0.66] — 2026-12-03

### Poradnik Google MCP: weryfikacja przez redakcję (#419)

- Pablo przeczytał źródła Google w oryginale (Addendum, quota-usage-tiers, quota-dashboard, configure-mcp-server, release notes 12.10 i 24.11, mcp-server-tools) i nie zgłosił uwag.
- Na stronę wróciły słowa „i zweryfikowano przez redakcję” (ADR-018). Reszta treści i data „stan na 2 grudnia 2026” bez zmian.
- URL zgłoszony do indeksowania w GSC. Cała domena, 28 dni od 4.11: 4 kliknięcia / 298 wyświetleń (28 dni do 8.10: 8 / 477).

---

## [v0.67] — 2026-12-03

### SEO: hipoteza „regeneracja 13–19.09 → spadek wyświetleń” odrzucona (#352)

- Porównanie GSC (8–21.09 vs 25.09–8.10): bez wyświetleń zostało 19 z 23 regenerowanych stron (83%) i 79 z 90 pozostałych stron narzędzi (88%).
- 72% ubytku netto przypada na strony, których nie regenerowano.
- Przyczyna spadku nadal nieustalona. Bez zmian w kodzie i treściach; szczegóły i ograniczenia: `SEO.md`, sesja 2026-12-03.

---

## [v0.68] — 2026-12-04

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 1 wpis w kolejce, 0 odrzuconych przez AI. **Overseer AI** odrzucony (B2C; oceniony po opisie źródłowym z BetaList, strony nie sprawdzano). Przebiegi wszystkich czterech źródeł bez błędów.
- ✅ **2 wpisy z ręki (po „ok” Pabla), `source = 'manual'`, kategoria „Spotkania i rozmowy”:** Claap (`claap`) i MeetGeek (`meetgeek`); oba freemium, RODO ✓, DPA ✓, hosting UE ✓, AI Act `high`, z dowodami i notkami. MeetGeek jest bliżej granicy: `high` na podstawie opisanych przez producenta raportów i ocen coachingowych per handlowiec (ADR-014 pkt 3).
- Po zmianach zatwierdzonych: 397.
- **Sprawdzone po deployu (Chrome):** `/narzedzia/claap/` i `/narzedzia/meetgeek/` zwracają 200, mają logo, „W skrócie”, kafle zgodności i notkę AI Act; są na stronie kategorii i w sitemapie. Nowe slugi, więc testu 404 nie było.

### Nie sprawdzone
- Ceny, funkcje i podstawy oceny AI Act znane ze streszczeń stron i wyników wyszukiwania; w Chrome czytane na stronach tylko DPA obu narzędzi i wybór regionu w MeetGeek.
- Obsługi języka polskiego nie potwierdzono (przeczytane strony jej nie wymieniają).

---

## [v0.69] — 2026-12-04

### Zrobione
- ✅ **16 „niedokończonych dowodów” z #385 domkniętych (1.12 i 4.12), zmiany w bazie po „ok” Pabla.** To pola, które miały wpis w `compliance_evidence`, choć weryfikacji nie dokończono.
- **Nowe wartości:** RODO ✓: Docsumo, Attest, edrone, Rossum. DPA ✓: Caveman, Codility, edrone. Hosting UE ✓: Attest, Codility, Mistral AI, Teamtailor. Hosting UE ✗: Replit, Ashby.
- **Zostało puste:** hosting UE: Finseo, Glean; RODO i DPA: Hornetsecurity (PDF-y nieczytelne, niedokończone wpisy usunięte), Ashby, Parloa; DPA: folk CRM; RODO: Trident.
- **Poprawki przy okazji:** opisy Ashby, folk CRM i Mistral AI; Attest: adres `askattest.com`, logo, przecinek w opisie; Replit: „najlepsze dla”.
- **Reguła:** w `docs/COMPLIANCE-EVIDENCE.md` dopisane, że niedokończona weryfikacja nie liczy się jako sprawdzone pole i nie dostaje wpisu w dowodach.

### Odkrycia / problemy
- **Codility, hosting UE ✓ (decyzja Pabla):** region UE do wyboru, choć bez wyboru domyślny jest USA.
- **Mistral AI, hosting UE ✓:** centrum pomocy mówi o EOG, nie o samej UE; przy części funkcji możliwy czasowy transfer poza UE.
- **edrone:** DPA i RODO ✓ na podstawie strony DPA producenta; treści pliku PDF nie otwierano.
- **Rossum:** według polityki prywatności przesłane dokumenty mogą służyć także do trenowania AI (w katalogu nie ma na to pola).

---

## [v0.70] — 2026-12-04 — potok: filtr B2C i „uncensored” (#314)

### Zrobione
- ✅ **Filtr treści w scraperze** (`2edc5e3`): twarda lista fraz i osobne zapytanie `gpt-4o-mini` dla wpisów uznanych za produkt, we wszystkich 4 źródłach. Trafienie → `ai_rejected` + `error_msg = 'Filtr: …'`.
- ✅ **Decyzja Pabla (wariant A):** B2C to wyraźny użytek osobisty; generatory dla twórców zostają w kolejce.
- ✅ **Test** na jednorazowej gałęzi `eval/314` (GitHub Actions, dwa przebiegi): 0 odrzuceń wśród 141 dobrych, 16 granicznych i 96 innych ręcznie odrzuconych; AvantaGPT złapany; wyraźne B2C 9/16 i 8/16.
- ✅ **Smoke test na produkcji:** 4 scrapery bez błędów, 4 nowe wpisy przeszły przez filtr.

### Odkrycia / problemy
- Pole dodane do głównego promptu opisów łapało tylko 5/16 B2C i przepuściło AvantaGPT, stąd osobne zapytanie (zmiana względem planu, zaakceptowana).
- AvantaGPT w opisie z feedu nie ma słów „uncensored” ani „WormGPT” (jest „unrestricted AI”), więc sama lista fraz by go nie złapała.
- Samo „jailbreak” nie jest twardą blokadą: odrzucałoby narzędzia ochronne.
- Z samym tytułem (HN) lub tagline (PH) filtr nie złapał żadnego z 5 przykładów B2C.

---

## [v0.71] — 2026-12-05

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 4 wpisy w kolejce, wszystkie odrzucone: Propello, Offlane AI i 1send (pojedynczy twórcy), Pushq (bez AI). Odrzucone przez AI: 0. Przebiegi wszystkich czterech źródeł bez błędów.
- ✅ **2 wpisy z ręki (po „ok” Pabla), `source = 'manual'`, kategoria „HR i rekrutacja”:** Traffit (`traffit`) i eRecruiter (`erecruiter`), oba polskie, płatne, AI Act `high`, z dowodami i notkami. Traffit: RODO ✓, DPA ✓, hosting UE ✓ (zapis o EOG). eRecruiter: RODO ✓, hosting UE ✓ (zapis o jurysdykcji PL/DE/LU/IE), DPA NULL z dowodem `value: null` — decyzja Pabla: regulamin testowy wymienia umowę powierzenia jako załącznik, ale jej treści nie znaleziono.
- Po zmianach zatwierdzonych: 399.
- **Sprawdzone po deployu (run 47561505394, Chrome):** `/narzedzia/traffit/` i `/narzedzia/erecruiter/` zwracają 200, mają logo, „W skrócie”, kafle zgodności i notkę AI Act; są na stronie kategorii i w sitemapie. Nowe slugi, więc testu 404 nie było.

### Nie sprawdzone
- Interfejsu i wsparcia po polsku nie potwierdzano (pola puste).
- Treść załącznika nr 2 i załącznik nr 1 regulaminu testowego eRecruitera znane tylko ze streszczeń narzędzia do pobierania stron.

---

## [v0.72] — 2026-12-06

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 3 wpisy w kolejce (2 `ai_done`, 1 `ai_rejected`), wszystkie odrzucone po sprawdzeniu stron w Chrome: D20 Bench (benchmark modeli w D&D, nie narzędzie dla firm), Spyfolio (B2B, ale premiera na Product Hunt tego dnia, polityka prywatności bez podmiotu prawnego, DPA i hostingu), Keep the AI Polish / Original Thinking (statyczna strona dla autorów postów, odrzucenie przez AI słuszne, brak fałszywych negatywów). Brak duplikatów w `tools`.
- ✅ **2 wpisy z ręki (po „ok” Pabla), `source = 'manual'`, kategoria „Spotkania i rozmowy” (najmniej wpisów, 16):** Noota (`noota`, FR) i HappyScribe (`happyscribe`, IE), oba freemium, z dowodami z oficjalnych stron (odczyt 6.12). Noota: RODO ✓ (reguła B, warunek 2), DPA NULL (na żądanie w Trust Center), hosting UE ✓ (tryb „Noota Europe” domyślny), AI Act `high` (Scorecard i moduł rekrutacyjny punktują kandydatów, ADR-014/015). HappyScribe: RODO ✓ (warunek 2), DPA NULL (przycisk „Request a DPA”, /dpa zwraca 404), hosting UE NULL (decyzja Pabla: pliki domyślnie w UE, ale funkcje AI korzystają z dostawców spoza UE na SCC, przetwarzanie AI wyłącznie w UE dopiero w Enterprise), AI Act `minimal`.
- Po zmianach zatwierdzonych: 401. Zapytanie kontrolne zgodności dowodów z kolumnami: 0 wierszy.
- **Sprawdzone po deployu (run 47668360248, `workflow_dispatch`, Chrome):** `/narzedzia/noota/` i `/narzedzia/happyscribe/` zwracają 200, mają „W skrócie” i kafle zgodności zgodne z bazą; są na stronie kategorii i w „Podobnych narzędziach”. Nowe slugi, więc testu 404 nie było.

### Nie sprawdzone
- Interfejsu i wsparcia po polsku nie potwierdzano (pola puste).
- HappyScribe: ocena AI Act `minimal` opiera się na stronie głównej, cenniku i stronie bezpieczeństwa, nie na przeglądzie całego serwisu.

---

## [v0.73] — 2026-12-09

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 3 wpisy w kolejce od 8.12 (1 `ai_done`, 2 `ai_rejected`), żaden nie dodany: Invenio (narzędzie jednego twórcy, strony produktu nie otwierano), Nano Banana 3 (model) i Career Visibility Report (B2C), oba ocenione po opisie. Brak fałszywych negatywów. Przebiegi wszystkich czterech źródeł bez błędów.
- ✅ **2 wpisy z ręki (po „ok” Pabla), `source = 'manual'`:** Aikido (`aikido`, BE, „Cyberbezpieczeństwo AI”, freemium) i Demodesk (`demodesk`, DE, „Spotkania i rozmowy”, płatny), z dowodami i notkami AI Act (odczyt 9.12). Aikido: RODO ✓, DPA ✓ (strona z przyciskiem pobrania PDF; treści nie otwierano), hosting UE ✓ (wybór regionu przy rejestracji), AI Act `minimal`. Demodesk: RODO ✓, DPA NULL (w Trust Center po „Request access”), hosting UE ✓ (AWS i Google Cloud we Frankfurcie, Azure w Szwecji), AI Act `high` (AI Coach ze scorecardami, ADR-014).
- Po zmianach zatwierdzonych: 407.

### Nie sprawdzone
- Interfejsu i wsparcia po polsku nie potwierdzano (pola puste).
- Cena płatnych planów Aikido pochodzi z kopii strony cennika w narzędziu do pobierania stron.

---

## [v0.74] — 2026-12-10

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 8 wpisów w kolejce od 9.12 (6 `ai_done`, 2 `ai_rejected`), 2 dodane: Tavus (`tavus`) i camelRun (`camelrun`), oba w „Narzędzia dla programistów i agentów AI”. Odrzucone: AI Search Console (funkcja Writesonic, który jest w katalogu), Creatide AI (nakładka na cudze modele), Programmable Tooltip (jedna osoba), Ideogram 4.6 Dev (model). Odrzucenia AI (Gemini Minis, Modeling Kernel) słuszne. Przebiegi wszystkich czterech źródeł bez ostrzeżeń i błędów.
- ✅ **Poprawki w rekordach z potoku:** link i logo producenta zamiast Product Hunt, opisy, cena, dowody i notki AI Act. Tavus: RODO ✓, DPA ✓ (własne, wersja 1.12.2026), hosting UE ✗ (przetwarzanie w USA), AI Act `limited`, freemium. camelRun: RODO i DPA NULL, hosting UE ✗ (AWS w USA), AI Act `minimal`, płatny.
- ✅ **`writesonic`:** cena freemium → płatny (cennik: tylko 7 dni próbnych), nowy opis (widoczność marki w odpowiedziach AI).
- Po zmianach zatwierdzonych: 409.

### Nie sprawdzone
- Tavus: listy podprocesorów w Trust Center (dostęp na prośbę) nie otwierano.
- Interfejsu i wsparcia po polsku nie potwierdzano (pola puste).
- `writesonic` ma `ai_act_risk = minimal` bez dowodu; przy obecnej funkcji do ponownej oceny.

---

## [v0.75] — 2026-12-10

### Zrobione
- ✅ **`writesonic`:** AI Act `minimal` → `limited` (po „ok” Pabla), z notką i dowodem (generowanie treści jest częścią głównego produktu, ADR-015). Zamyka ostatni punkt z „Nie sprawdzone” w v0.74.

---

## [v0.76] — 2026-12-12

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 4 wpisy od 11.12, żaden nie dodany: Viral Video AI (B2C) i AI Agents Marketplace / TrillionAgent (katalog agentów), oba `ai_done`, ocenione po opisie; AI Era i „GPT-6.3 Astra i Gemini” (odrzucone przez AI słusznie, brak fałszywych negatywów). Przebiegi wszystkich czterech źródeł bez błędów.
- ✅ **2 wpisy z ręki (po „ok” Pabla), `source = 'manual'`, kategoria „Spotkania i rozmowy” (najmniej wpisów, 19):** Good Tape (`good-tape`, DK, płatny) i Amber Notes (`amber-notes`, NL, freemium), z dowodami z oficjalnych stron (odczyt 12.12). Good Tape: RODO ✓ (reguła B, warunek 1), DPA ✓ (opublikowane), hosting UE ✓, AI Act `minimal`. Amber Notes: RODO NULL (podstawy prawne tylko dla części celów, transfer przy płatnościach bez mechanizmu), DPA NULL (na prośbę), hosting UE ✓, AI Act `minimal`.
- Po zmianach zatwierdzonych: 413. Dowody obu wpisów zgodne z kolumnami.

### Nie sprawdzone
- Stron producentów nie otwierano w przeglądarce; część odczytów z kopii narzędzia do pobierania stron.
- Interfejsu i wsparcia po polsku nie potwierdzano (pola puste). Amber Notes nie wymienia polskiego na stronie głównej.
- Good Tape: cennik w aplikacji pokazuje tylko „Free Trial” (1 godzina), FAQ nadal opisuje darmowy plan (3 transkrypcje miesięcznie); przyjęto `paid` wg cennika.

---

## [v0.77] — 2026-12-16

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 5 wpisów od 15.12 (22:04, po moderacji 15.12): BULX AI (`ai_done`, BetaList) odrzucony przez Pabla — jedna osoba, nisza inwestorów/traderów, rozliczenie kredytami; odrzucone przez AI słusznie: Stack Overflow for Agents (publiczna wymiana wiedzy w becie, nie produkt B2B), HeatmapSEO, Nuv1 (sprzęt B2C), Nemotron 3.5 Decision (model NVIDIA). Brak fałszywych negatywów.
- ✅ **2 wpisy z ręki (po „ok” Pabla), `source = 'manual'`, kategoria „HR i rekrutacja” (najmniej wpisów, 22):** Workable (`workable`, płatny od 299 USD/mies.) i HiBob (`hibob`, płatny, wycena indywidualna), z dowodami z oficjalnych stron (odczyt 16.12). Workable: RODO ✓, DPA ✓ (Data Processing Addendum), hosting UE ✗ (AWS/GCP/MongoDB w US East wg listy podprzetwarzających), AI Act `high` (Screening Agent ocenia kandydatów, Zał. III pkt 4). HiBob: RODO ✓, DPA ✓, hosting UE ✓ (AWS Irlandia i Niemcy), AI Act `limited` roboczo — do sprawdzenia w #385, czy funkcje Bob AI oceniają pracowników (Zał. III pkt 4b).
- Po zmianach zatwierdzonych: 419 (HR i rekrutacja: 24).

### Odkrycia / problemy
- `scrape_queue.processed_at` jest puste od sierpnia (2 z ok. 500 wierszy) — zgłoszone Pablowi, bez zadania.

### Nie sprawdzone
- Stron producentów nie otwierano w przeglądarce; odczyty z wyników wyszukiwania i kopii stron. Interfejsu i wsparcia po polsku nie potwierdzano (pola puste).
- Kenjo odrzucone jako kandydat z ręki: na stronie brak wyraźnej funkcji AI.

---

## [v0.79] — 2026-12-18

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 2 wpisy `ai_done` z 18.12 (BetaList), oba ❌: Bizzit AI (dane firm tylko US/UK/IN/CA; oceniony z wyników wyszukiwania), Appilite AI (premiera 17.12, agencja z Chennai, /pricing 404, brak informacji o RODO; strona sprawdzona w Chrome). Nowych odrzuconych przez AI brak.
- ✅ **Z ręki (po „ok” Pabla), kategorie z najmniejszą liczbą wpisów:** Hoxhunt (`hoxhunt`, Cyberbezpieczeństwo AI; Hoxhunt Oy, Finlandia; DPA art. 28, hosting EOG wg listy podprocesorów v1.0; AI Act `minimal` z zastrzeżeniem Zał. III pkt 4 — ocena reakcji pracowników) i Juro (`juro`, Prawo i compliance; Juro Online Ltd, Londyn, przedstawiciel w UE; DPA w umowie, AWS/MongoDB w EOG, Intercom i SendGrid w USA). Obie ceny: `paid`, wycena indywidualna. Dowody w `compliance_evidence` (odczyt 18.12).
- ✅ Deploy ręczny (workflow_dispatch), strony `/narzedzia/hoxhunt/` i `/narzedzia/juro/` sprawdzone w Chrome (pasek „Zgodność i dane” zgodny z bazą).
- Po zmianach zatwierdzonych: 422 (Cyberbezpieczeństwo AI: 24, Prawo i compliance: 24).

### Nie sprawdzone
- Interfejs i wsparcie po polsku dla Hoxhunt i Juro (pola puste). Region AWS Juro niepodany. Legora (`legora`) ma status `rejected` z wcześniejszej decyzji — nie wracano.

---

## [v0.78] — 2026-12-17

### Zrobione
- ✅ **Moderacja dzienna (zadanie #388).** 3 wpisy `ai_done` z 17.12: Autotouch AI dodany przez Pabla; Wisdom Table ❌ (B2C, rozmowy z „mędrcami” o życiu; strona sprawdzona w Chrome), Launch Roulette ❌ (agregator premier startupów). Nowych odrzuconych przez AI brak (BULX AI rozpatrzony 16.12).
- ✅ **Autotouch AI (`autotouch-ai`, Sprzedaż i CRM), poprawki po zatwierdzeniu (po „ok” Pabla):** cena `freemium` → `paid` (od 299 USD/mies., FAQ cennika: brak darmowego planu), nowy opis i „Najlepsze dla”, dowody z oficjalnych stron (odczyt 17.12): RODO NULL (Autotouch AI, LLC z Nowego Jorku; polityka bez sekcji RODO i SCC; dane prospektów z People Data Labs), DPA NULL (na żądanie), hosting UE ✗ (USA), AI Act `minimal` (szkice zatwierdza handlowiec).
- ✅ **Formularz:** 3 zgłoszenia odrzucone bez odpowiedzi — HProxy MCP (proxy/scraping), 一路API / yiluapi (pośrednik API, wymyślone nazwy modeli), HumanTone (humanizer tekstu AI, brak podmiotu prawnego).
- Po zmianach zatwierdzonych: 420 (Sprzedaż i CRM: 24).

### Nie sprawdzone
- Interfejsu i wsparcia po polsku Autotouch nie potwierdzano (pola puste). Launch Roulette oceniony z opisu źródłowego.

---

## [v0.80] — 2026-12-26

### Zrobione
- ✅ **Autopilot moderacji, etap 1 (ADR-019).** Zgłoszenie narzędzia z `/kontakt` trafia do `scrape_queue` zamiast na maila: `frontend/public/zglos.php`, sito `scraper/lib/submission_filter.php`, przebieg `scraper/process_submissions.php` co 2 godziny (`process-submissions.yml`), test na wcześniejszych decyzjach `scraper/eval/` (`eval-zgloszenia.yml`).
- ✅ Formularz: osobno „Zgłaszam narzędzie” (zasady, pola obowiązkowe, pułapka na boty, limit dzienny) i „Mam inną sprawę” (Web3Forms, jak dotąd).
- ✅ Panel: w Kolejce i „Odrzucone przez AI” widać powód (`error_msg`), a przy zgłoszeniach producenta, link do polityki/DPA i kontakt.
- ✅ Migracja `015_form_contacts.sql` i dopisek w polityce prywatności.
- ✅ Moderacja 26.12: Salesflare z ręki, Vasara z formularza; zatwierdzonych 436 (szczegóły: notatka wykonania #388).

---

```
## [v0.X] — [data]

### Zrobione
-

### Odkrycia / problemy
-

### Zmieniam podejście do
-

### Następny tydzień
-
```

---

*Aktualizuj co tydzień — 5 minut w niedzielę wieczorem.*
