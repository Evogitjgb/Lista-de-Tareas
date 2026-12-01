<?php

    class TareaUrgente extends Tarea {

        public function getEtiqueta(): string {
            return "[URGENTE] {$this->getTexto()}" ;
        }

        public function getTipo(): string {
            return "urgente";            
        }
    }


?>