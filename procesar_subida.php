<?php
include("conexion.php");
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    die("Debes iniciar sesión para subir imágenes.");
}

if (isset($_POST['subir'])) {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'] ?? '';
    $categoria = $_POST['categoria'] ?? 'escena';
    $anime_id = !empty($_POST['anime_id']) ? (int)$_POST['anime_id'] : NULL;
    $usuario_id = $_SESSION['usuario_id'] ?? NULL; // Necesitarías almacenar el ID en sesión
    
    // Carpeta donde se guardarán las imágenes
    $directorio = "uploads/";
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }
    
    // Nombre único para la imagen
    $extension = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));
    $nombreImagen = uniqid() . "." . $extension;
    $ruta = $directorio . $nombreImagen;

    // Validar tipo de archivo
    $tiposPermitidos = ["jpg", "jpeg", "png", "gif", "webp"];
    if (!in_array($extension, $tiposPermitidos)) {
        die("Error: Solo se permiten archivos JPG, JPEG, PNG, GIF o WEBP.");
    }

    // Validar tamaño (máximo 5MB)
    if ($_FILES["imagen"]["size"] > 5000000) {
        die("Error: El archivo es demasiado grande. Máximo 5MB.");
    }

    // Subir archivo
    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta)) {
        // Guardar en la base de datos
        $stmt = $conn->prepare("INSERT INTO imagenes (titulo, descripcion, ruta, categoria, usuario_id, anime_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssii", $titulo, $descripcion, $ruta, $categoria, $usuario_id, $anime_id);
        
        if ($stmt->execute()) {
            echo "<div class='alert success'>Imagen subida y guardada en la base de datos.</div>";
            echo "<p><a href='subir.php' class='btn'>Subir otra</a></p>";
            echo "<p><a href='dashboard.php' class='btn'>Volver al dashboard</a></p>";
        } else {
            echo "<div class='alert error'>Error al guardar en la base de datos: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert error'>Error al subir la imagen.</div>";
    }
}
?>