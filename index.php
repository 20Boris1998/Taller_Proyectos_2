<?php
require "conexion.php";
$page_title = "Inicio";
include "includes/header.php";

// Traemos animes (ejemplo: mostrar solo 6, y con botón para ver más)
$result = $conn->query("SELECT id, titulo, descripcion, imagen FROM animes ORDER BY id DESC LIMIT 6");
?>

<!-- Hero / portada -->
<section class="hero">
  <img src="assets/img/hero-anime.jpg" alt="Portada principal" class="hero-img">
  <div class="hero-text">
    <h1>Bienvenido a Mi Proyecto Anime</h1>
    <p>Explora nuestro catálogo de animes, descubre nuevas historias y sigue tus episodios favoritos.</p>
    <a href="#anime-list" class="btn btn-primary">Explorar animes</a>
  </div>
</section>

<!-- Sinopsis breve de la página -->
<section class="site-synopsis container">
  <h2 class="section-title">¿De qué trata esta página?</h2>
  <p class="anime-desc">
    Este es un portal de anime donde encontrarás información de tus series favoritas,
    con listados de episodios, sinopsis y enlaces para verlos en línea. 
    ¡Registrate e inicia sesión para disfrutar de una experiencia completa!
  </p>
</section>

<!-- Listado de animes -->
<section id="anime-list" class="container">
  <h2 class="section-title">Animes disponibles</h2>

  <div class="anime-list">
    <?php if ($result->num_rows === 0): ?>
      <div class="alert">📭 No hay animes cargados aún.</div>
    <?php else: ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="anime-item">
          <div class="anime-cover-container">
            <?php $img = $row['imagen'] ?: 'https://via.placeholder.com/600x320?text=Anime'; ?>
            <img src="<?= htmlspecialchars($img); ?>" 
                 alt="Portada de <?= htmlspecialchars($row['titulo']); ?>" 
                 class="anime-cover">
          </div>

          <div class="anime-info">
            <h3><?= htmlspecialchars($row['titulo']); ?></h3>
            <p><?= htmlspecialchars($row['descripcion']); ?></p>
            <div style="text-align: center;">
              <a class="btn btn-secondary" href="episodios.php?id=<?= (int)$row['id']; ?>">Ver episodios</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>

<?php include "includes/footer.php"; ?>