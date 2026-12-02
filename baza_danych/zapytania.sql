-- =====================================================
-- Zapytania SQL – zadania 9, 10, 11
-- Autor: Dzianis Buzuk, 5TI
-- Każde zapytanie uruchamiamy osobno w phpMyAdmin (zakładka SQL)
-- =====================================================

USE wypozyczalnia_NR_buzuk;

-- ===== ZADANIE 9 =====

-- 9.1 Wszystkie urządzenia
SELECT * FROM sprzet;

-- 9.2 Sprzęt, którego nazwa zawiera słowo "Laptop" (LIKE)
SELECT nazwa, cena_za_dzien FROM sprzet WHERE nazwa LIKE '%Laptop%';

-- 9.3 Sprzęt o cenie od 20 do 50 zł za dzień (BETWEEN)
SELECT nazwa, cena_za_dzien FROM sprzet WHERE cena_za_dzien BETWEEN 20 AND 50;

-- 9.4 Sprzęt posortowany według ceny malejąco (ORDER BY)
SELECT nazwa, cena_za_dzien FROM sprzet ORDER BY cena_za_dzien DESC;

-- 9.5 Sprzęt razem z nazwą kategorii (JOIN)
SELECT sprzet.nazwa, kategorie.nazwa AS kategoria, sprzet.cena_za_dzien
FROM sprzet
JOIN kategorie ON sprzet.id_kategorii = kategorie.id_kategorii;

-- 9.6 Wypożyczenia z imieniem i nazwiskiem klienta (JOIN)
SELECT wypozyczenia.id_wypozyczenia, klienci.imie, klienci.nazwisko,
       wypozyczenia.data_wypozyczenia, wypozyczenia.status
FROM wypozyczenia
JOIN klienci ON wypozyczenia.id_klienta = klienci.id_klienta;

-- 9.7 Liczba urządzeń w każdej kategorii (GROUP BY, COUNT)
SELECT kategorie.nazwa, COUNT(sprzet.id_sprzetu) AS liczba_urzadzen
FROM kategorie
JOIN sprzet ON kategorie.id_kategorii = sprzet.id_kategorii
GROUP BY kategorie.nazwa;

-- 9.8 Kategorie, które mają więcej niż 3 urządzenia (GROUP BY, HAVING)
SELECT kategorie.nazwa, COUNT(sprzet.id_sprzetu) AS liczba_urzadzen
FROM kategorie
JOIN sprzet ON kategorie.id_kategorii = sprzet.id_kategorii
GROUP BY kategorie.nazwa
HAVING COUNT(sprzet.id_sprzetu) > 3;

-- ===== ZADANIE 10 – funkcje agregujące =====

-- 10.1 Średnia cena wypożyczenia (AVG)
SELECT ROUND(AVG(cena_za_dzien), 2) AS srednia_cena FROM sprzet;

-- 10.2 Najtańsze i najdroższe urządzenie (MIN, MAX)
SELECT MIN(cena_za_dzien) AS najnizsza, MAX(cena_za_dzien) AS najwyzsza FROM sprzet;

-- 10.3 Suma cen za dzień całego sprzętu w każdej kategorii (SUM)
SELECT kategorie.nazwa, SUM(sprzet.cena_za_dzien) AS suma_cen
FROM kategorie
JOIN sprzet ON kategorie.id_kategorii = sprzet.id_kategorii
GROUP BY kategorie.nazwa;

-- ===== ZADANIE 11 – modyfikowanie danych =====

-- 11.1 INSERT – dodanie nowego urządzenia
INSERT INTO sprzet (nazwa, id_kategorii, numer_seryjny, cena_za_dzien, opis)
VALUES ('Pendrive testowy 64 GB', 5, 'BR-TEST-001', 3.00, 'Rekord testowy – Buzuk 5TI');

-- 11.2 UPDATE – zmiana ceny wypożyczenia
UPDATE sprzet SET cena_za_dzien = 4.50 WHERE numer_seryjny = 'BR-TEST-001';

-- 11.3a Sprawdzenie przed usunięciem – czy rekord jest w jakimś wypożyczeniu?
-- (wynik 0 oznacza, że można bezpiecznie usunąć)
SELECT COUNT(*) AS ile_wypozyczen
FROM pozycje_wypozyczenia
JOIN sprzet ON pozycje_wypozyczenia.id_sprzetu = sprzet.id_sprzetu
WHERE sprzet.numer_seryjny = 'BR-TEST-001';

-- 11.3b DELETE – usunięcie rekordu testowego
DELETE FROM sprzet WHERE numer_seryjny = 'BR-TEST-001';
