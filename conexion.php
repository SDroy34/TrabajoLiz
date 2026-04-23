<?php
ini_set('display_errors',1);
ini_set('display_errors',1);
error_reporting(E_ALL);
$conexion = new mysqli("localhost","admin","admin","empresa");
if ($conexion->connect_error){
die("error de conexion");
}
?>

