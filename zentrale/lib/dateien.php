<?php
/**
 * Dateien aus dem Marketing-Repo anzeigen und herunterladen.
 * Versteckte Ordner (.git usw.) und der Programmcode der Zentrale bleiben außen vor.
 */
declare(strict_types=1);

const BILD_ENDUNGEN = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'svg'];

/** Wandelt einen relativen Repo-Pfad in einen geprüften absoluten Pfad um. */
function repo_datei(string $relativ): ?string
{
    $relativ = trim(str_replace('\\', '/', $relativ), '/');
    foreach (explode('/', $relativ) as $teil) {
        if ($teil === '' && $relativ !== '') {
            return null;
        }
        if ($teil !== '' && ($teil[0] === '.' || $teil === '..')) {
            return null;
        }
    }
    if ($relativ === 'zentrale' || str_starts_with($relativ, 'zentrale/')) {
        return null;
    }
    $wurzel = realpath(repo_pfad());
    $pfad = realpath(repo_pfad() . ($relativ === '' ? '' : '/' . $relativ));
    if ($wurzel === false || $pfad === false) {
        return null;
    }
    if ($pfad !== $wurzel && !str_starts_with($pfad, $wurzel . DIRECTORY_SEPARATOR)) {
        return null;
    }
    return $pfad;
}

/** Inhalt eines Ordners: erst Unterordner, dann Dateien, alphabetisch. */
function ordner_inhalt(string $relativ): array
{
    $pfad = repo_datei($relativ);
    if ($pfad === null || !is_dir($pfad)) {
        return [];
    }
    $ordner = [];
    $dateien = [];
    foreach (scandir($pfad) ?: [] as $name) {
        if ($name[0] === '.') {
            continue;
        }
        $kind = ltrim($relativ . '/' . $name, '/');
        if (repo_datei($kind) === null) {
            continue;
        }
        $voll = $pfad . '/' . $name;
        if (is_dir($voll)) {
            $ordner[] = ['name' => $name, 'pfad' => $kind, 'ordner' => true];
        } elseif (is_file($voll)) {
            $dateien[] = ['name' => $name, 'pfad' => $kind, 'ordner' => false, 'groesse' => (int) filesize($voll),
                'bild' => in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), BILD_ENDUNGEN, true)];
        }
    }
    $sortieren = static fn ($a, $b) => strnatcasecmp($a['name'], $b['name']);
    usort($ordner, $sortieren);
    usort($dateien, $sortieren);
    return [...$ordner, ...$dateien];
}

/** Alle Dateien unterhalb eines Ordners (für Galerien), höchstens $max Stück. */
function dateien_rekursiv(string $relativ, int $max = 400): array
{
    $ergebnis = [];
    $offen = [$relativ];
    while ($offen && count($ergebnis) < $max) {
        $aktuell = array_shift($offen);
        foreach (ordner_inhalt($aktuell) as $eintrag) {
            if ($eintrag['ordner']) {
                $offen[] = $eintrag['pfad'];
            } else {
                $ergebnis[] = $eintrag;
            }
        }
    }
    return $ergebnis;
}

function datei_url(string $relativ, bool $herunterladen = false): string
{
    $teile = array_map('rawurlencode', explode('/', $relativ));
    return '/datei/' . implode('/', $teile) . ($herunterladen ? '?download=1' : '');
}

function mime_typ(string $pfad): string
{
    $endung = strtolower(pathinfo($pfad, PATHINFO_EXTENSION));
    $bekannt = [
        'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'webp' => 'image/webp', 'avif' => 'image/avif', 'pdf' => 'application/pdf',
        'mp4' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime', 'md' => 'text/plain; charset=UTF-8',
        'txt' => 'text/plain; charset=UTF-8', 'json' => 'application/json', 'css' => 'text/plain; charset=UTF-8',
        'woff2' => 'font/woff2', 'zip' => 'application/zip', 'ico' => 'image/x-icon',
    ];
    return $bekannt[$endung] ?? 'application/octet-stream';
}

/** Sendet eine Datei; Bilder, PDFs und Videos im Browser, alles andere als Download. */
function datei_senden(string $pfad, bool $herunterladen): never
{
    $mime = mime_typ($pfad);
    $anzeigbar = preg_match('#^(image/|video/|application/pdf|text/plain)#', $mime) === 1;
    $name = basename($pfad);
    $art = ($herunterladen || !$anzeigbar) ? 'attachment' : 'inline';
    $groesse = (int) filesize($pfad);
    header('Content-Type: ' . $mime);
    header('Content-Disposition: ' . $art . "; filename=\"" . str_replace('"', '', $name) . "\"; filename*=UTF-8''" . rawurlencode($name));
    header('Cache-Control: private, max-age=3600');
    header('Accept-Ranges: bytes');
    if ($mime === 'image/svg+xml') {
        // SVGs dürfen nichts nachladen oder ausführen.
        header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; sandbox");
    }

    // Teilbereiche, damit Videos im Browser vor- und zurückspulen können.
    $start = 0;
    $ende = $groesse - 1;
    if (preg_match('/^bytes=(\d*)-(\d*)$/', (string) ($_SERVER['HTTP_RANGE'] ?? ''), $m) && $groesse > 0) {
        if ($m[1] === '' && $m[2] !== '') {
            $start = max(0, $groesse - (int) $m[2]);
        } else {
            $start = (int) $m[1];
            $ende = $m[2] !== '' ? min((int) $m[2], $groesse - 1) : $ende;
        }
        if ($start > $ende || $start >= $groesse) {
            http_response_code(416);
            header('Content-Range: bytes */' . $groesse);
            exit;
        }
        http_response_code(206);
        header("Content-Range: bytes $start-$ende/$groesse");
    }
    header('Content-Length: ' . ($ende - $start + 1));
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
        exit;
    }
    @set_time_limit(0);
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    $f = fopen($pfad, 'rb');
    fseek($f, $start);
    $rest = $ende - $start + 1;
    while ($rest > 0 && !feof($f)) {
        $stueck = fread($f, (int) min(1048576, $rest));
        if ($stueck === false) {
            break;
        }
        echo $stueck;
        flush();
        $rest -= strlen($stueck);
    }
    fclose($f);
    exit;
}

function seite_datei(string $relativ): void
{
    $pfad = repo_datei($relativ);
    if ($pfad === null || !is_file($pfad)) {
        fehlerseite(404, 'Diese Datei gibt es nicht.');
    }
    datei_senden($pfad, get('download') === '1');
}

/** Packt einen Repo-Ordner als ZIP (z. B. das ganze Logo-Paket). */
function seite_zip(string $relativ): void
{
    $pfad = repo_datei($relativ);
    if ($pfad === null || !is_dir($pfad) || !class_exists('ZipArchive')) {
        fehlerseite(404, 'Dieser Ordner kann nicht als ZIP geladen werden.');
    }
    $dateien = dateien_rekursiv($relativ, 5000);
    $summe = array_sum(array_column($dateien, 'groesse'));
    if ($summe > 300 * 1024 * 1024) {
        fehlerseite(400, 'Der Ordner ist zu groß für einen ZIP-Download. Bitte lade die Dateien einzeln.');
    }
    $tmp = tempnam(sys_get_temp_dir(), 'llzip');
    $zip = new ZipArchive();
    $zip->open($tmp, ZipArchive::OVERWRITE);
    $basis = basename($pfad);
    foreach ($dateien as $d) {
        $zip->addFile((string) repo_datei($d['pfad']), $basis . substr($d['pfad'], strlen(trim($relativ, '/'))));
    }
    $zip->close();
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $basis . '.zip"');
    header('Content-Length: ' . filesize($tmp));
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    readfile($tmp);
    unlink($tmp);
    exit;
}

function seite_dateien(): void
{
    $relativ = trim(get('pfad'), '/');
    $pfad = repo_datei($relativ);
    if ($pfad === null || !is_dir($pfad)) {
        fehlerseite(404, 'Diesen Ordner gibt es nicht.');
    }
    $kruemel = [];
    $bisher = '';
    foreach ($relativ === '' ? [] : explode('/', $relativ) as $teil) {
        $bisher = ltrim($bisher . '/' . $teil, '/');
        $kruemel[] = ['name' => $teil, 'pfad' => $bisher];
    }
    $readme = null;
    if (is_file($pfad . '/README.md')) {
        $readme = (string) file_get_contents($pfad . '/README.md');
    }
    ansicht('dateien', [
        'titel' => $relativ === '' ? 'Alle Dateien' : basename($relativ),
        'aktiv' => 'dateien',
        'relativ' => $relativ,
        'kruemel' => $kruemel,
        'inhalt' => ordner_inhalt($relativ),
        'readme' => $readme,
    ]);
}

/**
 * Verkleinerte Vorschau (WebP oder PNG) für große Bilder, im privaten Ordner zwischengespeichert.
 * Ohne GD oder bei SVG wird das Original geliefert.
 */
function vorschau_url(string $relativ): string
{
    $endung = strtolower(pathinfo($relativ, PATHINFO_EXTENSION));
    if ($endung === 'svg' || !function_exists('imagecreatetruecolor')) {
        return datei_url($relativ);
    }
    return '/vorschau/' . implode('/', array_map('rawurlencode', explode('/', $relativ)));
}

function seite_vorschau(string $relativ): void
{
    $pfad = repo_datei($relativ);
    if ($pfad === null || !is_file($pfad)) {
        fehlerseite(404, 'Diese Datei gibt es nicht.');
    }
    $endung = strtolower(pathinfo($pfad, PATHINFO_EXTENSION));
    $breite = 480;
    $ordner = privat_pfad() . '/vorschau';
    if (!is_dir($ordner)) {
        mkdir($ordner, 0700, true);
    }
    $webp = function_exists('imagewebp');
    $ziel = $ordner . '/' . sha1($relativ . '|' . filemtime($pfad) . '|' . $breite) . ($webp ? '.webp' : '.png');
    if (!is_file($ziel)) {
        $info = @getimagesize($pfad);
        $laden = ['png' => 'imagecreatefrompng', 'jpg' => 'imagecreatefromjpeg', 'jpeg' => 'imagecreatefromjpeg',
            'gif' => 'imagecreatefromgif', 'webp' => 'imagecreatefromwebp'][$endung] ?? null;
        // Kleine Bilder oder unbekannte Formate: Original senden.
        if ($info === false || $laden === null || !function_exists($laden) || $info[0] <= $breite || $info[0] * $info[1] > 40_000_000) {
            datei_senden($pfad, false);
        }
        $quelle = @$laden($pfad);
        if ($quelle === false) {
            datei_senden($pfad, false);
        }
        $hoehe = (int) max(1, round($info[1] * $breite / $info[0]));
        $bild = imagecreatetruecolor($breite, $hoehe);
        imagealphablending($bild, false);
        imagesavealpha($bild, true);
        imagecopyresampled($bild, $quelle, 0, 0, 0, 0, $breite, $hoehe, $info[0], $info[1]);
        $webp ? imagewebp($bild, $ziel, 82) : imagepng($bild, $ziel, 7);
        imagedestroy($bild);
        imagedestroy($quelle);
    }
    datei_senden($ziel, false);
}
