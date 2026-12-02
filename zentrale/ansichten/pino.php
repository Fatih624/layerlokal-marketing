<header class="kopf">
  <h1 class="titel-1">Pino und Serie</h1>
  <p>„Pinos Nachbarschaft“: Charaktere, Orte, Konzepte und die Arbeit an den Folgen. Alles direkt aus dem Marketing-Repo.</p>
  <?php $reiter = 'material'; include __DIR__ . '/pino-reiter.php'; ?>
  <nav class="sprungliste reiter-bereiche" aria-label="Bereiche" data-reiter>
    <a href="#charaktere">Charaktere</a>
    <a href="#folgen">Drehbuch und Produktion</a>
    <?php foreach ($abschnitte as $a): ?><a href="#<?= e($a['anker']) ?>"><?= e($a['titel']) ?></a><?php endforeach; ?>
  </nav>
</header>
<section class="abschnitt" id="charaktere">
  <h2 class="titel-2">Charaktere</h2>
  <nav class="sprungliste reiter-figuren" aria-label="Figuren" data-reiter>
    <?php foreach ($charaktere as $c): ?><a href="#figur-<?= e(strtolower($c['name'])) ?>"><?= e($c['name']) ?></a><?php endforeach; ?>
  </nav>
  <p class="hinweis ampel-kurz"><span class="ampel-legende ampel-legende--gruen">Grün</span> gut · <span class="ampel-legende ampel-legende--gelb">Gelb</span> weiterverfolgen · <span class="ampel-legende ampel-legende--rot">Rot</span> ignorieren · Nicht Gebrauchtes über ⋯ <a href="/archiv">archivieren</a></p>
  <?php foreach ($charaktere as $c): $fid = 'figur-' . strtolower($c['name']); ?>
    <div class="karte figur" id="<?= e($fid) ?>">
      <div class="abschnitt__kopf">
        <h3 class="titel-2"><?= e($c['name']) ?></h3>
        <a class="knopf knopf--haupt knopf--klein" href="/eintrag/figurdateien/neu?gruppe=<?= e(rawurlencode($c['name'])) ?>">Datei hinzufügen</a>
        <?php if ($c['ordner'] !== ''): ?><a href="/dateien?pfad=<?= e(rawurlencode($c['ordner'])) ?>">Ordner öffnen</a><?php endif; ?>
      </div>
      <?php if ($c['text'] !== ''): ?><p class="gedaempft"><?= e($c['text']) ?></p><?php endif; ?>
      <?php if ($c['farben']): ?>
        <div class="palette" aria-label="<?= e($c['farben_titel']) ?>">
          <span class="palette__titel"><?= e($c['farben_titel']) ?></span>
          <?php foreach ($c['farben'] as $f): ?>
            <button type="button" class="palette__farbe" data-farbe="<?= e($f['code']) ?>" data-kopieren="<?= e($f['code']) ?>" title="<?= e($f['wofuer'] . ' ' . $f['code'] . ' (klicken zum Kopieren)') ?>"><span class="sr-only"><?= e($f['wofuer'] . ' ' . $f['code']) ?></span></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <nav class="sprungliste reiter-unter" aria-label="Unterkategorien <?= e($c['name']) ?>" data-reiter>
        <?php foreach ($c['bereiche'] as $i => $b): ?><a href="#<?= e($fid) ?>-<?= $i ?>"><?= e($b['name']) ?> <span class="chip__zahl"><?= count($b['karten']) ?></span></a><?php endforeach; ?>
      </nav>
      <?php foreach ($c['bereiche'] as $i => $b): ?>
        <div class="unterkategorie" id="<?= e($fid) ?>-<?= $i ?>">
          <div class="abschnitt__kopf">
            <h4 class="titel-3"><?= e($b['name']) ?></h4>
            <a href="/eintrag/figurdateien/neu?gruppe=<?= e(rawurlencode($c['name'])) ?>&amp;bereich=<?= e(rawurlencode($b['name'])) ?>">+ Hinzufügen</a>
          </div>
          <?php if ($b['text'] !== ''): ?><p class="gedaempft"><?= e($b['text']) ?></p><?php endif; ?>
          <?php $karten = $b['karten']; $zurueck = '/pino#' . $fid . '-' . $i; $archivAnker = $fid . '-' . $i; include __DIR__ . '/dateien-karten.php'; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</section>

<section class="abschnitt" id="folgen">
  <h2 class="titel-2">Drehbuch und Produktion</h2>
  <p class="gedaempft">Jede Folge hat eine eigene Arbeitsseite mit Moodboard, Zeichenfläche, Notizen und Storyboard.</p>
  <div class="folgen">
    <?php foreach ($folgen as $f): ?>
      <a class="karte folgen-karte" href="/folge/<?= (int) $f['nr'] ?>">
        <span class="folgen-karte__nr">Folge <?= (int) $f['nr'] ?></span>
        <strong class="titel-3"><?= e($f['titel']) ?></strong>
        <span class="gedaempft"><?= e($f['text']) ?></span>
        <span class="hinweis"><?= (int) $f['board'] ?> im Moodboard · <?= (int) $f['panels'] ?> Storyboard-Bilder</span>
        <span class="stil-karte__mehr">Folge öffnen →</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php foreach ($abschnitte as $a): ?>
<section class="abschnitt" id="<?= e($a['anker']) ?>">
  <div class="abschnitt__kopf">
    <h2 class="titel-2"><?= e($a['titel']) ?></h2>
    <a class="knopf knopf--klein" href="/eintrag/figurdateien/neu?gruppe=<?= e(rawurlencode($a['titel'])) ?>">Datei hinzufügen</a>
    <a href="/dateien?pfad=<?= e(rawurlencode($a['ordner'])) ?>">Ordner öffnen</a>
    <?php if (class_exists('ZipArchive')): ?><a href="/zip?pfad=<?= e(rawurlencode($a['ordner'])) ?>">Als ZIP</a><?php endif; ?>
  </div>
  <p class="gedaempft"><?= e($a['text']) ?></p>
  <?php if (!$a['karten']): ?><p class="leer">Noch nichts hier.</p><?php endif; ?>
  <?php $karten = $a['karten']; $zurueck = '/pino#' . $a['anker']; $archivAnker = $a['anker']; include __DIR__ . '/dateien-karten.php'; ?>
</section>
<?php endforeach; ?>
