<header class="kopf">
  <h1 class="titel-1">Erklärvideos</h1>
  <p>Die Videos selbst liegen bei YouTube oder anderswo. Hier sammelt ihr Links und den Stand.</p>
  <div class="aktionen"><a class="knopf knopf--haupt" href="/eintrag/videos/neu">Video hinzufügen</a></div>
</header>
<?php if (!$videos): ?>
  <p class="leer">Noch keine Videos eingetragen.</p>
<?php endif; ?>
<div class="video-raster">
  <?php foreach ($videos as $v): $yt = youtube_id($v['link']); ?>
    <article class="karte">
      <?php if ($yt): ?>
        <div class="video-rahmen"><iframe src="https://www.youtube-nocookie.com/embed/<?= e($yt) ?>" title="<?= e($v['titel']) ?>" loading="lazy" allowfullscreen allow="encrypted-media; picture-in-picture"></iframe></div>
      <?php endif; ?>
      <div class="karte__kopf"><h2 class="titel-3"><?= e($v['titel']) ?></h2><?= status_abzeichen($v['status']) ?></div>
      <?php if ($v['plattform'] !== ''): ?><p class="hinweis"><?= e($v['plattform']) ?></p><?php endif; ?>
      <?php if ($v['notiz'] !== ''): ?><p><?= nl2br(e($v['notiz'])) ?></p><?php endif; ?>
      <div class="aktionen aktionen--klein">
        <?php if ($v['link'] !== ''): ?><a href="<?= e($v['link']) ?>" target="_blank" rel="noopener">Öffnen</a><?php endif; ?>
        <a href="/eintrag/videos/<?= (int) $v['id'] ?>">Bearbeiten</a>
        <?= loesch_knopf('videos', (int) $v['id'], 'Video') ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php if ($dateien): ?>
<section class="abschnitt">
  <h2 class="titel-2">Videodateien im Repo</h2>
  <?php foreach ($dateien as $d): ?>
    <figure class="karte">
      <video controls preload="metadata" src="<?= e(datei_url($d['pfad'])) ?>"></video>
      <figcaption><a href="<?= e(datei_url($d['pfad'], true)) ?>"><?= e($d['name']) ?></a> <span class="hinweis"><?= e(groesse_de($d['groesse'])) ?></span></figcaption>
    </figure>
  <?php endforeach; ?>
</section>
<?php endif; ?>
