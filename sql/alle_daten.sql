-- Cakekit: alle Daten in der richtigen Reihenfolge (11 bis 14)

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

-- 12 Daten: die 52 Komponenten aus Cakekit_Produkte.xlsx
-- Spalten: typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse
-- typ_id: 1 Form, 2 Boden, 3 Füllung, 4 Glasur, 5 Dekoration, 6 Extras / Ja = 1, Nein = 0
-- Kontrolle danach: SELECT COUNT(*) FROM komponente;  -> 52

-- Form
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (1, "Rund klein", "Runde Backform aus Karton, 18 cm. Reicht für 4 bis 6 Personen.", 2.90, "form_rund_klein.jpg", 40, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (1, "Rund gross", "Klassische runde Backform aus Karton, 22 cm. Reicht für 8 bis 12 Personen.", 3.50, "form_rund_gross.jpg", 50, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (1, "Eckig", "Eckige Backform aus Karton, 20 x 20 cm, mit geraden Kanten. Gut zum Schichten und Dekorieren.", 3.50, "form_eckig.jpg", 35, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (1, "Herzform", "Herzförmige Backform aus Karton, 22 cm, für Geschenke und besondere Anlässe.", 4.50, "form_herzform.jpg", 45, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (1, "Etagentorte (2 Stöcke)", "Zwei Backformen (22 cm und 15 cm) für eine Torte mit zwei Stöcken, dazu Stützstäbe.", 7.90, "form_etagentorte_2_stoecke.jpg", 30, 1, 1, 0);

-- Boden
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Vanille-Biskuit", "Luftiger Klassiker mit Vanille. Passt zu fast jeder Füllung.", 6.50, "boden_vanille_biskuit.jpg", 30, 0, 0, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Schokoladen-Biskuit", "Luftiger Biskuit mit Kakao, saftig und nicht zu süss.", 7.20, "boden_schokoladen_biskuit.jpg", 40, 0, 0, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Zitronen-Biskuit", "Leichter Biskuit mit Zitronenabrieb und frischem Duft.", 7.20, "boden_zitronen_biskuit.jpg", 25, 0, 0, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Matcha-Biskuit", "Grüner Biskuit mit Matcha-Pulver und leicht herber Note.", 9.40, "boden_matcha_biskuit.jpg", 35, 0, 0, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Red Velvet", "Roter Kakaoboden mit Buttermilch, wirkt auf der Torte besonders festlich.", 8.90, "boden_red_velvet.jpg", 20, 0, 0, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Rüebli-Boden", "Saftiger Boden mit Rüebli und Zimt, ohne Nüsse.", 8.20, "boden_rueebli_boden.jpg", 30, 0, 0, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Haselnuss-Boden", "Kräftiger Nussgeschmack mit gemahlenen Haselnüssen.", 8.60, "boden_haselnuss_boden.jpg", 40, 0, 0, 1);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Brownie-Boden", "Dichter, schokoladiger Boden mit weichem Kern.", 8.40, "boden_brownie_boden.jpg", 25, 0, 0, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Mürbeteig", "Knuspriger Boden aus Butter, Mehl und Zucker, ideal für Fruchtfüllungen.", 6.20, "boden_muerbeteig.jpg", 35, 0, 0, 0);

-- Füllung
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Vanillecrème", "Cremige Füllung mit echter Vanille, geschmeidig und stabil.", 5.80, "fuellung_vanillecreme.jpg", 25, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Schokoladen-Ganache", "Dichte Füllung aus dunkler Schokolade und Rahm.", 6.80, "fuellung_schokoladen_ganache.jpg", 35, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Nougatcrème", "Streichfähige Creme mit geröstetem Haselnussgeschmack.", 6.70, "fuellung_nougatcreme.jpg", 45, 0, 1, 1);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Karamellcrème", "Weiche Creme mit Salzkaramell.", 6.40, "fuellung_karamellcreme.jpg", 30, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Mascarpone-Crème", "Leichte, milde Creme aus Mascarpone.", 6.50, "fuellung_mascarpone_creme.jpg", 40, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Frischkäsecrème", "Mild-säuerliche Creme, passt gut zu Rüebli und Red Velvet.", 6.10, "fuellung_frischkaesecreme.jpg", 25, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Zitronencurd", "Säuerliche Zitronencreme, die einen süssen Boden auffrischt.", 5.90, "fuellung_zitronencurd.jpg", 35, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Erdbeer-Mousse", "Luftige Mousse mit Erdbeeren, gut gekühlt zu verarbeiten.", 7.10, "fuellung_erdbeer_mousse.jpg", 45, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Himbeer-Konfitüre", "Fruchtige Konfitüre mit Himbeerstücken, ohne tierische Zutaten.", 4.90, "fuellung_himbeer_konfituere.jpg", 30, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Mango-Passionsfrucht-Crème", "Exotische, frische Creme mit Mango und Passionsfrucht.", 6.60, "fuellung_mango_passionsfrucht_creme.jpg", 40, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (3, "Kirschen-Kompott", "Saure Kirschen im Kompott, klassisch für Schwarzwälder-Varianten.", 5.60, "fuellung_kirschen_kompott.jpg", 25, 1, 1, 0);

-- Glasur
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Weisse Buttercrème", "Cremige Buttercreme, die sich gut spritzen und glattstreichen lässt.", 7.20, "glasur_weisse_buttercreme.jpg", 30, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Schokoladen-Buttercrème", "Buttercreme mit Kakao, kräftig im Geschmack.", 7.40, "glasur_schokoladen_buttercreme.jpg", 40, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Frischkäse-Frosting", "Cremiges Frosting mit Frischkäse, nicht zu süss.", 6.50, "glasur_frischkaese_frosting.jpg", 25, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Dunkle Schokoladenglasur", "Glänzende Glasur aus dunkler Schokolade zum Übergiessen, ohne Milch.", 6.20, "glasur_dunkle_schokoladenglasur.jpg", 35, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Weisse Schokoladenglasur", "Süsse Glasur aus weisser Schokolade, lässt sich gut einfärben.", 6.40, "glasur_weisse_schokoladenglasur.jpg", 20, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Spiegelglasur", "Glänzende Glasur für eine spiegelglatte Oberfläche.", 7.60, "glasur_spiegelglasur.jpg", 30, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Fondant weiss", "Fertige Fondantdecke in Weiss zum Ausrollen und Überziehen.", 8.50, "glasur_fondant_weiss.jpg", 40, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Fondant farbig", "Fertige Fondantdecke in Pastellfarben zum Ausrollen und Überziehen.", 8.90, "glasur_fondant_farbig.jpg", 25, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (4, "Marzipandecke", "Ausgerollte Marzipandecke aus Mandeln, süss und weich.", 8.20, "glasur_marzipandecke.jpg", 35, 1, 1, 1);

-- Dekoration
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Frische Beeren", "Mix aus Himbeeren, Heidelbeeren und Erdbeeren, gefriergetrocknet für lange Haltbarkeit.", 5.90, "dekoration_frische_beeren.jpg", 50, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Essbare Blüten", "Getrocknete Blüten für romantische Torten, nur zum Dekorieren.", 6.50, "dekoration_essbare_blueten.jpg", 60, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Mini-Macarons", "Sechs Macarons in gemischten Farben, fertig gebacken und verpackt.", 8.40, "dekoration_mini_macarons.jpg", 70, 0, 1, 1);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Meringue-Tupfen", "Kleine, knusprige Meringue-Tupfen in Weiss und Rosa.", 4.60, "dekoration_meringue_tupfen.jpg", 55, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Schokoladenraspel", "Raspeln aus Zartbitterschokolade, ohne Milch.", 3.60, "dekoration_schokoladenraspel.jpg", 65, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Schokoladen-Drip", "Flüssige Schokolade zum Verlaufen am Tortenrand, in der Tube.", 5.20, "dekoration_schokoladen_drip.jpg", 50, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Bunte Streusel", "Farbige Zuckerstreusel für Geburtstage.", 2.90, "dekoration_bunte_streusel.jpg", 60, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Zuckerperlen", "Kleine Perlen aus Zucker in Silber und Perlmutt.", 3.90, "dekoration_zuckerperlen.jpg", 70, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Goldflocken", "Essbare Blattgold-Flocken für festliche Anlässe.", 9.50, "dekoration_goldflocken.jpg", 0, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Marzipanrosen", "Fünf kleine Rosen aus Marzipan, von Hand geformt.", 7.20, "dekoration_marzipanrosen.jpg", 65, 1, 1, 1);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Karamellisierte Nüsse", "Geröstete Haselnüsse im Karamell, knusprig.", 5.60, "dekoration_karamellisierte_nuesse.jpg", 50, 1, 1, 1);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Karamell-Splitter", "Glasige Karamellsplitter für Höhe und Glanz.", 4.80, "dekoration_karamell_splitter.jpg", 60, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (5, "Fondant-Figuren", "Kleine Figuren aus Fondant (Sterne, Blumen, Tiere), fertig geformt.", 6.90, "dekoration_fondant_figuren.jpg", 70, 1, 1, 0);

-- Extras
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (6, "Beschriftung mit Schokolade", "Schriftzug für die Torte. Schokoladentube mit Schablone, Wunschtext wird bei der Bestellung angegeben.", 4.50, "extras_beschriftung_mit_schokolade.jpg", 75, 0, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (6, "Essbarer Fotodruck", "Eigenes Foto auf Zuckerpapier gedruckt, zum Auflegen auf die Glasur.", 12.90, "extras_essbarer_fotodruck.jpg", 85, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (6, "Zahlenkerzen", "Kerzen in Zahlenform für den runden Geburtstag, Zahl wählbar.", 3.50, "extras_zahlenkerzen.jpg", 70, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (6, "Cake Topper", "Topper aus Karton zum Aufstecken, in Gold.", 3.20, "extras_cake_topper.jpg", 80, 1, 1, 0);
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (6, "Geschenkbox", "Stabile Box für die fertige Torte, mit Satinband.", 6.90, "extras_geschenkbox.jpg", 90, 1, 1, 0);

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

-- 14 Nachtrag: erster veganer Boden (ID 53 in der Excel-Liste)
-- Damit lässt sich ein ganzer Kuchen vegan zusammenstellen,
-- z. B. mit Kirschen-Kompott oder Himbeer-Konfitüre und dunkler Schokoladenglasur oder Fondant
-- Kontrolle danach: SELECT * FROM komponente WHERE typ_id = 2 AND vegan = 1;  -> 1 Zeile
INSERT INTO komponente (typ_id, name, beschreibung, preis, bild, lagerbestand, vegan, glutenfrei, enthaelt_nuesse) VALUES (2, "Veganer Schokoladen-Biskuit", "Saftiger Kakao-Biskuit ohne Ei und Milch. Mit Kirschen-Kompott und dunkler Schokoladenglasur wird die ganze Torte vegan.", 7.80, "boden_veganer_schokoladen_biskuit.jpg", 30, 1, 0, 0);
