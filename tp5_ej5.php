<?php
$mensaje = "";

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    // Lista de dominios permitidos
    $dominios_permitidos = ['gmail.com', 'hotmail.com', 'yahoo.com'];

    // Validar formato de email
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Extraer dominio
        $partes = explode('@', $email);
        $dominio = strtolower(array_pop($partes));

        if (in_array($dominio, $dominios_permitidos)) {
            $mensaje = "Email válido y aceptado.";
        } else {
            $mensaje = "Email rechazado: dominio no permitido.";
        }
    } else {
        $mensaje = "Email inválido: formato incorrecto.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validador de Email</title>
</head>
<body>
    <h1>Validador de Email</h1>

    <form method="post">
        <label>Ingresa tu email:</label>
        <input type="email" name="email" required>
        <button type="submit">Validar</button>
    </form>

    <?php if ($mensaje != ""): ?>
        <p><?= $mensaje ?></p>
    <?php endif; ?>
</body>
</html>
