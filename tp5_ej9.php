<?php
$mensaje = "";

if (isset($_POST['monto']) && isset($_POST['propina'])) {
    $monto = floatval($_POST['monto']);
    $porcentaje = floatval($_POST['propina']);

    if ($monto > 0 && $porcentaje >= 0) {
        // Calcular propina
        $monto_propina = $monto * ($porcentaje / 100);
        $total_pagar = $monto + $monto_propina;

        // Formatear resultados
        $monto_propina_formateado = number_format($monto_propina, 2, ',', '.');
        $total_pagar_formateado = number_format($total_pagar, 2, ',', '.');

        $mensaje = "Monto de la propina: $ $monto_propina_formateado <br>
                    Total a pagar: $ $total_pagar_formateado";
    } else {
        $mensaje = "Por favor, ingresa valores válidos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Propinas</title>
</head>
<body>
    <h1>Calculadora de Propinas</h1>

    <form method="post">
        <label>Monto de la cuenta:</label>
        <input type="number" step="0.01" name="monto" required><br><br>

        <label>Porcentaje de propina (%):</label>
        <input type="number" step="0.1" name="propina" required><br><br>

        <button type="submit">Calcular</button>
    </form>

    <?php if ($mensaje != ""): ?>
        <p><?= $mensaje ?></p>
    <?php endif; ?>
</body>
</html>
