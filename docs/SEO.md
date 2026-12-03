# 🔍 SEO.md — aifirmy.pl

> Źródło prawdy dla cyklicznych sesji SEO — analogicznie do CONTENT-GUIDE.md dla tonu treści.
> Ten czat (Claude.ai, projekt aifirmy.pl) służy jako stałe miejsce do przeprowadzania tych sesji.
> Aktualizuj przy każdej sesji: dopisz sekcję `## Sesja YYYY-MM-DD` na dole, zadania → Notion Todo (sekcja P001).

---

## 🎯 Cel dokumentu

Cykliczna (np. co 1-2 tygodnie) kontrola stanu SEO: co działa, co się zepsuło, co wymaga korekty kursu.
Nie duplikuje `STATUS.md` (tam żyje ogólny status projektu) — ten plik jest wąsko wyspecjalizowany w SEO/widoczności.

## ⚠️ Ograniczenie sesji / dostęp do danych

**Aktualizacja 13.09.2026 (część 2):** przez connector Chrome (przeglądarka Pabla, zalogowana sesja)
udało się wejść bezpośrednio do żywego Google Search Console i pobrać aktualne liczby —
patrz sekcje "Indeksowanie" i "Trend ruchu" niżej, to już nie są dane ręcznie przepisane ze STATUS.md.
Nadal brak stałego konektora API (Ahrefs/Semrush) do słów kluczowych/backlinków — do tego wciąż potrzebny
byłby albo dostęp przez przeglądarkę przy każdej sesji, albo osobny konektor MCP.
**Rekomendacja pozostaje aktualna:** jeśli Pablo chce, żeby te dane ciągnęły się automatycznie bez
przechodzenia przez przeglądarkę za każdym razem, warto rozważyć podłączenie dedykowanego konektora GSC.

---

## 📊 Fundament techniczny — status (na podstawie CLAUDE.md/STATUS.md, wrzesień 2026)

| Element | Status |
|---|---|
| Sitemapa (`@astrojs/sitemap`) | ✅ Naprawiona (był bug 23.07 — przypadkowe usunięcie) |
| Trailing slash na linkach wewnętrznych | ✅ Naprawione we wszystkich 4 miejscach (commit `9f2c7f1`) |
| Redirect www→apex | ✅ Cloudflare Redirect Rule, 301 (31.08) |
| Canonical tagi | ✅ Obecne (`<link rel="canonical">`), potwierdzone live |
| JSON-LD `FAQPage` | ✅ Generowany z tej samej tablicy co widoczna treść (bez ryzyka rozjazdu) |
| Schema.org `SoftwareApplication` | ✅ Wdrożone na stronach narzędzi |
| Schema.org `BreadcrumbList` / `Organization` | ❌ **Brak** — nie potwierdzone w żadnym dokumencie, niski koszt wdrożenia |
| Osierocone strony po zmianie statusu | ✅ Naprawione (`deploy.yml`, commit `d62e41c`, 09.09) |
| AI-content disclosure (zgodność z AI Act art. 50) | ✅ W stopce wszystkich stron |
| Meta description/OG/Twitter Card | ✅ Obecne na stronach narzędzi (potwierdzone live, patrz niżej) |
| GA4 | ⚠️ Znane niewiarygodne (ad-blockery w trybie stub) — Search Console/AWStats jako źródło prawdy |

**Wniosek:** fundament techniczny jest w dobrym stanie — sierpień/wrzesień to była seria realnych napraw,
nie jest to obszar wymagający pilnej interwencji. Uwaga przenosi się na **treść, dystrybucję i drobne luki**.

---

## 🔴 Nowe ustalenia z tej sesji (live-check, 2026-09-13)

Sprawdzona żywa strona narzędzia (`/narzedzia/feynobg/`) ujawniła dwa konkretne problemy:

### 1. Meta description łamie własne zasady tonu (CONTENT-GUIDE.md)
Live meta description dla FeyNoBg:
> "FeyNoBg to innowacyjny model do automatycznego usuwania tła. Dzięki najlepszemu pomiarowi S w czterech benchmarkach, jest doskonałym narzędziem dla twórców wizualnych."

Problemy:
- **"innowacyjny", "najlepszemu", "doskonałym"** — trzy superlatywy/marketingowe słowa w jednym zdaniu, wprost zabronione przez `CONTENT-GUIDE.md` sekcja 1 ("Zero wykrzykników, zero superlatywów")
- **"najlepszemu pomiarowi S w czterech benchmarkach"** — wygląda na halucynację/zgubiony kontekst benchmarku (niejasne co to za metryka "S") — pasuje do znanego wzorca z `CONTENT-GUIDE.md` checklisty ("Halucynacje nazw produktów/modeli")
- To pole trafia bezpośrednio do meta description / OG / Twitter Card = widoczne w wynikach wyszukiwania i przy udostępnianiu — słaby, niewiarygodnie brzmiący opis w SERP obniża CTR niezależnie od pozycji

**To nie jest tylko problem contentowy — to problem SEO (CTR w wynikach wyszukiwania).**
Prawdopodobnie nie odosobniony przypadek — `CONTENT-GUIDE.md` już flaguje "ton marketingowy" jako pozycję do audytu próbki 15-20 wpisów. Warto przy następnym audycie contentowym specyficznie sprawdzić opisy pod kątem tego, czy tekst nadaje się na meta description (SERP-safe), nie tylko pod kątem tonu na stronie.

### 2. Title tag generyczny na wszystkich stronach narzędzi
Wzorzec: `"{Nazwa} — aifirmy.pl"` (potwierdzone live). Nie zawiera kategorii ani wyróżnika (RODO/AI Act).
Dla katalogu, gdzie **unikalny wyróżnik to RODO/AI Act** (PLN — bonus, nie core, patrz niżej), title nie wykorzystuje tego do przechwytywania long-tail zapytań typu "[narzędzie] RODO", "[narzędzie] AI Act ryzyko".

**Potencjalny kierunek (do decyzji, nie do wdrożenia bez ustalenia z Pablo):**
`"{Nazwa} — opis, RODO | aifirmy.pl"` lub podobny wzorzec z kategorią/wyróżnikiem RODO/AI Act.
Cena celowo pominięta — przy 0,9% pokryciu `price_from_pln` wzorzec z ceną byłby pusty/mylący dla ~99% stron; do rewizji dopiero przy wyższym fill rate.
Wymaga przemyślenia długości (Google przycina ~60 znaków) i testu na kilku przykładach przed zmianą globalnego szablonu.

### 3. Potwierdzone live: badge RODO "✗ Nie" (już znany punkt z audytu UX 13.09)
Live strona pokazuje "RODO ✗ Nie" mimo że FAQ tuż pod spodem poprawnie tłumaczy "brak potwierdzonej zgodności ≠ naruszenie".
Rozjazd między binarnym badge a niuansowym FAQ — to jest realny problem UX **i** SEO pośrednio (rich snippet/structured data pokazujące "Nie" może wpływać na to, jak Google interpretuje treść, choć nie ma na to bezpośredniego dowodu — warto to monitorować, nie traktować jako pewnik).

---

## 📈 Trend ruchu i indeksowania — dane live z GSC (aktualizowane przez connector Chrome)

| Data | Kliknięcia (GSC) | Zaindeksowane strony |
|---|---|---|
| ~23.07 | 4 | 59 |
| ~30.07 | 5 | 142 |
| ~06.08 | 8 | 144-155 |
| 23.08 | 12 | 198 |
| ~30.08 | 15 | 198 |
| 13.09 (live) | 19 *(ostatnie 3 mies.)* | 275 *(dane GSC na 04.09)* |
| **20.09 (live)** | **24** *(ostatnie 3 mies.)* | **303** *(niezindeksowane: 203)* |

**Rozstrzygnięcie wcześniejszej obserwacji "utknęło na 198":** ✅ nieaktualne — to był po prostu brak nowszego
pomiaru w STATUS.md po 30.08, nie realny problem indeksacji. Indeksacja rośnie razem z katalogiem.

**Skuteczność wyszukiwania (3 miesiące, GSC → Skuteczność):** 19 kliknięć, 2,4 tys. wyświetleń,
CTR średni **0,8%**, średnia pozycja **18,5**. CTR 0,8% przy pozycji ~18 nie jest samo w sobie alarmujące
(pozycja 18 to druga strona wyników — naturalnie niski CTR), ale potwierdza, że jakość meta description
(patrz sekcja niżej) ma znaczenie w miarę jak pozycje będą się poprawiać.

### 🔎 Rozbicie "Niezindeksowano" (174 stron, GSC → Indeksowanie → Strony, stan na 04.09.2026)

| Przyczyna | Źródło | Liczba stron | Ocena |
|---|---|---|---|
| Strona zawiera przekierowanie | Strona internetowa | **91** | ⚠️ Do sprawdzenia — patrz niżej |
| Alternatywna strona z prawidłowym tagiem kanonicznej | Strona internetowa | 50 | ✅ Oczekiwane/nieszkodliwe — Google poprawnie wskazuje kanoniczną wersję |
| Strona zeskanowana, ale jeszcze nie zindeksowana | Systemy Google | 18 | ✅ Normalne dla rosnącego katalogu, kwestia czasu/autorytetu domeny |
| Strona wykryta — obecnie niezindeksowana | Systemy Google | 14 | ✅ Normalny zaległy crawl budget |
| Nie znaleziono (404) | Strona internetowa | 1 | 🟢 Pojedynczy przypadek, niski priorytet — zidentyfikować URL |

**✅ Ustalone (13.09, przez GSC "Sprawdzenie adresu URL" + weryfikację live w przeglądarce):**
Sprawdzony przypadek `http://aifirmy.pl/kategoria/finanse`. Narzędzie inspekcji URL w GSC pokazało dwie strony odsyłające:
`https://aifirmy.pl/kategoria/finanse/` (poprawna, kanoniczna) oraz **`http://aifirmy.pl/narzedzia/lexi-by-infakt/`** —
czyli Google w pewnym momencie zeskanował stronę narzędzia `lexi-by-infakt` przez `http://` (nie https), a względny
link do kategorii (`/kategoria/finanse/`) odziedziczył wtedy protokół strony, z której został znaleziony.

Weryfikacja: aktualny kod źródłowy generuje link poprawnie — `href="/kategoria/finanse/"` (sprawdzone przez DOM,
rozwiązuje się do `https://...`). Sama strona `http://aifirmy.pl/narzedzia/lexi-by-infakt/` dziś **poprawnie
przekierowuje** do wersji https+slash (sprawdzone bezpośrednią nawigacją w przeglądarce). **Wniosek: to rezydualny,
historyczny wpis w indeksie Google (najpewniej sprzed dodania reguły Cloudflare 31.08, albo z okresu przejściowego),
nie aktywnie generowany błąd.** Nie wymaga zmiany w kodzie — powinien wygasnąć z indeksu Google samoistnie w miarę
ponownego skanowania. Nie ma potrzeby dalszej akcji, poza obserwacją czy liczba "Strona zawiera przekierowanie"
(91) faktycznie spada w kolejnych tygodniach zamiast rosnąć.

**Backlinki:** tylko 1 potwierdzony zewnętrzny backlink w całej historii projektu (piperic.com → wpis o Descript, 23.08).

---

## 🔷 Microsoft / Bing Webmaster Tools (dodane 20.09.2026, przez connector Chrome)

Witryna dodana w Bing Webmaster Tools (~15.09). Stan bardzo inny niż w Google:

| | Google | Bing |
|---|---|---|
| Zaindeksowane strony | 303 | **1** (tylko strona główna) |
| Kliknięcia (3 mies.) | 24 | **0** |
| Wyświetlenia (3 mies.) | 2,8 tys. | **0** |

Sitemapa działa poprawnie (zgłoszona 10.09, ostatnio przeczytana 20.09, status "Success", 305 URL-i
wykrytych — spójne z Google). Bing *wie* o wszystkich stronach, ale nie przeszedł jeszcze z "wykryte"
do "zaindeksowane" poza stroną główną — normalne dla świeżo dodanej witryny, Bing indeksuje wolniej
niż Google.

**IndexNow nie jest skonfigurowany** — protokół Microsoftu (wspierany też częściowo przez Yandex) do
natychmiastowego powiadamiania wyszukiwarki o nowych/zmienionych stronach zamiast czekania na crawler.
Przy regularnym dodawaniu nowych narzędzi do katalogu, tani sposób na przyspieszenie indeksacji w Bing.
**Rekomendacja (niski/średni priorytet):** rozważyć wdrożenie IndexNow.

**Aktualizacja 11.10.2026:** etap 1 IndexNow zrobiony 05.10 (`5038e44`) — plik klucza w
`frontend/public/`. Aktualny stan Bing: patrz "Sesja 2026-10-11" na dole.

**Etap 2a zrobiony 11.10.2026** (`cf343af`): `deploy.yml` przy każdym deployu porównuje sitemapę z
produkcji z sitemapą z nowego builda i zgłasza do `www.bing.com/indexnow` tylko dodane i usunięte URL-e.
Input `submit_all` w `workflow_dispatch` zgłasza wszystkie. Zmiany treści bez zmiany URL nie są
zgłaszane — etap 2b zamknięty 16.10 decyzją "nie robimy" (patrz niżej).

**Etap 2a zweryfikowany 16.10.2026:** pierwsze realne zgłoszenie 13.10; adnotacje kroku w Actions zgadzają
się 1:1 z listą zgłoszonych URL-i w Bing WMT. Szczegóły: "Sesja 2026-10-16" na dole.

**Do obserwacji w kolejnych sesjach:** czy liczba zaindeksowanych stron w Bing rośnie z tygodnia na
tydzień (sitemapa jest poprawna, więc brak wzrostu po kilku tygodniach byłby sygnałem wartym zbadania).

## 🎯 Otwarte punkty z innych dokumentów, istotne dla SEO

Z `STATUS.md`, sesja UX 13.09 (część nakłada się bezpośrednio na SEO/CTR):
- Hero strony głównej nie komunikuje wyróżnika RODO/AI Act/UE (tylko na `/premium`) — traci szansę na trafienie w intencję wyszukiwania już na landing page
- Brak widocznego pola wyszukiwania tekstowego na `/narzedzia/` — tylko pigułki kategorii

**Skorygowane w tej sesji:** `CHANGELOG.md` v0.14 dokumentuje jawną decyzję (13-15.09) o zmianie pozycjonowania z "RODO + AI Act + PLN" na **"RODO + AI Act"** (PLN jako bonus, nie core) — powód: `price_from_pln` ma tylko 0,9% pokrycia (3/329 wpisów), za mało żeby budować wokół tego UI czy przekaz SEO. To rozstrzyga, nie otwarty temat: brak cen PLN w UI **nie jest** utraconą okazją SEO do naprawienia teraz, tylko świadomym kompromisem do rewizji dopiero przy wyższym fill rate.

Z `CONTENT-GUIDE.md`, sekcja 5 (checklist do audytu contentowego — częściowo pokrywa się z SEO):
- Diakrytyki, zgodność gramatyczna, ton marketingowy — wszystko to trafia do meta description/treści widocznej w SERP

---

## 🧭 Rekomendacje / propozycje zmian z tej sesji

**Wysoki priorytet (realny problem SEO, nie tylko kosmetyka):**
1. ~~Zweryfikować świeży stan indeksacji w Search Console~~ ✅ **Zrobione tą sesją (przez connector Chrome)** — 275 zaindeksowanych, rośnie, nieaktualna obawa
2. ~~Sprawdzić źródło dwóch `http://` URL-i~~ ✅ **Zrobione tą sesją** — historyczny wpis w indeksie Google, kod jest poprawny, redirect działa, nie wymaga akcji
3. Przejrzeć próbkę meta descriptions pod kątem superlatywów/halucynacji (nie tylko treść na stronie, ale konkretnie pole trafiające do `<meta description>`/OG/Twitter) — rozszerzyć checklistę `CONTENT-GUIDE.md` sekcja 5 o tę optykę

**Średni priorytet:**
4. ~~Rozważyć wzbogacenie `<title>` o kategorię/wyróżnik zamiast generycznego `"{Nazwa} — aifirmy.pl"`~~ ✅ **Zrobione 11.10.2026** (`ea3f331`) — wzorzec `"{Nazwa} — RODO, DPA, AI Act | aifirmy.pl"`, patrz "Sesja 2026-10-11"
5. Dodać `BreadcrumbList` JSON-LD (tani do wdrożenia, poprawia rich snippets)

**Niski priorytet / do obserwacji:**
6. Monitorować, czy badge RODO/DPA "✗ Nie" ma mierzalny wpływ SEO (niepewne, ale warto mieć na radarze przy okazji naprawy UX)

**Nie-SEO, ale blokujące SEO pośrednio (już znane, patrz STATUS.md):**
7. Brak backlinków poza jednym przypadkiem — to pytanie o dystrybucję, nie o technikalia strony. Backlinki pozyskujemy przez prośby o link do wpisu w minimalnym outreachu do dostawców (ADR-011); LinkedIn nie jest kanałem.

---

## 🔁 Format cyklicznej sesji (checklist na start)

1. **Search Console** (jeśli podłączony konektor, użyj go zamiast ręcznych liczb): kliknięcia, wyświetlenia, zaindeksowane strony, nowe błędy Coverage
2. **Bing Webmaster Tools**: te same metryki co GSC, plus status sitemapy i IndexNow
3. **AWStats**: realny ruch vs. boty (GA4 nadal traktujemy jako niewiarygodne)
4. **Backlinki**: nowe od ostatniej sesji (GSC → Links, lub ręcznie)
5. **Spot-check 2-3 nowych stron narzędzi**: title/meta/schema/trailing slash/ton opisu
6. **Przegląd otwartych punktów** z tego pliku i z `STATUS.md` backlog dot. SEO
7. Dopisać `## Sesja YYYY-MM-DD` na dole tego pliku + zaktualizować zadania w Notion (sekcja P001)

---

## 📝 Historia sesji

### Sesja 2026-09-13 (pierwsza sesja, ustanowienie dokumentu)

**Zrobione:** przegląd dokumentacji projektu (CLAUDE.md/STATUS.md/CONTENT-GUIDE.md), live-check jednej strony narzędzia przez `web_fetch` (brak dostępu do GSC/Ahrefs/Semrush w tym czacie).

**Znalezione:** meta description z superlatywami i prawdopodobną halucynacją benchmarku (FeyNoBg); title tag generyczny bez wyróżnika RODO/AI Act; potwierdzone live zaindeksowanie badge'a RODO "✗ Nie" (już znane z audytu UX); zaindeksowane strony utknęły na 198 w dwóch ostatnich pomiarach GSC mimo wzrostu katalogu.

**Zadania przekazane do Notion Todo (P001):** patrz sekcja SEO w todo.

**Otwarte na następną sesję (zaktualizowane po części 2):** próbka audytu meta descriptions (5-10 losowych narzędzi), sprawdzenie źródła `http://` URL-i, decyzja o stałym konektorze GSC vs. sprawdzanie przez przeglądarkę co sesję.

### Sesja 2026-09-13, część 2 (live GSC przez connector Chrome)

**Zrobione:** dostęp do żywego panelu Google Search Console przez connector Chrome (zalogowana sesja Pabla) — zakładki Skuteczność i Indeksowanie → Strony.

**Znalezione:**
- Rozstrzygnięte pytanie z części 1: indeksacja **nie** utknęła — 275 stron zaindeksowanych (wg danych GSC na 04.09.2026), rosnąca razem z katalogiem. Wcześniejsza obawa wynikała z braku nowszego ręcznego pomiaru w STATUS.md, nie z realnego problemu.
- Skuteczność 3 miesiące: 19 kliknięć, 2,4 tys. wyświetleń, CTR 0,8%, śr. pozycja 18,5
- Nowe, wcześniej nieznane ustalenie: 91 stron w kategorii "Strona zawiera przekierowanie" (status weryfikacji: Niepowodzenie od 05.08), w tym dwa przykłady z protokołem `http://` zamiast `https://` — źródło nie zostało ustalone w tej sesji, wymaga sprawdzenia czy to tylko rezydualny stary indeks czy aktywnie generowany link
- Pozostałe kategorie niezindeksowanych stron (50 alternatywne/kanoniczne, 18 zeskanowane-nie zindeksowane, 14 wykryte-nie zindeksowane, 1× 404) ocenione jako normalne/oczekiwane dla rosnącego katalogu

**Otwarte na następną sesję:** ustalić źródło `http://` URL-i; sprawdzić szczegóły niepowodzenia walidacji z 05.08 w GSC ("Sprawdź szczegóły"); zidentyfikować konkretny URL za pojedynczym 404.

### Sesja 2026-09-13, część 3 (zamknięcie wątku http://, przez connector Chrome)

**Zrobione:** GSC → Sprawdzenie adresu URL dla `http://aifirmy.pl/kategoria/finanse`; inspekcja DOM na `narzedzia/lexi-by-infakt/` (źródło linku); weryfikacja redirectu bezpośrednią nawigacją w przeglądarce.

**Znalezione:** strona odsyłająca to `http://aifirmy.pl/narzedzia/lexi-by-infakt/` — Google zeskanował tę stronę kiedyś przez http, a względny link do kategorii odziedziczył wtedy ten protokół. Aktualny kod generuje link poprawnie (`href="/kategoria/finanse/"`), a http:// wersja strony dziś poprawnie przekierowuje do https+slash. **Wniosek: rezydualny, historyczny wpis w indeksie, nie aktywny błąd — zamknięte, bez akcji.**

**Otwarte na następną sesję:** próbka audytu meta descriptions (5-10 losowych narzędzi, punkt priorytetowy #3 w rekomendacjach); obserwacja czy liczba "Strona zawiera przekierowanie" (91) spada w kolejnych tygodniach; zidentyfikować konkretny URL za pojedynczym 404.

### Sesja 2026-09-20, część 4 (korekta po uwadze Claude Code — regresja pozycjonowania PLN)

**Kontekst:** przy synchronizacji tego pliku z repo, Claude Code zauważył, że wersja SEO.md z tej sesji cofa korektę z commita `f5d6222` — traktowała ceny PLN jako wciąż aktywny, "utracony" wyróżnik SEO.

**Poprawione:** `CHANGELOG.md` v0.14 (13-15.09) dokumentuje jawną decyzję: pozycjonowanie zmienione z "RODO + AI Act + PLN" na **"RODO + AI Act"** (PLN jako bonus, nie core) — powód: `price_from_pln` ma tylko 0,9% pokrycia (3/329 wpisów). Trzy miejsca w tym pliku błędnie sugerowały, że brak cen PLN w UI to otwarta strata SEO do naprawienia: sekcja o `<title>` (x2 — diagnoza i proponowany wzorzec z "ceną") oraz sekcja "Otwarte punkty". Wszystkie poprawione, żeby odzwierciedlać, że to świadomy, rozstrzygnięty kompromis, nie otwarty temat. Trzecie miejsce (proponowany wzorzec `<title>` z "ceną") zostało przeoczone przy pierwszej korekcie i doprecyzowane dopiero po ponownym przeglądzie zsynchronizowanego pliku.

**Nauka na przyszłość:** przy pisaniu SEO.md sprawdzać `CHANGELOG.md`/`DECISIONS.md` pod kątem świeżych zmian pozycjonowania, nie tylko `STATUS.md`/`CONTENT-GUIDE.md` — decyzje strategiczne (jak ta o PLN) czasem żyją tylko w `CHANGELOG.md` bez formalnego ADR.

### Sesja 2026-09-20, część 5 (Bing Webmaster Tools, przez connector Chrome)

**Zrobione:** odświeżenie danych GSC (24 kliknięcia, 2,8 tys. wyświetleń, 303 zaindeksowane — wzrost
zgodny z trendem); pierwsze sprawdzenie Bing Webmaster Tools (Site Explorer, Sitemaps, IndexNow,
Search Performance).

**Znalezione:** Bing ma poprawnie działającą sitemapę (305 URL wykrytych, zgodne z Google), ale
zaindeksowaną tylko stronę główną — reszta czeka na crawl. Zero ruchu z Bing w 3 mies. (oczekiwane,
witryna dodana ~15.09). IndexNow nieskonfigurowany — możliwość przyspieszenia indeksacji.

**Otwarte na następną sesję:** sprawdzić czy liczba zaindeksowanych stron w Bing rośnie; próbka audytu
meta descriptions (wciąż otwarte z poprzednich sesji); rozważyć IndexNow.

### Sesja 2026-09-30 (korekta ustalenia z sesji 2026-09-13, część 3 — http://)

**Korekta:** wniosek z 13.09 ("rezydualny, historyczny wpis w indeksie, nie aktywny błąd — zamknięte, bez akcji")
był **błędny**. Jak dokumentuje `CHANGELOG.md` [v0.19] (21.09), `http://aifirmy.pl` był realnym, aktywnym,
**site-wide** błędem: każda strona pod `http://` zwracała 200 OK z pełną treścią, bez 301 na `https://`
(potwierdzone `curl` zarówno na stronie narzędzia, jak i na stronie głównej). Naprawione 21.09.2026 po stronie
Cloudflare — włączone "Always Use HTTPS"; `curl` potwierdza 301 `http://` → `https://`. Oryginalne sekcje z 13.09
(wyżej w tym pliku) zostawione bez zmian jako zapis historii.

**Najbardziej prawdopodobne źródło błędnego wniosku — HSTS w przeglądarce:** test z 13.09 polegał na bezpośredniej
nawigacji do `http://aifirmy.pl/narzedzia/lexi-by-infakt/` w przeglądarce Pabla (przez connector Chrome). Jeśli
przeglądarka miała zapamiętaną politykę HSTS dla domeny z wcześniejszych wizyt, sama po cichu przepisała `http://` na
`https://` **przed wysłaniem żądania** (wewnętrzny redirect 307 w przeglądarce, żądanie http nigdy nie trafia do
serwera). Wynik "przekierowuje na https" był więc fałszywie pozytywny: pokazywał zachowanie przeglądarki, nie serwera.
Prawdziwy klient bez zapamiętanego HSTS (Googlebot, `curl`, nowa przeglądarka) wysyłał żądanie http i dostawał
200 zamiast 301. Tłumaczy to też, dlaczego Google w ogóle miał w indeksie URL-e `http://` i względne linki
dziedziczące ten protokół: to nie był artefakt historyczny, tylko stan bieżący.

**Nauka na przyszłość:** redirecty (http→https, www→apex, trailing slash) weryfikować **`curl -sI`** (albo innym
klientem bez stanu), nie nawigacją w przeglądarce. Przeglądarka z historią wizyt może ukryć brak redirectu po stronie
serwera przez HSTS, cache 301 lub autouzupełnianie. Szczególnie ważne przy testach przez connector Chrome, bo to
przeglądarka Pabla z pełną historią domeny.

**Otwarte na następną sesję:** sprawdzić w GSC, czy liczba "Strona zawiera przekierowanie" (91 na 13.09) i
wpisy `http://` zaczęły spadać po naprawie z 21.09.

### Sesja 2026-10-11 (title stron narzędzi, pomiar GSC, IndexNow, diagnoza spadku wyświetleń)

**Zrobione:**
- **Nowy `<title>` stron narzędzi** (`ea3f331`): `"{Nazwa} — RODO, DPA, AI Act | aifirmy.pl"`; gdy wynik
  przekracza 60 znaków, sufiks `" | aifirmy.pl"` jest pomijany. Na 309 zatwierdzonych narzędzi pełny wzorzec
  ma 307 stron, skrócony 2, żadna nie przekracza 60 znaków. "RODO, DPA, AI Act" to etykieta tematu, nie ocena
  zgodności (nie zależy od `rodo_compliant`). `og:title` i `twitter:title` mają ten sam tekst; w `Layout.astro`
  nowy opcjonalny prop `titleOverride`. Strona główna, `/narzedzia/`, kategorie i meta description bez zmian.
  Zamyka punkt 4 rekomendacji.
- **Pomiar GSC** (okno 28 dni: 11.09–08.10): 8 kliknięć, 477 wyświetleń (poprzednio, okno do 19.09:
  11 kliknięć, 1 751 wyświetleń).
- **Przegląd IndexNow, etap 1** — plik klucza dodany 05.10 (`5038e44`).
- **IndexNow, etap 2a** (`cf343af`, `deploy.yml`): diff sitemapy produkcja vs build → dodane i usunięte URL-e
  POST-em do `www.bing.com/indexnow`; input `submit_all` w `workflow_dispatch`; `continue-on-error`, więc
  IndexNow nie wywraca deployu. Weryfikacja: push + Run workflow → "brak zmian, pomijam". Prawdziwy POST
  jeszcze nie wykonany.

**Znalezione:**
- **Spadek wyświetleń w Google:** początek 15–16.09, stopniowy do 22.09. Liczba stron z wyświetleniami spadła
  ze 125 do 36 (8–21.09 vs 25.09–8.10); utracone strony były na pozycjach 13–57.
- **Brak przyczyny technicznej:** inspekcja URL, sitemapa i przekierowania 301 OK.
- Zmiana HTTPS (21.09) i spam update Google (24.09) nastąpiły po początku spadku, więc nie są jego przyczyną.
- **GSC → Indeksowanie:** "Strona zawiera przekierowanie" 106 (91 na 13.09), 404: 40 (1 na 13.09).
  Co najmniej jeden z tych 404 to odrzucony wpis sprzed v0.4: `uild-a-asic-gent-from-cratch-ools`
  („Build a Basic AI Agent from Scratch: Tools", status `rejected`, slug sprzed naprawy `slugify()` z
  09.06.2026) — 404 jest tu poprawne. Podejrzenie buga `slugify()` zamknięte 11.10 jako fałszywy alarm.
- **Bing:** 63 strony zaindeksowane (1 na 20.09), 41 wykluczone, 10 cytowań w AI Performance.

**Otwarte na następną sesję:** efekt nowego title w GSC (kliknięcia/wyświetlenia, okno 28 dni); czy liczba
stron z wyświetleniami wraca; "Strona zawiera przekierowanie" i 404 w GSC; dalszy wzrost indeksacji w Bing;
pierwsze realne zgłoszenie IndexNow (log kroku w Actions); decyzja o etapie 2b (zmiany treści bez zmiany
URL) po kilku dniach.

### Sesja 2026-10-16 (weryfikacja IndexNow etap 2a, stan Bing)

**Zrobione:** przegląd adnotacji kroku IndexNow we wszystkich deployach od 11.10 i porównanie z zakładką
IndexNow w Bing Webmaster Tools (przez connector Chrome).

| Run | Data | Adnotacja w Actions | Bing WMT (Submitted URLs) |
|---|---|---|---|
| #269 | 13.10 | zgłoszono 1 URL-i, HTTP 200 | `pomerado` |
| #270 | 14.10 | zgłoszono 3 URL-i, HTTP 200 | `boxesdev`, `byteask`, `caveman` |
| #271 | 14.10 | brak zmian, pomijam | — |
| #272 | 15.10 | zgłoszono 2 URL-i, HTTP 200 | `papaya`, `agent-relay` |
| #273, #274 | 15.10 | brak zmian, pomijam | — |
| #275 | 16.10 | zgłoszono 1 URL-i, HTTP 200 | `plyxl` |

**Znalezione:**
- **IndexNow 2a działa end-to-end:** pierwsze realne zgłoszenie 13.10 (#269); deploye bez nowych narzędzi
  poprawnie nic nie wysyłają. Pełnych logów kroków nie sprawdzono (Chrome niezalogowany do GitHuba) —
  weryfikacja na podstawie adnotacji i listy w Bing.
- **Bing:** 89 stron zaindeksowanych (11.10: 63), 31 wykluczonych (41), 3 ostrzeżenia. Search Performance od
  13.09: 1 kliknięcie, 15 wyświetleń. Wykres IndexNow pokazuje 328 zgłoszeń (324 + 1 + 3) — 15–16.10 jeszcze
  nie wliczone, choć są już na liście URL-i. Z 05.10 lista pokazuje tylko stronę główną zamiast 324 URL-i;
  licznik się zgadza, więc traktowane jako sposób prezentacji w Bing.
- **Ostrzeżenia w adnotacjach `deploy.yml`:** `ubuntu-latest` przechodzi na Ubuntu 26 od 19.10.2026 (dotyczy
  też workflowów scrapera i url-audit); `actions/checkout@v4` i `actions/setup-node@v4` targetują Node 20 i są wymuszane na Node 24.

**Decyzja — etap 2b (zmiany treści bez zmiany URL): nie robimy.** Po większej partii poprawek w panelu
deploy z `submit_all`; pojedyncze edycje Bing złapie przy własnym recrawlu. Powód: Bing ma zaindeksowanych
89 z ok. 330 stron, edycji jest mało, a ADR-011 preferuje tanie ruchy bez nowej logiki w CI. Do rozważenia
wariant z `<lastmod>` w sitemapie (diff po dacie zmiany), jeśli kiedyś `lastmod` będzie potrzebny dla
Google — najpierw sprawdzić, czy `tools.updated_at` jest wiarygodne.

**Otwarte na następną sesję:** pierwsze przebiegi
workflowów po migracji na Ubuntu 26 (od 19.10); dalszy wzrost indeksacji w Bing; efekt nowego title w GSC
(ok. 8.11).

### Sesja 2026-12-02 (404 w GSC kontra backup osieroconych stron z 09.09)

**Zrobione:** raport „Nie znaleziono (404)” w GSC (stan z 27.11) porównany z listą katalogów z
`~/backup-orphaned-20260909/`, statusami w `tools` i produkcją.

**Znalezione:**
- **64 adresy 404** (13.09: 1, 11.10: 40), liczone z wariantami `http`, `www` i bez końcowego `/`:
  - 49 adresów to 20 z 40 stron z backupu;
  - 14 adresów to 9 narzędzi spoza backupu: `otis`, `sigmap`, `mailadept`, `legora`, `florin`, `tokenless`,
    `understudy`, `pilotcite`, `hotjar-ai`;
  - 1 adres to `/cdn-cgi/l/email-protection` (ukrywanie e-maili w Cloudflare, nie strona katalogu).
- **49 slugów (40 z backupu + 9 spoza):** wszystkie `rejected`, bez znalezionego zatwierdzonego odpowiednika
  (nazwa, początek sluga, `website_url`); na produkcji 404 i poza sitemapą. Kontrola: 10 z 393 żywych stron
  narzędzi zwraca 200. W `frontend/src` i `frontend/public` brak linków do adresów z GSC.

**Decyzja:** 404 zostają, bez przekierowań i bez „Sprawdź poprawkę” w GSC. Backup skasowany.

**Zauważone, niesprawdzone:** raport „Indeksowanie stron” pokazuje 1 stronę z błędem serwera (5xx).

### Sesja 2026-12-03 (hipoteza: regeneracja 13–19.09 a spadek wyświetleń, #352)

**Hipoteza:** strony regenerowane przez panel w tygodniu 13–19.09 to te, które straciły wyświetlenia.
**Wynik: odrzucona** — regenerowane spadły tak samo jak pozostałe.

**Dane:**
- Regenerowane: `tools.ai_verified_at` 15–19.09 (czas polski) = 50 wpisów, z czego 3 nowe z 19.09 pominięte
  (`onecli`, `lark`, `invertix`). Zostaje 47 stron (44 dziś zatwierdzone + 3 później odrzucone: `otis`, `airdows`,
  `mailadept`). `ai_verified_at` trzyma tylko ostatnią weryfikację, a ręczne edycje w panelu go nie ustawiają.
- GSC, cała domena, Skuteczność → Strony: 8–21.09 kontra 25.09–8.10 (140 adresów; odczyt 03.12).

| Grupa | Stron z wyświetleniami 8–21.09 | z nich bez wyświetleń 25.09–8.10 | Wyświetlenia tych stron |
|---|---|---|---|
| Regenerowane | 23 | 19 (83%) | 127 → 4 |
| Pozostałe strony narzędzi | 90 | 79 (88%) | 414 → 15 |
| Usunięte 13–19.09 (7 wpisów) | 4 | 3 | 10 → 1 |
| Inne (główna, kategorie, `/narzedzia/`, premium, kontakt) | 8 | 3 | 35 → 12 |
| Razem | 125 | 104 | 586 → 32 |

- Z uwzględnieniem stron, które pojawiły się dopiero w drugim oknie: 586 → 65 wyświetleń, 125 → 36 stron
  (liczby stron zgodne z diagnozą z 11.10; suma po stronach jest inna niż suma dla domeny: 563 → 57).
- Ubytek netto 521 wyświetleń: 374 (72%) na nieregenerowanych stronach narzędzi, 121 (23%) na regenerowanych.
- Podział wg wyświetleń 8–21.09 (bez wyświetleń w drugim oknie / wszystkie), regenerowane kontra pozostałe:
  1–2: 11/13 i 45/51; 3–9: 5/6 i 23/27; 10 i więcej: 3/4 i 11/12.

**Dane dzienne (cała domena):** 8–15.09: 33–64 wyświetleń dziennie; 16.09: 43, 17.09: 34, 18.09: 29, 19.09: 26,
20.09: 15, 21.09: 25, 22.09: 7, 23.09: 1. Pierwszy dzień poniżej wcześniejszego zakresu to 18.09. Regenerowane
treści wchodziły na produkcję partiami z deployami 15–19.09 (3, 7, 16, 20 i 1 stron), więc sam termin ani nie
potwierdza, ani nie wyklucza hipotezy. Rozstrzyga porównanie grup.

**Ograniczenia:** małe liczby (mały efekt regeneracji byłby niewykrywalny); grupa porównawcza nie jest „nietknięta”:
14.09 (deploy 21:27 UTC) zmienił się szablon wszystkich stron narzędzi (RODO/DPA/hosting UE: trzy stany,
„Nie zweryfikowano” w kaflach i FAQ). Tego porównanie nie testuje i przyczyna spadku pozostaje nieustalona.

**Zauważone przy okazji:** 3.09 był jednodniowy skok do 540 wyświetleń (sąsiednie dni: 45–46). Mieści się w oknie
28 dni do 19.09 (1 751 wyświetleń), więc zawyża tamten punkt odniesienia.

**Decyzja:** bez zmian w treściach i kodzie; regeneracji nie cofamy.

---

*Utworzono: 2026-09-13. Aktualizuj po każdej sesji SEO — nowa sekcja na dole, nie nadpisuj historii.*
