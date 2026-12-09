<header class="kopf">
  <h1 class="titel-1">Pino und Serie</h1>
  <?php $reiter = 'stil'; include __DIR__ . '/pino-reiter.php'; ?>
  <p>Art Direction für „Pinos Nachbarschaft“. Ein taktiler 2.5D-Abenteuer-Stil: handgemachte 3D-Miniaturwelten, warmes Kinolicht und gezeichnete 2D-Mimik. Merkwort <strong>FLOW</strong>.</p>
  <div class="aktionen">
    <a class="knopf knopf--haupt" href="/moodboard">Zum Moodboard</a>
    <a href="<?= e(datei_url(STIL_DATEI, true)) ?>">Als Text herunterladen</a>
    <a href="/dateien?pfad=<?= e(rawurlencode(STIL_DATEI)) ?>">In den Dateien</a>
  </div>
</header>

<section class="flow" aria-label="FLOW-Formel">
  <?php foreach (FLOW as $buchstabe => $f): ?>
    <a class="flow__karte" href="/moodboard?bereich=<?= e($f['bereiche'][0]) ?>">
      <span class="flow__buchstabe"><?= e($buchstabe) ?></span>
      <strong><?= e($f['name']) ?></strong>
      <span class="gedaempft"><?= e($f['frage']) ?></span>
      <span><?= e($f['pino']) ?></span>
    </a>
  <?php endforeach; ?>
</section>

<?php if ($farben): ?>
<section class="karte">
  <div class="karte__kopf"><h2 class="titel-3">Farben der Serie</h2><span class="hinweis">Code anklicken zum Kopieren</span></div>
  <div class="farben">
    <?php foreach ($farben as $f): ?>
      <div class="farbe">
        <span class="farbe__feld" data-farbe="<?= e($f['code']) ?>"></span>
        <strong><?= e($f['name']) ?></strong>
        <button type="button" class="link-knopf" data-kopieren="<?= e($f['code']) ?>"><?= e($f['code']) ?></button>
        <span class="hinweis"><?= e($f['wofuer']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($referenzen): ?>
<section class="abschnitt">
  <h2 class="titel-2">Referenzbilder</h2>
  <div class="galerie">
    <?php foreach ($referenzen as $r): ?>
      <figure>
        <a href="<?= e(datei_url($r['pfad'])) ?>"><img src="<?= e(vorschau_url($r['pfad'])) ?>" alt="<?= e($r['text']) ?>" loading="lazy"></a>
        <figcaption><?= e($r['text']) ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($html !== ''): ?>
  <article class="karte markdown markdown--kopierbar"><?= $html ?></article>
<?php else: ?>
  <p class="leer">Die Datei <?= e(STIL_DATEI) ?> fehlt im Repo.</p>
<?php endif; ?>
