<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
$page_title = "Perfil";
include "includes/header.php";
?>
<h1>Perfil de <?= htmlspecialchars($_SESSION['usuario']); ?></h1>
<p>Has iniciado sesión correctamente.</p>
<div class="actions">
  <a class="btn" href="index.php">Ir al inicio</a>
  <a class="btn" href="logout.php">Cerrar sesión</a>
</div>
<?php include "includes/footer.php"; ?>
