<?php
// Frase a analizar
$frase = "Esta es una frase de ejemplo";

// Convertimos la frase a minúsculas para facilitar la comparación
$frase = strtolower($frase);

// Inicializamos contadores
$vocales = 0;
$consonantes = 0;

// Recorremos cada carácter
for ($i = 0; $i < strlen($frase); $i++) {
    $letra = $frase[$i];
    if (ctype_alpha($letra)) { // Solo letras
        if (in_array($letra, ['a','e','i','o','u'])) {
            $vocales++;
        } else {
            $consonantes++;
        }
    }
}

// Calculamos totales y porcentajes
$total_letras = $vocales + $consonantes;
$porcentaje_vocales = $total_letras > 0 ? ($vocales / $total_letras) * 100 : 0;
$porcentaje_consonantes = $total_letras > 0 ? ($consonantes / $total_letras) * 100 : 0;

// Mostramos resultados
echo "Frase: $frase\n";
echo "Vocales: $vocales\n";
echo "Consonantes: $consonantes\n";
echo "Porcentaje de vocales: " . number_format($porcentaje_vocales, 2) . "%\n";
echo "Porcentaje de consonantes: " . number_format($porcentaje_consonantes, 2) . "%\n";
?>
