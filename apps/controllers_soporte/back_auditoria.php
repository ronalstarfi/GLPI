<?php
session_start();
date_default_timezone_set('America/Caracas');
if (empty($_SESSION['id'])) { exit; }
include(__DIR__ . '/../../config/conexion.php');

$hoy = date('Y-m-d');
$search = $_POST['search'] ?? '';
$fecha_desde = $_POST['fecha_desde'] ?? '';
$fecha_hasta = $_POST['fecha_hasta'] ?? '';
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
$por_pagina = isset($_POST['limite']) ? (int)$_POST['limite'] : 10;
if ($por_pagina < 1) $por_pagina = 10;
$offset = ($pagina - 1) * $por_pagina;

// Stats
$total = $conexion->query("SELECT COUNT(*) as t FROM auditoria_log")->fetch_assoc()['t'];
$total_hoy = $conexion->query("SELECT COUNT(*) as t FROM auditoria_log WHERE DATE(fecha_hora) = '$hoy'")->fetch_assoc()['t'];
$modulos = $conexion->query("SELECT COUNT(DISTINCT modulo) as t FROM auditoria_log")->fetch_assoc()['t'];

$where = ["1=1"];
$params = [];
$types = "";

if (empty($fecha_desde) && empty($fecha_hasta) && empty($search)) {
    // Default to today
    $where[] = "DATE(fecha_hora) = ?";
    $params[] = $hoy;
    $types .= "s";
} else {
    if (!empty($fecha_desde)) {
        $where[] = "DATE(fecha_hora) >= ?";
        $params[] = $fecha_desde;
        $types .= "s";
    }
    if (!empty($fecha_hasta)) {
        $where[] = "DATE(fecha_hora) <= ?";
        $params[] = $fecha_hasta;
        $types .= "s";
    }
    if (!empty($search)) {
        $where[] = "(usuario_nombre LIKE ? OR accion LIKE ? OR modulo LIKE ? OR descripcion LIKE ?)";
        $like = "%$search%";
        $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        $types .= "ssss";
    }
}


$whereClause = implode(" AND ", $where);

// Paginación
$sql_count = "SELECT COUNT(*) as total FROM auditoria_log WHERE $whereClause";
$stmt_count = $conexion->prepare($sql_count);
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_registros = $stmt_count->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $por_pagina);

$sql = "SELECT * FROM auditoria_log WHERE $whereClause ORDER BY fecha_hora DESC LIMIT ? OFFSET ?";
$params[] = $por_pagina;
$params[] = $offset;
$types .= "ii";

$stmt = $conexion->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();

$html = '
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 1px;"><i class="bi bi-journal-text"></i> Registros Totales</h6>
                <h3 class="mb-0 fw-bold">'.$total.'</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 1px;"><i class="bi bi-activity"></i> Acciones Hoy</h6>
                <h3 class="mb-0 fw-bold">'.$total_hoy.'</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-dark border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 1px;"><i class="bi bi-grid-fill"></i> Módulos Auditados</h6>
                <h3 class="mb-0 fw-bold">'.$modulos.'</h3>
            </div>
        </div>
    </div>
</div>

<form id="formFiltroAuditoria" class="row g-3 mb-4" onsubmit="event.preventDefault(); cargarAuditoria(1);">
    <div class="col-md-3">
        <label class="form-label fw-bold text-muted"><i class="bi bi-search"></i> Buscar</label>
        <input type="text" class="form-control bg-light border-0 shadow-sm" id="auditoria_search" value="'.htmlspecialchars($search).'" placeholder="Usuario, Acción, Módulo...">
    </div>
    <div class="col-md-2">
        <label class="form-label fw-bold text-muted"><i class="bi bi-calendar-event"></i> Desde</label>
        <input type="date" class="form-control bg-light border-0 shadow-sm" id="auditoria_desde" value="'.htmlspecialchars($fecha_desde).'">
    </div>
    <div class="col-md-2">
        <label class="form-label fw-bold text-muted"><i class="bi bi-calendar-event"></i> Hasta</label>
        <input type="date" class="form-control bg-light border-0 shadow-sm" id="auditoria_hasta" value="'.htmlspecialchars($fecha_hasta).'">
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold text-muted"><i class="bi bi-list-ol"></i> Mostrar</label>
        <select class="form-select bg-light border-0 shadow-sm" id="auditoria_limite" onchange="cargarAuditoria(1)">
            <option value="5" '.($por_pagina==5?'selected':'').'>5 registros</option>
            <option value="10" '.($por_pagina==10?'selected':'').'>10 registros</option>
            <option value="25" '.($por_pagina==25?'selected':'').'>25 registros</option>
            <option value="50" '.($por_pagina==50?'selected':'').'>50 registros</option>
        </select>
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn fw-bold w-100 shadow-sm" style="background-color: #2d6504; color: white;">
            <i class="bi bi-funnel-fill"></i> Filtrar
        </button>
    </div>
</form>

<div class="table-responsive" style="border-radius: 15px; overflow: hidden; border: 1px solid #eee;">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Fecha / Hora</th>
                <th>Usuario</th>
                <th>Acción</th>
                <th>Módulo</th>
                <th>Descripción</th>
                <th>IP Origen</th>
            </tr>
        </thead>
        <tbody>';

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $html .= '<tr style="cursor:pointer;" class="table-hover-shadow" onclick="verDetalleAuditoria('.$row['id'].')">
            <td><span class="badge bg-secondary">#'.$row['id'].'</span></td>
            <td>'.date('d/m/Y h:i A', strtotime($row['fecha_hora'])).'</td>
            <td class="fw-bold">'.htmlspecialchars($row['usuario_nombre']).'</td>
            <td><span class="badge bg-info text-dark">'.htmlspecialchars($row['accion']).'</span></td>
            <td>'.htmlspecialchars($row['modulo']).'</td>
            <td class="text-truncate" style="max-width: 250px;">'.htmlspecialchars($row['descripcion']).'</td>
            <td><small class="text-muted">'.htmlspecialchars($row['ip_origen']).'</small></td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="7" class="text-center p-4 text-muted"><i class="bi bi-info-circle fs-2 d-block mb-2"></i>No hay registros de auditoría para esta consulta.</td></tr>';
}

$html .= '</tbody></table></div>';

if ($total_paginas > 1) {
    $html .= '<nav class="mt-4"><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $total_paginas; $i++) {
        $active = ($i == $pagina) ? 'active' : '';
        $html .= '<li class="page-item '.$active.'"><a class="page-link shadow-sm" href="#" onclick="event.preventDefault(); cargarAuditoria('.$i.')">'.$i.'</a></li>';
    }
    $html .= '</ul></nav>';
}

echo $html;
?>
