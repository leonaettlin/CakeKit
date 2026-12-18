<?php
require __DIR__ . '/db.php';

// Abfrage 1 als Grundlage: alle Komponenten mit ihrem Typ
$sql = 'SELECT komponente.komponente_id, komponente.name, komponententyp.name AS typ,
               komponente.preis, komponente.lagerbestand, komponente.bild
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

// Alle Typen für die Filter-Links oben auf der Seite
$typen = db()->query('SELECT typ_id, name FROM komponententyp ORDER BY typ_id')->fetchAll();

// Rückmeldung nach Speichern oder Löschen (kommt über die URL zurück)
$meldungen = [
    'neu'       => 'Die Komponente wurde hinzugefügt.',
    'gespeichert' => 'Die Änderungen wurden gespeichert.',
    'geloescht' => 'Die Komponente wurde gelöscht.',
    'verwendet' => 'Diese Komponente steckt in mindestens einem Kuchen und kann darum nicht gelöscht werden.',
];
$meldung = $meldungen[$_GET['meldung'] ?? ''] ?? null;

$titel = 'Komponenten';
require __DIR__ . '/kopf.php';
?>
    <h1>Komponenten <em>im Cakekit</em></h1>

    <?php if ($meldung): ?>
        <p class="meldung"><?= htmlspecialchars($meldung) ?></p>
    <?php endif; ?>

    <nav>
        Filter:
        <a href="komponenten.php" class="<?= $typ ? '' : 'aktiv' ?>">Alle</a>
        <?php foreach ($typen as $t): ?>
            <a href="komponenten.php?typ=<?= (int)$t['typ_id'] ?>"
               class="<?= $typ === (int)$t['typ_id'] ? 'aktiv' : '' ?>"><?= htmlspecialchars($t['name']) ?></a>
        <?php endforeach; ?>
    </nav>

    <p>
        <?= count($komponenten) ?> Komponenten
        &nbsp; <a class="button" href="komponente_form.php">+ Neue Komponente</a>
    </p>

    <table>
        <tr>
            <th>Bild</th><th>ID</th><th>Name</th><th>Typ</th><th>Preis (CHF)</th><th>Lager</th><th>Aktionen</th>
        </tr>
        <?php foreach ($komponenten as $k): ?>
            <tr>
                <td>
                    <?php if ($k['bild'] && is_file(__DIR__ . '/images/' . $k['bild'])): ?>
                        <img src="images/<?= htmlspecialchars($k['bild']) ?>" alt="<?= htmlspecialchars($k['name']) ?>">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($k['komponente_id']) ?></td>
                <td><?= htmlspecialchars($k['name']) ?></td>
                <td><?= htmlspecialchars($k['typ']) ?></td>
                <td class="zahl"><?= htmlspecialchars($k['preis']) ?></td>
                <td class="zahl"><?= htmlspecialchars($k['lagerbestand']) ?></td>
                <td>
                    <a href="komponente_form.php?id=<?= (int)$k['komponente_id'] ?>">Bearbeiten</a>
                    <!-- Löschen nur per POST-Formular, nie über einen Link -->
                    <!-- Die Nachfrage vor dem Löschen macht js/main.js (Klasse loeschen-form) -->
                    <form class="inline loeschen-form" method="post" action="komponente_loeschen.php">
                        <input type="hidden" name="id" value="<?= (int)$k['komponente_id'] ?>">
                        <button type="submit" class="loeschen">Löschen</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="index.php">← Zur Startseite</a></p>
<?php require __DIR__ . '/fuss.php'; ?>
