<?php
require_once 'config.php';
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
$isLoggedIn = isset($_SESSION['id']);
if (!VerificaPermisos("editar_noticias")) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
header('Content-Type: application/json');

if(!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID no proporcionado']);
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM noticias WHERE id_noticias = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$noticia) {
    echo json_encode(['error' => 'Noticia no encontrada']);
    exit;
}

echo json_encode($noticia);
?>
