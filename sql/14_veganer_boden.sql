-- 14 Nachtrag: erster veganer Boden (ID 53 in der Excel-Liste)
-- Damit lässt sich ein ganzer Kuchen vegan zusammenstellen,
-- z. B. mit Kirschen-Kompott oder Himbeer-Konfitüre und dunkler Schokoladenglasur oder Fondant
-- Kontrolle danach: SELECT * FROM komponente WHERE typ_id = 2 AND vegan = 1;  -> 1 Zeile
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Veganer Schokoladen-Biskuit", "Saftiger Kakao-Biskuit ohne Ei und Milch. Mit Kirschen-Kompott und dunkler Schokoladenglasur wird die ganze Torte vegan.", 7.80, "boden_veganer_schokoladen_biskuit.jpg", 30, 1, 0, 0);
