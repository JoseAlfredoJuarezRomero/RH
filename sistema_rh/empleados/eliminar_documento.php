<?php
include("../conexion.php");

$id = intval($_GET['id']);
$empleado_id = intval($_GET['empleado']);

// Obtener nombre del archivo
$sql = "SELECT nombre_archivo FROM documentos_empleados WHERE id = $id";
$result = $conexion->query($sql);
$doc = $result->fetch_assoc();

$ruta = "../uploads/" . $doc['nombre_archivo'];

if(file_exists($ruta)){
    unlink($ruta);
}

// Eliminar registro
$conexion->query("DELETE FROM documentos_empleados WHERE id = $id");

header("Location: ver_documentos.php?id=".$empleado_id);
?>
