<?php
/**
 * Dateikarten mit Typ-Filter und Ampel. Erwartet $karten (aus karten()) und optional $zurueck (Rückweg ohne JavaScript).
 * Grün steht vorne in voller Farbe, Gelb leicht blass, Rot ausgegraut ganz hinten.
 */
$zurueck = $zurueck ?? ($_SERVER['REQUEST_URI'] ?? '/pino');
$typen = array_values(array_unique(array_column($karten, 'typ')));
$hatRot = in_array('rot', array_column($karten, 'ampel'), true);
?>
<?php if (count($typen) > 1 || $hatRot): ?>
  <div class="karten-filter" data-karten-filter>
    <?php if (count($typen) > 1): ?>
      <button type="button" class="chip" data-filter-typ="" aria-pressed="true">Alle <span class="chip__zahl"><?= count($karten) ?></span></button>
      <?php foreach (DATEI_TYPEN as $typ => $name): if (!in_array($typ, $typen, true)) { continue; } ?>
        <button type="button" class="chip" data-filter-typ="<?= e($typ) ?>" aria-pressed="false"><?= e($name) ?> <span class="chip__zahl"><?= count(array_filter($karten, static fn ($k) => $k['typ'] === $typ)) ?></span></button>
      <?php endforeach; ?>
    <?php endif; ?>
    <?php if ($hatRot): ?>
      <label class="haken karten-filter__rot"><input type="checkbox" data-rot-ausblenden> Rote ausblenden</label>
    <?php endif; ?>
  </div>
<?php endif; ?>
<div class="karten" data-karten>
  <?php foreach ($karten as $k): ?>
    <article class="datei-karte datei-karte--<?= e($k['ampel']) ?>" data-typ="<?= e($k['typ']) ?>" data-ampel="<?= e($k['ampel']) ?>" data-pos="<?= (int) $k['pos'] ?>">
      <div class="datei-karte__medium">
        <?php if ($k['typ'] === 'bild'): ?>
          <a href="<?= e(datei_url($k['pfad'])) ?>"><img src="<?= e(vorschau_url($k['pfad'])) ?>" alt="<?= e($k['titel']) ?>" loading="lazy"></a>
        <?php elseif ($k['typ'] === 'video'): ?>
          <video src="<?= e(datei_url($k['pfad'])) ?>" preload="metadata" controls muted playsinline></video>
        <?php else: ?>
          <a class="datei-karte__symbol" href="<?= e(datei_url($k['pfad'])) ?>"><span><?= e($k['endung']) ?></span></a>
        <?php endif; ?>
      </div>
      <div class="datei-karte__text">
        <strong title="<?= e($k['name']) ?>"><?= e($k['titel']) ?></strong>
        <span class="datei-karte__meta">
          <span class="typ typ--<?= e($k['typ']) ?>"><?= e(DATEI_TYPEN[$k['typ']]) ?></span>
          <span class="hinweis"><?= e($k['endung']) ?> · <?= e(groesse_de($k['groesse'])) ?></span>
          <a class="hinweis" href="<?= e(datei_url($k['pfad'], true)) ?>">Laden</a>
        </span>
        <form class="ampel" method="post" action="/ampel" data-ampel-form>
          <?= csrf_feld() ?>
          <input type="hidden" name="pfad" value="<?= e($k['pfad']) ?>">
          <input type="hidden" name="zurueck" value="<?= e($zurueck) ?>">
          <?php foreach (['gruen', 'gelb', 'rot'] as $w): ?>
            <button type="submit" name="wert" value="<?= $w ?>" class="ampel__knopf ampel__knopf--<?= $w ?>" aria-pressed="<?= $k['ampel'] === $w ? 'true' : 'false' ?>" title="<?= e(AMPEL[$w][0] . ': ' . AMPEL[$w][1]) ?>" aria-label="<?= e(AMPEL[$w][0] . ': ' . AMPEL[$w][1]) ?>"></button>
          <?php endforeach; ?>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
</div>
