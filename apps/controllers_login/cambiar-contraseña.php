<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include(__DIR__ . '/../../config/conexion.php');

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$p1 = $_POST['p1'] ?? '';
$p2 = $_POST['p2'] ?? '';

if (!$email) {
    die('<div class="alert alert-danger text-center">Email inválido.</div>');
}

if ($p1 !== $p2) {
    die('<div class="alert alert-danger text-center">Las contraseñas no coinciden.</div>');
}

$hash = password_hash($p1, PASSWORD_DEFAULT);

// La clave se guarda en la tabla login, no en usuarios. Hacemos un JOIN o subconsulta.
$stmt = $conexion->prepare("UPDATE login SET clave = ? WHERE id_usuario = (SELECT id FROM usuarios WHERE email = ?)");
if ($stmt) {
    $stmt->bind_param('ss', $hash, $email);
    $stmt->execute();
    $stmt->close();
    unset($_SESSION['reset_data']);
    header("Location: /fondas/views/auth/login.php?contraseña=true");
    exit;
} else {
    die('<div class="alert alert-danger text-center">Error en la base de datos al actualizar la contraseña.</div>');
}
?>

