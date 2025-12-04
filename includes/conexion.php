<?php
// =============================
// CONEXIÓN A LA BASE DE DATOS
// =============================

$servidor = "localhost";
$usuarioBD = "root";
$claveBD = "";
$baseDatos = "pedidos";

$conexion = new mysqli($servidor, $usuarioBD, $claveBD, $baseDatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error al conectar con la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>
