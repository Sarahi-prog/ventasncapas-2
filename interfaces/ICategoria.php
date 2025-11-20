<?php
    require_once '../entidades/Categoria.php';

    interface ICategoria {
        public function cargar();                       // Cargar todas las categorías
        public function guardar(Categoria $categoria);
        public function borrar($id);// Guardar una categoría
    }
?>
