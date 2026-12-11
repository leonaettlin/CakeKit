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
