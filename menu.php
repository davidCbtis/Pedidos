<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si NO hay sesión → NO mostrar menú
if (!isset($_SESSION['rol'])) {
    echo "<p>Debes iniciar sesión para ver el menú.</p>";
    exit();
}

$rol = $_SESSION['rol'];
?>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-logo">📦 Sistema de Pedidos</div>

    <div class="nav-links">

      
<?php if ($rol == 'admin'): ?>
    <a class="menu-btn" href="/proyecto_pedidos/clientes/listarClientes.php">👥 Clientes</a>
    <a class="menu-btn" href="/proyecto_pedidos/productos/listarProductos.php">📦 Productos</a>
    <a class="menu-btn" href="/proyecto_pedidos/ventas/listarPedidos.php">🧾 Pedidos</a>
    <a class="menu-btn" href="/proyecto_pedidos/usuarios/listarUsuarios.php">⚙️ Usuarios</a>
<?php endif; ?>

<?php if ($rol == 'vendedor'): ?>
    <a class="menu-btn" href="/proyecto_pedidos/clientes/listarClientes.php">👥 Clientes</a>
    <a class="menu-btn" href="/proyecto_pedidos/ventas/listarPedidos.php">🧾 Mis Pedidos</a>
    <a class="menu-btn" href="/proyecto_pedidos/ventas/crearPedido.php">➕ Crear Pedido</a>
<?php endif; ?>

<?php if ($rol == 'cliente'): ?>
    <a class="menu-btn" href="/proyecto_pedidos/clientes/listarClientes.php">👤 Mis Datos</a>
    <a class="menu-btn" href="/proyecto_pedidos/ventas/listarPedidos.php">🧾 Mis Pedidos</a>
<?php endif; ?>

<a class="logout" href="/proyecto_pedidos/index.php">🏠 Inicio</a>
<a class="logout" href="/proyecto_pedidos/logout.php">🚪 Salir</a>


    </div>
</nav>
