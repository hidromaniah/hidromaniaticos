<?php
include "conexion.php";

$id = $_GET["id"];

$sql = "DELETE FROM respuestas WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: mostrar.php");
    exit;
} else {
    echo "Error al eliminar.";
}
?>
