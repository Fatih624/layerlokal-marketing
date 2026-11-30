# Pino · das Original

Das ist der Ur-Pino: die verbindliche Vorlage für die Figur. Alle anderen Fassungen leiten sich von ihm ab, also das Erklärvideo, die 3D-Konzepte, das Blender-Modell und künftige Posen. Wenn zwei Fassungen voneinander abweichen, gilt diese hier.

![Pino · das Original](pino-original-uebersicht.png)

## Dateien

| Datei | Wofür |
| --- | --- |
| `pino-original.svg` | Die Vektorfigur, die Quelle für alles. Lässt sich in Inkscape, Illustrator, Figma oder im Browser öffnen und beliebig groß skalieren. |
| `pino-original-512.png`, `pino-original-1024.png` | Fertige Bilder mit durchsichtigem Hintergrund für Präsentationen, Social Media und Flyer. |
| `pino-original-uebersicht.png` | Übersichtsblatt mit Pino, Logo und Farben. |
| `gesten/` | Pino in 8 Gesten, jeweils als SVG und PNG (1024 px, durchsichtig). |
| `pino-gesten-uebersicht.png` | Übersichtsblatt aller Gesten. |
| `werkzeuge/gesten.py` | Erzeugt die Gesten aus dem Original. Neue Gesten hier eintragen und mit `python3 werkzeuge/gesten.py` neu erzeugen. |

## So ist Pino gebaut

- **Körper:** die 8 Druckschichten der LayerLokal-Bildmarke. Die Maße sind 1:1 aus dem Logo übernommen und fünffach vergrößert. Pino und Logo sind also dieselbe Form.
- **Auge:** sitzt genau an der Stelle des Logo-Auges. Es ist ein Glubschauge mit Pupille und Glanzpunkt.
- **Gesicht:** offener, freundlicher Mund und zwei Wangen auf der vierten Schicht von oben.
- **Arme und Beine:** dünn, mit runden Händen und Füßen, wie in den 3D-Konzepten.
- **Stil:** flach, ohne Verläufe, wie das Logo.

## Farben

Nur Farben aus dem Designsystem Nachbarschaft:

| Teil | Token | Wert |
| --- | --- | --- |
| Körper | `terrakotta` | #b5502f |
| Arme, Beine | `terrakotta-strong` | #93401f |
| Augapfel, Glanzpunkt | `surface` | #fbf6ef |
| Pupille, Mund | `ink` | #2b211b |
| Wangen | `schicht-2` | #e8b49a |

## Ebenen in der SVG

Jedes Teil hat einen eigenen Namen. So kann man Gesichter und Posen austauschen, ohne den Körper anzufassen: `schatten`, `beine`, `arme`, `schichten` (`schicht-1` unten bis `schicht-8` oben), `wangen`, `mund` und `auge` (mit `augapfel`, `pupille` und `glanzpunkt`).

## Regeln für neue Posen

- Die Schichten bleiben in Form und Reihenfolge erhalten. Beim Hüpfen dürfen sie wie eine Ziehharmonika auseinander- und zusammenrücken.
- Pino hat immer genau ein Auge.
- Keine neuen Farben.

## Gesten

![Pino · Gesten](pino-gesten-uebersicht.png)

| Geste | Wofür im Erklärvideo |
| --- | --- |
| winken | Begrüßung („Hi, ich bin Pino“) und Schluss |
| zeigen | zeigt auf Formular, Anfrage oder Knopf |
| jubeln | Freude nach „Eingetragen“, „Angenommen“ und bei der Münze |
| staunen | Überraschung, z. B. wenn eine Anfrage reinkommt |
| kichern | locker und verschmitzt, für Zwischenmomente |
| schüchtern | erster Auftritt, bevor er sich vorstellt |
| sauer | Problem-Szene, z. B. der stillstehende Drucker |
| stolz | Vorteile und Schlussbild |

Der Körper ist bei allen Gesten unverändert. Es ändern sich nur Arme, Beine, Auge, Mund und Wangen.
