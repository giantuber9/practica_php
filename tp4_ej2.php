<?php
$nombres = ["Ana", "Luis", "María", "Pedro", "Sofía", "Jorge", "Lucía", "Carlos", "Marta", "Diego"];
?>

<form method="post">
    <label>Ingrese un nombre: </label>
    <input type="text" name="nombre">
    <input type="submit" value="Buscar">
</form>

<?php
if (isset($_POST['nombre'])) {
    $buscado = strtolower($_POST['nombre']);
    $nombresMinuscula = array_map('strtolower', $nombres);

    $posicion = array_search($buscado, $nombresMinuscula);

    if ($posicion !== false) {
        echo "El nombre se encontró en la posición: $posicion";
    } else {
        echo "El nombre no se encontró en el array.";
    }
}
?>
