<?php
require __DIR__ . '/db.php';

// Details einer Bestellung: bestellung.php?id=3
// Hier kann man auch den Status ändern, die Rechnung als bezahlt markieren und die Bestellung löschen.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$statusWerte = ['offen', 'in Bearbeitung', 'versendet', 'geliefert'];

// --- Aktionen (immer per POST) ---
if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion = $_POST['aktion'] ?? '';

    if ($aktion === 'status' && in_array($_POST['status'] ?? '', $statusWerte, true)) {
        // UPDATE: neuer Status
        $stmt = db()->prepare('UPDATE bestellung SET status = ? WHERE bestellung_id = ?');
        $stmt->execute([$_POST['status'], $id]);
        header("Location: bestellung.php?id=$id&meldung=status");
        exit;
    }

    if ($aktion === 'bezahlt') {
        // UPDATE: Rechnung als bezahlt markieren
        $stmt = db()->prepare('UPDATE rechnung SET bezahlt = 1 WHERE bestellung_id = ?');
        $stmt->execute([$id]);
        header("Location: bestellung.php?id=$id&meldung=bezahlt");
        exit;
    }

    if ($aktion === 'loeschen') {
        // DELETE: Wegen der Fremdschlüssel zuerst die Rechnung und die Verbindungen zu den Kuchen löschen,
        // erst dann die Bestellung selbst. In einer Transaktion, damit nichts halb gelöscht wird.
        // Die Kuchen selbst bleiben erhalten und stehen weiter in der Kuchenliste.
        $pdo = db();
        $pdo->beginTransaction();
        $pdo->prepare('DELETE FROM rechnung WHERE bestellung_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM kuchen_bestellung WHERE bestellung_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM bestellung WHERE bestellung_id = ?')->execute([$id]);
        $pdo->commit();
        header('Location: bestellungen.php?meldung=geloescht');
        exit;
    }
}

// --- Bestellung mit Kunde und Rechnung laden (JOIN) ---
$stmt = db()->prepare('SELECT bestellung.bestellung_id, bestellung.bestelldatum, bestellung.lieferdatum, bestellung.status,
                              kunde.vorname, kunde.nachname, kunde.email, kunde.strasse, kunde.plz, kunde.ort,
                              rechnung.rechnung_id, rechnung.rechnungsdatum, rechnung.zahlungsart, rechnung.bezahlt
                       FROM bestellung
                       INNER JOIN kunde ON bestellung.kunde_id = kunde.kunde_id
                       LEFT JOIN rechnung ON rechnung.bestellung_id = bestellung.bestellung_id
                       WHERE bestellung.bestellung_id = ?');
$stmt->execute([$id]);
$b = $stmt->fetch();

// --- Alle Kuchen der Bestellung mit ihren Komponenten (JOIN über 4 Tabellen) ---
$teile = [];
if ($b) {
    $stmt = db()->prepare('SELECT kuchen.kuchen_id, kuchen.name AS kuchen, komponententyp.name AS typ,
                                  komponente.name AS komponente, kuchen_komponente.menge,
                                  kuchen_komponente.menge * komponente.preis AS betrag
                           FROM kuchen_bestellung
                           INNER JOIN kuchen ON kuchen_bestellung.kuchen_id = kuchen.kuchen_id
                           INNER JOIN kuchen_komponente ON kuchen_komponente.kuchen_id = kuchen.kuchen_id
                           INNER JOIN komponente ON kuchen_komponente.komponente_id = komponente.komponente_id
                           INNER JOIN komponententyp ON komponente.typ_id = komponententyp.typ_id
                           WHERE kuchen_bestellung.bestellung_id = ?
                           ORDER BY kuchen.kuchen_id, komponententyp.typ_id');
    $stmt->execute([$id]);
    // Nach Kuchen gruppieren: kuchen_id => Liste der Komponenten
    foreach ($stmt->fetchAll() as $z) {
        $teile[$z['kuchen_id']][] = $z;
    }
}

$meldungen = [
    'neu'     => 'Danke! Die Bestellung wurde gespeichert.',
    'status'  => 'Der Status wurde geändert.',
    'bezahlt' => 'Die Rechnung ist jetzt als bezahlt markiert.',
];
$meldung = $meldungen[$_GET['meldung'] ?? ''] ?? null;

$titel = $b ? 'Bestellung ' . $b['bestellung_id'] : 'Bestellung';
require __DIR__ . '/header.php';
?>
    <p><a href="bestellungen.php">← Alle Bestellungen</a></p>

    <?php if (!$b): ?>
        <p class="fehler">Diese Bestellung gibt es nicht.</p>
    <?php else: ?>
        <h1>Bestellung <em>Nr. <?= (int)$b['bestellung_id'] ?></em></h1>

        <?php if ($meldung): ?>
            <p class="meldung"><?= htmlspecialchars($meldung) ?></p>
        <?php endif; ?>

        <div class="spalten">
            <div>
                <h2>Kunde</h2>
                <p>
                    <?= htmlspecialchars($b['vorname'] . ' ' . $b['nachname']) ?><br>
                    <?= htmlspecialchars($b['strasse']) ?><br>
                    <?= htmlspecialchars($b['plz'] . ' ' . $b['ort']) ?><br>
                    <?= htmlspecialchars($b['email']) ?>
                </p>
            </div>
            <div>
                <h2>Bestellung</h2>
                <p>
                    Bestellt am: <?= date('d.m.Y', strtotime($b['bestelldatum'])) ?><br>
                    Lieferung: <?= $b['lieferdatum'] ? date('d.m.Y', strtotime($b['lieferdatum'])) : 'noch offen' ?><br>
                    Status: <?= htmlspecialchars($b['status']) ?>
                </p>
            </div>
            <div>
                <h2>Rechnung</h2>
                <?php if ($b['rechnung_id']): ?>
                    <p>
                        Nr. <?= (int)$b['rechnung_id'] ?> vom <?= date('d.m.Y', strtotime($b['rechnungsdatum'])) ?><br>
                        Zahlungsart: <?= htmlspecialchars($b['zahlungsart']) ?><br>
                        <?= $b['bezahlt'] ? 'bezahlt' : 'noch nicht bezahlt' ?>
                    </p>
                <?php else: ?>
                    <p>Noch keine Rechnung.</p>
                <?php endif; ?>
            </div>
        </div>

        <h2>Kuchen</h2>
        <?php if (!$teile): ?>
            <p>Diese Bestellung enthält noch keinen Kuchen.</p>
        <?php endif; ?>
        <?php $gesamt = 0; ?>
        <?php foreach ($teile as $liste): ?>
            <h3><?= htmlspecialchars($liste[0]['kuchen']) ?></h3>
            <table>
                <tr><th>Typ</th><th>Komponente</th><th>Menge</th><th>Betrag (CHF)</th></tr>
                <?php $summe = 0; ?>
                <?php foreach ($liste as $z): ?>
                    <?php $summe += $z['betrag']; ?>
                    <tr>
                        <td><?= htmlspecialchars($z['typ']) ?></td>
                        <td><?= htmlspecialchars($z['komponente']) ?></td>
                        <td class="zahl"><?= (int)$z['menge'] ?></td>
                        <td class="zahl"><?= htmlspecialchars($z['betrag']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total"><td colspan="3">Total Kuchen</td><td class="zahl"><?= number_format($summe, 2, '.', '') ?></td></tr>
            </table>
            <?php $gesamt += $summe; ?>
        <?php endforeach; ?>
        <p class="total">Total Bestellung: CHF <?= number_format($gesamt, 2, '.', '') ?></p>

        <h2>Bestellung bearbeiten</h2>
        <div class="werkzeuge">
            <form method="post" class="inline">
                <input type="hidden" name="aktion" value="status">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach ($statusWerte as $s): ?>
                        <option <?= $s === $b['status'] ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Status speichern</button>
            </form>

            <?php if ($b['rechnung_id'] && !$b['bezahlt']): ?>
                <form method="post" class="inline">
                    <input type="hidden" name="aktion" value="bezahlt">
                    <button type="submit">Als bezahlt markieren</button>
                </form>
            <?php endif; ?>

            <!-- Die Nachfrage vor dem Löschen macht js/main.js (Klasse loeschen-form) -->
            <form method="post" class="inline loeschen-form">
                <input type="hidden" name="aktion" value="loeschen">
                <button type="submit" class="loeschen">Bestellung löschen</button>
            </form>
        </div>
    <?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
