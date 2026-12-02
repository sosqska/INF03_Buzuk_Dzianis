-- =====================================================
-- Projekt INF.03 – Wypożyczalnia sprzętu komputerowego "BuzzRent"
-- Autor: Dzianis Buzuk, klasa 5TI, nr w dzienniku: NR
-- =====================================================

CREATE DATABASE IF NOT EXISTS wypozyczalnia_NR_buzuk
  CHARACTER SET utf8 COLLATE utf8_polish_ci;

USE wypozyczalnia_NR_buzuk;
SET NAMES utf8;

-- ---------- Tabela: klienci ----------
CREATE TABLE klienci (
  id_klienta INT AUTO_INCREMENT PRIMARY KEY,
  imie VARCHAR(50) NOT NULL,
  nazwisko VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  telefon VARCHAR(15),
  miasto VARCHAR(50),
  data_rejestracji TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

-- ---------- Tabela: kategorie ----------
CREATE TABLE kategorie (
  id_kategorii INT AUTO_INCREMENT PRIMARY KEY,
  nazwa VARCHAR(50) NOT NULL UNIQUE,
  opis VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

-- ---------- Tabela: sprzet ----------
CREATE TABLE sprzet (
  id_sprzetu INT AUTO_INCREMENT PRIMARY KEY,
  nazwa VARCHAR(100) NOT NULL,
  id_kategorii INT NOT NULL,
  numer_seryjny VARCHAR(30) NOT NULL UNIQUE,
  cena_za_dzien DECIMAL(6,2) NOT NULL,
  dostepny TINYINT(1) NOT NULL DEFAULT 1,   -- 1 = dostępny, 0 = wypożyczony
  opis VARCHAR(255),
  FOREIGN KEY (id_kategorii) REFERENCES kategorie(id_kategorii)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

-- ---------- Tabela: wypozyczenia ----------
CREATE TABLE wypozyczenia (
  id_wypozyczenia INT AUTO_INCREMENT PRIMARY KEY,
  id_klienta INT NOT NULL,
  data_wypozyczenia DATE NOT NULL,
  planowany_zwrot DATE NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'aktywne',  -- 'aktywne' lub 'zakonczone'
  FOREIGN KEY (id_klienta) REFERENCES klienci(id_klienta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

-- ---------- Tabela: pozycje_wypozyczenia (tabela pośrednia N:M) ----------
CREATE TABLE pozycje_wypozyczenia (
  id_pozycji INT AUTO_INCREMENT PRIMARY KEY,
  id_wypozyczenia INT NOT NULL,
  id_sprzetu INT NOT NULL,
  data_zwrotu DATE DEFAULT NULL,  -- NULL = sprzęt jeszcze nie oddany
  FOREIGN KEY (id_wypozyczenia) REFERENCES wypozyczenia(id_wypozyczenia),
  FOREIGN KEY (id_sprzetu) REFERENCES sprzet(id_sprzetu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

-- =====================================================
-- DANE TESTOWE (wszystkie dane klientów są fikcyjne)
-- =====================================================

INSERT INTO klienci (imie, nazwisko, email, telefon, miasto) VALUES
('Adam', 'Nowicki', 'adam.nowicki@example.com', '501100200', 'Warszawa'),
('Ewa', 'Kowalczyk', 'ewa.kowalczyk@example.com', '502200300', 'Kielce'),
('Piotr', 'Zieliński', 'piotr.zielinski@example.com', '503300400', 'Radom'),
('Katarzyna', 'Wójcik', 'kasia.wojcik@example.com', '504400500', 'Warszawa'),
('Michał', 'Lewandowski', 'michal.lew@example.com', '505500600', 'Łódź'),
('Anna', 'Kamińska', 'anna.kaminska@example.com', '506600700', 'Kraków'),
('Tomasz', 'Szymański', 'tomasz.szym@example.com', '507700800', 'Lublin'),
('Magdalena', 'Dąbrowska', 'magda.dabrowska@example.com', '508800900', 'Warszawa'),
('Jakub', 'Mazur', 'jakub.mazur@example.com', '509900100', 'Piaseczno'),
('Natalia', 'Krawczyk', 'natalia.krawczyk@example.com', '510100200', 'Kielce');

INSERT INTO kategorie (nazwa, opis) VALUES
('Laptopy', 'Laptopy biurowe i gamingowe'),
('Monitory', 'Monitory LCD i LED'),
('Projektory', 'Projektory do prezentacji'),
('Drukarki', 'Drukarki laserowe i atramentowe'),
('Akcesoria', 'Klawiatury, myszy, słuchawki, kamery'),
('Tablety', 'Tablety z systemem Android i iPadOS');

-- 3 rekordy z identyfikatorem autora (pole opis): id 1, 6, 10
INSERT INTO sprzet (nazwa, id_kategorii, numer_seryjny, cena_za_dzien, dostepny, opis) VALUES
('Laptop Dell Latitude 5420', 1, 'BR-LAP-001', 45.00, 0, 'Sprzęt testowy – Dzianis Buzuk 5TI'),
('Laptop Lenovo ThinkPad T14', 1, 'BR-LAP-002', 50.00, 1, '16 GB RAM, SSD 512 GB'),
('Laptop HP ProBook 450 G9', 1, 'BR-LAP-003', 40.00, 1, 'Intel i5, 15,6 cala'),
('Laptop ASUS TUF Gaming F15', 1, 'BR-LAP-004', 70.00, 1, 'RTX 3050, do gier'),
('Laptop Apple MacBook Air M2', 1, 'BR-LAP-005', 80.00, 0, '13,6 cala, 8 GB RAM'),
('Monitor Dell P2422H 24"', 2, 'BR-MON-001', 15.00, 0, 'Sprzęt testowy – Dzianis Buzuk 5TI'),
('Monitor LG 27UL500 27"', 2, 'BR-MON-002', 20.00, 1, 'Rozdzielczość 4K'),
('Monitor Samsung Odyssey G5', 2, 'BR-MON-003', 25.00, 0, '144 Hz, zakrzywiony'),
('Monitor iiyama ProLite 22"', 2, 'BR-MON-004', 12.00, 1, 'Full HD'),
('Projektor Epson EB-X49', 3, 'BR-PRO-001', 60.00, 1, 'Sprzęt testowy – Dzianis Buzuk 5TI'),
('Projektor BenQ MW560', 3, 'BR-PRO-002', 55.00, 1, '4000 lumenów'),
('Projektor Optoma HD146X', 3, 'BR-PRO-003', 65.00, 0, 'Full HD'),
('Drukarka HP LaserJet M110we', 4, 'BR-DRU-001', 20.00, 1, 'Laserowa, mono'),
('Drukarka Brother DCP-L2532DW', 4, 'BR-DRU-002', 25.00, 0, 'Urządzenie wielofunkcyjne'),
('Drukarka Canon PIXMA G3570', 4, 'BR-DRU-003', 18.00, 1, 'Atramentowa, kolor'),
('Klawiatura Logitech MX Keys', 5, 'BR-AKC-001', 8.00, 0, 'Bezprzewodowa'),
('Mysz Logitech MX Master 3S', 5, 'BR-AKC-002', 7.00, 1, 'Bezprzewodowa'),
('Słuchawki Sony WH-1000XM4', 5, 'BR-AKC-003', 15.00, 1, 'Redukcja szumów'),
('Kamera Logitech C920', 5, 'BR-AKC-004', 10.00, 0, 'Full HD, do wideorozmów'),
('Tablet Samsung Galaxy Tab S6 Lite', 6, 'BR-TAB-001', 30.00, 1, '10,4 cala, rysik'),
('Tablet Apple iPad 10', 6, 'BR-TAB-002', 40.00, 0, '64 GB'),
('Router TP-Link Archer AX55', 5, 'BR-AKC-005', 9.00, 1, 'Wi-Fi 6');

-- 8 wypożyczeń zakończonych + 4 aktywne
INSERT INTO wypozyczenia (id_klienta, data_wypozyczenia, planowany_zwrot, status) VALUES
(1, '2026-10-01', '2026-10-05', 'zakonczone'),
(2, '2026-10-03', '2026-10-10', 'zakonczone'),
(3, '2026-10-07', '2026-10-14', 'zakonczone'),
(4, '2026-10-12', '2026-10-15', 'zakonczone'),
(5, '2026-10-18', '2026-10-25', 'zakonczone'),
(1, '2026-10-22', '2026-10-29', 'zakonczone'),
(6, '2026-11-02', '2026-11-09', 'zakonczone'),
(7, '2026-11-10', '2026-11-17', 'zakonczone'),
(8, '2026-11-20', '2026-12-04', 'aktywne'),
(9, '2026-11-25', '2026-12-05', 'aktywne'),
(10, '2026-11-28', '2026-12-08', 'aktywne'),
(2, '2026-11-30', '2026-12-03', 'aktywne');

-- data_zwrotu = NULL oznacza, że sprzęt jest nadal u klienta
INSERT INTO pozycje_wypozyczenia (id_wypozyczenia, id_sprzetu, data_zwrotu) VALUES
(1, 2, '2026-10-05'),
(1, 17, '2026-10-05'),
(2, 10, '2026-10-09'),
(3, 6, '2026-10-14'),
(3, 16, '2026-10-14'),
(4, 13, '2026-10-15'),
(5, 4, '2026-10-25'),
(5, 18, '2026-10-24'),
(6, 11, '2026-10-29'),
(7, 20, '2026-11-09'),
(7, 7, '2026-11-08'),
(8, 3, '2026-11-17'),
(9, 1, NULL),
(9, 6, NULL),
(10, 12, NULL),
(10, 19, NULL),
(11, 5, NULL),
(11, 8, NULL),
(11, 21, NULL),
(12, 14, NULL),
(12, 16, NULL);
