<?php
function contarMayoresYMenores($edades) {
    $mayores = 0;
    $menores = 0;

    foreach ($edades as $edad) {
        if ($edad >= 18) {
            $mayores++;
        } else {
            $menores++;
        }
    }

    echo "Cantidad de mayores de edad: $mayores <br>";
    echo "Cantidad de menores de edad: $menores";
}

// Ejemplo de uso
$listaEdades = [12, 18, 25, 16, 30, 10];
contarMayoresYMenores($listaEdades);
?>

