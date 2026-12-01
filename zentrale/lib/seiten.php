<?php
/**
 * Die einzelnen Bereiche der Zentrale.
 */
declare(strict_types=1);

/**
 * Charaktere im Bereich „Pino und Serie“. „quellen“ sind Ordner (mit Unterordnern) oder einzelne Dateien im Repo.
 * Neue Figur: einfach einen Eintrag ergänzen. „ordner“ ist der Hauptordner für „Ordner öffnen“ und „Als ZIP“.
 */
const CHARAKTERE = [
    'Mina' => [
        'text' => 'Neugierige Tüftlerin mit Locken und petrolfarbener Latzhose. Vorlage, Meshy-Modell, Gesichtsstudien und Rig.',
        'ordner' => 'Pino-Produktion/Assets/Charaktere/Mina',
        'quellen' => [
            'Pino-Produktion/Assets/Charaktere/Mina/Mina-Ausdruecke-Vorlage.png',
            'Pino-Konzepte/Meshy-Referenzen/Mina-T-Pose.png',
            'Pino-Produktion/Assets/Charaktere/Mina',
            'Pino-Konzepte/Grease-Pencil/Mina-und-Sami-Gesichtsstil.png',
            'Pino-Produktion/Animationen/Mina-Gesichtsstudie',
            'Pino-Produktion/Assets/Modelle/Rig-Animationen/Mina-QA',
            'Pino-Konzepte/LayerLokal-Pino-Konzeptbuch-Mina.pdf',
            'Pino-Produktion/Animationen/Mina-Rig-und-Bewegungen.blend',
            'Pino-Produktion/Assets/Modelle/Meshy-Originale/Mina',
        ],
    ],
    'Pino' => [
        'text' => 'Das Maskottchen aus acht runden Schichten. Für alles, was Pino zeigt, zuerst das Original anschauen.',
        'ordner' => 'Pino-Produktion/Assets/Charaktere/Pino',
        'quellen' => [
            'Pino-Original',
            'Pino-Konzepte/Pino-Figurenansichten.png',
            'Pino-Konzepte/Pino-Mimik.png',
            'Pino-Konzepte/Meshy-Referenzen/Pino-T-Pose.png',
            'Pino-Produktion/Assets/Charaktere/Pino',
        ],
    ],
    'Riko' => [
        'text' => 'Der Würfel mit Brille.',
        'ordner' => 'Pino-Produktion/Assets/Charaktere/Riko',
        'quellen' => [
            'Pino-Konzepte/Meshy-Referenzen/Riko-T-Pose.png',
            'Pino-Produktion/Assets/Charaktere/Riko',
        ],
    ],
];

/**
 * Weitere Galerien im Bereich „Pino und Serie“.
 * „weglassen“ ist ein regulärer Ausdruck für Dateinamen, die hier nicht erscheinen (z. B. weil sie bei den Charakteren stehen).
 */
const PINO_ABSCHNITTE = [
    ['titel' => 'Orte', 'ordner' => 'Pino-Konzepte/Entwuerfe-Vater-und-Sohn', 'quellen' => ['Pino-Konzepte/Entwuerfe-Vater-und-Sohn'],
        'weglassen' => '/T-Pose/i', 'text' => 'Schauplätze der Serie, zuerst der Riegerplatz in Darmstadt.'],
    ['titel' => 'Konzepte', 'ordner' => 'Pino-Konzepte', 'flach' => true, 'quellen' => ['Pino-Konzepte'],
        'weglassen' => '/^(Pino-Mimik|Pino-Figurenansichten|Pino-Storyboard.*|LayerLokal-Pino-Konzeptbuch-Mina)\./', 'text' => 'Konzeptheft, Werkstattszene und Stil-Grundlagen.'],
    ['titel' => 'Weitere Figuren', 'ordner' => 'Pino-Konzepte/Meshy-Referenzen',
        'quellen' => ['Pino-Konzepte/Meshy-Referenzen', 'Pino-Konzepte/Entwuerfe-Vater-und-Sohn/Sohn-T-Pose.png', 'Pino-Konzepte/Entwuerfe-Vater-und-Sohn/Vater-T-Pose-v2.png'],
        'weglassen' => '/^(Mina|Pino|Riko)-/', 'text' => 'T-Pose-Vorlagen für Figuren, die noch keine eigene Sparte haben.'],
    ['titel' => 'Grease-Pencil-Tests', 'ordner' => 'Pino-Konzepte/Grease-Pencil', 'flach' => true, 'quellen' => ['Pino-Konzepte/Grease-Pencil'],
        'weglassen' => '/^Mina-/', 'text' => 'Gezeichnete Mimik in Blender.'],
];

/** Folgen der Serie. Jede Folge hat eine eigene Arbeitsseite unter /folge/<nr>. */
const FOLGEN = [
    1 => [
        'titel' => 'Das vierte Rad',
        'text' => 'Pilotfolge, 90 Sekunden: Der Bollerwagen verliert ein Rad, die Nachbarschaft druckt ein neues.',
        'drehbuch' => 'Pino-Produktion/Drehbuch/Das-vierte-Rad-90-Sekunden.md',
        // Hier legt Claude neue Storyboard-Entwürfe als Bilder ab; sie erscheinen automatisch auf der Folgenseite.
        'storyboard_ordner' => 'Pino-Produktion/Folge-01/Storyboard',
        'storyboard_alt' => ['Pino-Konzepte/Pino-Storyboard-v3.png', 'Pino-Konzepte/Pino-Storyboard-v2.png', 'Pino-Konzepte/Pino-Storyboard.png'],
        'unterlagen' => ['Pino-Produktion/Projektstart.md', 'Pino-Produktion/Drehbuch', 'Pino-Produktion/Mechanik', 'Pino-Produktion/Blender'],
    ],
];

/** Dateien aus Ordnern (rekursiv oder flach) und Einzeldateien, ohne Doppelte. */
function dateien_aus(array $quellen, bool $flach = false, string $weglassen = ''): array
{
    $ergebnis = [];
    foreach ($quellen as $quelle) {
        $pfad = repo_datei($quelle);
        if ($pfad === null) {
            continue;
        }
        if (is_dir($pfad)) {
            $liste = $flach
                ? array_values(array_filter(ordner_inhalt($quelle), static fn ($d) => !$d['ordner']))
                : dateien_rekursiv($quelle);
        } elseif (is_file($pfad)) {
            $name = basename($quelle);
            $liste = [['name' => $name, 'pfad' => $quelle, 'ordner' => false, 'groesse' => (int) filesize($pfad),
                'bild' => in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), BILD_ENDUNGEN, true)]];
        } else {
            continue;
        }
        foreach ($liste as $d) {
            if ($d['name'] === 'README.md' || ($weglassen !== '' && preg_match($weglassen, $d['name']))) {
                continue;
            }
            $ergebnis[$d['pfad']] = $d;
        }
    }
    return array_values($ergebnis);
}

/** Teilt Dateien in Bilder (Galerie) und andere (Liste). SVGs mit gleichnamigem PNG nicht doppelt zeigen. */
function dateien_aufteilen(array $dateien): array
{
    $pfade = array_column($dateien, 'pfad');
    $dateien = array_values(array_filter($dateien, static function ($d) use ($pfade) {
        return !(str_ends_with($d['pfad'], '.svg') && in_array(substr($d['pfad'], 0, -4) . '.png', $pfade, true));
    }));
    return [
        'bilder' => array_values(array_filter($dateien, static fn ($d) => $d['bild'])),
        'andere' => array_values(array_filter($dateien, static fn ($d) => !$d['bild'])),
    ];
}

function seite_uebersicht(): void
{
    $db = db();
    $monat = substr(heute(), 0, 7);
    $ausgabenMonat = (int) $db->query("SELECT COALESCE(SUM(betrag_cent),0) FROM ausgaben WHERE substr(datum,1,7) = " . $db->quote($monat))->fetchColumn();
    $ausgabenGesamt = (int) $db->query('SELECT COALESCE(SUM(betrag_cent),0) FROM ausgaben')->fetchColumn();
    $naechste = eintraege('beitraege', "status <> 'Veröffentlicht' AND datum >= ?", [heute()]);
    $offen = eintraege('beitraege', "status <> 'Veröffentlicht' AND datum < ?", [heute()]);
    ansicht('uebersicht', [
        'titel' => 'Übersicht',
        'aktiv' => 'uebersicht',
        'ausgabenMonat' => $ausgabenMonat,
        'ausgabenGesamt' => $ausgabenGesamt,
        'naechste' => array_slice($naechste, 0, 4),
        'ueberfaellig' => count($offen),
        'moodboardAnzahl' => (int) $db->query('SELECT COUNT(*) FROM moodboard')->fetchColumn(),
        'videoAnzahl' => (int) $db->query('SELECT COUNT(*) FROM videos')->fetchColumn(),
        'kanaele' => eintraege('kanaele'),
        'moodboardNeu' => array_slice(eintraege('moodboard', "bild <> ''"), 0, 6),
    ]);
}

function seite_marke(): void
{
    $varianten = [];
    foreach (ordner_inhalt('Marke/logo-paket/png') as $ordner) {
        if (!$ordner['ordner']) {
            continue;
        }
        $farben = [];
        foreach (ordner_inhalt($ordner['pfad']) as $datei) {
            if (preg_match('/-(farbig|negativ|dunkel|weiss|terrakotta)-(\d+)px\.png$/', $datei['name'], $m)) {
                $farben[$m[1]][(int) $m[2]] = $datei['pfad'];
            }
        }
        foreach ($farben as &$groessen) {
            ksort($groessen);
        }
        $varianten[] = ['name' => $ordner['name'], 'farben' => $farben];
    }
    ansicht('marke', [
        'titel' => 'Marke und Logos',
        'aktiv' => 'marke',
        'varianten' => $varianten,
        'svgs' => array_values(array_filter(dateien_rekursiv('Marke/logo-paket/vektor/svg'), static fn ($d) => str_ends_with($d['name'], '.svg'))),
        'pdfs' => array_values(array_filter(dateien_rekursiv('Marke/logo-paket/vektor/pdf'), static fn ($d) => str_ends_with($d['name'], '.pdf'))),
        'social' => array_values(array_filter(dateien_rekursiv('Marke/logo-paket/social'), static fn ($d) => $d['bild'])),
        'muster' => array_values(array_filter(ordner_inhalt('Marke/muster'), static fn ($d) => !$d['ordner'] && $d['bild'])),
        'kategorien' => array_values(array_filter(ordner_inhalt('Marke/kategorien'), static fn ($d) => !$d['ordner'] && $d['bild'])),
        'icons' => array_values(array_filter(ordner_inhalt('Marke/icons'), static fn ($d) => !$d['ordner'] && $d['bild'])),
        'zip' => class_exists('ZipArchive'),
    ]);
}

function seite_pino(): void
{
    $charaktere = [];
    foreach (CHARAKTERE as $name => $c) {
        $dateien = dateien_aus($c['quellen']);
        if ($dateien) {
            $charaktere[] = ['name' => $name, 'text' => $c['text'], 'ordner' => $c['ordner']] + dateien_aufteilen($dateien);
        }
    }
    $abschnitte = [];
    foreach (PINO_ABSCHNITTE as $a) {
        $dateien = dateien_aus($a['quellen'], !empty($a['flach']), $a['weglassen'] ?? '');
        if ($dateien) {
            $abschnitte[] = ['titel' => $a['titel'], 'ordner' => $a['ordner'], 'text' => $a['text']] + dateien_aufteilen($dateien);
        }
    }
    $folgen = [];
    foreach (FOLGEN as $nr => $f) {
        $folgen[] = ['nr' => $nr, 'titel' => $f['titel'], 'text' => $f['text'], 'panels' => folge_zaehlen('storyboard', $nr), 'board' => folge_zaehlen('folgenboard', $nr)];
    }
    ansicht('pino', ['titel' => 'Pino und Serie', 'aktiv' => 'pino', 'charaktere' => $charaktere, 'abschnitte' => $abschnitte, 'folgen' => $folgen]);
}

function folge_zaehlen(string $tabelle, int $nr): int
{
    $abfrage = db()->prepare('SELECT COUNT(*) FROM ' . $tabelle . ' WHERE folge = ?');
    $abfrage->execute([$nr]);
    return (int) $abfrage->fetchColumn();
}

function youtube_id(string $url): ?string
{
    if (preg_match('#(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m)) {
        return $m[1];
    }
    return null;
}

function seite_videos(): void
{
    $dateien = array_values(array_filter(dateien_rekursiv('Erklaervideo'), static fn ($d) => str_starts_with(mime_typ($d['name']), 'video/')));
    ansicht('videos', ['titel' => 'Erklärvideos', 'aktiv' => 'videos', 'videos' => eintraege('videos'), 'dateien' => $dateien]);
}

function seite_moodboard(): void
{
    $bereich = get('bereich');
    $eintraege = array_key_exists($bereich, MOODBOARD_BEREICHE)
        ? eintraege('moodboard', 'bereich = ?', [$bereich])
        : eintraege('moodboard');
    ansicht('moodboard', ['titel' => 'Moodboard', 'aktiv' => 'moodboard', 'eintraege' => $eintraege, 'bereich' => $bereich]);
}

/** Pinos Stil: Art Direction aus Pino-Konzepte/Pinos-Stil.md, dazu Farben und Referenzbilder. */
const STIL_DATEI = 'Pino-Konzepte/Pinos-Stil.md';
const STIL_REFERENZEN = [
    ['Pino-Konzepte/Pino-Werkstatt.png', 'Maßstab für Licht, Material und Figuren'],
    ['Pino-Konzepte/Grease-Pencil/Mina-und-Sami-Gesichtsstil.png', 'Gezeichnete Gesichter im Serienlook'],
    ['Pino-Konzepte/Pino-Mimik.png', 'Pinos Mimik'],
    ['Pino-Konzepte/Pino-Figurenansichten.png', 'Pino von vorne, Seite und schräg'],
];

function seite_stil(): void
{
    $datei = repo_datei(STIL_DATEI);
    $text = $datei !== null ? (string) file_get_contents($datei) : '';
    $farben = [];
    if (preg_match_all('/^\|\s*([^|]+?)\s*\|\s*`(#[0-9A-Fa-f]{6})`\s*\|\s*([^|]+?)\s*\|/m', $text, $treffer, PREG_SET_ORDER)) {
        foreach ($treffer as $t) {
            $farben[] = ['name' => $t[1], 'code' => $t[2], 'wofuer' => $t[3]];
        }
    }
    $referenzen = [];
    foreach (STIL_REFERENZEN as [$pfad, $text2]) {
        if (repo_datei($pfad) !== null) {
            $referenzen[] = ['pfad' => $pfad, 'text' => $text2];
        }
    }
    ansicht('stil', [
        'titel' => 'Stil · Pino und Serie',
        'aktiv' => 'pino',
        'html' => $text !== '' ? markdown($text, dirname(STIL_DATEI)) : '',
        'farben' => $farben,
        'referenzen' => $referenzen,
    ]);
}

function seite_social(): void
{
    $zeigeAlle = get('alle') === '1';
    $beitraege = $zeigeAlle ? eintraege('beitraege') : eintraege('beitraege', "status <> 'Veröffentlicht'");
    ansicht('social', [
        'titel' => 'Social Media',
        'aktiv' => 'social',
        'kanaele' => eintraege('kanaele'),
        'beitraege' => $beitraege,
        'zeigeAlle' => $zeigeAlle,
        'veroeffentlicht' => (int) db()->query("SELECT COUNT(*) FROM beitraege WHERE status = 'Veröffentlicht'")->fetchColumn(),
    ]);
}

function seite_ausgaben(): void
{
    $jahr = preg_match('/^\d{4}$/', get('jahr')) ? get('jahr') : '';
    $alle = $jahr !== '' ? eintraege('ausgaben', 'substr(datum,1,4) = ?', [$jahr]) : eintraege('ausgaben');
    $proKategorie = [];
    $proMonat = [];
    $summe = 0;
    foreach ($alle as $a) {
        $summe += (int) $a['betrag_cent'];
        $proKategorie[$a['kategorie']] = ($proKategorie[$a['kategorie']] ?? 0) + (int) $a['betrag_cent'];
        $monat = substr($a['datum'], 0, 7);
        $proMonat[$monat] = ($proMonat[$monat] ?? 0) + (int) $a['betrag_cent'];
    }
    arsort($proKategorie);
    krsort($proMonat);
    $jahre = array_column(db()->query('SELECT DISTINCT substr(datum,1,4) AS jahr FROM ausgaben ORDER BY jahr DESC')->fetchAll(), 'jahr');
    ansicht('ausgaben', [
        'titel' => 'Ausgaben',
        'aktiv' => 'ausgaben',
        'ausgaben' => $alle,
        'summe' => $summe,
        'proKategorie' => $proKategorie,
        'proMonat' => array_slice($proMonat, 0, 12, true),
        'jahre' => $jahre,
        'jahr' => $jahr,
    ]);
}

function seite_ausgaben_csv(): void
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="layerlokal-ausgaben-' . heute() . '.csv"');
    $aus = fopen('php://output', 'wb');
    fwrite($aus, "\xEF\xBB\xBF"); // damit Excel die Umlaute erkennt
    fputcsv($aus, ['Datum', 'Wofür', 'Kategorie', 'Kanal', 'Betrag (EUR)', 'Beleg', 'Notiz'], ';');
    foreach (eintraege('ausgaben') as $a) {
        fputcsv($aus, [
            datum_de($a['datum']), $a['beschreibung'], $a['kategorie'], $a['kanal'],
            number_format(((int) $a['betrag_cent']) / 100, 2, ',', ''), $a['beleg'] !== '' ? 'ja' : 'nein', $a['notiz'],
        ], ';');
    }
    fclose($aus);
    exit;
}

// ------------------------------------------------------------ Markdown (einfach)

/** Kleines, sicheres Markdown für README-Dateien: Überschriften, Listen, Tabellen, Links, fett, Code. */
function markdown(string $text, string $ordner = ''): string
{
    $zeilen = preg_split('/\r?\n/', $text) ?: [];
    $html = '';
    $liste = false;
    $tabelle = false;
    $code = false;
    $absatz = [];
    $absatzEnde = static function () use (&$absatz, &$html, $ordner): void {
        if ($absatz) {
            $html .= '<p>' . md_inline(implode(' ', $absatz), $ordner) . '</p>';
            $absatz = [];
        }
    };
    foreach ($zeilen as $zeile) {
        if (str_starts_with(trim($zeile), '```')) {
            $absatzEnde();
            $html .= $code ? '</code></pre>' : '<pre><code>';
            $code = !$code;
            continue;
        }
        if ($code) {
            $html .= e($zeile) . "\n";
            continue;
        }
        $istListe = preg_match('/^\s*[-*]\s+(.*)$/', $zeile, $lm) === 1;
        $istTabelle = str_starts_with(trim($zeile), '|');
        if ($liste && !$istListe) {
            $html .= '</ul>';
            $liste = false;
        }
        if ($tabelle && !$istTabelle) {
            $html .= '</tbody></table></div>';
            $tabelle = false;
        }
        if (trim($zeile) === '') {
            $absatzEnde();
        } elseif (preg_match('/^(#{1,4})\s+(.*)$/', $zeile, $m)) {
            $absatzEnde();
            $ebene = min(4, strlen($m[1]) + 1);
            $html .= "<h$ebene>" . md_inline($m[2], $ordner) . "</h$ebene>";
        } elseif ($istListe) {
            $absatzEnde();
            if (!$liste) {
                $html .= '<ul>';
                $liste = true;
            }
            $inhalt = preg_replace('/^\[( |x)\]\s*/', '', $lm[1], 1, $haken);
            $zeichen = $haken ? (str_starts_with($lm[1], '[x]') ? '☑ ' : '☐ ') : '';
            $html .= '<li>' . $zeichen . md_inline((string) $inhalt, $ordner) . '</li>';
        } elseif ($istTabelle) {
            $absatzEnde();
            $zellen = array_map('trim', explode('|', trim(trim($zeile), '|')));
            if (preg_match('/^[\s|:-]+$/', $zeile)) {
                continue;
            }
            if (!$tabelle) {
                $html .= '<div class="tabelle-rahmen"><table><thead><tr>';
                foreach ($zellen as $z) {
                    $html .= '<th>' . md_inline($z, $ordner) . '</th>';
                }
                $html .= '</tr></thead><tbody>';
                $tabelle = true;
            } else {
                $html .= '<tr>' . implode('', array_map(static fn ($z) => '<td>' . md_inline($z, $ordner) . '</td>', $zellen)) . '</tr>';
            }
        } elseif (str_starts_with($zeile, '>')) {
            $absatzEnde();
            $html .= '<blockquote>' . md_inline(ltrim(substr($zeile, 1)), $ordner) . '</blockquote>';
        } else {
            $absatz[] = trim($zeile);
        }
    }
    $absatzEnde();
    if ($liste) {
        $html .= '</ul>';
    }
    if ($tabelle) {
        $html .= '</tbody></table></div>';
    }
    if ($code) {
        $html .= '</code></pre>';
    }
    return $html;
}

function md_inline(string $text, string $ordner): string
{
    $text = e($text);
    $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);
    $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text);
    $text = preg_replace('/(?<![*\w])\*([^*]+)\*(?!\w)/', '<em>$1</em>', $text);
    return (string) preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', static function ($m) use ($ordner) {
        $ziel = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        if (preg_match('#^https?://#i', $ziel)) {
            return '<a href="' . e($ziel) . '" target="_blank" rel="noopener">' . $m[1] . '</a>';
        }
        // Relative Links zeigen auf Dateien oder Ordner im Repo.
        $teile = [];
        foreach (explode('/', ($ordner !== '' ? $ordner . '/' : '') . rawurldecode($ziel)) as $t) {
            if ($t === '..') {
                array_pop($teile);
            } elseif ($t !== '' && $t !== '.') {
                $teile[] = $t;
            }
        }
        $pfad = implode('/', $teile);
        $absolut = repo_datei($pfad);
        if ($absolut === null) {
            return $m[1];
        }
        $url = is_dir($absolut) ? '/dateien?pfad=' . rawurlencode($pfad) : datei_url($pfad);
        return '<a href="' . e($url) . '">' . $m[1] . '</a>';
    }, $text);
}
