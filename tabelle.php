<?php
require __DIR__ . '/db.php';
$tabellen = require __DIR__ . '/tabellen.php';

// Welche Tabelle soll angezeigt werden? z.B. tabelle.php?t=kunde
// Nur Namen aus tabellen.php sind erlaubt, alles andere wird abgelehnt.
$t = $_GET['t'] ?? '';
if (!isset($tabellen[$t])) {
    http_response_code(404);
    $titel = 'Nicht gefunden';
    require __DIR__ . '/kopf.php';
    echo '<p class="fehler">Diese Tabelle gibt es nicht.</p><p><a href="verwaltung.php">← Zur Verwaltung</a></p></body></html>';
    exit;
}
$info = $tabellen[$t];
$pk = $info['pk'];

// SELECT zusammenbauen: alle Spalten der Tabelle
// und für jeden Fremdschlüssel einen LEFT JOIN, damit statt der ID ein Name erscheint
// (z.B. bei Bestellungen der Name des Kunden statt kunde_id 3)
$spalten = ["$t.$pk"];
$joins = [];
foreach ($info['felder'] as $feld => $f) {
    $spalten[] = "$t.$feld";
    if ($f['typ'] === 'fk') {
        $ziel = $f['fk'];                      // Tabelle, auf die der Fremdschlüssel zeigt
        $zielPk = $tabellen[$ziel]['pk'];
        $alias = 'j_' . $feld;                 // eigener Name pro JOIN, z.B. j_kunde_id
        $joins[] = "LEFT JOIN $ziel AS $alias ON $alias.$zielPk = $t.$feld";
        $spalten[] = str_replace('{t}', $alias, $tabellen[$ziel]['anzeige']) . " AS {$feld}_anzeige";
    }
}
$sql = 'SELECT ' . implode(', ', $spalten) . " FROM $t " . implode(' ', $joins) . " ORDER BY $t.$pk";
$zeilen = db()->query($sql)->fetchAll();

// Einen Wert für die Tabelle lesbar machen
function anzeigen(array $f, array $zeile, string $feld): string
{
    $wert = $zeile[$feld];
    if ($f['typ'] === 'fk') {
        return $zeile[$feld . '_anzeige'] ?? '–';
    }
    if ($f['typ'] === 'janein') {
        return $wert ? 'Ja' : 'Nein';
    }
    if ($wert === null || $wert === '') {
        return '–';
    }
    if ($f['typ'] === 'datum') {
        return date('d.m.Y', strtotime($wert));    // 2026-12-04 -> 04.12.2026
    }
    if ($f['typ'] === 'textarea') {
        return mb_strimwidth($wert, 0, 60, '…');   // lange Texte kürzen
    }
    return (string)$wert;
}

// Rückmeldung nach Speichern oder Löschen (kommt über die URL zurück)
$meldungen = [
    'neu'         => 'Der Eintrag wurde hinzugefügt.',
    'gespeichert' => 'Die Änderungen wurden gespeichert.',
    'geloescht'   => 'Der Eintrag wurde gelöscht.',
    'verwendet'   => 'Dieser Eintrag wird in einer anderen Tabelle noch verwendet und kann darum nicht gelöscht werden.',
];
$meldung = $meldungen[$_GET['meldung'] ?? ''] ?? null;

$titel = $info['titel'];
require __DIR__ . '/kopf.php';
?>
    <p><a href="verwaltung.php">← Verwaltung</a></p>
    <h1><?= htmlspecialchars($info['titel']) ?></h1>

    <?php if ($meldung): ?>
        <p class="meldung"><?= htmlspecialchars($meldung) ?></p>
    <?php endif; ?>

    <p class="werkzeuge">
        <a class="button" href="eintrag.php?t=<?= $t ?>">+ Neu</a>
        <input type="search" id="suche" placeholder="In der Tabelle suchen …" aria-label="In der Tabelle suchen">
        <span id="anzahl"><?= count($zeilen) ?> Einträge</span>
    </p>

    <table id="daten">
        <thead>
            <tr>
                <th>ID</th>
                <?php foreach ($info['felder'] as $f): ?>
                    <th><?= htmlspecialchars($f['label']) ?></th>
                <?php endforeach; ?>
                <th>Aktionen</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($zeilen as $z): ?>
                <tr>
                    <td class="zahl"><?= (int)$z[$pk] ?></td>
                    <?php foreach ($info['felder'] as $feld => $f): ?>
                        <td<?= in_array($f['typ'], ['zahl', 'preis'], true) ? ' class="zahl"' : '' ?>><?= htmlspecialchars(anzeigen($f, $z, $feld)) ?></td>
                    <?php endforeach; ?>
                    <td>
                        <a href="eintrag.php?t=<?= $t ?>&amp;id=<?= (int)$z[$pk] ?>">Bearbeiten</a>
                        <!-- Löschen nur per POST-Formular, nie über einen Link -->
                        <form class="inline" method="post" action="eintrag_loeschen.php"
                              onsubmit="return confirm('Diesen Eintrag wirklich löschen?');">
                            <input type="hidden" name="t" value="<?= $t ?>">
                            <input type="hidden" name="id" value="<?= (int)$z[$pk] ?>">
                            <button type="submit" class="loeschen">Löschen</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        // Suche ohne Neuladen: blendet alle Zeilen aus, in denen der Suchtext nicht vorkommt
        const suche = document.getElementById('suche');
        suche.addEventListener('input', function () {
            const text = suche.value.toLowerCase();
            let sichtbar = 0;
            document.querySelectorAll('#daten tbody tr').forEach(function (zeile) {
                const passt = zeile.textContent.toLowerCase().includes(text);
                zeile.hidden = !passt;
                if (passt) {
                    sichtbar++;
                }
            });
            document.getElementById('anzahl').textContent = sichtbar + ' Einträge';
        });
    </script>
</body>
</html>
