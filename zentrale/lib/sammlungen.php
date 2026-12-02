<?php
/**
 * Bearbeitbare Bereiche (Ausgaben, Kanäle, Beiträge, Videos, Moodboard).
 * Jede Sammlung beschreibt ihre Felder einmal; Formular, Prüfung, Speichern
 * und Löschen laufen für alle gleich.
 */
declare(strict_types=1);

const BILD_TYPEN = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp', 'image/avif' => 'avif'];
const BELEG_TYPEN = BILD_TYPEN + ['application/pdf' => 'pdf'];
const FIGUR_TYPEN = BILD_TYPEN + ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mov', 'application/pdf' => 'pdf'];

/**
 * Moodboard-Bereiche, geordnet nach der FLOW-Formel aus Pinos Stil
 * (Formen, Licht und Farbe, Oberfläche, Welt und Kamera).
 * Schlüssel nie umbenennen: Sie stehen in der Datenbank.
 * Langfassung des Stils: Pino-Konzepte/Pinos-Stil.md
 */
const MOODBOARD_BEREICHE = [
    'figuren' => 'F · Formen und Figuren',
    'licht' => 'L · Licht und Farbe',
    'oberflaeche' => 'O · Oberflächen und Material',
    'orte' => 'W · Welt und Orte',
    'kamera' => 'W · Kamera und Bildaufbau',
    'mimik' => '2D-Mimik und Comic-Zeichen',
    'bewegung' => 'Bewegung',
    'marketing' => 'Marketing',
];

/** Die vier FLOW-Punkte: Frage zum Prüfen und die Antwort für Pino. */
const FLOW = [
    'F' => [
        'name' => 'Formen',
        'bereiche' => ['figuren'],
        'frage' => 'Kantig oder rund? Erkennt man die Figur als schwarzen Schatten?',
        'pino' => 'Chunky und lesbar: etwas größere Köpfe, vereinfachte Hände, Nebenfiguren aus Grundformen wie Pinos acht Schichten oder Rikos Würfel.',
    ],
    'L' => [
        'name' => 'Licht und Farbe',
        'bereiche' => ['licht'],
        'frage' => 'Welche Grundstimmung, welche Akzente? Hebt sich die Figur vom Hintergrund ab?',
        'pino' => 'Warmes, goldenes Licht. Creme, Holz und Sandstein als Grund, Akzente in Terrakotta, Salbei, Senf und Petrol. Helles Orange nur für Pinos Lichtimpuls.',
    ],
    'O' => [
        'name' => 'Oberfläche',
        'bereiche' => ['oberflaeche'],
        'frage' => 'Wie fühlt sich die Welt an?',
        'pino' => 'Taktil statt glänzend: matte Knete, Filz, gebürstetes Holz, Stoff mit Nähten. Kein Plastik, keine Spiegelungen.',
    ],
    'W' => [
        'name' => 'Welt und Kamera',
        'bereiche' => ['orte', 'kamera'],
        'frage' => 'Wo spielt es, wie bewegt sich die Kamera?',
        'pino' => 'Kleine Orte wie eine gebaute Miniatur: Werkstatt, Riegerplatz, Hinterhof. Kamera auf Augenhöhe der Figuren, sanfte Tiefenschärfe.',
    ],
];

/** Kurzer Hinweis, worauf man bei einem Moodboard-Bereich achtet. */
const MOODBOARD_HINWEISE = [
    'figuren' => 'Silhouette, Proportionen, Grundformen. Passt die Figur als schwarzer Schatten?',
    'licht' => 'Warme Grundstimmung, klare Akzentfarbe an der Figur. Farbcodes notieren, wenn etwas passt.',
    'oberflaeche' => 'Knete, Filz, Holz, Stoff. Was sieht anfassbar aus, ohne zu glänzen?',
    'orte' => 'Kleine, überschaubare Schauplätze, die sich als Miniatur bauen lassen.',
    'kamera' => 'Perspektive, Tiefenschärfe, Bildaufbau. Auf welcher Höhe steht die Kamera?',
    'mimik' => 'Unser Markenzeichen: gezeichnete Gesichter auf 3D-Köpfen, Action-Striche, Schweißtropfen.',
    'bewegung' => 'Timing und Übertreibung. Wie federt, staucht oder hüpft etwas?',
    'marketing' => 'Posts, Thumbnails, Plakate. Wie zeigen andere ihre Figuren und Serien?',
];

function sammlungen(): array
{
    $kanaele = array_column(db()->query('SELECT name FROM kanaele ORDER BY reihenfolge, name')->fetchAll(), 'name');
    return [
        'ausgaben' => [
            'tabelle' => 'ausgaben', 'einzahl' => 'Ausgabe', 'zurueck' => '/ausgaben', 'sortierung' => 'datum DESC, id DESC',
            'felder' => [
                'datum' => ['label' => 'Datum', 'typ' => 'datum', 'pflicht' => true, 'standard' => heute()],
                'beschreibung' => ['label' => 'Wofür', 'typ' => 'text', 'pflicht' => true, 'hilfe' => 'Zum Beispiel „500 Flyer A6“ oder „Instagram-Anzeige Darmstadt“.'],
                'betrag_cent' => ['label' => 'Betrag in Euro', 'typ' => 'geld', 'pflicht' => true],
                'kategorie' => ['label' => 'Kategorie', 'typ' => 'auswahl', 'pflicht' => true, 'optionen' => [
                    'Werbung und Anzeigen', 'Druck und Flyer', 'Software und Abos', 'Domain und Hosting',
                    'Video und Animation', 'Material und Muster', 'Sonstiges',
                ]],
                'kanal' => ['label' => 'Kanal', 'typ' => 'auswahl', 'optionen' => ['', ...$kanaele, 'Flyer und Aushang', 'Website']],
                'beleg' => ['label' => 'Beleg', 'typ' => 'datei', 'typen' => BELEG_TYPEN, 'hilfe' => 'PDF oder Foto der Rechnung, höchstens 20 MB.'],
                'notiz' => ['label' => 'Notiz', 'typ' => 'langtext'],
            ],
        ],
        'beitraege' => [
            'tabelle' => 'beitraege', 'einzahl' => 'Beitrag', 'zurueck' => '/social', 'sortierung' => 'datum ASC, id ASC',
            'felder' => [
                'datum' => ['label' => 'Geplant für', 'typ' => 'datum', 'pflicht' => true, 'standard' => heute()],
                'kanal' => ['label' => 'Kanal', 'typ' => 'auswahl', 'pflicht' => true, 'optionen' => [...$kanaele, 'Alle Kanäle']],
                'thema' => ['label' => 'Thema', 'typ' => 'text', 'pflicht' => true],
                'format' => ['label' => 'Format', 'typ' => 'auswahl', 'optionen' => ['', 'Bild', 'Karussell', 'Reel oder Short', 'Video', 'Story', 'Text']],
                'status' => ['label' => 'Stand', 'typ' => 'auswahl', 'pflicht' => true, 'optionen' => ['Idee', 'In Arbeit', 'Geplant', 'Veröffentlicht']],
                'link' => ['label' => 'Link zum Beitrag', 'typ' => 'url'],
                'notiz' => ['label' => 'Notiz', 'typ' => 'langtext'],
            ],
        ],
        'kanaele' => [
            'tabelle' => 'kanaele', 'einzahl' => 'Kanal', 'zurueck' => '/social', 'sortierung' => 'reihenfolge, name',
            'felder' => [
                'name' => ['label' => 'Name', 'typ' => 'text', 'pflicht' => true],
                'link' => ['label' => 'Link zum Profil', 'typ' => 'url'],
                'stand' => ['label' => 'Stand', 'typ' => 'langtext'],
                'naechster_schritt' => ['label' => 'Nächster Schritt', 'typ' => 'langtext'],
                'reihenfolge' => ['label' => 'Reihenfolge', 'typ' => 'zahl', 'standard' => '10'],
            ],
        ],
        'videos' => [
            'tabelle' => 'videos', 'einzahl' => 'Video', 'zurueck' => '/videos', 'sortierung' => 'id DESC',
            'felder' => [
                'titel' => ['label' => 'Titel', 'typ' => 'text', 'pflicht' => true],
                'link' => ['label' => 'Link', 'typ' => 'url', 'hilfe' => 'YouTube-Links werden direkt in der Zentrale abgespielt.'],
                'plattform' => ['label' => 'Plattform', 'typ' => 'auswahl', 'optionen' => ['', 'YouTube', 'Instagram', 'Facebook', 'LinkedIn', 'Website', 'Sonstiges']],
                'status' => ['label' => 'Stand', 'typ' => 'auswahl', 'pflicht' => true, 'optionen' => ['Idee', 'Drehbuch', 'In Produktion', 'Fertig', 'Veröffentlicht']],
                'notiz' => ['label' => 'Notiz', 'typ' => 'langtext'],
            ],
        ],
        'moodboard' => [
            'tabelle' => 'moodboard', 'einzahl' => 'Inspiration', 'zurueck' => '/moodboard', 'sortierung' => 'id DESC',
            'felder' => [
                'bild' => ['label' => 'Bild', 'typ' => 'datei', 'typen' => BILD_TYPEN, 'hilfe' => 'JPG, PNG, WebP oder GIF, höchstens 20 MB. Tipp: Bild im Browser speichern und hier hochladen.'],
                'titel' => ['label' => 'Titel', 'typ' => 'text'],
                'bereich' => ['label' => 'Bereich', 'typ' => 'auswahl', 'pflicht' => true, 'optionen' => MOODBOARD_BEREICHE, 'hilfe' => 'F, L, O und W sind die vier Punkte der FLOW-Formel (Pino und Serie → Stil).'],
                'quelle' => ['label' => 'Quelle (Link)', 'typ' => 'url'],
                'notiz' => ['label' => 'Was gefällt dir daran?', 'typ' => 'langtext', 'hilfe' => 'Und was davon passt zu Pino? Zum Beispiel „Licht passt, Figuren zu glatt“.'],
            ],
        ],
        // Arbeitsseite einer Folge (/folge/<nr>): Moodboard mit Bildern, Zeichnungen und Notizen
        'folgenboard' => [
            'tabelle' => 'folgenboard', 'einzahl' => 'Moodboard-Eintrag', 'anker' => '#moodboard', 'zurueck' => '/pino', 'folge_bezug' => true, 'sortierung' => 'id DESC',
            'felder' => [
                'folge' => ['label' => 'Folge', 'typ' => 'versteckt', 'standard' => '1'],
                'art' => ['label' => 'Art', 'typ' => 'auswahl', 'pflicht' => true, 'optionen' => ['Bild', 'Notiz', 'Zeichnung'], 'standard' => 'Bild'],
                'bild' => ['label' => 'Bild', 'typ' => 'datei', 'typen' => BILD_TYPEN, 'hilfe' => 'JPG, PNG, WebP oder GIF, höchstens 20 MB. Bei Notizen leer lassen.'],
                'titel' => ['label' => 'Titel', 'typ' => 'text'],
                'notiz' => ['label' => 'Notiz', 'typ' => 'langtext'],
                'quelle' => ['label' => 'Quelle (Link)', 'typ' => 'url'],
            ],
        ],
        // Eigene Dateien zu Charakteren und Bereichen unter „Pino und Serie“ (liegen privat auf dem Server, nicht im Repo)
        'figurdateien' => [
            'tabelle' => 'figurdateien', 'einzahl' => 'Datei', 'zurueck' => '/pino', 'aktiv' => 'pino', 'sortierung' => 'id DESC',
            'felder' => [
                'gruppe' => ['label' => 'Wohin', 'typ' => 'auswahl', 'pflicht' => true, 'optionen' => gruppen_namen()],
                'bereich' => ['label' => 'Unterkategorie', 'typ' => 'text', 'hilfe' => 'Nur bei Charakteren, z. B. „Haare“ oder „Zielbilder“. Ein neuer Name legt eine neue Unterkategorie an.'],
                'titel' => ['label' => 'Titel', 'typ' => 'text', 'pflicht' => true, 'hilfe' => 'Kurz und lesbar, z. B. „Haare: Seite, hinten, Seite“.'],
                'datei' => ['label' => 'Datei', 'typ' => 'datei', 'pflicht' => true, 'typen' => FIGUR_TYPEN, 'max' => 200 * 1024 * 1024, 'hilfe' => 'Bild (JPG, PNG, WebP, GIF), Video (MP4, WebM, MOV) oder PDF, höchstens 200 MB.'],
            ],
        ],
        'storyboard' => [
            'tabelle' => 'storyboard', 'einzahl' => 'Storyboard-Bild', 'zurueck' => '/pino', 'folge_bezug' => true, 'anker' => '#storyboard', 'sortierung' => 'nr ASC, id ASC',
            'felder' => [
                'folge' => ['label' => 'Folge', 'typ' => 'versteckt', 'standard' => '1'],
                'nr' => ['label' => 'Nummer', 'typ' => 'zahl', 'pflicht' => true, 'hilfe' => 'Reihenfolge im Storyboard. Zum Einschieben z. B. 25 zwischen 20 und 30.'],
                'bild' => ['label' => 'Bild', 'typ' => 'datei', 'typen' => BILD_TYPEN, 'hilfe' => 'Skizze oder Standbild. Zeichnen geht direkt auf der Folgenseite.'],
                'titel' => ['label' => 'Einstellung', 'typ' => 'text', 'hilfe' => 'Kurz, z. B. „Wagen kippt am Riegerplatz“.'],
                'zeit' => ['label' => 'Zeit im Film', 'typ' => 'text', 'hilfe' => 'Z. B. 0:08–0:12.'],
                'kamera' => ['label' => 'Kamera', 'typ' => 'text', 'hilfe' => 'Z. B. Halbtotale, Kamera auf Kinderhöhe, langsamer Schwenk.'],
                'handlung' => ['label' => 'Was passiert', 'typ' => 'langtext'],
                'ton' => ['label' => 'Ton und Dialog', 'typ' => 'langtext'],
            ],
        ],
    ];
}

/** Einträge einer Folge führen zurück auf deren Arbeitsseite. */
function folge_rueckweg(array $s, array $werte): array
{
    if (!empty($s['folge_bezug'])) {
        $s['zurueck'] = '/folge/' . max(1, (int) ($werte['folge'] ?? 1)) . ($s['anker'] ?? '');
    }
    return $s;
}

function sammlung(string $name): array
{
    $alle = sammlungen();
    if (!isset($alle[$name])) {
        fehlerseite(404, 'Diesen Bereich gibt es nicht.');
    }
    return $alle[$name] + ['name' => $name];
}

/** Optionen als Wert => Anzeige (Listen werden zu Wert = Anzeige). */
function optionen(array $feld): array
{
    $o = $feld['optionen'] ?? [];
    return array_is_list($o) ? array_combine($o, $o) : $o;
}

function eintrag_laden(array $s, int $id): array
{
    $abfrage = db()->prepare('SELECT * FROM ' . $s['tabelle'] . ' WHERE id = ?');
    $abfrage->execute([$id]);
    $zeile = $abfrage->fetch();
    if (!$zeile) {
        fehlerseite(404, 'Den Eintrag gibt es nicht mehr.');
    }
    return $zeile;
}

function eintraege(string $name, string $bedingung = '', array $werte = []): array
{
    $s = sammlung($name);
    $abfrage = db()->prepare('SELECT * FROM ' . $s['tabelle'] . ($bedingung ? ' WHERE ' . $bedingung : '') . ' ORDER BY ' . $s['sortierung']);
    $abfrage->execute($werte);
    return $abfrage->fetchAll();
}

function seite_formular(string $name, ?int $id): void
{
    $s = sammlung($name);
    $eintrag = $id !== null ? eintrag_laden($s, $id) : [];
    $werte = [];
    foreach ($s['felder'] as $feld => $def) {
        $werte[$feld] = (string) ($eintrag[$feld] ?? ($def['standard'] ?? ''));
        if ($def['typ'] === 'geld' && isset($eintrag[$feld])) {
            $werte[$feld] = number_format(((int) $eintrag[$feld]) / 100, 2, ',', '');
        }
    }
    // Vorbelegung über Adresse, z. B. /eintrag/beitraege/neu?kanal=Instagram
    if ($id === null) {
        foreach ($s['felder'] as $feld => $def) {
            if (get($feld) !== '' && $def['typ'] !== 'datei') {
                $werte[$feld] = get($feld);
            }
        }
    }
    $s = folge_rueckweg($s, $werte);
    if ($name === 'figurdateien') {
        $s['zurueck'] = '/pino#' . gruppe_anker($werte['gruppe'] ?? '');
    }
    $fehler = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_pruefen();
        $speichern = [];
        foreach ($s['felder'] as $feld => $def) {
            if ($def['typ'] === 'datei') {
                continue;
            }
            $wert = post($feld);
            $werte[$feld] = $wert;
            if (!empty($def['pflicht']) && $wert === '') {
                $fehler[$feld] = 'Bitte ausfüllen.';
                continue;
            }
            switch ($def['typ']) {
                case 'geld':
                    $cent = betrag_in_cent($wert);
                    if ($cent === null) {
                        $fehler[$feld] = 'Bitte einen Betrag wie 12,50 eintragen.';
                    }
                    $wert = $cent;
                    break;
                case 'datum':
                    if ($wert !== '' && !DateTimeImmutable::createFromFormat('!Y-m-d', $wert)) {
                        $fehler[$feld] = 'Bitte ein gültiges Datum wählen.';
                    }
                    break;
                case 'url':
                    if (!sichere_url($wert)) {
                        $fehler[$feld] = 'Bitte einen vollständigen Link mit https:// eintragen.';
                    }
                    break;
                case 'auswahl':
                    if (!array_key_exists($wert, optionen($def)) && !($wert === '' && empty($def['pflicht']))) {
                        // Alte Werte (z. B. umbenannter Kanal) dürfen bleiben.
                        if (($eintrag[$feld] ?? null) !== $wert) {
                            $fehler[$feld] = 'Bitte aus der Liste wählen.';
                        }
                    }
                    break;
                case 'zahl':
                case 'versteckt':
                    $wert = (int) $wert;
                    break;
            }
            $speichern[$feld] = $wert;
        }

        $alteDateien = [];
        foreach ($s['felder'] as $feld => $def) {
            if ($def['typ'] !== 'datei') {
                continue;
            }
            if (post($feld . '_entfernen') === '1' && !empty($eintrag[$feld])) {
                $speichern[$feld] = '';
                $alteDateien[] = $eintrag[$feld];
            }
            $datei = $_FILES[$feld] ?? null;
            if (is_array($datei) && ($datei['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $ergebnis = upload_annehmen($datei, $def['typen'], $name, (int) ($def['max'] ?? MAX_UPLOAD_BYTES));
                if (str_starts_with($ergebnis, 'FEHLER:')) {
                    $fehler[$feld] = substr($ergebnis, 7);
                } else {
                    $speichern[$feld] = $ergebnis;
                    if (!empty($eintrag[$feld])) {
                        $alteDateien[] = $eintrag[$feld];
                    }
                }
            }
        }
        if ($name === 'figurdateien' && empty($speichern['datei']) && empty($eintrag['datei']) && !isset($fehler['datei'])) {
            $fehler['datei'] = 'Bitte eine Datei auswählen.';
        }
        if ($name === 'folgenboard' && empty($speichern['bild']) && empty($eintrag['bild']) && ($speichern['titel'] ?? '') === '' && ($speichern['notiz'] ?? '') === '' && !isset($fehler['bild'])) {
            $fehler['notiz'] = 'Bitte ein Bild hochladen oder eine Notiz schreiben.';
        }
        if (!empty($s['folge_bezug']) && !isset(FOLGEN[(int) ($speichern['folge'] ?? 0)])) {
            fehlerseite(400, 'Diese Folge gibt es nicht.');
        }
        if ($name === 'moodboard' && empty($speichern['bild']) && empty($eintrag['bild']) && ($speichern['quelle'] ?? '') === '' && !isset($fehler['bild'])) {
            $fehler['bild'] = 'Bitte ein Bild hochladen oder einen Link angeben.';
        }

        if ($fehler) {
            foreach ($speichern as $feld => $wert) {
                if (($s['felder'][$feld]['typ'] ?? '') === 'datei' && $wert !== '' && $wert !== ($eintrag[$feld] ?? '')) {
                    upload_loeschen($wert); // Neu hochgeladene Datei nicht verwaist liegen lassen.
                }
            }
        } else {
            $speichern['geaendert'] = jetzt();
            if ($id === null) {
                $speichern['erstellt'] = $speichern['geaendert'];
                $spalten = array_keys($speichern);
                db()->prepare('INSERT INTO ' . $s['tabelle'] . ' (' . implode(', ', $spalten) . ') VALUES ('
                    . implode(', ', array_fill(0, count($spalten), '?')) . ')')->execute(array_values($speichern));
            } else {
                $zuweisung = implode(', ', array_map(static fn ($sp) => $sp . ' = ?', array_keys($speichern)));
                db()->prepare('UPDATE ' . $s['tabelle'] . ' SET ' . $zuweisung . ' WHERE id = ?')
                    ->execute([...array_values($speichern), $id]);
            }
            foreach ($alteDateien as $alt) {
                upload_loeschen($alt);
            }
            hinweis($s['einzahl'] . ($id === null ? ' hinzugefügt.' : ' gespeichert.'));
            weiterleiten($s['zurueck']);
        }
    }

    ansicht('formular', [
        'titel' => ($id === null ? 'Neu: ' : 'Bearbeiten: ') . $s['einzahl'],
        'aktiv' => !empty($s['folge_bezug']) ? 'pino' : ($s['aktiv'] ?? ltrim($s['zurueck'], '/')),
        'sammlung' => $s,
        'id' => $id,
        'eintrag' => $eintrag,
        'werte' => $werte,
        'fehler' => $fehler,
    ]);
}

function seite_loeschen(string $name, int $id): void
{
    csrf_pruefen();
    $s = sammlung($name);
    $eintrag = eintrag_laden($s, $id);
    $s = folge_rueckweg($s, $eintrag);
    if ($name === 'figurdateien') {
        $s['zurueck'] = '/pino#' . gruppe_anker((string) $eintrag['gruppe']);
        db()->prepare('DELETE FROM ampel WHERE pfad = ?')->execute(['upload:' . $id]);
        db()->prepare('DELETE FROM archiv WHERE pfad = ?')->execute(['upload:' . $id]);
    }
    db()->prepare('DELETE FROM ' . $s['tabelle'] . ' WHERE id = ?')->execute([$id]);
    foreach ($s['felder'] as $feld => $def) {
        if ($def['typ'] === 'datei' && !empty($eintrag[$feld])) {
            upload_loeschen($eintrag[$feld]);
        }
    }
    hinweis($s['einzahl'] . ' gelöscht.');
    weiterleiten($s['zurueck']);
}

// ------------------------------------------------------------ Hochgeladene Dateien

/** Prüft und speichert einen Upload; liefert den gespeicherten Namen oder „FEHLER:…“. */
function upload_annehmen(array $datei, array $typen, string $sammlung, int $max = MAX_UPLOAD_BYTES): string
{
    $fehlercode = (int) ($datei['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($fehlercode === UPLOAD_ERR_INI_SIZE || $fehlercode === UPLOAD_ERR_FORM_SIZE) {
        return 'FEHLER:Die Datei ist größer, als der Webspace erlaubt (' . ini_get('upload_max_filesize') . ').';
    }
    if ($fehlercode !== UPLOAD_ERR_OK || !is_uploaded_file((string) $datei['tmp_name'])) {
        return 'FEHLER:Die Datei konnte nicht hochgeladen werden.';
    }
    if ((int) $datei['size'] > $max) {
        return 'FEHLER:Die Datei ist größer als ' . (int) ($max / 1024 / 1024) . ' MB.';
    }
    $mime = (string) (new finfo(FILEINFO_MIME_TYPE))->file((string) $datei['tmp_name']);
    if (!isset($typen[$mime])) {
        return 'FEHLER:Dieses Dateiformat wird nicht angenommen.';
    }
    $ordner = privat_pfad() . '/uploads/' . $sammlung;
    if (!is_dir($ordner)) {
        mkdir($ordner, 0700, true);
    }
    $name = $sammlung . '/' . date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $typen[$mime];
    if (!move_uploaded_file((string) $datei['tmp_name'], privat_pfad() . '/uploads/' . $name)) {
        return 'FEHLER:Die Datei konnte nicht gespeichert werden.';
    }
    return $name;
}

function upload_pfad(string $name): ?string
{
    if (!preg_match('#^[a-z]+/[0-9]{8}-[0-9a-f]{16}\.[a-z]{3,4}$#', $name)) {
        return null;
    }
    $pfad = privat_pfad() . '/uploads/' . $name;
    return is_file($pfad) ? $pfad : null;
}

function upload_loeschen(string $name): void
{
    $pfad = upload_pfad($name);
    if ($pfad !== null) {
        @unlink($pfad);
    }
}

function seite_upload_zeigen(string $name, int $id, string $feld): void
{
    $s = sammlung($name);
    if (($s['felder'][$feld]['typ'] ?? '') !== 'datei') {
        fehlerseite(404, 'Diese Datei gibt es nicht.');
    }
    $eintrag = eintrag_laden($s, $id);
    $pfad = upload_pfad((string) ($eintrag[$feld] ?? ''));
    if ($pfad === null) {
        fehlerseite(404, 'Diese Datei gibt es nicht mehr.');
    }
    datei_senden($pfad, get('download') === '1');
}

// ------------------------------------------------------------ Bausteine für Ansichten

/** Löschen in zwei Schritten, ohne Browser-Dialog. */
function loesch_knopf(string $sammlung, int $id, string $was = 'Eintrag'): string
{
    return '<details class="loeschen"><summary>Löschen</summary>'
        . '<form method="post" action="/eintrag/' . e($sammlung) . '/' . $id . '/loeschen">' . csrf_feld()
        . '<button class="knopf knopf--gefahr knopf--klein" type="submit">' . e($was) . ' wirklich löschen</button></form></details>';
}

function status_abzeichen(string $status): string
{
    $art = match ($status) {
        'Veröffentlicht', 'Fertig' => 'gut',
        'Geplant', 'In Produktion', 'In Arbeit', 'Drehbuch' => 'warnung',
        default => '',
    };
    return '<span class="abzeichen' . ($art ? ' abzeichen--' . $art : '') . '">' . e($status) . '</span>';
}
