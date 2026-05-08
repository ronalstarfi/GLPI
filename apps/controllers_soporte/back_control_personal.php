<?php
session_start();
date_default_timezone_set('America/Caracas');
if (empty($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}
require __DIR__ . '/../../config/conexion.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id_usuario = $_SESSION['id'];

if ($action == 'marcar_asistencia') {
    $tipo = $_POST['tipo'] ?? ''; // 'llegada' o 'salida'
    $id_tecnico_post = $_POST['id_tecnico'] ?? 0;
    
    if (!$id_tecnico_post) {
        echo json_encode(['success' => false, 'message' => 'Técnico no especificado.']);
        exit();
    }
    
    $id_usuario = $conexion->real_escape_string($id_tecnico_post);
    $fecha = date('Y-m-d');
    $hora = date('H:i:s');

    // Verificar si el usuario está en supp_tecnicos
    $check_tecnico = $conexion->query("SELECT * FROM supp_tecnicos WHERE id_usuario = '$id_usuario'");
    if ($check_tecnico->num_rows == 0) {
        // Agregarlo como técnico sin especialidades si no existe
        $conexion->query("INSERT INTO supp_tecnicos (id_usuario, especialidades) VALUES ('$id_usuario', '')");
    }

    // Buscar si ya tiene asistencia hoy
    $check_asistencia = $conexion->query("SELECT * FROM supp_asistencia WHERE id_usuario = '$id_usuario' AND fecha = '$fecha'");
    
    if ($tipo == 'llegada') {
        if ($check_asistencia->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Ya has marcado tu llegada hoy.']);
            exit();
        }
        $conexion->query("INSERT INTO supp_asistencia (id_usuario, fecha, hora_llegada) VALUES ('$id_usuario', '$fecha', '$hora')");
        $conexion->query("UPDATE supp_tecnicos SET estado_actual = 'activo' WHERE id_usuario = '$id_usuario'");
        
        // Auto-asignación de tickets huérfanos al llegar
        $check_tecnico = $conexion->query("SELECT especialidades FROM supp_tecnicos WHERE id_usuario = '$id_usuario'");
        $especialidades = strtolower($check_tecnico->fetch_assoc()['especialidades']);
        $esp_arr = array_filter(array_map('trim', explode(',', $especialidades)));

        $huerfanos = $conexion->query("SELECT id_ticket, asunto, descripcion FROM supp_tickets WHERE asignado_a IS NULL AND estado = 'pendiente'");
        $asignados_count = 0;
        while ($t = $huerfanos->fetch_assoc()) {
            $texto_ticket = strtolower($t['asunto'] . " " . $t['descripcion']);
            $match = false;
            foreach ($esp_arr as $e) {
                if (strpos($texto_ticket, $e) !== false) {
                    $match = true;
                    break;
                }
            }
            if ($match || empty($esp_arr)) {
                $conexion->query("UPDATE supp_tickets SET asignado_a = '$id_usuario', estado = 'en_proceso' WHERE id_ticket = '".$t['id_ticket']."'");
                $asignados_count++;
            }
        }
        
        $msg = 'Llegada registrada exitosamente a las ' . date('h:i A') . '.';
        if ($asignados_count > 0) $msg .= " Se te han asignado automáticamente $asignados_count tickets pendientes.";
        
        echo json_encode(['success' => true, 'message' => $msg]);
    } else if ($tipo == 'salida') {
        if ($check_asistencia->num_rows == 0) {
            echo json_encode(['success' => false, 'message' => 'No puedes marcar salida sin haber marcado llegada.']);
            exit();
        }
        
        $asistencia_data = $check_asistencia->fetch_assoc();
        if (!empty($asistencia_data['hora_salida'])) {
            echo json_encode(['success' => false, 'message' => 'Ya has marcado la salida para este técnico hoy.']);
            exit();
        }

        $conexion->query("UPDATE supp_asistencia SET hora_salida = '$hora' WHERE id_usuario = '$id_usuario' AND fecha = '$fecha'");
        $conexion->query("UPDATE supp_tecnicos SET estado_actual = 'ausente' WHERE id_usuario = '$id_usuario'");
        echo json_encode(['success' => true, 'message' => 'Salida registrada exitosamente a las ' . date('h:i A')]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Acción inválida.']);
    }
    exit();
}

if ($action == 'listar_tecnicos') {
    $sql = "SELECT u.id, u.nombre, u.apellido, u.cedula, u.direccion as departamento, t.estado_actual, a.hora_llegada, a.hora_salida 
            FROM usuarios u 
            LEFT JOIN supp_tecnicos t ON u.id = t.id_usuario 
            LEFT JOIN usuario_has_rol ur ON u.id = ur.id_usuario 
            LEFT JOIN roles r ON ur.id_rol = r.id_rol
            LEFT JOIN (
                SELECT id_usuario, hora_llegada, hora_salida 
                FROM supp_asistencia 
                WHERE fecha = CURDATE()
            ) a ON u.id = a.id_usuario
            WHERE LOWER(r.nombre_rol) LIKE '%tecnico%' 
               OR LOWER(r.nombre_rol) LIKE '%soporte%' 
               OR t.id_tecnico IS NOT NULL
            GROUP BY u.id";
    
    $res = $conexion->query($sql);
    $html = '<div class="row g-4">';
    
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $estado_badge = ($row['estado_actual'] == 'activo') ? '<span class="badge bg-success shadow-sm px-3 py-2">Activo</span>' : '<span class="badge bg-danger shadow-sm px-3 py-2">Ausente</span>';
            $departamento = $row['departamento'] ? htmlspecialchars($row['departamento']) : 'No especificado';
            $cedula = $row['cedula'] ? htmlspecialchars($row['cedula']) : 'No especificada';
            $llegada = $row['hora_llegada'] ? date('h:i A', strtotime($row['hora_llegada'])) : '-';
            $salida = $row['hora_salida'] ? date('h:i A', strtotime($row['hora_salida'])) : '-';
            
            $html .= '<div class="col-md-6 col-lg-3">';
            $html .= '  <div class="card h-100 shadow-sm border-0 hover-card" style="border-radius: 20px; transition: transform 0.2s; background: #f8f9fa; cursor: pointer;" onclick="abrirModalAsistenciaTecnico('.$row['id'].', \''.addslashes(htmlspecialchars($row['nombre'] . ' ' . $row['apellido'])).'\', \''.$llegada.'\', \''.$salida.'\')">';
            $html .= '    <div class="card-body text-center p-4">';
            $html .= '       <div class="mb-3">';
            $html .= '           <i class="bi bi-person-bounding-box" style="font-size: 3.5rem; color: #123b01;"></i>';
            $html .= '       </div>';
            $html .= '       <h5 class="fw-bold mb-1" style="color: #313131;">' . htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) . '</h5>';
            $html .= '       <div class="text-muted small mb-3">C.I: ' . $cedula . '<br>Dpto: ' . $departamento . '</div>';
            $html .= '       <div class="mb-0 mt-2">' . $estado_badge . '</div>';
            $html .= '    </div>';
            $html .= '  </div>';
            $html .= '</div>';
        }
    } else {
        $html .= '<div class="col-12"><div class="alert alert-warning text-center fw-bold shadow-sm" style="border-radius: 15px;"><i class="bi bi-exclamation-triangle-fill"></i> No se ha registrado personal técnico en el sistema.</div></div>';
    }
    
    $html .= '</div>';
    echo $html;
    exit();
}

if ($action == 'guardar_especialidad') {
    $id_tecnico = $_POST['id_tecnico'] ?? 0;
    $especialidad = $conexion->real_escape_string($_POST['especialidad'] ?? '');
    
    $check = $conexion->query("SELECT * FROM supp_tecnicos WHERE id_usuario = '$id_tecnico'");
    if ($check->num_rows > 0) {
        $conexion->query("UPDATE supp_tecnicos SET especialidades = '$especialidad' WHERE id_usuario = '$id_tecnico'");
    } else {
        $conexion->query("INSERT INTO supp_tecnicos (id_usuario, especialidades) VALUES ('$id_tecnico', '$especialidad')");
    }
    
    echo json_encode(['success' => true, 'message' => 'Especialidades actualizadas.']);
    exit();
}
?>
