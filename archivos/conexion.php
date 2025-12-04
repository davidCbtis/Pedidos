<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "pedidos";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Opcional: establecer charset UTF-8
$conexion->set_charset("utf8");
?>
