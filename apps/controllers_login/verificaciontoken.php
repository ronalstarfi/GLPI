<?php
date_default_timezone_set('UTC');
include(__DIR__ . '/../../config/conexion.php');

$respuesta = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretkey&response=$captcha&remoteip=$ip");
$atributos = json_decode($respuesta, TRUE);

$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$token = $_POST['token'] ?? '';
$codigo = $_POST['codigo'] ?? '';

if (!$email || !$token || !$codigo) {
    die('Datos inválidos.');
}
if (!$atributos['success']) {
    $error = "Por favor, complete el CAPTCHA correctamente.";
} else {
    $stmt = $conexion->prepare("SELECT fecha FROM passwords WHERE email=? AND token=? AND codigo=?");
    $stmt->bind_param('sss', $email, $token, $codigo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($fecha);
        $stmt->fetch();
        $fecha_actual = date("Y-m-d h:m:s");

        $seconds = strtotime($fecha_actual) - strtotime($fecha);
        $minutos = $seconds / 60;

        echo "Diferencia en minutos: $minutos<br>";

        if ($minutos > 10) {
            echo "Código vencido";
        } else {

            header("Location: /fondas/views/auth/restablecer-contraseña.php?email=$email");
            exit;
        }
    } else {
        echo "No se encontró el registro para ese email, token y código.";
    }

    $stmt->close();
}

    // Mostrar error si existe
    if (!empty($error)) {
        echo '<h4>' . htmlspecialchars($error) . '</h4>';
    }
?>