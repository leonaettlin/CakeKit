-- 15 SQL-Abfragen für Kapitel 3 der Doku
-- Jede Abfrage einzeln ausführen (markieren -> OK) und vom Ergebnis einen Screenshot machen


-- Abfrage 1: Alle Komponenten mit Typ (JOIN)
-- Wofür: Produktübersicht im Web GUI
SELECT komponente.komponente_id, komponente.name, komponententyp.name AS typ, komponente.preis, komponente.lagerbestand
FROM komponente
INNER JOIN komponententyp ON komponente.typ_id = komponententyp.typ_id
ORDER BY komponententyp.typ_id, komponente.name;


-- Abfrage 2: Nur vegane Komponenten eines Typs (JOIN + WHERE)
-- Wofür: Filter im Web GUI, z. B. alle veganen Füllungen (typ_id 3)
SELECT komponente.name, komponententyp.name AS typ, komponente.preis
FROM komponente
INNER JOIN komponententyp ON komponente.typ_id = komponententyp.typ_id
WHERE komponente.typ_id = 3 AND komponente.vegan = 1
ORDER BY komponente.preis;


-- Abfrage 3: Woraus besteht ein Kuchen? (JOIN über 4 Tabellen)
-- Wofür: Detailseite eines Kuchens, hier Kuchen 1 "Schoko-Traum"
SELECT kuchen.name AS kuchen, komponententyp.name AS typ, komponente.name AS komponente, kuchen_komponente.menge, komponente.preis, kuchen_komponente.menge * komponente.preis AS zwischensumme
FROM kuchen
INNER JOIN kuchen_komponente ON kuchen_komponente.kuchen_id = kuchen.kuchen_id
INNER JOIN komponente ON kuchen_komponente.komponente_id = komponente.komponente_id
INNER JOIN komponententyp ON komponente.typ_id = komponententyp.typ_id
WHERE kuchen.kuchen_id = 1
ORDER BY komponententyp.typ_id;


-- Abfrage 4: Gesamtpreis pro Kuchen (JOIN + SUM + GROUP BY)
-- Wofür: Preis eines Kuchens anzeigen, ohne ihn in der Datenbank zu speichern
SELECT kuchen.kuchen_id, kuchen.name, SUM(kuchen_komponente.menge * komponente.preis) AS gesamtpreis
FROM kuchen
INNER JOIN kuchen_komponente ON kuchen_komponente.kuchen_id = kuchen.kuchen_id
INNER JOIN komponente ON kuchen_komponente.komponente_id = komponente.komponente_id
GROUP BY kuchen.kuchen_id, kuchen.name
ORDER BY gesamtpreis DESC;


-- Abfrage 5: Bestellübersicht mit Kunde, Kuchen und Rechnung (INNER JOIN + LEFT JOIN)
-- Wofür: Übersicht aller Bestellungen im Web GUI
-- LEFT JOIN bei rechnung: so erscheinen auch Bestellungen, die noch keine Rechnung haben (bezahlt = NULL)
SELECT bestellung.bestellung_id, bestellung.bestelldatum, bestellung.status, kunde.vorname, kunde.nachname, kuchen.name AS kuchen, rechnung.bezahlt
FROM bestellung
INNER JOIN kunde ON bestellung.kunde_id = kunde.kunde_id
INNER JOIN kuchen_bestellung ON kuchen_bestellung.bestellung_id = bestellung.bestellung_id
INNER JOIN kuchen ON kuchen_bestellung.kuchen_id = kuchen.kuchen_id
LEFT JOIN rechnung ON rechnung.bestellung_id = bestellung.bestellung_id
ORDER BY bestellung.bestelldatum;


-- Abfrage 6: Anzahl Komponenten und Durchschnittspreis pro Typ (COUNT + AVG + GROUP BY)
-- Wofür: Kontrolle des Sortiments (Doku 1.4)
SELECT komponententyp.name AS typ, COUNT(komponente.komponente_id) AS anzahl, ROUND(AVG(komponente.preis), 2) AS durchschnittspreis
FROM komponententyp
INNER JOIN komponente ON komponente.typ_id = komponententyp.typ_id
GROUP BY komponententyp.typ_id, komponententyp.name
ORDER BY komponententyp.typ_id;
