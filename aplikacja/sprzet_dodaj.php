<?php
require 'includes/db.php';

$bledy = [];        // tablica z błędami walidacji
$komunikat = '';

// Wartości pól (żeby po błędzie formularz się nie czyścił)
$nazwa = '';
$id_kategorii = '';
$numer = '';
$cena = '';
$opis = '';

// ---------- OBSŁUGA FORMULARZA ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nazwa = trim($_POST['nazwa']);
    $id_kategorii = (int)$_POST['id_kategorii'];
    $numer = trim($_POST['numer_seryjny']);
    $cena = $_POST['cena'];
    $opis = trim($_POST['opis']);

    // Walidacja po stronie PHP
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

    // Jeśli nie ma błędów – zapisujemy do bazy
    if (count($bledy) == 0) {
        $zapytanie = mysqli_prepare($polaczenie,
            'INSERT INTO sprzet (nazwa, id_kategorii, numer_seryjny, cena_za_dzien, opis) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($zapytanie, 'sisds', $nazwa, $id_kategorii, $numer, $cena, $opis);

        if (mysqli_stmt_execute($zapytanie)) {
            $komunikat = 'Dodano sprzęt „' . htmlspecialchars($nazwa) . '”.';
            // czyścimy pola
            $nazwa = ''; $id_kategorii = ''; $numer = ''; $cena = ''; $opis = '';
        } else if (mysqli_errno($polaczenie) == 1062) {
            // 1062 = duplikat wartości UNIQUE
            $bledy[] = 'Sprzęt o takim numerze seryjnym już istnieje.';
        } else {
            $bledy[] = 'Błąd zapisu do bazy.';
        }
    }
}

$kategorie = mysqli_query($polaczenie, 'SELECT id_kategorii, nazwa FROM kategorie ORDER BY nazwa');

$tytul = 'Dodaj sprzęt';
require 'includes/naglowek.php';
?>

<?php if ($komunikat != '') { ?>
    <p class="komunikat sukces"><?php echo $komunikat; ?></p>
<?php } ?>

<?php foreach ($bledy as $blad) { ?>
    <p class="komunikat blad"><?php echo $blad; ?></p>
<?php } ?>

<!-- Tutaj JavaScript wypisze błędy bez przeładowania strony -->
<div id="bledy-js"></div>

<form class="formularz" method="post" action="sprzet_dodaj.php" onsubmit="return sprawdzSprzet()">
    <label for="nazwa">Nazwa urządzenia:</label>
    <input type="text" id="nazwa" name="nazwa" maxlength="100" required value="<?php echo htmlspecialchars($nazwa); ?>">

    <label for="id_kategorii">Kategoria:</label>
    <select id="id_kategorii" name="id_kategorii" required>
        <option value="">-- wybierz --</option>
        <?php while ($kat = mysqli_fetch_assoc($kategorie)) { ?>
            <option value="<?php echo $kat['id_kategorii']; ?>" <?php if ($kat['id_kategorii'] == $id_kategorii) echo 'selected'; ?>>
                <?php echo htmlspecialchars($kat['nazwa']); ?>
            </option>
        <?php } ?>
    </select>

    <label for="numer_seryjny">Numer seryjny:</label>
    <input type="text" id="numer_seryjny" name="numer_seryjny" maxlength="30" required value="<?php echo htmlspecialchars($numer); ?>">

    <label for="cena">Cena za dzień (zł):</label>
    <input type="number" id="cena" name="cena" min="0.01" max="1000" step="0.01" required value="<?php echo htmlspecialchars($cena); ?>">

    <label for="opis">Opis:</label>
    <textarea id="opis" name="opis" maxlength="255" rows="3"><?php echo htmlspecialchars($opis); ?></textarea>

    <button type="submit" class="przycisk">Zapisz</button>
</form>

<?php require 'includes/stopka.php'; ?>
