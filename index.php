<?php
 ini_set('display_errors', 1);
 ini_set('display_startup_errors', 1);
 error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>
<h2>Inicio de sesion </h2>
<from method="POST" action= "validar.php">
usuario: <input type="text" name="usuario"><br><br>
password: <input type="password" name="password"><br><br>
<input type="submit" value="ingresar">
</from>
</body>
</html>

