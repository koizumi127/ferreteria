<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login/index.php');
        exit;
    }
}

function requireRole($role) {
    if (!isLoggedIn() || ($_SESSION['rol'] ?? '') !== $role) {
        header('HTTP/1.1 403 Forbidden');
        echo "Acceso denegado. Se requiere rol: $role";
        exit;
    }
}

function requireAnyRole(array $roles) {
    if (!isLoggedIn() || !in_array($_SESSION['rol'] ?? '', $roles, true)) {
        header('HTTP/1.1 403 Forbidden');
        echo "Acceso denegado.";
        exit;
    }
}
?>
