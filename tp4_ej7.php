<?php
function generarPassword($longitud) {
    // Conjunto de caracteres posibles
    $letras = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $numeros = '0123456789';
    $simbolos = '!@#$%^&*()-_=+[]{};:,.<>?';
    $todos = $letras . $numeros . $simbolos;

    $password = '';
    $ultimo_char = '';

    for ($i = 0; $i < $longitud; $i++) {
        do {
            $char = $todos[random_int(0, strlen($todos) - 1)];
        } while ($char === $ultimo_char); // Evita repetición consecutiva

        $password .= $char;
        $ultimo_char = $char;
    }

    return $password;
}

// Generamos contraseñas de diferentes longitudes
$password8  = generarPassword(8);
$password12 = generarPassword(12);
$password16 = generarPassword(16);

// Mostramos resultados
echo "Contraseña 8 caracteres:  $password8\n";
echo "Contraseña 12 caracteres: $password12\n";
echo "Contraseña 16 caracteres: $password16\n";
?>
