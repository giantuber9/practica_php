<?php
function esPalindromo($texto) {
    // Convertir todo a minúsculas
    $texto = strtolower($texto);
    
    // Quitar espacios
    $texto = str_replace(' ', '', $texto);
    
    // Comparar con la cadena invertida
    return $texto === strrev($texto);
}

// Ejemplos para probar nomas
$frase1 = "Anita lava la tina";
$frase2 = "PHP";

echo $frase1 . ": " . (esPalindromo($frase1) ? "Es palíndromo" : "No es palíndromo") . "<br>";
echo $frase2 . ": " . (esPalindromo($frase2) ? "Es palíndromo" : "No es palíndromo") . "<br>";
?>
