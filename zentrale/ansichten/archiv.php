<header class="kopf">
  <h1 class="titel-1">Pino und Serie</h1>
  <?php $reiter = 'archiv'; include __DIR__ . '/pino-reiter.php'; ?>
  <p>Hier liegt, was gerade nicht gebraucht wird. Nichts ist gelöscht: Über ⋯ → <strong>Zurückholen</strong> steht die Datei wieder an ihrem alten Platz, mit ihrer Ampel.</p>
  <?php if (count($gruppen) > 1): ?>
    <nav class="sprungliste" aria-label="Herkunft">
      <?php foreach ($gruppen as $g): ?><a href="#<?= e($g['anker']) ?>"><?= e($g['herkunft']) ?> <span class="chip__zahl"><?= count($g['karten']) ?></span></a><?php endforeach; ?>
    </nav>
  <?php endif; ?>
</header>

<?php if (!$gruppen): ?>
  <p class="leer">Das Archiv ist leer. Dateien, die du nicht brauchst, legst du an jeder Datei über ⋯ → „Archivieren“ hierher.</p>
<?php endif; ?>

<?php foreach ($gruppen as $g): ?>
<section class="abschnitt" id="<?= e($g['anker']) ?>">
  <div class="abschnitt__kopf">
    <h2 class="titel-2"><?= e($g['herkunft']) ?></h2>
    <?php if ($g['link'] !== ''): ?><a href="<?= e($g['link']) ?>">Zum Bereich</a><?php endif; ?>
    <form method="post" action="/archiv" class="inline-form">
      <?= csrf_feld() ?>
      <?php foreach ($g['karten'] as $k): ?><input type="hidden" name="pfad[]" value="<?= e($k['pfad']) ?>"><?php endforeach; ?>
      <input type="hidden" name="aktion" value="zurueckholen">
      <input type="hidden" name="zurueck" value="/archiv">
      <button type="submit" class="link-knopf">Alle zurückholen</button>
    </form>
  </div>
  <?php $karten = $g['karten']; $zurueck = '/archiv#' . $g['anker']; $archivModus = true; include __DIR__ . '/dateien-karten.php'; $archivModus = false; ?>
</section>
<?php endforeach; ?>
