<?php
session_start();

// Inicializar array de tareas si no existe
if (!isset($_SESSION['tareas'])) {
    $_SESSION['tareas'] = [];
}

// Agregar nueva tarea
if (isset($_POST['nueva_tarea']) && trim($_POST['nueva_tarea']) != "") {
    $_SESSION['tareas'][] = [
        'texto' => trim($_POST['nueva_tarea']),
        'completada' => false
    ];
}

// Marcar tarea como completada
if (isset($_POST['completar'])) {
    $indice = intval($_POST['completar']);
    if (isset($_SESSION['tareas'][$indice])) {
        $_SESSION['tareas'][$indice]['completada'] = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tareas</title>
    <style>
        .completada { text-decoration: line-through; color: gray; }
    </style>
</head>
<body>
    <h1>Lista de Tareas</h1>

    <form method="post">
        <input type="text" name="nueva_tarea" placeholder="Nueva tarea" required>
        <button type="submit">Agregar</button>
    </form>

    <h2>Tus tareas:</h2>
    <ul>
        <?php foreach ($_SESSION['tareas'] as $index => $tarea): ?>
            <li class="<?= $tarea['completada'] ? 'completada' : '' ?>">
                <?= htmlspecialchars($tarea['texto']) ?>
                <?php if (!$tarea['completada']): ?>
                    <form method="post" style="display:inline;">
                        <button type="submit" name="completar" value="<?= $index ?>">Completar</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
