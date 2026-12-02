# Marketing-Zentrale (marketing.layerlokal.de)

Passwortgeschützte Website für das LayerLokal-Marketing. Sie zeigt den Inhalt dieses Repos (Logos, Pino, Konzepte, Videos) zum Ansehen und Herunterladen. Bearbeiten kann man dort:

- **Ausgaben** mit Beleg, Summen nach Monat und Kategorie, CSV-Export für Excel
- **Social Media**: Kanäle und Posting-Plan
- **Erklärvideos**: Links (YouTube wird direkt abgespielt) und Stand
- **Moodboard**: Bilder hochladen, Bereich und Notiz. Die Bereiche folgen der FLOW-Formel (Formen, Licht und Farbe, Oberfläche, Welt und Kamera)
- **Pino und Serie**: Sparte **Charaktere** mit Unterkategorien je Figur (Zielbilder, Haare, Gesicht und Mimik, Meshy-Vorlagen, 3D-Modell, Rig und Bewegung …), festgelegt in `Pino-Produktion/Assets/Charaktere/katalog.json` mit lesbaren Titeln und Start-Ampel. Dateien im Figurenordner, die dort fehlen, landen unter „Noch nicht einsortiert“. Dazu Orte, Konzepte und weitere Figuren.
- **Ampel und Typ** an jeder Datei: Grün (besonders gut, vorne, volle Farbe), Gelb (weiterverfolgen, leicht blass), Rot (ignorieren, ausgegraut, hinten). Klick speichert sofort (Tabelle `ampel`, gilt pro Datei überall), nochmal klicken hebt auf. Filter nach Bild, Video, 3D, Dokument und „Rote ausblenden“.
- **Eigene Dateien** unter „Pino und Serie“: „Datei hinzufügen“ bei jeder Figur, Unterkategorie und jedem Bereich (Bild, Video, PDF bis 200 MB; Tabelle `figurdateien`, Dateien im privaten Ordner). Hochgeladenes lässt sich bearbeiten und löschen. Jede Datei (aus dem Repo oder hochgeladen) lässt sich über ⋯ → „Archivieren“ aus dem Weg räumen, rote Dateien eines Bereichs auf einmal über „Rote archivieren“. Archiviertes steht im Reiter **Archiv** (`/archiv`, Tabelle `archiv`), sortiert nach Herkunft, und lässt sich dort über ⋯ → „Zurückholen“ (oder „Alle zurückholen“) wieder an den alten Platz holen; die Ampel bleibt erhalten. Wirklich aus dem Repo gelöscht werden Dateien nur per Pull Request.
- CSS und JS hängen das Dateidatum als Version an, damit Browser nach jedem Deploy die neue Fassung laden.
- **Folgen** (`/folge/1` usw., festgelegt in `FOLGEN` in `zentrale/lib/seiten.php`): eigenes Moodboard mit Bildern, Zeichnungen und Notizen, eine Zeichenfläche (Maus, Finger, Stift mit Druckstärke) und das Storyboard mit Bild, Zeit, Kamera, Handlung und Ton pro Einstellung. Storyboard-Entwürfe als Bilder in `Pino-Produktion/Folge-01/Storyboard/` erscheinen dort automatisch.
- **Pino und Serie → Stil** (nur ansehen): Art Direction der Serie aus `Pino-Konzepte/Pinos-Stil.md` mit Farben, Referenzbildern und kopierbaren KI-Prompts. Änderungen am Stil in dieser Datei machen.
- **Webseite & Traffic**: Besucher, Herkunft, Kampagnen, Geräte, Lesezeit und der Weg bis zur Anmeldung auf layerlokal.de, dazu ein Baukasten für Kampagnen-Links (Flyer, QR-Code, Bio). Liest `layerlokal-private/statistik.sqlite`, die die Landingpage ohne Cookies und ohne IP-Adressen schreibt (anderer Ort über `statistik_datei` in `zentrale.json`).

Anmeldung: ein gemeinsames Passwort **oder** „Mit Google anmelden“, nur für `layerlokal@gmail.com`.

## Wo liegt was

| Was | Wo |
| --- | --- |
| Programm (PHP 8.1+, SQLite, keine Abhängigkeiten) | `zentrale/` in diesem Repo |
| Weiterleitung aller Adressen über die Anmeldung | `.htaccess` im Repo-Hauptordner |
| Logos, Farben, Schrift (Kopie aus dem App-Repo `docs/design/designsystem`) | `Marke/` |
| Passwort-Hash, Google-Zugang, Datenbank, Uploads, Sitzungen | **nicht im Repo**: Ordner `layerlokal-private/marketing/` neben `public_html` auf dem Webspace |

Das Repo ist öffentlich. Deshalb landen Passwörter, Ausgaben und hochgeladene Bilder nur im privaten Ordner auf dem Server.

## Einrichtung bei Hostinger

1. Subdomain `marketing.layerlokal.de` anlegen, SSL aktivieren, PHP 8.3 wählen.
2. Unter „Erweitert → Git“ dieses Repo (`https://github.com/Fatih624/layerlokal-marketing.git`, Branch `main`) in den Ordner der Subdomain deployen und die automatische Bereitstellung (Webhook) einschalten. Danach ist jede Änderung in `main` nach kurzer Zeit online.
3. `https://marketing.layerlokal.de` öffnen. Die Zentrale legt den privaten Ordner an und darin die Datei `einrichtungscode.txt`. Den Code im Dateimanager ablesen und das Passwort festlegen.
4. Unter „Einstellungen“ optional „Mit Google anmelden“ einrichten. Die Anleitung mit der passenden Weiterleitungs-URI steht dort.

## Sicherung

Den Ordner `layerlokal-private/marketing/` im Dateimanager als ZIP herunterladen. Er enthält alles, was in der Zentrale eingetragen oder hochgeladen wurde.

## Lokal ausprobieren

```
LL_ZENTRALE_PRIVAT=/tmp/zentrale-daten php -S 127.0.0.1:8099 zentrale/dev-router.php
```

## Neue Bereiche

Bearbeitbare Bereiche sind in `zentrale/lib/sammlungen.php` beschrieben (Felder, Pflichtfelder, Auswahllisten). Neue Tabellen in `schema_anlegen()` in `zentrale/lib/grundlagen.php` ergänzen. Galerien im Bereich „Pino und Serie“ stehen in `PINO_ABSCHNITTE` in `zentrale/lib/seiten.php`.
