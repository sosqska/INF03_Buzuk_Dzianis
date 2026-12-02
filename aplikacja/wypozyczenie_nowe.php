<?php
require 'includes/db.php';

$bledy = [];
$komunikat = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_klienta = (int)$_POST['id_klienta'];
    $data = $_POST['data_wypozyczenia'];
    $dni = (int)$_POST['liczba_dni'];

    // Zaznaczone checkboxy przychodzą jako tablica sprzet[]
    if (isset($_POST['sprzet'])) {
        $wybrany_sprzet = $_POST['sprzet'];
    } else {
        $wybrany_sprzet = [];
    }

    // ---------- WALIDACJA ----------
    if ($id_klienta <= 0) {
        $bledy[] = 'Wybierz klienta.';
    }
    if (count($wybrany_sprzet) == 0) {
        $bledy[] = 'Zaznacz co najmniej jedno urządzenie.';
    }
    if ($dni < 1 || $dni > 30) {
        $bledy[] = 'Liczba dni musi być od 1 do 30.';
    }
    if (strtotime($data) === false) {
        $bledy[] = 'Podaj poprawną datę wypożyczenia.';
    }

    if (count($bledy) == 0) {
        // Data planowanego zwrotu = data wypożyczenia + liczba dni
        $planowany_zwrot = date('Y-m-d', strtotime($data . ' + ' . $dni . ' days'));

        // ---------- TRANSAKCJA ----------
        // Albo zapiszą się wszystkie zmiany, albo żadna.
        mysqli_begin_transaction($polaczenie);
        $ok = true;

        // 1. Nagłówek wypożyczenia
        $zapytanie = mysqli_prepare($polaczenie,
            'INSERT INTO wypozyczenia (id_klienta, data_wypozyczenia, planowany_zwrot) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($zapytanie, 'iss', $id_klienta, $data, $planowany_zwrot);
        if (!mysqli_stmt_execute($zapytanie)) {
            $ok = false;
            $bledy[] = 'Nie udało się zapisać wypożyczenia (czy klient istnieje?).';
        }
        $id_wypozyczenia = mysqli_insert_id($polaczenie);

        // 2. Każde urządzenie: oznaczamy jako niedostępne i dodajemy pozycję
        foreach ($wybrany_sprzet as $id_sprzetu) {
            if (!$ok) {
                break;
            }
            $id_sprzetu = (int)$id_sprzetu;

            // UPDATE zmieni wiersz tylko wtedy, gdy sprzęt jest nadal dostępny (dostepny = 1)
            $zapytanie = mysqli_prepare($polaczenie,
                'UPDATE sprzet SET dostepny = 0 WHERE id_sprzetu = ? AND dostepny = 1');
            mysqli_stmt_bind_param($zapytanie, 'i', $id_sprzetu);
            mysqli_stmt_execute($zapytanie);

            if (mysqli_stmt_affected_rows($zapytanie) != 1) {
                // 0 zmienionych wierszy = sprzęt już wypożyczony albo nie istnieje
                $ok = false;
                $bledy[] = 'Urządzenie o id ' . $id_sprzetu . ' jest niedostępne – nie zostało jeszcze zwrócone.';
                break;
            }

            $zapytanie = mysqli_prepare($polaczenie,
                'INSERT INTO pozycje_wypozyczenia (id_wypozyczenia, id_sprzetu) VALUES (?, ?)');
            mysqli_stmt_bind_param($zapytanie, 'ii', $id_wypozyczenia, $id_sprzetu);
            if (!mysqli_stmt_execute($zapytanie)) {
                $ok = false;
                $bledy[] = 'Nie udało się zapisać pozycji wypożyczenia.';
            }
        }

        if ($ok) {
            mysqli_commit($polaczenie);
            $komunikat = 'Utworzono wypożyczenie nr ' . $id_wypozyczenia . '. Planowany zwrot: ' . date('d.m.Y', strtotime($planowany_zwrot)) . '.';
        } else {
            mysqli_rollback($polaczenie);   // cofamy wszystko
        }
    }
}

// Dane do formularza
$klienci = mysqli_query($polaczenie, 'SELECT id_klienta, imie, nazwisko FROM klienci ORDER BY nazwisko');
$sprzet = mysqli_query($polaczenie,
    'SELECT sprzet.id_sprzetu, sprzet.nazwa, sprzet.cena_za_dzien, kategorie.nazwa AS kategoria
     FROM sprzet JOIN kategorie ON sprzet.id_kategorii = kategorie.id_kategorii
     WHERE sprzet.dostepny = 1
     ORDER BY kategorie.nazwa, sprzet.nazwa');

$tytul = 'Nowe wypożyczenie';
require 'includes/naglowek.php';
?>

<?php if ($komunikat != '') { ?>
    <p class="komunikat sukces"><?php echo $komunikat; ?></p>
<?php } ?>
<?php foreach ($bledy as $blad) { ?>
    <p class="komunikat blad"><?php echo $blad; ?></p>
<?php } ?>

<div id="bledy-js"></div>

<form class="formularz szeroki" method="post" action="wypozyczenie_nowe.php" onsubmit="return sprawdzWypozyczenie()">
    <label for="id_klienta">Klient:</label>
    <select id="id_klienta" name="id_klienta" required>
        <option value="">-- wybierz klienta --</option>
        <?php while ($k = mysqli_fetch_assoc($klienci)) { ?>
            <option value="<?php echo $k['id_klienta']; ?>">
                <?php echo htmlspecialchars($k['nazwisko'] . ' ' . $k['imie']); ?>
            </option>
        <?php } ?>
    </select>

    <label for="data_wypozyczenia">Data wypożyczenia:</label>
    <input type="date" id="data_wypozyczenia" name="data_wypozyczenia" required value="<?php echo date('Y-m-d'); ?>">

    <label for="liczba_dni">Liczba dni:</label>
    <input type="number" id="liczba_dni" name="liczba_dni" min="1" max="30" value="1" required oninput="obliczKoszt()">

    <p class="etykieta">Dostępny sprzęt (zaznacz co najmniej jeden):</p>
    <div class="lista-sprzetu">
        <?php while ($s = mysqli_fetch_assoc($sprzet)) { ?>
            <label class="checkbox">
                <!-- data-cena przechowuje cenę, z której korzysta kalkulator w JS -->
                <input type="checkbox" name="sprzet[]" value="<?php echo $s['id_sprzetu']; ?>"
                       data-cena="<?php echo $s['cena_za_dzien']; ?>" onchange="obliczKoszt()">
                <?php echo htmlspecialchars($s['nazwa']); ?>
                <small>(<?php echo htmlspecialchars($s['kategoria']); ?>, <?php echo $s['cena_za_dzien']; ?> zł/dzień)</small>
            </label>
        <?php } ?>
    </div>

    <p class="koszt">Orientacyjny koszt: <strong id="koszt">0.00 zł</strong></p>

    <button type="submit" class="przycisk">Wypożycz</button>
</form>

<?php require 'includes/stopka.php'; ?>
