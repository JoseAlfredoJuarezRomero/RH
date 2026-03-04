<?php
include("../conexion.php");

if(!isset($_GET['id'])){
    echo "Empleado no especificado.";
    exit();
}

$empleado_id = intval($_GET['id']);

// Obtener datos del empleado
$sqlEmpleado = "SELECT * FROM empleados WHERE id = $empleado_id";
$resultEmpleado = $conexion->query($sqlEmpleado);
$empleado = $resultEmpleado->fetch_assoc();

// Obtener documentos
$sqlDocs = "SELECT * FROM documentos_empleados 
            WHERE empleado_id = $empleado_id
            ORDER BY fecha_subida DESC";

$documentos = $conexion->query($sqlDocs);
?>

<!DOCTYPE html>
<html>
<head>
<title>Expediente del Empleado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body style="background: linear-gradient(135deg,#ff7a00,#ff9f1c);">

<div class="container mt-5">
<div class="card shadow p-4" style="border-radius:15px;">

<h3 class="text-center mb-4" style="color:#ff7a00;">
📂 Expediente de <?php echo $empleado['nombre']; ?>
</h3>

<a href="listar.php" class="btn btn-secondary mb-3">
Volver a Lista
</a>

<a href="subir_documento.php?id=<?php echo $empleado_id; ?>"
   class="btn btn-info mb-3">
<i class="fas fa-upload"></i> Subir Nuevo Documento
</a>

<table class="table table-bordered table-hover text-center">
<thead class="table-light">
<tr>
<th>Tipo de Documento</th>
<th>Fecha de Subida</th>
<th>Archivo</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

<?php if($documentos->num_rows > 0){ ?>

<?php while($doc = $documentos->fetch_assoc()){ ?>

<tr>
<td><?php echo $doc['tipo_documento']; ?></td>
<td><?php echo $doc['fecha_subida']; ?></td>
<td>
<a href="../uploads/<?php echo $doc['nombre_archivo']; ?>" target="_blank">
<i class="fas fa-file-pdf"></i> Ver Documento
</a>
</td>
<td>

<a href="eliminar_documento.php?id=<?php echo $doc['id']; ?>&empleado=<?php echo $empleado_id; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('¿Eliminar documento?')">
<i class="fas fa-trash"></i>
</a>

</td>
</tr>

<?php } ?>
<?php } else { ?>

<tr>
<td colspan="4">No hay documentos registrados</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>
