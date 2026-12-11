-- 11 Daten: Komponententypen und Anlässe
-- Zuerst ausführen, weil die Komponenten (Datei 12) die typ_id 1 bis 6 brauchen
-- Kontrolle danach: SELECT * FROM komponententyp;  -> 1 Form, 2 Boden, 3 Füllung, 4 Glasur, 5 Dekoration, 6 Extras

INSERT INTO komponententyp (name) VALUES ("Form");
INSERT INTO komponententyp (name) VALUES ("Boden");
INSERT INTO komponententyp (name) VALUES ("Füllung");
INSERT INTO komponententyp (name) VALUES ("Glasur");
INSERT INTO komponententyp (name) VALUES ("Dekoration");
INSERT INTO komponententyp (name) VALUES ("Extras");

INSERT INTO anlass (name) VALUES ("Geburtstag");
INSERT INTO anlass (name) VALUES ("Hochzeit");
INSERT INTO anlass (name) VALUES ("Geschenk");
INSERT INTO anlass (name) VALUES ("Jubiläum");
INSERT INTO anlass (name) VALUES ("Taufe");
