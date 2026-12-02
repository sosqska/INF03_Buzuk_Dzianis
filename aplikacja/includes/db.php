<?php
// Plik łączący się z bazą danych (mysqli)
// Na XAMPP domyślnie: użytkownik root, puste hasło

$serwer = 'localhost';
$uzytkownik = 'root';
$haslo = '';
$nazwa_bazy = 'wypozyczalnia_NR_buzuk';

// Wyłączamy wyjątki – błędy sprawdzamy sami za pomocą if
mysqli_report(MYSQLI_REPORT_OFF);

$polaczenie = mysqli_connect($serwer, $uzytkownik, $haslo, $nazwa_bazy);

if (!$polaczenie) {
    die('Nie udało się połączyć z bazą danych: ' . mysqli_connect_error());
}

// Polskie znaki
mysqli_set_charset($polaczenie, 'utf8');

// Strefa czasowa dla funkcji date()
date_default_timezone_set('Europe/Warsaw');
