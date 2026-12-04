<?php
declare(strict_types=1);

// Jednorazowy test filtra #314 (gałąź eval/314, nie trafia na main).
require_once __DIR__ . '/../scraper/lib/openai.php';
require_once __DIR__ . '/../scraper/lib/filters.php';

$rows = json_decode(file_get_contents(__DIR__ . '/fixtures.json'), true);
$lines = [];
$sum = [];
foreach ($rows as $r) {
    $ai = null;
    for ($try = 1; $try <= 3 && $ai === null; $try++) {
        try {
            $ai = call_openai_description($r['n'], $r['u'], $r['d']);
        } catch (\Throwable $e) {
            fwrite(STDERR, $r['n'] . ': ' . substr($e->getMessage(), 0, 200) . "\n");
            sleep(5 * $try);
        }
    }
    $g = $r['g'];
    $sum[$g] ??= ['n' => 0, 'filtr' => 0, 'nie_produkt' => 0, 'blad' => 0];
    $sum[$g]['n']++;
    if ($ai === null) {
        $sum[$g]['blad']++;
        $lines[] = "$g | {$r['n']} | BŁĄD";
        continue;
    }
    $reason = content_reject_reason($r['n'] . ' ' . $r['d'], $ai['odrzuc'] ?? null);
    $real = ($ai['is_real_product'] ?? null) === true;
    if ($reason !== null) $sum[$g]['filtr']++;
    if (!$real) $sum[$g]['nie_produkt']++;
    $line = sprintf('%s | %s | odrzuc=%s | real=%d | %s', $g, mb_substr($r['n'], 0, 50),
        json_encode($ai['odrzuc'] ?? null), $real ? 1 : 0, $reason ?? '-');
    echo $line, "\n";
    // Do adnotacji tylko to, co istotne: odrzucone filtrem, oczekiwane-do-odrzucenia, nie-produkt.
    if ($reason !== null || !$real || in_array($g, ['b2c', 'naduzycie', 'graniczne'], true)) {
        $lines[] = $line;
    }
}
$report = 'SUMA ' . json_encode($sum, JSON_UNESCAPED_UNICODE) . "\n" . implode("\n", $lines);
echo $report, "\n";
echo '::notice title=eval314::', str_replace(['%', "\r", "\n"], ['%25', '%0D', '%0A'], $report), "\n";
