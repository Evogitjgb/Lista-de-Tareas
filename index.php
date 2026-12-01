<?php

    require_once __DIR__ . "/src/Tarea.php";
    require_once __DIR__ . "/src/TareaUrgente.php";
    require_once __DIR__ . "/src/Almacen.php";
    require_once __DIR__ . "/src/AlmacenJson.php";

    $almacenJson = new AlmacenJson(__DIR__ . "/tareas.json");
    $tareas = $almacenJson->cargar();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de tareas</title>
</head>
<body>
    <h1>Lista de tareas</h1>

    <h2>Mis tareas</h2>

    <ul>
    <?php foreach ($tareas as $tarea): ?>
        <li><?= htmlspecialchars($tarea->getEtiqueta(), ENT_QUOTES, "UTF-8") ?></li>
    <?php endforeach; ?>
    </ul>
</body>
</html>