<?php
session_start(); 
require '../conexion.php';
require '../auth.php';

requireRole('admin');

// --- FILTRO POR DNI ---
$filtroDni = "";
if (isset($_GET['dni']) && !empty($_GET['dni'])) {
    $filtroDni = trim($_GET['dni']);
    $sql = "SELECT id, nombre, apellido_paterno, apellido_materno, Dni, celular, correo, rol 
            FROM usuarios 
            WHERE Dni LIKE ?";
    $stmt = $conn->prepare($sql);
    $likeDni = "%".$filtroDni."%";
    $stmt->bind_param("s", $likeDni);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT id, nombre, apellido_paterno, apellido_materno, Dni, celular, correo, rol FROM usuarios";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <h2>Gestión de Usuarios</h2>
    <link rel="stylesheet" href="../css/usuarios.css">
</head>
<body>
    <div style="position: relative; max-width: 900px; margin: 0 auto 40px;">
        <!-- 🔎 Formulario de búsqueda -->
        <form method="GET" class="filter-form" style="margin-bottom: 0;">
            <label for="dni">Buscar por DNI:</label>
            <input type="text" id="dni" name="dni" value="<?= htmlspecialchars($filtroDni) ?>" placeholder="Ingrese DNI">
            <button type="submit">Buscar</button>
            <a href="usuarios.php"><button type="button">Limpiar</button></a>
        </form>

        <!-- Botón Crear Vendedor -->
        <a href="crear_vendedor.php" style="position: absolute; right: -280px; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #28a745, #1e7e34); padding: 12px 24px; border-radius: 12px; text-decoration: none; color: white; font-weight: 700; box-shadow: 0 4px 16px rgba(40, 167, 69, 0.3); display: inline-block; white-space: nowrap;">
            ➕ Crear Vendedor
        </a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>NOMBRE COMPLETO</th>
            <th>DNI</th>
            <th>CELULAR</th>
            <th>CORREO</th>
            <th>ROL</th>
            <th>NUEVA CONTRASEÑA</th>
            <th>ACCIÓN</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <form method="POST">
                    <td><?= $row['id'] ?></td>
                    <td>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" required>
                        <input type="text" name="apellido_paterno" value="<?= htmlspecialchars($row['apellido_paterno']) ?>" required>
                        <input type="text" name="apellido_materno" value="<?= htmlspecialchars($row['apellido_materno']) ?>" required>
                    </td>
                    <td>
                        <input type="text" name="dni" value="<?= htmlspecialchars($row['Dni']) ?>" maxlength="8" pattern="[0-9]{8}" required>
                    </td>
                    <td>
                        <input type="text" name="celular" value="<?= htmlspecialchars($row['celular']) ?>" maxlength="9" pattern="[0-9]{9}">
                    </td>
                    <td>
                        <input type="email" name="correo" value="<?= htmlspecialchars($row['correo']) ?>" required>
                    </td>
                    <td>
                        <select name="rol">
                            <option value="admin" <?= $row['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="supervisor" <?= $row['rol'] === 'supervisor' ? 'selected' : '' ?>>Supervisor</option>
                            <option value="vendedor" <?= $row['rol'] === 'vendedor' ? 'selected' : '' ?>>Vendedor</option>
                            <option value="cliente" <?= $row['rol'] === 'cliente' ? 'selected' : '' ?>>Cliente</option>
                        </select>
                    </td>
                    <td>
                        <input type="password" name="password" placeholder="Nueva contraseña (opcional)">
                    </td>
                    <td>
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="accion" value="actualizar">
                        <button type="submit">Actualizar</button>
                    </td>
                </form>
                <td>
                    <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="accion" value="eliminar">
                        <button type="submit" style="color:red;">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="dashboard.php">⬅ Volver al Dashboard</a>
</body>
</html>