-- 17 Test Cases
-- Jeden Test EINZELN ausführen: phpMyAdmin bricht beim ersten Fehler ab
-- Unten muss "Fremdschlüsselüberprüfung aktivieren" angehakt sein
-- Die Tests 1 bis 5 sollen absichtlich einen Fehler geben. Sie verändern keine Daten.


-- Test 1: Komponente mit einem Typ, den es nicht gibt (typ_id 99)
-- Erwartet: Fehler #1452 Cannot add or update a child row (Fremdschlüssel)
INSERT INTO komponente (typ_id, name, preis) VALUES (99, "Test-Komponente", 5.00);


-- Test 2: Zweite Rechnung für Bestellung 1
-- Erwartet: Fehler #1062 Duplicate entry (UNIQUE, eine Bestellung hat nur eine Rechnung)
INSERT INTO rechnung (bestellung_id, rechnungsdatum, zahlungsart) VALUES (1, "2026-12-04", "TWINT");


-- Test 3: Kuchen löschen, der noch verknüpft ist (mit Komponenten, Anlass und Bestellung)
-- Erwartet: Fehler #1451 Cannot delete or update a parent row (Fremdschlüssel schützt die Verknüpfung)
DELETE FROM kuchen WHERE kuchen_id = 1;


-- Test 4: Kunde mit einer E-Mail, die es schon gibt
-- Erwartet: Fehler #1062 Duplicate entry (UNIQUE bei email)
INSERT INTO kunde (vorname, nachname, email, strasse, plz, ort) VALUES ("Test", "Person", "lea.muster@example.com", "Teststrasse 1", "6000", "Luzern");


-- Test 5: Komponente ohne Namen
-- Erwartet: Fehler #1048 Column 'name' cannot be null (NOT NULL)
INSERT INTO komponente (typ_id, name, preis) VALUES (1, NULL, 5.00);


-- Test 6: Ausverkaufte Komponenten finden
-- Erwartet: 1 Zeile, Goldflocken mit Lagerbestand 0
SELECT name, lagerbestand FROM komponente WHERE lagerbestand = 0;
