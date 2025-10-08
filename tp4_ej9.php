<?php
// Generar un array con 10 números aleatorios entre 1 y 100
$array = [];
for ($i = 0; $i < 10; $i++) {
    $array[] = random_int(1, 100);
}

// Mostramos el array antes de ordenar
echo "Array original:\n";
print_r($array);

// Ordenamiento manual (Bubble Sort)
$n = count($array);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($array[$j] > $array[$j + 1]) {
            // Intercambiar valores
            $temp = $array[$j];
            $array[$j] = $array[$j + 1];
            $array[$j + 1] = $temp;
        }
    }
}

// Mostramos el array después de ordenar
echo "Array ordenado:\n";
print_r($array);
?>
