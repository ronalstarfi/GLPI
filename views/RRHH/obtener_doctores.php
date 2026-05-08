<?php
// obtener_doctores.php
include(__DIR__ . '/../../config/conexion.php');

if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos']);
    exit;
}
$conn = $conexion;

$sql = "SELECT * FROM doctores WHERE activo = 1";


$result = $conn->query($sql);

$doctores = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $doctores[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($doctores);

$conn->close();
?>

