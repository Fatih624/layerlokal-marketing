<?php
/**
 * Grundlagen der Marketing-Zentrale: Pfade, Konfiguration, Datenbank,
 * Sitzung, Schutz gegen gefälschte Formulare und kleine Helfer.
 *
 * Alles, was geheim ist oder bearbeitet wird (Passwort, Google-Zugang,
 * Datenbank, hochgeladene Bilder und Belege), liegt im privaten Ordner
 * außerhalb des Webroots – nie im öffentlichen GitHub-Repo.
 */
declare(strict_types=1);

const ZENTRALE_VERSION = '1.4.0';
const SITZUNG_TAGE = 30;
const ANMELDE_FENSTER_SEKUNDEN = 900;
const ANMELDE_VERSUCHE = 10;
const MAX_UPLOAD_BYTES = 20 * 1024 * 1024;

/** Wurzel des Marketing-Repos (zentrale/lib → Repo). */
function repo_pfad(): string
{
    return dirname(__DIR__, 2);
}

/**
 * Privater Ordner, wie bei der Landingpage: „layerlokal-private“ neben public_html.
 * Lokal kann er über die Umgebungsvariable LL_ZENTRALE_PRIVAT gesetzt werden.
 */
function privat_pfad(): string
{
    static $pfad = null;
    if ($pfad !== null) {
        return $pfad;
    }
    $umgebung = getenv('LL_ZENTRALE_PRIVAT');
    if (is_string($umgebung) && $umgebung !== '') {
        $pfad = rtrim($umgebung, '/\\');
    } else {
        $ordner = repo_pfad();
        $pfad = dirname(repo_pfad()) . '/layerlokal-private/marketing';
        while (($eltern = dirname($ordner)) !== $ordner) {
            if (basename($ordner) === 'public_html') {
                $pfad = $eltern . '/layerlokal-private/marketing';
                break;
            }
            $ordner = $eltern;
        }
    }
    foreach (['', '/uploads', '/sitzungen'] as $unterordner) {
        $ziel = $pfad . $unterordner;
        if (!is_dir($ziel) && !mkdir($ziel, 0700, true) && !is_dir($ziel)) {
            throw new RuntimeException('Der private Ordner kann nicht angelegt werden: ' . $ziel);
        }
    }
    // Zusätzliche Sicherung, falls der Ordner doch einmal im Webroot landet.
    $sperre = $pfad . '/.htaccess';
    if (!is_file($sperre)) {
        file_put_contents($sperre, "Require all denied\nDeny from all\n");
    }
    return $pfad;
}

// ------------------------------------------------------------ Konfiguration

function konfig_datei(): string
{
    return privat_pfad() . '/zentrale.json';
}

function konfig(): array
{
    $standard = [
        'passwort_hash' => '',
        'erlaubte_email' => 'layerlokal@gmail.com',
        'google_client_id' => '',
        'google_client_secret' => '',
    ];
    $datei = konfig_datei();
    if (!is_file($datei)) {
        return $standard;
    }
    $daten = json_decode((string) file_get_contents($datei), true);
    return is_array($daten) ? array_merge($standard, $daten) : $standard;
}

function konfig_speichern(array $aenderungen): void
{
    $neu = array_merge(konfig(), $aenderungen);
    $tmp = konfig_datei() . '.tmp';
    file_put_contents($tmp, json_encode($neu, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    chmod($tmp, 0600);
    rename($tmp, konfig_datei());
}

function ist_eingerichtet(): bool
{
    return konfig()['passwort_hash'] !== '';
}

function google_aktiv(): bool
{
    $k = konfig();
    return $k['google_client_id'] !== '' && $k['google_client_secret'] !== '';
}

// ------------------------------------------------------------ Datenbank

function db(): PDO
{
    static $db = null;
    if ($db instanceof PDO) {
        return $db;
    }
    $db = new PDO('sqlite:' . privat_pfad() . '/zentrale.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec('PRAGMA busy_timeout = 5000');
    $db->exec('PRAGMA journal_mode = WAL');
    $db->exec('PRAGMA foreign_keys = ON');
    schema_anlegen($db);
    return $db;
}

function schema_anlegen(PDO $db): void
{
    $db->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS ausgaben (
            id INTEGER PRIMARY KEY,
            datum TEXT NOT NULL,
            beschreibung TEXT NOT NULL,
            kategorie TEXT NOT NULL,
            kanal TEXT NOT NULL DEFAULT '',
            betrag_cent INTEGER NOT NULL,
            beleg TEXT NOT NULL DEFAULT '',
            notiz TEXT NOT NULL DEFAULT '',
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS kanaele (
            id INTEGER PRIMARY KEY,
            name TEXT NOT NULL,
            link TEXT NOT NULL DEFAULT '',
            stand TEXT NOT NULL DEFAULT '',
            naechster_schritt TEXT NOT NULL DEFAULT '',
            reihenfolge INTEGER NOT NULL DEFAULT 0,
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS beitraege (
            id INTEGER PRIMARY KEY,
            datum TEXT NOT NULL,
            kanal TEXT NOT NULL,
            thema TEXT NOT NULL,
            format TEXT NOT NULL DEFAULT '',
            status TEXT NOT NULL,
            link TEXT NOT NULL DEFAULT '',
            notiz TEXT NOT NULL DEFAULT '',
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS videos (
            id INTEGER PRIMARY KEY,
            titel TEXT NOT NULL,
            link TEXT NOT NULL DEFAULT '',
            plattform TEXT NOT NULL DEFAULT '',
            status TEXT NOT NULL,
            notiz TEXT NOT NULL DEFAULT '',
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS moodboard (
            id INTEGER PRIMARY KEY,
            titel TEXT NOT NULL DEFAULT '',
            bild TEXT NOT NULL DEFAULT '',
            quelle TEXT NOT NULL DEFAULT '',
            bereich TEXT NOT NULL,
            notiz TEXT NOT NULL DEFAULT '',
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS folgenboard (
            id INTEGER PRIMARY KEY,
            folge INTEGER NOT NULL,
            art TEXT NOT NULL,
            titel TEXT NOT NULL DEFAULT '',
            bild TEXT NOT NULL DEFAULT '',
            quelle TEXT NOT NULL DEFAULT '',
            notiz TEXT NOT NULL DEFAULT '',
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS storyboard (
            id INTEGER PRIMARY KEY,
            folge INTEGER NOT NULL,
            nr INTEGER NOT NULL,
            bild TEXT NOT NULL DEFAULT '',
            titel TEXT NOT NULL DEFAULT '',
            zeit TEXT NOT NULL DEFAULT '',
            kamera TEXT NOT NULL DEFAULT '',
            handlung TEXT NOT NULL DEFAULT '',
            ton TEXT NOT NULL DEFAULT '',
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS figurdateien (
            id INTEGER PRIMARY KEY,
            gruppe TEXT NOT NULL,
            bereich TEXT NOT NULL DEFAULT '',
            titel TEXT NOT NULL,
            datei TEXT NOT NULL DEFAULT '',
            erstellt TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS ampel (
            pfad TEXT PRIMARY KEY,
            wert TEXT NOT NULL,
            geaendert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS archiv (
            pfad TEXT PRIMARY KEY,
            archiviert TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS anmeldeversuche (
            quelle TEXT PRIMARY KEY,
            ablauf INTEGER NOT NULL,
            anzahl INTEGER NOT NULL
        );
        SQL);

    // Früher „Aus der Zentrale entfernt“ (Ampel-Wert „weg“): jetzt im Archiv.
    $db->exec("INSERT OR IGNORE INTO archiv (pfad, archiviert) SELECT pfad, geaendert FROM ampel WHERE wert = 'weg';
        DELETE FROM ampel WHERE wert = 'weg';");

    // Startbestand der Social-Media-Kanäle (Stand Social-Media/README.md, 26.11.2026).
    if ((int) $db->query('SELECT COUNT(*) FROM kanaele')->fetchColumn() === 0) {
        $jetzt = jetzt();
        $einfuegen = $db->prepare('INSERT INTO kanaele (name, link, stand, naechster_schritt, reihenfolge, erstellt, geaendert)
            VALUES (?, ?, ?, ?, ?, ?, ?)');
        $start = [
            ['Instagram', 'https://www.instagram.com/layerlokal/', 'Unternehmenskonto mit Logo und Bio, noch keine Beiträge.', 'Website-Link ergänzen und Vorstellungsbeitrag veröffentlichen.'],
            ['Facebook', 'https://www.facebook.com/profile.php?id=61596907383510', 'Firmenseite mit Logo, Titelbild und Bio.', 'Aktionsbutton für Nachrichten, Impressum und Startbeitrag ergänzen.'],
            ['YouTube', 'https://www.youtube.com/@LayerLokal', 'Kanal mit Profilbild, Banner und Beschreibung, noch keine Videos.', 'Erklärvideo veröffentlichen.'],
            ['LinkedIn', '', 'Unternehmensseite noch nicht erstellt.', 'Seite über ein persönliches Profil anlegen.'],
        ];
        foreach ($start as $i => $kanal) {
            $einfuegen->execute([...$kanal, $i + 1, $jetzt, $jetzt]);
        }
    }
}

// ------------------------------------------------------------ Sitzung

function sitzung_starten(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $sekunden = SITZUNG_TAGE * 86400;
    ini_set('session.gc_maxlifetime', (string) $sekunden);
    ini_set('session.use_strict_mode', '1');
    session_save_path(privat_pfad() . '/sitzungen');
    session_name('ll_zentrale');
    session_set_cookie_params([
        'lifetime' => $sekunden,
        'path' => '/',
        'secure' => ist_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function ist_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
}

function basis_url(): string
{
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return (ist_https() ? 'https://' : 'http://') . $host;
}

function angemeldet(): bool
{
    return !empty($_SESSION['angemeldet']);
}

function anmelden_als(string $art): void
{
    session_regenerate_id(true);
    $_SESSION['angemeldet'] = true;
    $_SESSION['art'] = $art;
    $_SESSION['seit'] = time();
}

// ------------------------------------------------------------ Formularschutz

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_feld(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_pruefen(): void
{
    $gesendet = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    if ($gesendet === '' || !hash_equals(csrf_token(), $gesendet)) {
        fehlerseite(400, 'Das Formular ist abgelaufen. Bitte lade die Seite neu und versuche es noch einmal.');
    }
}

// ------------------------------------------------------------ Helfer

function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function jetzt(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Europe/Berlin')))->format('Y-m-d H:i:s');
}

function heute(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Europe/Berlin')))->format('Y-m-d');
}

function post(string $name): string
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}

function get(string $name): string
{
    return is_string($_GET[$name] ?? null) ? trim($_GET[$name]) : '';
}

function weiterleiten(string $ziel): never
{
    header('Location: ' . $ziel, true, 303);
    exit;
}

function hinweis(string $text, string $art = 'erfolg'): void
{
    $_SESSION['hinweis'] = ['text' => $text, 'art' => $art];
}

function hinweis_abholen(): ?array
{
    $h = $_SESSION['hinweis'] ?? null;
    unset($_SESSION['hinweis']);
    return is_array($h) ? $h : null;
}

function euro(int $cent): string
{
    return number_format($cent / 100, 2, ',', '.') . ' €';
}

function datum_de(string $iso): string
{
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', substr($iso, 0, 10));
    return $d ? $d->format('d.m.Y') : $iso;
}

function groesse_de(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 1, ',', '.') . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 0, ',', '.') . ' KB';
    }
    return $bytes . ' Byte';
}

/** Akzeptiert „12,50“, „1.234,50“ und „12.5“. */
function betrag_in_cent(string $eingabe): ?int
{
    $wert = str_replace([' ', '€'], '', $eingabe);
    if (preg_match('/^\d{1,3}(\.\d{3})+(,\d{1,2})?$/', $wert)) {
        $wert = str_replace('.', '', $wert);
    }
    $wert = str_replace(',', '.', $wert);
    if (!preg_match('/^-?\d+(\.\d{1,2})?$/', $wert)) {
        return null;
    }
    return (int) round(((float) $wert) * 100);
}

function sichere_url(string $url): bool
{
    return $url === '' || (filter_var($url, FILTER_VALIDATE_URL) !== false && preg_match('#^https?://#i', $url));
}

function sicherheits_header(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Frame-Options: DENY');
    header('X-Robots-Tag: noindex, nofollow');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; "
        . "font-src 'self'; frame-src https://www.youtube-nocookie.com; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
}

function fehlerseite(int $code, string $text): never
{
    http_response_code($code);
    ansicht('fehler', ['titel' => $code === 404 ? 'Nicht gefunden' : 'Das hat nicht geklappt', 'text' => $text], !angemeldet());
    exit;
}

/** Rendert eine Ansicht aus zentrale/ansichten mit dem gemeinsamen Rahmen. */
/** Versionsanhang für CSS/JS aus dem Dateidatum, damit Browser nach jedem Deploy die neue Fassung laden. */
function asset_version(string $datei): string
{
    $pfad = __DIR__ . '/../assets/' . basename($datei);
    return ZENTRALE_VERSION . '-' . (is_file($pfad) ? (string) filemtime($pfad) : '0');
}

function ansicht(string $name, array $daten = [], bool $schlicht = false): void
{
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    extract($daten, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/../ansichten/' . $name . '.php';
    $inhalt = (string) ob_get_clean();
    $titel = $daten['titel'] ?? 'Marketing';
    $aktiv = $daten['aktiv'] ?? '';
    require __DIR__ . '/../ansichten/' . ($schlicht ? 'rahmen-schlicht.php' : 'rahmen.php');
}
