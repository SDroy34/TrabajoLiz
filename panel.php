<?php
session_start();
if (!isset($_SESSION['usuario'])) {
header("location: index.php");
exit();
}
?>
<h1>BIENVENIDO <?php echo $_SESSION['usuario']; ?></h1>
<a href="logout.php">Cerrar sesion</a>

