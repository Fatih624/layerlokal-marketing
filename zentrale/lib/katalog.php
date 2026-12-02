<?php
/**
 * Dateikarten mit Typ (Bild, Video, 3D …), lesbarem Titel und Ampel-Bewertung.
 * Charaktere und ihre Unterkategorien stehen in Pino-Produktion/Assets/Charaktere/katalog.json.
 */
declare(strict_types=1);

const KATALOG_DATEI = 'Pino-Produktion/Assets/Charaktere/katalog.json';

const DATEI_TYPEN = ['bild' => 'Bild', 'video' => 'Video', '3d' => '3D', 'dokument' => 'Dokument', 'paket' => 'Paket', 'skript' => 'Skript'];

/** Ampel: Schlüssel => [Kurzname, Erklärung, Reihenfolge]. */
const AMPEL = [
    'gruen' => ['Grün', 'Besonders gut, daran orientieren', 0],
    'gelb' => ['Gelb', 'Brauchbar, weiterverfolgen', 1],
    'offen' => ['Offen', 'Noch nicht bewertet', 2],
    'rot' => ['Rot', 'Ignorieren', 3],
];

/** Namen aller Charaktere aus katalog.json. */
function charakter_namen(): array
{
    static $namen = null;
    if ($namen === null) {
        $datei = repo_datei(KATALOG_DATEI);
        $k = $datei !== null ? json_decode((string) file_get_contents($datei), true) : null;
        $namen = is_array($k) ? array_values(array_filter(array_keys($k), static fn ($n) => !str_starts_with((string) $n, '_'))) : [];
    }
    return $namen;
}

/** Wohin eigene Dateien gehören können: Charaktere und die übrigen Bereiche unter „Pino und Serie“. */
function gruppen_namen(): array
{
    return [...charakter_namen(), ...array_column(PINO_ABSCHNITTE, 'titel')];
}

/** Sprungmarke einer Gruppe auf /pino. */
function gruppe_anker(string $gruppe): string
{
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(strtr($gruppe, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss', 'Ä' => 'ae', 'Ö' => 'oe', 'Ü' => 'ue']))), '-');
    return (in_array($gruppe, charakter_namen(), true) ? 'figur-' : 'gruppe-') . $slug;
}

/** Eigene, in der Zentrale hochgeladene Dateien einer Gruppe als Datei-Einträge (wie dateien_aus). */
function eigene_dateien(string $gruppe): array
{
    $abfrage = db()->prepare('SELECT * FROM figurdateien WHERE gruppe = ? ORDER BY id');
    $abfrage->execute([$gruppe]);
    $ergebnis = [];
    foreach ($abfrage->fetchAll() as $z) {
        $pfad = upload_pfad((string) $z['datei']);
        if ($pfad === null) {
            continue;
        }
        $url = '/upload/figurdateien/' . (int) $z['id'] . '/datei';
        $ergebnis[] = [
            'name' => $z['titel'] . '.' . pathinfo((string) $z['datei'], PATHINFO_EXTENSION),
            'pfad' => 'upload:' . (int) $z['id'],
            'groesse' => (int) filesize($pfad),
            'bild' => in_array(strtolower(pathinfo((string) $z['datei'], PATHINFO_EXTENSION)), BILD_ENDUNGEN, true),
            'url' => $url, 'vorschau' => $url, 'laden' => $url . '?download=1',
            'upload_id' => (int) $z['id'], 'bereich' => (string) $z['bereich'], 'titel_upload' => (string) $z['titel'],
        ];
    }
    return $ergebnis;
}

function datei_typ(string $name): string
{
    return match (strtolower(pathinfo($name, PATHINFO_EXTENSION))) {
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'svg' => 'bild',
        'mp4', 'webm', 'mov', 'm4v' => 'video',
        'glb', 'gltf', 'fbx', 'obj', 'stl', 'blend', '3mf' => '3d',
        'pdf', 'md', 'txt' => 'dokument',
        'zip' => 'paket',
        default => 'skript',
    };
}

/** „113-Verwunderung-Dreiviertel.png“ → „Verwunderung Dreiviertel“. */
function datei_titel(string $name): string
{
    $t = pathinfo($name, PATHINFO_FILENAME);
    $t = (string) preg_replace('/^\d+[-_ ]+/', '', $t);
    $t = str_replace(['_', '-'], ' ', $t);
    return trim((string) preg_replace('/\s+/', ' ', $t)) ?: $name;
}

function ampel_gespeichert(): array
{
    static $alle = null;
    if ($alle === null) {
        $alle = array_column(db()->query('SELECT pfad, wert FROM ampel')->fetchAll(), 'wert', 'pfad');
    }
    return $alle;
}

/** Archivierte Dateien: Schlüssel (Repo-Pfad oder upload:<id>) => Datum. */
function archiv_gespeichert(): array
{
    static $alle = null;
    if ($alle === null) {
        $alle = array_column(db()->query('SELECT pfad, archiviert FROM archiv')->fetchAll(), 'archiviert', 'pfad');
    }
    return $alle;
}

/**
 * Macht aus Dateien (wie von dateien_aus) Karten mit Typ, Titel und Ampel, sortiert Grün → Gelb → Offen → Rot.
 * $vorgaben[pfad] = ['titel' => …, 'ampel' => …] aus dem Katalog.
 */
function karten(array $dateien, array $vorgaben = []): array
{
    $gespeichert = ampel_gespeichert();
    $archiv = archiv_gespeichert();
    $karten = [];
    foreach (array_values($dateien) as $i => $d) {
        $v = $vorgaben[$d['pfad']] ?? [];
        $ampel = $gespeichert[$d['pfad']] ?? ($v['ampel'] ?? 'offen');
        $karten[] = $d + [
            'typ' => datei_typ($d['name']),
            'titel' => ($v['titel'] ?? '') !== '' ? $v['titel'] : ($d['titel_upload'] ?? datei_titel($d['name'])),
            'url' => $d['url'] ?? datei_url($d['pfad']),
            'vorschau' => $d['vorschau'] ?? vorschau_url($d['pfad']),
            'laden' => $d['laden'] ?? datei_url($d['pfad'], true),
            'upload_id' => $d['upload_id'] ?? null,
            'ampel' => isset(AMPEL[$ampel]) ? $ampel : 'offen',
            'archiviert' => $archiv[$d['pfad']] ?? null,
            'endung' => strtoupper(pathinfo($d['name'], PATHINFO_EXTENSION)),
            'pos' => $i,
        ];
    }
    usort($karten, static fn ($a, $b) => [AMPEL[$a['ampel']][2], $a['pos']] <=> [AMPEL[$b['ampel']][2], $b['pos']]);
    return $karten;
}

/** Liest katalog.json und baut je Figur die Unterkategorien mit Karten. */
function charaktere_laden(): array
{
    $datei = repo_datei(KATALOG_DATEI);
    $katalog = $datei !== null ? json_decode((string) file_get_contents($datei), true) : null;
    if (!is_array($katalog)) {
        return [];
    }
    $ergebnis = [];
    foreach ($katalog as $name => $figur) {
        if (str_starts_with((string) $name, '_') || !is_array($figur)) {
            continue;
        }
        $benutzt = [];
        $sammlung = []; // Name => [text, dateien, vorgaben]
        foreach ($figur['bereiche'] ?? [] as $b) {
            $bname = (string) ($b['name'] ?? '');
            $vorgaben = [];
            $pfade = [];
            foreach ($b['dateien'] ?? [] as $eintrag) {
                [$pfad, $titel, $ampel] = array_pad((array) $eintrag, 3, '');
                $vorgaben[$pfad] = ['titel' => $titel, 'ampel' => $ampel ?: 'offen'];
                $pfade[] = $pfad;
            }
            if (!empty($b['ordner'])) {
                $pfade[] = $b['ordner'];
            }
            $dateien = dateien_aus($pfade);
            foreach ($dateien as $d) {
                $benutzt[$d['pfad']] = true;
            }
            $sammlung[$bname] = ['text' => (string) ($b['text'] ?? ''), 'dateien' => $dateien, 'vorgaben' => $vorgaben];
        }
        foreach (eigene_dateien((string) $name) as $d) {
            $bname = trim($d['bereich']) !== '' ? trim($d['bereich']) : 'Eigene Dateien';
            $sammlung[$bname] ??= ['text' => '', 'dateien' => [], 'vorgaben' => []];
            $sammlung[$bname]['dateien'][] = $d;
        }
        $bereiche = [];
        foreach ($sammlung as $bname => $b) {
            if ($b['dateien']) {
                $bereiche[] = ['name' => $bname, 'text' => $b['text'], 'karten' => karten($b['dateien'], $b['vorgaben'])];
            }
        }
        $rest = array_values(array_filter(dateien_aus([(string) ($figur['ordner'] ?? '')]), static fn ($d) => !isset($benutzt[$d['pfad']])));
        if ($rest) {
            $bereiche[] = ['name' => 'Noch nicht einsortiert', 'text' => 'Neu im Ordner. In katalog.json einer Unterkategorie zuordnen.', 'karten' => karten($rest)];
        }
        if (!$bereiche) {
            continue;
        }
        $farben = [];
        foreach ($figur['farben']['liste'] ?? [] as [$code, $wofuer]) {
            if (preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $code)) {
                $farben[] = ['code' => $code, 'wofuer' => (string) $wofuer];
            }
        }
        $ergebnis[] = [
            'name' => (string) $name,
            'text' => (string) ($figur['text'] ?? ''),
            'ordner' => (string) ($figur['ordner'] ?? ''),
            'farben_titel' => (string) ($figur['farben']['titel'] ?? 'Farben'),
            'farben' => $farben,
            'bereiche' => $bereiche,
        ];
    }
    return $ergebnis;
}

/** Gibt es diese Datei (Repo-Pfad oder upload:<id>)? */
function karten_datei_gibt_es(string $pfad): bool
{
    if (preg_match('/^upload:(\d+)$/', $pfad, $m)) {
        $gibt = db()->prepare('SELECT COUNT(*) FROM figurdateien WHERE id = ?');
        $gibt->execute([(int) $m[1]]);
        return (int) $gibt->fetchColumn() > 0;
    }
    $datei = repo_datei($pfad);
    return $datei !== null && is_file($datei);
}

/** Rückweg aus einem Formular, nur innerhalb der Zentrale. */
function rueckweg(string $standard): string
{
    $zurueck = post('zurueck');
    return preg_match('#^/[^/\\\\]#', $zurueck) ? $zurueck : $standard;
}

/** POST /ampel: Bewertung einer Repo-Datei speichern. Antwortet mit JSON (für das Skript) oder leitet zurück. */
function seite_ampel_setzen(): void
{
    csrf_pruefen();
    $pfad = post('pfad');
    $wert = post('wert');
    if (!karten_datei_gibt_es($pfad) || !isset(AMPEL[$wert])) {
        fehlerseite(400, 'Diese Bewertung ist nicht möglich.');
    }
    db()->prepare('INSERT INTO ampel (pfad, wert, geaendert) VALUES (?, ?, ?)
        ON CONFLICT(pfad) DO UPDATE SET wert = excluded.wert, geaendert = excluded.geaendert')->execute([$pfad, $wert, jetzt()]);
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode(['ok' => true, 'wert' => $wert]);
        exit;
    }
    weiterleiten(rueckweg('/pino'));
}

/**
 * POST /archiv: Dateien ins Archiv legen (aktion=archivieren) oder zurückholen (aktion=zurueckholen).
 * pfad kann einzeln oder als Liste pfad[] kommen (z. B. „Rote archivieren“). Die Ampel bleibt erhalten.
 */
function seite_archiv_setzen(): void
{
    csrf_pruefen();
    $pfade = $_POST['pfad'] ?? [];
    $pfade = array_values(array_filter(array_map('strval', is_array($pfade) ? $pfade : [$pfade]), 'karten_datei_gibt_es'));
    $aktion = post('aktion');
    if (!$pfade || !in_array($aktion, ['archivieren', 'zurueckholen'], true)) {
        fehlerseite(400, 'Das ist nicht möglich.');
    }
    $db = db();
    $abfrage = $aktion === 'archivieren'
        ? $db->prepare('INSERT OR IGNORE INTO archiv (pfad, archiviert) VALUES (?, ?)')
        : $db->prepare('DELETE FROM archiv WHERE pfad = ?');
    $jetzt = jetzt();
    foreach ($pfade as $pfad) {
        $abfrage->execute($aktion === 'archivieren' ? [$pfad, $jetzt] : [$pfad]);
    }
    $anzahl = count($pfade);
    hinweis($aktion === 'archivieren'
        ? ($anzahl === 1 ? 'Ins Archiv gelegt.' : $anzahl . ' Dateien ins Archiv gelegt.') . ' Zu finden unter „Archiv“.'
        : ($anzahl === 1 ? 'Datei zurückgeholt.' : $anzahl . ' Dateien zurückgeholt.'));
    weiterleiten(rueckweg('/pino'));
}

/**
 * Alle Stellen, an denen Dateikarten erscheinen: [anker, herkunft, link, karten].
 * Charaktere mit Unterkategorien, die übrigen Bereiche unter „Pino und Serie“ und die Folgenseiten.
 */
function karten_gruppen(): array
{
    $gruppen = [];
    foreach (charaktere_laden() as $c) {
        $fid = 'figur-' . strtolower($c['name']);
        foreach ($c['bereiche'] as $i => $b) {
            $gruppen[] = ['anker' => $fid . '-' . $i, 'herkunft' => $c['name'] . ' · ' . $b['name'], 'link' => '/pino#' . $fid . '-' . $i, 'karten' => $b['karten']];
        }
    }
    foreach (pino_abschnitte() as $a) {
        $gruppen[] = ['anker' => $a['anker'], 'herkunft' => $a['titel'], 'link' => '/pino#' . $a['anker'], 'karten' => $a['karten']];
    }
    foreach (FOLGEN as $nr => $f) {
        $gruppen[] = ['anker' => 'folge-' . $nr . '-storyboard', 'herkunft' => 'Folge ' . $nr . ' · Storyboard-Entwürfe', 'link' => '/folge/' . $nr . '#storyboard',
            'karten' => karten(dateien_aus([$f['storyboard_ordner'], ...$f['storyboard_alt']]))];
        $gruppen[] = ['anker' => 'folge-' . $nr . '-unterlagen', 'herkunft' => 'Folge ' . $nr . ' · Unterlagen', 'link' => '/folge/' . $nr . '#unterlagen',
            'karten' => karten(dateien_aus($f['unterlagen']))];
    }
    return $gruppen;
}

/** GET /archiv: alles Archivierte, sortiert nach Herkunft. */
function seite_archiv(): void
{
    $gruppen = [];
    $gefunden = [];
    foreach (karten_gruppen() as $g) {
        $karten = array_values(array_filter($g['karten'], static fn ($k) => $k['archiviert'] !== null));
        foreach ($karten as $k) {
            $gefunden[$k['pfad']] = true;
        }
        if ($karten) {
            $gruppen[] = ['anker' => 'archiv-' . $g['anker'], 'herkunft' => $g['herkunft'], 'link' => $g['link'], 'karten' => $karten];
        }
    }
    // Archiviertes, das an keiner Stelle mehr auftaucht (z. B. aus dem Katalog genommen).
    $rest = [];
    foreach (array_keys(archiv_gespeichert()) as $pfad) {
        if (isset($gefunden[$pfad]) || str_starts_with((string) $pfad, 'upload:')) {
            continue;
        }
        $rest = [...$rest, ...dateien_aus([(string) $pfad])];
    }
    if ($rest) {
        $gruppen[] = ['anker' => 'archiv-sonstige', 'herkunft' => 'Sonstige', 'link' => '', 'karten' => karten($rest)];
    }
    ansicht('archiv', ['titel' => 'Archiv · Pino und Serie', 'aktiv' => 'pino', 'gruppen' => $gruppen]);
}

/** Anzahl archivierter Dateien (für den Reiter). */
function archiv_anzahl(): int
{
    return count(archiv_gespeichert());
}
