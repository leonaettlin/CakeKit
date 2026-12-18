// Kleine JavaScript-Funktionen für alle Seiten.
// Die Datei wird in fuss.php ganz unten eingebunden, also erst wenn die Seite geladen ist.

// 1. Lösch-Bestätigung
// Jedes Formular mit der Klasse "loeschen-form" fragt vor dem Absenden nach.
// Klickt man auf "Abbrechen", stoppt preventDefault() das Absenden und es wird nichts gelöscht.
document.querySelectorAll('form.loeschen-form').forEach(function (formular) {
    formular.addEventListener('submit', function (ereignis) {
        if (!confirm('Diesen Eintrag wirklich löschen?')) {
            ereignis.preventDefault();
        }
    });
});

// 2. Suche in einer Tabelle (nur auf Seiten mit einem Suchfeld id="suche")
// Blendet alle Zeilen aus, in denen der Suchtext nicht vorkommt. Die Seite wird dabei nicht neu geladen.
const suche = document.getElementById('suche');
if (suche) {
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
}
