<?php

    class AlmacenJson implements Almacen {
        private string $archivo;
        public function __construct(string $archivo) {
            $this->archivo = $archivo;
        }

        public function guardar(array $tareas): void {
            $datos = [];
            foreach ($tareas as $tarea) {
                $datos[] = $tarea->toArray();
            }
            file_put_contents($this->archivo, json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        }

        public function cargar(): array {
            if (!file_exists($this->archivo)) {
                return [];
            }
            $datos = json_decode(file_get_contents($this->archivo), true);
            $tareas = [];
            foreach ($datos as $dato) {
                if ($dato["tipo"] === "urgente") {
                    $tareas[] = new TareaUrgente($dato["id"], $dato["texto"], $dato["hecha"]);
                } elseif ($dato["tipo"] === "fecha") {
                    $tareas[] = new TareaConFecha($dato["id"], $dato["texto"], $dato["fechaLimite"], $dato["hecha"]);
                } else {
                    $tareas[] = new Tarea($dato["id"], $dato["texto"], $dato["hecha"]);
                }
            }
            return $tareas;
        }
    }

?>