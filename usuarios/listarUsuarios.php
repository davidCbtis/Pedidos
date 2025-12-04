<?php
session_start();
require_once "../includes/conexion.php";

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

include "../header.php";
include "../menu.php";
?>

<h2>Usuarios</h2>
<a href="nuevoUsuario.php?tipo=admin">➕ Nuevo Admin</a> |
<a href="nuevoUsuario.php?tipo=vendedor">➕ Nuevo Vendedor</a> |
<a href="nuevoUsuario.php?tipo=cliente">➕ Nuevo Cliente</a>
<br><br>

<table border="1" cellpadding="6">
<tr>
    <th>Tipo</th>
    <th>ID</th>
    <th>Nombre/Usuario</th>
    <th>Acciones</th>
</tr>

<?php
// Administradores
$sql = "SELECT * FROM administrador";
$result = $conexion->query($sql);
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>Admin</td>
            <td>{$row['idAdmin']}</td>
            <td>{$row['idAdmin']}</td>
            <td>
                <a href='nuevoUsuario.php?tipo=admin&id={$row['idAdmin']}'>Editar</a> |
                <a href='guardarUsuario.php?eliminar=admin&id={$row['idAdmin']}' onclick='return confirm(\"¿Seguro de eliminar?\")'>Eliminar</a>
            </td>
          </tr>";
}

// Vendedores
$sql = "SELECT * FROM vendedores";
$result = $conexion->query($sql);
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>Vendedor</td>
            <td>{$row['idVendedor']}</td>
            <td>{$row['nombre']}</td>
            <td>
                <a href='nuevoUsuario.php?tipo=vendedor&id={$row['idVendedor']}'>Editar</a> |
                <a href='guardarUsuario.php?eliminar=vendedor&id={$row['idVendedor']}' onclick='return confirm(\"¿Seguro de eliminar?\")'>Eliminar</a>
            </td>
          </tr>";
}

// Clientes
$sql = "SELECT * FROM clientes";
$result = $conexion->query($sql);
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>Cliente</td>
            <td>{$row['idCliente']}</td>
            <td>{$row['nombre']}</td>
            <td>
                <a href='nuevoUsuario.php?tipo=cliente&id={$row['idCliente']}'>Editar</a> |
                <a href='guardarUsuario.php?eliminar=cliente&id={$row['idCliente']}' onclick='return confirm(\"¿Seguro de eliminar?\")'>Eliminar</a>
            </td>
          </tr>";
}
?>
</table>

<?php include "../footer.php"; ?>
