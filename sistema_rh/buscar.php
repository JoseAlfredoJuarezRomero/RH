<?php
include("conexion.php");

// Captura la búsqueda
$busqueda = $_GET['busqueda'] ?? '';

if($busqueda == ''){
    echo "No se ingresó ningún valor para buscar.";
    exit();
}

$query = "
SELECT 
    id, nombre, puesto, departamento, NULL AS area, NULL AS rfc, NULL AS curp, NULL AS fecha_nacimiento, NULL AS domicilio, telefono,
    'Empleado' AS tipo
FROM empleados
WHERE nombre LIKE '%$busqueda%'
   OR departamento LIKE '%$busqueda%'
   OR puesto LIKE '%$busqueda%'
   OR id LIKE '%$busqueda%'

UNION ALL

SELECT 
    id, nombre, NULL AS puesto, NULL AS departamento, area, rfc, curp, fecha_nacimiento, domicilio, telefono,
    'Sindicalizado' AS tipo
FROM sindicalizados
WHERE nombre LIKE '%$busqueda%'
   OR area LIKE '%$busqueda%'
   OR rfc LIKE '%$busqueda%'
   OR curp LIKE '%$busqueda%'
   OR id LIKE '%$busqueda%'
";

$resultado = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultados de Búsqueda</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/estilos.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container mt-5">

<div class="card p-4 shadow">
<h3 class="mb-3">
<i class="fas fa-search"></i> Resultados para: "<?php echo htmlspecialchars($busqueda); ?>"
</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">
<i class="fas fa-arrow-left"></i> Volver al Panel
</a>

<table class="table table-bordered table-hover">
<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Puesto / Área</th>
<th>Departamento / Otros Datos</th>
<th>Tipo</th>
<th>Documentos</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>

<?php
if(mysqli_num_rows($resultado) > 0){
    while($fila = mysqli_fetch_assoc($resultado)){

        echo "<tr>";
        echo "<td>".$fila['id']."</td>";
        echo "<td>".$fila['nombre']."</td>";

        $docs_html = "";

        if($fila['tipo'] == "Empleado"){

        echo "<td>".$fila['puesto']."</td>";
        echo "<td>".$fila['departamento']."<br>
        Tel: ".$fila['telefono']."
      </td>";


            //echo "<td>".$fila['puesto']."</td>";
            //echo "<td>".$fila['departamento']."</td>";
            //echo "<td><span class='badge bg-primary'>Empleado</span></td>";

            $id_emp = $fila['id'];

            // 🔵 SOLO DOCUMENTOS EMPLEADOS
            $sqlDocs = "SELECT * FROM documentos_empleados WHERE empleado_id = $id_emp";
            $resDocs = mysqli_query($conexion, $sqlDocs);

            if(mysqli_num_rows($resDocs) > 0){

                $docs_html .= "<a href='empleados/ver_documentos.php?id=$id_emp' 
                                class='btn btn-primary btn-sm mb-1'>
                                <i class='fas fa-folder-open'></i>
                                </a><br>";

                while($doc = mysqli_fetch_assoc($resDocs)){

    $docs_html .= "<a href='uploads/".$doc['nombre_archivo']."' 
                    target='_blank'
                    class='btn btn-info btn-sm mb-1'>
                    <i class='fas fa-file'></i> ".$doc['tipo_documento']."
                    </a><br>";
}


            } else {
                $docs_html = "<span class='text-danger'>Sin documentos</span>";
            }

            $rutaEditar = "empleados/editar.php?id=".$fila['id'];
            $rutaEliminar = "empleados/eliminar.php?id=".$fila['id'];

        } else {

            echo "<td>".$fila['area']."</td>";
            echo "<td>
                    RFC: ".$fila['rfc']."<br>
                    CURP: ".$fila['curp']."<br>
                    Fecha Nac.: ".$fila['fecha_nacimiento']."<br>
                    Domicilio: ".$fila['domicilio']."<br>
                    Tel: ".$fila['telefono']."
                  </td>";
            echo "<td><span class='badge bg-success'>Sindicalizado</span></td>";

            // 🔴 NO MOSTRAR DOCUMENTOS AÚN
            $docs_html = "<span class='text-muted'>No disponible</span>";

            $rutaEditar = "sindicalizados/editar.php?id=".$fila['id'];
            $rutaEliminar = "sindicalizados/eliminar.php?id=".$fila['id'];
        }

        // Mostrar columna documentos
        echo "<td>$docs_html</td>";

        // Acciones
        echo "<td>
                <a href='$rutaEditar' class='btn btn-warning btn-sm'>
                <i class='fas fa-edit'></i>
                </a>
                <a href='$rutaEliminar' class='btn btn-danger btn-sm'>
                <i class='fas fa-trash'></i>
                </a>
              </td>";

        echo "</tr>";
    }
}else{
    echo "<tr><td colspan='7' class='text-center'>No se encontraron resultados</td></tr>";
}
?>

</tbody>
</table>

</div>

</body>
</html>
