<?php
session_start();
require_once "../includes/conexion.php";

// -----------------------------------------
// VALIDACIÓN DE ROLES
// -----------------------------------------

// Si no hay sesión → fuera
if (!isset($_SESSION["rol"])) {
    header("Location: ../login.php");
    exit;
}

// Si es CLIENTE → solo puede ver SUS DATOS (no listar)
if ($_SESSION["rol"] == "cliente") {

    $idCliente = $_SESSION["idCliente"]; // viene del login

    // Obtener sus datos
    $sql = "SELECT idCliente, nombre FROM clientes WHERE idCliente = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $idCliente);
    $stmt->execute();
    $result = $stmt->get_result();
    $cliente = $result->fetch_assoc();

    include "../header.php";
    include "../menu.php";
    ?>

    <h2>Mis Datos</h2>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID Cliente</th>
            <td><?= $cliente['idCliente'] ?></td>
        </tr>
        <tr>
            <th>Nombre</th>
            <td><?= $cliente['nombre'] ?></td>
        </tr>
    </table>

    <?php
    include "../footer.php";
    exit; // IMPORTANTE → para no mostrar la tabla general
}



// -----------------------------------------
// ADMIN y VENDEDOR → LISTADO COMPLETO
// -----------------------------------------

include "../header.php";
include "../menu.php";
?>

<h2>Listado de Clientes</h2>

<a href="nuevoCliente.php">➕ Nuevo Cliente</a>
<br><br>

<table border="1" cellpadding="6">
    <tr>
        <th>ID Cliente</th>
        <th>Nombre</th>
        <th>Acciones</th>
    </tr>

<?php
$sql = "SELECT idCliente, nombre FROM clientes";
$resultado = $conexion->query($sql);

while ($row = $resultado->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['idCliente'] . "</td>";
    echo "<td>" . $row['nombre'] . "</td>";
    echo "<td>";

    echo "<a href='nuevoCliente.php?id=" . $row['idCliente'] . "'>Editar</a>";

    // Admin sí puede eliminar
    if ($_SESSION["rol"] == "admin") {
        echo " | <a href='guardarCliente.php?eliminar=" . $row['idCliente'] . "' onclick='return confirm(\"¿Seguro de eliminar?\")'>Eliminar</a>";
    }

    echo "</td>";
    echo "</tr>";
}
?>
</table>

<?php
include "../footer.php";
?>
