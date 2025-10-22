<?php
session_start();
if (!empty($_SESSION['user_id'])) {
    switch ($_SESSION['rol']) {
        case "admin":
            header("Location: admin/dashboard.php");
            exit;
        case "supervisor":
            header("Location: supervisor/home.php");
            exit;
        case "vendedor":
            header("Location: vendedor/home.php");
            exit;
        case "cliente":
            header("Location: cliente/home.php");
            exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Ferretería</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="form-container">
        <form action="login/procesar_login.php" method="POST" class="form-box">
            <h2>Iniciar sesión</h2>
            
            <label>Correo:</label>
            <input type="email" name="correo" required>

            <label>Contraseña:</label>
            <input type="password" name="password" required>

            <button type="submit">Ingresar</button>

            <p>¿No tienes cuenta?</p>
            <a href="register.php"><button type="button">Crear usuario</button></a>
        </form>
    </div>
</body>
</html>
