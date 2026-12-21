<?php
require __DIR__ . '/db.php';
$tabellen = require __DIR__ . '/tabellen.php';

// Die Tabellen in drei Gruppen, so wie im ER-Diagramm
$gruppen = [
    'Sortiment und Kunden'       => ['komponententyp', 'komponente', 'anlass', 'kunde'],
    'Kuchen und Bestellungen'    => ['kuchen', 'bestellung', 'rechnung'],
    'Zwischentabellen (n:m)'     => ['kuchen_komponente', 'kuchen_anlass', 'kuchen_bestellung'],
];

// Anzahl Einträge pro Tabelle (die Namen kommen aus tabellen.php, nicht aus der URL)
$anzahl = [];
foreach (array_keys($tabellen) as $t) {
    $anzahl[$t] = db()->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
}

$titel = 'Verwaltung';
require __DIR__ . '/header.php';
?>
    <h1>Verwaltung <em>aller Tabellen</em></h1>
    <p>Hier kannst du jede Tabelle aus dem ER-Diagramm ansehen, Einträge neu anlegen, bearbeiten und löschen.</p>

    <?php foreach ($gruppen as $name => $liste): ?>
        <h2><?= htmlspecialchars($name) ?></h2>
        <div class="kacheln">
            <?php foreach ($liste as $t): ?>
                <a class="kachel" href="tabelle.php?t=<?= $t ?>">
                    <span class="zahl"><?= (int)$anzahl[$t] ?></span>
                    <?= htmlspecialchars($tabellen[$t]['titel']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
<?php require __DIR__ . '/footer.php'; ?>
