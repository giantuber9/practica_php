<?php
// Fecha actual
$hoy = date("d/m/Y");
echo "Fecha actual: $hoy<br>";

// Días faltantes para fin de año
$fechaHoy = new DateTime();
$finDeAno = new DateTime($fechaHoy->format("Y") . "-12-31");
$diferencia = $fechaHoy->diff($finDeAno);
echo "Faltan " . $diferencia->days . " días para fin de año<br>";

// Calcular edad
$fechaNacimiento = new DateTime("1995-09-25");
$edad = $fechaNacimiento->diff($fechaHoy)->y;
echo "Edad: $edad años<br>";
?>
