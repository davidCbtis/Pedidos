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

include "../header.php";
include "../menu.php";
?>

<div class="container">
    <h2>➕ Registrar Nuevo Producto</h2>

    <form action="guardarProducto.php" method="POST">
        <label>Descripción:</label>
        <input type="text" name="descripcion" required><br>

        <label>Precio:</label>
        <input type="number" name="precio" step="0.01" required><br>

        <label>Descuento (%):</label>
        <input type="number" name="descuento" min="0" max="100" required><br>

        <button type="submit">Guardar</button>
    </form>
</div>

<?php include "../footer.php"; ?>
