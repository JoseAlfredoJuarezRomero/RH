<?php
session_start();
include("conexion.php");

$error = "";

if(isset($_POST['username']) && isset($_POST['password'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']); // IMPORTANTE: encriptamos

    $consulta = $conexion->query("SELECT * FROM usuarios 
                                  WHERE username='$username' 
                                  AND password='$password'");

    if($consulta && $consulta->num_rows > 0){
        $datos = $consulta->fetch_assoc();
        $_SESSION['usuario'] = $datos['username'];
        $_SESSION['rol'] = $datos['rol'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
