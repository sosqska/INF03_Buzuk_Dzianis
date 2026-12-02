<?php
require 'includes/db.php';

$lista = mysqli_query($polaczenie, 'SELECT * FROM klienci ORDER BY nazwisko, imie');

$tytul = 'Lista klientów';
require 'includes/naglowek.php';
?>

<div class="filtry">
    <a class="przycisk" href="klient_dodaj.php">+ Dodaj klienta</a>
</div>

<div class="tabela-kontener">
<table>
    <thead>
        <tr>
            <th>Imię</th>
            <th>Nazwisko</th>
            <th>E-mail</th>
            <th>Telefon</th>
            <th>Miasto</th>
            <th>Data rejestracji</th>
            <th>Akcje</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($k = mysqli_fetch_assoc($lista)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($k['imie']); ?></td>
            <td><?php echo htmlspecialchars($k['nazwisko']); ?></td>
            <td><?php echo htmlspecialchars($k['email']); ?></td>
            <td><?php echo htmlspecialchars($k['telefon']); ?></td>
            <td><?php echo htmlspecialchars($k['miasto']); ?></td>
            <td><?php echo date('d.m.Y', strtotime($k['data_rejestracji'])); ?></td>
            <td><a class="przycisk maly" href="klient_edytuj.php?id=<?php echo $k['id_klienta']; ?>">Edytuj</a></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

<?php require 'includes/stopka.php'; ?>
