<?php
/**
 * Bereich „Webseite & Traffic“: wertet die Besucherstatistik der Landingpage
 * layerlokal.de aus. Die Landingpage schreibt in layerlokal-private/statistik.sqlite
 * (ohne Cookies, ohne IP-Adressen), die Zentrale liest diese Datei nur.
 */
declare(strict_types=1);

const STATISTIK_ZEITRAEUME = [7 => '7 Tage', 30 => '30 Tage', 90 => '90 Tage', 365 => '12 Monate'];
const STATISTIK_KURZBESUCH_SEKUNDEN = 10;

/** Bekannte Herkunftsseiten mit lesbarem Namen. */
const STATISTIK_QUELLEN = [
    'instagram' => 'Instagram', 'facebook' => 'Facebook', 'fb' => 'Facebook', 'youtube' => 'YouTube',
    'youtu.be' => 'YouTube', 'tiktok' => 'TikTok', 'linkedin' => 'LinkedIn', 'lnkd.in' => 'LinkedIn',
    'whatsapp' => 'WhatsApp', 'wa.me' => 'WhatsApp', 'google' => 'Google', 'bing' => 'Bing',
    'duckduckgo' => 'DuckDuckGo', 'ecosia' => 'Ecosia', 'flyer' => 'Flyer', 'qr' => 'QR-Code',
    'kleinanzeigen' => 'Kleinanzeigen', 'nebenan' => 'nebenan.de',
];

function statistik_datei(): string
{
    $eigene = (string) (konfig()['statistik_datei'] ?? '');
    return $eigene !== '' ? $eigene : dirname(privat_pfad()) . '/statistik.sqlite';
}

function statistik_db(): ?PDO
{
    static $db = false;
    if ($db !== false) {
        return $db;
    }
    $datei = statistik_datei();
    if (!is_file($datei)) {
        return $db = null;
    }
    $db = new PDO('sqlite:' . $datei, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec('PRAGMA busy_timeout = 3000');
    $db->exec('PRAGMA query_only = 1');
    return $db;
}

/** Name der Herkunft: Kampagnen-Quelle aus dem Link, sonst die verweisende Website. */
function statistik_quelle_name(string $utm, string $host): string
{
    $roh = $utm !== '' ? $utm : $host;
    if ($roh === '') {
        return 'Direkt (ohne erkennbare Herkunft)';
    }
    foreach (STATISTIK_QUELLEN as $teil => $name) {
        if (str_contains($roh, $teil)) {
            return $name;
        }
    }
    return $roh;
}

/** Eine Zeile je Seitenaufruf im Zeitraum, mit Verweildauer, Scrolltiefe und Aktionen. */
function statistik_aufrufe(PDO $db, string $von): array
{
    $sql = "SELECT a.seite_id, a.tag, a.stunde, a.besucher, a.quelle, a.utm_source, a.utm_medium, a.utm_campaign,
            a.geraet, a.browser, a.system, a.sprache,
            MAX(CASE WHEN x.ereignis = 'ende' THEN x.sekunden END) AS sekunden,
            MAX(CASE WHEN x.ereignis = 'ende' THEN x.scroll END) AS scroll,
            MAX(x.ereignis = 'formular_geoeffnet') AS formular,
            MAX(x.ereignis = 'anmeldung_gesendet') AS gesendet,
            MAX(x.ereignis = 'link') AS link
        FROM ereignisse a LEFT JOIN ereignisse x ON x.seite_id = a.seite_id AND x.ereignis <> 'aufruf'
        WHERE a.ereignis = 'aufruf' AND a.tag >= ?
        GROUP BY a.id ORDER BY a.tag";
    $abfrage = $db->prepare($sql);
    $abfrage->execute([$von]);
    return $abfrage->fetchAll();
}

/** Zählt Besucher (je Tag eindeutig), Aufrufe, Formular und Anmeldungen je Gruppe. */
function statistik_gruppieren(array $aufrufe, callable $schluessel): array
{
    $gruppen = [];
    foreach ($aufrufe as $a) {
        $name = (string) $schluessel($a);
        $name = $name === '' ? 'unbekannt' : $name;
        $g = $gruppen[$name] ?? ['besucher' => [], 'aufrufe' => 0, 'formular' => 0, 'gesendet' => 0];
        $g['besucher'][$a['tag'] . $a['besucher']] = true;
        $g['aufrufe']++;
        $g['formular'] += (int) $a['formular'];
        $g['gesendet'] += (int) $a['gesendet'];
        $gruppen[$name] = $g;
    }
    foreach ($gruppen as &$g) {
        $g['besucher'] = count($g['besucher']);
        $g['quote'] = $g['besucher'] > 0 ? $g['gesendet'] / $g['besucher'] : 0.0;
    }
    unset($g);
    uasort($gruppen, static fn ($a, $b) => $b['besucher'] <=> $a['besucher'] ?: $b['aufrufe'] <=> $a['aufrufe']);
    return $gruppen;
}

function statistik_kennzahlen(array $aufrufe, int $bestaetigt): array
{
    $besucher = [];
    $sekunden = [];
    $scroll = [];
    $kurz = 0;
    $formular = 0;
    $gesendet = 0;
    foreach ($aufrufe as $a) {
        $besucher[$a['tag'] . $a['besucher']] = true;
        if ($a['sekunden'] !== null) {
            $sekunden[] = (int) $a['sekunden'];
            $scroll[] = (int) $a['scroll'];
        }
        $aktiv = (int) $a['formular'] + (int) $a['link'] > 0;
        if (!$aktiv && (int) ($a['sekunden'] ?? 0) < STATISTIK_KURZBESUCH_SEKUNDEN) {
            $kurz++;
        }
        $formular += (int) $a['formular'];
        $gesendet += (int) $a['gesendet'];
    }
    $anzahl = count($aufrufe);
    $mittel = static fn (array $werte): ?float => $werte ? array_sum($werte) / count($werte) : null;
    return [
        'besucher' => count($besucher),
        'aufrufe' => $anzahl,
        'verweildauer' => $mittel($sekunden),
        'scroll' => $mittel($scroll),
        'kurzbesuche' => $anzahl > 0 ? $kurz / $anzahl : null,
        'formular' => $formular,
        'gesendet' => $gesendet,
        'bestaetigt' => $bestaetigt,
    ];
}

/** Besucher und Anmeldungen je Tag, lückenlos über den Zeitraum. */
function statistik_verlauf(array $aufrufe, string $von, int $tage): array
{
    $verlauf = [];
    $tag = new DateTimeImmutable($von);
    for ($i = 0; $i < $tage; $i++) {
        $verlauf[$tag->format('Y-m-d')] = ['besucher' => [], 'gesendet' => 0];
        $tag = $tag->modify('+1 day');
    }
    foreach ($aufrufe as $a) {
        if (isset($verlauf[$a['tag']])) {
            $verlauf[$a['tag']]['besucher'][$a['besucher']] = true;
            $verlauf[$a['tag']]['gesendet'] += (int) $a['gesendet'];
        }
    }
    return array_map(static fn ($t) => ['besucher' => count($t['besucher']), 'gesendet' => $t['gesendet']], $verlauf);
}

function statistik_auswerten(PDO $db, int $tage): array
{
    $von = (new DateTimeImmutable('today', new DateTimeZone('Europe/Berlin')))->modify('-' . ($tage - 1) . ' days')->format('Y-m-d');
    $aufrufe = statistik_aufrufe($db, $von);
    $zaehle = static function (string $ereignis) use ($db, $von): array {
        $abfrage = $db->prepare('SELECT detail, COUNT(*) AS anzahl FROM ereignisse WHERE ereignis = ? AND tag >= ? GROUP BY detail ORDER BY anzahl DESC');
        $abfrage->execute([$ereignis, $von]);
        return $abfrage->fetchAll(PDO::FETCH_KEY_PAIR);
    };
    $bestaetigt = array_sum($zaehle('anmeldung_bestaetigt'));
    $stunden = array_fill(0, 24, 0);
    foreach ($aufrufe as $a) {
        $stunden[(int) $a['stunde']]++;
    }
    return [
        'von' => $von,
        'kennzahlen' => statistik_kennzahlen($aufrufe, $bestaetigt),
        'verlauf' => statistik_verlauf($aufrufe, $von, $tage),
        'quellen' => statistik_gruppieren($aufrufe, static fn ($a) => statistik_quelle_name($a['utm_source'], $a['quelle'])),
        'kampagnen' => statistik_gruppieren(array_filter($aufrufe, static fn ($a) => $a['utm_campaign'] !== ''),
            static fn ($a) => $a['utm_campaign'] . ($a['utm_medium'] !== '' ? ' · ' . $a['utm_medium'] : '')),
        'geraete' => statistik_gruppieren($aufrufe, static fn ($a) => $a['geraet']),
        'systeme' => statistik_gruppieren($aufrufe, static fn ($a) => $a['system'] . ' · ' . $a['browser']),
        'sprachen' => statistik_gruppieren($aufrufe, static fn ($a) => $a['sprache']),
        'stunden' => $stunden,
        'links' => $zaehle('link'),
        'rollen' => $zaehle('anmeldung_gesendet'),
    ];
}

/** Baut einen Link mit Kampagnen-Kennzeichen für Flyer, QR-Codes und Beiträge. */
function statistik_kampagnenlink(string $ziel, string $quelle, string $medium, string $kampagne): string
{
    $sauber = static fn (string $t): string => trim((string) preg_replace('/[^a-z0-9_-]+/', '-', mb_strtolower($t)), '-');
    $parameter = array_filter([
        'utm_source' => $sauber($quelle),
        'utm_medium' => $sauber($medium),
        'utm_campaign' => $sauber($kampagne),
    ]);
    return $parameter ? $ziel . '?' . http_build_query($parameter) : $ziel;
}

function seite_webseite(): void
{
    $tage = (int) get('tage');
    $tage = isset(STATISTIK_ZEITRAEUME[$tage]) ? $tage : 30;
    $db = statistik_db();
    $link = statistik_kampagnenlink('https://layerlokal.de/', get('quelle'), get('medium'), get('kampagne'));
    ansicht('webseite', [
        'titel' => 'Webseite & Traffic',
        'aktiv' => 'webseite',
        'tage' => $tage,
        'statistik' => $db ? statistik_auswerten($db, $tage) : null,
        'kampagnenlink' => get('quelle') !== '' || get('kampagne') !== '' ? $link : '',
    ]);
}

function seite_webseite_csv(): void
{
    $db = statistik_db();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="layerlokal-webseite-' . heute() . '.csv"');
    $aus = fopen('php://output', 'wb');
    fwrite($aus, "\xEF\xBB\xBF");
    fputcsv($aus, ['Tag', 'Stunde', 'Quelle', 'Kampagne', 'Medium', 'Gerät', 'System', 'Browser', 'Sprache', 'Sekunden', 'Scrolltiefe %', 'Formular geöffnet', 'Anmeldung gesendet'], ';');
    foreach ($db ? statistik_aufrufe($db, '0000-00-00') : [] as $a) {
        fputcsv($aus, [$a['tag'], $a['stunde'], statistik_quelle_name($a['utm_source'], $a['quelle']), $a['utm_campaign'], $a['utm_medium'],
            $a['geraet'], $a['system'], $a['browser'], $a['sprache'], $a['sekunden'], $a['scroll'], $a['formular'], $a['gesendet']], ';');
    }
    fclose($aus);
}

function prozent_de(?float $anteil): string
{
    return $anteil === null ? '–' : number_format($anteil * 100, 0, ',', '.') . ' %';
}

function dauer_de(?float $sekunden): string
{
    if ($sekunden === null) {
        return '–';
    }
    $s = (int) round($sekunden);
    return $s < 60 ? $s . ' s' : intdiv($s, 60) . ' min ' . ($s % 60) . ' s';
}

/** Säulendiagramm als SVG ohne Inline-Styles (die Sicherheitsregeln erlauben keine). */
function saeulen_svg(array $werte, array $beschriftungen, string $titel): string
{
    $max = max(1, ...array_values($werte) ?: [1]);
    $anzahl = max(1, count($werte));
    $breite = 100 / $anzahl;
    $svg = '<svg class="saeulen" viewBox="0 0 100 40" preserveAspectRatio="none" role="img" aria-label="' . e($titel) . '">';
    $i = 0;
    foreach ($werte as $schluessel => $wert) {
        $hoehe = $wert / $max * 38;
        $svg .= sprintf('<rect x="%.3f" y="%.3f" width="%.3f" height="%.3f"><title>%s: %d</title></rect>',
            $i * $breite + $breite * 0.12, 40 - $hoehe, $breite * 0.76, max($hoehe, $wert > 0 ? 0.6 : 0),
            e($beschriftungen[$i] ?? (string) $schluessel), $wert);
        $i++;
    }
    return $svg . '</svg>';
}

/** Tabelle für Quellen und Kampagnen: Besucher, Aufrufe, Formular, Anmeldungen, Quote. */
function statistik_tabelle(array $gruppen, string $spalte, string $leer): string
{
    if (!$gruppen) {
        return '<p class="leer">' . e($leer) . '</p>';
    }
    $html = '<div class="tabelle-rahmen"><table><thead><tr><th>' . e($spalte) . '</th><th class="zahl">Besucher</th>'
        . '<th class="zahl">Aufrufe</th><th class="zahl">Formular geöffnet</th><th class="zahl">Anmeldungen</th><th class="zahl">Quote</th></tr></thead><tbody>';
    foreach ($gruppen as $name => $g) {
        $html .= '<tr><td>' . e((string) $name) . '</td><td class="zahl">' . $g['besucher'] . '</td><td class="zahl">' . $g['aufrufe']
            . '</td><td class="zahl">' . $g['formular'] . '</td><td class="zahl">' . $g['gesendet'] . '</td><td class="zahl">'
            . e(prozent_de($g['quote'])) . '</td></tr>';
    }
    return $html . '</tbody></table></div>';
}
