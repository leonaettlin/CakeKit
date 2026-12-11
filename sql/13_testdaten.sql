-- 13 Testdaten: Kunden, Bestellungen, Kuchen, Rechnungen und die Verbindungen dazu
-- Erfunden für Tests und fürs Web GUI. Zuerst die Dateien 11 und 12 ausführen.

-- Kunden
INSERT INTO kunde (vorname, nachname, email, strasse, plz, ort) VALUES ("Lea", "Muster", "lea.muster@example.com", "Bahnhofstrasse 12", "6003", "Luzern");
INSERT INTO kunde (vorname, nachname, email, strasse, plz, ort) VALUES ("Noah", "Meier", "noah.meier@example.com", "Hauptstrasse 5", "6210", "Sursee");
INSERT INTO kunde (vorname, nachname, email, strasse, plz, ort) VALUES ("Mia", "Keller", "mia.keller@example.com", "Seestrasse 8", "6048", "Horw");
INSERT INTO kunde (vorname, nachname, email, strasse, plz, ort) VALUES ("Luca", "Steiner", "luca.steiner@example.com", "Dorfstrasse 21", "6010", "Kriens");

-- Bestellungen (Lea bestellt zweimal: Bestellung 1 und 4)
INSERT INTO bestellung (kunde_id, bestelldatum, lieferdatum, status) VALUES (1, "2026-11-20", "2026-11-24", "geliefert");
INSERT INTO bestellung (kunde_id, bestelldatum, lieferdatum, status) VALUES (2, "2026-11-28", "2026-12-02", "versendet");
INSERT INTO bestellung (kunde_id, bestelldatum, lieferdatum, status) VALUES (3, "2026-12-01", "2026-12-05", "in Bearbeitung");
INSERT INTO bestellung (kunde_id, bestelldatum, status) VALUES (1, "2026-12-03", "offen");
INSERT INTO bestellung (kunde_id, bestelldatum, status) VALUES (4, "2026-12-04", "offen");

-- Kuchen
INSERT INTO kuchen (name) VALUES ("Schoko-Traum");
INSERT INTO kuchen (name) VALUES ("Beeren-Hochzeitstorte");
INSERT INTO kuchen (name) VALUES ("Rüebli-Klassiker");
INSERT INTO kuchen (name) VALUES ("Zitronen-Herz");
INSERT INTO kuchen (name) VALUES ("Nuss-Liebe");

-- Kuchen 1 Schoko-Traum: Rund gross, Schokoladen-Biskuit, Ganache + Karamellcrème, Schoko-Buttercrème, Drip + Raspel, 2 Zahlenkerzen
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 2, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 7, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 16, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 18, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 27, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 40, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 39, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (1, 50, 2);

-- Kuchen 2 Beeren-Hochzeitstorte: Etagentorte, je 2x Boden/Füllung/Glasur für die zwei Stöcke
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 5, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 6, 2);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 22, 2);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 23, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 26, 2);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 32, 2);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 36, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 35, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (2, 51, 1);

-- Kuchen 3 Rüebli-Klassiker: Rund klein, Rüebli-Boden, Frischkäsecrème, Frischkäse-Frosting, Marzipanrosen
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (3, 1, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (3, 11, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (3, 20, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (3, 28, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (3, 44, 1);

-- Kuchen 4 Zitronen-Herz: Herzform, Zitronen-Biskuit, Zitronencurd + Mascarpone, weisse Schokoladenglasur, Meringue + Zuckerperlen, Beschriftung + Geschenkbox
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 4, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 8, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 21, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 19, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 30, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 38, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 42, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 48, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (4, 52, 1);

-- Kuchen 5 Nuss-Liebe: Eckig, Haselnuss-Boden, Nougatcrème, dunkle Schokoladenglasur, karamellisierte Nüsse + Mini-Macarons
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (5, 3, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (5, 12, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (5, 17, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (5, 29, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (5, 45, 1);
INSERT INTO kuchen_komponente (kuchen_id, komponente_id, menge) VALUES (5, 37, 1);

-- Kuchen und Anlässe (Rüebli-Klassiker ist für zwei Anlässe: zeigt die n:m-Beziehung)
INSERT INTO kuchen_anlass (kuchen_id, anlass_id) VALUES (1, 1);
INSERT INTO kuchen_anlass (kuchen_id, anlass_id) VALUES (2, 2);
INSERT INTO kuchen_anlass (kuchen_id, anlass_id) VALUES (3, 1);
INSERT INTO kuchen_anlass (kuchen_id, anlass_id) VALUES (3, 4);
INSERT INTO kuchen_anlass (kuchen_id, anlass_id) VALUES (4, 3);
INSERT INTO kuchen_anlass (kuchen_id, anlass_id) VALUES (5, 1);

-- Kuchen und Bestellungen (Bestellung 3 hat zwei Kuchen, Schoko-Traum steckt in zwei Bestellungen)
INSERT INTO kuchen_bestellung (kuchen_id, bestellung_id) VALUES (1, 1);
INSERT INTO kuchen_bestellung (kuchen_id, bestellung_id) VALUES (2, 2);
INSERT INTO kuchen_bestellung (kuchen_id, bestellung_id) VALUES (3, 3);
INSERT INTO kuchen_bestellung (kuchen_id, bestellung_id) VALUES (4, 3);
INSERT INTO kuchen_bestellung (kuchen_id, bestellung_id) VALUES (1, 4);
INSERT INTO kuchen_bestellung (kuchen_id, bestellung_id) VALUES (5, 5);

-- Rechnungen (Bestellung 4 und 5 sind noch offen und haben noch keine Rechnung)
INSERT INTO rechnung (bestellung_id, rechnungsdatum, zahlungsart, bezahlt) VALUES (1, "2026-11-20", "TWINT", 1);
INSERT INTO rechnung (bestellung_id, rechnungsdatum, zahlungsart, bezahlt) VALUES (2, "2026-11-28", "Kreditkarte", 1);
INSERT INTO rechnung (bestellung_id, rechnungsdatum, zahlungsart, bezahlt) VALUES (3, "2026-12-01", "Banküberweisung", 0);
