<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../conexion.php';

if (!isset($_GET['id'])) {
    header("Location: productos.php");
    exit();
}

$id = intval($_GET['id']);

// Obtener datos del producto
$sql = "SELECT * FROM productos WHERE id_producto = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$producto = $resultado->fetch_assoc();

if (!$producto) {
    header("Location: productos.php?msg=notfound");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $descripcion = $_POST['descripcion'];

    $sql = "UPDATE productos SET precio=?, stock=?, descripcion=? WHERE id_producto=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("disi", $precio, $stock, $descripcion, $id);

    if ($stmt->execute()) {
        header("Location: productos.php?msg=updated");
        exit();
    } else {
        $error = "Error al actualizar el producto.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/productos.css">
</head>
<body>
<div class="dashboard-container">
    <h1>✏️ Editar Producto</h1>
    <?php if (isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post" action="">
        <label>Nombre(no editable): </label>
        <input type="text" value="<?php echo htmlspecialchars($producto['nombre']); ?>" disabled>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required>

        <label>Stock:</label>
        <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>

        <button type="submit">Actualizar</button>
        <a href="productos.php" class="btn-cancelar">Cancelar</a>
    </form>
</div>
</body>
</html>
