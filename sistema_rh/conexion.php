<?php
$conexion = new mysqli("localhost", "root", "", "rh_sistema");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
