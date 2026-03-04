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
                FROM sindicalizados
                WHERE nombre LIKE '%$buscar%'
                OR area LIKE '%$buscar%'
                OR rfc LIKE '%$buscar%'";

$total = $conexion->query($sqlContador);
$contador = $total->fetch_assoc();
$total_registros = $contador['total'];

/* =========================
   CONSULTA
========================= */
$sql = "SELECT * FROM sindicalizados
        WHERE nombre LIKE '%$buscar%'
        OR area LIKE '%$buscar%'
        OR rfc LIKE '%$buscar%'
        ORDER BY id ASC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Sindicalizados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#ff7a00,#ff9f1c);">

<div class="container mt-5">
<div class="card shadow p-4" style="border-radius:15px;">

<h3 class="text-center mb-4" style="color:#ff7a00; font-weight:bold;">
Empleados Sindicalizados
</h3>

<div class="d-flex justify-content-between align-items-center mb-4">

<a href="../dashboard.php" class="btn btn-secondary">
Volver al Panel
</a>

<form method="GET" class="d-flex" style="width:40%;">
<input type="text" name="buscar" class="form-control me-2"
       placeholder="Buscar sindicalizado..."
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
<th>Área</th>
<th>RFC</th>
<th>CURP</th>
<th>Fecha Nacimiento</th>
<th>Domicilio</th>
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
<td><?php echo $row['area']; ?></td>
<td><?php echo $row['rfc']; ?></td>
<td><?php echo $row['curp']; ?></td>
<td>
<?php 
if($row['fecha_nacimiento'] != "0000-00-00"){
    echo date("d/m/Y", strtotime($row['fecha_nacimiento']));
} else {
    echo "Sin fecha";
}
?>
</td>

<td><?php echo $row['domicilio']; ?></td>
<td><?php echo $row['telefono']; ?></td>
<td>

<a href="editar.php?id=<?php echo $row['id']; ?>"
   class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar.php?id=<?php echo $row['id']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('¿Eliminar registro?')">
Eliminar
</a>

</td>
</tr>

<?php } ?>
<?php } else { ?>

<tr>
<td colspan="9">No se encontraron registros</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>
