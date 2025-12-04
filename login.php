<?php
session_start();
require_once "includes/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rol = $_POST["rol"];
    $usuario = $_POST["usuario"];
    $clave = $_POST["clave"];

    if ($rol == "" || $usuario == "" || $clave == "") {
        $mensaje = "Todos los campos son obligatorios.";
    } else {

        $sql = ""; // <-- agregado para evitar warning

        // Selección de tabla según rol
        switch ($rol) {
            case "admin":
                $sql = "SELECT idAdmin AS id, clave FROM administrador WHERE idAdmin = ?";
                break;

            case "vendedor":
                $sql = "SELECT idVendedor AS id, nombre, clave FROM vendedores WHERE idVendedor = ?";
                break;

            case "cliente":
                $sql = "SELECT idCliente AS id, nombre, clave FROM clientes WHERE idCliente = ?";
                break;

            default:
                $mensaje = "Rol inválido.";
                break;
        }

        if ($sql != "") {

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado->num_rows === 1) {

                $row = $resultado->fetch_assoc();
                $claveBD = $row["clave"];

                // Soporte para texto plano o hash
                if ($clave === $claveBD || password_verify($clave, $claveBD)) {

                    // Guardar variables de sesión
                    $_SESSION["idUsuario"] = $row["id"];
                    $_SESSION["rol"] = $rol;
                    $_SESSION["id"] = $row["id"];

                    // Admin no tiene "nombre", le asigno uno fijo
                    $_SESSION["nombre"] = $row["nombre"] ?? "Administrador";

                    if ($rol === "cliente") {
                        $_SESSION["idCliente"] = $row["id"];
                    }

                    header("Location: index.php");
                    exit;

                } else {
                    $mensaje = "Contraseña incorrecta.";
                }

            } else {
                $mensaje = "Usuario no encontrado para el rol seleccionado.";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 40px;
            height: 100vh;
        }

        .login-card {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .login-card h2 {
            text-align: center;
            margin-top: -20px;
            margin-bottom: 20px;
            color: #1976d2;
            font-weight: bold;
        }

        label {
            font-weight: bold;
            color: #444;
        }

        select, input {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
            margin-top: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .btn-primary {
            width: 100%;
            background: #1976d2;
            padding: 12px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1565c0;
        }

        .mensaje-error {
            text-align: center;
            color: red;
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Inicio de Sesión</h2>
        <form method="POST">
            <label>Rol:</label>
            <select name="rol" required>
                <option value="">Seleccione un rol</option>
                <option value="admin">Administrador</option>
                <option value="vendedor">Vendedor</option>
                <option value="cliente">Cliente</option>
            </select>

            <label>Usuario:</label>
            <input type="text" name="usuario" required>

            <label>Contraseña:</label>
            <input type="password" name="clave" required>

            <button type="submit" class="btn-primary">Entrar</button>
        </form>

        <?php if($mensaje): ?>
            <p class="mensaje-error"><?= $mensaje ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
