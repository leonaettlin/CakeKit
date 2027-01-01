<?php
require __DIR__ . '/db.php';

// Neue Bestellung aufgeben: Kunde wählen oder neu erfassen, Kuchen aus Komponenten zusammenstellen.
// Beim Speichern werden mehrere Tabellen auf einmal befüllt:
// kunde (falls neu), kuchen, kuchen_komponente, kuchen_anlass, bestellung, kuchen_bestellung, rechnung

// Regeln aus der Anforderungsspezifikation: wie viele Komponenten pro Typ erlaubt sind
// typ_id => [Minimum, Maximum, Text für die Fehlermeldung]
$regeln = [
    1 => [1, 1, 'genau eine Form'],
    2 => [1, 1, 'genau einen Boden'],
    3 => [1, 3, '1 bis 3 Füllungen'],
    4 => [1, 2, '1 oder 2 Glasuren'],
    5 => [0, 99, 'beliebig viele Dekorationen'],
    6 => [0, 99, 'beliebig viele Extras'],
];
$zahlungsarten = ['TWINT', 'Kreditkarte', 'Banküberweisung', 'Rechnung'];

// Daten für das Formular laden
$kunden = db()->query('SELECT kunde_id, vorname, nachname, email FROM kunde ORDER BY nachname, vorname')->fetchAll();
$anlaesse = db()->query('SELECT anlass_id, name FROM anlass ORDER BY name')->fetchAll();
$typen = db()->query('SELECT typ_id, name FROM komponententyp ORDER BY typ_id')->fetchAll();
// Alle Komponenten mit Typ (JOIN), sortiert nach Typ und Name
$alle = db()->query('SELECT komponente.komponente_id, komponente.typ_id, komponente.name, komponente.preis,
                            komponente.bild, komponente.lagerbestand, komponente.vegan,
                            komponente.glutenfrei, komponente.enthaelt_nuesse
                     FROM komponente
                     INNER JOIN komponententyp ON komponente.typ_id = komponententyp.typ_id
                     ORDER BY komponente.typ_id, komponente.name')->fetchAll();

// Komponenten nach Typ gruppieren, damit jede Gruppe ein eigenes Feld bekommt
// und als Nachschlagetabelle: komponente_id => Zeile
$nachTyp = [];
$komponenten = [];
foreach ($alle as $k) {
    $nachTyp[$k['typ_id']][] = $k;
    $komponenten[$k['komponente_id']] = $k;
}

// Werte für das Formular (beim ersten Aufruf leer)
$w = [
    'kunde_id' => 'neu', 'vorname' => '', 'nachname' => '', 'email' => '', 'strasse' => '', 'plz' => '', 'ort' => '',
    'kuchenname' => '', 'lieferdatum' => '', 'zahlungsart' => '',
];
$gewaehlt = [];      // ausgewählte komponente_id
$anlassGewaehlt = [];
$fehler = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($w as $feld => $x) {
        $w[$feld] = trim($_POST[$feld] ?? '');
    }

    // --- Kunde prüfen ---
    $neuerKunde = ($w['kunde_id'] === 'neu');
    if ($neuerKunde) {
        foreach (['vorname' => 'Vorname', 'nachname' => 'Nachname', 'email' => 'E-Mail', 'strasse' => 'Strasse', 'plz' => 'PLZ', 'ort' => 'Ort'] as $feld => $label) {
            if ($w[$feld] === '') {
                $fehler[] = "Bitte beim neuen Kunden «{$label}» ausfüllen.";
            }
        }
        if ($w['email'] !== '' && !filter_var($w['email'], FILTER_VALIDATE_EMAIL)) {
            $fehler[] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
        }
    } else {
        $kundeId = filter_var($w['kunde_id'], FILTER_VALIDATE_INT);
        $stmt = db()->prepare('SELECT COUNT(*) FROM kunde WHERE kunde_id = ?');
        $stmt->execute([$kundeId]);
        if (!$kundeId || $stmt->fetchColumn() == 0) {
            $fehler[] = 'Bitte einen Kunden auswählen.';
        }
    }

    // --- Komponenten prüfen ---
    // Form und Boden kommen aus Radio-Buttons, der Rest aus Checkboxen (komponenten[])
    $ids = $_POST['komponenten'] ?? [];
    if (!is_array($ids)) {          // falls jemand das Formular verändert hat
        $ids = [];
    }
    foreach (['form', 'boden'] as $feld) {
        if (!empty($_POST[$feld])) {
            $ids[] = $_POST[$feld];
        }
    }
    foreach ($ids as $id) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if ($id && isset($komponenten[$id])) {     // nur Komponenten, die es wirklich gibt
            $gewaehlt[$id] = $id;                  // als Schlüssel, damit keine doppelt vorkommt
        }
    }

    // Pro Typ zählen. Den Typ nehmen wir aus der Datenbank, nicht aus dem Formular.
    $anzahlProTyp = [];
    foreach ($gewaehlt as $id) {
        $typ = $komponenten[$id]['typ_id'];
        $anzahlProTyp[$typ] = ($anzahlProTyp[$typ] ?? 0) + 1;
        if ($komponenten[$id]['lagerbestand'] < 1) {
            $fehler[] = "«{$komponenten[$id]['name']}» ist leider ausverkauft.";
        }
    }
    foreach ($regeln as $typ => [$min, $max, $text]) {
        $anzahl = $anzahlProTyp[$typ] ?? 0;
        if ($anzahl < $min || $anzahl > $max) {
            $fehler[] = "Bitte {$text} wählen.";
        }
    }

    // --- Anlässe, Lieferdatum, Zahlungsart prüfen ---
    $liste = $_POST['anlaesse'] ?? [];
    foreach (is_array($liste) ? $liste : [] as $a) {
        $a = filter_var($a, FILTER_VALIDATE_INT);
        if ($a && in_array($a, array_column($anlaesse, 'anlass_id'))) {
            $anlassGewaehlt[$a] = $a;
        }
    }
    if ($w['lieferdatum'] !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $w['lieferdatum']);
        if (!$d || $d->format('Y-m-d') !== $w['lieferdatum'] || $w['lieferdatum'] <= date('Y-m-d')) {
            $fehler[] = 'Das Lieferdatum muss ein gültiges Datum in der Zukunft sein.';
        }
    }
    if (!in_array($w['zahlungsart'], $zahlungsarten, true)) {
        $fehler[] = 'Bitte eine Zahlungsart wählen.';
    }

    // --- Speichern ---
    // Alles in einer Transaktion: Entweder werden alle Tabellen gespeichert oder gar keine.
    // Geht unterwegs etwas schief, macht rollBack() alles rückgängig.
    if (!$fehler) {
        $pdo = db();
        try {
            $pdo->beginTransaction();

            // 1. Neuer Kunde (falls gewählt)
            if ($neuerKunde) {
                $stmt = $pdo->prepare('INSERT INTO kunde (vorname, nachname, email, strasse, plz, ort) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$w['vorname'], $w['nachname'], $w['email'], $w['strasse'], $w['plz'], $w['ort']]);
                $kundeId = $pdo->lastInsertId();        // ID des eben eingefügten Kunden
            }

            // 2. Kuchen
            $name = $w['kuchenname'] !== '' ? $w['kuchenname'] : 'Mein Cakekit';
            $stmt = $pdo->prepare('INSERT INTO kuchen (name) VALUES (?)');
            $stmt->execute([$name]);
            $kuchenId = $pdo->lastInsertId();

            // 3. Komponenten des Kuchens und Lagerbestand um 1 verringern
            $insert = $pdo->prepare('INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (?, ?, 1)');
            $lager = $pdo->prepare('UPDATE komponente SET lagerbestand = lagerbestand - 1 WHERE komponente_id = ? AND lagerbestand > 0');
            foreach ($gewaehlt as $id) {
                $insert->execute([$kuchenId, $id]);
                $lager->execute([$id]);
                if ($lager->rowCount() === 0) {          // in der Zwischenzeit ausverkauft
                    throw new RuntimeException("«{$komponenten[$id]['name']}» ist leider ausverkauft.");
                }
            }

            // 4. Anlässe des Kuchens
            $stmt = $pdo->prepare('INSERT INTO kuchen_anlass (kuchen_id, anlass_id) VALUES (?, ?)');
            foreach ($anlassGewaehlt as $a) {
                $stmt->execute([$kuchenId, $a]);
            }

            // 5. Bestellung (Bestelldatum = heute, Status am Anfang immer "offen")
            $stmt = $pdo->prepare('INSERT INTO bestellung (kunde_id, bestelldatum, lieferdatum, status) VALUES (?, CURDATE(), ?, "offen")');
            $stmt->execute([$kundeId, $w['lieferdatum'] ?: null]);
            $bestellungId = $pdo->lastInsertId();

            // 6. Kuchen mit der Bestellung verbinden (Zwischentabelle)
            $stmt = $pdo->prepare('INSERT INTO kuchen_bestellung (kuchen_id, bestellung_id) VALUES (?, ?)');
            $stmt->execute([$kuchenId, $bestellungId]);

            // 7. Rechnung (noch nicht bezahlt)
            $stmt = $pdo->prepare('INSERT INTO rechnung (bestellung_id, rechnungsdatum, zahlungsart, bezahlt) VALUES (?, CURDATE(), ?, 0)');
            $stmt->execute([$bestellungId, $w['zahlungsart']]);

            $pdo->commit();
            header("Location: bestellung.php?id=$bestellungId&meldung=neu");
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            if (($e->errorInfo[1] ?? 0) === 1062) {     // UNIQUE bei kunde.email
                $fehler[] = 'Diese E-Mail gibt es schon. Bitte den Kunden oben in der Liste auswählen.';
            } else {
                throw $e;
            }
        } catch (RuntimeException $e) {
            $pdo->rollBack();
            $fehler[] = $e->getMessage();
        }
    }
}

$titel = 'Neue Bestellung';
require __DIR__ . '/header.php';
?>
    <h1>Neue Bestellung <em>aufgeben</em></h1>

    <?php if ($fehler): ?>
        <div class="fehler">
            <?php foreach ($fehler as $text): ?>
                <div><?= htmlspecialchars($text) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="formular bestellformular" method="post">

        <fieldset>
            <legend>1. Kunde</legend>
            <label for="kunde_id">Kunde</label>
            <select id="kunde_id" name="kunde_id">
                <option value="neu">– neuer Kunde –</option>
                <?php foreach ($kunden as $k): ?>
                    <option value="<?= (int)$k['kunde_id'] ?>" <?= (string)$k['kunde_id'] === $w['kunde_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['vorname'] . ' ' . $k['nachname'] . ' (' . $k['email'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Diese Felder braucht es nur bei einem neuen Kunden. js/main.js blendet sie sonst aus. -->
            <div id="neuer-kunde">
                <?php foreach (['vorname' => 'Vorname', 'nachname' => 'Nachname', 'email' => 'E-Mail', 'strasse' => 'Strasse', 'plz' => 'PLZ', 'ort' => 'Ort'] as $feld => $label): ?>
                    <label for="<?= $feld ?>"><?= $label ?></label>
                    <input type="<?= $feld === 'email' ? 'email' : 'text' ?>" id="<?= $feld ?>" name="<?= $feld ?>" maxlength="255" value="<?= htmlspecialchars($w[$feld]) ?>">
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset>
            <legend>2. Kuchen zusammenstellen</legend>
            <label for="kuchenname">Name für deinen Kuchen (optional)</label>
            <input type="text" id="kuchenname" name="kuchenname" maxlength="255" placeholder="z.B. Geburtstagstorte für Lea" value="<?= htmlspecialchars($w['kuchenname']) ?>">

            <?php foreach ($typen as $t): ?>
                <?php
                $typId = (int)$t['typ_id'];
                // Form und Boden: genau eins (Radio-Button), alles andere: mehrere möglich (Checkbox)
                $radio = ($typId === 1 || $typId === 2);
                $name = $typId === 1 ? 'form' : ($typId === 2 ? 'boden' : 'komponenten[]');
                ?>
                <h3><?= htmlspecialchars($t['name']) ?> <span class="hinweis">(<?= htmlspecialchars($regeln[$typId][2]) ?>)</span></h3>
                <div class="auswahl">
                    <?php foreach ($nachTyp[$typId] ?? [] as $k): ?>
                        <?php $ausverkauft = $k['lagerbestand'] < 1; ?>
                        <label class="option<?= $ausverkauft ? ' ausverkauft' : '' ?>">
                            <input type="<?= $radio ? 'radio' : 'checkbox' ?>" name="<?= $name ?>" value="<?= (int)$k['komponente_id'] ?>"
                                   data-preis="<?= htmlspecialchars($k['preis']) ?>"
                                   <?= isset($gewaehlt[$k['komponente_id']]) ? 'checked' : '' ?> <?= $ausverkauft ? 'disabled' : '' ?>>
                            <?php if ($k['bild'] && is_file(__DIR__ . '/images/' . $k['bild'])): ?>
                                <img src="images/<?= htmlspecialchars($k['bild']) ?>" alt="">
                            <?php endif; ?>
                            <span class="name"><?= htmlspecialchars($k['name']) ?></span>
                            <span class="preis">CHF <?= htmlspecialchars($k['preis']) ?><?= $ausverkauft ? ' – ausverkauft' : '' ?></span>
                            <?php
                            // Eigenschaften ausgeschrieben, gleich wie auf der Komponenten-Seite
                            $eigenschaften = [];
                            if ($k['vegan'])           { $eigenschaften[] = 'vegan'; }
                            if ($k['glutenfrei'])      { $eigenschaften[] = 'glutenfrei'; }
                            if ($k['enthaelt_nuesse']) { $eigenschaften[] = 'enthält Nüsse'; }
                            ?>
                            <?php if ($eigenschaften): ?>
                                <span class="eigenschaften">
                                    <?php foreach ($eigenschaften as $e): ?>
                                        <span class="eigenschaft"><?= $e ?></span>
                                    <?php endforeach; ?>
                                </span>
                            <?php endif; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>3. Anlass, Lieferung und Zahlung</legend>
            <p class="feldtitel">Anlass (optional)</p>
            <?php foreach ($anlaesse as $a): ?>
                <label class="checkbox"><input type="checkbox" name="anlaesse[]" value="<?= (int)$a['anlass_id'] ?>" <?= isset($anlassGewaehlt[$a['anlass_id']]) ? 'checked' : '' ?>> <?= htmlspecialchars($a['name']) ?></label>
            <?php endforeach; ?>

            <label for="lieferdatum">Lieferdatum (optional)</label>
            <input type="date" id="lieferdatum" name="lieferdatum" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= htmlspecialchars($w['lieferdatum']) ?>">

            <label for="zahlungsart">Zahlungsart</label>
            <select id="zahlungsart" name="zahlungsart" required>
                <option value="">– bitte wählen –</option>
                <?php foreach ($zahlungsarten as $z): ?>
                    <option <?= $z === $w['zahlungsart'] ? 'selected' : '' ?>><?= $z ?></option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <p class="total">Total: CHF <span id="total">0.00</span></p>

        <div class="aktionen">
            <button type="submit">Bestellung abschicken</button>
            &nbsp; <a href="bestellungen.php">Abbrechen</a>
        </div>
    </form>
<?php require __DIR__ . '/footer.php'; ?>
