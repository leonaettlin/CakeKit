<?php
require __DIR__ . '/db.php';

// Alle Kuchen mit Anzahl Komponenten und Gesamtpreis (Abfrage 4 aus der Doku)
// LEFT JOIN, damit auch ein Kuchen ohne Komponenten erscheint
// Der Gesamtpreis wird nicht gespeichert, sondern jedes Mal ausgerechnet: Summe aus Menge × Preis
$kuchen = db()->query('SELECT kuchen.kuchen_id, kuchen.name,
                              COUNT(kuchen_komponente.komponente_id) AS anzahl,
                              SUM(kuchen_komponente.menge * komponente.preis) AS gesamtpreis
                       FROM kuchen
                       LEFT JOIN kuchen_komponente ON kuchen_komponente.kuchen_id = kuchen.kuchen_id
                       LEFT JOIN komponente ON kuchen_komponente.komponente_id = komponente.komponente_id
                       GROUP BY kuchen.kuchen_id, kuchen.name
                       ORDER BY kuchen.name')->fetchAll();

// Anlässe pro Kuchen über die Zwischentabelle kuchen_anlass (n:m)
// GROUP_CONCAT hängt alle Anlässe eines Kuchens mit Komma zusammen
// FETCH_KEY_PAIR macht daraus ein Array: kuchen_id => "Geburtstag, Hochzeit"
$anlaesse = db()->query('SELECT kuchen_anlass.kuchen_id,
                                GROUP_CONCAT(anlass.name ORDER BY anlass.name SEPARATOR ", ")
                         FROM kuchen_anlass
                         INNER JOIN anlass ON kuchen_anlass.anlass_id = anlass.anlass_id
                         GROUP BY kuchen_anlass.kuchen_id')->fetchAll(PDO::FETCH_KEY_PAIR);

// Detailansicht: kuchen.php?id=1 zeigt, woraus Kuchen 1 besteht (Abfrage 3 aus der Doku)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$teile = [];
$gewaehlt = null;
if ($id) {
    $stmt = db()->prepare('SELECT name FROM kuchen WHERE kuchen_id = ?');
    $stmt->execute([$id]);
    $gewaehlt = $stmt->fetchColumn();   // false, wenn es den Kuchen nicht gibt

    $stmt = db()->prepare('SELECT komponententyp.name AS typ, komponente.name AS komponente,
                                  kuchen_komponente.menge, komponente.preis,
                                  kuchen_komponente.menge * komponente.preis AS zwischensumme
                           FROM kuchen_komponente
                           INNER JOIN komponente ON kuchen_komponente.komponente_id = komponente.komponente_id
                           INNER JOIN komponententyp ON komponente.typ_id = komponententyp.typ_id
                           WHERE kuchen_komponente.kuchen_id = ?
                           ORDER BY komponententyp.typ_id');
    $stmt->execute([$id]);
    $teile = $stmt->fetchAll();
}

$titel = 'Kuchen';
require __DIR__ . '/header.php';
?>
    <h1>Kuchen <em>im Cakekit</em></h1>

    <p class="werkzeuge">
        <a class="button" href="bestellung_neu.php">+ Kuchen zusammenstellen und bestellen</a>
        <a class="button" href="tabelle.php?t=kuchen">Kuchen bearbeiten</a>
        <a class="button" href="tabelle.php?t=kuchen_komponente">Zusammensetzung bearbeiten</a>
        <a class="button" href="tabelle.php?t=kuchen_anlass">Anlässe zuordnen</a>
    </p>

    <?php if ($gewaehlt): ?>
        <h2>So ist «<?= htmlspecialchars($gewaehlt) ?>» aufgebaut</h2>
        <table>
            <tr>
                <th>Typ</th><th>Komponente</th><th>Menge</th><th>Preis (CHF)</th><th>Zwischensumme (CHF)</th>
            </tr>
            <?php $summe = 0; ?>
            <?php foreach ($teile as $t): ?>
                <?php $summe += $t['zwischensumme']; ?>
                <tr>
                    <td><?= htmlspecialchars($t['typ']) ?></td>
                    <td><?= htmlspecialchars($t['komponente']) ?></td>
                    <td class="zahl"><?= (int)$t['menge'] ?></td>
                    <td class="zahl"><?= htmlspecialchars($t['preis']) ?></td>
                    <td class="zahl"><?= htmlspecialchars($t['zwischensumme']) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total">
                <td colspan="4">Total</td>
                <td class="zahl"><?= number_format($summe, 2, '.', '') ?></td>
            </tr>
        </table>
        <p><a href="kuchen.php">← Alle Kuchen</a></p>
    <?php elseif ($id): ?>
        <p class="fehler">Diesen Kuchen gibt es nicht.</p>
    <?php endif; ?>

    <h2>Alle Kuchen</h2>
    <table>
        <tr>
            <th>Name</th><th>Anlässe</th><th>Komponenten</th><th>Gesamtpreis (CHF)</th><th>Details</th>
        </tr>
        <?php foreach ($kuchen as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k['name']) ?></td>
                <td><?= htmlspecialchars($anlaesse[$k['kuchen_id']] ?? '–') ?></td>
                <td class="zahl"><?= (int)$k['anzahl'] ?></td>
                <td class="zahl"><?= htmlspecialchars($k['gesamtpreis'] ?? '0.00') ?></td>
                <td><a href="kuchen.php?id=<?= (int)$k['kuchen_id'] ?>">Ansehen</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php require __DIR__ . '/footer.php'; ?>
