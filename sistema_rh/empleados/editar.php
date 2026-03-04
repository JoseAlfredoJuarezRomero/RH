<?php
include("../conexion.php");

// Obtener ID
$id = $_GET['id'];

// Si se envió el formulario
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $departamento = $_POST['departamento'];
    $telefono = $_POST['telefono'];

    $sql = "UPDATE empleados 
            SET nombre='$nombre', 
                puesto='$puesto', 
                departamento='$departamento',
                telefono='$telefono'
            WHERE id=$id";

    mysqli_query($conexion, $sql);

    header("Location: listar.php");
    exit();
}

// Obtener datos actuales
$sql = "SELECT * FROM empleados WHERE id=$id";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Editar Empleado</h3>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" 
                   value="<?php echo $fila['nombre']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Puesto</label>
            <input type="text" name="puesto" class="form-control" 
                   value="<?php echo $fila['puesto']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Departamento</label>
            <input type="text" name="departamento" class="form-control" 
                   value="<?php echo $fila['departamento']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" 
                   value="<?php echo $fila['telefono']; ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>

    </form>
</div>

</body>
</html>
