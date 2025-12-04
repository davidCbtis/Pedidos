<?php
session_start();
require_once "../includes/conexion.php";

// Verificar sesión
if (!isset($_SESSION["rol"])) {
    header("Location: ../login.php");
    exit;
}

// Solo admin o vendedor pueden entrar
if ($_SESSION["rol"] != "admin" && $_SESSION["rol"] != "vendedor") {
    header("Location: ../index.php");
    exit;
}

$id = "";
$nombre = "";
$clave = "";
$editando = false;

// Si viene ?id= estamos editando
if (isset($_GET["id"])) {
    $editando = true;
    $id = $_GET["id"];

    $stmt = $conexion->prepare("SELECT nombre, clave FROM clientes WHERE idCliente=?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    $nombre = $res["nombre"];
    $clave = $res["clave"];
}

include "../header.php";
include "../menu.php";
?>

<h2><?php echo $editando ? "Editar Cliente" : "Nuevo Cliente"; ?></h2>

<form method="POST" action="guardarCliente.php">

    <?php if ($editando): ?>
        <input type="hidden" name="id_original" value="<?php echo $id; ?>">
    <?php endif; ?>

    <label>ID Cliente:</label>
    <input type="text" name="idCliente" value="<?php echo $id; ?>" <?php echo $editando ? "readonly" : ""; ?> required>
    <br><br>

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $nombre; ?>" required>
    <br><br>

    <label>Clave:</label>
    <input type="text" name="clave" value="<?php echo $clave; ?>" required>
    <br><br>

    <button type="submit"><?php echo $editando ? "Guardar Cambios" : "Agregar Cliente"; ?></button>
</form>

<?php
include "../footer.php";
?>
