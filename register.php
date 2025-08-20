<?php
require "conexion.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$msg = ''; $err = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($usuario) < 3) {
        $err = "El usuario debe tener al menos 3 caracteres.";
    } elseif (strlen($password) < 4) {
        $err = "La contraseña debe tener al menos 4 caracteres.";
    } else {
        // ¿Existe ya?
        $check = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $check->bind_param("s", $usuario);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $err = "El usuario ya existe. Elige otro.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $usuario, $hash);
            $stmt->execute();
            $msg = "Usuario registrado con éxito. Ahora puedes iniciar sesión.";
        }
    }
}

$page_title = "Registro";
include "includes/header.php";
?>
<h2>Registro</h2>
<?php if($msg): ?><div class="alert success"><?= htmlspecialchars($msg); ?></div><?php endif; ?>
<?php if($err): ?><div class="alert error"><?= htmlspecialchars($err); ?></div><?php endif; ?>

<form method="POST" autocomplete="off">
    <label>Usuario</label>
    <input type="text" name="usuario" required>
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <button type="submit">Registrarse</button>
</form>
<?php include "includes/footer.php"; ?>
