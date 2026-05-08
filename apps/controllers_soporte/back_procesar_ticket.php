<?php
session_start();
header('Content-Type: application/json');
if (empty($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

include(__DIR__ . '/../../config/conexion.php');

$id_ticket = isset($_POST['id_ticket']) ? (int)$_POST['id_ticket'] : 0;
$estado = $_POST['estado'] ?? '';
$comentario = $_POST['comentario'] ?? '';
$id_usuario_procesa = $_SESSION['id'];

if ($id_ticket <= 0 || empty($estado)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

// Actualizar el estado del ticket
$sql = "UPDATE supp_tickets SET estado = ?, respuesta_admin = ? WHERE id_ticket = ?";
$stmt = $conexion->prepare($sql);
if ($stmt) {
    $stmt->bind_param("ssi", $estado, $comentario, $id_ticket);
    if ($stmt->execute()) {
        
        // Registrar en auditoría
        $nombre_usuario = "Usuario ID: " . $id_usuario_procesa; // O buscar el nombre en la BD
        $cedula_usuario = "N/A";
        $sql_user = "SELECT nombre, cedula FROM usuarios WHERE id = ?";
        $stmt_user = $conexion->prepare($sql_user);
        if ($stmt_user) {
            $stmt_user->bind_param("i", $id_usuario_procesa);
            $stmt_user->execute();
            $res = $stmt_user->get_result();
            if ($row = $res->fetch_assoc()) {
                $nombre_usuario = $row['nombre'];
                $cedula_usuario = $row['cedula'];
            }
            $stmt_user->close();
        }

        $rol_usuario = 'Desconocido';
        $sql_rol = "SELECT r.nombre_rol FROM roles r JOIN usuario_has_rol ur ON r.id_rol = ur.id_rol WHERE ur.id_usuario = ?";
        $stmt_rol = $conexion->prepare($sql_rol);
        if ($stmt_rol) {
            $stmt_rol->bind_param("i", $id_usuario_procesa);
            $stmt_rol->execute();
            $res_rol = $stmt_rol->get_result();
            if ($row_rol = $res_rol->fetch_assoc()) {
                $rol_usuario = $row_rol['nombre_rol'];
            }
            $stmt_rol->close();
        }

        $ip = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';
        $desc = "Ticket #" . $id_ticket . " procesado a estado: " . $estado;
        $sql_audit = "INSERT INTO auditoria_log (usuario_id, usuario_nombre, cedula_usuario, rol_usuario, accion, modulo, descripcion, ip_origen, user_agent) VALUES (?, ?, ?, ?, 'UPDATE', 'Soporte / Tickets', ?, ?, ?)";
        $stmt_audit = $conexion->prepare($sql_audit);
        if ($stmt_audit) {
            $stmt_audit->bind_param("issssss", $id_usuario_procesa, $nombre_usuario, $cedula_usuario, $rol_usuario, $desc, $ip, $user_agent);
            $stmt_audit->execute();
            $stmt_audit->close();
        }

        echo json_encode(['success' => true, 'message' => 'Ticket actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la BD']);
}
?>
