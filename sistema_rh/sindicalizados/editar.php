<?php
include("../conexion.php");

$id = $_GET['id'];
$consulta = $conexion->query("SELECT * FROM sindicalizados WHERE id=$id");
$datos = $consulta->fetch_assoc();

if($_POST){
    $nuevo_id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $area = $_POST['area'];
    $rfc = $_POST['rfc'];
    $curp = $_POST['curp'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $domicilio = $_POST['domicilio'];
    $telefono = $_POST['telefono'];

    $conexion->query("UPDATE sindicalizados SET
        id='$nuevo_id',
        nombre='$nombre',
        area='$area',
        rfc='$rfc',
        curp='$curp',
        fecha_nacimiento='$fecha_nacimiento',
        domicilio='$domicilio',
        telefono='$telefono'
        WHERE id='$id'
    ");

    header("Location: listar.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Sindicalizado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3>Editar Empleado Sindicalizado</h3>

        <form method="POST">

            <div class="mb-3">
                <label>ID</label>
                <input type="number" name="id" 
                       value="<?php echo $datos['id']; ?>" 
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" 
                       value="<?php echo $datos['nombre']; ?>" 
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Área</label>
                <input type="text" name="area" 
                       value="<?php echo $datos['area']; ?>" 
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>RFC</label>
                <input type="text" name="rfc" 
                       value="<?php echo $datos['rfc']; ?>" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>CURP</label>
                <input type="text" name="curp" 
                       value="<?php echo $datos['curp']; ?>" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" 
                       value="<?php echo $datos['fecha_nacimiento']; ?>" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Domicilio</label>
                <textarea name="domicilio" class="form-control"><?php echo $datos['domicilio']; ?></textarea>
            </div>

            <div class="mb-3">
                <label>Teléfono</label>
                <input type="text" name="telefono" 
                       value="<?php echo $datos['telefono']; ?>" 
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>

        </form>
    </div>
</div>

</body>
</html>
