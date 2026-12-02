<?php
require 'includes/db.php';

$komunikat = '';
$typ_komunikatu = '';

// ---------- ZWROT URZĄDZENIA (POST) ----------
if (isset($_POST['zwrot_id'])) {
    $id_pozycji = (int)$_POST['zwrot_id'];

    // Szukamy pozycji, która jeszcze nie została zwrócona
    $zapytanie = mysqli_prepare($polaczenie,
        'SELECT id_wypozyczenia, id_sprzetu FROM pozycje_wypozyczenia WHERE id_pozycji = ? AND data_zwrotu IS NULL');
    mysqli_stmt_bind_param($zapytanie, 'i', $id_pozycji);
    mysqli_stmt_execute($zapytanie);
    $wynik = mysqli_stmt_get_result($zapytanie);
    $pozycja = mysqli_fetch_assoc($wynik);

    if (!$pozycja) {
        $komunikat = 'Nie znaleziono takiej pozycji albo sprzęt został już zwrócony.';
        $typ_komunikatu = 'blad';
    } else {
        $id_wypozyczenia = $pozycja['id_wypozyczenia'];
        $id_sprzetu = $pozycja['id_sprzetu'];

        mysqli_begin_transaction($polaczenie);
        $ok = true;

        // 1. Zapisujemy datę zwrotu
        $zapytanie = mysqli_prepare($polaczenie,
            'UPDATE pozycje_wypozyczenia SET data_zwrotu = CURDATE() WHERE id_pozycji = ?');
        mysqli_stmt_bind_param($zapytanie, 'i', $id_pozycji);
        if (!mysqli_stmt_execute($zapytanie)) {
            $ok = false;
        }

        // 2. Sprzęt znowu jest dostępny
        $zapytanie = mysqli_prepare($polaczenie, 'UPDATE sprzet SET dostepny = 1 WHERE id_sprzetu = ?');
        mysqli_stmt_bind_param($zapytanie, 'i', $id_sprzetu);
        if (!mysqli_stmt_execute($zapytanie)) {
            $ok = false;
        }

        // 3. Jeśli w wypożyczeniu nie ma już niezwróconego sprzętu – zamykamy je
        $zapytanie = mysqli_prepare($polaczenie,
            'SELECT COUNT(*) AS ile FROM pozycje_wypozyczenia WHERE id_wypozyczenia = ? AND data_zwrotu IS NULL');
        mysqli_stmt_bind_param($zapytanie, 'i', $id_wypozyczenia);
        mysqli_stmt_execute($zapytanie);
        $wynik = mysqli_stmt_get_result($zapytanie);
        $wiersz = mysqli_fetch_assoc($wynik);

        if ($wiersz['ile'] == 0) {
            $zapytanie = mysqli_prepare($polaczenie,
                "UPDATE wypozyczenia SET status = 'zakonczone' WHERE id_wypozyczenia = ?");
            mysqli_stmt_bind_param($zapytanie, 'i', $id_wypozyczenia);
            if (!mysqli_stmt_execute($zapytanie)) {
                $ok = false;
            }
        }

        if ($ok) {
            mysqli_commit($polaczenie);
            $komunikat = 'Zarejestrowano zwrot. Sprzęt jest znowu dostępny.';
            $typ_komunikatu = 'sukces';
        } else {
            mysqli_rollback($polaczenie);
            $komunikat = 'Błąd podczas rejestrowania zwrotu.';
            $typ_komunikatu = 'blad';
        }
    }
}

// ---------- SORTOWANIE ----------
// Do zapytania wstawiamy tylko jedną z dwóch bezpiecznych wartości
if (isset($_GET['sort']) && $_GET['sort'] == 'asc') {
    $kierunek = 'ASC';
} else {
    $kierunek = 'DESC';
}

$sql = "SELECT wypozyczenia.id_wypozyczenia, klienci.imie, klienci.nazwisko,
               wypozyczenia.data_wypozyczenia, wypozyczenia.planowany_zwrot, wypozyczenia.status,
               sprzet.nazwa AS sprzet, pozycje_wypozyczenia.id_pozycji, pozycje_wypozyczenia.data_zwrotu
        FROM wypozyczenia
        JOIN klienci ON wypozyczenia.id_klienta = klienci.id_klienta
        JOIN pozycje_wypozyczenia ON wypozyczenia.id_wypozyczenia = pozycje_wypozyczenia.id_wypozyczenia
        JOIN sprzet ON pozycje_wypozyczenia.id_sprzetu = sprzet.id_sprzetu
        ORDER BY wypozyczenia.data_wypozyczenia $kierunek, wypozyczenia.id_wypozyczenia $kierunek";
$lista = mysqli_query($polaczenie, $sql);

$tytul = 'Wypożyczenia – raport';
require 'includes/naglowek.php';
?>

<?php if ($komunikat != '') { ?>
    <p class="komunikat <?php echo $typ_komunikatu; ?>"><?php echo $komunikat; ?></p>
<?php } ?>

<div class="filtry">
    <span>Sortuj według daty:</span>
    <a class="przycisk maly <?php if ($kierunek == 'DESC') echo 'aktywny'; ?>" href="wypozyczenia.php?sort=desc">Najnowsze</a>
    <a class="przycisk maly <?php if ($kierunek == 'ASC') echo 'aktywny'; ?>" href="wypozyczenia.php?sort=asc">Najstarsze</a>
    <a class="przycisk" href="wypozyczenie_nowe.php">+ Nowe wypożyczenie</a>
</div>

<div class="tabela-kontener">
<table>
    <thead>
        <tr>
            <th>Nr</th>
            <th>Klient</th>
            <th>Data wypożyczenia</th>
            <th>Planowany zwrot</th>
            <th>Sprzęt</th>
            <th>Zwrot</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($w = mysqli_fetch_assoc($lista)) { ?>
        <tr>
            <td><?php echo $w['id_wypozyczenia']; ?></td>
            <td><?php echo htmlspecialchars($w['imie'] . ' ' . $w['nazwisko']); ?></td>
            <td><?php echo $w['data_wypozyczenia']; ?></td>
            <td><?php echo $w['planowany_zwrot']; ?></td>
            <td><?php echo htmlspecialchars($w['sprzet']); ?></td>
            <td>
                <?php if ($w['data_zwrotu'] == null) { ?>
                    <form method="post" action="wypozyczenia.php">
                        <input type="hidden" name="zwrot_id" value="<?php echo $w['id_pozycji']; ?>">
                        <button type="submit" class="przycisk maly">Zarejestruj zwrot</button>
                    </form>
                <?php } else { ?>
                    <?php echo $w['data_zwrotu']; ?>
                <?php } ?>
            </td>
            <td>
                <?php if ($w['status'] == 'aktywne') { ?>
                    <span class="niedostepny">aktywne</span>
                <?php } else { ?>
                    <span class="dostepny">zakończone</span>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

<?php require 'includes/stopka.php'; ?>
