<?php
require 'includes/db.php';

$bledy = [];
$komunikat = '';

$imie = '';
$nazwisko = '';
$email = '';
$telefon = '';
$miasto = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $imie = trim($_POST['imie']);
    $nazwisko = trim($_POST['nazwisko']);
    $email = trim($_POST['email']);
    $telefon = trim($_POST['telefon']);
    $miasto = trim($_POST['miasto']);

    // Walidacja PHP
    if (mb_strlen($imie) < 2 || mb_strlen($imie) > 50) {
        $bledy[] = 'Imię musi mieć od 2 do 50 znaków.';
    }
    if (mb_strlen($nazwisko) < 2 || mb_strlen($nazwisko) > 50) {
        $bledy[] = 'Nazwisko musi mieć od 2 do 50 znaków.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $bledy[] = 'Podaj poprawny adres e-mail.';
    }
    // telefon nie jest wymagany, ale jeśli jest – 9 cyfr
    if ($telefon != '' && !preg_match('/^[0-9]{9}$/', $telefon)) {
        $bledy[] = 'Telefon musi mieć 9 cyfr.';
    }

    if (count($bledy) == 0) {
        $zapytanie = mysqli_prepare($polaczenie,
            'INSERT INTO klienci (imie, nazwisko, email, telefon, miasto) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($zapytanie, 'sssss', $imie, $nazwisko, $email, $telefon, $miasto);

        if (mysqli_stmt_execute($zapytanie)) {
            $komunikat = 'Dodano klienta ' . htmlspecialchars($imie . ' ' . $nazwisko) . '.';
            $imie = ''; $nazwisko = ''; $email = ''; $telefon = ''; $miasto = '';
        } else if (mysqli_errno($polaczenie) == 1062) {
            $bledy[] = 'Klient z takim adresem e-mail już istnieje.';
        } else {
            $bledy[] = 'Błąd zapisu do bazy.';
        }
    }
}

$tytul = 'Dodaj klienta';
require 'includes/naglowek.php';
?>

<?php if ($komunikat != '') { ?>
    <p class="komunikat sukces"><?php echo $komunikat; ?></p>
<?php } ?>
<?php foreach ($bledy as $blad) { ?>
    <p class="komunikat blad"><?php echo $blad; ?></p>
<?php } ?>

<div id="bledy-js"></div>

<form class="formularz" method="post" action="klient_dodaj.php" onsubmit="return sprawdzKlienta()">
    <label for="imie">Imię:</label>
    <input type="text" id="imie" name="imie" maxlength="50" required value="<?php echo htmlspecialchars($imie); ?>">

    <label for="nazwisko">Nazwisko:</label>
    <input type="text" id="nazwisko" name="nazwisko" maxlength="50" required value="<?php echo htmlspecialchars($nazwisko); ?>">

    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" maxlength="100" required value="<?php echo htmlspecialchars($email); ?>">

    <label for="telefon">Telefon (9 cyfr):</label>
    <input type="tel" id="telefon" name="telefon" maxlength="9" value="<?php echo htmlspecialchars($telefon); ?>">

    <label for="miasto">Miasto:</label>
    <input type="text" id="miasto" name="miasto" maxlength="50" value="<?php echo htmlspecialchars($miasto); ?>">

    <button type="submit" class="przycisk">Zapisz</button>
</form>

<?php require 'includes/stopka.php'; ?>
