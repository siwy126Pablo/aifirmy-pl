<?php
declare(strict_types=1);

// Ocena zgłoszeń z formularza (ADR-019, etap 1): scrape_queue stage='scraped',
// source_name='formularz' → sito → 'ai_done' (do decyzji) albo 'ai_rejected' (z powodem).
// Odrzuca tylko klasę z wysoką pewnością; wątpliwe idą do kolejki z uwagą w error_msg.
// Błąd sieci lub OpenAI zostawia wiersz w 'scraped' — następny przebieg spróbuje ponownie.

require_once __DIR__ . '/lib/pipeline.php';
require_once __DIR__ . '/lib/submission_filter.php';

const SUBMISSIONS_PER_RUN = 25;
const CONTACT_RETENTION_DAYS = 90;
// Na tych hostach adres produktu to host + ścieżka, więc sam host nie oznacza duplikatu.
const SHARED_HOSTS = ['github.com', 'apps.apple.com', 'play.google.com', 'chromewebstore.google.com',
                      'marketplace.visualstudio.com', 'huggingface.co', 'www.producthunt.com', 'sites.google.com'];

function submission_host(string $url): string {
    return preg_replace('/^www\./', '', strtolower((string) parse_url($url, PHP_URL_HOST))) ?? '';
}

// Zwraca powód, gdy narzędzie z tej domeny już jest w katalogu albo było w nim odrzucone.
function submission_duplicate(string $url): ?string {
    $host = submission_host($url);
    if ($host === '' || in_array($host, array_map(fn($h) => preg_replace('/^www\./', '', $h), SHARED_HOSTS), true)) {
        return null;
    }
    $rows = sb_get('tools?select=slug,website_url,status&website_url=ilike.' . rawurlencode('*' . $host . '*') . '&limit=20');
    foreach ($rows as $r) {
        if (submission_host((string) $r['website_url']) === $host) {
            return in_array($r['status'], ['approved', 'premium'], true)
                ? 'Duplikat: już w katalogu (' . $r['slug'] . ')'
                : 'Wcześniej odrzucone w katalogu (' . $r['slug'] . ')';
        }
    }
    return null;
}

function process_submission(array $row, string $runId): string {
    $id   = $row['id'];
    $url  = $row['source_url'];
    $name = (string) ($row['raw_name'] ?? '');
    $desc = (string) ($row['raw_desc'] ?? '');
    $save = static function (array $data) use ($id): void {
        // Warunek na stage: jeśli ktoś w międzyczasie zdecydował w panelu, nie nadpisujemy.
        sb_write('PATCH', 'scrape_queue?id=eq.' . $id . '&stage=eq.scraped&select=id', $data);
    };

    $duplicate = submission_duplicate($url);
    if ($duplicate !== null) {
        $save(['stage' => 'ai_rejected', 'name' => $name, 'error_msg' => $duplicate]);
        return 'rejected';
    }

    $page = submission_page_text($url);
    $verdict = call_openai_submission_filter($name, $url, $desc, $page);
    $label = $verdict['klasa'] !== null ? SUBMISSION_CLASSES[$verdict['klasa']] : null;
    if ($label !== null && $verdict['pewnosc'] === 'wysoka') {
        $save(['stage' => 'ai_rejected', 'name' => $name, 'error_msg' => 'Sito: ' . $label . '. ' . $verdict['powod']]);
        return 'rejected';
    }

    $notes = [];
    if ($label !== null) {
        $notes[] = 'Wątpliwe: ' . $label . '. ' . $verdict['powod'];
    }
    if ($page === '') {
        $notes[] = 'Strona się nie otworzyła, ocena tylko po zgłoszeniu.';
    }
    $ai = call_openai_description($name, $url, mb_substr($desc . "\nZe strony: " . $page, 0, 3500, 'UTF-8'));
    $rawCategory = is_string($ai['category'] ?? null) ? $ai['category'] : null;
    $category = normalize_pipeline_category($rawCategory);
    if ($category === null) {
        $notes[] = 'Kategoria spoza listy: ' . ($rawCategory ?? 'brak') . '.';
    }
    if (($ai['is_real_product'] ?? null) !== true) {
        $notes[] = 'AI nie jest pewne, czy to działający produkt.';
    }
    $save([
        'stage'            => 'ai_done',
        'name'             => $name,
        'ai_description'   => $ai['description'] ?? null,
        'ai_category'      => $category ?? $rawCategory,
        'ai_tags'          => $ai['tags'] ?? null,
        'ai_pricing_model' => in_array($ai['pricing_model'] ?? null, ['free', 'freemium', 'paid', 'open_source'], true)
            ? $ai['pricing_model'] : null,
        'best_for_pl'      => $ai['best_for_pl'] ?? null,
        'error_msg'        => $notes === [] ? null : implode(' ', $notes),
    ]);
    return 'queued';
}

function run_submissions(string $runId): array {
    $stats = ['fetched' => 0, 'queued' => 0, 'rejected' => 0, 'errors' => 0, 'contacts_deleted' => 0];
    $rows = sb_get('scrape_queue?select=id,source_url,raw_name,raw_desc&source_name=eq.formularz&stage=eq.scraped'
        . '&order=scraped_at.asc&limit=' . SUBMISSIONS_PER_RUN);
    $stats['fetched'] = count($rows);
    foreach ($rows as $row) {
        try {
            $stats[process_submission($row, $runId)]++;
        } catch (\Throwable $e) {
            $stats['errors']++;
            scraper_log('error', 'Zgłoszenie z formularza nieocenione: ' . $e->getMessage(), [
                'source_url' => $row['source_url'],
            ], $runId);
        }
    }
    $limit = gmdate('Y-m-d\TH:i:s\Z', time() - CONTACT_RETENTION_DAYS * 86400);
    try {
        $stats['contacts_deleted'] = sb_write('DELETE', 'form_contacts?created_at=lt.' . $limit . '&select=queue_id');
    } catch (\Throwable $e) {
        $stats['errors']++;
        scraper_log('error', 'Nie usunięto starych kontaktów z formularza: ' . $e->getMessage(), [], $runId);
    }
    return $stats;
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    scraper_log_source('scraper:formularz');
    $runId = generate_uuid_v4();
    try {
        $stats = run_submissions($runId);
    } catch (\Throwable $e) {
        scraper_log('error', 'Nieobsłużony wyjątek: ' . $e->getMessage(), [], $runId);
        fwrite(STDERR, $e->getMessage() . "\n");
        exit(1);
    }
    // Pusty przebieg nie zaśmieca activity_log (uruchamia się co 2 godziny).
    if (array_sum($stats) > 0) {
        scraper_log($stats['errors'] > 0 ? 'warning' : 'info', 'Zakończono uruchomienie (Formularz)', $stats, $runId);
    }
    echo json_encode($stats, JSON_UNESCAPED_UNICODE) . "\n";
}
