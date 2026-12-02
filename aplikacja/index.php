<?php
require 'includes/db.php';
$tytul = 'Strona główna';
require 'includes/naglowek.php';
?>

<section class="opis">
    <p>
        <strong>SmartRent</strong> to wypożyczalnia sprzętu komputerowego.
        Wypożyczamy laptopy, monitory, projektory, drukarki, tablety i akcesoria
        – na jeden dzień albo na dłużej. Płacisz tylko za dni, w których korzystasz ze sprzętu.
    </p>
    <p>
        Aplikacja służy pracownikom wypożyczalni do zarządzania sprzętem, klientami
        i wypożyczeniami oraz do sprawdzania statystyk.
    </p>
</section>

<section class="kafelki">
    <a class="kafelek" href="sprzet.php">
        <h3>Sprzęt</h3>
        <p>Lista urządzeń, wyszukiwarka i filtrowanie</p>
    </a>
    <a class="kafelek" href="klienci.php">
        <h3>Klienci</h3>
        <p>Lista klientów, dodawanie i edycja</p>
    </a>
    <a class="kafelek" href="wypozyczenie_nowe.php">
        <h3>Nowe wypożyczenie</h3>
        <p>Wybierz klienta i sprzęt</p>
    </a>
    <a class="kafelek" href="statystyki.php">
        <h3>Statystyki</h3>
        <p>Podsumowanie danych z bazy</p>
    </a>
</section>

<?php require 'includes/stopka.php'; ?>
