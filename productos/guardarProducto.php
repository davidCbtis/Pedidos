<?php
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION["rol"] != "Administrador") {
    echo "⛔ Acceso denegado";
    exit;
}

include "../includes/conexion.php";

$descripcion = $_POST["descripcion"];
$precio = $_POST["precio"];
$descuento = $_POST["descuento"];

$sql = "INSERT INTO productos (descripcion, precio, descuento)
        VALUES ('$descripcion', '$precio', '$descuento')";

if ($conexion->query($sql)) {
    header("Location: listarProductos.php");
} else {
    echo "Error: " . $conexion->error;
}
