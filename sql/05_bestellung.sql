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
