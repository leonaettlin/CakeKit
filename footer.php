<?php
// Gemeinsamer Seitenfuss: wird am Ende jeder Seite mit require eingebunden.
// Gegenstück zu header.php: hier werden body und html wieder geschlossen.
?>
<footer class="fuss">
    Cakekit – Projektarbeit M290, BBZW Sursee
</footer>
<script src="js/main.js?v=<?= filemtime(__DIR__ . '/js/main.js') ?>"></script>
</body>
</html>
