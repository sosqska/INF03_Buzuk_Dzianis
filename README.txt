PROJEKT INF.03 – Wypożyczalnia sprzętu komputerowego "BuzzRent"
Autor: Dzianis Buzuk, klasa 5TI, nr w dzienniku: NR

URUCHOMIENIE
1. Uruchom XAMPP i włącz moduły Apache oraz MySQL.
2. Skopiuj folder "aplikacja" do C:\xampp\htdocs\ (np. jako C:\xampp\htdocs\buzzrent).
3. Wejdź na http://localhost/phpmyadmin, zakładka "Import",
   wybierz plik baza_danych/baza.sql i kliknij "Importuj".
   Plik sam tworzy bazę wypozyczalnia_NR_buzuk (kodowanie utf8_polish_ci),
   tabele, relacje i dane testowe.
4. Otwórz w przeglądarce: http://localhost/buzzrent/index.php

KONFIGURACJA POŁĄCZENIA Z BAZĄ
Plik: aplikacja/includes/db.php
  $serwer     = 'localhost';
  $uzytkownik = 'root';
  $haslo      = '';        <- domyślnie puste w XAMPP, wpisz własne jeśli jest inne
  $nazwa_bazy = 'wypozyczalnia_NR_buzuk';

STRUKTURA
aplikacja/                 – kod strony (PHP, CSS, JS)
  index.php                – strona główna
  sprzet.php               – lista sprzętu, wyszukiwarka, filtr, usuwanie
  sprzet_dodaj.php         – dodawanie sprzętu
  sprzet_edytuj.php        – edycja sprzętu
  klienci.php              – lista klientów
  klient_dodaj.php         – dodawanie klienta
  klient_edytuj.php        – edycja klienta
  wypozyczenia.php         – raport wypożyczeń, sortowanie, zwrot sprzętu
  wypozyczenie_nowe.php    – nowe wypożyczenie + kalkulator kosztu
  statystyki.php           – panel statystyk
  includes/db.php          – połączenie z bazą (mysqli)
  includes/naglowek.php    – wspólny nagłówek i menu
  includes/stopka.php      – wspólna stopka
  css/style.css            – arkusz stylów
  js/script.js             – skrypty JavaScript
baza_danych/baza.sql       – struktura bazy + dane testowe
baza_danych/zapytania.sql  – zapytania z zadań 9–11
dokumentacja/              – dokumentacja PDF i zrzuty ekranu

URUCHOMIENIE ONLINE (GitHub Codespaces)
Na stronie repozytorium: Code -> Codespaces -> Create codespace.
Po kilku minutach strona otworzy się sama (port 8080).
