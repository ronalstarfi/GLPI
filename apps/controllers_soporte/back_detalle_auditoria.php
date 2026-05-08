<?php
session_start();
header('Content-Type: application/json');
if (empty($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

include(__DIR__ . '/../../config/conexion.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

$sql = "SELECT * FROM auditoria_log WHERE id = ?";
$stmt = $conexion->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Error BD']);
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $data = [
        'id' => $row['id'],
        'fecha' => date('d/m/Y h:i A', strtotime($row['fecha_hora'])),
        'usuario' => htmlspecialchars($row['usuario_nombre']),
        'cedula' => htmlspecialchars($row['cedula_usuario'] ?? 'N/A'),
        'rol' => htmlspecialchars($row['rol_usuario'] ?? 'Desconocido'),
        'accion' => htmlspecialchars($row['accion']),
        'modulo' => htmlspecialchars($row['modulo']),
        'descripcion' => htmlspecialchars($row['descripcion']),
        'ip' => htmlspecialchars($row['ip_origen']),
        'user_agent' => htmlspecialchars($row['user_agent'] ?? 'No disponible')
    ];

    // Buscar historial de movimiento
    // Usar expresiones regulares en PHP para encontrar si hace referencia a un "Ticket #123"
    $historial = [];
    $matches = [];
    if (preg_match('/Ticket #(\d+)/i', $row['descripcion'], $matches)) {
        $id_relacionado = $matches[1];
        
        $sql_hist = "SELECT * FROM auditoria_log WHERE descripcion LIKE ? AND id != ? ORDER BY fecha_hora DESC LIMIT 10";
        $stmt_hist = $conexion->prepare($sql_hist);
        if ($stmt_hist) {
            $like = "%Ticket #$id_relacionado%";
            $stmt_hist->bind_param("si", $like, $id);
            $stmt_hist->execute();
            $res_hist = $stmt_hist->get_result();
            while ($h = $res_hist->fetch_assoc()) {
                $historial[] = [
                    'fecha' => date('d/m/Y h:i A', strtotime($h['fecha_hora'])),
                    'accion' => htmlspecialchars($h['accion']),
                    'usuario' => htmlspecialchars($h['usuario_nombre']),
                    'descripcion' => htmlspecialchars($h['descripcion'])
                ];
            }
            $stmt_hist->close();
        }
    }
    // Si no es un ticket, podrías agregar otras reglas, como "Usuario #X", etc.

    echo json_encode(['success' => true, 'data' => $data, 'historial' => $historial]);
} else {
    echo json_encode(['success' => false, 'message' => 'Registro no encontrado']);
}
$stmt->close();
?>
