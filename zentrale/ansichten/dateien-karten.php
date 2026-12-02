<?php
/**
 * Dateikarten mit Typ-Filter und Ampel. Erwartet $karten (aus karten()) und optional $zurueck (Rückweg).
 * Grün steht vorne in voller Farbe, Gelb leicht blass, Rot ausgegraut hinten.
 * Archivierte Karten erscheinen nicht, nur ein Hinweis mit Link ins Archiv ($archivAnker: Sprungmarke dort).
 * Mit $archivModus = true (Archivseite) zeigt das Menü „Zurückholen“ statt „Archivieren“.
 */
$zurueck = $zurueck ?? ($_SERVER['REQUEST_URI'] ?? '/pino');
$archivModus = $archivModus ?? false;
$imArchiv = $archivModus ? [] : array_values(array_filter($karten, static fn ($k) => $k['archiviert'] !== null));
if (!$archivModus) {
    $karten = array_values(array_filter($karten, static fn ($k) => $k['archiviert'] === null));
}
$typen = array_values(array_unique(array_column($karten, 'typ')));
$rote = array_values(array_filter($karten, static fn ($k) => $k['ampel'] === 'rot'));
$hatRot = $rote !== [];
$archivForm = static function (array $pfade, string $aktion, string $text, string $klasse, string $extra = '') use ($zurueck): string {
    $felder = '';
    foreach ($pfade as $p) {
        $felder .= '<input type="hidden" name="pfad[]" value="' . e($p) . '">';
    }
    return '<form method="post" action="/archiv" class="inline-form"' . $extra . '>' . csrf_feld() . $felder
        . '<input type="hidden" name="aktion" value="' . e($aktion) . '"><input type="hidden" name="zurueck" value="' . e($zurueck) . '">'
        . '<button type="submit" class="' . e($klasse) . '">' . e($text) . '</button></form>';
};
?>
<?php if ($karten && (count($typen) > 1 || !$archivModus || $hatRot)): ?>
  <div class="karten-filter" data-karten-filter>
    <?php if (count($typen) > 1): ?>
      <button type="button" class="chip" data-filter-typ="" aria-pressed="true">Alle <span class="chip__zahl"><?= count($karten) ?></span></button>
      <?php foreach (DATEI_TYPEN as $typ => $name): if (!in_array($typ, $typen, true)) { continue; } ?>
        <button type="button" class="chip" data-filter-typ="<?= e($typ) ?>" aria-pressed="false"><?= e($name) ?> <span class="chip__zahl"><?= count(array_filter($karten, static fn ($k) => $k['typ'] === $typ)) ?></span></button>
      <?php endforeach; ?>
    <?php endif; ?>
    <label class="haken karten-filter__rot" data-nur-mit-rot<?= $hatRot ? '' : ' hidden' ?>><input type="checkbox" data-rot-ausblenden> Rote ausblenden</label>
    <?php if (!$archivModus): ?>
      <span data-nur-mit-rot<?= $hatRot ? '' : ' hidden' ?>><?= $archivForm(array_column($rote, 'pfad'), 'archivieren', 'Rote archivieren', 'link-knopf', ' data-rote-archivieren') ?></span>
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
              <a href="<?= e($k['laden']) ?>" download>Herunterladen <span class="hinweis">(Original, <?= e($k['endung']) ?>)</span></a>
              <?php if ($archivModus): ?>
                <?= $archivForm([$k['pfad']], 'zurueckholen', 'Zurückholen', 'link-knopf') ?>
              <?php else: ?>
                <?= $archivForm([$k['pfad']], 'archivieren', 'Archivieren', 'link-knopf') ?>
              <?php endif; ?>
              <?php if ($k['upload_id'] !== null): ?>
                <a href="/eintrag/figurdateien/<?= (int) $k['upload_id'] ?>">Bearbeiten</a>
                <?= loesch_knopf('figurdateien', (int) $k['upload_id'], 'Datei') ?>
              <?php endif; ?>
            </div>
          </details>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php if ($imArchiv): ?>
  <p class="archiv-hinweis"><a href="/archiv<?= isset($archivAnker) ? '#archiv-' . e($archivAnker) : '' ?>"><?= count($imArchiv) ?> im Archiv</a></p>
<?php endif; ?>
