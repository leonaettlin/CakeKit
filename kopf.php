<?php
// Gemeinsamer Seitenkopf: wird von allen Seiten mit require eingebunden.
// $titel muss vorher gesetzt sein.

// Menüpunkte der Navigation: Dateiname => Text im Menü
$menue = [
    'index.php'        => 'Start',
    'komponenten.php'  => 'Komponenten',
    'kuchen.php'       => 'Kuchen',
    'bestellungen.php' => 'Bestellungen',
    'bestellung_neu.php' => 'Neue Bestellung',
    'verwaltung.php'   => 'Verwaltung',
];

// Welche Seite gerade offen ist, z.B. "kuchen.php"
$aktiv = basename($_SERVER['SCRIPT_NAME']);
// Formular und Löschen gehören zum Menüpunkt Komponenten
if (str_starts_with($aktiv, 'komponente')) {
    $aktiv = 'komponenten.php';
}
// Die Detailseite einer Bestellung gehört zum Menüpunkt Bestellungen
if ($aktiv === 'bestellung.php') {
    $aktiv = 'bestellungen.php';
}
// Tabellen, Formular und Löschen der Verwaltung gehören zum Menüpunkt Verwaltung
if (in_array($aktiv, ['tabelle.php', 'eintrag.php', 'eintrag_loeschen.php'], true)) {
    $aktiv = 'verwaltung.php';
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cakekit – <?= htmlspecialchars($titel) ?></title>
    <!-- CD-Schriften von Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;700&family=Instrument+Serif:ital@0;1&family=Oswald:wght@500;600&display=swap" rel="stylesheet">
    <!-- ?v= mit dem Änderungsdatum: Nach jedem Pull lädt der Browser die neue style.css statt der alten aus dem Cache -->
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
<header class="kopf">
    <a class="logo" href="index.php">
        <?php if (is_file(__DIR__ . '/images/logo.png')): ?>
            <img src="images/logo.png" alt="Cakekit">
        <?php else: ?>
            <!-- Solange images/logo.png fehlt, steht hier der Name als Text -->
            <span class="wortmarke">Cakekit</span>
        <?php endif; ?>
    </a>
    <nav class="hauptmenue">
        <?php foreach ($menue as $datei => $text): ?>
            <a href="<?= $datei ?>" class="<?= $datei === $aktiv ? 'aktiv' : '' ?>"><?= $text ?></a>
        <?php endforeach; ?>
    </nav>
</header>
