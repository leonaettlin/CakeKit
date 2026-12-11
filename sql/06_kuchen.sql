-- 06 Kuchen
-- Kuchen hat keine Fremdschlüssel mehr: Anlass und Bestellung sind jetzt n:m
-- und laufen über die Zwischentabellen 09 und 10
CREATE TABLE kuchen (
    kuchen_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);
