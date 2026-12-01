<header class="kopf">
  <p><a href="<?= e($sammlung['zurueck']) ?>">← Zurück</a></p>
  <h1 class="titel-1"><?= e($titel) ?></h1>
</header>
<?php if ($fehler): ?><p class="meldung meldung--fehler" role="alert">Bitte prüfe die markierten Felder.</p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="karte stapel formular" novalidate>
  <?= csrf_feld() ?>
  <?php foreach ($sammlung['felder'] as $feld => $def):
      $wert = $werte[$feld] ?? '';
      if ($def['typ'] === 'versteckt') { echo '<input type="hidden" name="' . e($feld) . '" value="' . e($wert) . '">'; continue; }
      $fehlerText = $fehler[$feld] ?? '';
      $attr = 'name="' . e($feld) . '" id="feld-' . e($feld) . '"' . (!empty($def['pflicht']) && $def['typ'] !== 'datei' ? ' required' : '') . ($fehlerText ? ' aria-invalid="true" aria-describedby="fehler-' . e($feld) . '"' : '');
  ?>
    <div class="feld<?= $fehlerText ? ' feld--fehler' : '' ?>">
      <label class="label" for="feld-<?= e($feld) ?>"><?= e($def['label']) ?><?= empty($def['pflicht']) ? ' <span class="hinweis">(optional)</span>' : '' ?></label>
      <?php switch ($def['typ']):
          case 'langtext': ?>
            <textarea <?= $attr ?> rows="4"><?= e($wert) ?></textarea>
          <?php break; case 'auswahl': ?>
            <select <?= $attr ?>>
              <?php $opts = optionen($def); if ($wert !== '' && !array_key_exists($wert, $opts)) { $opts = [$wert => $wert] + $opts; } ?>
              <?php foreach ($opts as $o => $anzeige): ?><option value="<?= e((string) $o) ?>"<?= (string) $o === $wert ? ' selected' : '' ?>><?= e($anzeige === '' ? '–' : (string) $anzeige) ?></option><?php endforeach; ?>
            </select>
          <?php break; case 'datum': ?>
            <input type="date" <?= $attr ?> value="<?= e($wert) ?>">
          <?php break; case 'geld': ?>
            <input inputmode="decimal" <?= $attr ?> value="<?= e($wert) ?>" placeholder="0,00" autocomplete="off">
          <?php break; case 'url': ?>
            <input type="url" <?= $attr ?> value="<?= e($wert) ?>" placeholder="https://">
          <?php break; case 'zahl': ?>
            <input type="number" <?= $attr ?> value="<?= e($wert) ?>">
          <?php break; case 'datei': ?>
            <?php if (!empty($eintrag[$feld])): ?>
              <div class="datei-vorschau">
                <?php if (str_starts_with(mime_typ($eintrag[$feld]), 'image/')): ?>
                  <img src="/upload/<?= e($sammlung['name']) ?>/<?= (int) $id ?>/<?= e($feld) ?>" alt="">
                <?php else: ?>
                  <a href="/upload/<?= e($sammlung['name']) ?>/<?= (int) $id ?>/<?= e($feld) ?>">Gespeicherte Datei öffnen</a>
                <?php endif; ?>
                <label class="haken"><input type="checkbox" name="<?= e($feld) ?>_entfernen" value="1"> Datei entfernen</label>
              </div>
            <?php endif; ?>
            <input type="file" <?= $attr ?> accept="<?= e(implode(',', array_keys($def['typen']))) ?>">
          <?php break; default: ?>
            <input type="text" <?= $attr ?> value="<?= e($wert) ?>">
      <?php endswitch; ?>
      <?php if (!empty($def['hilfe'])): ?><span class="hinweis"><?= e($def['hilfe']) ?></span><?php endif; ?>
      <?php if ($fehlerText): ?><span class="fehler-text" id="fehler-<?= e($feld) ?>"><?= e($fehlerText) ?></span><?php endif; ?>
    </div>
  <?php endforeach; ?>
  <div class="aktionen">
    <button class="knopf knopf--haupt" type="submit">Speichern</button>
    <a class="knopf" href="<?= e($sammlung['zurueck']) ?>">Abbrechen</a>
  </div>
</form>
<?php if ($id !== null): ?>
  <div class="unter-formular"><?= loesch_knopf($sammlung['name'], $id, $sammlung['einzahl']) ?></div>
<?php endif; ?>
