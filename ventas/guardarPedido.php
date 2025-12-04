<?php
session_start();
require_once "../includes/conexion.php";

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'vendedor'){
    header("Location: ../index.php");
    exit;
}

$idVendedor = $_POST['idVendedor'];
$idCliente = $_POST['idCliente'];
$idEnvio = $_POST['idEnvio'];
$destinatario = $_POST['destinatario'];
$direccionEntrega = $_POST['direccionEntrega'];
$cdEntrega = $_POST['cdEntrega'];
$cp = $_POST['cp'];
$costoEnvio = $_POST['costoEnvio'];
$productos = $_POST['productos'];

// Generar idVenta único
$idVenta = rand(10000,99999);

// Insertar pedido
$stmt = $conexion->prepare("INSERT INTO pedidos (idVenta, created_by, idCliente, idVendedor, idEnvio, costoEnvio, destinatario, direccionEntrega, cdEntrega, cp) VALUES (?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("iisissssss", $idVenta, $idVendedor, $idCliente, $idVendedor, $idEnvio, $costoEnvio, $destinatario, $direccionEntrega, $cdEntrega, $cp);
$stmt->execute();

// Insertar productos
foreach($productos as $p){
    $idProducto = $p['idProducto'];
    $cantidad = $p['cantidad'];
    $stmt2 = $conexion->prepare("INSERT INTO incluye (idVenta, idProducto, cantidad) VALUES (?,?,?)");
    $stmt2->bind_param("isi", $idVenta, $idProducto, $cantidad);
    $stmt2->execute();
}

header("Location: verPedido.php?id=$idVenta");
exit;
