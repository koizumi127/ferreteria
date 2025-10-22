<?php
$servername = "localhost";
$username = "root"; // cambiar por su usuario
$password = ""; // cambiar por su contraseña  
$dbname = "proyecto"; // cambie la base de datos


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
