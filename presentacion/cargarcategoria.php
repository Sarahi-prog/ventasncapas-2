<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Categorías</title>
</head>
<body>
    <div>
        <h1>MODULO DE CATEGORÍAS</h1>
        <hr>
        <a href="guardarcategorias.php">Crear Nueva Categoría</a> <!-- Mejorar texto -->

        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';

            $log = new LCategoria();
            $categorias = $log->cargar();
        ?>

        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Id Familia</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $cat) { ?>
                <tr>
                    <td><?=$cat->getIdCategoria() ?></td> <!-- Protección de salida -->
                    <td><?=$cat->getNombre() ?></td>
                    <td><?=$cat->getIdFamilia() ?></td>
                    <td>
                        <a href="modificarcategoria.php?id=<?= $cat->getIdCategoria() ?>" title="Modificar categoría">
                            Modificar
                        </a>
                    </td>

                    <td>
                        <a href="borrarcategoria.php?id=<?= $cat->getIdCategoria() ?>" title="Borrar categoría" onclick="return confirm('¿Está seguro de que desea borrar esta categoría?');">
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

