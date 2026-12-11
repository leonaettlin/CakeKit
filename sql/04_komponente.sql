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
