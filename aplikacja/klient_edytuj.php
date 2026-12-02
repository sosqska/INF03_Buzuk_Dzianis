<?php
require 'includes/db.php';

$bledy = [];
$komunikat = '';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
} else if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
} else {
    $id = 0;
}

// ---------- ZAPIS ZMIAN ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $imie = trim($_POST['imie']);
    $nazwisko = trim($_POST['nazwisko']);
    $email = trim($_POST['email']);
    $telefon = trim($_POST['telefon']);
    $miasto = trim($_POST['miasto']);

    if (mb_strlen($imie) < 2 || mb_strlen($imie) > 50) {
        $bledy[] = 'Imię musi mieć od 2 do 50 znaków.';
    }
    if (mb_strlen($nazwisko) < 2 || mb_strlen($nazwisko) > 50) {
        $bledy[] = 'Nazwisko musi mieć od 2 do 50 znaków.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $bledy[] = 'Podaj poprawny adres e-mail.';
    }
    if ($telefon != '' && !preg_match('/^[0-9]{9}$/', $telefon)) {
        $bledy[] = 'Telefon musi mieć 9 cyfr.';
    }

    if (count($bledy) == 0) {
        $zapytanie = mysqli_prepare($polaczenie,
            'UPDATE klienci SET imie = ?, nazwisko = ?, email = ?, telefon = ?, miasto = ? WHERE id_klienta = ?');
        mysqli_stmt_bind_param($zapytanie, 'sssssi', $imie, $nazwisko, $email, $telefon, $miasto, $id);

        if (mysqli_stmt_execute($zapytanie)) {
            $komunikat = 'Zapisano zmiany.';
        } else if (mysqli_errno($polaczenie) == 1062) {
            $bledy[] = 'Inny klient ma już taki adres e-mail.';
        } else {
            $bledy[] = 'Błąd zapisu do bazy.';
        }
    }
}

// ---------- POBRANIE DANYCH KLIENTA ----------
$zapytanie = mysqli_prepare($polaczenie, 'SELECT * FROM klienci WHERE id_klienta = ?');
mysqli_stmt_bind_param($zapytanie, 'i', $id);
mysqli_stmt_execute($zapytanie);
$wynik = mysqli_stmt_get_result($zapytanie);
$klient = mysqli_fetch_assoc($wynik);

if ($klient && count($bledy) > 0) {
    $klient['imie'] = $imie;
    $klient['nazwisko'] = $nazwisko;
    $klient['email'] = $email;
    $klient['telefon'] = $telefon;
    $klient['miasto'] = $miasto;
}

$tytul = 'Edycja klienta';
require 'includes/naglowek.php';
?>

<?php if (!$klient) { ?>

    <p class="komunikat blad">Nie znaleziono klienta o podanym id.</p>
    <p><a class="przycisk" href="klienci.php">Wróć do listy</a></p>

<?php } else { ?>

    <?php if ($komunikat != '') { ?>
        <p class="komunikat sukces"><?php echo $komunikat; ?></p>
    <?php } ?>
    <?php foreach ($bledy as $blad) { ?>
        <p class="komunikat blad"><?php echo $blad; ?></p>
    <?php } ?>

    <div id="bledy-js"></div>

    <form class="formularz" method="post" action="klient_edytuj.php" onsubmit="return sprawdzKlienta()">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label for="imie">Imię:</label>
        <input type="text" id="imie" name="imie" maxlength="50" required value="<?php echo htmlspecialchars($klient['imie']); ?>">

        <label for="nazwisko">Nazwisko:</label>
        <input type="text" id="nazwisko" name="nazwisko" maxlength="50" required value="<?php echo htmlspecialchars($klient['nazwisko']); ?>">

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" maxlength="100" required value="<?php echo htmlspecialchars($klient['email']); ?>">

        <label for="telefon">Telefon (9 cyfr):</label>
        <input type="tel" id="telefon" name="telefon" maxlength="9" value="<?php echo htmlspecialchars($klient['telefon']); ?>">

        <label for="miasto">Miasto:</label>
        <input type="text" id="miasto" name="miasto" maxlength="50" value="<?php echo htmlspecialchars($klient['miasto']); ?>">

        <button type="submit" class="przycisk">Zapisz zmiany</button>
        <a class="przycisk szary" href="klienci.php">Wróć do listy</a>
    </form>

<?php } ?>

<?php require 'includes/stopka.php'; ?>
