<?php
$tabla = 0; // Inicializamos

if (isset($_POST['numero'])) {
    $tabla = intval($_POST['numero']);
    if ($tabla < 1 || $tabla > 12) {
        $error = "Por favor, ingresa un número entre 1 y 12.";
        $tabla = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Multiplicar</title>
</head>
<body>
    <h1>Generador de Tabla de Multiplicar</h1>

    <form method="post">
        <label>Ingresa un número (1-12):</label>
        <input type="number" name="numero" min="1" max="12" required>
        <button type="submit">Generar</button>
    </form>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <?php if ($tabla > 0): ?>
        <h2>Tabla del <?= $tabla ?></h2>
        <table border="1" cellpadding="5">
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <tr>
                    <td><?= $tabla ?> x <?= $i ?></td>
                    <td>=</td>
                    <td><?= $tabla * $i ?></td>
                </tr>
            <?php endfor; ?>
        </table>
    <?php endif; ?>
</body>
</html>
