<header class="kopf">
  <h1 class="titel-1">Social Media</h1>
  <div class="aktionen"><a class="knopf knopf--haupt" href="/eintrag/beitraege/neu">Beitrag planen</a></div>
</header>

<section class="abschnitt">
  <div class="abschnitt__kopf"><h2 class="titel-2">Kanäle</h2><a href="/eintrag/kanaele/neu">Kanal hinzufügen</a></div>
  <div class="kanal-raster">
    <?php foreach ($kanaele as $k): ?>
      <article class="karte">
        <div class="karte__kopf">
          <h3 class="titel-3"><?= e($k['name']) ?></h3>
          <?php if ($k['link'] !== ''): ?><a href="<?= e($k['link']) ?>" target="_blank" rel="noopener">Profil öffnen</a><?php else: ?><span class="abzeichen">ohne Link</span><?php endif; ?>
        </div>
        <?php if ($k['stand'] !== ''): ?><p><?= nl2br(e($k['stand'])) ?></p><?php endif; ?>
        <?php if ($k['naechster_schritt'] !== ''): ?><p><span class="label">Nächster Schritt:</span> <?= nl2br(e($k['naechster_schritt'])) ?></p><?php endif; ?>
        <div class="aktionen aktionen--klein">
          <a href="/eintrag/beitraege/neu?kanal=<?= e(rawurlencode($k['name'])) ?>">Beitrag planen</a>
          <a href="/eintrag/kanaele/<?= (int) $k['id'] ?>">Bearbeiten</a>
          <?= loesch_knopf('kanaele', (int) $k['id'], 'Kanal') ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="abschnitt">
  <div class="abschnitt__kopf">
    <h2 class="titel-2">Posting-Plan</h2>
    <?php if ($zeigeAlle): ?><a href="/social">Nur offene zeigen</a><?php elseif ($veroeffentlicht): ?><a href="/social?alle=1">Auch <?= (int) $veroeffentlicht ?> veröffentlichte zeigen</a><?php endif; ?>
  </div>
  <?php if (!$beitraege): ?>
    <p class="leer">Noch keine Beiträge geplant.</p>
  <?php else: ?>
    <div class="tabelle-rahmen"><table>
      <thead><tr><th>Datum</th><th>Kanal</th><th>Thema</th><th>Format</th><th>Stand</th><th><span class="sr-only">Aktionen</span></th></tr></thead>
      <tbody>
        <?php foreach ($beitraege as $b): $faellig = $b['status'] !== 'Veröffentlicht' && $b['datum'] < heute(); ?>
          <tr<?= $faellig ? ' class="ueberfaellig"' : '' ?>>
            <td><?= e(datum_de($b['datum'])) ?><?= $faellig ? ' <span class="hinweis warnung-text">überfällig</span>' : '' ?></td>
            <td><?= e($b['kanal']) ?></td>
            <td><a href="/eintrag/beitraege/<?= (int) $b['id'] ?>"><?= e($b['thema']) ?></a><?php if ($b['link'] !== ''): ?> · <a href="<?= e($b['link']) ?>" target="_blank" rel="noopener">ansehen</a><?php endif; ?></td>
            <td><?= e($b['format']) ?></td>
            <td><?= status_abzeichen($b['status']) ?></td>
            <td><?= loesch_knopf('beitraege', (int) $b['id'], 'Beitrag') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</section>
<?php if (repo_datei('Social-Media/README.md')): ?>
  <p class="gedaempft">Checkliste und Profilprüfung: <a href="/dateien?pfad=Social-Media">Social-Media-Ordner im Repo</a>.</p>
<?php endif; ?>
