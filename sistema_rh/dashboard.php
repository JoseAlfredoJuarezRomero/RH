<?php
include("conexion.php");

$total_empleados = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM empleados"))['total'];
$total_sindicalizados = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM sindicalizados"))['total'];
$total_areas = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(DISTINCT departamento) as total FROM empleados"))['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Principal</title>
<!-- BUSCADOR RAPIDO -->
<div class="card p-3 mb-4 shadow-sm">
<form action="buscar.php" method="GET">
<div class="input-group">
<input type="text" name="busqueda" class="form-control"
placeholder="Buscar por nombre, departamento o número de empleado..." required>

<button class="btn btn-primary" type="submit">
<i class="fas fa-search"></i> Buscar
</button>
</div>
</form>
</div>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    margin:0;
    background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
    url('img/fondo.png');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    font-family: 'Segoe UI', sans-serif;
}

.navbar-custom{
    background: linear-gradient(90deg,#ff7b00,#ff9500);
    padding:15px 30px;
}

.panel-box{
    background: rgba(255,255,255,0.97);
    border-radius:20px;
    padding:40px;
    margin-top:40px;
    box-shadow:0 20px 50px rgba(0,0,0,0.25);
}

.stat-card{
    border-radius:15px;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
    font-weight:bold;
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.blue{ background: linear-gradient(45deg,#4e73df,#224abe); }
.green{ background: linear-gradient(45deg,#1cc88a,#13855c); }
.yellow{ background: linear-gradient(45deg,#f6c23e,#dda20a); }

.btn-orange{
    background: linear-gradient(45deg,#ff7b00,#ff9500);
    color:white;
    border:none;
    border-radius:10px;
    padding:10px 20px;
    font-weight:600;
}

.btn-orange:hover{
    opacity:0.9;
    color:white;
}

.big-btn{
    background: linear-gradient(45deg,#ff7b00,#ff9500);
    color:white;
    padding:18px;
    border-radius:15px;
    font-size:18px;
    font-weight:600;
    display:flex;
    justify-content:space-between;
    align-items:center;
    text-decoration:none;
    margin-bottom:15px;
}

.big-btn:hover{
    opacity:0.9;
    color:white;
}

.footer{
    background:#ff7b00;
    color:white;
    padding:15px;
    text-align:center;
    margin-top:50px;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark navbar-custom">
<div class="container-fluid">
<span class="navbar-brand fw-bold">Recursos Humanos</span>
<div>
<span class="text-white me-3">admin</span>
<a href="logout.php" class="btn btn-light btn-sm">Cerrar sesión</a>
</div>
</div>
</nav>

<div class="container">
<div class="panel-box">

<div class="text-center mb-4">
<img src="img/logo.png" width="190">
<h2 class="mt-3 text-warning fw-bold">H. Ayuntamiento de Paso del Macho</h2>
<p class="text-muted">Administración de Personal</p>
</div>

<div class="row mb-4">

<div class="col-md-4">
<div class="stat-card blue">
<div>
<h3><?php echo $total_empleados; ?></h3>
<span>Empleados</span>
</div>
<i class="fas fa-users fa-2x"></i>
</div>
</div>

<div class="col-md-4">
<div class="stat-card green">
<div>
<h3><?php echo $total_sindicalizados; ?></h3>
<span>Sindicalizados</span>
</div>
<i class="fas fa-hard-hat fa-2x"></i>
</div>
</div>

<div class="col-md-4">
<div class="stat-card yellow">
<div>
<h3><?php echo $total_areas; ?></h3>
<span>Áreas Totales</span>
</div>
<i class="fas fa-building fa-2x"></i>
</div>
</div>

</div>

<div class="row">

<div class="col-md-6">
<a href="empleados/listar.php" class="big-btn">
<span>
<i class="fas fa-user-tie icon-float me-2"></i>
Gestión de Empleados
</span>
<i class="fas fa-chevron-right icon-anim"></i>
</a>

<a href="sindicalizados/listar.php" class="big-btn">
<span>
<i class="fas fa-users-cog icon-float me-2"></i>
Empleados Sindicalizados
</span>
<i class="fas fa-chevron-right icon-anim"></i>
</a>

</div>

<div class="col-md-6">
<div class="card p-3 shadow-sm rounded-4">
<h5 class="mb-3">Distribución de Empleados</h5>
<canvas id="grafica"></canvas>
</div>
</div>

</div>

</div>
</div>

<div class="footer">
Sistema de Recursos Humanos v1.0 |
© 2026 H. Ayuntamiento de Paso del Macho. Todos los derechos reservados.
</div>

<script>
const ctx = document.getElementById('grafica');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Empleados', 'Sindicalizados'],
        datasets: [{
            label: 'Total',
            data: [<?php echo $total_empleados; ?>, <?php echo $total_sindicalizados; ?>],
            backgroundColor: ['#4e73df','#1cc88a']
        }]
    },
    options: {
        responsive: true
    }
});
</script>

</body>
</html>
