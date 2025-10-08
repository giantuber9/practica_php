<?php
$alumnos = [
    ["nombre" => "Ana", "edad" => 20, "nota" => 8],
    ["nombre" => "Luis", "edad" => 22, "nota" => 6],
    ["nombre" => "María", "edad" => 19, "nota" => 9],
    ["nombre" => "Pedro", "edad" => 21, "nota" => 7],
    ["nombre" => "Sofía", "edad" => 20, "nota" => 10]
];

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Nombre</th><th>Edad</th><th>Nota</th></tr>";

$sumaNotas = 0;

foreach ($alumnos as $alumno) {
    echo "<tr>";
    echo "<td>" . $alumno["nombre"] . "</td>";
    echo "<td>" . $alumno["edad"] . "</td>";
    echo "<td>" . $alumno["nota"] . "</td>";
    echo "</tr>";

    $sumaNotas += $alumno["nota"];
}

echo "</table>";

$promedio = $sumaNotas / count($alumnos);
echo "<p>El promedio de notas es: $promedio</p>";
?>

