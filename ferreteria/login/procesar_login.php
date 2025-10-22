<?php
session_start();
require_once("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // SE BUSCA EN LA BD 
    $sql = "SELECT * FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();

        // VALIDAMOS CONTRASEÑA
        if (password_verify($password, $usuario['password'])) {
            // GUARDAMOS SESION
            $_SESSION['user_id'] = $usuario['id']; 
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];

           
            if ($usuario['rol'] === 'admin') {
                header("Location: /ferreteria/admin/dashboard.php");
                exit();
            } elseif ($usuario['rol'] === 'cliente') {
                header("Location: /ferreteria/cliente/home.php");
                exit();
            } elseif ($usuario['rol'] === 'gerente') {
                header("Location: /ferreteria/gerente/home.php");
                exit();
            } elseif ($usuario['rol'] === 'vendedor') {
                header("Location: /ferreteria/vendedor/home.php");
                exit();
            } else {
                echo "⚠️ Rol no reconocido";
            }
        } else {
            echo "❌ Contraseña incorrecta";
        }
    } else {
        echo "❌ Usuario no encontrado";
    }
}
?>
