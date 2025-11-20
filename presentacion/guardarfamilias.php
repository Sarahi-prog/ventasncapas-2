<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Familias</title>
</head>
<body>
    <h1>Inserción de Familias</h1>
    <hr>
    <form action="" method="post">
        <input type="text" name="txtNom" placeholder="Ingrese Nombre" required>
        <input type="text" name="txtDes" placeholder="Ingrese Descripción" required>
        <br>
        <input type="submit" value="Guardar">
    </form>
</body>
</html>

<?php
    // Cambié la ruta de la conexión para buscar el archivo en el mismo directorio
    require_once 'conexion.php'; 
    require_once '../entidades/Familia.php';
    require_once '../interfaces/IFamilia.php';
    require_once '../logica/LFamilia.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['txtNom'];
        $des = $_POST['txtDes'];

        // Verifica que los campos no estén vacíos
        if (!empty($nom) && !empty($des)) {
            // Asegúrate de que $cn esté correctamente inicializado (conexión a la base de datos)
            $sql = 'INSERT INTO familia (nombre, descripcion) VALUES (:nom, :des)';
            $ps = $cn->prepare($sql);
            $ps->bindParam(':nom', $nom);
            $ps->bindParam(':des', $des);

            if ($ps->execute()) {
                // Redirige después de guardar
                header('Location: cargarfamilias.php');
                exit; // Es importante usar exit después de header para evitar ejecución adicional
            } else {
                echo "Error al guardar la familia.";
            }
        } else {
            echo "Por favor, complete todos los campos.";
        }
    }
?>
