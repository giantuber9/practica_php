<?php
// Frase ingresada por el usuario
$frase = "Esta es una frase de ejemplo para contar palabras y letras";

// Eliminamos espacios al inicio y fin
$frase = trim($frase);

// Contamos palabras
$cantidad_palabras = str_word_count($frase);

// Contamos letras (sin espacios)
$cantidad_letras = strlen(str_replace(' ', '', $frase));

// Encontramos la palabra más larga
$palabras = explode(' ', $frase);
$palabra_mas_larga = '';
foreach ($palabras as $palabra) {
    if (strlen($palabra) > strlen($palabra_mas_larga)) {
        $palabra_mas_larga = $palabra;
    }
}

// Mostramos los resultados
echo "Frase: $frase\n";
echo "Cantidad de palabras: $cantidad_palabras\n";
echo "Cantidad de letras: $cantidad_letras\n";
echo "Palabra más larga: $palabra_mas_larga\n";
?>
