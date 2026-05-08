<?php
session_start();
include('../../config/conexion.php');

if (empty($_SESSION['id'])) {
    header('location: /../fondas/views/auth/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_usuario = $_SESSION['id'];
    $asunto = trim($_POST['asunto']);
    $departamento = trim($_POST['departamento']);
    $descripcion = trim($_POST['descripcion']);

    if (empty($asunto) || empty($descripcion) || empty($departamento)) {
        $_SESSION['error_ticket'] = "Todos los campos obligatorios deben estar llenos.";
        header('location: /../fondas/views/pages/soporte/ecosistema.php?tab=crear-ticket');
        exit();
    }

    $captura_ruta = NULL;
    if (isset($_FILES['captura']) && $_FILES['captura']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../../assets/img/tickets/';
        
        // Crear el directorio si no existe
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . '_' . basename($_FILES['captura']['name']);
        $target_file = $upload_dir . $file_name;
        
        // Validación básica de imagen (MIME)
        $file_type = mime_content_type($_FILES['captura']['tmp_name']);
        if (strpos($file_type, 'image/') === 0) {
            if (move_uploaded_file($_FILES['captura']['tmp_name'], $target_file)) {
                $captura_ruta = $file_name;
            } else {
                $_SESSION['error_ticket'] = "Hubo un error al subir la captura de pantalla.";
                header('location: /../fondas/views/pages/soporte/ecosistema.php?tab=crear-ticket');
                exit();
            }
        } else {
            $_SESSION['error_ticket'] = "El archivo adjunto no es una imagen válida.";
            header('location: /../fondas/views/pages/soporte/ecosistema.php?tab=crear-ticket');
            exit();
        }
    }

    // Insertar en la base de datos
    // estado default es pendiente, fecha es current_timestamp
    $sql = "INSERT INTO supp_tickets (id_usuario_solicitante, asunto, departamento, descripcion, captura_ruta, estado, fecha_creacion) VALUES (?, ?, ?, ?, ?, 'pendiente', NOW())";
    
    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("issss", $id_usuario, $asunto, $departamento, $descripcion, $captura_ruta);
        
        if ($stmt->execute()) {
            $id_ticket = $stmt->insert_id;
            
            // --- Auto-asignación Inteligente ---
            $res_tec = $conexion->query("SELECT id_usuario, especialidades FROM supp_tecnicos WHERE estado_actual = 'activo'");
            $tecnicos = [];
            while($row_tec = $res_tec->fetch_assoc()) {
                $tecnicos[] = $row_tec;
            }
            if (!empty($tecnicos)) {
                $texto_ticket = strtolower($asunto . " " . $descripcion);
                $asignado = null;
                foreach($tecnicos as $t) {
                    if (!empty($t['especialidades'])) {
                        $esp = explode(',', strtolower($t['especialidades']));
                        foreach($esp as $e) {
                            $e = trim($e);
                            if (!empty($e) && strpos($texto_ticket, $e) !== false) {
                                $asignado = $t['id_usuario'];
                                break 2;
                            }
                        }
                    }
                }
                if (!$asignado) {
                    $asignado = $tecnicos[array_rand($tecnicos)]['id_usuario']; // Asignación aleatoria entre activos si no hay especialidad que coincida
                }
                $conexion->query("UPDATE supp_tickets SET asignado_a = '$asignado', estado = 'en_proceso' WHERE id_ticket = '$id_ticket'");
                $_SESSION['success_ticket'] = "Tu ticket ha sido enviado y asignado automáticamente a un especialista disponible.";
            } else {
                $_SESSION['success_ticket'] = "Tu ticket ha sido enviado correctamente y está en espera de que el personal técnico inicie su jornada.";
            }
            // -----------------------------------

        } else {
            $_SESSION['error_ticket'] = "Ocurrió un error al guardar el ticket. Intenta de nuevo.";
        }
        $stmt->close();
    } else {
        $_SESSION['error_ticket'] = "Error en la consulta de base de datos.";
    }

    header('location: /../fondas/views/pages/soporte/ecosistema.php?tab=mis-tickets');
    exit();
} else {
    header('location: /../fondas/views/pages/soporte/ecosistema.php?tab=crear-ticket');
    exit();
}
?>
