<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Proveedor</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/proveedores.css">
</head>
<body>
<div class="dashboard-container">
    <h1>➕ Agregar Proveedor</h1>

    <form>
        <label>Nombre o RUC:</label>
        <input type="text" name="nombre" required>

        <label>Producto suministrado:</label>
        <input type="text" name="producto" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono" required>

        <label>Correo:</label>
        <input type="email" name="correo" required>

        <label>Dirección:</label>
        <textarea name="direccion"></textarea>

        <button type="submit">Guardar</button>
        <a href="gestion_proveedores.php" class="btn-cancelar">Cancelar</a>
    </form>
</div>
</body>
</html>
