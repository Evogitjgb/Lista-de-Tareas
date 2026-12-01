<?php

    require_once __DIR__ . "/src/Tarea.php";
    require_once __DIR__ . "/src/TareaUrgente.php";
    require_once __DIR__ . "/src/Almacen.php";
    require_once __DIR__ . "/src/AlmacenJson.php";

    $almacen = new AlmacenJson(__DIR__ . "/tareas.json");
    $tareas = $almacen->cargar();
    $error = "";
    $maxId = 0;
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (($_POST["accion"] ?? "") === "nueva") {
            $texto = trim($_POST["texto"] ?? "");
            if ($texto === "") {
                $error = "Escribe el texto de la tarea";
            } else {
                foreach ($tareas as $tarea) {
                    $maxId = max($tarea->getId(), $maxId);
                }
                $id = $maxId + 1;
                if (isset($_POST['urgente'])) {
                    $urgente = new TareaUrgente($id, $texto);
                    $tareas[] = $urgente;
                } else {
                    $normal = new Tarea($id, $texto);
                    $tareas[] = $normal;
                }
                $almacen->guardar($tareas);
            }
        } 
    }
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

    <form method="post">

        <label for="texto">Nueva tarea:</label>
        <input type="text" name="texto" id="texto">

        <label>
            <input type="checkbox" name="urgente" value="1">
            Tarea urgente
        </label>
        
        <input type="hidden" name="accion" value="nueva">
        <button type="submit">Añadir</button>
    </form>
    <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <ul>
    <?php foreach ($tareas as $tarea): ?>
        <li>
            <?= $tarea->getId() ?> - <?= htmlspecialchars($tarea->getEtiqueta(), ENT_QUOTES, "UTF-8") ?> (<?= $tarea->estaHecha() ? "Hecha" : "Pendiente" ?>)
        </li>
    <?php endforeach; ?>
    </ul>
</body>
</html>