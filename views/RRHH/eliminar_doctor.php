<?php

include(__DIR__ . '/../../config/conexion.php');

if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos']);
    exit;
}
$conn = $conexion;

$data = json_decode(file_get_contents('php://input'), true);

$nombre = $conn->real_escape_string($data['nombre'] ?? '');
$motivo = $conn->real_escape_string($data['motivo'] ?? '');

if (!$nombre) {
    http_response_code(400);
    echo json_encode(['error' => 'Nombre inválido para inhabilitar']);
    exit;
}

// Actualizar el SQL para guardar el motivo y cambiar activo a 0
$sql = "UPDATE doctores SET activo = 0, motivo_inhabilitacion = '{$motivo}' WHERE nombre = '{$nombre}'";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'ok']);
} else {
    http_response_code(500);
    echo json_encode(['error' => $conn->error]);
}

$conn->close();
?>
