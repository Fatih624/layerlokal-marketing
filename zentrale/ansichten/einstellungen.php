<header class="kopf"><h1 class="titel-1">Einstellungen</h1></header>
<?php if ($fehler !== ''): ?><p class="meldung meldung--fehler" role="alert"><?= e($fehler) ?></p><?php endif; ?>

<section class="karte">
  <h2 class="titel-3">Mit Google anmelden</h2>
  <p class="status-zeile">
    <?php if ($client_id !== '' && $secret_gesetzt): ?>
      <span class="abzeichen abzeichen--gut">Aktiv</span> Nur <strong><?= e($email) ?></strong> kommt so herein.
    <?php else: ?>
      <span class="abzeichen">Noch nicht eingerichtet</span>
    <?php endif; ?>
  </p>
  <details class="anleitung">
    <summary>So richtest du den Google-Zugang ein</summary>
    <ol>
      <li>Mit <strong><?= e($email) ?></strong> in der <a href="https://console.cloud.google.com/" target="_blank" rel="noopener">Google Cloud Console</a> anmelden und ein Projekt „LayerLokal Marketing“ anlegen.</li>
      <li>Unter „APIs und Dienste → OAuth-Zustimmungsbildschirm“ den Typ „Extern“ wählen, App-Name „LayerLokal Marketing“, Support-E-Mail <?= e($email) ?>. Als Testnutzer <?= e($email) ?> eintragen.</li>
      <li>Unter „Anmeldedaten → Anmeldedaten erstellen → OAuth-Client-ID“ den Typ „Webanwendung“ wählen.</li>
      <li>Autorisierter JavaScript-Ursprung: <code><?= e($ursprung) ?></code></li>
      <li>Autorisierte Weiterleitungs-URI: <code><?= e($redirect_uri) ?></code></li>
      <li>Client-ID und Clientschlüssel unten eintragen und speichern.</li>
    </ol>
  </details>
  <form method="post" action="/einstellungen" class="stapel">
    <?= csrf_feld() ?><input type="hidden" name="aktion" value="google">
    <label class="feld"><span class="label">Erlaubte Google-Adresse</span>
      <input type="email" name="erlaubte_email" value="<?= e($email) ?>" required></label>
    <label class="feld"><span class="label">Client-ID</span>
      <input name="google_client_id" value="<?= e($client_id) ?>" autocomplete="off" spellcheck="false"></label>
    <label class="feld"><span class="label">Clientschlüssel (Client Secret)</span>
      <input type="password" name="google_client_secret" autocomplete="off" placeholder="<?= $secret_gesetzt ? 'gespeichert – leer lassen zum Behalten' : '' ?>">
      <span class="hinweis">Client-ID leeren und speichern schaltet die Google-Anmeldung ab.</span></label>
    <button class="knopf" type="submit">Google-Zugang speichern</button>
  </form>
</section>

<section class="karte">
  <h2 class="titel-3">Passwort ändern</h2>
  <form method="post" action="/einstellungen" class="stapel">
    <?= csrf_feld() ?><input type="hidden" name="aktion" value="passwort">
    <label class="feld"><span class="label">Bisheriges Passwort</span>
      <input type="password" name="alt" autocomplete="current-password" required></label>
    <label class="feld"><span class="label">Neues Passwort</span>
      <input type="password" name="passwort" autocomplete="new-password" minlength="12" required></label>
    <label class="feld"><span class="label">Neues Passwort wiederholen</span>
      <input type="password" name="passwort2" autocomplete="new-password" minlength="12" required></label>
    <button class="knopf" type="submit">Passwort ändern</button>
  </form>
</section>

<section class="karte">
  <h2 class="titel-3">Daten und Sicherung</h2>
  <p>Alles, was ihr hier eintragt oder hochladet, liegt auf dem Webspace außerhalb des öffentlichen Repos:</p>
  <p class="pfad"><code><?= e($ordner) ?></code></p>
  <p class="gedaempft">Für eine Sicherung diesen Ordner im Hostinger-Dateimanager als ZIP herunterladen. Die Ausgaben gibt es zusätzlich als <a href="/ausgaben.csv">CSV-Datei für Excel</a>.</p>
  <p class="gedaempft">Version <?= e(ZENTRALE_VERSION) ?></p>
</section>
