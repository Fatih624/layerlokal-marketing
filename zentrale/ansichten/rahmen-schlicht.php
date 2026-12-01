<?php /** Rahmen ohne Navigation: Anmeldung, Einrichtung, Fehler vor der Anmeldung. */ ?><!doctype html>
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
<body class="schlicht">
<main class="schlicht__karte">
  <div class="marke marke--gross">
    <img src="/zentrale/assets/bildmarke.svg" alt="" width="48" height="48">
    <span><span class="marke__layer">Layer</span><span class="marke__lokal">Lokal</span><small>Marketing</small></span>
  </div>
  <?= $inhalt ?>
</main>
<img class="welle" src="/zentrale/assets/welle-band.svg" alt="">
</body>
</html>
