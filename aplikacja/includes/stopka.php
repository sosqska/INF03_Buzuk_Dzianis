</main>

<footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo $firma; ?> – projekt INF.03, <?php echo $autor; ?> <?php echo $klasa; ?></p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
<?php
// Zamykamy połączenie z bazą
mysqli_close($polaczenie);
?>
