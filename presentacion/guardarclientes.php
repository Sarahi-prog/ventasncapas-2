<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Clientes</title>
</head>
<body>
    <h1>Inserción de Clientes</h1>
    <hr>
    <form action="" method="post">
        <input type="text" name="txtNom" placeholder="Ingrese Nombre" required><br>
        <input type="text" name="txtDes" placeholder="Ingrese Descripción"><br>
        <input type="text" name="txtDir" placeholder="Ingrese Dirección"><br>
        <input type="text" name="txtTel" placeholder="Ingrese Teléfono"><br>
        <input type="email" name="txtEmail" placeholder="Ingrese Email"><br>
        <input type="date" name="txtFReg" placeholder="Fecha de Registro"><br>
        <input type="date" name="txtFNac" placeholder="Fecha de Nacimiento"><br>
        <input type="submit" value="Guardar">
    </form>
</body>
</html>

<?php
require_once '../datos/DB.php';
require_once '../entidades/Cliente.php';
require_once '../interfaces/ICliente.php';
require_once '../logica/LCliente.php';

$log = new LCliente();

if ($_POST) {
    $cliente = new Cliente();
    $cliente->setNombre($_POST['txtNom']);
    $cliente->setApellido($_POST['txtDes']);
    $cliente->setDireccion($_POST['txtDir']);
    $cliente->setTelefono($_POST['txtTel']);
    $cliente->setEmail($_POST['txtEmail']);
    $cliente->setFechaRegistro($_POST['txtFReg']);
    $cliente->setFechaNacimiento($_POST['txtFNac']);

    $log->guardar($cliente);

    // Redirigir al listado de clientes
    header('Location: clientes.php');
    exit;
}
?>
