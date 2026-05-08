<?php
session_start();
date_default_timezone_set('America/Caracas');
if (empty($_SESSION['id'])) { exit; }
include(__DIR__ . '/../../config/conexion.php');

$search = $_POST['search'] ?? '';
$fecha = $_POST['fecha'] ?? date('Y-m-d');
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
$por_pagina = 10;
$offset = ($pagina - 1) * $por_pagina;

$where = ["1=1"];
$params = [];
$types = "";

if (empty($fecha) && empty($search)) {
    $where[] = "DATE(t.fecha_creacion) = ?";
    $params[] = date('Y-m-d');
    $types .= "s";
} else if (!empty($fecha)) {
    $where[] = "DATE(t.fecha_creacion) = ?";
    $params[] = $fecha;
    $types .= "s";
}

if (!empty($search)) {
    $where[] = "(t.id_ticket LIKE ? OR t.asunto LIKE ? OR t.descripcion LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= "sss";
}

$whereClause = implode(" AND ", $where);

// Contar total para paginación
$sql_count = "SELECT COUNT(*) as total FROM supp_tickets t WHERE $whereClause";
$stmt_count = $conexion->prepare($sql_count);
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_registros = $stmt_count->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $por_pagina);

// Obtener datos
$sql = "SELECT t.*, u.nombre as sol_nombre, u.apellido as sol_apellido, 
        tec.nombre as tec_nombre, tec.apellido as tec_apellido
        FROM supp_tickets t
        LEFT JOIN usuarios u ON t.id_usuario_solicitante = u.id
        LEFT JOIN usuarios tec ON t.asignado_a = tec.id
        WHERE $whereClause
        ORDER BY t.fecha_creacion DESC
        LIMIT ? OFFSET ?";

$params[] = $por_pagina;
$params[] = $offset;
$types .= "ii";

$stmt = $conexion->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();

$html = '<div class="table-responsive"><table class="table table-hover align-middle bg-white shadow-sm rounded-3 overflow-hidden">';
$html .= '<thead class="table-light text-muted"><tr><th>#</th><th>Asunto</th><th>Solicitante</th><th>Asignado A</th><th>Fecha</th><th>Estado</th></tr></thead><tbody>';

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $estado_badge = "";
        if ($row['estado'] == 'pendiente') $estado_badge = '<span class="badge bg-warning text-dark px-3 py-2">Pendiente</span>';
        if ($row['estado'] == 'en_proceso') $estado_badge = '<span class="badge bg-info text-white px-3 py-2">En Proceso</span>';
        if ($row['estado'] == 'resuelto') $estado_badge = '<span class="badge bg-success px-3 py-2">Resuelto</span>';
        if ($row['estado'] == 'no_resuelto') $estado_badge = '<span class="badge bg-danger px-3 py-2">No Resuelto</span>';
        
        $asignado = $row['tec_nombre'] ? htmlspecialchars($row['tec_nombre'] . ' ' . $row['tec_apellido']) : '<span class="text-muted"><i class="bi bi-clock"></i> Sin Asignar</span>';
        $solicitante = htmlspecialchars($row['sol_nombre'] . ' ' . $row['sol_apellido']);
        
        $html .= '<tr>';
        $html .= '<td><strong>#' . str_pad($row['id_ticket'], 4, '0', STR_PAD_LEFT) . '</strong></td>';
        $html .= '<td>' . htmlspecialchars($row['asunto']) . '</td>';
        $html .= '<td><i class="bi bi-person text-secondary"></i> ' . $solicitante . '</td>';
        $html .= '<td><i class="bi bi-tools text-primary"></i> ' . $asignado . '</td>';
        $html .= '<td>' . date('d/m/Y h:i A', strtotime($row['fecha_creacion'])) . '</td>';
        $html .= '<td>' . $estado_badge . '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 text-secondary"></i><br><span class="fs-5">No se encontraron tickets con estos filtros.</span></td></tr>';
}
$html .= '</tbody></table></div>';

// Paginación
if ($total_paginas > 1) {
    $html .= '<nav class="mt-4"><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $total_paginas; $i++) {
        $active = ($i == $pagina) ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><button class="page-link text-success fw-bold shadow-sm" onclick="cargarBandeja(' . $i . ')">' . $i . '</button></li>';
    }
    $html .= '</ul></nav>';
}

echo $html;
?>
