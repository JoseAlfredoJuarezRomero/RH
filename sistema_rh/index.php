<?php
session_start();
include("conexion.php");

$error = "";

if(isset($_POST['username']) && isset($_POST['password'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $consulta = $conexion->query("SELECT * FROM usuarios 
                                  WHERE username='$username' 
                                  AND password='$password'");

    if($consulta && $consulta->num_rows > 0){
        $_SESSION['usuario'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inicio de Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg,#ff7a00,#ff9f1c);">

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow p-4" style="width: 540px; border-radius:15px;">

        <div class="text-center mb-3">
            <img src="img/logo.png" width="200">
            <h5 class="mt-2" style="color:#ff7a00; font-weight:bold;">
                Recursos Humanos
            </h5>
        </div>

        <?php if($error != ""){ ?>
            <div class="alert alert-danger text-center p-2">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <input type="text" 
                       name="username" 
                       class="form-control form-control-sm"
                       placeholder="Usuario" required>
            </div>

            <div class="mb-3">
                <input type="password" 
                       name="password" 
                       class="form-control form-control-sm"
                       placeholder="Contraseña" required>
            </div>

            <button type="submit" 
                    class="btn w-100 text-white"
                    style="background:#ff7a00;">
                Ingresar
            </button>

        </form>

    </div>

</div>

</body>
</html>
