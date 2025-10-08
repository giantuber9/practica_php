<?php
session_start();

// Generar número aleatorio si no existe en sesión
if (!isset($_SESSION['numero_secreto'])) {
    $_SESSION['numero_secreto'] = random_int(1, 50);
}

// Inicializamos mensaje
$mensaje = "";

// Verificamos si el usuario envió un intento
if (isset($_POST['intento'])) {
    $intento = intval($_POST['intento']);
    $numero_secreto = $_SESSION['numero_secreto'];

    if ($intento < $numero_secreto) {
        $mensaje = "El número es mayor que $intento.";
    } elseif ($intento > $numero_secreto) {
        $mensaje = "El número es menor que $intento.";
    } else {
        $mensaje = "¡Felicidades! Adivinaste el número: $numero_secreto.";
        // Reiniciamos el juego
        unset($_SESSION['numero_secreto']);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego de Adivinanza</title>
</head>
<body>
    <h1>Juego de Adivinanza (1 a 50)</h1>

    <form method="post">
        <label>Ingresa tu número:</label>
        <input type="number" name="intento" min="1" max="50" required>
        <button type="submit">Adivinar</button>
    </form>

    <?php if ($mensaje != ""): ?>
        <p><?= $mensaje ?></p>
    <?php endif; ?>
</body>
</html>