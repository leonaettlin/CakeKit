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
