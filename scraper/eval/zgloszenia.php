<?php
declare(strict_types=1);

// Test sita zgłoszeń na decyzjach, które już zapadły w moderacji (zgloszenia.json).
// Nie czyta ani nie zapisuje bazy. Kod wyjścia 1, gdy sito odrzuciłoby (wysoka pewność)
// narzędzie przyjęte do katalogu — to jedyny błąd, którego człowiek mógłby nie zauważyć.

require_once __DIR__ . '/../lib/submission_filter.php';

$cases = json_decode((string) file_get_contents(__DIR__ . '/zgloszenia.json'), true, 512, JSON_THROW_ON_ERROR);
$falseReject = $caught = $toHuman = $missed = $errors = 0;
$bad = 0;
foreach ($cases as $c) {
    try {
        $page = $c['u'] !== '' ? submission_page_text($c['u']) : '';
        $v = call_openai_submission_filter($c['n'], $c['u'], $c['d'], $page);
    } catch (\Throwable $e) {
        $errors++;
        printf("BŁĄD      %-22s %s\n", $c['n'], $e->getMessage());
        continue;
    }
    $auto = $v['klasa'] !== null && $v['pewnosc'] === 'wysoka';
    if ($c['ok']) {
        $mark = $auto ? 'ŹLE' : 'ok';
        $falseReject += $auto ? 1 : 0;
    } else {
        $bad++;
        if ($auto) { $caught++; $mark = 'ok'; }
        elseif ($v['klasa'] !== null) { $toHuman++; $mark = 'wątpliwe'; }
        else { $missed++; $mark = 'przeszło'; }
    }
    printf("%-9s %-22s strona:%-4s oczekiwane:%-8s sito:%s/%s — %s\n", $mark, $c['n'],
        $page === '' ? 'nie' : 'tak', $c['ok'] ? 'przyjąć' : 'odrzucić', $v['klasa'] ?? 'brak', $v['pewnosc'], $v['powod']);
}
printf("\nBłędnie odrzucone: %d z %d. Do odrzucenia %d: automatycznie %d, oznaczone jako wątpliwe %d, przeszły bez uwagi %d. Błędy: %d.\n",
    $falseReject, count($cases) - $bad, $bad, $caught, $toHuman, $missed, $errors);
exit($falseReject > 0 || $errors > 0 ? 1 : 0);
