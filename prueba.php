<?php

    require_once __DIR__ . "/src/Tarea.php";
    require_once __DIR__ . "/src/TareaUrgente.php";
    require_once __DIR__ . "/src/Almacen.php";
    require_once __DIR__ . "/src/AlmacenJson.php";

    $normal = new Tarea(1, "Comprar pan");
    $normal->marcarHecha();
    $urgente = new TareaUrgente(2, "Pagar la luz");
    $json = new AlmacenJson(__DIR__ . "/tareas.json");
    $tareas = [$normal, $urgente];
    $json->guardar($tareas);
    
    foreach ($json->cargar() as $tarea) {
        echo $tarea->getId() . " - ";
        echo $tarea->getEtiqueta(). " (";
        echo $tarea->estaHecha() ? "hecha" : "pendiente";
        echo ") " . PHP_EOL;
    }

?>