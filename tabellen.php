<?php
// Beschreibung aller 10 Tabellen aus dem ER-Diagramm.
// Die Seiten tabelle.php, eintrag.php und eintrag_loeschen.php arbeiten nur mit dieser Liste.
// Darum können über die URL nur Tabellen und Spalten verwendet werden, die hier stehen (Schutz vor SQL-Injection).
//
// pk       = Primärschlüssel der Tabelle
// anzeige  = so erscheint ein Eintrag in den Auswahllisten anderer Tabellen ({t} wird durch den Tabellennamen ersetzt)
// felder   = alle Spalten ausser dem Primärschlüssel
//   typ:   text, textarea, zahl (ganze Zahl), preis, datum, janein (Checkbox), auswahl (feste Werte), fk (Fremdschlüssel)
//   pflicht => true heisst: darf nicht leer sein (wie NOT NULL in der Datenbank)
//   fk     => Tabelle, auf die der Fremdschlüssel zeigt
//   standard => Wert, der bei einem neuen Eintrag schon im Formular steht

return [
    'komponententyp' => [
        'titel'   => 'Komponententypen',
        'einzahl' => 'Komponententyp',
        'pk'      => 'typ_id',
        'anzeige' => '{t}.name',
        'felder'  => [
            'name' => ['label' => 'Name', 'typ' => 'text', 'pflicht' => true],
        ],
    ],
    'komponente' => [
        'titel'   => 'Komponenten',
        'einzahl' => 'Komponente',
        'pk'      => 'komponente_id',
        'anzeige' => '{t}.name',
        'felder'  => [
            'typ_id'          => ['label' => 'Typ', 'typ' => 'fk', 'fk' => 'komponententyp', 'pflicht' => true],
            'name'            => ['label' => 'Name', 'typ' => 'text', 'pflicht' => true],
            'beschreibung'    => ['label' => 'Beschreibung', 'typ' => 'textarea'],
            'preis'           => ['label' => 'Preis (CHF)', 'typ' => 'preis', 'pflicht' => true],
            'bild'            => ['label' => 'Bild (Dateiname)', 'typ' => 'text'],
            'lagerbestand'    => ['label' => 'Lager', 'typ' => 'zahl', 'pflicht' => true, 'standard' => 0],
            'vegan'           => ['label' => 'Vegan', 'typ' => 'janein'],
            'glutenfrei'      => ['label' => 'Glutenfrei', 'typ' => 'janein'],
            'enthaelt_nuesse' => ['label' => 'Enthält Nüsse', 'typ' => 'janein'],
        ],
    ],
    'anlass' => [
        'titel'   => 'Anlässe',
        'einzahl' => 'Anlass',
        'pk'      => 'anlass_id',
        'anzeige' => '{t}.name',
        'felder'  => [
            'name' => ['label' => 'Name', 'typ' => 'text', 'pflicht' => true],
        ],
    ],
    'kuchen' => [
        'titel'   => 'Kuchen',
        'einzahl' => 'Kuchen',
        'pk'      => 'kuchen_id',
        'anzeige' => '{t}.name',
        'felder'  => [
            'name' => ['label' => 'Name', 'typ' => 'text', 'pflicht' => true],
        ],
    ],
    'kunde' => [
        'titel'   => 'Kunden',
        'einzahl' => 'Kunde',
        'pk'      => 'kunde_id',
        'anzeige' => "CONCAT({t}.vorname, ' ', {t}.nachname)",
        'felder'  => [
            'vorname'  => ['label' => 'Vorname', 'typ' => 'text', 'pflicht' => true],
            'nachname' => ['label' => 'Nachname', 'typ' => 'text', 'pflicht' => true],
            'email'    => ['label' => 'E-Mail', 'typ' => 'text', 'pflicht' => true],
            'strasse'  => ['label' => 'Strasse', 'typ' => 'text', 'pflicht' => true],
            'plz'      => ['label' => 'PLZ', 'typ' => 'text', 'pflicht' => true],
            'ort'      => ['label' => 'Ort', 'typ' => 'text', 'pflicht' => true],
        ],
    ],
    'bestellung' => [
        'titel'   => 'Bestellungen',
        'einzahl' => 'Bestellung',
        'pk'      => 'bestellung_id',
        'anzeige' => "CONCAT('Nr. ', {t}.bestellung_id, ' vom ', DATE_FORMAT({t}.bestelldatum, '%d.%m.%Y'))",
        'felder'  => [
            'kunde_id'     => ['label' => 'Kunde', 'typ' => 'fk', 'fk' => 'kunde', 'pflicht' => true],
            'bestelldatum' => ['label' => 'Bestelldatum', 'typ' => 'datum', 'pflicht' => true],
            'lieferdatum'  => ['label' => 'Lieferdatum', 'typ' => 'datum'],
            'status'       => ['label' => 'Status', 'typ' => 'auswahl', 'pflicht' => true,
                               'werte' => ['offen', 'in Bearbeitung', 'versendet', 'geliefert'], 'standard' => 'offen'],
        ],
    ],
    'rechnung' => [
        'titel'   => 'Rechnungen',
        'einzahl' => 'Rechnung',
        'pk'      => 'rechnung_id',
        'anzeige' => "CONCAT('Rechnung ', {t}.rechnung_id)",
        'felder'  => [
            'bestellung_id'  => ['label' => 'Bestellung', 'typ' => 'fk', 'fk' => 'bestellung', 'pflicht' => true],
            'rechnungsdatum' => ['label' => 'Rechnungsdatum', 'typ' => 'datum', 'pflicht' => true],
            'zahlungsart'    => ['label' => 'Zahlungsart', 'typ' => 'auswahl', 'pflicht' => true,
                                 'werte' => ['TWINT', 'Kreditkarte', 'Banküberweisung', 'Rechnung']],
            'bezahlt'        => ['label' => 'Bezahlt', 'typ' => 'janein'],
        ],
    ],
    'kuchen_komponente' => [
        'titel'   => 'Kuchen – Komponenten',
        'einzahl' => 'Komponente im Kuchen',
        'pk'      => 'kuchen_komponente_id',
        'anzeige' => "CONCAT('Eintrag ', {t}.kuchen_komponente_id)",
        'felder'  => [
            'kuchen_id'     => ['label' => 'Kuchen', 'typ' => 'fk', 'fk' => 'kuchen', 'pflicht' => true],
            'komponente_id' => ['label' => 'Komponente', 'typ' => 'fk', 'fk' => 'komponente', 'pflicht' => true],
            'menge'         => ['label' => 'Menge', 'typ' => 'zahl', 'pflicht' => true, 'standard' => 1],
        ],
    ],
    'kuchen_anlass' => [
        'titel'   => 'Kuchen – Anlässe',
        'einzahl' => 'Anlass für einen Kuchen',
        'pk'      => 'kuchen_anlass_id',
        'anzeige' => "CONCAT('Eintrag ', {t}.kuchen_anlass_id)",
        'felder'  => [
            'kuchen_id' => ['label' => 'Kuchen', 'typ' => 'fk', 'fk' => 'kuchen', 'pflicht' => true],
            'anlass_id' => ['label' => 'Anlass', 'typ' => 'fk', 'fk' => 'anlass', 'pflicht' => true],
        ],
    ],
    'kuchen_bestellung' => [
        'titel'   => 'Kuchen – Bestellungen',
        'einzahl' => 'Kuchen in einer Bestellung',
        'pk'      => 'kuchen_bestellung_id',
        'anzeige' => "CONCAT('Eintrag ', {t}.kuchen_bestellung_id)",
        'felder'  => [
            'bestellung_id' => ['label' => 'Bestellung', 'typ' => 'fk', 'fk' => 'bestellung', 'pflicht' => true],
            'kuchen_id'     => ['label' => 'Kuchen', 'typ' => 'fk', 'fk' => 'kuchen', 'pflicht' => true],
        ],
    ],
];
