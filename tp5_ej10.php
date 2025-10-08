<?php
$dado1 = random_int(1, 6);
$dado2 = random_int(1, 6);
$suma = $dado1 + $dado2;

$mensaje = "Dado 1: $dado1 <br> Dado 2: $dado2 <br> Suma: $suma";

if ($dado1 === $dado2) {
    $mensaje .= "<br><strong>Doble!</strong>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Simulador de Dados</title>
</head>
<body>
    <h1>Simulador de Lanzamiento de Dados</h1>

    <p><?= $mensaje ?></p>

    <form method="post">
        <button type="submit">Lanzar dados de nuevo</button>
    </form>
</body>
</html>
