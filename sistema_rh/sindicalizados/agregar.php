<?php
include("../conexion.php");

if($_POST){
    $nombre = $_POST['nombre'];
    $area = $_POST['area'];
    $rfc = $_POST['rfc'];
    $curp = $_POST['curp'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $domicilio = $_POST['domicilio'];
    $telefono = $_POST['telefono'];

    $conexion->query("INSERT INTO sindicalizados
    (nombre, area, rfc, curp, fecha_nacimiento, domicilio, telefono)
    VALUES
    ('$nombre','$area','$rfc','$curp','$fecha_nacimiento','$domicilio','$telefono')");

    header("Location: listar.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agregar Sindicalizado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3>Agregar Empleado Sindicalizado</h3>

        <form method="POST">

            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Área</label>
                <input type="text" name="area" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>RFC</label>
                <input type="text" name="rfc" class="form-control">
            </div>

            <div class="mb-3">
                <label>CURP</label>
                <input type="text" name="curp" class="form-control">
            </div>

            <div class="mb-3">
                <label>Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control">
            </div>

            <div class="mb-3">
                <label>Domicilio</label>
                <textarea name="domicilio" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Teléfono</label>
                <input type="text" name="telefono" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>

        </form>
    </div>
</div>

</body>
</html>
