<?php
/**
 * LayerLokal Marketing-Zentrale – Einstieg für alle Anfragen.
 * Die .htaccess im Repo-Hauptordner leitet jede Adresse hierher,
 * damit ohne Anmeldung keine Datei des Repos erreichbar ist.
 */
declare(strict_types=1);

require __DIR__ . '/lib/grundlagen.php';
require __DIR__ . '/lib/anmeldung.php';
require __DIR__ . '/lib/sammlungen.php';
require __DIR__ . '/lib/dateien.php';
require __DIR__ . '/lib/seiten.php';
require __DIR__ . '/lib/folgen.php';
require __DIR__ . '/lib/katalog.php';
require __DIR__ . '/lib/webstatistik.php';
require __DIR__ . '/lib/vertrieb.php';

sicherheits_header();
sitzung_starten();

$pfad = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$pfad = '/' . trim($pfad, '/');
$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Öffentlich: Anmeldung, Einrichtung, Abmelden.
switch ($pfad) {
    case '/anmelden':
        seite_anmelden();
        exit;
    case '/anmelden/google':
        seite_google_start();
        exit;
    case '/anmelden/google/zurueck':
        seite_google_zurueck();
        exit;
    case '/einrichtung':
        seite_einrichtung();
        exit;
    case '/abmelden':
        if ($methode === 'POST') {
            csrf_pruefen();
            $_SESSION = [];
            session_regenerate_id(true);
            session_destroy();
        }
        weiterleiten('/anmelden');
}

if (!ist_eingerichtet()) {
    weiterleiten('/einrichtung');
}
if (!angemeldet()) {
    if ($methode === 'GET') {
        $_SESSION['ziel'] = $_SERVER['REQUEST_URI'] ?? '/';
    }
    weiterleiten('/anmelden');
}

// Ab hier nur angemeldet.
if (str_starts_with($pfad, '/datei/')) {
    seite_datei(substr($pfad, 7));
    exit;
}
if (str_starts_with($pfad, '/vorschau/')) {
    seite_vorschau(substr($pfad, 10));
    exit;
}
if (preg_match('#^/eintrag/([a-z]+)/neu$#', $pfad, $m)) {
    seite_formular($m[1], null);
    exit;
}
if (preg_match('#^/eintrag/([a-z]+)/(\d+)$#', $pfad, $m)) {
    seite_formular($m[1], (int) $m[2]);
    exit;
}
if (preg_match('#^/eintrag/([a-z]+)/(\d+)/loeschen$#', $pfad, $m) && $methode === 'POST') {
    seite_loeschen($m[1], (int) $m[2]);
    exit;
}
if (preg_match('#^/upload/([a-z]+)/(\d+)/([a-z_]+)$#', $pfad, $m)) {
    seite_upload_zeigen($m[1], (int) $m[2], $m[3]);
    exit;
}

if ($pfad === '/ampel' && $methode === 'POST') {
    seite_ampel_setzen();
    exit;
}
if ($pfad === '/archiv' && $methode === 'POST') {
    seite_archiv_setzen();
    exit;
}
if (preg_match('#^/folge/(\d+)$#', $pfad, $m)) {
    seite_folge((int) $m[1]);
    exit;
}
if (preg_match('#^/folge/(\d+)/zeichnung$#', $pfad, $m) && $methode === 'POST') {
    zeichnung_speichern((int) $m[1]);
    exit;
}

if (preg_match('#^/vertrieb/(kunden|anbieter)/(katalog|folien)$#', $pfad, $m)) {
    seite_vertrieb($m[1], $m[2]);
    exit;
}

match ($pfad) {
    '/' => seite_uebersicht(),
    '/marke' => seite_marke(),
    '/vertrieb' => seite_vertrieb(),
    '/marke.zip' => seite_zip('Marke'),
    '/pino' => seite_pino(),
    '/stil' => seite_stil(),
    '/archiv' => seite_archiv(),
    '/videos' => seite_videos(),
    '/moodboard' => seite_moodboard(),
    '/social' => seite_social(),
    '/webseite' => seite_webseite(),
    '/webseite.csv' => seite_webseite_csv(),
    '/ausgaben' => seite_ausgaben(),
    '/ausgaben.csv' => seite_ausgaben_csv(),
    '/dateien' => seite_dateien(),
    '/zip' => seite_zip(get('pfad')),
    '/einstellungen' => seite_einstellungen(),
    default => fehlerseite(404, 'Diese Seite gibt es nicht.'),
};
