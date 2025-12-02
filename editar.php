<?php
include "conexion.php";

$id = $_GET["id"];
$resultado = $conexion->query("SELECT * FROM respuestas WHERE id = $id");
$dato = $resultado->fetch_assoc();
?>

<h2>Editar Respuesta</h2>

<form method="post" action="actualizar.php">
    <input type="hidden" name="id" value="<?= $dato['id'] ?>">

    Nombre:<br>
    <input type="text" name="nombre" value="<?= $dato['nombre'] ?>" required><br><br>

    Tipo de energía:<br>
    <input type="text" name="opcion" value="<?= $dato['opcion'] ?>" required><br><br>

    Sostenible:<br>
    <input type="text" name="sostenible" value="<?= $dato['sostenible'] ?>" required><br><br>

    Ventaja:<br>
    <input type="text" name="ventaja" value="<?= $dato['ventaja'] ?>" required><br><br>

    Desventaja:<br>
    <input type="text" name="desventaja" value="<?= $dato['desventaja'] ?>" required><br><br>

    Centrales:<br>
    <input type="text" name="centrales" value="<?= $dato['centrales'] ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>
