# 📊 STATUS.md — aifirmy.pl
> Ostatnia aktualizacja: 2027-01-01 (tylko autopilot i kierunek, ADR-019/020)

> **Autopilot moderacji (ADR-019):** etap 1 (formularz → kolejka + sito) w kodzie od 26.12; etapy 2–4 (karty z dowodami, publikacja jednym kliknięciem, kandydaci) wstrzymane (ADR-020).

> **Teraz (ADR-021, zadanie #461):** test na `/kategoria/finanse/` — sekcja o programach księgowych z AI do dekretacji faktur, do 8.01.2027, potem powrót do utrzymania. Wpisy z ręki wstrzymane.

---

## 🚦 Status ogólny

| Element | Status |
|---|---|
| **Faza** | Projekt live, infrastruktura monetyzacji działa (Stripe + affiliate), przychód = 0 (stan na 20.09.2026). Katalog urósł z ~90 do **284 zatwierdzonych narzędzi** (stan bazy 20.09, po usunięciu 7 martwych/rebrandowanych wpisów w tygodniu 13–19.09); **309 zatwierdzonych na 11.10**. Ruch organiczny: wyświetlenia spadły od połowy września, kliknięcia płaskie (patrz "Trend ruchu" niżej). 4. źródło danych (YC-OSS) + 10. kategoria wdrożone. **Pipeline ETL w pełni zmigrowany z NiFi na GitHub Actions (PHP), NiFi zatrzymany (20.09).** |
| **Domena** | ✅ aifirmy.pl (Cyberfolks) + www→apex redirect (Cloudflare) |
| **Hosting** | ✅ Aktywny — Cyberfolks + Cloudflare |
| **Baza danych** | ✅ Supabase PostgreSQL (eu-central-1), 12 kategorii (od 20.11, ADR-016). ✅ RLS włączone na wszystkich tabelach `public` (od 29.10, ADR-012; patrz „RLS w Supabase”) |
| **Pipeline (scraping)** | ✅ 4 źródła: HN + BetaList + Product Hunt + YC-OSS API — **PHP + GitHub Actions** (`scraper/`), dwuwarstwowy filtr jakości. NiFi (lokalnie, Windows) zdecommissionowany 20.09, flow zachowany w repo jako historyczny fallback |
| **Frontend** | ✅ Kafle kategorii (10), ikony, trust badge'e, rozszerzone FAQ (RODO/DPA/EU/AI Act), AI-content disclosure, redesign karty i hero strony detalu (09.09), hero z wyróżnikiem RODO/AI Act/UE (13.09), tri-state RODO/DPA/EU hosting (14.09) i "Interfejs PL" (23.09), wyszukiwanie tekstowe na `/narzedzia/` (15.09), font Inter (19.09) |
| **Cloudflare** | ✅ SSL Full, CDN, DNS, Redirect Rules (www→apex) |
| **Panel admina** | ✅ PHP + Supabase REST API, "Odrzucone przez AI", "Zweryfikuj przez AI" (logo fix wdrożony), panel logów błędów (activity_log, 13.09), statystyki źródeł scrapowania (`admin/stats.php`, 02.11), modal edycji + wyszukiwanie/filtr/sortowanie w zakładce "Narzędzia" (15–19.09), "Znalezione sygnały" RODO/DPA/UE w weryfikacji (14.09) |
| **Monetyzacja** | ✅ Infrastruktura live: Stripe Live mode, checkout + webhook, email po zakupie — przychód = 0 na 2026-09-20 — sprzedaż Premium wstrzymana kill-switchem (`SALES_ENABLED=false`, 21.09, ADR-010) do czasu potwierdzenia z księgowym |
| **Affiliate** | ✅ ClickUp/PartnerStack aktywny |
| **Analytics** | ✅ Search Console (główne źródło prawdy) + AWStats; ⚠️ GA4 niewiarygodne (patrz niżej) |

---

## ✅ Tydzień 1-7 (do lipca 2026) — fundament

Strategia i nisza, baza danych (6→7 tabel), pipeline NiFi (3 źródła: HN/BetaList/Product Hunt), frontend Astro, monetyzacja Stripe, linki afiliacyjne (ClickUp/PartnerStack). Szczegóły w historii poniżej i w Notion.

---

## ✅ Pakiet poprawek 2 (lipiec 2026) — UX, jakość pipeline'u, panel admina

10/10 zadań zamkniętych: trust badge RODO/AI Act, FAQ szablonowe, sekcja "Podobne narzędzia", pole `best_for_pl`, kafle kategorii, ikony kategorii, większy panel karty, logo (favicon fallback), funkcja "Zweryfikuj przez AI", dwuwarstwowy filtr jakości pipeline'u (Show HN/Launch HN + `is_real_product`). Pełne szczegóły w Notion.

---

## ✅ Sierpień 2026 — naprawy fundamentu SEO i danych

**Martwa sitemapa (23.07)** — `@astrojs/sitemap` przypadkowo usunięty w `d0639c1`, sitemapa miała tylko 16 URL-i (seed z Tygodnia 2) zamiast ~90+. Naprawione, prawdopodobnie główna przyczyna słabej widoczności od startu.

**CHECK constraint blokował `ai_rejected` (23.07)** — kolumna `stage` w `scrape_queue` nie dopuszczała nowej wartości `ai_rejected`, wpisy odrzucane przez AI nie zapisywały się w ogóle. Naprawione przez `ALTER TABLE ... DROP/ADD CONSTRAINT`.

**Linki wewnętrzne bez ukośnika** — `CompanyCard.astro`, `[slug].astro`, kafle kategorii budowały linki bez trailing slash, generując zbędne przekierowania wykrywane przez Google jako "strona zawiera przekierowanie" (commit `9f2c7f1`). Naprawione we wszystkich 4 miejscach.

**Brak przekierowania www→apex (31.08)** — `www.aifirmy.pl` serwował treść bezpośrednio zamiast przekierować do wersji kanonicznej (mimo poprawnego `<link rel="canonical">`). Naprawione regułą Cloudflare Redirect Rules (301, `https://www.*` → `https://${1}`).

**Zgodność z AI Act — disclosure treści AI-generowanej** — sprawdzony stan prawny (polska ustawa o systemach AI, Dz.U. 2026 poz. 1003; obowiązki przejrzystości z art. 50 UE AI Act w mocy od 2.08.2026). Dodany disclaimer w stopce wszystkich stron + sekcja w polityce prywatności, niezależnie od pewności czy wyjątek "ludzka weryfikacja redakcyjna" formalnie chroni pipeline.

**Rozszerzone FAQ o RODO/DPA/EU hosting/AI Act (31.08, commit `6faf053`)** — dotychczasowe krótkie odpowiedzi FAQ zastąpione pełnymi wyjaśnieniami prawnymi (co oznacza RODO/DPA/przetwarzanie w UE w praktyce, pełny opis obowiązków dla każdego z 4 poziomów ryzyka AI Act). JSON-LD generowany automatycznie z tej samej tablicy `faqs` co widoczna treść — eliminuje ryzyko rozjazdu.

---

## ✅ Nowe źródło NiFi — YC-OSS API (30.08.2026)

**Kontekst:** pipeline HN/BetaList/Product Hunt dawał od tygodni słaby sygnał — typowo 1-3 zatwierdzone wpisy na 10-15 w kolejce, powtarzające się halucynacje (nieistniejące modele typu "GPT-5.5-Cyber"), generyczne opisy bez konkretnego produktu.

**Źródło:** yc-oss/api — niezależny, aktywnie utrzymywany projekt udostępniający pełną bazę firm Y Combinator jako statyczne pliki JSON, budowany z oficjalnego indeksu Algolia (nie scraping — zero ryzyka ToS). Endpoint: `https://yc-oss.github.io/api/tags/artificial-intelligence.json` (~900+ firm z tagiem AI).

**Dlaczego to działa lepiej:** każda firma przeszła realny proces finansowania YC (eliminuje kategorię "artykuł/esej" halucynacji), pole `website` zawsze wskazuje na prawdziwą domenę (nie na stronę launch-platformy), pola `one_liner`/`long_description` dają OpenAI prawdziwy tekst źródłowy zamiast zgadywania z samej nazwy.

**Architektura nowej gałęzi (NiFi, wersja historyczna — od 20.09 zastąpiona przez `scraper/sources/yc_oss.php`, patrz sekcja "Migracja pipeline'u" niżej):**
```
GenerateFlowFile (YC AI Trigger, cron 5:00)
  → InvokeHTTP (GET tags/artificial-intelligence.json)
  → SplitJson ($.*)
  → EvaluateJsonPath (yc_name, yc_website, yc_one_liner, yc_long_description, yc_launched_at, yc_batch, yc_slug)
  → RouteOnAttribute (nowa_firma: launched_at w ostatnich 90 dniach)
  → UpdateAttribute (hn_title=yc_name, hn_url=yc_website, hn_type=story,
     source_context=one_liner+long_description oczyszczone, source_name_override=yc_ai)
  → [bezpośrednio do ExecuteSQL/deduplikacji, z pominięciem wspólnego filtra słów kluczowych]
```

**Dwa bugi znalezione i naprawione podczas budowy:**
1. `source_name` zahardkodowane na `"hacker_news"` we wspólnym `ReplaceText` — wszystkie źródła zapisywałyby się pod tą samą etykietą. Naprawa: `${source_name_override:isEmpty():ifElse('hacker_news', ${source_name_override})}`.
2. Znaki nowej linii i cudzysłowy w `yc_long_description` łamały JSON do OpenAI (400 Bad Request). Naprawa: `replaceAll('[\r\n]+', ' '):replaceAll('"', '')` przed zbudowaniem `source_context`.

**Wynik pierwszego uruchomienia:** 80 firm przeszło filtr 90-dniowy, cała partia przetworzona przez pełny pipeline.

---

## ✅ Nowa kategoria — "Cyberbezpieczeństwo AI" (01.09.2026)

Weryfikacja AI świeżych wpisów z YC ujawniła systemową lukę: 3 potwierdzone narzędzia cyberbezpieczeństwa/AI security (**Trident**, **Fabraix**, **Sentrint**) błędnie zaklasyfikowane w "Prawo i compliance", bo katalog nie miał odpowiedniej kategorii. AI poprawnie próbowało zasugerować "Bezpieczeństwo IT" — panel słusznie odrzucił nieistniejącą kategorię (zabezpieczenie z Zadania 9 zadziałało).

**Wdrożone:**
- SQL: `INSERT INTO categories (slug, name_pl, icon, sort_order) VALUES ('cyberbezpieczenstwo-ai', 'Cyberbezpieczeństwo AI', 'shield-bolt', 10)`
- NiFi: dopisana 10. kategoria do listy w prompcie OpenAI
- Frontend: kolor `slate` (jedyny nieużyty z 9), nowa ikona (tarcza z wykrzyknikiem, geometrycznie odróżniona od tarczy-checka dla "Prawo i compliance"), zaktualizowany `categoryHoverBorder` w `index.astro`
- Migracja: Trident, Fabraix, Sentrint przeniesione. **Palisade sprawdzone i wykluczone** — mimo nazwy sugerującej obronność, to faktycznie AI-sprzedawca dla marketplace'ów, poprawnie w "Sprzedaż i CRM"

**Nauka:** nazwa narzędzia nie jest wiarygodnym sygnałem kategorii — zawsze weryfikować przez AI, nie zgadywać (Erinys, mimo mitologicznej nazwy, to legalne narzędzie dla kancelarii prawnych — poprawnie sklasyfikowane od początku).

---

## ✅ Poprawka wyszukiwania logo w `verify_tool.php` (05.09.2026)

**Problem:** `extract_logo_hint()` wymagała konkretnej kolejności atrybutów w tagu (`property` przed `content`, `rel` przed `href`) — HTML nie wymusza tej kolejności, więc strony Next.js/nowoczesnych frameworków (częste wśród startupów YC) nie były wykrywane mimo poprawnego tagu. Brak fallbacku gdy ekstrakcja zawiedzie.

**Naprawa:** ekstrakcja całego tagu `<meta>`/`<link>` jednym regexem, potem dopasowanie atrybutów niezależnie od kolejności; dodane sprawdzanie `rel="apple-touch-icon"`; dodany fallback na `google.com/s2/favicons` (spójny z logiką triggera `promote_scrape_to_tools()`); wydzielona współdzielona funkcja `resolve_logo_url()`. Zweryfikowane na żywo (Studio pokazuje teraz poprawny favicon fallback).

---

## ✅ Redesign karty katalogowej i hero strony detalu (08.09.2026)

**Kontekst:** karta katalogowa (`CompanyCard.astro`) i strona detalu narzędzia rozjechały się wizualnie — AI Act pokazywany w trzech różnych stylach na samej stronie detalu (żaden z PL etykietą), `pricing_model` konkurował wizualnie z sygnałem ryzyka, kategoria bez spójnego stylu z resztą katalogu.

**Zrobione:** pięć commitów (`693bf92`, `f53c90c`, `1b7e7f5`, `b3e4c41`, `f9f5e53`) — pełny redesign karty (kolorowy AI Act, neutralny pricing, hierarchia CTA) i hero+sidebar strony detalu, z jednym współdzielonym źródłem kolorów/etykiet (`category-colors.ts`: `aiActRiskColors`, `pricingLabels`) zamiast trzech niezależnych kopii.

**Otwarte:** stary dolny pasek trust-badges na stronie detalu (surowy `AI Act: minimal`) nietknięty do czasu Prompt B; dwa punkty do weryfikacji w kodzie (kolor "Kategoria" w sidebarze, layout CTA bez affiliate linku) — patrz `CHANGELOG.md` [v0.10] po pełną listę.

**Nauka:** przy redesignie komponentu współdzielonego (karta) warto od razu audytować inne miejsca renderujące te same dane (`[slug].astro`) zamiast zakładać że są już spójne — tu nie były, mimo że wyglądały podobnie na pierwszy rzut oka.

---

## ✅ Dokończenie strony detalu + naprawa krytycznego buga deployu (09.09.2026)

**Zrobione:** trzy commity kończące redesign `[slug].astro` (pasek zgodności, powiększone podobne narzędzia, usunięcie zdublowanego linku CTA) — pełny opis w `CHANGELOG.md` [v0.11].

**Zrobione:**
- Nowa tabela `activity_log` (Supabase, RLS z policy insert/select dla `anon`, append-only — brak policy update/delete) — wspólna dla `verify_tool.php` i w przyszłości dla scrapera
- `admin/verify_tool.php`: nowy helper `verify_log_activity()`, wołany w trzech miejscach — `level='error'` dla przechwyconych wyjątków (`catch (\Throwable $e)`, zrefaktoryzowany z istniejącego inline insertu), `level='warning'` dla dwóch odrębnych trybów martwego URL-a (`curl_error` przy błędzie DNS/timeout, `http_code` przy odpowiedzi ≥400) — każdy z osobnym kształtem `context`
- Nowy `admin/logs.php` — filtrowalny/paginowany podgląd logów (wzorowany na `admin/affiliate.php`), domyślny filtr `warning+error`, rozwijany JSON kontekstu, kolorystyka pill spójna z `aiActRiskColors` (error≈unacceptable, warning≈limited)
- Link nawigacyjny w `admin/index.php`

**Świadomie odłożone:** throttling/dedup powtarzających się `warning` dla tego samego martwego URL-a przy wielokrotnym ręcznym klikaniu "Zweryfikuj przez AI" — akceptowalne przy ręcznej akcji, do rewizji przy scraperze (automatyczny, cykliczny proces zmienia kalkulację).

**Zamierzone wykorzystanie w przyszłości:** `run_id` (kolumna UUID w schemacie) zarezerwowane pod grupowanie logów jednego uruchomienia scrapera — nieużywane przez `verify_tool.php`, celowo.

---

## 🎯 Sesja strategiczna 2026-09-13 — audyt kursu: produkt vs. growth

**Obserwacja:** ostatni miesiąc (redesign karty/detalu, naprawa deploy.yml, paginacja
admina, Pagefind, activity_log, pilot scrapera) to w całości praca po stronie podaży
(produkt/infra), mimo że plan z 23.08 ustalał Fazę 1 (growth: LinkedIn + outreach)
jako priorytet po wzroście katalogu do 260+. Warunek wstrzymania growth odhaczony od
tygodni, growth mimo to nie ruszony. Przychód (1 płatność — testowa, zwrócona, przychód
faktyczny 0 zł — + 1 afiliacja) zbyt mały, żeby wnioskować o dopasowaniu produktu — brak
udokumentowanego feedbacku od klientów.

**Decyzja robocza:** tymczasowa blokada nowego developmentu produktowego (poza
krytycznymi bugami) na 2–4 tygodnie; cały budżet 1h/dzień → Faza 1 (LinkedIn +
cold outreach) + zbieranie realnego feedbacku.

Zakończona 10.10.2026 — zastąpiona przez ADR-011.

### 📈 Trend aktywności growth (nowy — uzupełniać przy cotygodniowej kontroli ruchu)

| Data | Posty LinkedIn | Maile cold outreach | Odpowiedzi/feedback |
|---|---|---|---|
| 2026-09-13 | 0 | 0 | 0 |
| 2026-09-19 | 1 | 0 | — |
| 2026-09-30 | 1 | min. 3 (Fabraix, OneCli, erinys) + 6 przygotowanych | — |
| 2026-10-08 | 2 (Post 1: 19.09, Post 2: 08.10) | 3 (runda 2: Vespper, hiloop, Traceforce) + 9 z rundy 1 | 1 (Vespper, tego samego dnia: hosting UE + RODO, bez dokumentu) |
| 2026-10-09 | 2 | 12 (runda 1: 9, runda 2: 3) + 4 follow-upy (Fabraix, OneCLI, Erinys, Billow AI Labs — ostatnie) | 1 (Vespper, czekamy na dokument) |
| 2026-10-10 | 2 (Post 2: 45 wyświetleń, 0 reakcji) | 12 firm (11 mailowo, 1 zaproszenie LinkedIn) + 4 follow-upy | 1 (Vespper) |

Od 10.10 tabela zamknięta — zob. ADR-011; ruch śledzony w "Trend ruchu (Search Console)".

### Zadania z tej sesji
- [x] Post 1 LinkedIn opublikowany (19.09)
- [x] Post 2 LinkedIn opublikowany (08.10)
- [x] Rozpocząć cold outreach — ruszył po 23.09; runda 1: 9 firm (do 03.10), runda 2: 3 firmy (08.10). Minimalny tygodniowy commitment wciąż nieustalony
- [ ] Zebrać 3–5 nieformalnych rozmów/feedbacków od użytkowników/klientów katalogu
- [ ] Powtarzać rytuał sesji strategicznej: trend ruchu + bilans czasu produkt/growth + 1 decyzja na sesję

---

## ✅ Sesja UX 2026-09-13/15 — audyt katalogu (zamknięta niemal w całości)

Realizacja punktów z audytu UX (pełna lista i historia rund: `UX-AUDIT.md`, Notion "Sesja UX 2026-09-13").

- **Hero strony głównej** — dopisany główny wyróżnik (RODO / AI Act / hosting UE), wcześniej komunikowany tylko na `/premium` (`a032d72`, `1f90b02`)
- **RODO/DPA/EU hosting jako 3 stany** — migracja `db/migrations/002_tri_state_compliance_fields.sql`: pola BOOLEAN nullable (NULL = nie zweryfikowano, zamiast domyślnego `false`). Backfill, trigger `promote_scrape_to_tools()` zaktualizowany, panel admina (tri-state select), frontend (kafelki "Zgodność i dane" + FAQ rozróżniają 3 stany) — `a4302d9`, `72067cd`, `3a1ad28`
- **Cena PLN** — fill rate `price_from_pln` = **0,9% (3/329 w audycie; 3 z 284 zatwierdzonych na 20.09)**, wszystkie z jednorazowej partii z tygodnia 1, w pipeline/panelu nie było ścieżki do ich ustawiania. Deklaracja pozycjonowania skorygowana z "RODO + AI Act + PLN" na **"RODO + AI Act"** (PLN jako bonus) w `CLAUDE.md`/`ARCHITECTURE.md`/`SEO.md` (`f5d6222`). Formularz "Dodaj wpis" odblokowany dla `price_from_pln` (`664c416`); UI renderowania cen świadomie odłożone do wyższego fill rate
- **Badge AI Act "minimalny"** — wyciszony wizualnie (`bg-green-100/text-green-800` → `bg-gray-100/text-gray-500`), żeby rzadsze, bardziej decyzyjne poziomy ryzyka wyraźniej się wyróżniały (`1945ddd`)
- **Wyszukiwanie tekstowe na `/narzedzia/`** — debounced input + `pagefind.search()` łączone z filtrem kategorii, przy okazji naprawiony bug empty-state (`2976272`)
- **Nowa funkcja panelu: "🔍 Znalezione sygnały"** w modalu weryfikacji — AI zwraca dosłowne cytaty ze strony nt. RODO/DPA/hostingu UE (bez oceny zgodności), czysto informacyjne, zapis nadal wyłącznie ręczny. Świadomie **nie** koliduje z zasadą "rodo_compliant manual-only" (opis wyjątku w `CLAUDE.md`, `eea5da9`) — `79243aa`, doprecyzowanie panelu `0f5e4cc`
- **Krój pisma i kolory kategorii (19.09, z git log)** — self-hosted Inter przez `@fontsource` zamiast czcionki systemowej (`5c68209`); nowe, rozróżnialne kolory dla "Zarządzanie projektami" i "Cyberbezpieczeństwo AI" — poprzednie były praktycznie identyczne i bezbarwne (chroma ~0.003) (`c93f7f0`). Szczegóły w `DESIGN-SYSTEM.md`

**Otwarte (niski priorytet):**
- Duplikacja strony głównej i `/narzedzia/`
- ~~Badge "Najpopularniejszy" na `/premium`~~ — ✅ usunięty 2026-09-20 (`1a4b3b9`, `premium.astro`); poprzednie usunięcie nie trafiło do repo. Styl wyróżnienia karty Dofollow (ramka/tło/przycisk) bez zmian
- "Podobne narzędzia" tylko wg kategorii, nie prawdziwego podobieństwa
- Meta Pagefind zlewa `false`/`null` (patrz sekcja audytu UX niżej)

---

## ✅ Sesja Content/Copywriting 2026-09-13/19 — audyt jakości języka (zamknięta)

**Zrobione:**
- `CONTENT-GUIDE.md` napisany i zaakceptowany (`c7cbb1f`) — źródło prawdy dla tonu/copy, analogiczne do `ARCHITECTURE.md` dla kodu
- `verify_tool.php` — prompt wzmocniony o reguły jakości języka: diakrytyki, zgodność gramatyczna, długość 2 zdań, bez tonu marketingowego, bez podwójnego "Dla: Dla...", wymuszona 3. osoba, bez etykiet pól typu "Tagline:" w treści (`4fed1fe`, `6dd180c`); ostatnie trzy to reguły 5–7 promptu, zweryfikowane na ~20 żywych przypadkach, zero nawrotów
- **Pełny audyt ~245/300 wpisów** (ręczny, Chrome) — ~61 jednoznacznych błędów: Wzorzec A "Dla: Dla..." ×35, mieszanie osób ×12, gramatyka ×7, diakrytyki ×4 + pojedyncze (Crisp: "Tagline:" w treści, Legora: wymieszane dane, rows-ai/rows: możliwy duplikat, yolo-auto-api: możliwa halucynacja modelu "Qwen3.8-27B"). Do tego ~55 przypadków stylu 1-zdaniowego bez nazwy narzędzia (**Wzorzec B** — konwencja ręcznych wpisów z sierpnia, decyzja stylistyczna, nie bug; wciąż otwarta jako "Faza 4 audytu contentu", patrz Backlog)
- **Faza 3 — masowa regeneracja ~50 wpisów przez panel:** ~20 zaakceptowanych w całości, ~15 częściowo, ~8 odrzuconych (regeneracja pogorszyła dane), **4 wpisy usunięte jako martwe/rebrandowane produkty:** Legora (dane skażone, firma na sprzedaż), Tokenless (rebranding na "Touchy"), Hotjar (wchłonięty przez Contentsquare), PilotCite (rebranding na "AEO Mantis")
- RODO/DPA/hosting UE zebrane web searchem dla ~35 narzędzi (m.in. n8n, UiPath, Mixpanel, Contentsquare/Hotjar — hosting UE potwierdzony; Fathom, Linear — potwierdzone "Nie")
- **Nowe funkcje panelu:** ręczna edycja `description_pl`/`best_for_pl` (wolny tekst, `fb571b0`), `pricing_model` (select, `398c151`) i `name` (input, `793ef84`) w modalu "Edytuj" — niezależnie od "Zweryfikuj przez AI" (przydatne, gdy regeneracja daje gorszy wynik niż to, co już jest w bazie). `name` ma `maxlength="30"` — limit czysto UI-owy (potwierdzone: brak CHECK constraint na kolumnie w bazie); po zapisie nazwa w wierszu tabeli jest synchronizowana bez przeładowania

**Potwierdzony wzorzec:** regeneracja AI systematycznie gubi polski kontekst rynkowy wpisany ręcznie w sierpniu (Rossum straciło wzmiankę o KSeF, Surfer SEO i Woodpecker.co straciły fakt bycia polskimi firmami z Wrocławia). Potwierdzone też na Exact Online, Typeform i UiPath. Surfer SEO to polska firma z Wrocławia (potwierdzone w KRS); Woodpecker.co: notowanie na GPW niepotwierdzone co do rynku (główny vs NewConnect), nie używać w treściach bez sprawdzenia — żaden opis w bazie tego dziś nie wspomina, ręczne dopisanie do rozważenia (patrz Backlog) (zrobione 04.10).
---

## ✅ Audyt `website_url` całego katalogu (16–19.09) — zamknięty

- Skrypt PHP (`scraper/url_audit.php`) + workflow GitHub Actions (`cc5fd5f`; workflow `url-audit-oneshot.yml` przekształcony 20.09 na cykliczny `url-audit.yml` — co kwartał, 1.01/1.04/1.07/1.10 o 4:00 UTC + ręcznie; katalog rośnie, a firmy stale znikają, rebrandują się i zmieniają domeny, więc potrzebny jest stały nadzór nad URL-ami, nie tylko jednorazowy; najbliższy przebieg 1.10.2026): **283 sprawdzone, 43 oflagowane (~15%)** (kryteria flagi: host mismatch / kod HTTP ≠ 200 / timeout)
- 7 przypadków doprowadzonych do końca, m.in.:
  - **3 kolejne wpisy usunięte:** Drift (przejęty, stał się "1mind" w Salesloft), Causal (wchłonięty przez Lucanet/xP&A), Understudy (domena to teraz Orchestra.ai)
  - **1 naprawiony:** Brainware — błędnie przypisany do Kofax, faktycznie Hyland; URL (`hyland.com/en/solutions/products/brainware-intelligent-capture`)/nazwa/kategoria/cennik/logo poprawione, opis czeka na decyzję (nowa wersja jest poprawna co do firmy, ale bez polskiego kontekstu z oryginału)
  - **1 fałszywy alarm:** MailBroom
- **Łącznie w wątku audytu contentu (13–19.09) usunięto 7 produktów:** Legora, Tokenless, Hotjar, PilotCite, Drift, Causal, Understudy. Stan bazy 20.09: **284 zatwierdzone**, 48 odrzuconych, 10 kategorii (zapytanie do Supabase `status=eq.approved`)
- **Otwarte:** pozostałe ~37 oflagowanych URL-i (głównie HTTP 403 = blokady botów, nie martwe strony, oraz legalne konsolidacje domen dużych firm — np. Notion, Freshworks, Segment/Twilio, Zendesk/Klaus; niska pilność), Amorphic Labs (możliwa nazwa firmy vs. produkt), decyzja ws. opisu Brainware

---

## ✅ Refaktoryzacja panelu admina — zakładka "Narzędzia" (15.09)

**Diagnoza:** problemem nie był rozmiar/paginacja, tylko gęstość interakcji — 6 zawsze widocznych mini-formularzy na wiersz, ~20 elementów DOM/wiersz.

**Zrobione:**
- Wyszukiwanie po nazwie + filtr kategorii + sortowalne nagłówki, parametry URL współdzielone z paginacją przez `tools_tab_url()` (`f7b26dd`)
- Modal edycji (`#edit-modal`) — wszystkie pola jednym PATCH przez wspólny `patchTool()`, zastępuje 3 zduplikowane funkcje `save*` (`cc1a12c`)
- Stare mini-formularze zastąpione read-only badge'ami (`785306f`): **6→0 pól formularza, 9→3 przyciski/wiersz, −36% rozmiaru szablonu wiersza**
- Modal później rozszerzony o edycję `description_pl`/`best_for_pl`/`pricing_model`/`name` (patrz sekcja Content wyżej)

---

## 🏗️ Migracja pipeline'u z NiFi na GitHub Actions (PHP) — 20.09.2026

**Kontekst:** przy okazji sprawdzania nowego pilota GitHub Actions dla YC-OSS (dodanego w osobnej sesji, poza tą rozmową) okazało się, że po 2 dniach pilot nie rejestrował nowych wpisów. Diagnoza: NiFi (crony 2:00-5:00 CEST) systematycznie "wygrywał wyścig" o te same firmy zanim GitHub Actions (ten sam harmonogram, ale realnie opóźniony o ~5-6h przez znane opóźnienia w kolejce schedulera GitHuba) zdążył się uruchomić — 96/97 kandydatów okazało się duplikatami. Test z pominięciem NiFi na jeden dzień potwierdził: pilot faktycznie wstawia wpisy poprawnie, gdy nie rywalizuje z NiFi.

**Decyzja:** całkowicie zastąpić NiFi (lokalny, na Windows) pipeline'em w GitHub Actions (PHP + cron), nie utrzymywać jako równoległy backup.

### Migracja 3 pozostałych źródeł (HN, BetaList, Product Hunt)

Claude Code zweryfikował logikę **przeciw rzeczywistemu eksportowi NiFi** (`aifirmy-main-flow-v2.json`), nie przeciw opisowi w dokumentacji — zgodnie z ustaloną zasadą projektu o rozjazdach dokumentacja-vs-rzeczywistość. Znalazł dwa realne rozjazdy po drodze:

1. **Filtr `type=story` w Product Hunt nigdy nie istniał w NiFi** — `hn_type=story` był stałą wpisywaną w `UpdateAttribute`, nie warunkiem filtrującym. Pominięty w migracji, udokumentowany w kodzie.
2. **`source_name` dla BetaList i Product Hunt był błędnie zahardkodowany jako `'hacker_news'`** w NiFi — nigdy nie miały ustawionego `source_name_override` (w przeciwieństwie do YC-OSS, gdzie to naprawiliśmy przy budowie tej gałęzi). To był **prawdziwy, wcześniej nieznany bug jakości danych** w historycznych wpisach z tych dwóch źródeł, nie tylko kwestia parytetu z migracją — naprawiony w nowym kodzie.

**Architektura:** wspólne komponenty (`filters.php` — filtr słów kluczowych z poprawką word-boundary dla "ai", `pipeline.php` — dedup→OpenAI→insert, `atom.php` — parser feedów Atom dla BetaList/PH, `http.php` — helper GET z User-Agent wymaganym przez Product Hunt za Cloudflare), plus per-źródło pliki (`hacker_news.php`, `betalist.php`, `product_hunt.php`) i 3 nowe workflow GitHub Actions (`scrape-hn.yml`, `scrape-betalist.yml`, `scrape-producthunt.yml`), każdy z `workflow_dispatch` do ręcznego testowania.

**Zachowane, znane ograniczenia (parytet z NiFi, nie regresje):** *(20.10: BetaList naprawione — `8d0f460`, PH nadal otwarte)* `website_url` dla BetaList/PH nadal wskazuje na stronę listingu, nie domenę produktu (znana luka opisana już wcześniej dla YC); filtr domen to dopasowanie substringu nie hosta (np. `dev.to` łapie też `dev.tools`).

### Wynik testów na żywo (workflow_dispatch, 20.09.2026)

| Źródło | Fetched | Filtered (odrzucone) | Inserted | Duplicates | Errors |
|---|---|---|---|---|---|
| HN | 500 | 500 | 0 | 0 | 0 |
| BetaList | 25 | 24 | 1 | 0 | 0 |
| Product Hunt | 50 | 50 | 0 | 0 | 0 |

**Wyniki 1:1 zgodne z testem na sucho przeprowadzonym wcześniej przez Claude Code** (uruchomienie prawdziwego kodu z podmienionymi na stuby Supabase/OpenAI). Zero błędów we wszystkich trzech.

**Ważny wniosek strategiczny — nie niespodzianka, potwierdzenie:** HN/BetaList/PH dają bardzo niski wolumen (0-1 kandydat na przebieg) — to dokładnie ten sam problem słabego sygnału, który miesiąc wcześniej skłonił do zbudowania YC-OSS jako Priorytetu #1. Po migracji te trzy źródła pozostaną **marginalne wolumenowo** — YC-OSS jest i pozostanie głównym silnikiem nowych wpisów, reszta to uzupełnienie. Migracja była słuszna (usuwa zależność od lokalnego Windows/NiFi), ale nie należy oczekiwać nagłego wzrostu wolumenu z HN/BetaList/PH tylko dlatego, że działają teraz w chmurze.

### Cutover — NiFi wyłączony (20.09.2026)

Wszystkie 4 triggery (`GenerateFlowFile`) zatrzymane ręcznie w NiFi UI po potwierdzeniu, że GitHub Actions poprawnie obsługuje wszystkie źródła. Flow pozostawiony nietknięty na wypadek potrzeby powrotu, tylko zatrzymany. Autostart NiFi w Windows Task Scheduler — do rozważenia wyłączenia (patrz Backlog), skoro pipeline już go nie potrzebuje.

### 📌 Do rozważenia później (świadomie odłożone, nie zapomniane)
- [ ] Okno kandydatów 24h → 36h w `filters.php` (`CANDIDATE_WINDOW_SECONDS`) — realne ryzyko utraty wpisów w szczelinie między opóźnionymi uruchomieniami GitHub Actions (obserwowane ~5-6h opóźnienia). Celowo odłożone jako osobna decyzja, nie połączona z commitem migracji (jedna zmienna na raz)
- [ ] Filtr słów kluczowych na pełnym tytule zamiast samej nazwy — dla BetaList przepuściłby 3 wpisy zamiast 1 (na samej nazwie), 9 licząc z opisem z feedu. Zostawione jako parytet z NiFi na start
- [ ] Sprawdzić w panelu "Odrzucone przez AI" wpis "AI Dubbing" z pierwszego realnego przebiegu BetaList — czy słuszne odrzucenie czy fałszywy negatyw
- [ ] Wyłączyć autostart NiFi w Windows Task Scheduler (już niepotrzebny) — realna korzyść: komputer nie musi być już stale włączony o 2:00-5:00 dla działania pipeline'u
- [ ] Skonsolidować własną kopię logiki dedup/insert w `yc_oss.php` do współdzielonego `pipeline.php` używanego przez pozostałe 3 źródła (obecnie niespójne, niska pilność)
- [ ] Korekta cronów pod zmianę czasu (CEST→CET, 25.10.2026) we **wszystkich 4 workflow scrapera** (`scrape-hn.yml`, `scrape-betalist.yml`, `scrape-producthunt.yml`, `scrape-yc-pilot.yml`). Po pełnej migracji z 20.09 wszystkie mają ten sam problem, nie tylko dawny pilot YC-OSS: cron GitHub Actions działa w UTC, więc godziny 0:00–3:00 UTC (dziś 2:00–5:00 czasu polskiego) po zmianie czasu przesuną się o 1h wcześniej (1:00–4:00). Każdy plik ma już komentarz "do sprawdzenia po zmianie na czas zimowy". Niska pilność, bo opóźnienia schedulera GitHuba (~5-6h) i tak dominują nad przesunięciem o 1h

---

## ✅ `has_pl_ui`/`has_pl_support` jako pola 3-stanowe (23.09.2026)

**Znalezisko:** oba pola miały ten sam problem fałszywego negatywu co RODO/DPA/hosting UE przed migracją `002_tri_state_compliance_fields` (14.09): `DEFAULT false` sprawiał, że "nie sprawdzono" wyglądało jak "nie ma". Frontend pokazywał więc "✗ Nie" w kafelku "Interfejs PL" dla praktycznie całego katalogu. W sesji UX 13–14.09 te dwa pola zostały pominięte.

**Migracja SQL** (ręcznie, Supabase SQL Editor): `ALTER COLUMN ... SET DEFAULT NULL` dla obu kolumn + backfill **339 wierszy** `false`→`NULL`. Kolumny były już nullable, więc bez `DROP NOT NULL`. Trigger `promote_scrape_to_tools()` bez zmian: nie ustawia tych kolumn, więc nowe wpisy z pipeline'u dostają default NULL.

**Zmiany w kodzie** (`7536c82`):
- **Frontend** (`narzedzia/[slug].astro`): kafelek "Interfejs PL" używa `triStatePill()` (zielony "Tak" / czerwony "Nie" / szary "Nie zweryfikowano"), tak jak RODO/DPA/hosting UE. `has_pl_support` świadomie nadal niewyświetlane (patrz Backlog)
- **Panel admina** (`admin/index.php`): selecty "Interfejs PL" i "Wsparcie PL" w formularzu "Dodaj wpis" oraz w modalu edycji, dwie nowe kolumny z plakietkami w tabeli "Narzędzia" (aktualizowane po zapisie bez przeładowania)

**Drobne poprawki przy okazji:**
- `colspan` w ukrytym wierszu "Znalezione sygnały" (evidence) 9→11. Bez tego panel po dodaniu 2 kolumn byłby węższy od tabeli
- Komentarze w JS mówiące o "trzech" polach/selectach 3-stanowych poprawione na "pięć"

---

## ✅ Jakość potoku scrapera (20.10.2026, wyjątek ADR-011)

- **Kontekst OpenAI** (`7786443`): BetaList/PH przekazują summary z feedu (`raw_desc`) jako Kontekst; HN dalej „brak”
- **BetaList → domena produktu** (`8d0f460`): `source_url` z przekierowania `/visit`, bez query; dedup po adresie produktu i adresie katalogu (`raw_json.listing_url`); błąd → stary adres + warning (`url_unresolved`)
- **Reguły odrzucania** (`9744d62`): hardware/IoT/robotyka/uzbrojenie → `is_real_product=false`; prefiks `Show HN:` obcinany w PHP; kategoria spoza listy → `ai_rejected` + `error_msg` (od 03.11 kategorie prawie zgodne, np. „Cyberbezpieczeństwo”, są mapowane na pozycję z listy — `d52133a`, CHANGELOG v0.39)
- **Test 20.10:** BetaList 1 wstawiony, 2 duplikaty, 0 errors, 0 url_unresolved; ChatGPT Bulk Delete z poprawną domeną i opisem zgodnym z feedem. PH — 0 kandydatów (do sprawdzenia przy kolejnych przebiegach)

---

## ✅ Wspólne reguły jakości promptów (30.10.2026, wyjątek ADR-011 — jakość danych)

- **Jedna stała** `AIFIRMY_COPY_QUALITY_RULES` w `scraper/lib/quality_rules.php` (`b625c3b`): 7 reguł jakości języka (diakrytyki, gramatyka, kalki, ton, bez „Dla: Dla…”/„Idealne dla…”, 3. osoba, bez etykiet pól). Używają jej `scraper/lib/openai.php` (wszystkie 4 źródła) i `admin/verify_tool.php`
- **Deploy:** `scraper/` nie jest wdrażany na Cyberfolks, więc `deploy.yml` wgrywa ten jeden plik do `public_html/scraper/lib/` razem z `admin/` (deploy #305 OK). Zmieniając stałą, sprawdź oba miejsca
- **verify_tool.php:** prompt identyczny bajt w bajt jak przed zmianą. **Scraper:** prompt 2345 → 3948 B
- **Test (30.10):** panel, „Zweryfikuj przez AI” na 5 wpisach z „Idealne dla…” — prefiks zniknął we wszystkich 5; strona i panel po deployu OK. Scraper: BetaList #49 i YC-OSS bez błędów, 0 nowych wpisów, więc **prompt scrapera nie był jeszcze użyty na żywym wpisie** (otwarte w backlogu)
- **Granice:** reguły nie poprawiają istniejących wpisów (zostają „Idealne dla…” w `best_for_pl`) i nie gwarantują zgodności modelu (FeyNoBg: nadal „najlepsze wyniki”). Pełny opis: `CHANGELOG.md` [v0.32]

---

## 🔒 RLS w Supabase (audyt 25.10.2026, wdrażane etapami)

**Powód:** doradcy Supabase zgłaszali `rls_disabled_in_public` (ERROR) na 7 tabelach, a rola `anon` miała pełne uprawnienia (łącznie z `DELETE`/`TRUNCATE`). Cały system (build Astro, panel PHP, scraper, webhook Stripe) czyta i zapisuje kluczem anon; w repo nie ma `service_role`, a panel wstrzykiwał klucz do JS także przed zalogowaniem (`index.php:851-852`, `affiliate.php:303-304` — usunięte w etapie 2) — dlatego samo włączenie RLS zepsułoby stronę, panel, scraper i webhook.

| Etap | Tabele | Stan |
|---|---|---|
| 1 | `categories`, `tags`, `tool_tags` | ✅ 26.10 (`adf9e25`, migracja `004`): publiczny SELECT, zapisów nikt nie robi, więc bez polityk zapisu; bez zmian w kodzie |
| 2 | — (przygotowanie, bez zmian w bazie) | ✅ 27.10 (`a20c900`): zapisy panelu z JS przez `admin/api.php` (sesja + CSRF), klucz usunięty z HTML, panel/webhook/scraper czytają `SUPABASE_SERVICE_ROLE_KEY`; klucz w `db.php` i w sekrecie GitHub dodany 27.10, potwierdzony w logach Supabase (`service_role`) |
| 3 | `scrape_queue`, `affiliate_links`, `premium_listings` | ✅ 28.10 (`69138ca`, migracje `005`–`007`): `scrape_queue` bez dostępu dla `anon`; `affiliate_links` i `premium_listings` — `anon` czyta tylko aktywne/niewygasłe wiersze i 4 kolumny. ⏳ nie sprawdzone: zatwierdzenie wpisu przez panel (kolejka pusta, sesja wygasła) i żywy webhook Stripe |
| 4 | `tools`, `search_path` w 3 funkcjach, `activity_log` | ✅ 29.10 (`4179b4a`, `d473e54`, migracje `008`–`010`): `tools` — `anon` czyta tylko `approved`, bez zapisów; `activity_log` bez dostępu dla `anon` (`logs.php` na `service_role`); `search_path` ustawiony |

**Wynik etapu 1:** ręczny test panelu przez Pabla (26.10, wieczór) — OK; advisors `rls_disabled_in_public` 7 → 4; deploy OK (IndexNow „brak zmian”, strona główna 10 kafli = 332 narzędzia); scraper BetaList i YC-OSS bez błędów zapisu. Próba jako rola `anon` w transakcji wycofanej: odczyty OK, wszystkie zapisy odrzucone, trigger „Zatwierdź” bez zmian.

**Wynik etapu 2 (27.10):** test lokalny na mocku Supabase 58/58, deploy OK, produkcyjna strona logowania bez klucza, `api.php` bez sesji 401, strony publiczne 200, scrapery BetaList i YC-OSS bez błędów zapisu; advisors bez zmian (4 ERROR / 3 WARN, bo RLS na 4 tabelach jeszcze wyłączone). Nie sprawdzone: panel po zalogowaniu i webhook Stripe na żywo. **Klucze:** `service_role` tylko w `private_html/config/db.php` (`SUPABASE_SERVICE_ROLE_KEY`) i w sekrecie GitHub o tej samej nazwie; w repo, HTML i JS go nie ma. Panel pokazuje baner, dopóki działa na anon.

**Wynik etapu 3 (28.10):** próby w transakcji wycofanej jako `anon` i `service_role` dla każdej tabeli (trigger „Zatwierdź” działa po RLS, +1 wiersz w `tools`), migracje `005`–`007` zastosowane po kolei, po każdej test PostgREST kluczem anon; scrapery BetaList i YC-OSS errors 0; build i deploy OK (337 narzędzi = `approved`, sitemapa 353 URL-e, link afiliacyjny ClickUp i brak premium bez zmian); advisors `rls_disabled_in_public` 4 → 1 ERROR (tylko `tools`), nowy INFO `rls_enabled_no_policy` na `scrape_queue` (zamierzony). Skutek uboczny: fallback panelu na anon przestał być bezpieczny, bo na `scrape_queue` anon dostaje 401 — klucz w `db.php` jest teraz wymagany. Nie sprawdzone: zatwierdzenie wpisu przez panel i żywy webhook Stripe.

**Wynik etapu 4 (29.10):** próby w transakcji wycofanej (`anon` odrzucony, `service_role` OK, ścieżka „Zatwierdź” przez trigger OK), migracje `009`, `010`, `008` po kolei; REST kluczem anon: `activity_log` 401, `tools` tylko `approved` (338), zapisy 401; zapis i odczyt w zalogowanym panelu OK, `logs.php` czyta 466 wpisów, scrapery BetaList i YC-OSS logują; deploy OK (sitemapa 354 URL-e). Advisors: 0 ERROR, 0 WARN, 2 INFO `rls_enabled_no_policy` (`scrape_queue`, `activity_log`, zamierzone). **Nie sprawdzone:** żywy webhook Stripe oraz kliknięcie „Zatwierdź” w panelu na realnym wpisie (kolejka pusta; sprawdzony sam trigger).

**Zasady dla kolejnych etapów:** nie dodawać polityk zapisu dla `anon` (zapisy przez `service_role`); każdy etap najpierw jako próba w transakcji wycofanej z rolą `anon`; po włączeniu RLS bez polityki odczyt zwraca `[]` ze statusem 200 (build wypuści pusty katalog, panel puste listy bez błędu), więc po każdym etapie sprawdzać liczbę URL-i w IndexNow i listy w panelu. Pozostałe uwagi z audytu: `activity_log` ma polityki `anon` INSERT/SELECT `true` (logi publicznie czytelne), `webhook.php` nie ponawia zdarzeń przy błędzie zapisu.

---

## 📣 Growth — status na 09.10

> Od 10.10.2026 obowiązuje `DECISIONS.md` ADR-011: LinkedIn nie jest kanałem growth, outreach minimalny (weryfikacja danych + prośba o link). Poniżej stan historyczny na 09.10.

- ✅ **Post 1 LinkedIn (RODO/AI Act) OPUBLIKOWANY 19.09.2026**
- ✅ **Post 2 LinkedIn (5 narzędzi: n8n, Make, Rossum, Surfer SEO, Woodpecker) OPUBLIKOWANY 08.10.2026**, z komentarzem z linkiem https://aifirmy.pl. Grafika v2 z poprawioną linią Make ("Region danych w UE · DPA w warunkach usługi"); v1 miała nieaktualne "DPA w planach płatnych"
- 🟡 **Cold outreach — w toku**: runda 1 — 9 firm (do 03.10); runda 2 (08.10) — 3 maile (Vespper, hiloop, Traceforce). Follow-upy do Fabraix, OneCLI, Erinys i Billow AI Labs wysłane 09.10 — ostatnia wiadomość do tych firm, bez dalszych ponowień
- 💬 **Pierwsza odpowiedź — Vespper** (podpis "Topaz", tego samego dnia): "yes to all, we do eu hosting and gdpr". Publiczne strony Vespper (Security, Privacy) nie wspominają o hostingu UE, RODO ani DPA (SOC 2 "w toku", self-hosting tylko enterprise); obecne `dpa_available=true` w katalogu nie ma publicznego źródła. 08.10 wysłano prośbę o link/dokument. **Pól w katalogu nie zmieniamy do otrzymania źródła**

---

## 📋 Obserwacje z sesji weryfikacji AI (wrzesień 2026)

Systematyczne sprawdzenie ~10 świeżych wpisów przez "Zweryfikuj przez AI" ujawniło:

- **Wzorzec `og:image` jako baner, nie logo** — w praktycznie każdym sprawdzonym przypadku sugerowane `logo_hint` to promocyjny baner (np. `og-home-en.jpg`, `opengraph-image`), nie czyste logo. Favicon fallback pozostaje bezpieczniejszym domyślnym wyborem.
- **Model cenowy freemium↔paid — nie systemowy bug.** Zbadane na 7 przykładach: obie strony porównania (dane z YC vs live strona) myliły się na przemian — ręczna weryfikacja przez wyszukiwarkę pokazała, że raz stara wartość była bliższa prawdzie, raz nowa. Wniosek: to inherentna niepewność obu źródeł, nie coś do naprawienia jednym promptem — mechanizm porównania działa zgodnie z zamierzeniem (wymaga ręcznej decyzji za każdym razem).
- **website_url wskazujący na Product Hunt zamiast realnej domeny** — nie do naprawienia u źródła z Actions: Cloudflare blokuje `/r/p/ID` i strony produktów (403, `challenge`; próba 03–04.11, CHANGELOG v0.40), oficjalne API PH wymaga zgody na użycie komercyjne. Link produktu poprawia się ręcznie przy moderacji (TraceLLM, Cleanlist AI naprawione).
- **Realna poprawka kategorii zatwierdzona:** Zomma (Automatyzacja procesów → Finanse i księgowość) — narzędzie wertykalnie dedykowane finansom, precyzyjniejsza kategoria.

---

## 🐛 Dogłębna diagnoza "GA4 pokazuje zero" (sierpień 2026, 3+ tygodnie)

Search Console pokazywał konsekwentny wzrost ruchu, ale GA4 uparcie pokazywał 0 aktywnych użytkowników/zdarzeń. Pełna diagnoza wykluczyła po kolei: mały ruch/brak zgody na cookies, rozszerzenia przeglądarki, błędny Measurement ID, CSP, Service Worker, bug w kodzie (`gtag.js` faktycznie się ładuje i wykonuje — potwierdzone przez wewnętrzne zdarzenia `gtm.dom`/`gtm.load`), sieć/urządzenie domowe (zero również na telefonie, inna sieć).

**Ostateczna diagnoza:** `gtag.js` inicjalizuje się, ale beacon z danymi nigdy nie jest wysyłany — najbardziej prawdopodobne wytłumaczenie to bloker reklam działający w trybie "stub" (podmienia prawdziwy plik na nieszkodliwą atrapę). Grupa docelowa aifirmy.pl (osoby zainteresowane RODO/AI Act) demograficznie pokrywa się z użytkownikami blokerów reklam.

**Weryfikacja niezależnym źródłem — AWStats:** potwierdza realny, mały ale rosnący ruch z wyszukiwarek (24→32 hity/miesiąc), aktywne regularne crawlowanie Googlebota (493 hity/miesiąc), oraz — pożytecznie — potwierdza liczbę błędów 502/500 (spójne z sesjami debugowania `verify_tool.php`) i przekierowań 301.

**Wniosek: nie jest to bug do naprawienia. Search Console + AWStats pozostają głównym źródłem prawdy o ruchu**, nie GA4. Rozważyć Cloudflare Web Analytics jako uzupełnienie w przyszłości (rzadziej blokowany, opcjonalne).

---

## 📝 Poradnik „Google MCP od 1.02.2027” (ADR-018, zadanie #419)

- Strona https://aifirmy.pl/poradniki/google-mcp-agenci-ai/ opublikowana 1.12, poprawiona 2.12; 3.12 po lekturze źródeł przez Pabla wróciło zdanie o weryfikacji przez redakcję.
- 3.12 zgłoszona do indeksowania w GSC (wcześniej adres był Google nieznany).
- Kontrola 10.01.2027: mniej niż 10 kliknięć na ten adres = brak dalszych tekstów na ten temat.

---

## ✅ Filtr B2C i „uncensored” w potoku (04.12.2026, #314)

- **Działanie** (`2edc5e3`): dla wpisów z `is_real_product=true` (wszystkie 4 źródła) twarda lista fraz (`uncensored`, `WormGPT`, `FraudGPT`, `stealer logs`) i osobne zapytanie `gpt-4o-mini`; trafienie → „Odrzucone przez AI”, powód w `error_msg` (`Filtr: …`)
- **Zakres B2C:** tylko wyraźny użytek osobisty; generatory wideo, obrazów i muzyki dla twórców zostają w kolejce
- **Test przed wdrożeniem:** 0 odrzuceń wśród 141 dobrych wpisów, AvantaGPT złapany, wyraźne B2C 9/16 i 8/16 (z pełnym opisem 9 i 8 z 11, z samym tytułem lub tagline 0 z 5). Przykłady B2C były znane przy pisaniu promptu, więc wynik jest raczej optymistyczny
- **Smoke test:** 4 scrapery ręcznie, 0 błędów; 4 nowe wpisy (PH 2, HN 2) przeszły przez filtr do kolejki. Odrzucenie przez filtr i ścieżka YC nie wystąpiły jeszcze na żywym wpisie
- **Do oceny po kilku dniach moderacji:** czy filtr nie odrzuca dobrych wpisów (`error_msg like 'Filtr:%'`) i ile B2C nadal trafia do kolejki

---

## 📈 Trend ruchu (Search Console, kontrole cotygodniowe)

| Data | Kliknięcia | Wyświetlenia | Zindeksowane strony |
|---|---|---|---|
| ~23.07 | 4 | — | 59 |
| ~30.07 | 5 | — | 142 |
| ~06.08 | 8 | — | 144-155 |
| 23.08 | 12 | — | 198 |
| ~30.08 | ⚠️ 15 (niewiarygodne — patrz uwaga niżej) | — | 198 |
| poprzednie 28 dni (do ~22.08) | 8 | 940 | — |
| 19.09 (okno 28 dni) | 11 | 1 751 | — |
| 11.10 (okno 28 dni: 11.09–08.10) | 8 | 477 | — |
| 03.12 (okno 28 dni, od 04.11) | 4 | 298 | — |

> ⚠️ **Okno czasowe kolumny "Kliknięcia" dla wierszy do ~30.08 jest niepewne** — nie wiadomo, czy to były 7 czy 28 dni. Wiersz "~30.08" (15 kliknięć) nie pasuje ani do okna 7 dni, ani do okna 28 dni względem sąsiednich potwierdzonych punktów — oznaczony jako niewiarygodny, nie usuwać z historii, ale nie traktować jako porównywalny punkt trendu. Od 19.09 zapisywać okno razem z liczbą (7 czy 28 dni).

**Wyświetlenia rosną (940 → 1 751 w oknie 28 dni, +86%), kliknięcia płaskie (8 → 11)** — nie należy mówić o "konsekwentnym wzroście ruchu" bez rozróżnienia tych dwóch metryk; CTR realnie spada. Ciekawy wzorzec: strony narzędzi z tytułem zawierającym starą + nową nazwę po rebrandingu (np. "Brevo (dawniej Sendinblue)") notują nieproporcjonalnie duży wzrost wyświetleń — możliwy sygnał do świadomego stosowania przy innych narzędziach po zmianie nazwy.

**Spadek wyświetleń (pomiar 11.10, katalog: 309 zatwierdzonych narzędzi):** spadek zaczął się 15–16.09 i postępował stopniowo do 22.09. Liczba stron z wyświetleniami spadła ze 125 do 36 (8–21.09 vs 25.09–8.10); utracone strony były na pozycjach 13–57. Inspekcja URL, sitemapa i przekierowania 301 są OK — brak przyczyny technicznej. Zmiana HTTPS (21.09) i spam update Google (24.09) nastąpiły po początku spadku, więc nie są jego przyczyną. **03.12 (#352):** hipoteza, że spadek wywołała regeneracja opisów 13–19.09, odrzucona (regenerowane i pozostałe strony spadły tak samo); przyczyna nadal nieustalona — SEO.md, sesja 2026-12-03.

**Pierwszy zaobserwowany zewnętrzny backlink** (23.08): `piperic.com` linkuje do wpisu o Descript.

---

## 🎨 Audyt UX katalogu (2026-09-13)

Pierwszy przegląd w nowym, cyklicznym formacie "UX designer" — ocena strony z perspektywy
kupującego B2B, na podstawie realnego przeglądu żywej strony (nie tylko dokumentacji).
Pełna lista i uzasadnienia: Notion, sekcja "Sesja UX 2026-09-13".

**🔴 Wysoki priorytet**
- [x] Hero strony głównej nie komunikuje wyróżnika RODO/AI Act/UE (jest tylko na `/premium`)
- [x] Badge RODO/DPA na `[slug].astro` czyta się jak "niezgodny", nie "nie zweryfikowano"
- [x] Ceny w PLN nie są widoczne w UI — rozstrzygnięte 15.09: deklaracja wyróżnika skorygowana do "RODO + AI Act" (fill rate 0,9%), UI renderowania świadomie odłożone

**🟡 Średni priorytet**
- [x] Badge AI Act "minimalny" na ~90% kart bez zróżnicowania wizualnego — wyciszony do szarego (15.09)
- [x] Brak widocznego pola wyszukiwania tekstowego na `/narzedzia/` — dodane (15.09)
- [ ] Strona główna duplikuje `/narzedzia/` zamiast pełnić odrębną rolę

**🟢 Niski priorytet**
- [x] "Najpopularniejszy" na pakiecie Featured (`/premium`) — badge usunięty 2026-09-20
- [ ] "Podobne narzędzia" to tylko ta sama kategoria, nie prawdziwe podobieństwo

---

## 🎨 Audyt UX katalogu (2026-09-13) — aktualizacja

**Punkt 1 (hero strony głównej) — rozwiązany.**

**Punkt 2 (RODO/DPA jako fałszywy negatyw) — zamknięty, Wariant B (pełna naprawa modelu danych):**
- `db/migrations/002_tri_state_compliance_fields.sql` — rodo_compliant/dpa_available/
  eu_data_hosting: BOOLEAN nullable (NULL = nie zweryfikowano). Backfill i trigger
  `promote_scrape_to_tools()` zaktualizowane.
- Panel admina — tri-state UI (select) na formularzu dodawania + inline-edit
  w zakładce "Narzędzia" dla wszystkich trzech pól.
- `[slug].astro` — kafelki "Zgodność i dane" + FAQ rozróżniają 3 stany.

**Nowy punkt backlogu (znaleziony przy okazji, nie w zakresie tej pracy):**
- [ ] Meta Pagefind (`rodo:`/`eu_hosting:` w `data-pagefind-filter`) zlewa `false`/`null`
  w jedno `'false'` — do naprawy razem z "kolejne wymiary filtrowania w UI (cennik, AI Act)"
  jeśli/gdy powstanie filtr po statusie zgodności na `/narzedzia/`.

Pozostałe punkty audytu: ceny PLN, badge AI Act i wyszukiwanie tekstowe — zamknięte 15.09
(patrz sekcja "Sesja UX 2026-09-13/15" wyżej). Nadal otwarte (niski priorytet): duplikacja
homepage/`/narzedzia/`, "Podobne narzędzia" tylko wg kategorii (social proof "Najpopularniejszy" na `/premium` — usunięty 20.09).

---

## 📋 Backlog

### 🗺️ Plan działań (ustalony 23.08; Faza 1 zamknięta 10.10 — ADR-011)

1. ✅ Nowe źródła danych (Priorytet #1) — zrobione (YC-OSS API, 30.08), **cały pipeline zmigrowany z NiFi na GitHub Actions 20.09**
2. ✅ **Faza 1 — Wznowienie growth — zamknięta 10.10.2026** (zob. `DECISIONS.md` ADR-011: główny czas → katalog + tanie SEO; LinkedIn nie jest kanałem growth, outreach minimalny). Pierwotny zakres: LinkedIn (2 posty, drafty odświeżone i zapisane w Notion jako osobna podstrona) + cold outreach do firm z listy 100 narzędzi. Katalog urósł z 3 do 284 zatwierdzonych narzędzi, fundament techniczny ustabilizowany — naturalny moment na wznowienie.
   - ✅ Post 1 LinkedIn (RODO/AI Act) — opublikowany 19.09.2026
   - ✅ Post 2 LinkedIn (5 narzędzi) — opublikowany 08.10.2026
   - [x] Cold outreach — zamknięty jako działanie Fazy 1 (stan na 09.10): runda 1 — 9 firm (do 03.10), runda 2 — 3 maile (08.10: Vespper, hiloop, Traceforce); 1 odpowiedź (Vespper, czekamy na dokument). Follow-upy do Fabraix, OneCLI, Erinys, Billow AI Labs wysłane 09.10 (ostatnie, bez dalszych ponowień)
3. **Faza 2 — Monetyzacja etap 2** — AdSense po przekroczeniu 1000 UV/mc (obecnie realny ruch zewnętrzny wciąż daleko od progu); rozważyć 2-3 kolejne programy afiliacyjne
4. **Faza 3** — Newsletter, raport branżowy PDF (po ustabilizowaniu ruchu/bazy odbiorców)
5. **Faza 4 — Artykuły o AI** — świadomie odłożone (ryzyko szkodliwości błędów, praw autorskich, art. 50 ust. 4 AI Act, koszt czasowy); wrócić gdy ruch i jakość pipeline'u dojrzeją

### 🔵 Faza 4 audytu contentu — decyzja stylistyczna (Wzorzec B)
> Uwaga: to numeracja faz *audytu jakości języka* (13–19.09), niezależna od "Fazy 4 — Artykuły o AI" z planu działań powyżej.
- [ ] ~55 wpisów w stylu 1-zdaniowym bez nazwy narzędzia (konwencja ręcznych wpisów z sierpnia) — zdecydować: zostawić jako świadomy styl czy ujednolicić wg `CONTENT-GUIDE.md`. Niska pilność, decyzja stylistyczna, nie bug

### 🟡 Inne otwarte punkty
- [ ] 🆕 (03.11) `ai_tags` jako tablica (`7a3824a`, CHANGELOG v0.37) — po poprawce błędu 400/`22P02` zapisu tagów (Product Hunt, machinemail): ręcznie uruchomić `scrape-producthunt.yml` i sprawdzić `admin/logs.php` (brak 400), po 3–5 dniach `errors` PH = 0 w `admin/stats.php`. Test był tylko lokalny. Osobna decyzja: typ pola `tags` w prompcie (`openai.php`)
- [ ] 🆕 (28.10, uzupełnione 29.10) RLS — w panelu sprawdzone licznik (338 zatwierdzonych), lista Narzędzia i zapis `tool_update`; zostaje: lista i przełącznik linków afiliacyjnych oraz „Zatwierdź” na pierwszym realnym wpisie ze scrapera (kolejka pusta)
- [ ] 🆕 (29.10) RLS — opcjonalnie zawęzić kolumny `tools` dla `anon` (dziś `GRANT SELECT` na całą tabelę, bo build robi `select('*')` w 4 plikach `.astro`; wpisy `rejected` są już ukryte polityką `status = 'approved'`)
- [ ] 🆕 (28.10) Żywy test webhooka Stripe przed pierwszą sprzedażą (np. najtańszy plan + zwrot): `webhook.php` przy błędzie zapisu zwraca 200 i tylko loguje, więc zgubiony zakup nie wróci z ponowieniem Stripe
- [x] (27.10, zamknięte 7.11 — v0.42) Tokeny CSRF dla formularzy POST panelu (Zatwierdź / Odrzuć / Usuń trwale / Przenieś do kolejki / Dodaj wpis / afiliacja: dodaj i edytuj) oraz dla `verify_tool.php` — dziś tylko `api.php` je ma. Plan w 2 krokach: krok 1 zrobiony 31.10 (`71c14d2`, flagi ciasteczka sesji — patrz niżej), krok 2 (tokeny, wspólny helper w `admin/`) po kilku dniach obserwacji kroku 1. Najgroźniejszy formularz: Dodaj wpis (bez UUID, od razu `approved`)
- [x] (31.10) Flagi ciasteczka sesji na produkcji sprawdzone po ponownym zalogowaniu Pabla: `PHPSESSID` nie jest już widoczny w `document.cookie` (przed zmianą był), panel działa, więc `HttpOnly` działa. `Secure` i `SameSite=Lax` potwierdzone tylko testem lokalnym (JS nie widzi atrybutów ciasteczka `HttpOnly`) — opcjonalnie podejrzeć w DevTools → Application → Cookies
- [ ] Pozostałe ~37 oflagowanych URL-i z audytu `website_url` (głównie HTTP 403 / konsolidacje domen, niska pilność)
- [ ] Kwartalny audyt URL (`url-audit.yml`): skrypt nie powiadamia o flagowanych wpisach (job kończy się zielono) — po każdym przebiegu przejrzeć wyniki w `admin/logs.php` (source=`url_audit`) lub w artefakcie CSV. Skrypt nie odróżnia nowych flag od znanych, więc ~37 obecnych będzie wracać co kwartał; rozważyć dedup/`last_checked` dopiero gdy to zacznie przeszkadzać
- [ ] **Weryfikacja pierwszego przebiegu `url-audit.yml` (1.10.2026 lub najbliższa okazja ręcznego odpalenia).** **Właściciel: sesja techniczna z Claude Code (lub Pablo ręcznie) — NIE sesja strategiczna/analityczna.** Po pierwszym rzeczywistym uruchomieniu (zaplanowanym lub przez `workflow_dispatch`) sprawdzić w `admin/logs.php` (source=`url_audit`) albo w artefakcie CSV, czy mechanizm faktycznie zadziałał end-to-end na żywym przebiegu, nie tylko przy wcześniejszych testach ręcznych. Ten sam wzorzec weryfikacji co przy pierwszym rzeczywistym teście kroku czyszczącego w `deploy.yml` (09.09.2026)
- [ ] Amorphic Labs — możliwa nazwa firmy zamiast nazwy produktu; sprawdzić, czy nazwa w bazie powinna brzmieć "AgentMuxer"
- [ ] Brainware — decyzja ws. opisu (URL/nazwa/kategoria/cennik/logo już poprawione; nowy opis poprawny co do firmy, ale bez polskiego kontekstu z oryginału)
- [x] Surfer SEO i Woodpecker.co — obie polskie firmy z Wrocławia. Zrobione 04.10: polskie pochodzenie widoczne w opisach, zweryfikowane na żywo. Woodpecker: notowanie na GPW niepotwierdzone co do rynku (główny vs NewConnect) — nie używać w treściach bez sprawdzenia
- [x] Badge "Najpopularniejszy" na `/premium` — usunięty 2026-09-20 (`1a4b3b9`)
- [ ] ⛔ Podpięcie wypłat Stripe/PayPal w PartnerStack (ręcznie, Pablo) — **wstrzymane do decyzji prawnej** (patrz `DECISIONS.md` ADR-010: warunek 60 miesięcy dla działalności nierejestrowanej prawdopodobnie niespełniony do 1.02.2027, wypłaty affiliate na osobę fizyczną wstrzymane do potwierdzenia z księgowym)
- [ ] Newsletter, raport branżowy PDF, konta premium@/newsletter@
- [ ] Rozważyć rozszerzenie YC-OSS o dodatkowe tagi (`saas.json`, `b2b.json`) jeśli sam tag AI okaże się za wąski/za szeroki
- [ ] Rozważyć zawężenie okna `launched_at` z 90 do 30 dni po ocenie jakości pierwszej partii
- [ ] Refaktoryzacja stopki do współdzielonego komponentu `Footer.astro` (obecnie zduplikowana w 6 plikach)
- [ ] Regularnie przeglądać "Odrzucone przez AI" pod kątem fałszywych negatywów
- [ ] **Okno kandydatów 24h → 36h** w `scraper/lib/filters.php` (`CANDIDATE_WINDOW_SECONDS`) — realne ryzyko utraty wpisów w szczelinie między opóźnionymi uruchomieniami GitHub Actions (patrz sekcja migracji wyżej)
- [ ] Filtr słów kluczowych HN/BetaList/PH na pełnym tytule zamiast samej nazwy (rozważyć po ocenie jakości bieżącego parytetu z NiFi)
- [ ] 🆕 (20.10) Sprawdzić 2–3 kolejne wpisy BetaList/PH po nocnych przebiegach — opis zgodny z feedem, poprawna domena (test 20.10 dał tylko 1 wpis, PH 0)
- [ ] 🆕 (30.10) Test promptu scrapera po zmianie reguł jakości: po pierwszych nowych wpisach z potoku sprawdzić, czy łamią reguły. Zapytanie kontrolne: `SELECT COALESCE(name, raw_name), source_name, best_for_pl, left(ai_description, 200) FROM scrape_queue WHERE scraped_at > '2026-10-30 20:00+00' ORDER BY scraped_at;` — oczekiwane: `best_for_pl` bez „Dla/Idealne dla”, opis w 3. osobie, bez „Twój/Nasz”, bez „innowacyjny/najlepszy”. Przed zmianą (100 ostatnich wpisów): 4 w 1./2. osobie, 5 z marketingiem, 1 z „Dla”
- [ ] 🆕 (30.10) Istniejące wpisy z „Idealne dla…/Dla…” w `best_for_pl` (strona pokazuje „Dla: Idealne dla…”; co najmniej 12 z `hacker_news`, m.in. Otis, ngrok AI Gateway, TraceLLM, FeyNoBg, Reclip) — decyzja, czy regenerować przez „Zweryfikuj przez AI” (po jednym wpisie, wynik trzeba zatwierdzać ręcznie), czy poprawić zbiorczo
- [x] (30.10) Otis (`bc08e35c-2eeb-4ea8-b037-c22716fdb199`): podejrzenie błędnego `website_url` — adres był poprawny (potwierdzone 1.11, Triangl Labs to twórca). 25.11 wpis odrzucony razem z Markerem (CHANGELOG v0.51)
- [ ] 🆕 (20.10, zaktualizowane 04.11) Product Hunt: `source_url` = domena produktu — resolver `/r/p/ID` (`0d8bfd2`) wycofany 04.11 (CHANGELOG v0.40): z GitHub Actions 403 `cf-mitigated: challenge` także na stronie produktu, z domowego IP 301. Wyzwania nie obchodzimy. Zostaje: ręczna korekta linku przy moderacji; osobna decyzja, czy pytać PH o zgodę na API (hello@producthunt.com; bez niej API tylko niekomercyjnie). Stan w bazie: 25 zatwierdzonych wpisów ma `source_url` na `producthunt.com` (21 z poprawnym `website_url`), a 4 miały też `website_url` i logo z Product Hunt — te 4 poprawione 31.10 (AI Spend Console, Troopr AI Scrum Master, Clara AI SDR, ReWeaver AI DriftDetector; strony sprawdzone w Chrome). Trigger nadal kopiuje `source_url` do `website_url`, więc dla każdego nowego wpisu z PH link trzeba poprawić ręcznie. Logo 2 pozostałych wpisów z faviconem `producthunt.com` (Albato AI, AI Media Buyer By Creatify) poprawione 31.10
- [ ] 🆕 (31.10) Sprawdzić ręcznie wpisy z potoku z niezweryfikowanym `ai_act_risk = 'minimal'`: 185 z 191 zatwierdzonych z potoku (stan 31.10). Etykieta jest publiczna (plakietka + zdanie w FAQ JSON-LD). Decyzja Pabla: **nie** zerować ich hurtem, tylko przejrzeć; nowe wpisy od migracji `011` mają `NULL`. Przy przeglądzie pomaga `$CATEGORY_AI_ACT_HINTS` w `verify_tool.php`
- [ ] 🆕 (20.10) `yc_oss.php`: przenieść reguły z `9744d62` (kategoria spoza listy, obcinanie prefiksu) — najprościej razem z konsolidacją do `pipeline.php`
- [x] (20.10, zrobione 26.12 — v0.80) „Odrzucone przez AI” — pokazywać `error_msg` (np. „Kategoria spoza listy: …”); po „przenieś do kolejki” poprawić kategorię przed zatwierdzeniem
- [ ] Sprawdzić w "Odrzucone przez AI" wpis "AI Dubbing" (pierwszy realny przebieg BetaList, 20.09) — słuszne odrzucenie czy fałszywy negatyw
- [ ] Wyłączyć autostart NiFi w Windows Task Scheduler (pipeline zmigrowany, NiFi już niepotrzebny)
- [ ] Skonsolidować `yc_oss.php` do współdzielonego `scraper/lib/pipeline.php` (obecnie ma własną, wcześniejszą kopię logiki dedup/insert)
- [ ] Rozważyć, czy i kiedy pokazać `has_pl_support` ("Wsparcie PL") na froncie. Od 23.09 jest 3-stanowe i edytowalne w panelu, ale nigdzie niewyświetlane. Siatka "Zgodność i dane" ma 4 kolumny, więc piąty kafelek to osobna decyzja UI. Sensowne dopiero przy wyższym odsetku zweryfikowanych wpisów (obecnie prawie wszystkie NULL)
- [ ] Rewizja tekstu FAQ dla pola `eu_data_hosting`: obecny generyczny tekst ("nie trzeba polegać na dodatkowych mechanizmach transferu danych poza UE") nie jest precyzyjny dla narzędzi-nakładek na zewnętrzne modele AI (np. humai przesyła treść do Anthropic/Google w USA na podstawie DPF+SCC, mimo że `eu_data_hosting=true` dotyczy tylko infrastruktury/bazy danych w EOG). Rozważyć wariant tekstu FAQ dla tej kategorii narzędzi. Priorytet: niski, do rozważenia przy kolejnym takim przypadku
- [x] Traceforce i hiloop poprawione 09.10 (panel, zweryfikowane ze stronami producentów i profilem YC):
  Traceforce: kategoria Prawo i compliance → Cyberbezpieczeństwo AI, cennik
  Freemium → Płatne (tylko 30-dniowy trial na 10 urządzeń, potem Pro per
  urządzenie / Enterprise), nowy opis i "Dla".
  hiloop: kategoria Zarządzanie projektami → Automatyzacja procesów
  (tymczasowo, patrz punkt o luce w taksonomii), cennik Freemium → Płatne
  (brak publicznego cennika, tylko kontakt/wczesny dostęp), nowy opis i "Dla".
- [ ] Przegląd małych wpisów z potoku ("Platforma AI do X") pod kątem
  zmyśleń/błędnych opisów, zanim trafią do outreachu (08.10 usunięte z tego
  powodu: Comply.ai, PrevailComply, Florin). Niska pilność.
- [ ] Luka w taksonomii: brak kategorii dla infrastruktury ML / narzędzi
  deweloperskich AI. hiloop tymczasowo w "Automatyzacja procesów"; w
  "Zarządzanie projektami" prawdopodobnie błędnie siedzą też Rystic (symulacja
  API dla agentów) i Otis (lokalny agent AI). Do decyzji: nowa, 11. kategoria
  (np. "Narzędzia dla deweloperów AI") vs. dopasowanie do istniejących.
  Analogiczny sygnał jak przy dodaniu "Cyberbezpieczeństwo AI" (01.09).
  Nowa kategoria wymaga zmian w: tabeli categories, prompcie
  scraper/lib/openai.php, verify_tool.php (kategorie pobierane z bazy),
  category-colors.ts, CategoryIcon.astro.
- [ ] Vespper — po odpowiedzi z linkiem/dokumentem ustawić RODO/hosting UE/DPA w panelu i zweryfikować źródło obecnego `dpa_available=true` (brak publicznego źródła na 08.10)
- [ ] `ARCHITECTURE.md` nieaktualny: sekcje „AI Prompt", „CMS / Admin: Supabase Studio" (+ linia 110 o moderacji w Studio) i ADR-005 jako otwarta decyzja (linie 12, 151) — stan faktyczny w `CLAUDE.md`. Niska pilność.

---

## 🗂 Stack techniczny

| Warstwa | Technologia | Uwagi |
|---|---|---|
| Frontend | Astro 6 + Tailwind CSS v4 | SSG, 10 ikon kategorii SVG duotone, Pagefind (wyszukiwanie tekstowe) |
| ETL / Scraping | **PHP scraper + GitHub Actions** (`scraper/`) | **4 źródła** (HN/BetaList/Product Hunt/YC-OSS API), dwuwarstwowy filtr jakości. Zmigrowane z Apache NiFi 2.9.0 (lokalnie Windows) **20.09.2026** — NiFi zatrzymany, flow zachowany w `nifi-flows/` jako historyczny fallback |
| AI opisy (pipeline) | OpenAI gpt-4o-mini | Zwraca best_for_pl, is_real_product; YC branch ma dodatkowy source_context |
| AI weryfikacja (admin) | OpenAI gpt-4o-mini | `response_format: json_object`, kategoria AI Act hint dla 7/10 kategorii, logo fix wdrożony, reguły jakości języka (wg `CONTENT-GUIDE.md`), cytaty RODO/DPA/UE jako evidence (bez oceny) |
| Baza danych | Supabase PostgreSQL free | eu-central-1; 10 kategorii; trigger `promote_scrape_to_tools()` |
| Admin panel | PHP + Supabase REST API | /admin/index.php, /admin/affiliate.php, /admin/verify_tool.php, /admin/logs.php |
| Hosting | Cyberfolks (LiteSpeed) | Frontend + PHP admin + webhook |
| CDN / ochrona | Cloudflare | SSL Full, Redirect Rules (www→apex) |
| CI/CD | GitHub Actions | Auto-deploy, workflow_dispatch, SCP całego admin/, + 4 workflow scrapera (schedule + workflow_dispatch) |
| Płatności | Stripe (live mode) | checkout.php + webhook.php |
| Affiliate | PartnerStack (ClickUp) | affiliate_links + admin/affiliate.php |
| Email | PHPMailer + Cyberfolks SMTP | kontakt@aifirmy.pl |
| Analytics | Search Console (primary) + AWStats | GA4 aktywny ale niewiarygodny (adblocki) |

---

## ⚠️ Quirki techniczne — do zapamiętania

| Problem | Rozwiązanie |
|---|---|
| NiFi ReplaceText: `\n` → literalne `n`, `\"` gubi backslash | *(historyczne, NiFi zdecommissionowany 20.09)* System message jedną linią, bez cudzysłowów |
| InvokeHTTP connection pool cache | *(historyczne)* Stop flow 30s → Start po zmianie konfiguracji |
| `nifi.cmd status` fałszywy alarm | *(historyczne)* Sprawdzić `java -version`, logi przed założeniem awarii |
| Repo ma prefiks `frontend/` dla kodu Astro | Zawsze `git add frontend/src/...` |
| PowerShell + nazwy plików z `[...]` | Cudzysłowy wokół ścieżki w `git add` |
| `contains('x')` w NiFi EL dla krótkich słów | *(historyczne)* Podciąg, nie całe słowo — użyj `matches('(?i).*\bx\b.*')`. **W PHP ten sam problem naprawiony przez `preg_match('/\bai\b/i', ...)`** w `scraper/lib/filters.php` |
| PHP `strict_types` + niepewny JSON z AI | `is_string()` guard przed `trim()`/`mb_strtolower()` |
| PHP `try/catch (Exception)` nie łapie `TypeError` | Łapać `\Throwable` |
| Cichy 502 bez logów PHP | Checkpointy czasowe + `register_shutdown_function` |
| Nowa wartość enum w NiFi/triggerze bez CHECK constraint | Zawsze zweryfikować `pg_get_constraintdef` przed dodaniem nowej wartości |
| Usunięcie "nieużywanego" importu bez sprawdzenia efektów ubocznych | `@astrojs/sitemap` wyglądał martwo, generował pliki jako efekt uboczny builda |
| `grep -c` na zminifikowanym pliku w jednej linii | Liczy pasujące LINIE nie wystąpienia — użyj `grep -o ... \| wc -l` |
| Weryfikacja zmian zaraz po deployu | Dodaj `?cachebust=X`, Cloudflare cache potrzebuje chwili nawet po Purge |
| Regex w PHP wymagający konkretnej kolejności atrybutów HTML | HTML nie wymusza kolejności — ekstrahuj cały tag, potem dopasuj atrybuty osobno |
| Brak www→apex redirect mimo poprawnego `<link rel="canonical">` | Canonical tag nie zastępuje twardego 301 — potrzebna osobna reguła CDN/serwera |
| Cloudflare "DNS may not be proxying" ostrzeżenie mimo poprawnej konfiguracji | Zweryfikować bezpośrednio w DNS → Records przed zaufaniem ostrzeżeniu UI |
| GA4 pokazuje zero mimo realnego ruchu | Sprawdzić czy `gtag.js` faktycznie wysyła beacon (nie tylko czy się ładuje) — może być blokowany w trybie "stub" przez adblocki; Search Console/AWStats jako niezależna weryfikacja |
| `git push` rejected (fetch first) przy pracy na 2 komputerach | Standardowe: `git pull --rebase && git push`; zawsze `git log --oneline` na remote przed dalszą pracą jeśli coś niepokoi |
| **GitHub Actions `schedule` uruchamia się z dużym opóźnieniem (~5-6h obserwowane)** | Nie zakładać awarii tylko po niezgodności godziny w harmonogramie z faktycznym czasem uruchomienia — sprawdzić historię runów w Actions. Przy dwóch konkurujących pipeline'ach (np. NiFi + GitHub Actions) ten, który realnie uruchamia się wcześniej, "wygrywa" dedup — nie znaczy to, że drugi jest zepsuty |
| Stats `inserted: 0` w scraperze mimo `fetched`/`filtered` > 0 | Sprawdzić `duplicates` — może być inne źródło/proces, które już wstawiło te same rekordy pierwsze, zanim dedup zdążył zadziałać w tym uruchomieniu |

---

## 🔗 Linki

| Zasób | URL |
|---|---|
| Strona | https://aifirmy.pl |
| Panel admina | https://aifirmy.pl/admin/index.php |
| Panel afiliacyjny | https://aifirmy.pl/admin/affiliate.php |
| Repo | https://github.com/siwy126Pablo/aifirmy-pl |
| Supabase | https://supabase.com/dashboard/project/szassqzvivdgvpkciyif |
| Notion — projekt | https://www.notion.so/aifirmy-pl-Katalog-AI-i-SaaS-373b4cccb4af81bb9ec5ef0a5ca32318 |
| Notion — status sesji | https://app.notion.com/p/374b4cccb4af8103afbbc353f9fd300e |
| Notion — runbook | https://app.notion.com/p/377b4cccb4af818ab4a8efb3248426c3 |
| Notion — drafty LinkedIn | https://app.notion.com/p/3c5b4cccb4af81a08f4cd24070dffab9 |
| AWStats (Cyberfolks) | https://s103.cyber-folks.pl:2223/CMD_AWSTATS/aifirmy.pl/index.html |
| Keep-alive repo | https://github.com/siwy126Pablo/aifirmy-ping |
| Stripe Dashboard | https://dashboard.stripe.com |
| PartnerStack | https://partnerstack.com |
