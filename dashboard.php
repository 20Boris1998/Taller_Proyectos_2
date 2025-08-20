<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$page_title = "Mi cuenta";
include "includes/header.php";

include("conexion.php");
$resultado = mysqli_query($conn, "SELECT * FROM imagenes ORDER BY fecha_subida DESC");
?>

<div class="container">
  <h1 class="page-title">Bienvenido, <?= htmlspecialchars($_SESSION['usuario']); ?> 👋</h1>
  <p style="text-align: center; font-size: 1.2rem; margin-bottom: 30px;">Has iniciado sesión correctamente.</p>
  
  <div style="text-align: center; margin-bottom: 40px;">
    <a class="btn btn-primary" href="index.php">Explorar animes</a>
    <a class="btn btn-secondary" href="subir.php">Subir imagen</a>
  </div>
  
  <h2 class="section-title">Galería de imágenes</h2>
  
  <div class="gallery">
    <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
      <div class='card'>
        <img src='<?= $fila['ruta'] ?>' alt='<?= $fila['titulo'] ?>'>
        <h3><?= $fila['titulo'] ?></h3>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<?php include "includes/footer.php"; ?>