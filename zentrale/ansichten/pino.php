<header class="kopf">
  <h1 class="titel-1">Pino und Serie</h1>
  <p>„Pinos Nachbarschaft“: Figuren, Konzepte, Storyboards und Produktion der Pilotfolge „Das vierte Rad“. Alles direkt aus dem Marketing-Repo.</p>
  <?php $reiter = 'material'; include __DIR__ . '/pino-reiter.php'; ?>
  <nav class="sprungliste" aria-label="Abschnitte">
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
<?php foreach ($abschnitte as $i => $a): ?>
<section class="abschnitt" id="abschnitt-<?= $i ?>">
  <div class="abschnitt__kopf">
    <h2 class="titel-2"><?= e($a['titel']) ?></h2>
    <a href="/dateien?pfad=<?= e(rawurlencode($a['ordner'])) ?>">Ordner öffnen</a>
    <?php if (class_exists('ZipArchive')): ?><a href="/zip?pfad=<?= e(rawurlencode($a['ordner'])) ?>">Als ZIP</a><?php endif; ?>
  </div>
  <p class="gedaempft"><?= e($a['text']) ?></p>
  <?php if ($a['bilder']): ?>
    <div class="galerie">
      <?php foreach ($a['bilder'] as $d): ?>
        <figure>
          <a href="<?= e(datei_url($d['pfad'])) ?>"><img src="<?= e(vorschau_url($d['pfad'])) ?>" alt="<?= e(pathinfo($d['name'], PATHINFO_FILENAME)) ?>" loading="lazy"></a>
          <figcaption><a href="<?= e(datei_url($d['pfad'], true)) ?>" title="Herunterladen"><?= e(pathinfo($d['name'], PATHINFO_FILENAME)) ?></a> <span class="hinweis"><?= e(groesse_de($d['groesse'])) ?></span></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if ($a['andere']): ?>
    <ul class="dateiliste">
      <?php foreach ($a['andere'] as $d): ?>
        <li><a href="<?= e(datei_url($d['pfad'])) ?>"><?= e($d['name']) ?></a> <span class="hinweis"><?= e(groesse_de($d['groesse'])) ?></span></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
<?php endforeach; ?>
