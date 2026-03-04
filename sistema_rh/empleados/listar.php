<?php
include("../conexion.php");

/* =========================
   BUSCADOR
========================= */
$buscar = "";
if(isset($_GET['buscar'])){
    $buscar = $conexion->real_escape_string($_GET['buscar']);
}

/* =========================
   CONTADOR TOTAL
========================= */
$sqlContador = "SELECT COUNT(*) as total 
                FROM empleados
                WHERE nombre LIKE '%$buscar%'
                OR puesto LIKE '%$buscar%'
                OR departamento LIKE '%$buscar%'";

$total = $conexion->query($sqlContador);
$contador = $total->fetch_assoc();
$total_registros = $contador['total'];

/* =========================
   CONSULTA
========================= */
$sql = "SELECT * FROM empleados
        WHERE nombre LIKE '%$buscar%'
        OR puesto LIKE '%$buscar%'
        OR departamento LIKE '%$buscar%'
        ORDER BY id ASC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Empleados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body style="background: linear-gradient(135deg,#ff7a00,#ff9f1c);">

<div class="container mt-5">
<div class="card shadow p-4" style="border-radius:15px;">

<h3 class="text-center mb-4" style="color:#ff7a00; font-weight:bold;">
Lista de Empleados
</h3>

<!-- FILA SUPERIOR -->
<div class="d-flex justify-content-between align-items-center mb-4">

<a href="../dashboard.php" class="btn btn-secondary">
Volver al Panel
</a>

<form method="GET" class="d-flex" style="width:40%;">
<input type="text" name="buscar" class="form-control me-2"
       placeholder="Buscar empleado..."
       value="<?php echo $buscar; ?>">
<button class="btn text-white" style="background:#ff7a00;">
Buscar
</button>
</form>

<a href="agregar.php" class="btn text-white"
   style="background:#ff7a00;">
Agregar
</a>

</div>

<!-- CONTADOR -->
<div class="card shadow-sm p-3 mb-4 text-center">
<h5 style="color:#ff7a00;">Total encontrados</h5>
<h2><?php echo $total_registros; ?></h2>
</div>

<table class="table table-bordered table-hover text-center">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Puesto</th>
<th>Departamento</th>
<th>Teléfono</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

<?php if($resultado->num_rows > 0){ ?>

<?php while($row = $resultado->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nombre']; ?></td>
<td><?php echo $row['puesto']; ?></td>
<td><?php echo $row['departamento']; ?></td>
<td><?php echo $row['telefono']; ?></td>


<td>

<a href="editar.php?id=<?php echo $row['id']; ?>"
   class="btn btn-warning btn-sm">
<i class="fas fa-edit"></i>
</a>

<a href="eliminar.php?id=<?php echo $row['id']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('¿Eliminar registro?')">
<i class="fas fa-trash"></i>
</a>

<!-- 🔥 BOTÓN NUEVO SUBIR DOCUMENTO -->
<a href="subir_documento.php?id=<?php echo $row['id']; ?>"
   class="btn btn-info btn-sm">
<i class="fas fa-file-upload"></i>
</a>
<a href="ver_documentos.php?id=<?php echo $row['id']; ?>"
   class="btn btn-primary btn-sm">
<i class="fas fa-folder-open"></i>
</a>


</td>
</tr>

<?php } ?>
<?php } else { ?>

<tr>
<td colspan="5">No se encontraron registros</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>
