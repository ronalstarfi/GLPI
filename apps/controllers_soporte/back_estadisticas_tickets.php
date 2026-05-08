<?php
session_start();
if (empty($_SESSION['id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}
include(__DIR__ . '/../../config/conexion.php');

$fecha_desde = $_POST['fecha_desde'] ?? '';
$fecha_hasta = $_POST['fecha_hasta'] ?? '';
$personal = $_POST['personal'] ?? '';
$estado = $_POST['estado'] ?? '';

$where = ["1=1"];
$params = [];
$types = "";

if (!empty($fecha_desde)) {
    $where[] = "DATE(t.fecha_creacion) >= ?";
    $params[] = $fecha_desde;
    $types .= "s";
}
if (!empty($fecha_hasta)) {
    $where[] = "DATE(t.fecha_creacion) <= ?";
    $params[] = $fecha_hasta;
    $types .= "s";
}
if (!empty($personal)) {
    $where[] = "t.id_usuario_solicitante = ?";
    $params[] = $personal;
    $types .= "i";
}
if (!empty($estado)) {
    $where[] = "t.estado = ?";
    $params[] = $estado;
    $types .= "s";
}

$whereClause = implode(" AND ", $where);

// Gráfico de Meses
$sql = "SELECT DATE_FORMAT(t.fecha_creacion, '%Y-%m') as mes, t.estado, COUNT(*) as cantidad FROM supp_tickets t WHERE $whereClause GROUP BY mes, t.estado ORDER BY mes ASC";
$stmt = $conexion->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();

$meses = [];
$dataset = [
    'pendiente' => [],
    'en_proceso' => [],
    'resuelto' => [],
    'no_resuelto' => []
];

$raw_data = [];
while ($row = $res->fetch_assoc()) {
    $mes = $row['mes'];
    if (!in_array($mes, $meses)) {
        $meses[] = $mes;
    }
    $raw_data[$mes][$row['estado']] = $row['cantidad'];
}

foreach ($meses as $mes) {
    $dataset['pendiente'][] = $raw_data[$mes]['pendiente'] ?? 0;
    $dataset['en_proceso'][] = $raw_data[$mes]['en_proceso'] ?? 0;
    $dataset['resuelto'][] = $raw_data[$mes]['resuelto'] ?? 0;
    $dataset['no_resuelto'][] = $raw_data[$mes]['no_resuelto'] ?? 0;
}

// Gráfico de Estados Totales
$sql_total = "SELECT t.estado, COUNT(*) as cantidad FROM supp_tickets t WHERE $whereClause GROUP BY t.estado";
$stmt_total = $conexion->prepare($sql_total);
if (!empty($params)) {
    $stmt_total->bind_param($types, ...$params);
}
$stmt_total->execute();
$res_total = $stmt_total->get_result();

$totales = [
    'pendiente' => 0,
    'en_proceso' => 0,
    'resuelto' => 0,
    'no_resuelto' => 0
];

while ($row = $res_total->fetch_assoc()) {
    $totales[$row['estado']] = $row['cantidad'];
}

// Detalles de los tickets
$sql_detalles = "SELECT t.id_ticket, t.asunto, t.estado, t.fecha_creacion, u.nombre, u.apellido 
                 FROM supp_tickets t 
                 LEFT JOIN usuarios u ON t.id_usuario_solicitante = u.id 
                 WHERE $whereClause 
                 ORDER BY t.fecha_creacion DESC";
$stmt_detalles = $conexion->prepare($sql_detalles);
if (!empty($params)) {
    $stmt_detalles->bind_param($types, ...$params);
}
$stmt_detalles->execute();
$res_detalles = $stmt_detalles->get_result();
$detalles = [];
while ($row = $res_detalles->fetch_assoc()) {
    $detalles[] = $row;
}

echo json_encode([
    'success' => true, 
    'meses' => $meses, 
    'dataset' => $dataset,
    'totales' => $totales,
    'detalles' => $detalles
]);
?>
