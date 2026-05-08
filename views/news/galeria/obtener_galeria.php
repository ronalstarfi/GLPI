<?php
include(__DIR__ . '/../../../config/conexion.php');

header('Content-Type: application/json');
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
if(!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID no proporcionado']);
    exit;
}

$id = $_GET['id'];
$stmt = $conexion->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$event) {
    echo json_encode(['error' => 'Foto no encontrada']);
    exit;
}

echo json_encode($event);
?>
