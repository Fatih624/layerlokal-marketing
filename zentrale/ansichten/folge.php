<header class="kopf">
  <p><a href="/pino#folgen">← Pino und Serie</a></p>
  <h1 class="titel-1">Folge <?= (int) $folge['nr'] ?> · <?= e($folge['titel']) ?></h1>
  <p><?= e($folge['text']) ?></p>
  <nav class="sprungliste" aria-label="Abschnitte">
    <a href="#moodboard">Moodboard</a>
    <a href="#zeichnen">Zeichnen</a>
    <a href="#storyboard">Storyboard</a>
    <?php if ($drehbuch !== ''): ?><a href="#drehbuch">Drehbuch</a><?php endif; ?>
    <a href="#unterlagen">Unterlagen</a>
  </nav>
</header>

<section class="abschnitt" id="moodboard">
  <div class="abschnitt__kopf">
    <h2 class="titel-2">Moodboard der Folge</h2>
    <a href="/eintrag/folgenboard/neu?folge=<?= (int) $folge['nr'] ?>&amp;art=Bild">Bild hinzufügen</a>
  </div>
  <p class="gedaempft">Bilder, eigene Zeichnungen und Notizen nur für diese Folge. Allgemeine Inspirationen stehen im <a href="/moodboard">Moodboard</a>.</p>
  <form method="post" action="/eintrag/folgenboard/neu" class="karte notiz-schnell">
    <?= csrf_feld() ?>
    <input type="hidden" name="folge" value="<?= (int) $folge['nr'] ?>">
    <input type="hidden" name="art" value="Notiz">
    <label class="label" for="notiz-titel">Neue Notiz</label>
    <input type="text" id="notiz-titel" name="titel" placeholder="Überschrift (optional)">
    <textarea name="notiz" rows="3" placeholder="Idee, Frage, Witz, Kameraeinfall …" aria-label="Notiz"></textarea>
    <div class="aktionen"><button class="knopf knopf--haupt knopf--klein" type="submit">Notiz anheften</button></div>
  </form>
  <?php if (!$board): ?><p class="leer">Noch leer. Lade ein Bild hoch, zeichne etwas oder hefte eine Notiz an.</p><?php endif; ?>
  <div class="moodboard">
    <?php foreach ($board as $m): ?>
      <figure class="moodboard__eintrag<?= $m['bild'] === '' ? ' moodboard__eintrag--notiz' : '' ?>">
        <?php if ($m['bild'] !== ''): ?>
          <a href="/upload/folgenboard/<?= (int) $m['id'] ?>/bild"><img src="/upload/folgenboard/<?= (int) $m['id'] ?>/bild" alt="<?= e($m['titel'] ?: $m['art']) ?>" loading="lazy"></a>
        <?php endif; ?>
        <figcaption>
          <span class="abzeichen"><?= e($m['art']) ?></span>
          <?php if ($m['titel'] !== ''): ?><strong><?= e($m['titel']) ?></strong><?php endif; ?>
          <?php if ($m['notiz'] !== ''): ?><span><?= nl2br(e($m['notiz'])) ?></span><?php endif; ?>
          <span class="aktionen aktionen--klein">
            <?php if ($m['quelle'] !== ''): ?><a href="<?= e($m['quelle']) ?>" target="_blank" rel="noopener">Quelle</a><?php endif; ?>
            <?php if ($m['bild'] !== ''): ?><a href="/folge/<?= (int) $folge['nr'] ?>?zeichnen=folgenboard-<?= (int) $m['id'] ?>#zeichnen">Darauf zeichnen</a><?php endif; ?>
            <a href="/eintrag/folgenboard/<?= (int) $m['id'] ?>">Bearbeiten</a>
            <?= loesch_knopf('folgenboard', (int) $m['id'], $m['art']) ?>
          </span>
        </figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
</section>

<section class="abschnitt" id="zeichnen">
  <h2 class="titel-2">Zeichnen</h2>
  <p class="gedaempft">Mit Maus, Finger oder Stift (Druckstärke wird erkannt). Format 16:9 wie das Video. Speichern ins Moodboard oder direkt als neues Storyboard-Bild.</p>
  <div class="karte zeichnen" data-zeichnen<?= $vorlage ? ' data-vorlage="' . e($vorlage['url']) . '"' : '' ?>>
    <div class="zeichnen__leiste" role="toolbar" aria-label="Werkzeuge">
      <div class="zeichnen__gruppe" role="group" aria-label="Farbe">
        <?php foreach (['#2B211B' => 'Tinte', '#B5502F' => 'Terrakotta', '#FF8A55' => 'Helles Orange', '#C98A16' => 'Senf', '#3F6B4A' => 'Salbei', '#3C6872' => 'Petrol', '#8F7B6B' => 'Grau', '#FBF6EF' => 'Creme'] as $code => $name): ?>
          <button type="button" class="farbknopf" data-stift-farbe="<?= e($code) ?>" data-farbe="<?= e($code) ?>" title="<?= e($name) ?>" aria-label="<?= e($name) ?>" aria-pressed="<?= $code === '#2B211B' ? 'true' : 'false' ?>"></button>
        <?php endforeach; ?>
      </div>
      <div class="zeichnen__gruppe" role="group" aria-label="Werkzeug">
        <button type="button" class="knopf knopf--klein" data-werkzeug="stift" aria-pressed="true">Stift</button>
        <button type="button" class="knopf knopf--klein" data-werkzeug="marker" aria-pressed="false">Marker</button>
        <button type="button" class="knopf knopf--klein" data-werkzeug="radierer" aria-pressed="false">Radierer</button>
      </div>
      <label class="zeichnen__staerke">Stärke <input type="range" min="1" max="40" value="5" data-stift-staerke></label>
      <div class="zeichnen__gruppe">
        <button type="button" class="knopf knopf--klein" data-aktion="zurueck" title="Strg+Z">Rückgängig</button>
        <button type="button" class="knopf knopf--klein" data-aktion="leeren">Leeren</button>
        <label class="knopf knopf--klein datei-knopf">Bild als Vorlage <input type="file" accept="image/png,image/jpeg,image/webp" data-vorlage-datei></label>
        <button type="button" class="knopf knopf--klein" data-aktion="raster" aria-pressed="false">Drittel-Raster</button>
      </div>
    </div>
    <?php if ($vorlage): ?><p class="hinweis">Vorlage geladen: <?= e($vorlage['name']) ?>. Beim Speichern wird dieses Bild ersetzt. <a href="/folge/<?= (int) $folge['nr'] ?>#zeichnen">Leere Fläche</a></p><?php endif; ?>
    <div class="zeichnen__flaeche">
      <canvas width="1600" height="900" data-leinwand aria-label="Zeichenfläche"></canvas>
      <div class="zeichnen__raster" data-raster hidden></div>
    </div>
    <form method="post" action="/folge/<?= (int) $folge['nr'] ?>/zeichnung" class="zeichnen__speichern" data-zeichnen-form>
      <?= csrf_feld() ?>
      <input type="hidden" name="bild" data-bild-feld>
      <input type="text" name="titel" placeholder="Titel (optional)" aria-label="Titel">
      <input type="text" name="notiz" placeholder="Notiz (optional)" aria-label="Notiz">
      <select name="ziel" aria-label="Speichern als">
        <?php if ($vorlage): ?><option value="<?= e($vorlage['ziel']) ?>"><?= e($vorlage['name']) ?> ersetzen</option><?php endif; ?>
        <option value="folgenboard">Ins Moodboard der Folge</option>
        <option value="storyboard">Als neues Storyboard-Bild</option>
      </select>
      <button class="knopf knopf--haupt" type="submit">Zeichnung speichern</button>
    </form>
  </div>
</section>

<section class="abschnitt" id="storyboard">
  <div class="abschnitt__kopf">
    <h2 class="titel-2">Storyboard</h2>
    <a href="/eintrag/storyboard/neu?folge=<?= (int) $folge['nr'] ?>&amp;nr=<?= (int) $naechsteNr ?>">Neues Storyboard-Bild</a>
  </div>
  <p class="gedaempft">Ein Bild pro Einstellung, sortiert nach Nummer. Zu jedem Bild Zeit, Kamera, Handlung und Ton notieren.</p>
  <?php if (!$panels): ?><p class="leer">Noch keine Storyboard-Bilder. Zeichne oben eins oder lege es mit „Neues Storyboard-Bild“ an.</p><?php endif; ?>
  <ol class="storyboard">
    <?php foreach ($panels as $p): ?>
      <li class="karte storyboard__bild">
        <?php if ($p['bild'] !== ''): ?>
          <a href="/upload/storyboard/<?= (int) $p['id'] ?>/bild"><img src="/upload/storyboard/<?= (int) $p['id'] ?>/bild" alt="Storyboard <?= (int) $p['nr'] ?>" loading="lazy"></a>
        <?php else: ?>
          <a class="storyboard__leer" href="/folge/<?= (int) $folge['nr'] ?>?zeichnen=storyboard-<?= (int) $p['id'] ?>#zeichnen">Noch kein Bild</a>
        <?php endif; ?>
        <div class="storyboard__text">
          <span class="storyboard__kopf"><span class="abzeichen">Nr. <?= (int) $p['nr'] ?></span><?php if ($p['zeit'] !== ''): ?> <span class="hinweis"><?= e($p['zeit']) ?></span><?php endif; ?></span>
          <?php if ($p['titel'] !== ''): ?><strong><?= e($p['titel']) ?></strong><?php endif; ?>
          <?php if ($p['kamera'] !== ''): ?><span><span class="gedaempft">Kamera:</span> <?= e($p['kamera']) ?></span><?php endif; ?>
          <?php if ($p['handlung'] !== ''): ?><span><?= nl2br(e($p['handlung'])) ?></span><?php endif; ?>
          <?php if ($p['ton'] !== ''): ?><span><span class="gedaempft">Ton:</span> <?= nl2br(e($p['ton'])) ?></span><?php endif; ?>
          <span class="aktionen aktionen--klein">
            <a href="/folge/<?= (int) $folge['nr'] ?>?zeichnen=storyboard-<?= (int) $p['id'] ?>#zeichnen"><?= $p['bild'] !== '' ? 'Weiterzeichnen' : 'Zeichnen' ?></a>
            <a href="/eintrag/storyboard/<?= (int) $p['id'] ?>">Bearbeiten</a>
            <?= loesch_knopf('storyboard', (int) $p['id'], 'Bild') ?>
          </span>
        </div>
      </li>
    <?php endforeach; ?>
  </ol>
  <?php if ($entwuerfe): ?>
    <h3 class="titel-3">Entwürfe aus dem Repo</h3>
    <p class="gedaempft">Storyboards, die Claude oder ihr im Ordner <code><?= e($folge['storyboard_ordner']) ?></code> ablegt, erscheinen hier automatisch. Dazu die bisherigen Storyboards aus den Konzepten.</p>
    <?php $karten = $entwuerfe; $zurueck = '/folge/' . (int) $folge['nr'] . '#storyboard'; $archivAnker = 'folge-' . (int) $folge['nr'] . '-storyboard'; include __DIR__ . '/dateien-karten.php'; ?>
  <?php endif; ?>
</section>

<?php if ($drehbuch !== ''): ?>
<section class="abschnitt" id="drehbuch">
  <h2 class="titel-2">Drehbuch</h2>
  <details class="karte">
    <summary>Drehbuch anzeigen</summary>
    <div class="markdown"><?= $drehbuch ?></div>
  </details>
</section>
<?php endif; ?>

<section class="abschnitt" id="unterlagen">
  <h2 class="titel-2">Unterlagen</h2>
  <p class="gedaempft">Projektstart, Drehbuch, Mechanikprüfung und Blender-Dateien.</p>
  <?php $karten = $unterlagen; $zurueck = '/folge/' . (int) $folge['nr'] . '#unterlagen'; $archivAnker = 'folge-' . (int) $folge['nr'] . '-unterlagen'; include __DIR__ . '/dateien-karten.php'; ?>
</section>
