<?php
/** Rahmen für angemeldete Seiten: Kopf, Navigation, Hinweis, Inhalt. */
$navigation = [
    'uebersicht' => ['/', 'Übersicht'],
    'marke' => ['/marke', 'Marke und Logos'],
    'vertrieb' => ['/vertrieb', 'Kataloge und Folien'],
    'pino' => ['/pino', 'Pino und Serie'],
    'videos' => ['/videos', 'Erklärvideos'],
    'moodboard' => ['/moodboard', 'Moodboard'],
    'social' => ['/social', 'Social Media'],
    'webseite' => ['/webseite', 'Webseite & Traffic'],
    'ausgaben' => ['/ausgaben', 'Ausgaben'],
    'dateien' => ['/dateien', 'Alle Dateien'],
];
$meldung = hinweis_abholen();
?><!doctype html>
<html lang="de" data-theme="hell">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($titel) ?> · LayerLokal Marketing</title>
<link rel="icon" href="/zentrale/assets/bildmarke.svg" type="image/svg+xml">
<link rel="stylesheet" href="/zentrale/assets/zentrale.css?v=<?= asset_version('zentrale.css') ?>">
<script src="/zentrale/assets/zentrale.js?v=<?= asset_version('zentrale.js') ?>" defer></script>
</head>
<body>
<a class="sprungmarke" href="#inhalt">Zum Inhalt</a>
<div class="seite">
  <aside class="seitenleiste">
    <a class="marke" href="/">
      <img src="/zentrale/assets/bildmarke.svg" alt="" width="36" height="36">
      <span><span class="marke__layer">Layer</span><span class="marke__lokal">Lokal</span><small>Marketing</small></span>
    </a>
    <button class="menue-knopf" type="button" aria-expanded="false" aria-controls="hauptnavigation">Menü</button>
    <nav id="hauptnavigation" class="navigation" aria-label="Bereiche">
      <?php foreach ($navigation as $schluessel => [$ziel, $name]): ?>
        <a href="<?= e($ziel) ?>"<?= $aktiv === $schluessel ? ' aria-current="page"' : '' ?>><?= e($name) ?></a>
      <?php endforeach; ?>
      <div class="navigation__unten">
        <a href="/einstellungen"<?= $aktiv === 'einstellungen' ? ' aria-current="page"' : '' ?>>Einstellungen</a>
        <button type="button" class="link-knopf" data-thema-wechsel>Dunkles Design</button>
        <form method="post" action="/abmelden"><?= csrf_feld() ?><button class="link-knopf" type="submit">Abmelden</button></form>
      </div>
    </nav>
  </aside>
  <main id="inhalt" class="inhalt">
    <?php if ($meldung): ?>
      <p class="meldung meldung--<?= e($meldung['art']) ?>" role="status"><?= e($meldung['text']) ?></p>
    <?php endif; ?>
    <?= $inhalt ?>
  </main>
</div>
</body>
</html>
