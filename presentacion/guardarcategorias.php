<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Categorías</title>
</head>
<body>
    <?php
    require_once '../datos/DB.php';
    require_once '../entidades/Categoria.php';
    require_once '../entidades/Familia.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../interfaces/IFamilia.php';
    require_once '../logica/LCategoria.php';
    require_once '../logica/LFamilia.php';

    $log = new LFamilia();
    $familias=$log->cargar();
?>

<h1>Inserción de Categorías</h1>
<hr>
<form action="" method="post">
    <input type="text" name="txtNom" placeholder="Ingrese Nombre" required><br>
    <select name="cbxFam">
        <option value="0">Seleccione</option>
        <?php
            foreach($familias as $f){
        ?>
        <option value="<?=$f->getIdFamilia() ?>"><?=$f->getNombre() ?></option>
        <?php
            }
        ?>
    </select><br>
    <input type="submit" value="Guardar">
</body>
</html>

<?php
    require_once '../entidades/Categoria.php'; 
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';

    if($_POST){
        $cat=new Categoria();
        $cat->setNombre($_POST['txtNom']);
        $cat->setIdFamilia($_POST['cbxFam']);
        $log=new Lcategoria();
        $log->guardar($cat);
        header('Location:cargarcategoria.php');
    }
    
?> 
