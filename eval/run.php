<?php
declare(strict_types=1);

// Jednorazowy test filtra #314 (gałąź eval/314, nie trafia na main). Dwa przebiegi (stabilność).
require_once __DIR__ . '/../scraper/lib/openai.php';
require_once __DIR__ . '/../scraper/lib/filters.php';

$rows = json_decode(file_get_contents(__DIR__ . '/fixtures.json'), true);
$lines = [];
$sum = [];
foreach ($rows as $r) {
    $reasons = [];
    for ($pass = 0; $pass < 2; $pass++) {
        $res = false;
        for ($try = 1; $try <= 3 && $res === false; $try++) {
            try {
                $hard = content_reject_reason($r['n'] . ' ' . $r['d'], null);
                $res = $hard ?? content_reject_reason($r['n'] . ' ' . $r['d'], call_openai_content_filter($r['n'], $r['u'], $r['d']));
            } catch (\Throwable $e) {
                fwrite(STDERR, $r['n'] . ': ' . substr($e->getMessage(), 0, 200) . "\n");
                sleep(5 * $try);
            }
        }
        $reasons[] = $res === false ? 'BŁĄD' : ($res === null ? '-' : (str_contains($res, 'B2C') ? 'K' : 'N'));
    }
    $g = $r['g'];
    $sum[$g] ??= ['n' => 0, 'odrz1' => 0, 'odrz2' => 0, 'bledy' => 0];
    $sum[$g]['n']++;
    foreach ($reasons as $i => $x) {
        if ($x === 'K' || $x === 'N') $sum[$g]['odrz' . ($i + 1)]++;
        if ($x === 'BŁĄD') $sum[$g]['bledy']++;
    }
    $line = "$g | " . mb_substr($r['n'], 0, 45) . ' | ' . implode(' ', $reasons);
    echo $line, "\n";
    if ($reasons !== ['-', '-'] || in_array($g, ['b2c', 'naduzycie'], true)) {
        $lines[] = $line;
    }
}
$report = 'SUMA ' . json_encode($sum, JSON_UNESCAPED_UNICODE) . "\n" . implode("\n", $lines);
echo '::notice title=eval314::', str_replace(['%', "\r", "\n"], ['%25', '%0D', '%0A'], $report), "\n";
