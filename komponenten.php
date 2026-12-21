<?php
require __DIR__ . '/db.php';

// Abfrage 1 als Grundlage: alle Komponenten mit ihrem Typ (JOIN)
$sql = 'SELECT komponente.komponente_id, komponente.name, komponente.beschreibung,
               komponente.preis, komponente.lagerbestand, komponente.bild,
               komponente.vegan, komponente.glutenfrei, komponente.enthaelt_nuesse,
               komponententyp.typ_id, komponententyp.name AS typ
        FROM komponente
        INNER JOIN komponententyp ON komponente.typ_id = komponententyp.typ_id';

// Filter aus der URL lesen, z.B. komponenten.php?typ=2
// filter_input gibt nur eine ganze Zahl zurück, sonst false oder null
$typ = filter_input(INPUT_GET, 'typ', FILTER_VALIDATE_INT);

$params = [];
if ($typ) {
    $sql .= ' WHERE komponente.typ_id = ?';   // Wert als Parameter, nie direkt in den SQL-Text
    $params[] = $typ;
}
$sql .= ' ORDER BY komponententyp.typ_id, komponente.name';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$komponenten = $stmt->fetchAll();

// Für die Anzeige nach Typ gruppieren: "Form" => [Komponenten], "Boden" => [...]
$gruppen = [];
foreach ($komponenten as $k) {
    $gruppen[$k['typ']][] = $k;
}

// Alle Typen für die Filter-Knöpfe oben auf der Seite
$typen = db()->query('SELECT typ_id, name FROM komponententyp ORDER BY typ_id')->fetchAll();

// Rückmeldung nach Speichern oder Löschen (kommt über die URL zurück)
$meldungen = [
    'neu'         => 'Die Komponente wurde hinzugefügt.',
    'gespeichert' => 'Die Änderungen wurden gespeichert.',
    'geloescht'   => 'Die Komponente wurde gelöscht.',
    'verwendet'   => 'Diese Komponente steckt in mindestens einem Kuchen und kann darum nicht gelöscht werden.',
];
$meldung = $meldungen[$_GET['meldung'] ?? ''] ?? null;

$titel = 'Komponenten';
require __DIR__ . '/header.php';
?>
    <h1>Komponenten <em>im Cakekit</em></h1>

    <?php if ($meldung): ?>
        <p class="meldung"><?= htmlspecialchars($meldung) ?></p>
    <?php endif; ?>

    <!-- Filter nach Typ: jeder Knopf ist ein Link mit ?typ=... in der URL (GET) -->
    <nav class="filter">
        <a href="komponenten.php" class="<?= $typ ? '' : 'aktiv' ?>">Alle</a>
        <?php foreach ($typen as $t): ?>
            <a href="komponenten.php?typ=<?= (int)$t['typ_id'] ?>"
               class="<?= $typ === (int)$t['typ_id'] ? 'aktiv' : '' ?>"><?= htmlspecialchars($t['name']) ?></a>
        <?php endforeach; ?>
    </nav>

    <p class="werkzeuge">
        <a class="button" href="komponente_form.php">+ Neue Komponente</a>
        <input type="search" id="suche" placeholder="Komponente suchen …" aria-label="Komponente suchen">
        <span id="anzahl"><?= count($komponenten) ?> Einträge</span>
    </p>

    <table id="daten" class="komponenten-tabelle">
        <thead>
            <tr>
                <th>Bild</th><th>Komponente</th><th>Preis</th><th>Lager</th><th>Aktionen</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($gruppen as $typName => $liste): ?>
                <!-- Zwischenzeile pro Typ, damit man die Gruppen besser sieht -->
                <tr class="gruppe">
                    <td colspan="5"><?= htmlspecialchars($typName) ?> <span>(<?= count($liste) ?>)</span></td>
                </tr>
                <?php foreach ($liste as $k): ?>
                    <tr>
                        <td class="bild">
                            <?php if ($k['bild'] && is_file(__DIR__ . '/images/' . $k['bild'])): ?>
                                <!-- Formen ganz zeigen (contain), Fotos füllen das Feld aus (cover) -->
                                <img src="images/<?= htmlspecialchars($k['bild']) ?>" alt="<?= htmlspecialchars($k['name']) ?>"
                                     class="<?= (int)$k['typ_id'] === 1 ? 'ganz' : '' ?>">
                            <?php else: ?>
                                <span class="kein-bild">kein Bild</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($k['name']) ?></strong>
                            <span class="id">Nr. <?= (int)$k['komponente_id'] ?></span>
                            <?php if ($k['beschreibung']): ?>
                                <br><span class="beschreibung"><?= htmlspecialchars($k['beschreibung']) ?></span>
                            <?php endif; ?>
                            <?php
                            // Eigenschaften als kleine Hinweise unter dem Namen
                            $eigenschaften = [];
                            if ($k['vegan'])           { $eigenschaften[] = 'vegan'; }
                            if ($k['glutenfrei'])      { $eigenschaften[] = 'glutenfrei'; }
                            if ($k['enthaelt_nuesse']) { $eigenschaften[] = 'enthält Nüsse'; }
                            ?>
                            <?php if ($eigenschaften): ?>
                                <br>
                                <?php foreach ($eigenschaften as $e): ?>
                                    <span class="eigenschaft"><?= $e ?></span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                        <td class="zahl preis">CHF <?= htmlspecialchars($k['preis']) ?></td>
                        <td class="zahl">
                            <?php if ($k['lagerbestand'] < 1): ?>
                                <span class="ausverkauft">ausverkauft</span>
                            <?php else: ?>
                                <?= (int)$k['lagerbestand'] ?>
                            <?php endif; ?>
                        </td>
                        <td class="aktionen-zelle">
                            <a class="button hell" href="komponente_form.php?id=<?= (int)$k['komponente_id'] ?>">Bearbeiten</a>
                            <!-- Löschen nur per POST-Formular, nie über einen Link -->
                            <!-- Die Nachfrage vor dem Löschen macht js/main.js (Klasse loeschen-form) -->
                            <form class="inline loeschen-form" method="post" action="komponente_loeschen.php">
                                <input type="hidden" name="id" value="<?= (int)$k['komponente_id'] ?>">
                                <button type="submit" class="loeschen">Löschen</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="index.php">← Zur Startseite</a></p>
<?php require __DIR__ . '/footer.php'; ?>
