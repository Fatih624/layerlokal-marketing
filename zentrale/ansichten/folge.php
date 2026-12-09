<?php
require_once __DIR__ . '/folge-skizzen.php';
$folgeNr = (int) $folge['nr'];
$abschnitte = [];
$szenen = [];
$drehbuchDatei = repo_datei($folge['drehbuch']);
$rohtext = $drehbuchDatei !== null && is_file($drehbuchDatei) ? (string) file_get_contents($drehbuchDatei) : '';
$zeitKey = static fn (int $min, int $sek): string => sprintf('%02d:%02d', $min, $sek);
foreach (preg_split('/\R/u', $rohtext) ?: [] as $zeile) {
    if (preg_match('/^##\s+(\d+\s*[–-]\s*\d+\s*·.+)$/u', $zeile, $m)) {
        $abschnitte[] = ['titel' => trim($m[1]), 'zeilen' => []];
    } elseif (preg_match('/^\|\s*(\d{1,2}):([0-5]\d)\s*\|\s*(.*?)\s*\|\s*(.*?)\s*\|\s*$/u', $zeile, $m)) {
        if (!$abschnitte) {
            $abschnitte[] = ['titel' => 'Einstellungen', 'zeilen' => []];
        }
        $zeit = $zeitKey((int) $m[1], (int) $m[2]);
        $szenen[$zeit] = true;
        $abschnitte[array_key_last($abschnitte)]['zeilen'][] = [$zeit, trim($m[3]), trim($m[4])];
    }
}
$regieQuelle = (preg_split('/^##\s+\d+\s*[–-]/mu', $rohtext, 2) ?: [''])[0];
$regie = $abschnitte ? markdown($regieQuelle, dirname($folge['drehbuch'])) : '';
$bilderNachZeit = [];
$ohneZeit = [];
foreach ($panels as $panel) {
    if (preg_match('/(?<!\d)(\d{1,2}):([0-5]\d)(?!\d)/', $panel['zeit'], $m)
        && isset($szenen[$zeit = $zeitKey((int) $m[1], (int) $m[2])])) {
        $bilderNachZeit[$zeit][] = $panel;
    } else {
        $ohneZeit[] = $panel;
    }
}
$assetBasis = 'Pino-Produktion/Assets/Charaktere/';
$figuren = [
    ['Mina', 'Zieht den Wagen und führt durch die Folge.', $assetBasis . 'Mina/Ur-Mina/2026-12-02_Mina_Ur-Mina_T-Pose-Vorne.png'],
    ['Pino', 'Bemerkt zuerst, dass das Rad eiert.', $assetBasis . 'Pino/Ur-Pino/2026-12-02_Pino_Ur-Pino_T-Pose-Vorne.png'],
    ['Riko', 'Untersucht mit den anderen das Rad.', $assetBasis . 'Riko/Meshy/01-Vorne.png'],
    ['Jan', 'Hilft in seiner Werkstatt mit dem Ersatzrad.', $assetBasis . 'Jan/Ur-Jan/2026-12-02_Jan_Ur-Jan_T-Pose-Vorne.png'],
    ['Samis Vater', 'Optionale Stimme aus dem Off.', $assetBasis . 'Samis-Vater/Ur-Samis-Vater/2026-12-02_Samis-Vater_Ur_T-Pose-Vorne.png'],
];
$orte = [
    ['Riegerplatz', 'Start im Darmstädter Martinsviertel.', 'Pino-Konzepte/Entwuerfe-Vater-und-Sohn/Darmstadt-Riegerplatz-v2.png'],
    ['Jans Werkstatt', 'Hier wird der Fehler gefunden und das Rad ersetzt.', 'Pino-Konzepte/Pino-Werkstatt.png'],
    ['Hof', 'Die Wimpel kommen rechtzeitig zum Hoffest an.', null],
];
$requisiten = [
    ['Bollerwagen und Wimpelkette', 'Verbindet Anfang und Schluss der Folge.', null],
    ['Altes Rad, Vergleichsrad und Ersatzrad', 'Die Nabenbohrung macht den Unterschied sichtbar.', null],
    ['Scheibe und Federstecker', 'Sicherung am Rad.', null],
    ['Stütze, Messschieber und 3D-Drucker', 'Werkstattausstattung für die Reparatur.', null],
];
$panelKarte = static function (array $panel): void { ?>
    <figure class="folge-panel">
      <?php if ($panel['bild'] !== ''): ?>
        <a href="/upload/storyboard/<?= (int) $panel['id'] ?>/bild"><img src="/upload/storyboard/<?= (int) $panel['id'] ?>/bild" alt="<?= e($panel['titel'] ?: 'Storyboard-Bild ' . (int) $panel['nr']) ?>" loading="lazy" decoding="async"></a>
      <?php endif; ?>
      <figcaption>
        <?php if ($panel['titel'] !== ''): ?><strong><?= e($panel['titel']) ?></strong><?php endif; ?>
        <?php if ($panel['kamera'] !== ''): ?><span><?= e($panel['kamera']) ?></span><?php endif; ?>
        <?php if ($panel['handlung'] !== ''): ?><span><?= nl2br(e($panel['handlung'])) ?></span><?php endif; ?>
        <?php if ($panel['ton'] !== ''): ?><span><?= nl2br(e($panel['ton'])) ?></span><?php endif; ?>
        <div class="aktionen aktionen--klein"><a href="/eintrag/storyboard/<?= (int) $panel['id'] ?>">Einstellung <?= (int) $panel['nr'] ?> bearbeiten</a>
        <?= loesch_knopf('storyboard', (int) $panel['id'], 'Bild') ?></div>
      </figcaption>
    </figure>
<?php }; ?>
<link rel="stylesheet" href="/zentrale/assets/folge.css?v=<?= e((string) asset_version('folge.css')) ?>">
<header class="kopf">
  <p><a href="/pino#folgen">← Pino und Serie</a></p>
  <h1 class="titel-1">Folge <?= $folgeNr ?> · <?= e($folge['titel']) ?></h1>
  <nav class="sprungliste" aria-label="Abschnitte">
    <a href="#kurzfassung">Kurzfassung</a>
    <a href="#drehbuch">Drehbuch &amp; Storyboard</a>
    <a href="#assets">Assets</a>
  </nav>
</header>

<section class="abschnitt" id="kurzfassung">
  <h2 class="titel-2">1 · Kurzfassung</h2>
  <?php if ($folgeNr === 1): ?>
    <p class="karte folge-kurz">Mina bringt Wimpel zum Hoffest, als das Vorderrad ihres Bollerwagens zu klackern beginnt. Mit Pino und Riko findet sie Hilfe bei Jan. In seiner Werkstatt entdecken sie, dass die Bohrung im alten Rad oval geworden ist. Jan baut ein passendes Ersatzrad ein und der Wagen rollt rechtzeitig zum Fest.</p>
  <?php else: ?>
    <p class="karte folge-kurz"><?= e($folge['text']) ?></p>
  <?php endif; ?>
</section>

<section class="abschnitt" id="drehbuch">
  <div class="abschnitt__kopf">
    <h2 class="titel-2">2 · Drehbuch &amp; Storyboard</h2>
    <a href="/eintrag/storyboard/neu?folge=<?= $folgeNr ?>&amp;nr=<?= (int) $naechsteNr ?>">Storyboard-Bild hinzufügen</a>
  </div>
  <p class="gedaempft" id="storyboard">Links das Drehbuch, rechts die passende Einstellung. Beim Hochladen ordnet das Feld „Zeit im Film“ das Bild der Startsekunde zu, z. B. 00:08. Sprechblasen übernehmen den Dialog aus dem Drehbuch. Die Skizzen dienen als Arbeitsbilder und werden durch zugeordnete eigene Bilder ersetzt.</p>
  <?php if ($abschnitte): ?>
    <table role="table" class="folge-tabelle" aria-label="Drehbuch und Storyboard nach Sekunden">
      <thead role="rowgroup"><tr role="row"><th role="columnheader" scope="col">Zeit</th><th role="columnheader" scope="col">Bild und Handlung</th><th role="columnheader" scope="col">Ton / Dialog</th><th role="columnheader" scope="col">Storyboard</th></tr></thead>
      <?php foreach ($abschnitte as $abschnitt): ?>
        <tbody role="rowgroup">
          <tr role="row" class="folge-szenentitel"><th role="rowheader" scope="rowgroup" colspan="4"><?= e($abschnitt['titel']) ?></th></tr>
          <?php foreach ($abschnitt['zeilen'] as [$zeit, $handlung, $ton]): ?>
            <?php $sprache = preg_match('/^([^:]+):\s*„(.+)“\.?$/u', $ton, $rede) === 1; $nummer = str_replace(':', '-', $zeit); ?>
            <tr role="row" class="folge-einstellung" id="sek-<?= e($nummer) ?>">
              <th role="rowheader" scope="row"><a href="#sek-<?= e($nummer) ?>"><?= e($zeit) ?></a></th>
              <td role="cell" class="folge-handlung"><?= e($handlung) ?></td>
              <td role="cell" class="folge-ton"><?= e($ton) ?></td>
              <td role="cell" class="folge-story">
                <?php foreach ($bilderNachZeit[$zeit] ?? [] as $panel): $panelKarte($panel); endforeach; ?>
                <?php if (!array_filter($bilderNachZeit[$zeit] ?? [], static fn (array $panel): bool => $panel['bild'] !== '')): ?>
                  <?php if ($folgeNr === 1): ?>
                    <figure class="folge-panel"><?= pino_skizze((int) substr($zeit, 0, 2) * 60 + (int) substr($zeit, 3)) ?></figure>
                  <?php else: ?><span class="folge-bildnotiz">Bild offen</span><?php endif; ?>
                <?php endif; ?>
                <?php if ($sprache): ?>
                  <p class="folge-sprechblase"><strong><?= e($rede[1]) ?></strong><span>„<?= e($rede[2]) ?>“</span></p>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php endforeach; ?>
    </table>
  <?php elseif ($drehbuch !== ''): ?>
    <div class="markdown"><?= $drehbuch ?></div>
  <?php else: ?>
    <p class="leer">Noch kein Drehbuch vorhanden.</p>
  <?php endif; ?>
  <?php if ($ohneZeit): ?>
    <details class="karte folge-ablage"><summary>Storyboard-Bilder ohne passende Startsekunde (<?= count($ohneZeit) ?>)</summary>
      <p class="gedaempft">Gespeicherte Bilder bleiben erhalten. Trage unter „Bearbeiten“ die Startsekunde ein, um ein Bild zuzuordnen.</p>
      <?php foreach ($ohneZeit as $panel): $panelKarte($panel); endforeach; ?>
    </details>
  <?php endif; ?>
  <?php if ($regie !== ''): ?>
    <details class="karte folge-ablage"><summary>Regiehinweise zum Drehbuch</summary><div class="markdown"><?= $regie ?></div></details>
  <?php endif; ?>
</section>

<section class="abschnitt" id="assets">
  <h2 class="titel-2">3 · Assets</h2>
  <?php if ($folgeNr === 1): ?>
    <?php foreach (['Charaktere' => $figuren, 'Schauplätze' => $orte, 'Requisiten' => $requisiten] as $gruppe => $assets): ?>
      <h3 class="titel-3"><?= e($gruppe) ?></h3>
      <ul class="folge-assets">
        <?php foreach ($assets as [$name, $beschreibung, $bild]): ?>
          <li class="karte folge-asset">
            <?php if ($bild !== null && repo_datei($bild) !== null): ?>
              <a href="<?= e(datei_url($bild)) ?>"><img src="<?= e(datei_url($bild)) ?>" alt="<?= e('Referenz: ' . $name) ?>" loading="lazy" decoding="async"></a>
            <?php endif; ?>
            <strong><?= e($name) ?></strong>
            <span class="gedaempft"><?= e($beschreibung) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
  <?php endif; ?>
  <details class="karte folge-ablage" id="moodboard">
    <summary>Vorhandene Referenzen und Notizen (<?= count($board) ?>)</summary>
    <p><a href="/eintrag/folgenboard/neu?folge=<?= $folgeNr ?>&amp;art=Bild">Bild oder Notiz hinzufügen</a></p>
    <div class="moodboard">
      <?php foreach ($board as $m): ?>
        <figure class="moodboard__eintrag<?= $m['bild'] === '' ? ' moodboard__eintrag--notiz' : '' ?>">
          <?php if ($m['bild'] !== ''): ?>
            <a href="/upload/folgenboard/<?= (int) $m['id'] ?>/bild"><img src="/upload/folgenboard/<?= (int) $m['id'] ?>/bild" alt="<?= e($m['titel'] ?: $m['art']) ?>" loading="lazy"></a>
          <?php endif; ?>
          <figcaption>
            <span class="abzeichen"><?= e($m['art']) ?></span>
            <?php if ($m['titel'] !== ''): ?><strong><?= e($m['titel']) ?></strong><?php endif; ?>
            <?php if ($m['notiz'] !== ''): ?><span><?= nl2br(e($m['notiz'])) ?></span><?php endif; ?>
            <a href="/eintrag/folgenboard/<?= (int) $m['id'] ?>">Bearbeiten</a>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </details>
</section>
