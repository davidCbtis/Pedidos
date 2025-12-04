<?php
session_start();
require_once "../includes/conexion.php";

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'vendedor'){
    header("Location: ../index.php");
    exit;
}

include "../header.php";
include "../menu.php";

$idVenta = $_GET['id'] ?? '';

// Obtener pedido
$stmt = $conexion->prepare("SELECT * FROM pedidos WHERE idVenta=? AND idVendedor=?");
$stmt->bind_param("is", $idVenta, $_SESSION['id']);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

if(!$pedido){
    echo "<p>Pedido no encontrado o no tiene permisos para editarlo.</p>";
    include "../footer.php";
    exit;
}

// Obtener clientes, envíos y productos
$clientes = $conexion->query("SELECT idCliente, nombre FROM clientes ORDER BY nombre");
$envios = $conexion->query("SELECT idEnvio, nombre FROM companiasenvio ORDER BY nombre");
$productos = $conexion->query("SELECT idProducto, descripcion, precio, descuento FROM productos ORDER BY descripcion");

// Productos incluidos
$stmt2 = $conexion->prepare("SELECT i.idProducto, i.cantidad, pr.descripcion, pr.precio, pr.descuento FROM incluye i INNER JOIN productos pr ON i.idProducto=pr.idProducto WHERE i.idVenta=?");
$stmt2->bind_param("i",$idVenta);
$stmt2->execute();
$incluye = $stmt2->get_result();
?>

<h2>Editar Pedido #<?= $idVenta ?></h2>
<form action="guardarPedido.php" method="post">
    <input type="hidden" name="idVenta" value="<?= $idVenta ?>">
    <input type="hidden" name="idVendedor" value="<?= $_SESSION['id'] ?>">

    <label>Cliente:</label><br>
    <select name="idCliente" required>
        <?php while($c = $clientes->fetch_assoc()): ?>
            <option value="<?= $c['idCliente'] ?>" <?= $c['idCliente']==$pedido['idCliente']?'selected':'' ?>><?= $c['nombre'] ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Compañía de envío:</label><br>
    <select name="idEnvio" required>
        <?php while($e = $envios->fetch_assoc()): ?>
            <option value="<?= $e['idEnvio'] ?>" <?= $e['idEnvio']==$pedido['idEnvio']?'selected':'' ?>><?= $e['nombre'] ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Destinatario:</label><br>
    <input type="text" name="destinatario" value="<?= $pedido['destinatario'] ?>" required><br><br>

    <label>Dirección de entrega:</label><br>
    <input type="text" name="direccionEntrega" value="<?= $pedido['direccionEntrega'] ?>" required><br><br>

    <label>Ciudad:</label><br>
    <input type="text" name="cdEntrega" value="<?= $pedido['cdEntrega'] ?>" required><br><br>

    <label>CP:</label><br>
    <input type="text" name="cp" pattern="\d{5}" value="<?= $pedido['cp'] ?>" required><br><br>

    <label>Costo de envío:</label><br>
    <input type="number" name="costoEnvio" step="0.01" value="<?= $pedido['costoEnvio'] ?>" required><br><br>

    <h3>Productos</h3>
    <table border="1" cellpadding="6" id="tablaProductos">
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Acción</th>
        </tr>
        <?php $i=0; $incluye->data_seek(0); while($row = $incluye->fetch_assoc()): ?>
        <tr>
            <td>
                <select name="productos[<?= $i ?>][idProducto]" required>
                    <?php $productos->data_seek(0); while($p=$productos->fetch_assoc()): ?>
                        <option value="<?= $p['idProducto'] ?>" <?= $p['idProducto']==$row['idProducto']?'selected':'' ?>>
                            <?= $p['descripcion'] ?> ($<?= $p['precio'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </td>
            <td><input type="number" name="productos[<?= $i ?>][cantidad]" value="<?= $row['cantidad'] ?>" min="1" required></td>
            <td><button type="button" onclick="eliminarFila(this)">Eliminar</button></td>
        </tr>
        <?php $i++; endwhile; ?>
    </table>
    <button type="button" onclick="agregarFila()">➕ Agregar producto</button><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<script src="../archivos/script.js"></script>
<script>
let indice = <?= $i ?>;
function agregarFila(){
    const tabla = document.getElementById('tablaProductos');
    const row = tabla.insertRow();
    row.innerHTML = `<td>
        <select name="productos[${indice}][idProducto]" required>
            <option value="">-- Seleccionar --</option>
            <?php $productos->data_seek(0); while($p=$productos->fetch_assoc()): ?>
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
