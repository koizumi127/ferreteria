<?php
require 'auth.php';
requireAnyRole(['Cliente','Administrador']); 
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Cliente</title></head><body>
<h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre'] . ' ' . $_SESSION['apellido']); ?></h2>
<p>Tu rol: <?php echo htmlspecialchars($_SESSION['rol']); ?></p>
<p><a href="logout.php">Cerrar sesión</a></p>
</body></html>
