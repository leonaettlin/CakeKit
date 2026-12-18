<?php
require __DIR__ . '/db.php';
$tabellen = require __DIR__ . '/tabellen.php';

// Löschen nur per POST. Wer die Seite über einen Link (GET) aufruft, wird zurückgeschickt.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: verwaltung.php');
    exit;
}

// Tabellennamen kann man nicht mit ? übergeben. Darum prüfen wir den Namen
// gegen die Liste von SHOW TABLES und gegen die Beschreibung in tabellen.php.
$t = $_POST['t'] ?? '';
$vorhanden = db()->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array($t, $vorhanden, true) || !isset($tabellen[$t])) {
    header('Location: verwaltung.php');
    exit;
}
$pk = $tabellen[$t]['pk'];
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$meldung = '';
if ($id) {
    try {
        $stmt = db()->prepare("DELETE FROM `$t` WHERE `$pk` = ?");
        $stmt->execute([$id]);
        $meldung = 'geloescht';
    } catch (PDOException $e) {
        // Fehler 23000: Der Eintrag wird in einer anderen Tabelle noch verwendet (Fremdschlüssel),
        // z.B. ein Kunde, der noch Bestellungen hat
        if ($e->getCode() === '23000') {
            $meldung = 'verwendet';
        } else {
            throw $e;
        }
    }
}

header("Location: tabelle.php?t=$t&meldung=$meldung");
exit;
