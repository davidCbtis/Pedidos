<?php
session_start();
require_once "../includes/conexion.php";

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'vendedor'){
    header("Location: ../index.php");
    exit;
}

include "../header.php";
include "../menu.php";

// Obtener clientes
$clientes = $conexion->query("SELECT idCliente, nombre FROM clientes ORDER BY nombre");

// Obtener compañías de envío
$envios = $conexion->query("SELECT idEnvio, nombre FROM companiasenvio ORDER BY nombre");

// Obtener productos
$productos = $conexion->query("SELECT idProducto, descripcion, precio, descuento FROM productos ORDER BY descripcion");

$vendedor = $_SESSION['id']; // vendedor actual
?>

<h2>Crear Pedido</h2>
<form action="guardarPedido.php" method="post" id="formPedido">
    <input type="hidden" name="idVendedor" value="<?= $vendedor ?>">

    <label>Cliente:</label><br>
    <select name="idCliente" required>
        <option value="">-- Seleccionar cliente --</option>
        <?php while($c = $clientes->fetch_assoc()): ?>
            <option value="<?= $c['idCliente'] ?>"><?= $c['nombre'] ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Compañía de envío:</label><br>
    <select name="idEnvio" required>
        <option value="">-- Seleccionar envío --</option>
        <?php while($e = $envios->fetch_assoc()): ?>
            <option value="<?= $e['idEnvio'] ?>"><?= $e['nombre'] ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Destinatario:</label><br>
    <input type="text" name="destinatario" required><br><br>

    <label>Dirección de entrega:</label><br>
    <input type="text" name="direccionEntrega" required><br><br>

    <label>Ciudad:</label><br>
    <input type="text" name="cdEntrega" required><br><br>

    <label>CP:</label><br>
    <input type="text" name="cp" pattern="\d{5}" required><br><br>

    <label>Costo de envío:</label><br>
    <input type="number" name="costoEnvio" step="0.01" required><br><br>

    <h3>Productos</h3>
    <table border="1" cellpadding="6" id="tablaProductos">
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Acción</th>
        </tr>
        <tr>
            <td>
                <select name="productos[0][idProducto]" required>
                    <option value="">-- Seleccionar --</option>
                    <?php 
                    $productos->data_seek(0);
                    while($p = $productos->fetch_assoc()): ?>
                        <option value="<?= $p['idProducto'] ?>"><?= $p['descripcion'] ?> ($<?= $p['precio'] ?>)</option>
                    <?php endwhile; ?>
                </select>
            </td>
            <td><input type="number" name="productos[0][cantidad]" min="1" value="1" required></td>
            <td><button type="button" onclick="eliminarFila(this)">Eliminar</button></td>
        </tr>
    </table>
    <button type="button" onclick="agregarFila()">➕ Agregar producto</button><br><br>

    <button type="submit">Guardar Pedido</button>
</form>

<script src="../archivos/script.js"></script>
<script>
let indice = 1;
function agregarFila(){
    const tabla = document.getElementById('tablaProductos');
    const row = tabla.insertRow();
    row.innerHTML = `<td>
        <select name="productos[${indice}][idProducto]" required>
            <option value="">-- Seleccionar --</option>
            <?php 
            $productos->data_seek(0);
            while($p = $productos->fetch_assoc()): ?>
                <option value="<?= $p['idProducto'] ?>"><?= $p['descripcion'] ?> ($<?= $p['precio'] ?>)</option>
            <?php endwhile; ?>
        </select>
    </td>
    <td><input type="number" name="productos[${indice}][cantidad]" min="1" value="1" required></td>
    <td><button type="button" onclick="eliminarFila(this)">Eliminar</button></td>`;
    indice++;
}

function eliminarFila(btn){
    const row = btn.parentNode.parentNode;
    row.parentNode.removeChild(row);
}
</script>

<?php include "../footer.php"; ?>
