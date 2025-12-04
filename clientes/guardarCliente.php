<?php
session_start();
require_once "../includes/conexion.php";

// Verificar sesión
if (!isset($_SESSION["rol"])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION["rol"] != "admin" && $_SESSION["rol"] != "vendedor") {
    header("Location: ../index.php");
    exit;
}


// ========== ELIMINAR CLIENTE (solo admin) ==========
if (isset($_GET["eliminar"])) {
    if ($_SESSION["rol"] == "admin") {
        $id = $_GET["eliminar"];

        $stmt = $conexion->prepare("DELETE FROM clientes WHERE idCliente=?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
    }

    header("Location: listarClientes.php");
    exit;
}



// ========== AGREGAR / EDITAR CLIENTE ==========
$idCliente = $_POST["idCliente"];
$nombre = $_POST["nombre"];
$clave = $_POST["clave"];


// EDITAR
if (isset($_POST["id_original"])) {

    $id_original = $_POST["id_original"];

    $stmt = $conexion->prepare("UPDATE clientes SET nombre=?, clave=? WHERE idCliente=?");
    $stmt->bind_param("sss", $nombre, $clave, $id_original);

    $stmt->execute();
    header("Location: listarClientes.php");
    exit;
}


// NUEVO
$stmt = $conexion->prepare("INSERT INTO clientes (idCliente, nombre, clave) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $idCliente, $nombre, $clave);
$stmt->execute();

header("Location: listarClientes.php");
exit;
?>
