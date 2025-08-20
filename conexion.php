<?php
// Errores como excepciones (debug más claro)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mi_proyecto";

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    // Si hay error de conexión, crear la base de datos y tablas automáticamente
    if ($e->getCode() === 1049) { // Base de datos no existe
        $conn_temp = new mysqli($host, $user, $pass);
        if ($conn_temp->connect_error) {
            die("Error de conexión: " . $conn_temp->connect_error);
        }
        
        // Crear la base de datos
        $sql = file_get_contents('database_setup.sql');
        if ($conn_temp->multi_query($sql)) {
            echo "Base de datos creada exitosamente. Recarga la página.";
            exit;
        } else {
            die("Error creando base de datos: " . $conn_temp->error);
        }
    } else {
        die("Error de conexión: " . $e->getMessage());
    }
}
?>