<?php
$numeros = [];

for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

echo "Números generados: " . implode(", ", $numeros) . "<br>";

echo "Números pares: ";
foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        echo $num . " ";
    }
}
echo "<br>";

$mayor = max($numeros);
$menor = min($numeros);

echo "Número mayor: $mayor<br>";
echo "Número menor: $menor<br>";
?>
