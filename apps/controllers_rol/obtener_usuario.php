<?php
session_start();
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
require_once '../../config/conexion.php';

if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}

$isLoggedIn = isset($_SESSION['id']);



header('Content-Type: application/json');

if(!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID no proporcionado']);
    exit;
}

$id = $_GET['id'];

// Obtener usuario y su(s) rol(es) desde la tabla intermedia usuario_has_rol
$stmt = $conexion->prepare("
    SELECT U.*, L.*, R.id_rol
    FROM usuarios U
    LEFT JOIN login L ON L.id_usuario = U.id
    LEFT JOIN usuario_has_rol UR ON UR.id_usuario = U.id
    LEFT JOIN roles R ON R.id_rol = UR.id_rol
    WHERE L.id_usuario = ?
    GROUP BY U.id
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row) {
    echo json_encode(['error' => 'Usuario no encontrado']);
    exit;
}

echo json_encode($row);
?>