<?php
session_start();
date_default_timezone_set('America/Caracas');
if (empty($_SESSION['id'])) { exit; }
include(__DIR__ . '/../../config/conexion.php');

$id_usuario = $_SESSION['id'];
$search = $_POST['search'] ?? '';
$fecha_desde = $_POST['fecha_desde'] ?? '';
$fecha_hasta = $_POST['fecha_hasta'] ?? '';
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
$por_pagina = isset($_POST['limite']) ? (int)$_POST['limite'] : 10;
if ($por_pagina < 1) $por_pagina = 10;
$offset = ($pagina - 1) * $por_pagina;

$where = ["t.id_usuario_solicitante = ?"];
$params = [$id_usuario];
$types = "i";

if (empty($fecha_desde) && empty($fecha_hasta) && empty($search)) {
    // Comportamiento por defecto: Mostrar solo los tickets de hoy
    $where[] = "DATE(t.fecha_creacion) = ?";
    $params[] = date('Y-m-d');
    $types .= "s";
} else {
    // Si hay algún filtro, aplicar las fechas proporcionadas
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
$sql = "SELECT t.* 
        FROM supp_tickets t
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

$html = '<div class="table-responsive" style="border-radius: 0 0 20px 20px; overflow: hidden;">';
$html .= '<table class="table table-hover mb-0 align-middle" style="color: #313131;">';
$html .= '<thead class="table-light"><tr><th># Ticket</th><th>Asunto</th><th>Fecha</th><th>Estado</th><th class="text-center">Evidencia</th></tr></thead><tbody>';

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $badgeClass = "estado-pendiente";
        $estadoNom = "Pendiente";
        if ($row['estado'] == 'en_proceso') { $badgeClass = 'estado-en_proceso'; $estadoNom = 'En Proceso'; }
        if ($row['estado'] == 'resuelto') { $badgeClass = 'estado-resuelto'; $estadoNom = 'Resuelto'; }
        if ($row['estado'] == 'no_resuelto') { $badgeClass = 'estado-no_resuelto'; $estadoNom = 'No Resuelto'; }
        
        $html .= '<tr onclick="abrirModalProcesarTicket(\'' . $row['id_ticket'] . '\')" style="cursor: pointer;" class="table-hover-shadow">';
        $html .= '<td><strong>#' . str_pad($row['id_ticket'], 4, '0', STR_PAD_LEFT) . '</strong></td>';
        $html .= '<td>' . htmlspecialchars($row['asunto']) . '</td>';
        $html .= '<td>' . date('d/m/Y h:i A', strtotime($row['fecha_creacion'])) . '</td>';
        $html .= '<td><span class="estado-badge ' . $badgeClass . '">' . $estadoNom . '</span></td>';
        $html .= '<td class="text-center">';
        if (!empty($row['captura_ruta'])) {
            $html .= '<button class="btn btn-sm btn-outline-success" style="border-radius:20px; font-weight:bold;" onclick="event.stopPropagation(); verEvidencia(\'' . htmlspecialchars($row['captura_ruta']) . '\')"><i class="bi bi-eye-fill"></i> Ver</button>';
        } else {
            $html .= '<span class="text-muted"><i class="bi bi-dash-lg"></i></span>';
        }
        $html .= '</td>';
        $html .= '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-ticket-detailed" style="font-size: 2rem; color:#ccc;"></i><br>No se encontraron tickets con estos filtros.</td></tr>';
}
$html .= '</tbody></table></div>';

// Paginación
if ($total_paginas > 1) {
    $html .= '<nav class="mt-4 pb-3"><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $total_paginas; $i++) {
        $active = ($i == $pagina) ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><button class="page-link text-success fw-bold shadow-sm" onclick="cargarMisTickets(' . $i . ')">' . $i . '</button></li>';
    }
    $html .= '</ul></nav>';
}

echo $html;
?>
