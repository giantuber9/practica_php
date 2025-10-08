<?php
$frase = "Programar en PHP es divertido";

echo "Longitud de la cadena: " . strlen($frase) . "<br>";
echo "La letra 'e' aparece: " . substr_count($frase, "e") . " veces<br>";
echo "Cadena invertida: " . strrev($frase) . "<br>";
echo "Frase en mayúsculas: " . strtoupper($frase). "<br>";
?>
