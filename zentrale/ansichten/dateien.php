<header class="kopf">
  <nav class="kruemel" aria-label="Ordnerpfad">
    <a href="/dateien">Repo</a><?php foreach ($kruemel as $k): ?> / <a href="/dateien?pfad=<?= e(rawurlencode($k['pfad'])) ?>"><?= e($k['name']) ?></a><?php endforeach; ?>
  </nav>
  <h1 class="titel-1"><?= e($titel) ?></h1>
  <?php if ($relativ !== '' && class_exists('ZipArchive')): ?>
    <div class="aktionen"><a class="knopf" href="/zip?pfad=<?= e(rawurlencode($relativ)) ?>">Ordner als ZIP</a></div>
  <?php endif; ?>
</header>
<?php if (!$inhalt): ?><p class="leer">Dieser Ordner ist leer.</p><?php endif; ?>
<ul class="dateibaum">
  <?php foreach ($inhalt as $d): ?>
    <li class="<?= $d['ordner'] ? 'ist-ordner' : ($d['bild'] ? 'ist-bild' : 'ist-datei') ?>">
      <?php if ($d['ordner']): ?>
        <a href="/dateien?pfad=<?= e(rawurlencode($d['pfad'])) ?>"><span class="symbol" aria-hidden="true">▸</span><?= e($d['name']) ?></a>
      <?php else: ?>
        <?php if ($d['bild']): ?><img src="<?= e(vorschau_url($d['pfad'])) ?>" alt="" loading="lazy"><?php endif; ?>
        <a href="<?= e(datei_url($d['pfad'])) ?>"><?= e($d['name']) ?></a>
        <span class="hinweis"><?= e(groesse_de($d['groesse'])) ?></span>
        <a class="laden" href="<?= e(datei_url($d['pfad'], true)) ?>" aria-label="<?= e($d['name']) ?> herunterladen">Herunterladen</a>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
</ul>
<?php if ($readme !== null): ?>
  <article class="karte markdown"><?= markdown($readme, $relativ) ?></article>
<?php endif; ?>
