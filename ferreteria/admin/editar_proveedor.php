<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proveedor</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/proveedores.css">
    <style>
        /* --- Fondo general --- */
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom, #4aa3ff, #67b1ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* --- Contenedor tipo tarjeta --- */
        .edit-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
            padding: 40px 60px;
            width: 900px;
            position: relative;
        }

        /* --- Título con icono --- */
        .edit-card h1 {
            text-align: center;
            color: #007bff;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .edit-card h1::before {
            content: "🛠️";
            display: block;
            font-size: 40px;
            margin-bottom: 10px;
        }

        /* --- Formulario --- */
        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px 25px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: none;
            height: 60px;
        }

        /* --- Botones --- */
        .button-group {
            grid-column: span 2;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 20px;
        }

        button[type="submit"] {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button[type="submit"]:hover {
            background: #157347;
        }

        .btn-cancelar {
            color: #6c63ff;
            text-decoration: none;
            align-self: center;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-cancelar:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="edit-card">
        <h1>Editar Proveedor</h1>

        <form>
            <label>Nombre o RUC (no editable):</label>
            <input type="text" value="Ferretería Andina S.A.C." disabled>

            <label>Producto suministrado:</label>
            <input type="text" value="Cemento Portland" required>

            <label>Teléfono:</label>
            <input type="text" value="987654321" required>

            <label>Correo:</label>
            <input type="email" value="contacto@andina.com" required>

            <label>Dirección:</label>
            <textarea>Av. Los Constructores 150, Lima</textarea>

            <div class="button-group">
                <button type="submit">Actualizar</button>
                <a href="gestion_proveedores.php" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>

