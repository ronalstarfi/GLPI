<?php
// guardar_doctor.php

include(__DIR__ . '/../../config/conexion.php');
if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos']);
    exit;
}
$conn = $conexion;

$nombreCompleto = $conn->real_escape_string($_POST['nombre'] ?? '');
$especialidad   = $conn->real_escape_string($_POST['especialidad'] ?? '');
$horario        = $conn->real_escape_string($_POST['horario'] ?? '');

// Ruta o nombre de imagen por defecto (asegúrate que esta imagen exista en tu servidor)
$fotoPath = '/../fondas/assets/img/doctor_default.png';

if (!$nombreCompleto || !$especialidad || !$horario) {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan datos requeridos']);
    exit;
}

$sql = "INSERT INTO doctores (nombre, especialidad, horario, foto) 
        VALUES ('{$nombreCompleto}', '{$especialidad}', '{$horario}', '{$fotoPath}')";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'ok']);
} else {
    http_response_code(500);
    echo json_encode(['error' => $conn->error]);
}

$conn->close();
?>
