<?php
declare(strict_types=1);

/**
 * Zgłoszenie narzędzia z /kontakt (ADR-019, etap 1).
 *
 * Zapisuje zgłoszenie do scrape_queue (stage='scraped', source_name='formularz').
 * Ocenę robi osobno scraper/process_submissions.php w GitHub Actions — tu nie ma
 * żadnego wywołania AI, więc spam nie kosztuje. Imię i e-mail trafiają do
 * form_contacts, nie do kolejki.
 *
 * Gdy baza nie odpowiada, zgłoszenie idzie mailem na kontakt@aifirmy.pl.
 */

const FORM_DAILY_LIMIT = 60;       // wszystkie zgłoszenia / 24 h
const FORM_EMAIL_DAILY_LIMIT = 5;  // z jednego adresu e-mail / 24 h
const FORM_MIN_SECONDS = 4;        // szybciej wypełnia tylko bot
const FORM_MAX_SECONDS = 86400;

function form_redirect(string $path): never {
    header('Location: ' . $path, true, 303);
    exit;
}

function form_fail(string $code): never {
    form_redirect('/kontakt/?blad=' . $code . '#zgloszenie');
}

function form_field(string $key, int $max): string {
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) {
        return '';
    }
    if (!mb_check_encoding($v, 'UTF-8')) {
        return '';
    }
    $v = trim(preg_replace('/[^\P{C}\n\t]+/u', '', $v) ?? '');
    return mb_substr($v, 0, $max, 'UTF-8');
}

/** Adres publicznej strony bez parametrów (śledzące, ref) i fragmentu; null = nieprawidłowy. */
function form_public_url(string $url): ?string {
    if ($url !== '' && !preg_match('#^[a-z][a-z0-9+.-]*:#i', $url)) {
        $url = 'https://' . $url;
    }
    $url = preg_replace('/[?#].*$/s', '', $url) ?? '';
    $p = parse_url($url);
    if (!is_array($p) || !in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true)) {
        return null;
    }
    $host = strtolower($p['host'] ?? '');
    if (isset($p['user']) || isset($p['pass']) || isset($p['port'])
        || !preg_match('/^(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z][a-z0-9-]*[a-z0-9]$/', $host)) {
        return null; // odrzuca też adresy IP i localhost
    }
    $path = $p['path'] ?? '/';
    return strtolower($p['scheme']) . '://' . $host . ($path === '' ? '/' : $path);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    form_redirect('/kontakt/');
}

// Pułapka: pole niewidoczne dla ludzi. Bot dostaje zwykłe „dziękujemy”.
if (form_field('strona_www', 200) !== '') {
    form_redirect('/dziekujemy/?typ=zgloszenie');
}
// 'czas' = sekundy od otwarcia formularza, liczone w przeglądarce; zegar komputera
// może się różnić od zegara serwera. 't' (czas otwarcia) zostaje dla stron z pamięci podręcznej.
$czas = form_field('czas', 20);
$elapsed = ctype_digit($czas) ? (int) $czas : time() - (int) form_field('t', 20);
if ($elapsed < FORM_MIN_SECONDS || $elapsed > FORM_MAX_SECONDS) {
    form_fail('czas');
}

$toolName = form_field('narzedzie', 80);
$company  = form_field('firma', 120);
$audience = form_field('dla_kogo', 300);
$pricing  = form_field('cena', 200);
$desc     = form_field('opis', 1500);
$name     = form_field('imie', 100);
$email    = form_field('email', 200);
$url      = form_public_url(form_field('url', 300));
$policy   = form_public_url(form_field('polityka', 300));

if ($toolName === '' || $company === '' || $audience === '' || $pricing === ''
    || mb_strlen($desc, 'UTF-8') < 40 || $name === '' || ($_POST['zasady'] ?? '') !== 'tak') {
    form_fail('pola');
}
if ($url === null || $policy === null) {
    form_fail('adres');
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    form_fail('email');
}

// Adresy e-mail wpisane w opis nie mogą trafić do AI razem z opisem.
$noEmails = static fn(string $s): string =>
    preg_replace('/[^\s@<>]+@[^\s@<>]+\.[^\s@<>]+/u', '[e-mail usunięty]', $s) ?? '';

$rawDesc = $noEmails("Dla kogo: $audience\nCena: $pricing\nOpis: $desc");

try {
    require_once getenv('AIFIRMY_DB_CONFIG') ?: '/home/siwy126/domains/aifirmy.pl/private_html/config/db.php';
    require_once __DIR__ . '/admin/supabase.php';

    $since = rawurlencode(gmdate('Y-m-d\TH:i:s\Z', time() - 86400));
    if (sb_count('scrape_queue', 'source_name=eq.formularz&scraped_at=gte.' . $since) >= FORM_DAILY_LIMIT) {
        form_fail('limit');
    }
    $recent = sb_get('form_contacts?select=queue_id&email=eq.' . rawurlencode($email)
        . '&created_at=gte.' . $since . '&limit=' . FORM_EMAIL_DAILY_LIMIT);
    if (count($recent) >= FORM_EMAIL_DAILY_LIMIT) {
        form_fail('limit');
    }
    // To samo zgłoszenie drugi raz: dziękujemy, ale bez drugiego wiersza.
    if (sb_get('scrape_queue?select=id&source_url=eq.' . rawurlencode($url) . '&limit=1') !== []) {
        form_redirect('/dziekujemy/?typ=zgloszenie');
    }

    $b = random_bytes(16);
    $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
    $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);
    $id = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($b), 4));

    sb_post('scrape_queue', [
        'id'          => $id,
        'source_name' => 'formularz',
        'source_url'  => $url,
        'raw_name'    => $noEmails($toolName),
        'raw_desc'    => $rawDesc,
        'raw_json'    => ['firma' => $noEmails($company), 'polityka' => $policy],
        'stage'       => 'scraped',
    ]);
    try {
        sb_post('form_contacts', ['queue_id' => $id, 'name' => $name, 'email' => $email]);
    } catch (RuntimeException $e) {
        error_log('zglos.php: zgłoszenie zapisane, kontakt nie: ' . $e->getMessage());
    }
} catch (Throwable $e) {
    error_log('zglos.php: ' . $e->getMessage());
    $sent = mail(
        'kontakt@aifirmy.pl',
        '=?UTF-8?B?' . base64_encode('Zgłoszenie narzędzia (baza nie odpowiedziała)') . '?=',
        "Narzędzie: $toolName\nAdres: $url\nFirma: $company\nPolityka/DPA: $policy\n$rawDesc\n\nKontakt: $name, $email\n",
        "From: kontakt@aifirmy.pl\r\nContent-Type: text/plain; charset=UTF-8"
    );
    if (!$sent) {
        form_fail('serwer');
    }
}

form_redirect('/dziekujemy/?typ=zgloszenie');
