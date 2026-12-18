<?php
require __DIR__ . '/db.php';

// Bestellübersicht (Abfrage 5 aus der Doku): Bestellung mit Kunde, Kuchen und Rechnung
// INNER JOIN kunde: jede Bestellung hat genau einen Kunden
// kuchen_bestellung ist die Zwischentabelle (n:m), GROUP_CONCAT listet alle Kuchen einer Bestellung
// LEFT JOIN rechnung: auch Bestellungen ohne Rechnung erscheinen (dann ist bezahlt NULL)
$bestellungen = db()->query('SELECT bestellung.bestellung_id, bestellung.bestelldatum, bestellung.lieferdatum,
                                    bestellung.status, kunde.vorname, kunde.nachname,
                                    GROUP_CONCAT(kuchen.name ORDER BY kuchen.name SEPARATOR ", ") AS kuchen,
                                    rechnung.bezahlt
                             FROM bestellung
                             INNER JOIN kunde ON bestellung.kunde_id = kunde.kunde_id
                             LEFT JOIN kuchen_bestellung ON kuchen_bestellung.bestellung_id = bestellung.bestellung_id
                             LEFT JOIN kuchen ON kuchen_bestellung.kuchen_id = kuchen.kuchen_id
                             LEFT JOIN rechnung ON rechnung.bestellung_id = bestellung.bestellung_id
                             GROUP BY bestellung.bestellung_id, bestellung.bestelldatum, bestellung.lieferdatum,
                                      bestellung.status, kunde.vorname, kunde.nachname, rechnung.bezahlt
                             ORDER BY bestellung.bestelldatum DESC')->fetchAll();

// Datum aus der Datenbank (2026-12-04) im Schweizer Format anzeigen (04.12.2026)
function datum(?string $d): string
{
    return $d ? date('d.m.Y', strtotime($d)) : '–';
}

$titel = 'Bestellungen';
require __DIR__ . '/kopf.php';
?>
    <h1>Bestellungen <em>im Überblick</em></h1>

    <p class="werkzeuge">
        <a class="button" href="tabelle.php?t=bestellung">Bestellungen bearbeiten</a>
        <a class="button" href="tabelle.php?t=kuchen_bestellung">Kuchen zuordnen</a>
        <a class="button" href="tabelle.php?t=rechnung">Rechnungen</a>
        <a class="button" href="tabelle.php?t=kunde">Kunden</a>
    </p>

    <table>
        <tr>
            <th>Nr.</th><th>Bestellt am</th><th>Lieferung</th><th>Kunde</th><th>Kuchen</th><th>Status</th><th>Rechnung</th>
        </tr>
        <?php foreach ($bestellungen as $b): ?>
            <?php
            // bezahlt ist 1, 0 oder NULL (= noch keine Rechnung)
            if ($b['bezahlt'] === null) {
                $rechnung = 'noch keine';
            } elseif ($b['bezahlt']) {
                $rechnung = 'bezahlt';
            } else {
                $rechnung = 'offen';
            }
            ?>
            <tr>
                <td class="zahl"><?= (int)$b['bestellung_id'] ?></td>
                <td><?= datum($b['bestelldatum']) ?></td>
                <td><?= datum($b['lieferdatum']) ?></td>
                <td><?= htmlspecialchars($b['vorname'] . ' ' . $b['nachname']) ?></td>
                <td><?= htmlspecialchars($b['kuchen'] ?? '–') ?></td>
                <td><?= htmlspecialchars($b['status']) ?></td>
                <td><?= $rechnung ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php require __DIR__ . '/fuss.php'; ?>
