<header class="kopf">
  <p class="gedaempft">Dein Viertel druckt.</p>
  <h1 class="titel-1">Marketing-Zentrale</h1>
</header>

<div class="kacheln">
  <a class="kachel" href="/ausgaben"><span class="kachel__zahl"><?= e(euro($ausgabenMonat)) ?></span><span>Ausgaben diesen Monat</span><span class="hinweis">Gesamt <?= e(euro($ausgabenGesamt)) ?></span></a>
  <a class="kachel" href="/social"><span class="kachel__zahl"><?= count($naechste) ?></span><span>Geplante Beiträge</span><?php if ($ueberfaellig): ?><span class="hinweis warnung-text"><?= $ueberfaellig ?> überfällig</span><?php endif; ?></a>
  <a class="kachel" href="/moodboard"><span class="kachel__zahl"><?= $moodboardAnzahl ?></span><span>Bilder im Moodboard</span></a>
  <a class="kachel" href="/videos"><span class="kachel__zahl"><?= $videoAnzahl ?></span><span>Erklärvideos</span></a>
</div>

<div class="zwei-spalten">
  <section class="karte">
    <div class="karte__kopf"><h2 class="titel-3">Als Nächstes</h2><a href="/eintrag/beitraege/neu">Beitrag planen</a></div>
    <?php if (!$naechste): ?>
      <p class="gedaempft">Noch nichts geplant.</p>
    <?php else: ?>
      <ul class="liste">
        <?php foreach ($naechste as $b): ?>
          <li><a href="/eintrag/beitraege/<?= (int) $b['id'] ?>"><strong><?= e(datum_de($b['datum'])) ?></strong> · <?= e($b['kanal']) ?> · <?= e($b['thema']) ?></a> <?= status_abzeichen($b['status']) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
  <section class="karte">
    <div class="karte__kopf"><h2 class="titel-3">Kanäle</h2><a href="/social">Alle ansehen</a></div>
    <ul class="liste">
      <?php foreach ($kanaele as $k): ?>
        <li><?php if ($k['link'] !== ''): ?><a href="<?= e($k['link']) ?>" target="_blank" rel="noopener"><?= e($k['name']) ?></a><?php else: ?><?= e($k['name']) ?><?php endif; ?>
          <span class="gedaempft"> – <?= e($k['naechster_schritt']) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>

<section class="karte">
  <div class="karte__kopf"><h2 class="titel-3">Schnell zur Hand</h2></div>
  <div class="schnell">
    <a class="schnell__eintrag" href="/marke"><img src="<?= e(vorschau_url('Marke/logo-paket/png/horizontal/horizontal-farbig-512px.png')) ?>" alt="" loading="lazy"><span>Logos herunterladen</span></a>
    <?php if (repo_datei('Pino-Original/pino-original-512.png')): ?>
      <a class="schnell__eintrag" href="/pino"><img src="<?= e(vorschau_url('Pino-Original/pino-original-512.png')) ?>" alt="" loading="lazy"><span>Pino und Serie</span></a>
    <?php endif; ?>
    <?php if (repo_datei('Pino-Konzepte/LayerLokal-Pino-Konzeptheft.pdf')): ?>
      <a class="schnell__eintrag" href="<?= e(datei_url('Pino-Konzepte/LayerLokal-Pino-Konzeptheft.pdf')) ?>"><img src="<?= e(vorschau_url('Pino-Konzepte/Pino-Figurenansichten.png')) ?>" alt="" loading="lazy"><span>Konzeptheft (PDF)</span></a>
    <?php endif; ?>
    <a class="schnell__eintrag" href="/eintrag/ausgaben/neu"><span class="schnell__plus" aria-hidden="true">+</span><span>Ausgabe eintragen</span></a>
  </div>
</section>

<?php if ($moodboardNeu): ?>
<section class="karte">
  <div class="karte__kopf"><h2 class="titel-3">Neu im Moodboard</h2><a href="/moodboard">Zum Moodboard</a></div>
  <div class="streifen">
    <?php foreach ($moodboardNeu as $m): ?>
      <a href="/eintrag/moodboard/<?= (int) $m['id'] ?>"><img src="/upload/moodboard/<?= (int) $m['id'] ?>/bild" alt="<?= e($m['titel']) ?>" loading="lazy"></a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
