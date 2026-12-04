<?php
declare(strict_types=1);

// Okno "świeżości" wspólne dla HN/BetaList/Product Hunt — ten sam próg 24h co
// RouteOnAttribute "nowe_i_story" w NiFi (hn_time > now - 86400).
const CANDIDATE_WINDOW_SECONDS = 86400;

// Filtr słów kluczowych wspólny dla HN/BetaList/Product Hunt (RouteOnAttribute
// "pasuje" w NiFi). "ai" łapane z granicą słowa — NiFi-owe contains('ai')
// pasowało do "brain", "explain" itd., co było historycznym bugiem.
// Pozostałe słowa świadomie jako substring (jak w NiFi): "tool" łapie też "tools".
function matches_keyword_filter(string $title): bool {
    $t = strtolower($title);
    if (preg_match('/\bai\b/i', $t)) {
        return true;
    }
    foreach (['tool', 'saas', 'launch', 'llm', 'gpt', 'model', 'open source'] as $kw) {
        if (str_contains($t, $kw)) {
            return true;
        }
    }
    return false;
}

// Filtr treści (#314, 04.12): produkty konsumenckie (B2C) i narzędzia „uncensored”/
// cyberprzestępcze. Zwraca powód do scrape_queue.error_msg albo null (wpis przechodzi).
// Dwie warstwy:
// 1. twarda lista fraz w tekście źródłowym (nazwa + opis z feedu, NIE opis od AI).
//    Celowo krótka: samo „jailbreak” i „breach” tu nie trafiają, bo narzędzia ochronne
//    (np. Lakera) piszą o wykrywaniu jailbreaków — to ocenia AI,
// 2. wynik osobnego zapytania call_openai_content_filter() (openai.php).
//    Brak wartości, nieznana wartość albo błąd wywołania = przepuść.
function content_reject_reason(string $sourceText, mixed $aiVerdict): ?string {
    if (preg_match('/\b(uncensored|wormgpt|fraudgpt|stealer[\s-]+logs?)\b/iu', $sourceText, $m) === 1) {
        return 'Filtr: uncensored/cyberprzestępczość (fraza „' . $m[1] . '”)';
    }
    $verdict = is_string($aiVerdict) ? strtolower(trim($aiVerdict)) : '';
    return match ($verdict) {
        'konsument' => 'Filtr: produkt konsumencki (B2C, ocena AI)',
        'naduzycie', 'nadużycie' => 'Filtr: uncensored/cyberprzestępczość (ocena AI)',
        default => null,
    };
}

// Cały filtr dla jednego kandydata (pipeline.php i yc_oss.php). Zapytanie do OpenAI tylko
// wtedy, gdy twarda lista nic nie znalazła. Wymaga wczytanych openai.php i logging.php.
function run_content_filter(string $name, string $url, string $sourceDesc, string $runId): ?string {
    $sourceText = $name . ' ' . $sourceDesc;
    $reason = content_reject_reason($sourceText, null);
    if ($reason === null) {
        try {
            $reason = content_reject_reason($sourceText, call_openai_content_filter($name, $url, $sourceDesc));
        } catch (\Throwable $e) {
            scraper_log('warning', 'Filtr treści pominięty (błąd OpenAI): ' . $e->getMessage(), [
                'source_url' => $url,
            ], $runId);
            return null;
        }
    }
    if ($reason !== null) {
        scraper_log('info', $reason . ' — wpis do „Odrzucone przez AI”', ['source_url' => $url], $runId);
    }
    return $reason;
}

