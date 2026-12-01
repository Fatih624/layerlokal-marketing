<header class="kopf">
  <p class="gedaempft">Plattformen · <strong>Webseite</strong> · YouTube, Instagram und Facebook folgen</p>
  <h1 class="titel-1">Webseite &amp; Traffic</h1>
  <div class="aktionen"><a class="knopf" href="/webseite.csv">Alle Aufrufe als CSV</a></div>
</header>

<nav class="filter" aria-label="Zeitraum">
  <?php foreach (STATISTIK_ZEITRAEUME as $wert => $name): ?>
    <a href="/webseite?tage=<?= $wert ?>"<?= $tage === $wert ? ' aria-current="true"' : '' ?>><?= e($name) ?></a>
  <?php endforeach; ?>
</nav>

<?php if ($statistik === null): ?>
  <section class="karte">
    <h2 class="titel-3">Noch keine Daten</h2>
    <p>Die Statistik-Datei der Landingpage gibt es noch nicht. Sie entsteht beim ersten Besuch auf layerlokal.de, sobald dort die Besucherstatistik aktiv ist.</p>
    <p class="gedaempft">Erwarteter Ort: <code><?= e(statistik_datei()) ?></code></p>
  </section>
<?php else: $k = $statistik['kennzahlen']; ?>
  <div class="kacheln">
    <div class="kachel"><span class="kachel__zahl"><?= $k['besucher'] ?></span><span>Besucher</span><span class="hinweis">je Tag gezählt</span></div>
    <div class="kachel"><span class="kachel__zahl"><?= $k['aufrufe'] ?></span><span>Seitenaufrufe</span><span class="hinweis"><?= $k['besucher'] ? number_format($k['aufrufe'] / $k['besucher'], 1, ',', '.') : '–' ?> je Besucher</span></div>
    <div class="kachel"><span class="kachel__zahl"><?= e(dauer_de($k['verweildauer'])) ?></span><span>Ø Lesezeit</span><span class="hinweis">Ø <?= e(prozent_de($k['scroll'] === null ? null : $k['scroll'] / 100)) ?> der Seite gesehen</span></div>
    <div class="kachel"><span class="kachel__zahl"><?= e(prozent_de($k['kurzbesuche'])) ?></span><span>Gleich wieder weg</span><span class="hinweis">unter <?= STATISTIK_KURZBESUCH_SEKUNDEN ?> s, ohne Klick</span></div>
    <div class="kachel"><span class="kachel__zahl"><?= $k['bestaetigt'] ?></span><span>Bestätigte Anmeldungen</span><span class="hinweis"><?= $k['gesendet'] ?> abgeschickt</span></div>
  </div>

  <div class="zwei-spalten">
    <section class="karte">
      <h2 class="titel-3">Vom Besuch zur Anmeldung</h2>
      <?php $trichter = ['Besucher' => $k['besucher'], 'Formular geöffnet' => $k['formular'], 'Anmeldung abgeschickt' => $k['gesendet'], 'Per E-Mail bestätigt' => $k['bestaetigt']]; $max = max(1, $k['besucher']); ?>
      <ul class="balken">
        <?php foreach ($trichter as $name => $wert): ?>
          <li><span><?= e($name) ?></span><span class="balken__spur"><span class="balken__wert" data-anteil="<?= min(100, round($wert / $max * 100)) ?>"></span></span><strong><?= $wert ?></strong></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($statistik['rollen']): ?><p class="gedaempft">Abgeschickt: <?php foreach ($statistik['rollen'] as $rolle => $n): ?><?= e($rolle === 'anbieten' ? 'Anbieter' : 'Kunden') ?> <?= (int) $n ?> · <?php endforeach; ?></p><?php endif; ?>
    </section>
    <section class="karte">
      <h2 class="titel-3">Besucher je Tag</h2>
      <?= saeulen_svg(array_column($statistik['verlauf'], 'besucher'), array_map('datum_de', array_keys($statistik['verlauf'])), 'Besucher je Tag') ?>
      <p class="gedaempft"><?= e(datum_de($statistik['von'])) ?> bis heute. Über eine Säule fahren zeigt den Wert.</p>
    </section>
  </div>

  <section class="abschnitt">
    <div class="abschnitt__kopf"><h2 class="titel-2">Woher kommen die Besucher?</h2></div>
    <?= statistik_tabelle($statistik['quellen'], 'Quelle', 'Noch keine Besuche im Zeitraum.') ?>
  </section>

  <section class="abschnitt">
    <div class="abschnitt__kopf"><h2 class="titel-2">Kampagnen</h2></div>
    <?= statistik_tabelle($statistik['kampagnen'], 'Kampagne · Medium', 'Noch keine Besuche über Kampagnen-Links. Unten kannst du einen Link für Flyer, QR-Code oder Beitrag bauen.') ?>
  </section>

  <div class="zwei-spalten">
    <?php foreach (['geraete' => 'Geräte', 'systeme' => 'System und Browser', 'sprachen' => 'Sprache'] as $schluessel => $titel): ?>
      <section class="karte">
        <h2 class="titel-3"><?= e($titel) ?></h2>
        <?php $gruppe = array_slice($statistik[$schluessel], 0, 8, true); $max = max(1, ...array_column($gruppe, 'besucher') ?: [1]); ?>
        <ul class="balken">
          <?php foreach ($gruppe as $name => $g): ?>
            <li><span><?= e($name) ?></span><span class="balken__spur"><span class="balken__wert" data-anteil="<?= round($g['besucher'] / $max * 100) ?>"></span></span><strong><?= $g['besucher'] ?></strong></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
    <section class="karte">
      <h2 class="titel-3">Uhrzeit der Besuche</h2>
      <?= saeulen_svg($statistik['stunden'], array_map(static fn ($h) => $h . ' Uhr', range(0, 23)), 'Seitenaufrufe je Uhrzeit') ?>
      <div class="saeulen-achse" aria-hidden="true"><span>0 Uhr</span><span>6</span><span>12</span><span>18</span><span>23 Uhr</span></div>
      <p class="gedaempft">Gut, um Beiträge zur richtigen Zeit zu veröffentlichen.</p>
    </section>
  </div>

  <?php if ($statistik['links']): ?>
    <section class="karte">
      <h2 class="titel-3">Angeklickte Links zu anderen Seiten</h2>
      <ul class="liste"><?php foreach ($statistik['links'] as $ziel => $n): ?><li><?= e($ziel) ?> <span class="gedaempft">· <?= (int) $n ?>×</span></li><?php endforeach; ?></ul>
    </section>
  <?php endif; ?>
<?php endif; ?>

<section class="karte">
  <h2 class="titel-3">Link für Flyer, QR-Code oder Beitrag bauen</h2>
  <p>Jeder Ort, an dem ihr werbt, bekommt seinen eigenen Link. Dann zeigt die Tabelle „Kampagnen“, was wirklich Besucher und Anmeldungen bringt.</p>
  <form class="formular" method="get" action="/webseite">
    <input type="hidden" name="tage" value="<?= $tage ?>">
    <div class="feld"><label for="quelle">Wo? (Quelle)</label><input id="quelle" name="quelle" value="<?= e(get('quelle')) ?>" placeholder="z. B. flyer, instagram, youtube"></div>
    <div class="feld"><label for="medium">Wie? (Medium)</label><input id="medium" name="medium" value="<?= e(get('medium')) ?>" placeholder="z. B. qr, bio, beitrag, video"></div>
    <div class="feld"><label for="kampagne">Welche Aktion? (Kampagne)</label><input id="kampagne" name="kampagne" value="<?= e(get('kampagne')) ?>" placeholder="z. B. cafe-luisenplatz-dez"></div>
    <button class="knopf knopf--haupt" type="submit">Link bauen</button>
  </form>
  <?php if ($kampagnenlink !== ''): ?>
    <p><span class="label">Dein Link:</span> <code><?= e($kampagnenlink) ?></code></p>
    <p class="gedaempft">Diesen Link in den QR-Code-Generator oder in die Bio kopieren. Kleinbuchstaben und Bindestriche reichen.</p>
  <?php endif; ?>
</section>

<section class="karte">
  <h2 class="titel-3">So wird gemessen</h2>
  <ul class="liste">
    <li>Ohne Cookies und ohne gespeicherte IP-Adressen. Besucher werden je Tag gezählt, über mehrere Tage ist niemand wiedererkennbar. Deshalb braucht die Seite keinen Cookie-Hinweis.</li>
    <li>Wer Skripte blockiert, wird nicht gezählt. Die Zahlen sind deshalb eher etwas zu niedrig.</li>
    <li>Rohdaten werden nach 400 Tagen gelöscht. Die CSV-Datei enthält alle gespeicherten Aufrufe.</li>
    <li>Als Nächstes: YouTube (Aufrufe, Wiedergabezeit, Abonnenten), Instagram und Facebook (Reichweite, Profilbesuche, Link-Klicks) als eigene Bereiche, mit demselben Ziel: sehen, was Besucher und Anmeldungen bringt.</li>
  </ul>
</section>
