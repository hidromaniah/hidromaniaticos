<?php
include "conexion.php";

$sql = "UPDATE respuestas SET 
        nombre = ?, 
        opcion = ?, 
        sostenible = ?, 
        ventaja = ?, 
        desventaja = ?, 
        centrales = ?
        WHERE id = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param(
    "ssssssi",
    $_POST["nombre"],
    $_POST["opcion"],
    $_POST["sostenible"],
    $_POST["ventaja"],
    $_POST["desventaja"],
    $_POST["centrales"],
    $_POST["id"]
);

if ($stmt->execute()) {
    header("Location: mostrar.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
