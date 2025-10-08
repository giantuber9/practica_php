<?php
// Número decimal (puede reemplazarse con entrada del usuario)
$decimal = 255;

// Conversión a otros sistemas numéricos
$binario = decbin($decimal);
$octal = decoct($decimal);
$hexadecimal = dechex($decimal);

// Mostramos resultados
echo "Número decimal: $decimal\n";
echo "Binario: $binario\n";
echo "Octal: $octal\n";
echo "Hexadecimal: $hexadecimal\n";
?>
