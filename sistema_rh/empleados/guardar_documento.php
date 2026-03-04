<?php
include("../conexion.php");

$empleado_id = $_POST['empleado_id'];
$tipo_documento = $_POST['tipo_documento'];

$archivo = $_FILES['archivo']['name'];
$ruta_temporal = $_FILES['archivo']['tmp_name'];

$carpeta = "../uploads/";

$nombre_final = time() . "_" . $archivo;

move_uploaded_file($ruta_temporal, $carpeta . $nombre_final);

$query = "INSERT INTO documentos_empleados 
(empleado_id, tipo_documento, nombre_archivo) 
VALUES ('$empleado_id', '$tipo_documento', '$nombre_final')";

mysqli_query($conexion, $query);

header("Location: ver_documentos.php?id=".$empleado_id);
exit();

