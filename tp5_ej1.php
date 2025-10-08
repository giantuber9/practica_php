<?php
// Función para determinar si un número es primo
function esPrimo($numero) {
    if ($numero < 2) return false;
    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) {
            return false;
        }
    }
    return true;
}

// Rango de números (puede reemplazarse con entrada del usuario)
$inicio = 10;
$fin = 50;

// Array para almacenar números primos
$primos = [];

// Recorremos el rango
for ($i = $inicio; $i <= $fin; $i++) {
    if (esPrimo($i)) {
        $primos[] = $i;
    }
}

// Mostramos resultados
echo "Números primos entre $inicio y $fin:\n";
echo implode(", ", $primos) . "\n";
echo "Cantidad de números primos encontrados: " . count($primos) . "\n";
?>

