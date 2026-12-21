// Kleine JavaScript-Funktionen für alle Seiten.
// Die Datei wird in footer.php ganz unten eingebunden, also erst wenn die Seite geladen ist.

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
// Zwischenzeilen mit der Klasse "gruppe" (z.B. "Form") bleiben immer sichtbar.
const suche = document.getElementById('suche');
if (suche) {
    suche.addEventListener('input', function () {
        const text = suche.value.toLowerCase();
        let sichtbar = 0;
        document.querySelectorAll('#daten tbody tr:not(.gruppe)').forEach(function (zeile) {
            const passt = zeile.textContent.toLowerCase().includes(text);
            zeile.hidden = !passt;
            if (passt) {
                sichtbar++;
            }
        });
        document.getElementById('anzahl').textContent = sichtbar + ' Einträge';
    });
}

// 3. Bestellformular: Total live ausrechnen
// Jede Komponente hat ihren Preis im Attribut data-preis. Bei jeder Änderung zählen wir alle angehakten zusammen.
const bestellformular = document.querySelector('.bestellformular');
if (bestellformular) {
    function totalRechnen() {
        let total = 0;
        bestellformular.querySelectorAll('input[data-preis]:checked').forEach(function (feld) {
            total += parseFloat(feld.dataset.preis);
        });
        document.getElementById('total').textContent = total.toFixed(2);
    }
    bestellformular.addEventListener('change', totalRechnen);
    totalRechnen();

    // 4. Die Felder für einen neuen Kunden nur zeigen, wenn "neuer Kunde" gewählt ist
    const kundeAuswahl = document.getElementById('kunde_id');
    function kundenfelderZeigen() {
        document.getElementById('neuer-kunde').hidden = (kundeAuswahl.value !== 'neu');
    }
    kundeAuswahl.addEventListener('change', kundenfelderZeigen);
    kundenfelderZeigen();
}
