<?php
session_start();
require_once "../includes/conexion.php";

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// Eliminar usuario
if(isset($_GET['eliminar']) && isset($_GET['id'])){
    $tipo = $_GET['eliminar'];
    $id = $_GET['id'];

    if($tipo=='admin') $stmt = $conexion->prepare("DELETE FROM administrador WHERE idAdmin=?");
    elseif($tipo=='vendedor') $stmt = $conexion->prepare("DELETE FROM vendedores WHERE idVendedor=?");
    elseif($tipo=='cliente') $stmt = $conexion->prepare("DELETE FROM clientes WHERE idCliente=?");

    $stmt->bind_param($tipo=='vendedor'?"i":"s",$id);
    $stmt->execute();
    header("Location: listarUsuarios.php");
    exit;
}

// Guardar/Actualizar
$tipo = $_POST['tipo'] ?? '';
$id = $_POST['id'] ?? '';
$nombre = $_POST['nombre'] ?? '';
$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validar que las contraseñas coincidan
if($password && $password !== $confirm_password){
    echo "<script>alert('Las contraseñas no coinciden'); window.history.back();</script>";
    exit;
}

if($tipo=='admin'){
    if($id){
        if($password){
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("UPDATE administrador SET idAdmin=?, clave=? WHERE idAdmin=?");
            $stmt->bind_param("sss",$usuario,$hash,$id);
        } else {
            $stmt = $conexion->prepare("UPDATE administrador SET idAdmin=? WHERE idAdmin=?");
            $stmt->bind_param("ss",$usuario,$id);
        }
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("INSERT INTO administrador (idAdmin, clave) VALUES (?,?)");
        $stmt->bind_param("ss",$usuario,$hash);
    }
} elseif($tipo=='vendedor'){
    if($id){
        if($password){
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("UPDATE vendedores SET nombre=?, clave=? WHERE idVendedor=?");
            $stmt->bind_param("ssi",$nombre,$hash,$id);
        } else {
            $stmt = $conexion->prepare("UPDATE vendedores SET nombre=? WHERE idVendedor=?");
            $stmt->bind_param("si",$nombre,$id);
        }
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("INSERT INTO vendedores (nombre, clave) VALUES (?,?)");
        $stmt->bind_param("ss",$nombre,$hash);
    }
} elseif($tipo=='cliente'){
    if($id){
        if($password){
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("UPDATE clientes SET nombre=?, clave=? WHERE idCliente=?");
            $stmt->bind_param("sss",$nombre,$hash,$id);
        } else {
            $stmt = $conexion->prepare("UPDATE clientes SET nombre=? WHERE idCliente=?");
            $stmt->bind_param("ss",$nombre,$id);
        }
    } else {
        // Generar id automático para clientes
        $nuevoId = "CL-" . str_pad(rand(1,9999),4,"0",STR_PAD_LEFT);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("INSERT INTO clientes (idCliente,nombre,clave) VALUES (?,?,?)");
        $stmt->bind_param("sss",$nuevoId,$nombre,$hash);
    }
}

$stmt->execute();
header("Location: listarUsuarios.php");
exit;
?>
