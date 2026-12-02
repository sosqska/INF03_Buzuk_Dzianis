<?php
// Wspólny nagłówek dla wszystkich podstron.
// Przed dołączeniem tego pliku ustawiamy zmienną $tytul.

$firma = 'SmartRent';
$autor = 'Dzianis Buzuk';
$nr_dziennika = '6';   // numer w dzienniku
$klasa = '5TI';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tytul; ?> – <?php echo $firma; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo">
        <h1><?php echo $firma; ?></h1>
        <p>Wypożyczalnia sprzętu komputerowego</p>
    </div>
    <div class="autor">
        <p><?php echo $autor; ?>, nr <?php echo $nr_dziennika; ?>, klasa <?php echo $klasa; ?></p>
        <!-- Godzina z serwera, potem co sekundę odświeżana przez JavaScript -->
        <p id="zegar"><?php echo date('d.m.Y H:i:s'); ?></p>
    </div>
</header>

<nav>
    <a href="index.php">Strona główna</a>
    <a href="sprzet.php">Sprzęt</a>
    <a href="sprzet_dodaj.php">Dodaj sprzęt</a>
    <a href="klienci.php">Klienci</a>
    <a href="klient_dodaj.php">Dodaj klienta</a>
    <a href="wypozyczenia.php">Wypożyczenia</a>
    <a href="wypozyczenie_nowe.php">Nowe wypożyczenie</a>
    <a href="statystyki.php">Statystyki</a>
</nav>

<main>
    <h2><?php echo $tytul; ?></h2>
