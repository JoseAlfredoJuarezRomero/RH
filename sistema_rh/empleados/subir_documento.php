<?php
include("../conexion.php");

$empleado_id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Subir Documentos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<div class="card p-4 shadow">
<h3>Subir Documento</h3>

<form action="guardar_documento.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="empleado_id" value="<?php echo $empleado_id; ?>">

<div class="mb-3">
<label>Tipo de Documento</label>
<select name="tipo_documento" class="form-control" required>
    <option value="">Seleccionar documento...</option>

    <option value="Identificación Oficial (INE)">Identificación Oficial (INE)</option>
    
    <option value="Acta de Nacimiento">Acta de Nacimiento</option>
    
    <option value="Clave Única de Registro de Población (CURP)">
        Clave Única de Registro de Población (CURP)
    </option>
    
    <option value="Comprobante de Domicilio (no mayor a 3 meses)">
        Comprobante de Domicilio (no mayor a 3 meses)
    </option>
    
    <option value="Constancia de Situación Fiscal (SAT)">
        Constancia de Situación Fiscal (SAT)
    </option>
    
    <option value="Cartilla del Servicio Militar Nacional (en su caso)">
        Cartilla del Servicio Militar Nacional (en su caso)
    </option>
    
    <option value="Solicitud de Empleo ">
        Solicitud de Empleo 
    </option>
    
    <option value="Título Profesional">
        Título Profesional
    </option>
    
    <option value="Cédula Profesional">
        Cédula Profesional
    </option>
    
    <option value="Currículum Vitae (CV)">
        Currículum Vitae (CV)
    </option>
    
    <option value="Licencia de Conducir Vigente (en su caso)">
        Licencia de Conducir Vigente (en su caso)
    </option>
    
    <option value="Acta de Matrimonio  (en su caso)">
        Acta de Matrimonio  (en su caso)
    </option>

    <option value="Actas de Nacimiento de Hijos (en su caso)">
         Actas de Nacimiento de Hijos (en su caso)
    </option>
    
    <option value="Certificado Médico (tipo de sangre)">
        Certificado Médico (tipo de sangre)
    </option>

</select>

</div>

<div class="mb-3">
<label>Seleccionar Archivo (PDF o Imagen)</label>
<input type="file" name="archivo" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary">
Subir Documento
</button>

<a href="../dashboard.php" class="btn btn-secondary">
Volver
</a>

</form>

</div>

</body>
</html>
