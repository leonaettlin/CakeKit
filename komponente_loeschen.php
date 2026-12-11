<?php
require __DIR__ . '/db.php';

// Löschen nur per POST. Wer die Seite über einen Link (GET) aufruft, wird zurückgeschickt.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: komponenten.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    try {
        $stmt = db()->prepare('DELETE FROM komponente WHERE komponente_id = ?');
        $stmt->execute([$id]);
        $meldung = 'geloescht';
    } catch (PDOException $e) {
        // Fehler 23000: Die Komponente wird in kuchen_komponente noch verwendet (Fremdschlüssel)
        if ($e->getCode() === '23000') {
            $meldung = 'verwendet';
        } else {
            throw $e;
        }
    }
}

header('Location: komponenten.php?meldung=' . ($meldung ?? ''));
exit;
