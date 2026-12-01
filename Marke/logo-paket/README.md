# LayerLokal · Logo-Paket

Alle Logo-Dateien für Website, App, Social Media und Druck, erzeugt aus dem Designsystem „Nachbarschaft“ (Bildmarke, Wortmarke in Manrope ExtraBold, Slogan in Manrope SemiBold). Einen Überblick gibt `uebersicht.png`.

**Nicht von Hand ändern.** Neu erzeugen mit:

```
python3 docs/design/designsystem/werkzeuge/logo_paket.py
```

## Varianten

| Datei-Name | Aufbau | Einsatz |
| --- | --- | --- |
| `bildmarke` | Standortnadel aus Schichten, quadratisch | Profilbilder, Stempel, ab 20 px |
| `horizontal` | Nadel + Schriftzug nebeneinander | **Standard**: Website-Kopf, E-Mail-Signatur, Briefkopf |
| `horizontal-slogan` | wie horizontal, mit „Dein Viertel druckt.“ | Startseite, Flyer, Präsentationen |
| `vertikal` | Nadel über dem Schriftzug | T-Shirt, Tasse, Aufkleber, quadratische Flächen |
| `vertikal-slogan` | wie vertikal, mit Slogan | Plakat, Merchandise, Messe |
| `wortmarke` | nur Schriftzug | App-Kopfzeile, enge Stellen |

## Farben

| Name | Farben | Grund |
| --- | --- | --- |
| `farbig` | „Layer“ #2b211b, „Lokal“ + Nadel #b5502f, Slogan #6b5a4e | heller Grund (Creme #fbf6ef oder Weiß) |
| `negativ` | „Layer“ #f5ebe0, „Lokal“ + Nadel #e0805e, Slogan #c2b2a3 | dunkler Grund (#1f1915) |
| `dunkel` | alles #2b211b | einfarbiger Druck, Stempel, Gravur |
| `weiss` | alles #ffffff | auf Terrakotta oder Fotos |
| `terrakotta` | alles #b5502f | einfarbiger Druck in Markenfarbe (Stick, Siebdruck) |

Das Loch in der Nadel ist echt ausgespart (transparent) — die Logos funktionieren auf jedem Grund.

## Ordner

- `vektor/svg/` — für Web und zum Weiterbearbeiten (Figma, Canva, Inkscape). Erste Wahl, wo möglich.
- `vektor/pdf/` — für Druckereien (Visitenkarten, Flyer, Merchandise).
- `png/<variante>/` — transparente Pixelbilder in mehreren Breiten (Bildmarke 32–1024 px, Logos 256/512–2048 px). Für Word, PowerPoint, Social Media.
- `web/` — Favicons und Web-App-Icons. Inhalt nach `public/` kopieren und `einbinden.html` in den `<head>` übernehmen.
  - `favicon.svg`, `favicon.ico` (16/32/48) — vereinfachte Nadel, damit sie im Browser-Tab noch lesbar ist
  - `apple-touch-icon.png` (180), `android-chrome-192/512.png`, `maskable-512.png`, `site.webmanifest`
- `app/` — App-Icons: `app-store-1024.png` (iOS), `play-store-512.png` (Google Play), `android/mipmap-*` (Launcher normal, rund, adaptiver Vordergrund + Monochrom für Android 13) und `android/values/ic_launcher_background.xml`.
- `social/` — `og-bild-1200x630.png` (Link-Vorschau in WhatsApp, LinkedIn, Facebook), `banner-1500x500.png` (Titelbild), `profilbild-800.png` (wird rund beschnitten).

## Regeln (aus dem Designsystem)

- Schutzzone rundum mindestens 1/8 der Logohöhe.
- Mindestgröße: horizontales Logo 24 px hoch, Bildmarke 20 px. Darunter das Favicon verwenden.
- Nicht verzerren, nicht drehen, keine Schatten, keine anderen Farben als oben.
- Schreibweise im Text immer **LayerLokal**.
