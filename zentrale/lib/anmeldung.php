<?php
/**
 * Anmeldung: Passwort oder „Mit Google anmelden“ (nur die erlaubte Adresse),
 * Begrenzung der Fehlversuche und Ersteinrichtung.
 */
declare(strict_types=1);

const GOOGLE_AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
const GOOGLE_TOKEN_URL = 'https://oauth2.googleapis.com/token';
const GOOGLE_USERINFO_URL = 'https://openidconnect.googleapis.com/v1/userinfo';

/** Zählt einen Versuch; false, wenn die Adresse vorübergehend gesperrt ist. */
function anmeldeversuch_erlaubt(): bool
{
    $db = db();
    $jetzt = time();
    $db->prepare('DELETE FROM anmeldeversuche WHERE ablauf <= ?')->execute([$jetzt]);
    $versuch = $db->prepare(
        'INSERT INTO anmeldeversuche (quelle, ablauf, anzahl) VALUES (:quelle, :ablauf, 1)
         ON CONFLICT (quelle) DO UPDATE SET anzahl = anzahl + 1 WHERE anzahl < :grenze'
    );
    $versuch->execute([
        // Bewusst die vom Server gesehene Adresse, keine vom Browser gesendeten Proxy-Header.
        'quelle' => hash('sha256', $_SERVER['REMOTE_ADDR'] ?? ''),
        'ablauf' => $jetzt + ANMELDE_FENSTER_SEKUNDEN,
        'grenze' => ANMELDE_VERSUCHE,
    ]);
    return $versuch->rowCount() === 1;
}

function anmeldeversuche_zuruecksetzen(): void
{
    db()->prepare('DELETE FROM anmeldeversuche WHERE quelle = ?')
        ->execute([hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '')]);
}

function seite_anmelden(): void
{
    if (!ist_eingerichtet()) {
        weiterleiten('/einrichtung');
    }
    $fehler = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_pruefen();
        if (!anmeldeversuch_erlaubt()) {
            $fehler = 'Zu viele Versuche. Bitte warte 15 Minuten.';
        } elseif (password_verify(post('passwort'), konfig()['passwort_hash'])) {
            anmeldeversuche_zuruecksetzen();
            anmelden_als('passwort');
            weiterleiten(ziel_nach_anmeldung());
        } else {
            usleep(400000);
            $fehler = 'Das Passwort stimmt nicht.';
        }
    }
    if (isset($_SESSION['google_fehler'])) {
        $fehler = (string) $_SESSION['google_fehler'];
        unset($_SESSION['google_fehler']);
    }
    ansicht('anmelden', ['titel' => 'Anmelden', 'fehler' => $fehler, 'google' => google_aktiv()], true);
}

function ziel_nach_anmeldung(): string
{
    $ziel = (string) ($_SESSION['ziel'] ?? '/');
    unset($_SESSION['ziel']);
    // Nur Pfade dieser Seite, keine fremden Adressen.
    return (str_starts_with($ziel, '/') && !str_starts_with($ziel, '//')) ? $ziel : '/';
}

// ------------------------------------------------------------ Google

function google_redirect_uri(): string
{
    return basis_url() . '/anmelden/google/zurueck';
}

function seite_google_start(): void
{
    if (!google_aktiv()) {
        weiterleiten('/anmelden');
    }
    $_SESSION['google_state'] = bin2hex(random_bytes(24));
    $k = konfig();
    weiterleiten(GOOGLE_AUTH_URL . '?' . http_build_query([
        'client_id' => $k['google_client_id'],
        'redirect_uri' => google_redirect_uri(),
        'response_type' => 'code',
        'scope' => 'openid email',
        'state' => $_SESSION['google_state'],
        'login_hint' => $k['erlaubte_email'],
        'prompt' => 'select_account',
    ]));
}

function seite_google_zurueck(): void
{
    $erwartet = (string) ($_SESSION['google_state'] ?? '');
    unset($_SESSION['google_state']);
    $fehler = static function (string $text): never {
        $_SESSION['google_fehler'] = $text;
        weiterleiten('/anmelden');
    };
    if (!google_aktiv() || $erwartet === '' || !hash_equals($erwartet, get('state'))) {
        $fehler('Die Google-Anmeldung ist abgelaufen. Bitte versuche es noch einmal.');
    }
    if (get('code') === '') {
        $fehler('Die Google-Anmeldung wurde abgebrochen.');
    }
    if (!anmeldeversuch_erlaubt()) {
        $fehler('Zu viele Versuche. Bitte warte 15 Minuten.');
    }
    $k = konfig();
    $token = http_json(GOOGLE_TOKEN_URL, [
        'code' => get('code'),
        'client_id' => $k['google_client_id'],
        'client_secret' => $k['google_client_secret'],
        'redirect_uri' => google_redirect_uri(),
        'grant_type' => 'authorization_code',
    ]);
    $zugang = is_string($token['access_token'] ?? null) ? $token['access_token'] : '';
    if ($zugang === '') {
        $fehler('Google hat die Anmeldung nicht bestätigt. Prüfe Client-ID und Secret in den Einstellungen.');
    }
    $nutzer = http_json(GOOGLE_USERINFO_URL, null, $zugang);
    $email = strtolower(trim((string) ($nutzer['email'] ?? '')));
    if (($nutzer['email_verified'] ?? false) !== true || $email !== strtolower($k['erlaubte_email'])) {
        $fehler('Dieses Google-Konto hat keinen Zugang. Bitte melde dich mit ' . $k['erlaubte_email'] . ' an.');
    }
    anmeldeversuche_zuruecksetzen();
    anmelden_als('google');
    weiterleiten(ziel_nach_anmeldung());
}

/** Kleiner HTTP-Aufruf mit cURL; liefert das JSON als Array (leer bei Fehlern). */
function http_json(string $url, ?array $formular = null, ?string $bearer = null): array
{
    $ch = curl_init($url);
    $kopf = ['Accept: application/json'];
    if ($bearer !== null) {
        $kopf[] = 'Authorization: Bearer ' . $bearer;
    }
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => $kopf,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
    ]);
    if ($formular !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($formular));
    }
    $antwort = curl_exec($ch);
    curl_close($ch);
    $daten = is_string($antwort) ? json_decode($antwort, true) : null;
    return is_array($daten) ? $daten : [];
}

// ------------------------------------------------------------ Ersteinrichtung

/**
 * Bei der ersten Einrichtung legt die Zentrale einen Einrichtungscode im privaten
 * Ordner ab. Nur wer Zugriff auf den Webspace hat, kann ihn lesen und so das
 * erste Passwort festlegen.
 */
function einrichtungscode(): string
{
    $datei = privat_pfad() . '/einrichtungscode.txt';
    if (!is_file($datei)) {
        file_put_contents($datei, strtoupper(bin2hex(random_bytes(4))) . "\n");
        chmod($datei, 0600);
    }
    return trim((string) file_get_contents($datei));
}

function seite_einrichtung(): void
{
    if (ist_eingerichtet()) {
        weiterleiten(angemeldet() ? '/einstellungen' : '/anmelden');
    }
    $code = einrichtungscode();
    $fehler = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_pruefen();
        $passwort = (string) ($_POST['passwort'] ?? '');
        if (!anmeldeversuch_erlaubt()) {
            $fehler = 'Zu viele Versuche. Bitte warte 15 Minuten.';
        } elseif (!hash_equals($code, strtoupper(post('code')))) {
            $fehler = 'Der Einrichtungscode stimmt nicht.';
        } elseif (($f = passwort_problem($passwort, (string) ($_POST['passwort2'] ?? ''))) !== '') {
            $fehler = $f;
        } else {
            konfig_speichern(['passwort_hash' => password_hash($passwort, PASSWORD_DEFAULT)]);
            @unlink(privat_pfad() . '/einrichtungscode.txt');
            anmeldeversuche_zuruecksetzen();
            anmelden_als('passwort');
            hinweis('Die Zentrale ist eingerichtet. Hier kannst du noch „Mit Google anmelden“ freischalten.');
            weiterleiten('/einstellungen');
        }
    }
    ansicht('einrichtung', ['titel' => 'Einrichtung', 'fehler' => $fehler, 'ordner' => privat_pfad()], true);
}

function passwort_problem(string $passwort, string $wiederholung): string
{
    if (mb_strlen($passwort) < 12) {
        return 'Das Passwort braucht mindestens 12 Zeichen.';
    }
    if ($passwort !== $wiederholung) {
        return 'Die beiden Passwörter stimmen nicht überein.';
    }
    return '';
}

function seite_einstellungen(): void
{
    $fehler = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_pruefen();
        if (post('aktion') === 'passwort') {
            $passwort = (string) ($_POST['passwort'] ?? '');
            if (!password_verify((string) ($_POST['alt'] ?? ''), konfig()['passwort_hash'])) {
                $fehler = 'Das bisherige Passwort stimmt nicht.';
            } elseif (($f = passwort_problem($passwort, (string) ($_POST['passwort2'] ?? ''))) !== '') {
                $fehler = $f;
            } else {
                konfig_speichern(['passwort_hash' => password_hash($passwort, PASSWORD_DEFAULT)]);
                hinweis('Das Passwort ist geändert.');
                weiterleiten('/einstellungen');
            }
        } elseif (post('aktion') === 'google') {
            $email = strtolower(post('erlaubte_email'));
            $id = post('google_client_id');
            $secret = post('google_client_secret');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $fehler = 'Bitte eine gültige E-Mail-Adresse eintragen.';
            } elseif ($id !== '' && !str_ends_with($id, '.apps.googleusercontent.com')) {
                $fehler = 'Die Client-ID endet normalerweise auf .apps.googleusercontent.com.';
            } else {
                $neu = ['erlaubte_email' => $email, 'google_client_id' => $id];
                // Leeres Secret-Feld heißt: bisheriges Secret behalten.
                if ($secret !== '' || $id === '') {
                    $neu['google_client_secret'] = $id === '' ? '' : $secret;
                }
                konfig_speichern($neu);
                hinweis(google_aktiv() ? 'Google-Anmeldung ist aktiv.' : 'Google-Einstellungen gespeichert.');
                weiterleiten('/einstellungen');
            }
        }
    }
    $k = konfig();
    ansicht('einstellungen', [
        'titel' => 'Einstellungen',
        'aktiv' => 'einstellungen',
        'fehler' => $fehler,
        'email' => $k['erlaubte_email'],
        'client_id' => $k['google_client_id'],
        'secret_gesetzt' => $k['google_client_secret'] !== '',
        'redirect_uri' => google_redirect_uri(),
        'ursprung' => basis_url(),
        'ordner' => privat_pfad(),
    ]);
}
