<?php
require "conexion.php";

$anime_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($anime_id <= 0) {
  $page_title = "Episodios";
  include "includes/header.php";
  echo '<div class="alert error">Anime no especificado.</div>';
  include "includes/footer.php";
  exit;
}

// Datos del anime
$stmt = $conn->prepare("SELECT titulo, descripcion, imagen FROM animes WHERE id = ?");
$stmt->bind_param("i", $anime_id);
$stmt->execute();
$anime = $stmt->get_result()->fetch_assoc();

if (!$anime) {
  $page_title = "Episodios";
  include "includes/header.php";
  echo '<div class="alert error">Anime no encontrado.</div>';
  include "includes/footer.php";
  exit;
}

$page_title = $anime['titulo'] . " — Episodios";
include "includes/header.php";

// Episodios
$stmt2 = $conn->prepare("SELECT id, titulo, url_video, numero FROM episodios WHERE anime_id = ? ORDER BY numero ASC");
$stmt2->bind_param("i", $anime_id);
$stmt2->execute();
$episodios = $stmt2->get_result();
?>

<div class="container">
  <h1 class="page-title"><?= htmlspecialchars($anime['titulo']); ?> — Episodios</h1>
  
  <?php if (!empty($anime['imagen'])): ?>
    <div style="text-align: center; margin-bottom: 20px;">
      <img src="<?= htmlspecialchars($anime['imagen']); ?>" alt="<?= htmlspecialchars($anime['titulo']); ?>" style="max-width: 300px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
    </div>
  <?php endif; ?>
  
  <?php if (!empty($anime['descripcion'])): ?>
    <p class="anime-desc"><?= nl2br(htmlspecialchars($anime['descripcion'])); ?></p>
  <?php endif; ?>

  <ul class="episodes">
    <?php if ($episodios->num_rows === 0): ?>
      <li class="episode-card">No hay episodios cargados para este anime.</li>
    <?php else: ?>
      <?php while($ep = $episodios->fetch_assoc()): ?>
        <li class="episode-card">
          <div class="episode-number">Episodio <?= (int)$ep['numero']; ?></div>
          <div class="episode-title"><?= htmlspecialchars($ep['titulo']); ?></div>
          <?php if (!empty($ep['url_video'])): ?>
            <a class="btn" href="<?= htmlspecialchars($ep['url_video']); ?>" target="_blank" rel="noopener">Ver episodio</a>
          <?php endif; ?>
        </li>
      <?php endwhile; ?>
    <?php endif; ?>
  </ul>

  <p style="text-align: center; margin-top: 30px;">
    <a class="btn btn-primary" href="index.php">← Volver a animes</a>
  </p>
</div>

<?php include "includes/footer.php"; ?>