<?php
$farbnamen = ['farbig' => 'Farbig', 'negativ' => 'Negativ', 'dunkel' => 'Einfarbig dunkel', 'weiss' => 'Weiß', 'terrakotta' => 'Terrakotta'];
$variantenText = [
    'horizontal' => 'Standard: Website, E-Mail-Signatur, Briefkopf',
    'horizontal-slogan' => 'Mit „Dein Viertel druckt.“ – Flyer, Präsentationen',
    'vertikal' => 'Quadratische Flächen: T-Shirt, Aufkleber',
    'vertikal-slogan' => 'Plakat, Merchandise, Messe',
    'bildmarke' => 'Nur die Nadel: Profilbilder, ab 20 px',
    'wortmarke' => 'Nur der Schriftzug: enge Stellen',
];
$reihenfolge = array_keys($variantenText);
$rang = static fn (string $n): int => ($i = array_search($n, $reihenfolge, true)) === false ? 99 : (int) $i;
usort($varianten, static fn ($a, $b) => $rang($a['name']) <=> $rang($b['name']));
$farben = [
    ['Terrakotta', '#b5502f', 'Marke, Hauptaktion'], ['Terrakotta kräftig', '#93401f', 'Links, Akzenttext'],
    ['Creme', '#fbf6ef', 'Seitengrund'], ['Tinte', '#2b211b', 'Text'], ['Tinte gedämpft', '#6b5a4e', 'Metadaten'],
    ['Salbei', '#3f6b4a', 'nur „verfügbar/erledigt“'], ['Senf', '#8a5a00', 'Warnung'],
    ['Schicht 1', '#f3d2c1', 'Schichtmotiv'], ['Schicht 2', '#e8b49a', 'Schichtmotiv'],
];
/** Listeneintrag mit kleiner Vorschau beim Darüberfahren (für SVG und PDF dieselbe SVG-Vorlage). */
if (!function_exists('logo_listeneintrag')) {
    function logo_listeneintrag(array $d): string
    {
        $basis = pathinfo($d['name'], PATHINFO_FILENAME);
        $svg = 'Marke/logo-paket/vektor/svg/' . $basis . '.svg';
        $grund = str_contains($basis, 'negativ') ? 'dunkel' : (str_contains($basis, 'weiss') ? 'terrakotta' : 'hell');
        $vorschau = repo_datei($svg) !== null
            ? '<span class="logo-pop logo-pop--' . $grund . '" aria-hidden="true"><img src="' . e(datei_url($svg)) . '" alt="" loading="lazy"></span>'
            : '';
        return '<li><a href="' . e(datei_url($d['pfad'], true)) . '">' . e($d['name']) . '</a>' . $vorschau . '</li>';
    }
}
?>
<header class="kopf">
  <h1 class="titel-1">Marke und Logos</h1>
  <p>Designsystem „Nachbarschaft“. Die Marke heißt immer genau <strong>LayerLokal</strong>, Slogan „Dein Viertel druckt.“</p>
  <div class="aktionen">
    <?php if ($zip): ?><a class="knopf knopf--haupt" href="/marke.zip">Komplettes Markenpaket als ZIP</a><?php endif; ?>
    <a class="knopf" href="<?= e(datei_url('Marke/logo-paket/uebersicht.png')) ?>">Logo-Übersicht ansehen</a>
    <a class="knopf" href="/dateien?pfad=Marke">Alle Markendateien</a>
  </div>
</header>

<section class="abschnitt">
  <h2 class="titel-2">Logos</h2>
  <p class="gedaempft">Klick auf eine Größe lädt das PNG mit transparentem Hintergrund. „Negativ“ ist für dunklen Grund, „Weiß“ für Terrakotta oder Fotos. Für Druckereien die PDF-, für Canva und Figma die SVG-Dateien nehmen.</p>
  <div class="logo-raster">
    <?php foreach ($varianten as $v): $vorschau = $v['farben']['farbig'] ?? reset($v['farben']); ?>
      <article class="karte logo-karte">
        <div class="logo-karte__bild"><img src="<?= e(vorschau_url((string) end($vorschau))) ?>" alt="Logo <?= e($v['name']) ?>" loading="lazy"></div>
        <h3 class="titel-3"><?= e($v['name']) ?></h3>
        <p class="hinweis"><?= e($variantenText[$v['name']] ?? '') ?></p>
        <dl class="downloads">
          <?php foreach ($farbnamen as $farbe => $farbname): if (empty($v['farben'][$farbe])) { continue; } ?>
            <div><dt><?= e($farbname) ?></dt><dd>
              <?php foreach ($v['farben'][$farbe] as $px => $pfad): ?><a href="<?= e(datei_url($pfad, true)) ?>"><?= (int) $px ?> px</a><?php endforeach; ?>
            </dd></div>
          <?php endforeach; ?>
        </dl>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<div class="zwei-spalten">
  <section class="karte">
    <h2 class="titel-3">Vektor (SVG)</h2>
    <ul class="dateiliste logo-liste"><?php foreach ($svgs as $d) { echo logo_listeneintrag($d); } ?></ul>
  </section>
  <section class="karte">
    <h2 class="titel-3">Druck (PDF)</h2>
    <ul class="dateiliste logo-liste"><?php foreach ($pdfs as $d) { echo logo_listeneintrag($d); } ?></ul>
  </section>
</div>

<?php if ($social): ?>
<section class="abschnitt">
  <h2 class="titel-2">Social-Media-Grafiken</h2>
  <div class="galerie">
    <?php foreach ($social as $d): ?>
      <figure><a href="<?= e(datei_url($d['pfad'])) ?>"><img src="<?= e(vorschau_url($d['pfad'])) ?>" alt="" loading="lazy"></a>
        <figcaption><a href="<?= e(datei_url($d['pfad'], true)) ?>"><?= e($d['name']) ?></a></figcaption></figure>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="abschnitt">
  <h2 class="titel-2">Farben und Schrift</h2>
  <div class="farben">
    <?php foreach ($farben as [$name, $hex, $einsatz]): ?>
      <div class="farbe"><span class="farbe__feld" data-farbe="<?= e($hex) ?>"></span><strong><?= e($name) ?></strong><button type="button" class="link-knopf" data-kopieren="<?= e($hex) ?>"><?= e($hex) ?></button><span class="hinweis"><?= e($einsatz) ?></span></div>
    <?php endforeach; ?>
  </div>
  <p>Schrift: <strong>Manrope</strong> (frei nutzbar, SIL Open Font License). <a href="<?= e(datei_url('Marke/fonts/Manrope-Variable.woff2', true)) ?>">Schriftdatei laden</a> · <a href="https://fonts.google.com/specimen/Manrope" target="_blank" rel="noopener">Manrope bei Google Fonts</a> (für Canva und Word).</p>
</section>

<?php foreach ([['Wellenmuster', $muster], ['Kategorie-Illustrationen', $kategorien], ['Icons', $icons]] as [$ueberschrift, $liste]): if (!$liste) { continue; } ?>
<section class="abschnitt">
  <h2 class="titel-2"><?= e($ueberschrift) ?></h2>
  <div class="galerie galerie--klein<?= $ueberschrift === 'Icons' ? ' galerie--icons' : '' ?>">
    <?php foreach ($liste as $d): ?>
      <figure><a href="<?= e(datei_url($d['pfad'], true)) ?>" title="<?= e($d['name']) ?> herunterladen"><img src="<?= e(datei_url($d['pfad'])) ?>" alt="" loading="lazy"></a>
        <figcaption><?= e(pathinfo($d['name'], PATHINFO_FILENAME)) ?></figcaption></figure>
    <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>
