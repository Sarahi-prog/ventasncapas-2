<?php
require_once '../interface/ICategoria.php';
require_once '../entidades/Categoria.php';
require_once '../logica/LCategoria.php';
$log =new LCategoria;
$log->borrar(id: $_GET['idcat']);
header(header: "Location: cargarcategoria.php");
exit();

?>