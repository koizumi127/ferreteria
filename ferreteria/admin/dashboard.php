<?php
session_start();

// SOLAMENTE ADMIN ENTRAN
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Bienvenido al panel de administrador</h1>
        <p>Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?> 👋</p>

        <h3>Opciones disponibles:</h3>
        <ul class="dashboard-options">
            <li><a href="usuarios.php"> Gestionar Usuarios</a></li>
            <li><a href="productos.php"> Gestionar Productos</a></li>
            <li><a href="../logout.php" class="logout"> Cerrar sesión</a></li>
        </ul>
    </div>
</body>
</html>
