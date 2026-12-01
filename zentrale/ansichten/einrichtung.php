<h1 class="titel-2">Zentrale einrichten</h1>
<p>Lege jetzt das Passwort für euch beide fest. Den Einrichtungscode findest du im Hostinger-Dateimanager in der Datei <code>einrichtungscode.txt</code> im Ordner:</p>
<p class="pfad"><code><?= e($ordner) ?></code></p>
<?php if ($fehler !== ''): ?><p class="meldung meldung--fehler" role="alert"><?= e($fehler) ?></p><?php endif; ?>
<form method="post" action="/einrichtung" class="stapel">
  <?= csrf_feld() ?>
  <label class="feld"><span class="label">Einrichtungscode</span>
    <input name="code" autocomplete="off" required maxlength="8" spellcheck="false"></label>
  <label class="feld"><span class="label">Passwort</span>
    <input type="password" name="passwort" autocomplete="new-password" minlength="12" required>
    <span class="hinweis">Mindestens 12 Zeichen.</span></label>
  <label class="feld"><span class="label">Passwort wiederholen</span>
    <input type="password" name="passwort2" autocomplete="new-password" minlength="12" required></label>
  <button class="knopf knopf--haupt" type="submit">Passwort festlegen</button>
</form>
