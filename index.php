<?php
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: login.php");
    exit;
}

include "header.php";
include "menu.php";
?>

<div class="container">
    <h2>Bienvenido, <?= $_SESSION["nombre"] ?> </h2>
</div>

<?php include "footer.php"; ?>
