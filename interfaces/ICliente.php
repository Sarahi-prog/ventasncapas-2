<?php
    require_once '../entidades/Cliente.php';

    interface ICliente {
        public function cargar();                 // Cargar todos los clientes
        public function guardar(Cliente $cliente); // Guardar un cliente
    }
?>
