<?php
if (!isset($conexion)) {
    include(__DIR__ . '/../../config/conexion.php');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$correcto=false;
$bytes = random_bytes(5);
$token = (bin2hex($bytes));

// Validar campos vacíos
$email = $_POST['email'] ?? '';
$cedula = $_POST['cedula'] ?? '';

// Consulta SQL para verificar si la cédula y el correo coinciden en usuarios
$sql = "SELECT id FROM usuarios WHERE email = ? AND cedula = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $email, $cedula);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $correcto = true;
} else {
    // Usar la variable $error de reset.php en lugar de imprimir directamente
    $error = "El correo electrónico no coincide con esta cédula.";
}


//enviar correo
if (@$enviado || $correcto) {
    include "mail_reset.php";
    $conexion->query("insert into passwords(email, token, codigo) values('$email','$token','$codigo')") or die($conexion->error);
    
    // Redirigir al usuario directamente al paso 3 (Ingresar código)
    header("Location: /fondas/views/auth/reset_contraseña.php?email=" . urlencode($email) . "&token=" . urlencode($token));
    exit;
}

if (isset($stmt)) {
    $stmt->close();
}
$conexion->close();