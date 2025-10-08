<?php
$nota = 8;

if ($nota < 0 || $nota > 10) {
    echo "La nota debe estar entre 0 y 10.";
} elseif ($nota < 6) {
    echo "Insuficiente";
} elseif ($nota < 8) {
    echo "Suficiente";
} elseif ($nota < 10) {
    echo "Notable";
} else {
    echo "Excelente";
}
?>
