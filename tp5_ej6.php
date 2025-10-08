<?php
$mensaje = "";

if (isset($_POST['peso']) && isset($_POST['altura'])) {
    $peso = floatval($_POST['peso']);
    $altura = floatval($_POST['altura']);

    if ($peso > 0 && $altura > 0) {
        // Calcular IMC
        $imc = $peso / ($altura * $altura);

        // Determinar categoría
        if ($imc < 18.5) {
            $categoria = "Bajo peso";
        } elseif ($imc < 25) {
            $categoria = "Normal";
        } elseif ($imc < 30) {
            $categoria = "Sobrepeso";
        } else {
            $categoria = "Obesidad";
        }

        $mensaje = "Tu IMC es " . number_format($imc, 2) . " y la categoría es: $categoria";
    } else {
        $mensaje = "Por favor, ingresa valores válidos de peso y altura.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC</title>
</head>
<body>
    <h1>Calculadora de IMC</h1>

    <form method="post">
        <label>Peso (kg):</label>
        <input type="number" step="0.1" name="peso" required><br><br>

        <label>Altura (m):</label>
        <input type="number" step="0.01" name="altura" required><br><br>

        <button type="submit">Calcular IMC</button>
    </form>

    <?php if ($mensaje != ""): ?>
        <p><?= $mensaje ?></p>
    <?php endif; ?>
</body>
</html>
