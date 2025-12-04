<head>
    <meta charset="UTF-8">
    <title>Sistema de Información de Pedidos</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>

<?php
session_start();
require_once "../includes/conexion.php";

// Si no hay sesión, redirige al login
if(!isset($_SESSION['rol'])){
    header("Location: ../index.php");
    exit;
}

include "../header.php";
include "../menu.php";

// Datos de sesión
$rol = $_SESSION['rol'];
$idVendedor = $_SESSION['id'] ?? '';

// Construir filtro según el rol
$where = "";
if ($rol == 'vendedor') {
    // Para vendedores: ver solo sus pedidos
    $where = "WHERE p.idVendedor = '$idVendedor'";
} elseif ($rol == 'cliente') {
    // Para clientes: ver solo sus pedidos
    $where = "WHERE p.idCliente = '$idVendedor'";
}

// Consulta principal
$sql = "SELECT 
            p.idVenta,
            p.fecha_creacion,
            p.hora_creacion,
            c.nombre AS cliente,
            v.nombre AS vendedor,
            ce.nombre AS envio,
            p.costoEnvio,
            p.destinatario
        FROM pedidos p
        INNER JOIN clientes c ON p.idCliente = c.idCliente
        INNER JOIN vendedores v ON p.idVendedor = v.idVendedor
        INNER JOIN companiasenvio ce ON p.idEnvio = ce.idEnvio
        $where
        ORDER BY p.fecha_creacion DESC, p.hora_creacion DESC";

$result = $conexion->query($sql);
?>

<h2>Pedidos</h2>

<table border="1" cellpadding="6">
<tr>
    <th>ID</th>
    <th>Cliente</th>
    <th>Vendedor</th>
    <th>Envío</th>
    <th>Destino</th>
    <th>Fecha/Hora</th>
    <th>Costo Envío</th>
    <th>Acciones</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['idVenta'] ?></td>
    <td><?= $row['cliente'] ?></td>
    <td><?= $row['vendedor'] ?></td>
    <td><?= $row['envio'] ?></td>
    <td><?= $row['destinatario'] ?></td>
    <td><?= $row['fecha_creacion'] . " " . $row['hora_creacion'] ?></td>
    <td><?= $row['costoEnvio'] ?></td>
    <td>
        <a href="verPedido.php?id=<?= $row['idVenta'] ?>">Ver</a>

        <?php if ($rol == 'admin' || $rol == 'vendedor'): ?>
            | <a href="editarPedido.php?id=<?= $row['idVenta'] ?>">Editar</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php include "../footer.php"; ?>

