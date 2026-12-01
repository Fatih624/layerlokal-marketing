<header class="kopf">
  <h1 class="titel-1">Ausgaben</h1>
  <p>Alles, was ihr für Marketing ausgebt, mit Beleg.</p>
  <div class="aktionen">
    <a class="knopf knopf--haupt" href="/eintrag/ausgaben/neu">Ausgabe eintragen</a>
    <a class="knopf" href="/ausgaben.csv">Als CSV für Excel</a>
  </div>
  <?php if (count($jahre) > 1): ?>
    <nav class="filter" aria-label="Jahr">
      <a href="/ausgaben"<?= $jahr === '' ? ' aria-current="true"' : '' ?>>Alle Jahre</a>
      <?php foreach ($jahre as $j): ?><a href="/ausgaben?jahr=<?= e($j) ?>"<?= $jahr === $j ? ' aria-current="true"' : '' ?>><?= e($j) ?></a><?php endforeach; ?>
    </nav>
  <?php endif; ?>
</header>

<div class="kacheln">
  <div class="kachel"><span class="kachel__zahl"><?= e(euro($summe)) ?></span><span>Summe<?= $jahr !== '' ? ' ' . e($jahr) : '' ?></span><span class="hinweis"><?= count($ausgaben) ?> Posten</span></div>
  <?php foreach (array_slice($proMonat, 0, 3, true) as $monat => $betrag): ?>
    <div class="kachel"><span class="kachel__zahl"><?= e(euro($betrag)) ?></span><span><?= e((new DateTimeImmutable($monat . '-01'))->format('m/Y')) ?></span></div>
  <?php endforeach; ?>
</div>

<?php if ($proKategorie): ?>
<section class="karte">
  <h2 class="titel-3">Nach Kategorie</h2>
  <ul class="balken">
    <?php $max = max($proKategorie); foreach ($proKategorie as $kat => $betrag): ?>
      <li><span><?= e($kat) ?></span><span class="balken__spur"><span class="balken__wert" data-anteil="<?= $max > 0 ? round($betrag / $max * 100) : 0 ?>"></span></span><strong><?= e(euro($betrag)) ?></strong></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<?php if (!$ausgaben): ?>
  <p class="leer">Noch keine Ausgaben eingetragen.</p>
<?php else: ?>
  <div class="tabelle-rahmen"><table>
    <thead><tr><th>Datum</th><th>Wofür</th><th>Kategorie</th><th>Kanal</th><th class="zahl">Betrag</th><th>Beleg</th><th><span class="sr-only">Aktionen</span></th></tr></thead>
    <tbody>
      <?php foreach ($ausgaben as $a): ?>
        <tr>
          <td><?= e(datum_de($a['datum'])) ?></td>
          <td><a href="/eintrag/ausgaben/<?= (int) $a['id'] ?>"><?= e($a['beschreibung']) ?></a><?php if ($a['notiz'] !== ''): ?><br><span class="hinweis"><?= e($a['notiz']) ?></span><?php endif; ?></td>
          <td><?= e($a['kategorie']) ?></td>
          <td><?= e($a['kanal']) ?></td>
          <td class="zahl"><?= e(euro((int) $a['betrag_cent'])) ?></td>
          <td><?php if ($a['beleg'] !== ''): ?><a href="/upload/ausgaben/<?= (int) $a['id'] ?>/beleg">Beleg</a><?php else: ?><span class="hinweis">fehlt</span><?php endif; ?></td>
          <td><?= loesch_knopf('ausgaben', (int) $a['id'], 'Ausgabe') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="4">Summe</th><th class="zahl"><?= e(euro($summe)) ?></th><th colspan="2"></th></tr></tfoot>
  </table></div>
<?php endif; ?>
