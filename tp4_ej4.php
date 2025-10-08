<?php
$matriz = [];

for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 4; $j++) {
        $matriz[$i][$j] = rand(1, 50);
    }
}

echo "<table border='1' cellpadding='5'>";
foreach ($matriz as $fila) {
    echo "<tr>";
    foreach ($fila as $valor) {
        echo "<td>$valor</td>";
    }
    echo "</tr>";
}
echo "</table>";

$suma = 0;
foreach ($matriz as $fila) {
    foreach ($fila as $valor) {
        $suma += $valor;
    }
}

echo "<p>Suma de todos los elementos: $suma</p>";
?>
