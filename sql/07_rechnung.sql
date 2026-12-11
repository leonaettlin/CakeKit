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
