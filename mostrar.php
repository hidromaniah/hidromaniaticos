<?php
include "conexion.php";

$resultado = $conexion->query("SELECT * FROM respuestas ORDER BY fecha_registro DESC");
?>

<h2>Respuestas registradas</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Tipo</th>
        <th>Sostenible</th>
        <th>Ventaja</th>
        <th>Desventaja</th>
        <th>Centrales</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>

    <?php while($fila = $resultado->fetch_assoc()): ?>
    <tr>
        <td><?= $fila["id"] ?></td>
        <td><?= $fila["nombre"] ?></td>
        <td><?= $fila["opcion"] ?></td>
        <td><?= $fila["sostenible"] ?></td>
        <td><?= $fila["ventaja"] ?></td>
        <td><?= $fila["desventaja"] ?></td>
        <td><?= $fila["centrales"] ?></td>
        <td><?= $fila["fecha_registro"] ?></td>

        <td>
            <a href="editar.php?id=<?= $fila['id'] ?>">Editar</a> |
            <a href="eliminar.php?id=<?= $fila['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar esta respuesta?');">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
