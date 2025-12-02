<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "INSERT INTO respuestas (nombre, opcion, sostenible, ventaja, desventaja, centrales)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "ssssss",
        $_POST["nombre"],
        $_POST["opcion"],
        $_POST["sostenible"],
        $_POST["ventaja"],
        $_POST["desventaja"],
        $_POST["centrales"]
    );

    if ($stmt->execute()) {
        header("Location: mostrar.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
