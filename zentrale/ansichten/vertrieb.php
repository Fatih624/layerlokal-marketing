<?php
/** @var array $material */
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
      <span class="hinweis">Im Browser drucken oder als PDF speichern: Strg + P.</span>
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
          <a class="knopf knopf--haupt" href="/vertrieb/<?= e($kennung) ?>/katalog">Katalog öffnen</a>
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
