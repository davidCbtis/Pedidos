<?php
session_start();
require_once "../includes/conexion.php";

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

include "../header.php";
include "../menu.php";

$tipo = $_GET['tipo'] ?? '';
$id = $_GET['id'] ?? '';

$nombre = '';
$usuario = '';

if($id){
    if($tipo == 'admin'){
        $stmt = $conexion->prepare("SELECT * FROM administrador WHERE idAdmin=?");
        $stmt->bind_param("s",$id);
    } elseif($tipo == 'vendedor'){
        $stmt = $conexion->prepare("SELECT * FROM vendedores WHERE idVendedor=?");
        $stmt->bind_param("s",$id);
    } elseif($tipo == 'cliente'){
        $stmt = $conexion->prepare("SELECT * FROM clientes WHERE idCliente=?");
        $stmt->bind_param("s",$id);
    }
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($tipo=='admin') $usuario = $res['idAdmin'];
    else $nombre = $res['nombre'];
} else {
    // Si es nuevo vendedor o cliente, generar un ID provisional para mostrar en el formulario
    if($tipo=='vendedor'){
        do {
            $usuario = "VE-" . str_pad(rand(1,9999),4,"0",STR_PAD_LEFT);
            $stmtCheck = $conexion->prepare("SELECT idVendedor FROM vendedores WHERE idVendedor=?");
            $stmtCheck->bind_param("s",$usuario);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->get_result();
        } while($resCheck->num_rows > 0);
    } elseif($tipo=='cliente'){
        do {
            $usuario = "CL-" . str_pad(rand(1,9999),4,"0",STR_PAD_LEFT);
            $stmtCheck = $conexion->prepare("SELECT idCliente FROM clientes WHERE idCliente=?");
            $stmtCheck->bind_param("s",$usuario);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->get_result();
        } while($resCheck->num_rows > 0);
    }
}
?>

<h2><?= $id ? "Editar $tipo" : "Nuevo $tipo" ?></h2>

<form action="guardarUsuario.php" method="post">
<input type="hidden" name="tipo" value="<?= $tipo ?>">
<input type="hidden" name="id" value="<?= $id ?>">

<?php if($tipo == 'admin'): ?>
<label>ID Usuario:</label><br>
<input type="text" name="usuario" value="<?= $usuario ?>" required><br><br>
<?php else: ?>
<label>ID Usuario (auto-generado):</label><br>
<input type="text" name="usuario" value="<?= $usuario ?>" readonly style="background:#eee"><br><br>

<label>Nombre:</label><br>
<input type="text" name="nombre" value="<?= $nombre ?>" required><br><br>
<?php endif; ?>

<label>Contraseña:</label><br>
<input type="password" name="password" <?= $id ? "" : "required" ?>><br><br>

<label>Confirmar Contraseña:</label><br>
<input type="password" name="confirm_password" <?= $id ? "" : "required" ?>><br><br>

<button type="submit">Guardar</button>
</form>

<?php include "../footer.php"; ?>
