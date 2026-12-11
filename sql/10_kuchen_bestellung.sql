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
