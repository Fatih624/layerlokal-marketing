<?php
// Nur für die lokale Vorschau mit `php -S`: ahmt die .htaccess nach.
$pfad = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (preg_match('#^/zentrale/assets/[A-Za-z0-9._-]+$#', $pfad) && is_file(dirname(__DIR__) . $pfad)) {
    return false;
}
require __DIR__ . '/index.php';
