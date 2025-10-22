<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Proveedores</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/proveedores.css">
</head>
<body>
<div class="dashboard-container">
    <h1>Gestión de Proveedores</h1>

    <form method="post" action="">
        <input type="text" name="busqueda" placeholder="Buscar por nombre o RUC">
        <button type="submit" name="buscar">Buscar</button>
        <a href="gestion_proveedores.php" class="btn-reset">Restablecer</a>
    </form>

    <p>
        <a href="agregar_proveedor.php" class="btn-agregar">➕ Agregar Proveedor</a>
        <a href="dashboard.php" class="btn-volver">⬅ Volver al Panel</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre o RUC</th>
                <th>Producto Suministrado</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Ferretería Andina S.A.C.</td>
                <td>Cemento Portland</td>
                <td>987654321</td>
                <td>contacto@andina.com</td>
                <td>Av. Los Constructores 150, Lima</td>
                <td>
                    <a href="editar_proveedor.php?id=1" class="btn-editar">Editar</a>
                    <a href="eliminar_proveedor.php?id=1" class="btn-eliminar">Eliminar</a>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Proveedora San Martín</td>
                <td>Tornillos M8x50</td>
                <td>912345678</td>
                <td>ventas@sanmartin.pe</td>
                <td>Jr. Ayacucho 305, Lima</td>
                <td>
                    <a href="editar_proveedor.php?id=2" class="btn-editar">Editar</a>
                    <a href="eliminar_proveedor.php?id=2" class="btn-eliminar">Eliminar</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>
