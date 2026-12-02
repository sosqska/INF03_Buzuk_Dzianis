<?php
require 'includes/db.php';

$komunikat = '';
$typ_komunikatu = '';   // 'sukces' albo 'blad'

// ---------- USUWANIE SPRZĘTU (formularz wysłany metodą POST) ----------
if (isset($_POST['usun_id'])) {
    $id = (int)$_POST['usun_id'];

    // 1. Czy taki sprzęt w ogóle istnieje?
    $zapytanie = mysqli_prepare($polaczenie, 'SELECT nazwa FROM sprzet WHERE id_sprzetu = ?');
    mysqli_stmt_bind_param($zapytanie, 'i', $id);
    mysqli_stmt_execute($zapytanie);
    $wynik = mysqli_stmt_get_result($zapytanie);
    $sprzet = mysqli_fetch_assoc($wynik);

    if (!$sprzet) {
        $komunikat = 'Taki sprzęt nie istnieje.';
        $typ_komunikatu = 'blad';
    } else {
        // 2. Czy sprzęt był kiedyś wypożyczony? Jeśli tak – nie usuwamy (spójność danych)
        $zapytanie = mysqli_prepare($polaczenie, 'SELECT COUNT(*) AS ile FROM pozycje_wypozyczenia WHERE id_sprzetu = ?');
        mysqli_stmt_bind_param($zapytanie, 'i', $id);
        mysqli_stmt_execute($zapytanie);
        $wynik = mysqli_stmt_get_result($zapytanie);
        $wiersz = mysqli_fetch_assoc($wynik);

        if ($wiersz['ile'] > 0) {
            $komunikat = 'Nie można usunąć „' . htmlspecialchars($sprzet['nazwa']) . '” – sprzęt występuje w wypożyczeniach.';
            $typ_komunikatu = 'blad';
        } else {
            // 3. Usuwamy
            $zapytanie = mysqli_prepare($polaczenie, 'DELETE FROM sprzet WHERE id_sprzetu = ?');
            mysqli_stmt_bind_param($zapytanie, 'i', $id);
            if (mysqli_stmt_execute($zapytanie)) {
                $komunikat = 'Usunięto sprzęt „' . htmlspecialchars($sprzet['nazwa']) . '”.';
                $typ_komunikatu = 'sukces';
            } else {
                $komunikat = 'Błąd podczas usuwania.';
                $typ_komunikatu = 'blad';
            }
        }
    }
}

// ---------- POBRANIE LISTY SPRZĘTU ----------
$sql = 'SELECT sprzet.id_sprzetu, sprzet.nazwa, kategorie.nazwa AS kategoria,
               sprzet.numer_seryjny, sprzet.cena_za_dzien, sprzet.dostepny
        FROM sprzet
        JOIN kategorie ON sprzet.id_kategorii = kategorie.id_kategorii
        ORDER BY sprzet.nazwa';
$lista = mysqli_query($polaczenie, $sql);

// Kategorie do listy rozwijanej (filtr)
$kategorie = mysqli_query($polaczenie, 'SELECT nazwa FROM kategorie ORDER BY nazwa');

$tytul = 'Lista sprzętu';
require 'includes/naglowek.php';
?>

<?php if ($komunikat != '') { ?>
    <p class="komunikat <?php echo $typ_komunikatu; ?>"><?php echo $komunikat; ?></p>
<?php } ?>

<div class="filtry">
    <label for="szukaj">Szukaj po nazwie:</label>
    <input type="text" id="szukaj" placeholder="np. Laptop" oninput="filtrujSprzet()">

    <label for="filtr-kategoria">Kategoria:</label>
    <select id="filtr-kategoria" onchange="filtrujSprzet()">
        <option value="">Wszystkie</option>
        <?php while ($kat = mysqli_fetch_assoc($kategorie)) { ?>
            <option value="<?php echo htmlspecialchars($kat['nazwa']); ?>"><?php echo htmlspecialchars($kat['nazwa']); ?></option>
        <?php } ?>
    </select>

    <a class="przycisk" href="sprzet_dodaj.php">+ Dodaj sprzęt</a>
</div>

<div class="tabela-kontener">
<table id="tabela-sprzet">
    <thead>
        <tr>
            <th>Nazwa</th>
            <th>Kategoria</th>
            <th>Nr seryjny</th>
            <th>Cena / dzień</th>
            <th>Dostępność</th>
            <th>Akcje</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($s = mysqli_fetch_assoc($lista)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($s['nazwa']); ?></td>
            <td><?php echo htmlspecialchars($s['kategoria']); ?></td>
            <td><?php echo htmlspecialchars($s['numer_seryjny']); ?></td>
            <td><?php echo $s['cena_za_dzien']; ?> zł</td>
            <td>
                <?php if ($s['dostepny'] == 1) { ?>
                    <span class="dostepny">dostępny</span>
                <?php } else { ?>
                    <span class="niedostepny">wypożyczony</span>
                <?php } ?>
            </td>
            <td class="akcje">
                <a class="przycisk maly" href="sprzet_edytuj.php?id=<?php echo $s['id_sprzetu']; ?>">Edytuj</a>
                <form method="post" action="sprzet.php" onsubmit="return potwierdzUsuniecie()">
                    <input type="hidden" name="usun_id" value="<?php echo $s['id_sprzetu']; ?>">
                    <button type="submit" class="przycisk maly czerwony">Usuń</button>
                </form>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

<p id="brak-wynikow" class="ukryty">Brak sprzętu spełniającego warunki.</p>

<?php require 'includes/stopka.php'; ?>
