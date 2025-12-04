<?php
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: ../login.php");
    exit;
}

$rol = $_SESSION["rol"];

// Cliente NO puede ver productos
if ($rol == "Cliente") {
    echo "⛔ Acceso denegado";
    exit;
}

include "../includes/conexion.php";
include "../header.php";
include "../menu.php";

$sql = "SELECT * FROM productos";
$result = $conexion->query($sql);
?>

<div class="container">
    <h2>📦 Lista de Productos</h2>

    <!-- SOLO ADMINISTRADOR PUEDE CREAR PRODUCTOS -->
    <?php if ($rol == "Administrador"): ?>
        <a href="nuevoProducto.php" class="btn">➕ Nuevo Producto</a>
    <?php endif; ?>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Descuento</th>

            <?php if ($rol == "Administrador"): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row["idProducto"] ?></td>
                <td><?= $row["descripcion"] ?></td>
                <td>$<?= number_format($row["precio"], 2) ?></td>
                <td><?= $row["descuento"] ?>%</td>

                <?php if ($rol == "Administrador"): ?>
                    <td>
                        <a href="editarProducto.php?id=<?= $row['idProducto'] ?>">✏️ Editar</a> |
                        <a href="eliminarProducto.php?id=<?= $row['idProducto'] ?>" onclick="return confirm('¿Eliminar producto?')">🗑️ Eliminar</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../footer.php"; ?>
