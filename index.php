<?php
require __DIR__ . '/db.php';

// Kennzahlen für die drei Kacheln: jeweils die Anzahl Zeilen einer Tabelle
$anzahl = [
    'komponenten'  => db()->query('SELECT COUNT(*) FROM komponente')->fetchColumn(),
    'kuchen'       => db()->query('SELECT COUNT(*) FROM kuchen')->fetchColumn(),
    'bestellungen' => db()->query('SELECT COUNT(*) FROM bestellung')->fetchColumn(),
];

// Abfrage 6 aus der Doku: Anzahl Komponenten und Durchschnittspreis pro Typ (JOIN + GROUP BY)
// LEFT JOIN, damit auch ein Typ ohne Komponenten in der Liste steht (dann mit Anzahl 0)
$typen = db()->query('SELECT komponententyp.typ_id, komponententyp.name AS typ,
                             COUNT(komponente.komponente_id) AS anzahl,
                             ROUND(AVG(komponente.preis), 2) AS durchschnitt
                      FROM komponententyp
                      LEFT JOIN komponente ON komponente.typ_id = komponententyp.typ_id
                      GROUP BY komponententyp.typ_id, komponententyp.name
                      ORDER BY komponententyp.typ_id')->fetchAll();

$titel = 'Start';
require __DIR__ . '/header.php';
?>
    <section class="hero">
        <h1>Dein Kuchen, Schicht für <em>Schicht</em></h1>
        <p>Bei Cakekit stellst du deinen Kuchen aus über 50 Komponenten selbst zusammen:
           Form, Boden, Füllung, Glasur und Dekoration. Wir liefern ein Backpaket mit allen
           Zutaten portioniert und einer passenden Anleitung.</p>
        <p><a class="button" href="bestellung_neu.php">Jetzt Kuchen zusammenstellen</a></p>
    </section>

    <div class="kacheln">
        <a class="kachel" href="komponenten.php">
            <span class="zahl"><?= (int)$anzahl['komponenten'] ?></span> Komponenten
        </a>
        <a class="kachel" href="kuchen.php">
            <span class="zahl"><?= (int)$anzahl['kuchen'] ?></span> Kuchen
        </a>
        <a class="kachel" href="bestellungen.php">
            <span class="zahl"><?= (int)$anzahl['bestellungen'] ?></span> Bestellungen
        </a>
    </div>

    <h2>Sortiment nach Typ</h2>
    <table>
        <tr>
            <th>Typ</th><th>Anzahl</th><th>Ø Preis (CHF)</th>
        </tr>
        <?php foreach ($typen as $t): ?>
            <tr>
                <!-- Der Link öffnet die Komponenten, gefiltert nach diesem Typ -->
                <td><a href="komponenten.php?typ=<?= (int)$t['typ_id'] ?>"><?= htmlspecialchars($t['typ']) ?></a></td>
                <td class="zahl"><?= (int)$t['anzahl'] ?></td>
                <td class="zahl"><?= htmlspecialchars($t['durchschnitt'] ?? '–') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php require __DIR__ . '/footer.php'; ?>
