<?php
session_start(); 
require '../conexion.php';
require '../auth.php';

requireRole('admin');

$mensaje = "";
$tipoMensaje = "";
$errores = [];

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear_vendedor') {
    
    // Recibir y limpiar datos
    $nombre = trim($_POST['nombre']);
    $apellido_paterno = trim($_POST['apellido_paterno']);
    $apellido_materno = trim($_POST['apellido_materno']);
    $dni = trim($_POST['dni']);
    $celular = trim($_POST['celular']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];
    
    // Validaciones
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if (empty($apellido_paterno)) {
        $errores[] = "El apellido paterno es obligatorio";
    }
    
    if (empty($apellido_materno)) {
        $errores[] = "El apellido materno es obligatorio";
    }
    
    if (empty($dni) || !preg_match('/^[0-9]{8}$/', $dni)) {
        $errores[] = "El DNI debe tener exactamente 8 dígitos numéricos";
    }
    
    if (empty($celular) || !preg_match('/^[0-9]{9}$/', $celular)) {
        $errores[] = "El celular debe tener exactamente 9 dígitos numéricos";
    }
    
    if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido";
    }
    
    if (empty($password)) {
        $errores[] = "La contraseña es obligatoria";
    } elseif (strlen($password) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres";
    }
    
    if ($password !== $confirmar_password) {
        $errores[] = "Las contraseñas no coinciden";
    }
    
    // Verificar si el DNI ya existe
    if (empty($errores)) {
        $sqlCheck = "SELECT id FROM usuarios WHERE Dni = ?";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bind_param("s", $dni);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();
        
        if ($resultCheck->num_rows > 0) {
            $errores[] = "Ya existe un usuario con este DNI";
        }
        $stmtCheck->close();
    }
    
    // Verificar si el correo ya existe
    if (empty($errores)) {
        $sqlCheck = "SELECT id FROM usuarios WHERE correo = ?";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bind_param("s", $correo);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();
        
        if ($resultCheck->num_rows > 0) {
            $errores[] = "Ya existe un usuario con este correo electrónico";
        }
        $stmtCheck->close();
    }
    
    // Si no hay errores, insertar el vendedor
    if (empty($errores)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $rol = 'vendedor';
        
        $sqlInsert = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, Dni, celular, correo, password, rol) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtInsert = $conn->prepare($sqlInsert);
        $stmtInsert->bind_param("ssssssss", $nombre, $apellido_paterno, $apellido_materno, $dni, $celular, $correo, $passwordHash, $rol);
        
        if ($stmtInsert->execute()) {
            $mensaje = "Usuario vendedor creado correctamente";
            $tipoMensaje = "exito";
            
            // Limpiar el formulario después de crear exitosamente
            $nombre = $apellido_paterno = $apellido_materno = $dni = $celular = $correo = "";
        } else {
            $errores[] = "Error al crear el usuario: " . $conn->error;
        }
        $stmtInsert->close();
    }
    
    // Si hay errores, mostrarlos
    if (!empty($errores)) {
        $tipoMensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Vendedor</title>
    <link rel="stylesheet" href="../css/crear_vendedor.css">
</head>
<body>
    <div class="form-container">
        <h2>Crear Usuario Vendedor</h2>
        
        <?php if ($tipoMensaje === 'exito'): ?>
            <div class="mensaje exito">
                ✅ <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($tipoMensaje === 'error' && !empty($errores)): ?>
            <div class="mensaje error">
                <strong>❌ Por favor, corrija los siguientes errores:</strong>
                <ul class="errores-lista">
                    <?php foreach ($errores as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="form-vendedor">
            <input type="hidden" name="accion" value="crear_vendedor">
            
            <div class="form-group">
                <label for="nombre">Nombre <span class="requerido">*</span></label>
                <input type="text" id="nombre" name="nombre" 
                       value="<?= isset($nombre) ? htmlspecialchars($nombre) : '' ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="apellido_paterno">Apellido Paterno <span class="requerido">*</span></label>
                <input type="text" id="apellido_paterno" name="apellido_paterno" 
                       value="<?= isset($apellido_paterno) ? htmlspecialchars($apellido_paterno) : '' ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="apellido_materno">Apellido Materno <span class="requerido">*</span></label>
                <input type="text" id="apellido_materno" name="apellido_materno" 
                       value="<?= isset($apellido_materno) ? htmlspecialchars($apellido_materno) : '' ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="dni">DNI <span class="requerido">*</span></label>
                <input type="text" id="dni" name="dni" 
                       value="<?= isset($dni) ? htmlspecialchars($dni) : '' ?>" 
                       maxlength="8" 
                       pattern="[0-9]{8}" 
                       placeholder="8 dígitos"
                       required>
            </div>
            
            <div class="form-group">
                <label for="celular">Celular <span class="requerido">*</span></label>
                <input type="text" id="celular" name="celular" 
                       value="<?= isset($celular) ? htmlspecialchars($celular) : '' ?>" 
                       maxlength="9" 
                       pattern="[0-9]{9}" 
                       placeholder="9 dígitos"
                       required>
            </div>
            
            <div class="form-group">
                <label for="correo">Correo Electrónico <span class="requerido">*</span></label>
                <input type="email" id="correo" name="correo" 
                       value="<?= isset($correo) ? htmlspecialchars($correo) : '' ?>" 
                       placeholder="ejemplo@correo.com"
                       required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña <span class="requerido">*</span></label>
                <input type="password" id="password" name="password" 
                       placeholder="Mínimo 6 caracteres"
                       required>
            </div>
            
            <div class="form-group">
                <label for="confirmar_password">Confirmar Contraseña <span class="requerido">*</span></label>
                <input type="password" id="confirmar_password" name="confirmar_password" 
                       placeholder="Repita la contraseña"
                       required>
            </div>
            
            <div class="form-buttons">
                <button type="submit" class="btn btn-guardar">Guardar Vendedor</button>
                <a href="usuarios.php" class="btn btn-cancelar">Cancelar</a>
            </div>
        </form>
        
        <div class="footer-links">
            <a href="dashboard.php">⬅ Volver al Dashboard</a>
        </div>
    </div>
</body>
</html>