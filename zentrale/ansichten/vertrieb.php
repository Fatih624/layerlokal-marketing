<?php
/** @var array $material */
$katalogDateien = [
    'kunden' => 'LayerLokal-Katalog-Kunden.pdf',
    'anbieter' => 'LayerLokal-Katalog-Druckanbieter.pdf',
];
$katalogPfad = static fn (string $kennung): string => privat_pfad() . '/kataloge/' . $katalogDateien[$kennung];
$katalogLink = static fn (string $kennung): string => '/vertrieb/' . $kennung . '/katalog?download=pdf';
if ($format === 'katalog' && isset($katalogDateien[$zielgruppe]) && get('download') === 'pdf'
    && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    // Dieser View wird erst nach dem Auth-Check im Marketing-Router gerendert.
    $datei = $katalogPfad($zielgruppe);
    if (!is_file($datei) || !is_readable($datei) || ($groesse = filesize($datei)) === false || $groesse < 1) {
        fehlerseite(404, 'Das Katalog-PDF ist momentan nicht verfügbar.');
    }
    ob_end_clean();
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $katalogDateien[$zielgruppe] . '"');
    header('Cache-Control: no-store, private');
    header('Content-Length: ' . $groesse);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        readfile($datei);
    }
    exit;
}
?>
<link rel="stylesheet" href="/zentrale/assets/vertrieb.css?v=<?= (int) filemtime(__DIR__ . '/../assets/vertrieb.css') ?>">
<header class="kopf vertrieb-kopf">
  <span class="abzeichen">Vorlagen · intern</span>
  <h1 class="titel-1"><?= e($titel) ?></h1>
  <?php if ($zielgruppe === ''): ?>
    <p class="gedaempft">Kurzunterlagen für zwei Zielgruppen. Vor dem Teilen bitte einmal gegenlesen.</p>
  <?php else: ?>
    <p class="gedaempft"><?= e($material[$zielgruppe]['intro']) ?></p>
    <div class="aktionen vertrieb-aktionen">
      <a class="knopf" href="/vertrieb">Zurück zu allen Unterlagen</a>
      <?php if ($format === 'katalog' && isset($katalogDateien[$zielgruppe]) && is_readable($katalogPfad($zielgruppe))): ?>
        <a class="knopf knopf--haupt" href="<?= e($katalogLink($zielgruppe)) ?>">Katalog als PDF herunterladen</a>
      <?php else: ?>
        <span class="hinweis">Im Browser drucken oder als PDF speichern: Strg + P.</span>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</header>
<?php if ($zielgruppe === ''): ?>
  <div class="vertrieb-raster">
    <?php foreach ($material as $kennung => $gruppe): ?>
      <section class="karte">
        <h2 class="titel-2"><?= e($gruppe['name']) ?></h2>
        <p><?= e($gruppe['intro']) ?></p>
        <div class="aktionen">
          <?php if (isset($katalogDateien[$kennung]) && is_readable($katalogPfad($kennung))): ?>
            <a class="knopf knopf--haupt" href="<?= e($katalogLink($kennung)) ?>">Katalog als PDF</a>
          <?php endif; ?>
          <a class="knopf" href="/vertrieb/<?= e($kennung) ?>/katalog">Katalog ansehen</a>
          <a class="knopf" href="/vertrieb/<?= e($kennung) ?>/folien">Folien öffnen</a>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="vertrieb-material <?= $format === 'folien' ? 'vertrieb-folien' : '' ?>">
    <?php $nr = 0; foreach ($material[$zielgruppe][$format] as $headline => $inhalt): ?>
      <article class="karte vertrieb-blatt">
        <?php if ($format === 'folien'): ?><span class="hinweis">Folie <?= ++$nr ?></span><?php endif; ?>
        <h2 class="titel-2"><?= e($headline) ?></h2>
        <p><?= e($inhalt) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
