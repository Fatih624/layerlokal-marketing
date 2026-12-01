<header class="kopf">
  <h1 class="titel-1">Moodboard</h1>
  <p>Inspirationen aus dem Internet: Bild speichern, hier hochladen und kurz notieren, was euch daran gefällt.</p>
  <div class="aktionen"><a class="knopf knopf--haupt" href="/eintrag/moodboard/neu<?= $bereich !== '' ? '?bereich=' . e(rawurlencode($bereich)) : '' ?>">Inspiration hinzufügen</a></div>
  <nav class="filter" aria-label="Bereiche">
    <a href="/moodboard"<?= $bereich === '' ? ' aria-current="true"' : '' ?>>Alle</a>
    <?php foreach (MOODBOARD_BEREICHE as $schluessel => $name): ?>
      <a href="/moodboard?bereich=<?= e($schluessel) ?>"<?= $bereich === $schluessel ? ' aria-current="true"' : '' ?>><?= e($name) ?></a>
    <?php endforeach; ?>
  </nav>
</header>
<?php if (!$eintraege): ?>
  <p class="leer">Hier ist noch nichts. Leg das erste Bild an.</p>
<?php endif; ?>
<div class="moodboard">
  <?php foreach ($eintraege as $m): ?>
    <figure class="moodboard__eintrag">
      <?php if ($m['bild'] !== ''): ?>
        <a href="/upload/moodboard/<?= (int) $m['id'] ?>/bild"><img src="/upload/moodboard/<?= (int) $m['id'] ?>/bild" alt="<?= e($m['titel']) ?>" loading="lazy"></a>
      <?php else: ?>
        <a class="moodboard__link" href="<?= e($m['quelle']) ?>" target="_blank" rel="noopener"><?= e(parse_url($m['quelle'], PHP_URL_HOST) ?: 'Link') ?></a>
      <?php endif; ?>
      <figcaption>
        <span class="abzeichen"><?= e(MOODBOARD_BEREICHE[$m['bereich']] ?? $m['bereich']) ?></span>
        <?php if ($m['titel'] !== ''): ?><strong><?= e($m['titel']) ?></strong><?php endif; ?>
        <?php if ($m['notiz'] !== ''): ?><span><?= nl2br(e($m['notiz'])) ?></span><?php endif; ?>
        <span class="aktionen aktionen--klein">
          <?php if ($m['quelle'] !== '' && $m['bild'] !== ''): ?><a href="<?= e($m['quelle']) ?>" target="_blank" rel="noopener">Quelle</a><?php endif; ?>
          <a href="/eintrag/moodboard/<?= (int) $m['id'] ?>">Bearbeiten</a>
          <?= loesch_knopf('moodboard', (int) $m['id'], 'Bild') ?>
        </span>
      </figcaption>
    </figure>
  <?php endforeach; ?>
</div>
