<?php
session_start();
require_once "../includes/conexion.php";

if(!isset($_SESSION['rol'])){
    header("Location: ../index.php");
    exit;
}

include "../header.php";
include "../menu.php";

$idVenta = $_GET['id'] ?? '';

$sql = "SELECT p.*, c.nombre AS cliente, v.nombre AS vendedor, ce.nombre AS envio
        FROM pedidos p
        INNER JOIN clientes c ON p.idCliente = c.idCliente
        INNER JOIN vendedores v ON p.idVendedor = v.idVendedor
        INNER JOIN companiasenvio ce ON p.idEnvio = ce.idEnvio
        WHERE p.idVenta=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idVenta);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

$sql2 = "SELECT i.idProducto, i.cantidad, pr.descripcion, pr.precio, pr.descuento 
         FROM incluye i 
         INNER JOIN productos pr ON i.idProducto = pr.idProducto
         WHERE i.idVenta=?";
$stmt2 = $conexion->prepare($sql2);
$stmt2->bind_param("i", $idVenta);
$stmt2->execute();
$productos = $stmt2->get_result();
?>

<h2>Detalle Pedido #<?= $pedido['idVenta'] ?></h2>
<p><b>Cliente:</b> <?= $pedido['cliente'] ?></p>
<p><b>Vendedor:</b> <?= $pedido['vendedor'] ?></p>
<p><b>Envio:</b> <?= $pedido['envio'] ?> - $<?= $pedido['costoEnvio'] ?></p>
<p><b>Destino:</b> <?= $pedido['destinatario'] ?>, <?= $pedido['direccionEntrega'] ?>, <?= $pedido['cdEntrega'] ?>, CP <?= $pedido['cp'] ?></p>
<p><b>Fecha/Hora:</b> <?= $pedido['fecha_creacion']." ".$pedido['hora_creacion'] ?></p>

<h3>Productos</h3>
<table border="1" cellpadding="6">
<tr>
    <th>ID</th>
    <th>Descripción</th>
    <th>Cantidad</th>
    <th>Precio</th>
    <th>Descuento</th>
    <th>Subtotal</th>
</tr>
<?php 
$total = 0;
while($prod = $productos->fetch_assoc()):
    $subtotal = $prod['cantidad'] * $prod['precio'] * (1 - $prod['descuento']);
    $total += $subtotal;
?>
<tr>
    <td><?= $prod['idProducto'] ?></td>
    <td><?= $prod['descripcion'] ?></td>
    <td><?= $prod['cantidad'] ?></td>
    <td><?= $prod['precio'] ?></td>
    <td><?= $prod['descuento']*100 ?>%</td>
    <td><?= number_format($subtotal,2) ?></td>
</tr>
<?php endwhile; ?>
<tr>
    <td colspan="5"><b>Total + envío</b></td>
    <td><?= number_format($total + $pedido['costoEnvio'],2) ?></td>
</tr>
</table>

<?php include "../footer.php"; ?>
