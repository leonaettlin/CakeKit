<?php
require __DIR__ . '/db.php';

// Ein Formular für beides:
//   komponente_form.php        -> neue Komponente einfügen (INSERT)
//   komponente_form.php?id=5   -> Komponente 5 bearbeiten (UPDATE)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$typen = db()->query('SELECT typ_id, name FROM komponententyp ORDER BY typ_id')->fetchAll();

// Leere Werte für eine neue Komponente
$k = [
    'typ_id' => '', 'name' => '', 'beschreibung' => '', 'preis' => '', 'bild' => '',
    'lagerbestand' => 0, 'vegan' => 0, 'glutenfrei' => 0, 'enthaelt_nuesse' => 0,
];

// Beim Bearbeiten die bestehenden Werte aus der Datenbank holen
if ($id) {
    // Nur die Spalten holen, die das Formular braucht (kein SELECT *)
    $stmt = db()->prepare('SELECT typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse
                           FROM komponente WHERE komponente_id = ?');
    $stmt->execute([$id]);
    $k = $stmt->fetch();
    if (!$k) {
        die('Diese Komponente gibt es nicht.');
    }
}

$fehler = [];

// Wurde das Formular abgeschickt?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Eingaben lesen und prüfen
    $k['typ_id']          = filter_input(INPUT_POST, 'typ_id', FILTER_VALIDATE_INT);
    $k['name']            = trim($_POST['name'] ?? '');
    $k['beschreibung']    = trim($_POST['beschreibung'] ?? '');
    $k['preis']           = filter_input(INPUT_POST, 'preis', FILTER_VALIDATE_FLOAT);
    $k['bild']            = trim($_POST['bild'] ?? '');
    $k['lagerbestand']    = filter_input(INPUT_POST, 'lagerbestand', FILTER_VALIDATE_INT);
    // Checkbox: nur angehakt wird sie mitgeschickt -> 1, sonst 0
    $k['vegan']           = isset($_POST['vegan']) ? 1 : 0;
    $k['glutenfrei']      = isset($_POST['glutenfrei']) ? 1 : 0;
    $k['enthaelt_nuesse'] = isset($_POST['enthaelt_nuesse']) ? 1 : 0;

    if (!$k['typ_id'])                          $fehler[] = 'Bitte einen Typ wählen.';
    if ($k['name'] === '')                       $fehler[] = 'Bitte einen Namen eingeben.';
    if ($k['preis'] === false || $k['preis'] < 0) $fehler[] = 'Bitte einen gültigen Preis eingeben, z.B. 4.50';
    if ($k['lagerbestand'] === false || $k['lagerbestand'] < 0) $fehler[] = 'Der Lagerbestand muss eine Zahl ab 0 sein.';

    // Nur speichern, wenn alles stimmt
    if (!$fehler) {
        $werte = [
            $k['typ_id'], $k['name'], $k['beschreibung'], $k['preis'], $k['bild'] ?: null,
            $k['lagerbestand'], $k['vegan'], $k['glutenfrei'], $k['enthaelt_nuesse'],
        ];

        if ($id) {
            $stmt = db()->prepare('UPDATE komponente
                SET typ_id = ?, name = ?, beschreibung = ?, preis = ?, bild = ?,
                    lagerbestand = ?, vegan = ?, glutenfrei = ?, enthaelt_nuesse = ?
                WHERE komponente_id = ?');
            $werte[] = $id;
            $stmt->execute($werte);
            $meldung = 'gespeichert';
        } else {
            $stmt = db()->prepare('INSERT INTO komponente
                (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute($werte);
            $meldung = 'neu';
        }

        // Zurück zur Liste (verhindert doppeltes Speichern beim Neuladen)
        header('Location: komponenten.php?meldung=' . $meldung);
        exit;
    }
}

$titel = $id ? 'Komponente bearbeiten' : 'Neue Komponente';
require __DIR__ . '/header.php';
?>
    <h1><?= htmlspecialchars($titel) ?></h1>

    <?php if ($fehler): ?>
        <div class="fehler">
            <?php foreach ($fehler as $f): ?>
                <div><?= htmlspecialchars($f) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="formular" method="post">
        <label for="typ_id">Typ</label>
        <select id="typ_id" name="typ_id" required>
            <option value="">– bitte wählen –</option>
            <?php foreach ($typen as $t): ?>
                <option value="<?= (int)$t['typ_id'] ?>" <?= (int)$k['typ_id'] === (int)$t['typ_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="name">Name</label>
        <input type="text" id="name" name="name" maxlength="255" required value="<?= htmlspecialchars($k['name']) ?>">

        <label for="beschreibung">Beschreibung</label>
        <textarea id="beschreibung" name="beschreibung" rows="3"><?= htmlspecialchars($k['beschreibung'] ?? '') ?></textarea>

        <label for="preis">Preis (CHF)</label>
        <input type="number" id="preis" name="preis" step="0.05" min="0" required value="<?= htmlspecialchars($k['preis']) ?>">

        <label for="lagerbestand">Lagerbestand</label>
        <input type="number" id="lagerbestand" name="lagerbestand" step="1" min="0" required value="<?= htmlspecialchars($k['lagerbestand']) ?>">

        <label for="bild">Bild (Dateiname im Ordner images, z.B. boden_schoko.jpg)</label>
        <input type="text" id="bild" name="bild" maxlength="255" value="<?= htmlspecialchars($k['bild'] ?? '') ?>">

        <label>Eigenschaften</label>
        <label class="checkbox"><input type="checkbox" name="vegan" <?= $k['vegan'] ? 'checked' : '' ?>> vegan</label>
        <label class="checkbox"><input type="checkbox" name="glutenfrei" <?= $k['glutenfrei'] ? 'checked' : '' ?>> glutenfrei</label>
        <label class="checkbox"><input type="checkbox" name="enthaelt_nuesse" <?= $k['enthaelt_nuesse'] ? 'checked' : '' ?>> enthält Nüsse</label>

        <div class="aktionen">
            <button type="submit">Speichern</button>
            &nbsp; <a href="komponenten.php">Abbrechen</a>
        </div>
    </form>
<?php require __DIR__ . '/footer.php'; ?>
