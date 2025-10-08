<?php
$resultado = "";

if (isset($_POST['texto']) && isset($_POST['accion'])) {
    $texto = $_POST['texto'];
    $accion = $_POST['accion'];

    if ($accion === "codificar") {
        $resultado = base64_encode($texto);
    } elseif ($accion === "decodificar") {
        $resultado = base64_decode($texto);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Codificador / Decodificador Base64</title>
</head>
<body>
    <h1>Codificador y Decodificador de Texto (Base64)</h1>

    <form method="post">
        <label>Ingresa tu texto:</label><br>
        <textarea name="texto" rows="4" cols="50" required><?= isset($_POST['texto']) ? htmlspecialchars($_POST['texto']) : "" ?></textarea><br><br>

        <input type="radio" name="accion" value="codificar" checked> Codificar
        <input type="radio" name="accion" value="decodificar"> Decodificar<br><br>

        <button type="submit">Procesar</button>
    </form>

    <?php if ($resultado != ""): ?>
        <h2>Resultado:</h2>
        <textarea rows="4" cols="50" readonly><?= htmlspecialchars($resultado) ?></textarea>
    <?php endif; ?>
</body>
</html>
