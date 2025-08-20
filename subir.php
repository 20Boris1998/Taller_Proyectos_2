<?php include("includes/header.php"); ?>
<h2>Subir nueva imagen</h2>

<form action="procesar_subida.php" method="POST" enctype="multipart/form-data">
    <label for="titulo">Título de la imagen:</label><br>
    <input type="text" name="titulo" required><br><br>
    
    <label for="descripcion">Descripción (opcional):</label><br>
    <textarea name="descripcion"></textarea><br><br>
    
    <label for="categoria">Categoría:</label><br>
    <select name="categoria">
        <option value="escena">Escena</option>
        <option value="portada">Portada</option>
        <option value="personaje">Personaje</option>
        <option value="fanart">Fan Art</option>
    </select><br><br>
    
    <label for="anime_id">Asociar a anime (opcional):</label><br>
    <select name="anime_id">
        <option value="">Ninguno</option>
        <?php
        $result = $conn->query("SELECT id, titulo FROM animes ORDER BY titulo");
        while($row = $result->fetch_assoc()) {
            echo "<option value=\"{$row['id']}\">{$row['titulo']}</option>";
        }
        ?>
    </select><br><br>

    <label for="imagen">Seleccionar imagen:</label><br>
    <input type="file" name="imagen" accept="image/*" required><br><br>

    <button type="submit" name="subir">Subir Imagen</button>
</form>

<?php include("includes/footer.php"); ?>