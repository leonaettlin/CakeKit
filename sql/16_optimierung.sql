-- 16 Optimierung mit EXPLAIN und Index
-- Die drei Schritte einzeln ausführen und von Schritt 1 und 3 je einen Screenshot machen
-- Achtung: Schritt 2 nur einmal ausführen, beim zweiten Mal kommt "Duplicate key name"


-- Schritt 1: Vorher. Suche nach Komponenten, deren Name mit "Schoko" beginnt
-- Erwartet: type = ALL, rows = 53 (MySQL liest jede Zeile der Tabelle)
EXPLAIN SELECT komponente_id, name, preis FROM komponente WHERE name LIKE "Schoko%";


-- Schritt 2: Index auf die Spalte name setzen
CREATE INDEX idx_komponente_name ON komponente(name);


-- Schritt 3: Nachher. Gleiche Abfrage nochmals
-- Erwartet: type = range, key = idx_komponente_name, rows = 5 (MySQL liest nur noch die passenden Zeilen)
EXPLAIN SELECT komponente_id, name, preis FROM komponente WHERE name LIKE "Schoko%";
