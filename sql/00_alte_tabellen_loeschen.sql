-- 00 NUR AUSFÜHREN, WENN DIE TABELLEN SCHON EXISTIEREN
-- Löscht alle Cakekit-Tabellen inkl. aller Daten darin, damit ihr 01 bis 10 neu ausführen könnt
-- Reihenfolge: zuerst die Tabellen mit Fremdschlüsseln, dann die, auf die sie zeigen
DROP TABLE IF EXISTS kuchen_bestellung;
DROP TABLE IF EXISTS kuchen_anlass;
DROP TABLE IF EXISTS kuchen_komponente;
DROP TABLE IF EXISTS rechnung;
DROP TABLE IF EXISTS kuchen;
DROP TABLE IF EXISTS bestellung;
DROP TABLE IF EXISTS komponente;
DROP TABLE IF EXISTS kunde;
DROP TABLE IF EXISTS anlass;
DROP TABLE IF EXISTS komponententyp;
