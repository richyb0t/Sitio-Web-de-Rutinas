<?php
$servername = "127.0.0.1";
$username = "u193754390_root";
$password = "ModularFlow98.";
$database = "u193754390_adminuser";

// Crear conexión
$conexion = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>
