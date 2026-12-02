<?php
require 'includes/db.php';

// Funkcja pomocnicza: wykonuje zapytanie zwracające jedną liczbę
function pobierzLiczbe($polaczenie, $sql) {
    $wynik = mysqli_query($polaczenie, $sql);
    $wiersz = mysqli_fetch_row($wynik);
    return $wiersz[0];
}

$wszystkie = pobierzLiczbe($polaczenie, 'SELECT COUNT(*) FROM sprzet');
$dostepne = pobierzLiczbe($polaczenie, 'SELECT COUNT(*) FROM sprzet WHERE dostepny = 1');
$klienci = pobierzLiczbe($polaczenie, 'SELECT COUNT(*) FROM klienci');
$aktywne = pobierzLiczbe($polaczenie, "SELECT COUNT(*) FROM wypozyczenia WHERE status = 'aktywne'");

// LEFT JOIN – żeby pokazać też kategorie bez sprzętu (wtedy 0)
$kategorie = mysqli_query($polaczenie,
    'SELECT kategorie.nazwa, COUNT(sprzet.id_sprzetu) AS ile
     FROM kategorie
     LEFT JOIN sprzet ON kategorie.id_kategorii = sprzet.id_kategorii
     GROUP BY kategorie.nazwa
     ORDER BY ile DESC');

$tytul = 'Panel statystyk';
require 'includes/naglowek.php';
?>

<section class="kafelki">
    <div class="kafelek statystyka">
        <p class="liczba"><?php echo $wszystkie; ?></p>
        <p>wszystkich urządzeń</p>
    </div>
    <div class="kafelek statystyka">
        <p class="liczba"><?php echo $dostepne; ?></p>
        <p>dostępnych urządzeń</p>
    </div>
    <div class="kafelek statystyka">
        <p class="liczba"><?php echo $klienci; ?></p>
        <p>klientów</p>
    </div>
    <div class="kafelek statystyka">
        <p class="liczba"><?php echo $aktywne; ?></p>
        <p>aktywnych wypożyczeń</p>
    </div>
</section>

<h3>Liczba urządzeń w kategoriach</h3>
<div class="tabela-kontener">
<table>
    <thead>
        <tr><th>Kategoria</th><th>Liczba urządzeń</th></tr>
    </thead>
    <tbody>
    <?php while ($k = mysqli_fetch_assoc($kategorie)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($k['nazwa']); ?></td>
            <td><?php echo $k['ile']; ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

<?php require 'includes/stopka.php'; ?>
