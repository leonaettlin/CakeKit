-- Cakekit: alle Tabellen in der richtigen Reihenfolge (01 bis 10)

-- 01 Komponententyp (Form, Boden, Füllung, Glasur, Dekoration, Extras)
CREATE TABLE komponententyp (
    typ_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

-- 02 Anlass (z. B. Geburtstag, Hochzeit)
CREATE TABLE anlass (
    anlass_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

-- 03 Kunde
CREATE TABLE kunde (
    kunde_id INT AUTO_INCREMENT PRIMARY KEY,
    vorname VARCHAR(255) NOT NULL,
    nachname VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    strasse VARCHAR(255) NOT NULL,
    plz VARCHAR(10) NOT NULL,
    ort VARCHAR(255) NOT NULL
);

-- 04 Komponente
-- Beziehung "gehört zu": Komponententyp 1 : n Komponente
-- Zuerst 01_komponententyp.sql ausführen
CREATE TABLE komponente (
    komponente_id INT AUTO_INCREMENT PRIMARY KEY,
    typ_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    beschreibung TEXT,
    preis DECIMAL(6,2) NOT NULL,
    bild VARCHAR(255),
    lagerbestand INT NOT NULL DEFAULT 0,
    vegan BOOLEAN NOT NULL DEFAULT 0,
    glutenfrei BOOLEAN NOT NULL DEFAULT 0,
    enthaelt_nuesse BOOLEAN NOT NULL DEFAULT 0,
    CONSTRAINT fk_komponente_komponententyp FOREIGN KEY (typ_id) REFERENCES komponententyp(typ_id)
);

-- 05 Bestellung
-- Beziehung "gibt auf": Kunde 1 : n Bestellung
-- Zuerst 03_kunde.sql ausführen
CREATE TABLE bestellung (
    bestellung_id INT AUTO_INCREMENT PRIMARY KEY,
    kunde_id INT NOT NULL,
    bestelldatum DATE NOT NULL,
    lieferdatum DATE,
    status VARCHAR(255) NOT NULL DEFAULT "offen",
    CONSTRAINT fk_bestellung_kunde FOREIGN KEY (kunde_id) REFERENCES kunde(kunde_id)
);

-- 06 Kuchen
-- Kuchen hat keine Fremdschlüssel mehr: Anlass und Bestellung sind jetzt n:m
-- und laufen über die Zwischentabellen 09 und 10
CREATE TABLE kuchen (
    kuchen_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

-- 07 Rechnung
-- Beziehung "hat": Bestellung 1 : 1 Rechnung (UNIQUE sorgt dafür, dass eine Bestellung nur eine Rechnung haben kann)
-- Zuerst 05_bestellung.sql ausführen
CREATE TABLE rechnung (
    rechnung_id INT AUTO_INCREMENT PRIMARY KEY,
    bestellung_id INT NOT NULL UNIQUE,
    rechnungsdatum DATE NOT NULL,
    zahlungsart VARCHAR(255) NOT NULL,
    bezahlt BOOLEAN NOT NULL DEFAULT 0,
    CONSTRAINT fk_rechnung_bestellung FOREIGN KEY (bestellung_id) REFERENCES bestellung(bestellung_id)
);

-- 08 Kuchen_Komponente (Zwischentabelle)
-- Beziehung "besteht aus": Komponente n : m Kuchen, mit dem Attribut menge
-- Aufgebaut wie die Tabelle orders vom Lehrer (eigene ID, zwei Fremdschlüssel, Menge)
-- Zuerst 04_komponente.sql und 06_kuchen.sql ausführen
CREATE TABLE kuchen_komponente (
    kuchen_komponente_id INT AUTO_INCREMENT PRIMARY KEY,
    kuchen_id INT NOT NULL,
    komponente_id INT NOT NULL,
    menge INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_kuchen_komponente_kuchen FOREIGN KEY (kuchen_id) REFERENCES kuchen(kuchen_id),
    CONSTRAINT fk_kuchen_komponente_komponente FOREIGN KEY (komponente_id) REFERENCES komponente(komponente_id)
);

-- 09 Kuchen_Anlass (Zwischentabelle)
-- Beziehung "ist für": Anlass m : n Kuchen
-- Zuerst 02_anlass.sql und 06_kuchen.sql ausführen
CREATE TABLE kuchen_anlass (
    kuchen_anlass_id INT AUTO_INCREMENT PRIMARY KEY,
    kuchen_id INT NOT NULL,
    anlass_id INT NOT NULL,
    CONSTRAINT fk_kuchen_anlass_kuchen FOREIGN KEY (kuchen_id) REFERENCES kuchen(kuchen_id),
    CONSTRAINT fk_kuchen_anlass_anlass FOREIGN KEY (anlass_id) REFERENCES anlass(anlass_id)
);

-- 10 Kuchen_Bestellung (Zwischentabelle)
-- Beziehung "enthält": Kuchen n : m Bestellung
-- Zuerst 05_bestellung.sql und 06_kuchen.sql ausführen
CREATE TABLE kuchen_bestellung (
    kuchen_bestellung_id INT AUTO_INCREMENT PRIMARY KEY,
    kuchen_id INT NOT NULL,
    bestellung_id INT NOT NULL,
    CONSTRAINT fk_kuchen_bestellung_kuchen FOREIGN KEY (kuchen_id) REFERENCES kuchen(kuchen_id),
    CONSTRAINT fk_kuchen_bestellung_bestellung FOREIGN KEY (bestellung_id) REFERENCES bestellung(bestellung_id)
);
