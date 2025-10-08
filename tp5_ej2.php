<?php
// Array con temperaturas promedio de cada mes (en °C)
$temperaturas = [25, 26, 28, 22, 20, 18, 17, 19, 21, 23, 24, 26];

// Array con nombres de los meses
$meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
          "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

// Inicializamos variables
$temp_max = $temperaturas[0];
$mes_max = $meses[0];
$temp_min = $temperaturas[0];
$mes_min = $meses[0];
$suma = 0;

// Recorremos las temperaturas
for ($i = 0; $i < count($temperaturas); $i++) {
    $temp = $temperaturas[$i];
    $suma += $temp;

    if ($temp > $temp_max) {
        $temp_max = $temp;
        $mes_max = $meses[$i];
    }

    if ($temp < $temp_min) {
        $temp_min = $temp;
        $mes_min = $meses[$i];
    }
}

// Calculamos promedio anual
$promedio_anual = $suma / count($temperaturas);

// Mostramos resultados
echo "Temperatura máxima: $temp_max °C (Mes: $mes_max)\n";
echo "Temperatura mínima: $temp_min °C (Mes: $mes_min)\n";
echo "Promedio anual: " . number_format($promedio_anual, 2) . " °C\n";
?>
