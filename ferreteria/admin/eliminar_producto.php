<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include("../conexion.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM productos WHERE id_producto=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: productos.php?msg=deleted");
    } else {
        echo "❌ Error al eliminar el producto.";
    }
} else {
    header("Location: productos.php");
    exit();
}
?>
