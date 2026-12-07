<?php
/** Vorlagen für Kundengespräche, geschützt durch den Haupt-Router. */
declare(strict_types=1);

function seite_vertrieb(string $zielgruppe = '', string $format = ''): void
{
    $material = [
        'kunden' => [
            'name' => 'Für Kunden',
            'intro' => 'Vom Foto oder der Idee zum Druck in deiner Nähe.',
            'katalog' => [
                'Ersatz im Alltag' => 'Ein Knopf, eine Abdeckung oder ein Griff fehlt? Foto, Maße und Einsatzzweck helfen bei der Anfrage.',
                'Ordnung und Deko' => 'Individuelle Halter, Schreibtisch-Organizer und kleine Deko können an den vorhandenen Platz angepasst werden.',
                'Ideen und Prototypen' => 'Beschreib die Idee in eigenen Worten oder lade eine vorhandene 3D-Datei hoch. Eine Anfrage ist unverbindlich.',
            ],
            'folien' => [
                'Dein Viertel druckt.' => 'LayerLokal verbindet dich mit Menschen, die in deiner Nähe 3D drucken.',
                'Du brauchst keine 3D-Datei.' => 'Foto, Beschreibung und ungefähre Maße genügen für den Einstieg. Schreib dazu, wie viele Teile du brauchst.',
                'Du entscheidest nach dem Angebot.' => 'Ein Anbieter schaut sich dein Projekt an und klärt Machbarkeit, Material, Zeit und Preis. Frag bei Bedarf nach.',
                'Starte mit einem Teil.' => 'Such dir ein kleines Projekt, an dem du 3D-Druck ausprobieren möchtest. Starte dann deine unverbindliche Anfrage auf LayerLokal.',
            ],
        ],
        'anbieter' => [
            'name' => 'Für Druckanbieter',
            'intro' => 'Lokale Anfragen passend zu deinem Drucker und deiner Zeit.',
            'katalog' => [
                'Einzelteile und Prototypen' => 'Schau nach, ob Material, Bauraum und Details zur Anfrage passen. Frag bei unklaren Maßen oder Belastungen nach.',
                'Kleine Stückzahlen' => 'Gib an, welche Menge du mit deiner aktuellen Kapazität anbieten kannst. Schätze Druckzeit und Nacharbeit mit ein.',
                'Dein Leistungsprofil' => 'Beschreib Drucker, Materialien, Farben und übliche Bearbeitungszeit. Einen genauen Abholort könnt ihr später direkt vereinbaren.',
            ],
            'folien' => [
                'Mach deinen 3D-Drucker lokal sichtbar.' => 'LayerLokal bringt Anfragen von Menschen in deiner Nähe zu Druckanbietern.',
                'Zeig, was du drucken kannst.' => 'Ein kurzes Profil mit Drucker, Materialien und Kapazität hilft Interessierten, das passende Angebot zu finden.',
                'Du wählst die Projekte aus.' => 'Prüf Beschreibung, Maße und Dateien und klär offene Fragen. Biete nur an, was du zuverlässig umsetzen kannst.',
                'Mit einer Anfrage anfangen.' => 'Richte dein Profil ein und probier deinen ersten Auftrag in kleinem Umfang aus.',
            ],
        ],
    ];

    if ($zielgruppe !== '' && !isset($material[$zielgruppe])) {
        fehlerseite(404, 'Diese Verkaufsunterlage gibt es nicht.');
    }

    $titel = $zielgruppe === '' ? 'Kataloge und Folien'
        : ($format === 'katalog' ? 'Katalog' : 'Folien') . ' · ' . $material[$zielgruppe]['name'];
    ansicht('vertrieb', [
        'titel' => $titel,
        'aktiv' => 'vertrieb',
        'material' => $material,
        'zielgruppe' => $zielgruppe,
        'format' => $format,
    ]);
}
