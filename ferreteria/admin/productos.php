<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../conexion.php';

// Buscar productos solo por nombre
$busqueda = "";
if (isset($_POST['buscar'])) {
    $busqueda = $_POST['busqueda'];
    $sql = "SELECT * FROM productos WHERE nombre LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%" . $busqueda . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM productos";
    $resultado = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/productos.css">
</head>
<body>
<div class="dashboard-container">
    <h1>Gestión de Productos</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
        <p class="success">Datos Modificados Exitosamente</p>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <p class="success">Producto eliminado correctamente</p>
    <?php endif; ?>

    <form method="post" action="">
        <input type="text" name="busqueda" placeholder="Buscar por nombre" value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit" name="buscar">Buscar</button>
        <a href="productos.php" class="btn-reset">Restablecer</a>
    </form>

    <p>
        <a href="agregar_producto.php" class="btn-agregar">➕ Agregar Producto</a>
        <a href="dashboard.php" class="btn-volver">⬅ Volver al Panel</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio (S/)</th>
                <th>Stock</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_producto']; ?></td>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo number_format($row['precio'], 2); ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                    <td>
                        <a href="editar_producto.php?id=<?php echo $row['id_producto']; ?>" class="btn-editar">Editar</a>
                        <a href="eliminar_producto.php?id=<?php echo $row['id_producto']; ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este producto?');">Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No se encontraron productos.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
