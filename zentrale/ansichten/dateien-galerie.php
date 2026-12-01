<?php /** Bilder als Galerie, übrige Dateien als Liste. Erwartet $bilder und $andere. */ ?>
<?php if ($bilder): ?>
  <div class="galerie">
    <?php foreach ($bilder as $d): ?>
      <figure>
        <a href="<?= e(datei_url($d['pfad'])) ?>"><img src="<?= e(vorschau_url($d['pfad'])) ?>" alt="<?= e(pathinfo($d['name'], PATHINFO_FILENAME)) ?>" loading="lazy"></a>
        <figcaption><a href="<?= e(datei_url($d['pfad'], true)) ?>" title="Herunterladen"><?= e(pathinfo($d['name'], PATHINFO_FILENAME)) ?></a> <span class="hinweis"><?= e(groesse_de($d['groesse'])) ?></span></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php if ($andere): ?>
  <ul class="dateiliste">
    <?php foreach ($andere as $d): ?>
      <li><a href="<?= e(datei_url($d['pfad'])) ?>"><?= e($d['name']) ?></a> <span class="hinweis"><?= e(groesse_de($d['groesse'])) ?></span></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
