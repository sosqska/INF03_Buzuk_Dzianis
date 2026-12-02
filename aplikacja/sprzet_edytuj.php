<?php
require 'includes/db.php';

$bledy = [];
$komunikat = '';

// id sprzętu: przy pierwszym wejściu z adresu (GET), po zapisie z formularza (POST)
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
} else if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
} else {
    $id = 0;
}

// ---------- ZAPIS ZMIAN ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nazwa = trim($_POST['nazwa']);
    $id_kategorii = (int)$_POST['id_kategorii'];
    $numer = trim($_POST['numer_seryjny']);
    $cena = $_POST['cena'];
    $opis = trim($_POST['opis']);

    if (mb_strlen($nazwa) < 3 || mb_strlen($nazwa) > 100) {
        $bledy[] = 'Nazwa musi mieć od 3 do 100 znaków.';
    }
    if ($id_kategorii <= 0) {
        $bledy[] = 'Wybierz kategorię.';
    }
    if ($numer == '' || mb_strlen($numer) > 30) {
        $bledy[] = 'Podaj numer seryjny (max 30 znaków).';
    }
    if (!is_numeric($cena) || $cena <= 0 || $cena > 1000) {
        $bledy[] = 'Cena musi być liczbą od 0.01 do 1000.';
    }

    if (count($bledy) == 0) {
        $zapytanie = mysqli_prepare($polaczenie,
            'UPDATE sprzet SET nazwa = ?, id_kategorii = ?, numer_seryjny = ?, cena_za_dzien = ?, opis = ? WHERE id_sprzetu = ?');
        mysqli_stmt_bind_param($zapytanie, 'sisdsi', $nazwa, $id_kategorii, $numer, $cena, $opis, $id);

        if (mysqli_stmt_execute($zapytanie)) {
            $komunikat = 'Zapisano zmiany.';
        } else if (mysqli_errno($polaczenie) == 1062) {
            $bledy[] = 'Sprzęt o takim numerze seryjnym już istnieje.';
        } else {
            $bledy[] = 'Błąd zapisu do bazy.';
        }
    }
}

// ---------- POBRANIE AKTUALNYCH DANYCH ----------
$zapytanie = mysqli_prepare($polaczenie, 'SELECT * FROM sprzet WHERE id_sprzetu = ?');
mysqli_stmt_bind_param($zapytanie, 'i', $id);
mysqli_stmt_execute($zapytanie);
$wynik = mysqli_stmt_get_result($zapytanie);
$sprzet = mysqli_fetch_assoc($wynik);

// Jeśli był błąd walidacji – pokazujemy to, co wpisał użytkownik
if ($sprzet && count($bledy) > 0) {
    $sprzet['nazwa'] = $nazwa;
    $sprzet['id_kategorii'] = $id_kategorii;
    $sprzet['numer_seryjny'] = $numer;
    $sprzet['cena_za_dzien'] = $cena;
    $sprzet['opis'] = $opis;
}

$kategorie = mysqli_query($polaczenie, 'SELECT id_kategorii, nazwa FROM kategorie ORDER BY nazwa');

$tytul = 'Edycja sprzętu';
require 'includes/naglowek.php';
?>

<?php if (!$sprzet) { ?>

    <p class="komunikat blad">Nie znaleziono sprzętu o podanym id.</p>
    <p><a class="przycisk" href="sprzet.php">Wróć do listy</a></p>

<?php } else { ?>

    <?php if ($komunikat != '') { ?>
        <p class="komunikat sukces"><?php echo $komunikat; ?></p>
    <?php } ?>
    <?php foreach ($bledy as $blad) { ?>
        <p class="komunikat blad"><?php echo $blad; ?></p>
    <?php } ?>

    <div id="bledy-js"></div>

    <form class="formularz" method="post" action="sprzet_edytuj.php" onsubmit="return sprawdzSprzet()">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label for="nazwa">Nazwa urządzenia:</label>
        <input type="text" id="nazwa" name="nazwa" maxlength="100" required value="<?php echo htmlspecialchars($sprzet['nazwa']); ?>">

        <label for="id_kategorii">Kategoria:</label>
        <select id="id_kategorii" name="id_kategorii" required>
            <?php while ($kat = mysqli_fetch_assoc($kategorie)) { ?>
                <option value="<?php echo $kat['id_kategorii']; ?>" <?php if ($kat['id_kategorii'] == $sprzet['id_kategorii']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($kat['nazwa']); ?>
                </option>
            <?php } ?>
        </select>

        <label for="numer_seryjny">Numer seryjny:</label>
        <input type="text" id="numer_seryjny" name="numer_seryjny" maxlength="30" required value="<?php echo htmlspecialchars($sprzet['numer_seryjny']); ?>">

        <label for="cena">Cena za dzień (zł):</label>
        <input type="number" id="cena" name="cena" min="0.01" max="1000" step="0.01" required value="<?php echo htmlspecialchars($sprzet['cena_za_dzien']); ?>">

        <label for="opis">Opis:</label>
        <textarea id="opis" name="opis" maxlength="255" rows="3"><?php echo htmlspecialchars($sprzet['opis']); ?></textarea>

        <button type="submit" class="przycisk">Zapisz zmiany</button>
        <a class="przycisk szary" href="sprzet.php">Wróć do listy</a>
    </form>

<?php } ?>

<?php require 'includes/stopka.php'; ?>
