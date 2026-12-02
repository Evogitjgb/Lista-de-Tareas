<?php

    class TareaConFecha extends Tarea {
        protected string $fechaLimite;

        public function __construct(int $id, string $texto, string $fechaLimite, bool $hecha = false)
        {
            parent::__construct($id, $texto, $hecha);
            $this->fechaLimite = $fechaLimite;
        }

        public function getEtiqueta(): string {
            return parent::getEtiqueta() . " (hasta {$this->fechaLimite})";
        }

        public function getTipo(): string {
            return "fecha";
        }

        public function toArray(): array {
            $datos = parent::toArray();
            $datos["fechaLimite"] = $this->fechaLimite;
            return $datos;
        }
    }


?>