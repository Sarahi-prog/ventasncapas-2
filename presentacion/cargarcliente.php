<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Clientes</title>
</head>
<body>
    <div>
        <h1>MODULO DE CLIENTES</h1>
        <hr>
        <a href="guardarcliente.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Cliente.php';
            require_once '../interfaces/ICliente.php';
            require_once '../logica/LCliente.php';

            $log = new LCliente();
            $clientes = $log->cargar();
        ?>

        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Fecha Registro</th>
                    <th>Fecha Nacimiento</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cli) { ?>
                <tr>
                    <td><?= $cli->getIdCliente() ?></td>
                    <td><?= $cli->getNombre() ?></td>
                    <td><?= $cli->getDescripcion() ?></td>
                    <td><?= $cli->getDireccion() ?></td>
                    <td><?= $cli->getTelefono() ?></td>
                    <td><?= $cli->getEmail() ?></td>
                    <td><?= $cli->getFechaRegistro() ?></td>
                    <td><?= $cli->getFechaNacimiento() ?></td>

                    <td>
                        <a href="modificarcliente.php?id=<?= $cli->getIdCliente() ?>">
                            Modificar
                        </a>
                    </td>

                    <td>
                        <a href="borrarcliente.php?id=<?= $cli->getIdCliente() ?>">
                            Borrar
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
