<?php
require __DIR__ . '/db.php';

// Abfrage 1 als Grundlage: alle Komponenten mit ihrem Typ
$sql = 'SELECT komponente.komponente_id, komponente.name, komponententyp.name AS typ,
               komponente.preis, komponente.lagerbestand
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
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Cakekit – Komponenten</title>
    <style>
        body  { font-family: Arial, sans-serif; background: #FBF6EE; color: #5E222C; margin: 2rem; }
        h1    { margin-top: 0; }
        nav a { color: #5E222C; margin-right: .8rem; }
        nav a.aktiv { font-weight: bold; text-decoration: none; border-bottom: 3px solid #D8CC8A; }
        table { border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #e3d9c6; padding: .4rem .8rem; text-align: left; }
        th    { background: #D8CC8A; }
        td.zahl { text-align: right; }
    </style>
</head>
<body>
    <h1>Komponenten</h1>

    <nav>
        Filter:
        <a href="komponenten.php" class="<?= $typ ? '' : 'aktiv' ?>">Alle</a>
        <?php foreach ($typen as $t): ?>
            <a href="komponenten.php?typ=<?= (int)$t['typ_id'] ?>"
               class="<?= $typ === (int)$t['typ_id'] ? 'aktiv' : '' ?>"><?= htmlspecialchars($t['name']) ?></a>
        <?php endforeach; ?>
    </nav>

    <p><?= count($komponenten) ?> Komponenten</p>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Typ</th><th>Preis (CHF)</th><th>Lager</th>
        </tr>
        <?php foreach ($komponenten as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k['komponente_id']) ?></td>
                <td><?= htmlspecialchars($k['name']) ?></td>
                <td><?= htmlspecialchars($k['typ']) ?></td>
                <td class="zahl"><?= htmlspecialchars($k['preis']) ?></td>
                <td class="zahl"><?= htmlspecialchars($k['lagerbestand']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="index.php">← Zur Tabellenliste</a></p>
</body>
</html>
