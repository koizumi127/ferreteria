<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Stock</title>
    <link rel="stylesheet" href="gestion_stock.css">
    <script src="gestion_stock.js" defer></script>
</head>
<body>
    <div class="container">
        <h1 class="title">Gestión de Stock de Productos</h1>

        <div class="actions">
            <a href="gestion_proveedores.php" class="btn btn-blue">⬅ Volver a Proveedores</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Cantidad Actual</th>
                    <th>Stock Mínimo</th>
                    <th>Stock Máximo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Cemento 50kg</td>
                    <td>Construcción</td>
                    <td>50</td>
                    <td>20</td>
                    <td>100</td>
                    <td><span class="estado ok">Dentro del rango</span></td>
                    <td>
                        <button class="btn btn-blue">Editar</button>
                        <button class="btn btn-red">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <h2>Actualizar stock</h2>
        <div class="form-container">
            <input type="text" placeholder="Producto">
            <input type="number" placeholder="Cantidad Actual">
            <input type="number" placeholder="Stock Mínimo">
            <input type="number" placeholder="Stock Máximo">
            <button class="btn btn-green">Guardar</button>
        </div>
    </div>
</body>
</html>
