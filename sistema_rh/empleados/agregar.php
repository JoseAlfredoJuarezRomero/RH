<?php
include("../conexion.php");

$mensaje = "";

if(isset($_POST['guardar'])){

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $departamento = $_POST['departamento'];
    $telefono = $_POST['telefono'];

    // Verificar si el ID ya existe
    $verificar = $conexion->query("SELECT id FROM empleados WHERE id='$id'");

    if($verificar->num_rows > 0){
        $mensaje = "El ID ya existe, usa otro diferente.";
    } else {

        $sql = "INSERT INTO empleados (id, nombre, puesto, departamento, telefono)
                VALUES ('$id','$nombre','$puesto','$departamento','$telefono' )";

        $conexion->query($sql);

        header("Location: listar.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agregar Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#ff7a00,#ff9f1c);">

<div class="container mt-5">

<div class="card shadow p-4" style="border-radius:15px; max-width:600px; margin:auto;">

<h3 class="text-center mb-4" style="color:#ff7a00; font-weight:bold;">
Agregar Empleado
</h3>

<?php if($mensaje != ""){ ?>
<div class="alert alert-danger text-center">
    <?php echo $mensaje; ?>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>ID</label>
<input type="number" name="id" class="form-control" required>
</div>

<div class="mb-3">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control" required>
</div>

<div class="mb-3">
<label>Puesto</label>
<input type="text" name="puesto" class="form-control" required>
</div>

<div class="mb-3">
<label>Departamento</label>
<input type="text" name="departamento" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Teléfono</label>
    <input type="text" name="telefono" class="form-control" required>
</div>


<div class="text-center mt-4">
<button type="submit" name="guardar"
        class="btn text-white"
        style="background:#ff7a00;">
Guardar
</button>

<a href="listar.php" class="btn btn-secondary">
Cancelar
</a>
</div>

</form>
</div>
</div>
</body>
</html>
