<?php
/**
 * Arbeitsseite einer Folge: Moodboard (Bilder, Zeichnungen, Notizen), Zeichenfläche,
 * Storyboard, Drehbuch und Unterlagen. Die Folgen selbst stehen in FOLGEN (lib/seiten.php).
 */
declare(strict_types=1);

const ZEICHNUNG_MAX_BYTES = 15 * 1024 * 1024;
const ZEICHNUNG_MAX_PIXEL = 4096;

function folge_oder_404(int $nr): array
{
    if (!isset(FOLGEN[$nr])) {
        fehlerseite(404, 'Diese Folge gibt es nicht.');
    }
    return FOLGEN[$nr] + ['nr' => $nr];
}

function seite_folge(int $nr): void
{
    $folge = folge_oder_404($nr);
    $board = eintraege('folgenboard', 'folge = ?', [$nr]);
    $panels = eintraege('storyboard', 'folge = ?', [$nr]);
    $naechsteNr = $panels ? max(array_column($panels, 'nr')) + 10 : 10;

    // Zeichenfläche: optional ein vorhandenes Bild als Vorlage laden (z. B. ?zeichnen=storyboard-3).
    $vorlage = null;
    if (preg_match('/^(storyboard|folgenboard)-(\d+)$/', get('zeichnen'), $m)) {
        $s = sammlung($m[1]);
        $e = eintrag_laden($s, (int) $m[2]);
        if ((int) $e['folge'] === $nr && $e['bild'] !== '') {
            $vorlage = ['url' => '/upload/' . $m[1] . '/' . (int) $m[2] . '/bild', 'ziel' => $m[1] . '-' . (int) $m[2],
                'name' => $m[1] === 'storyboard' ? 'Storyboard-Bild ' . (int) $e['nr'] : 'Moodboard-Bild „' . ($e['titel'] ?: 'ohne Titel') . '“'];
        }
    }

    $drehbuch = '';
    $datei = repo_datei($folge['drehbuch']);
    if ($datei !== null && is_file($datei)) {
        $drehbuch = markdown((string) file_get_contents($datei), dirname($folge['drehbuch']));
    }
    $entwuerfe = dateien_aufteilen(dateien_aus([$folge['storyboard_ordner'], ...$folge['storyboard_alt']]));
    $unterlagen = dateien_aufteilen(dateien_aus($folge['unterlagen']));

    ansicht('folge', [
        'titel' => 'Folge ' . $nr . ' · ' . $folge['titel'],
        'aktiv' => 'pino',
        'folge' => $folge,
        'board' => $board,
        'panels' => $panels,
        'naechsteNr' => $naechsteNr,
        'vorlage' => $vorlage,
        'drehbuch' => $drehbuch,
        'entwuerfe' => $entwuerfe,
        'unterlagen' => $unterlagen,
    ]);
}

/** Nimmt eine Zeichnung (PNG als data:-URL) von der Zeichenfläche entgegen. */
function zeichnung_speichern(int $nr): void
{
    csrf_pruefen();
    folge_oder_404($nr);
    $daten = post('bild');
    if (!str_starts_with($daten, 'data:image/png;base64,') || strlen($daten) > ZEICHNUNG_MAX_BYTES * 4 / 3 + 64) {
        zeichnung_fehler($nr, 'Die Zeichnung konnte nicht gelesen werden.');
    }
    $png = base64_decode(substr($daten, 22), true);
    if ($png === false || strlen($png) > ZEICHNUNG_MAX_BYTES) {
        zeichnung_fehler($nr, 'Die Zeichnung ist zu groß.');
    }
    $info = @getimagesizefromstring($png);
    if (!$info || $info['mime'] !== 'image/png' || $info[0] > ZEICHNUNG_MAX_PIXEL || $info[1] > ZEICHNUNG_MAX_PIXEL
        || (new finfo(FILEINFO_MIME_TYPE))->buffer($png) !== 'image/png') {
        zeichnung_fehler($nr, 'Die Zeichnung ist kein gültiges Bild.');
    }

    $ziel = post('ziel');
    $titel = mb_substr(trim(post('titel')), 0, 200);
    $jetzt = jetzt();

    if (preg_match('/^(storyboard|folgenboard)-(\d+)$/', $ziel, $m)) {
        // Vorhandenes Bild ersetzen
        $s = sammlung($m[1]);
        $e = eintrag_laden($s, (int) $m[2]);
        if ((int) $e['folge'] !== $nr) {
            zeichnung_fehler($nr, 'Dieses Bild gehört zu einer anderen Folge.');
        }
        $name = zeichnung_ablegen($png, $m[1]);
        db()->prepare('UPDATE ' . $s['tabelle'] . ' SET bild = ?, geaendert = ? WHERE id = ?')->execute([$name, $jetzt, (int) $m[2]]);
        if ($e['bild'] !== '') {
            upload_loeschen($e['bild']);
        }
        hinweis('Zeichnung gespeichert.');
        weiterleiten('/folge/' . $nr . ($m[1] === 'storyboard' ? '#storyboard' : '#moodboard'));
    }

    if ($ziel === 'storyboard') {
        $abfrage = db()->prepare('SELECT COALESCE(MAX(nr), 0) FROM storyboard WHERE folge = ?');
        $abfrage->execute([$nr]);
        $neueNr = (int) $abfrage->fetchColumn() + 10;
        $name = zeichnung_ablegen($png, 'storyboard');
        db()->prepare('INSERT INTO storyboard (folge, nr, bild, titel, handlung, erstellt, geaendert) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([$nr, $neueNr, $name, $titel, mb_substr(trim(post('notiz')), 0, 5000), $jetzt, $jetzt]);
        hinweis('Neues Storyboard-Bild Nr. ' . $neueNr . ' angelegt.');
        weiterleiten('/folge/' . $nr . '#storyboard');
    }

    $name = zeichnung_ablegen($png, 'folgenboard');
    db()->prepare('INSERT INTO folgenboard (folge, art, titel, bild, notiz, erstellt, geaendert) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([$nr, 'Zeichnung', $titel, $name, mb_substr(trim(post('notiz')), 0, 5000), $jetzt, $jetzt]);
    hinweis('Zeichnung im Moodboard gespeichert.');
    weiterleiten('/folge/' . $nr . '#moodboard');
}

function zeichnung_ablegen(string $png, string $sammlung): string
{
    $ordner = privat_pfad() . '/uploads/' . $sammlung;
    if (!is_dir($ordner)) {
        mkdir($ordner, 0700, true);
    }
    $name = $sammlung . '/' . date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.png';
    if (file_put_contents(privat_pfad() . '/uploads/' . $name, $png, LOCK_EX) === false) {
        fehlerseite(500, 'Die Zeichnung konnte nicht gespeichert werden.');
    }
    return $name;
}

function zeichnung_fehler(int $nr, string $text): never
{
    hinweis($text, 'fehler');
    weiterleiten('/folge/' . $nr . '#zeichnen');
}
