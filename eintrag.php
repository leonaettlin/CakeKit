<?php
require __DIR__ . '/db.php';
$tabellen = require __DIR__ . '/tabellen.php';

// Ein Formular für alle Tabellen:
//   eintrag.php?t=kunde        -> neuen Kunden einfügen (INSERT)
//   eintrag.php?t=kunde&id=3   -> Kunde 3 bearbeiten (UPDATE)
// Tabellennamen kann man nicht mit ? übergeben. Darum prüfen wir den Namen aus der URL
// gegen die Liste von SHOW TABLES und gegen die Beschreibung in tabellen.php.
$t = $_GET['t'] ?? '';
$vorhanden = db()->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array($t, $vorhanden, true) || !isset($tabellen[$t])) {
    http_response_code(404);
    die('Diese Tabelle gibt es nicht.');
}
$info = $tabellen[$t];
$pk = $info['pk'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Startwerte für einen neuen Eintrag
$werte = [];
foreach ($info['felder'] as $feld => $f) {
    $werte[$feld] = $f['standard'] ?? ($f['typ'] === 'janein' ? 0 : '');
}

// Beim Bearbeiten die bestehenden Werte aus der Datenbank holen
if ($id) {
    // Nur die Spalten holen, die in tabellen.php für dieses Formular stehen (kein SELECT *)
    $spalten = '`' . implode('`, `', array_keys($info['felder'])) . '`';
    $stmt = db()->prepare("SELECT $spalten FROM `$t` WHERE `$pk` = ?");
    $stmt->execute([$id]);
    $werte = $stmt->fetch();
    if (!$werte) {
        die('Diesen Eintrag gibt es nicht.');
    }
}

$fehler = [];

// Wurde das Formular abgeschickt?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($info['felder'] as $feld => $f) {
        $label = $f['label'];

        // 1. Wert aus dem Formular lesen, je nach Feldtyp
        if ($f['typ'] === 'janein') {
            $wert = isset($_POST[$feld]) ? 1 : 0;           // Checkbox: nur angehakt wird sie mitgeschickt
        } else {
            $wert = trim($_POST[$feld] ?? '');
        }

        // 2. Prüfen
        if ($wert === '') {
            if (!empty($f['pflicht'])) {
                $fehler[] = "Bitte «{$label}» ausfüllen.";
            }
            $wert = null;                                   // leeres Feld wird in der Datenbank NULL
        } elseif (in_array($f['typ'], ['zahl', 'fk'], true)) {
            if (filter_var($wert, FILTER_VALIDATE_INT) === false || $wert < 0) {
                $fehler[] = "«{$label}» muss eine ganze Zahl ab 0 sein.";
            }
        } elseif ($f['typ'] === 'preis') {
            $wert = str_replace(',', '.', $wert);           // 4,50 wird zu 4.50
            if (filter_var($wert, FILTER_VALIDATE_FLOAT) === false || $wert < 0) {
                $fehler[] = "«{$label}» muss ein Preis sein, z.B. 4.50";
            }
        } elseif ($f['typ'] === 'datum') {
            $d = DateTime::createFromFormat('Y-m-d', $wert);
            if (!$d || $d->format('Y-m-d') !== $wert) {
                $fehler[] = "«{$label}» ist kein gültiges Datum.";
            }
        } elseif ($f['typ'] === 'auswahl') {
            if (!in_array($wert, $f['werte'], true)) {
                $fehler[] = "Bitte bei «{$label}» einen Wert aus der Liste wählen.";
            }
        } elseif ($feld === 'email' && !filter_var($wert, FILTER_VALIDATE_EMAIL)) {
            $fehler[] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
        }

        $werte[$feld] = $wert;
    }

    // 3. Regel aus der Anforderungsspezifikation: Ein Kuchen hat genau eine Form und einen Boden.
    //    Die Datenbank kann das nicht selbst prüfen, darum macht es PHP.
    if (!$fehler && $t === 'kuchen_komponente') {
        $stmt = db()->prepare('SELECT typ_id FROM komponente WHERE komponente_id = ?');
        $stmt->execute([$werte['komponente_id']]);
        $typ = (int)$stmt->fetchColumn();

        if ($typ === 1 || $typ === 2) {                     // 1 = Form, 2 = Boden
            // Hat dieser Kuchen schon eine Komponente vom gleichen Typ? (den Eintrag selbst nicht mitzählen)
            $stmt = db()->prepare('SELECT COUNT(*)
                                   FROM kuchen_komponente
                                   INNER JOIN komponente ON kuchen_komponente.komponente_id = komponente.komponente_id
                                   WHERE kuchen_komponente.kuchen_id = ? AND komponente.typ_id = ?
                                     AND kuchen_komponente.kuchen_komponente_id <> ?');
            $stmt->execute([$werte['kuchen_id'], $typ, $id ?: 0]);
            if ($stmt->fetchColumn() > 0) {
                $fehler[] = 'Dieser Kuchen hat schon ' . ($typ === 1 ? 'eine Form' : 'einen Boden')
                          . '. Ein Kuchen hat genau eine Form und einen Boden.';
            }
            if ((int)$werte['menge'] !== 1) {
                $fehler[] = 'Form und Boden gibt es pro Kuchen nur einmal, die Menge muss 1 sein.';
            }
        }
    }

    // 4. Nur speichern, wenn alles stimmt
    if (!$fehler) {
        $felder = array_keys($info['felder']);
        $daten = [];
        foreach ($felder as $feld) {
            $daten[] = $werte[$feld];
        }

        try {
            if ($id) {
                // UPDATE kunde SET vorname = ?, nachname = ?, ... WHERE kunde_id = ?
                $set = implode(', ', array_map(fn($feld) => "`$feld` = ?", $felder));
                $stmt = db()->prepare("UPDATE `$t` SET $set WHERE `$pk` = ?");
                $daten[] = $id;
                $stmt->execute($daten);
                $meldung = 'gespeichert';
            } else {
                // INSERT INTO kunde (vorname, nachname, ...) VALUES (?, ?, ...)
                $platzhalter = implode(', ', array_fill(0, count($felder), '?'));
                $spaltenliste = implode(', ', array_map(fn($feld) => "`$feld`", $felder));
                $stmt = db()->prepare("INSERT INTO `$t` ($spaltenliste) VALUES ($platzhalter)");
                $stmt->execute($daten);
                $meldung = 'neu';
            }
            // Zurück zur Liste (verhindert doppeltes Speichern beim Neuladen)
            header("Location: tabelle.php?t=$t&meldung=$meldung");
            exit;
        } catch (PDOException $e) {
            // Die Datenbank hat den Eintrag abgelehnt
            $code = $e->errorInfo[1] ?? 0;
            if ($code === 1062) {
                $fehler[] = 'Diesen Wert gibt es schon (UNIQUE), z.B. die gleiche E-Mail oder eine zweite Rechnung für dieselbe Bestellung.';
            } elseif ($code === 1452) {
                $fehler[] = 'Der verknüpfte Eintrag existiert nicht (Fremdschlüssel).';
            } else {
                throw $e;
            }
        }
    }
}

// Auswahllisten für die Fremdschlüssel laden, z.B. alle Kunden für das Feld «Kunde»
$optionen = [];
foreach ($info['felder'] as $feld => $f) {
    if ($f['typ'] === 'fk') {
        $ziel = $f['fk'];
        $anzeige = str_replace('{t}', "`$ziel`", $tabellen[$ziel]['anzeige']);
        $optionen[$feld] = db()->query("SELECT `{$tabellen[$ziel]['pk']}` AS id, $anzeige AS text
                                        FROM `$ziel` ORDER BY text")->fetchAll();
    }
}

$titel = $info['einzahl'] . ($id ? ' bearbeiten' : ' neu');
require __DIR__ . '/header.php';
?>
    <p><a href="tabelle.php?t=<?= $t ?>">← <?= htmlspecialchars($info['titel']) ?></a></p>
    <h1><?= htmlspecialchars($info['einzahl']) ?> <em><?= $id ? 'bearbeiten' : 'neu' ?></em></h1>

    <?php if ($fehler): ?>
        <div class="fehler">
            <?php foreach ($fehler as $text): ?>
                <div><?= htmlspecialchars($text) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="formular" method="post">
        <?php foreach ($info['felder'] as $feld => $f): ?>
            <?php
            $wert = $werte[$feld] ?? '';
            $pflicht = !empty($f['pflicht']) ? ' required' : '';
            ?>
            <?php if ($f['typ'] === 'janein'): ?>
                <label class="checkbox"><input type="checkbox" name="<?= $feld ?>" <?= $wert ? 'checked' : '' ?>> <?= htmlspecialchars($f['label']) ?></label>

            <?php else: ?>
                <label for="<?= $feld ?>"><?= htmlspecialchars($f['label']) ?></label>

                <?php if ($f['typ'] === 'fk'): ?>
                    <select id="<?= $feld ?>" name="<?= $feld ?>"<?= $pflicht ?>>
                        <option value="">– bitte wählen –</option>
                        <?php foreach ($optionen[$feld] as $o): ?>
                            <option value="<?= (int)$o['id'] ?>" <?= (string)$o['id'] === (string)$wert ? 'selected' : '' ?>><?= htmlspecialchars($o['text']) ?></option>
                        <?php endforeach; ?>
                    </select>

                <?php elseif ($f['typ'] === 'auswahl'): ?>
                    <select id="<?= $feld ?>" name="<?= $feld ?>"<?= $pflicht ?>>
                        <option value="">– bitte wählen –</option>
                        <?php foreach ($f['werte'] as $w): ?>
                            <option <?= $w === $wert ? 'selected' : '' ?>><?= htmlspecialchars($w) ?></option>
                        <?php endforeach; ?>
                    </select>

                <?php elseif ($f['typ'] === 'textarea'): ?>
                    <textarea id="<?= $feld ?>" name="<?= $feld ?>" rows="3"<?= $pflicht ?>><?= htmlspecialchars((string)$wert) ?></textarea>

                <?php elseif ($f['typ'] === 'zahl'): ?>
                    <input type="number" id="<?= $feld ?>" name="<?= $feld ?>" step="1" min="0" value="<?= htmlspecialchars((string)$wert) ?>"<?= $pflicht ?>>

                <?php elseif ($f['typ'] === 'preis'): ?>
                    <input type="number" id="<?= $feld ?>" name="<?= $feld ?>" step="0.05" min="0" value="<?= htmlspecialchars((string)$wert) ?>"<?= $pflicht ?>>

                <?php elseif ($f['typ'] === 'datum'): ?>
                    <input type="date" id="<?= $feld ?>" name="<?= $feld ?>" value="<?= htmlspecialchars((string)$wert) ?>"<?= $pflicht ?>>

                <?php else: ?>
                    <input type="<?= $feld === 'email' ? 'email' : 'text' ?>" id="<?= $feld ?>" name="<?= $feld ?>" maxlength="255" value="<?= htmlspecialchars((string)$wert) ?>"<?= $pflicht ?>>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; ?>

        <div class="aktionen">
            <button type="submit">Speichern</button>
            &nbsp; <a href="tabelle.php?t=<?= $t ?>">Abbrechen</a>
        </div>
    </form>
<?php require __DIR__ . '/footer.php'; ?>
