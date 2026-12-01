<?php
/**
 * Dateikarten mit Typ-Filter und Ampel. Erwartet $karten (aus karten()) und optional $zurueck (Rückweg).
 * Grün steht vorne in voller Farbe, Gelb leicht blass, Rot ausgegraut hinten. Ausgeblendete stehen eingeklappt darunter.
 */
$zurueck = $zurueck ?? ($_SERVER['REQUEST_URI'] ?? '/pino');
$weg = array_values(array_filter($karten, static fn ($k) => $k['ampel'] === 'weg'));
$karten = array_values(array_filter($karten, static fn ($k) => $k['ampel'] !== 'weg'));
$typen = array_values(array_unique(array_column($karten, 'typ')));
$hatRot = in_array('rot', array_column($karten, 'ampel'), true);
$ampelForm = static function (array $k, string $wert, string $text, string $klasse) use ($zurueck): string {
    return '<form method="post" action="/ampel" class="inline-form">' . csrf_feld()
        . '<input type="hidden" name="pfad" value="' . e($k['pfad']) . '"><input type="hidden" name="zurueck" value="' . e($zurueck) . '">'
        . '<button type="submit" name="wert" value="' . e($wert) . '" class="' . e($klasse) . '">' . e($text) . '</button></form>';
};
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
<?php if ($karten): ?>
<div class="karten" data-karten>
  <?php foreach ($karten as $k): ?>
    <article class="datei-karte datei-karte--<?= e($k['ampel']) ?>" data-typ="<?= e($k['typ']) ?>" data-ampel="<?= e($k['ampel']) ?>" data-pos="<?= (int) $k['pos'] ?>">
      <div class="datei-karte__medium">
        <?php if ($k['typ'] === 'bild'): ?>
          <a href="<?= e($k['url']) ?>"><img src="<?= e($k['vorschau']) ?>" alt="<?= e($k['titel']) ?>" loading="lazy"></a>
        <?php elseif ($k['typ'] === 'video'): ?>
          <video src="<?= e($k['url']) ?>" preload="metadata" controls muted playsinline></video>
        <?php else: ?>
          <a class="datei-karte__symbol" href="<?= e($k['url']) ?>"><span><?= e($k['endung']) ?></span></a>
        <?php endif; ?>
      </div>
      <div class="datei-karte__text">
        <strong title="<?= e($k['name']) ?>"><?= e($k['titel']) ?></strong>
        <span class="datei-karte__meta">
          <span class="typ typ--<?= e($k['typ']) ?>"><?= e(DATEI_TYPEN[$k['typ']]) ?></span>
          <span class="hinweis"><?= e($k['endung']) ?> · <?= e(groesse_de($k['groesse'])) ?></span>
        </span>
        <div class="datei-karte__fuss">
          <form class="ampel" method="post" action="/ampel" data-ampel-form>
            <?= csrf_feld() ?>
            <input type="hidden" name="pfad" value="<?= e($k['pfad']) ?>">
            <input type="hidden" name="zurueck" value="<?= e($zurueck) ?>">
            <?php foreach (['gruen', 'gelb', 'rot'] as $w): ?>
              <button type="submit" name="wert" value="<?= $w ?>" class="ampel__knopf ampel__knopf--<?= $w ?>" aria-pressed="<?= $k['ampel'] === $w ? 'true' : 'false' ?>" title="<?= e(AMPEL[$w][0] . ': ' . AMPEL[$w][1]) ?>" aria-label="<?= e(AMPEL[$w][0] . ': ' . AMPEL[$w][1]) ?>"></button>
            <?php endforeach; ?>
          </form>
          <details class="karten-menue">
            <summary aria-label="Mehr">⋯</summary>
            <div class="karten-menue__liste">
              <a href="<?= e($k['laden']) ?>">Herunterladen</a>
              <?php if ($k['upload_id'] !== null): ?>
                <a href="/eintrag/figurdateien/<?= (int) $k['upload_id'] ?>">Bearbeiten</a>
                <?= loesch_knopf('figurdateien', (int) $k['upload_id'], 'Datei') ?>
              <?php else: ?>
                <?= $ampelForm($k, 'weg', 'Aus der Zentrale entfernen', 'link-knopf link-knopf--gefahr') ?>
              <?php endif; ?>
            </div>
          </details>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php if ($weg): ?>
  <details class="entfernt">
    <summary><?= count($weg) ?> entfernt</summary>
    <ul class="entfernt__liste">
      <?php foreach ($weg as $k): ?>
        <li><a href="<?= e($k['url']) ?>"><?= e($k['titel']) ?></a> <span class="hinweis"><?= e($k['endung']) ?></span> <?= $ampelForm($k, 'offen', 'Zurückholen', 'link-knopf') ?></li>
      <?php endforeach; ?>
    </ul>
  </details>
<?php endif; ?>
