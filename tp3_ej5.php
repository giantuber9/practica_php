<?php
function factorial($n) {
    if ($n == 0 || $n == 1) { // caso base
        return 1;
    } else {
        return $n * factorial($n - 1); // llamada recursiva
    }
}

// Probar con 5 y 7
echo "Factorial de 5: " . factorial(5) . "<br>";
echo "Factorial de 7: " . factorial(7) . "<br>";
?>
