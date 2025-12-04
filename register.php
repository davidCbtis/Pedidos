<?php
session_start();
require_once "includes/conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: index.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $rol = $_POST["rol"];
    $usuario = $_POST["usuario"];
    $nombre = $_POST["nombre"];
    $clave = $_POST["clave"];

    if ($rol == "" || $usuario == "" || $clave == "") {
        $mensaje = "Todos los campos son obligatorios.";
    } else {

        switch ($rol) {
            case "admin":
                $sql = "INSERT INTO administrador (idAdmin, clave) VALUES (?, ?)";
                break;

            case "vendedor":
                $sql = "INSERT INTO vendedores (idVendedor, nombre, clave) VALUES (?, ?, ?)";
                break;

            case "cliente":
                $sql = "INSERT INTO clientes (idCliente, nombre, clave) VALUES (?, ?, ?)";
                break;
        }

        $stmt = $conexion->prepare($sql);

        if ($rol == "admin") {
            $stmt->bind_param("ss", $usuario, $clave);
        } else {
            $stmt->bind_param("sss", $usuario, $nombre, $clave);
        }

        if ($stmt->execute()) {
            $mensaje = "Usuario creado correctamente.";
        } else {
            $mensaje = "Error: " . $conexion->error;
        }
    }
}
?>

<?php include "header.php"; ?>
<?php include "menu.php"; ?>

<h2>Registrar nuevo usuario</h2>

<form method="POST">

    <label>Rol:</label>
    <select name="rol" required>
        <option value="admin">Administrador</option>
        <option value="vendedor">Vendedor</option>
        <option value="cliente">Cliente</option>
    </select><br><br>

    <label>ID Usuario:</label>
    <input type="text" name="usuario" required><br><br>

    <label>Nombre (solo vendedor/cliente):</label>
    <input type="text" name="nombre"><br><br>

    <label>Contraseña:</label>
    <input type="password" name="clave" required><br><br>

    <button type="submit">Registrar</button>
</form>

<p style="color:green;"><?= $mensaje ?></p>

<?php include "footer.php"; ?>
