<?php
ob_start();
require_once("conexion.php"); 

$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $dni = $_POST['dni'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    $sql = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, dni, celular, correo, password, rol) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("❌ Error en prepare: " . $conn->error);
    }

    $stmt->bind_param("ssssssss", $nombre, $apellido_paterno, $apellido_materno, $dni, $celular, $correo, $password, $rol);

    if ($stmt->execute()) {
        header("Location: index.php");  
        exit;
    } else {
        
        if ($conn->errno == 1062) {
            if (strpos($conn->error, 'dni') !== false) {
                $mensaje_error = "❌ El DNI ya está registrado.";
            } elseif (strpos($conn->error, 'celular') !== false) {
                $mensaje_error = "❌ El número de celular ya está registrado.";
            } elseif (strpos($conn->error, 'correo') !== false) {
                $mensaje_error = "❌ El correo ya está registrado.";
            } else {
                $mensaje_error = "❌ El usuario ya existe.";
            }
        } else {
            $mensaje_error = "❌ Error al registrar: " . $stmt->error;
        }
    }
}
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <div class="form-container">
        <form method="POST" class="form-box">
            <h2>Registro de Usuario</h2>

            <?php if (!empty($mensaje_error)): ?>
                <div class="error-box" style="color: red; font-weight: bold; margin-bottom: 10px;">
                    <?= $mensaje_error ?>
                </div>
            <?php endif; ?>

            <label>Nombre:</label>
            <input type="text" name="nombre" required>
            
            <label>Celular (9 dígitos):</label>
            <input type="text" name="celular" pattern="[0-9]{9}" required>

            <label>Apellido Paterno:</label>
            <input type="text" name="apellido_paterno" required>

            <label>Correo:</label>
            <input type="email" name="correo" required>

            <label>Apellido Materno:</label>
            <input type="text" name="apellido_materno" required>

            <label>Contraseña:</label>
            <input type="password" name="password" required>

            <label>DNI (8 dígitos):</label>
            <input type="text" name="dni" pattern="[0-9]{8}" required>

            <label>Rol:</label>
            <select name="rol" required>
                <option value="admin">Administrador</option>
                <option value="gerente">Gerente</option>
                <option value="vendedor">Vendedor</option>
                <option value="comprador">Comprador</option>
            </select>

                <button type="submit">Registrarme</button>
                <a href="index.php">
                    <regresar type="button" class="btn-back">Volver al Login</regresar>
                </a>
        </form>
    </div>
</body>
</html>