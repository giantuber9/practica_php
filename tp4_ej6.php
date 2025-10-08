<?php
// Función para convertir a dólares
function aDolares($pesos, $tasa = 350) {
    return $pesos / $tasa;
}

// Función para convertir a euros
function aEuros($pesos, $tasa = 380) {
    return $pesos / $tasa;
}

// Monto en pesos (puede reemplazarse con entrada del usuario)
$pesos = 1000;

// Conversiones
$dolares = aDolares($pesos);
$euros = aEuros($pesos);

// Mostrar resultados con 2 decimales
echo "Monto en pesos: $pesos ARS\n";
echo "Equivalente en dólares: " . number_format($dolares, 2) . " USD\n";
echo "Equivalente en euros: " . number_format($euros, 2) . " EUR\n";
?>
