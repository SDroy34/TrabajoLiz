<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
session_start();
include("conexion.php");
$usuario = $_POST['usuario'];
$password = $_POST['password'];
$sql = "SELECT * FROM login WHERE usuario='$usuario' AND password='$password'";
$resultado = $conexion->query($sql);
if ($resultado->num_rows > 0) {
$_SESSION['usuario'] = $usuario;
header("location: panel.php");
} else {
    echo "<h3>Usuario o contraseña incorrectos</h3>";
    header("location: index.php");
}
?>


