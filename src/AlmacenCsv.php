<?php

    class AlmacenCsv implements Almacen {
        private string $archivo;
        public function __construct(string $archivo) {
            $this->archivo = $archivo;
        }

        public function guardar(array $tareas): void {
            $archivo = fopen($this->archivo, "w");

            foreach ($tareas as $tarea) {
                $datos = $tarea->toArray();
                $fila = [
                    $datos["id"],
                    $datos["texto"],
                    $datos["hecha"] ? 1 : 0,
                    $datos["tipo"],
                    $datos["fechaLimite"] ?? ""
                ];
                fputcsv($archivo, $fila, ',', '"', '');
            }
            fclose($archivo);
        }

        public function cargar(): array {
            if (!file_exists($this->archivo)) {
                return [];
            }
            $archivo = fopen($this->archivo, "r");
            $tareas = [];
            while (($fila = fgetcsv($archivo, null, ',', '"', '')) !== false) {
                if (count($fila) < 5 || $fila[0] === null) {
                continue;
            }
                $id = (int) $fila[0];
                $texto = $fila[1];
                $hecha = (bool) (int) $fila[2];
                $tipo = $fila[3];

                if ($tipo === "urgente") {
                    $tareas[] = new TareaUrgente($id, $texto, $hecha);
                } elseif ($tipo === "fecha") {
                    $tareas[] = new TareaConFecha($id, $texto, $fila[4], $hecha);
                } else {
                    $tareas[] = new Tarea($id, $texto, $hecha);
                }
            }
            fclose($archivo);

            return $tareas;
        }

    }


?>