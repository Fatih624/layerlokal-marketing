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

/**
 * Macht aus Dateien (wie von dateien_aus) Karten mit Typ, Titel und Ampel, sortiert Grün → Gelb → Offen → Rot.
 * $vorgaben[pfad] = ['titel' => …, 'ampel' => …] aus dem Katalog.
 */
function karten(array $dateien, array $vorgaben = []): array
{
    $gespeichert = ampel_gespeichert();
    $karten = [];
    foreach (array_values($dateien) as $i => $d) {
        $v = $vorgaben[$d['pfad']] ?? [];
        $ampel = $gespeichert[$d['pfad']] ?? ($v['ampel'] ?? 'offen');
        $karten[] = $d + [
            'typ' => datei_typ($d['name']),
            'titel' => ($v['titel'] ?? '') !== '' ? $v['titel'] : datei_titel($d['name']),
            'ampel' => isset(AMPEL[$ampel]) ? $ampel : 'offen',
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
        $bereiche = [];
        foreach ($figur['bereiche'] ?? [] as $b) {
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
            if (!$dateien) {
                continue;
            }
            foreach ($dateien as $d) {
                $benutzt[$d['pfad']] = true;
            }
            $bereiche[] = ['name' => (string) ($b['name'] ?? ''), 'text' => (string) ($b['text'] ?? ''), 'karten' => karten($dateien, $vorgaben)];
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

/** POST /ampel: Bewertung einer Repo-Datei speichern. Antwortet mit JSON (für das Skript) oder leitet zurück. */
function seite_ampel_setzen(): void
{
    csrf_pruefen();
    $pfad = post('pfad');
    $wert = post('wert');
    $datei = repo_datei($pfad);
    if ($datei === null || !is_file($datei) || !isset(AMPEL[$wert])) {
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
    $zurueck = post('zurueck');
    if (!preg_match('#^/[^/\\\\]#', $zurueck)) {
        $zurueck = '/pino';
    }
    weiterleiten($zurueck);
}
