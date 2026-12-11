<?php
// Gemeinsamer Seitenkopf: wird von allen Seiten mit require eingebunden.
// $titel muss vorher gesetzt sein.
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Cakekit – <?= htmlspecialchars($titel) ?></title>
    <!-- CD-Schriften von Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;700&family=Instrument+Serif:ital@0;1&family=Oswald:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
