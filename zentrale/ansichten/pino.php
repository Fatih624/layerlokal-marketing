<header class="kopf">
  <h1 class="titel-1">Pino und Serie</h1>
  <p>„Pinos Nachbarschaft“: Charaktere, Orte, Konzepte und die Arbeit an den Folgen. Alles direkt aus dem Marketing-Repo.</p>
  <?php $reiter = 'material'; include __DIR__ . '/pino-reiter.php'; ?>
  <nav class="sprungliste" aria-label="Abschnitte">
    <a href="#charaktere">Charaktere</a>
    <a href="#folgen">Drehbuch und Produktion</a>
    <?php foreach ($abschnitte as $i => $a): ?><a href="#abschnitt-<?= $i ?>"><?= e($a['titel']) ?></a><?php endforeach; ?>
  </nav>
</header>
<a class="karte stil-karte" href="/stil">
  <span class="stil-karte__text">
    <span class="gedaempft">Unser Stil</span>
    <strong>Taktiles 2.5D: handgemachte 3D-Miniaturwelten, warmes Kinolicht, gezeichnete 2D-Mimik.</strong>
  </span>
  <span class="stil-karte__flow" aria-label="FLOW">
    <?php foreach (FLOW as $buchstabe => $f): ?><span class="flow__buchstabe" title="<?= e($f['name']) ?>"><?= e($buchstabe) ?></span><?php endforeach; ?>
  </span>
  <span class="stil-karte__mehr">Stil ansehen →</span>
</a>

<section class="abschnitt" id="charaktere">
  <h2 class="titel-2">Charaktere</h2>
  <nav class="sprungliste sprungliste--klein" aria-label="Charaktere">
    <?php foreach ($charaktere as $c): ?><a href="#figur-<?= e(strtolower($c['name'])) ?>"><?= e($c['name']) ?></a><?php endforeach; ?>
  </nav>
  <?php foreach ($charaktere as $c): ?>
    <div class="karte figur" id="figur-<?= e(strtolower($c['name'])) ?>">
      <div class="abschnitt__kopf">
        <h3 class="titel-3"><?= e($c['name']) ?></h3>
        <a href="/dateien?pfad=<?= e(rawurlencode($c['ordner'])) ?>">Ordner öffnen</a>
      </div>
      <p class="gedaempft"><?= e($c['text']) ?></p>
      <?php $bilder = $c['bilder']; $andere = $c['andere']; include __DIR__ . '/dateien-galerie.php'; ?>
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

<?php foreach ($abschnitte as $i => $a): ?>
<section class="abschnitt" id="abschnitt-<?= $i ?>">
  <div class="abschnitt__kopf">
    <h2 class="titel-2"><?= e($a['titel']) ?></h2>
    <a href="/dateien?pfad=<?= e(rawurlencode($a['ordner'])) ?>">Ordner öffnen</a>
    <?php if (class_exists('ZipArchive')): ?><a href="/zip?pfad=<?= e(rawurlencode($a['ordner'])) ?>">Als ZIP</a><?php endif; ?>
  </div>
  <p class="gedaempft"><?= e($a['text']) ?></p>
  <?php $bilder = $a['bilder']; $andere = $a['andere']; include __DIR__ . '/dateien-galerie.php'; ?>
</section>
<?php endforeach; ?>
