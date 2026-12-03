<?php
$numero = isset($_GET['numero']) ? (int) $_GET['numero'] : 5;
$i = 1;
$limite = 10;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla del <?= $numero ?></title>
</head>
<body>
    <h1>Tabla de multiplicar del <?= $numero ?></h1>

    <form method="get">
        <label for="numero">Número:</label>
        <input type="number" id="numero" name="numero" value="<?= $numero ?>" required>
        <button type="submit">Calcular</button>
    </form>

    <ul>
        <?php while ($i <= $limite): ?>
            <li><?= $numero ?> &times; <?= $i ?> = <?= $numero * $i ?></li>
            <?php $i++; ?>
        <?php endwhile; ?>
    </ul>
</body>
</html>
