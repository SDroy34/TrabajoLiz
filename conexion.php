<?php
$conexion = new mysqli("localhost","admin","admin","empresa");
if ($conexion->connect_error){
die("error de conexion");
}
?>

