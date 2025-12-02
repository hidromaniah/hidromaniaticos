<?php
$conexion = new mysqli("sql304.infinityfree.com", "if0_40573142", "yymd6HdigoZ", "if0_40573143_encuesta");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
