<?php

include(__DIR__ . '/../../config/conexion.php');
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
require_once 'config.php';
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
if (!VerificaPermisos("revisar_noticias")) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
// Procesamiento solo para métodos POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener y validar datos del formulario
    $id_noticia = $_POST['id_noticia'] ?? null;
    $accion = $_POST['accion'] ?? null;
    $comentarios = $_POST['comentarios'] ?? null;
    $revisado_por = $_POST['revisado_por'] ?? null;
    if ($accion == 'aprobado') {
        $accion = 1;
    } elseif ($accion == 'rechazado') {
        $accion = 2;
    }
    // Validaciones básicas
    if (!$id_noticia || !$accion) {
        die("Datos incompletos");
    }

    // Validación específica para rechazos
    if ($accion == 2 && empty($comentarios)) {
        $_SESSION['error'] = "Debe agregar comentarios para rechazar";
        header("Location: revisar_noticia.php?id=" . urlencode($id_noticia));
        exit();
    }

    // Verificar si ya existe una revisión para esta noticia
    $sql_check = "SELECT id_revision FROM revisiones_noticias WHERE id_noticia = ? LIMIT 1";
    $stmt_check = $conexion->prepare($sql_check);
    $stmt_check->bind_param("i", $id_noticia);
    $stmt_check->execute();
    $existe_revision = $stmt_check->get_result()->fetch_assoc();

    // Iniciar transacción para operaciones atómicas
    $conexion->begin_transaction();

    try {
        if ($existe_revision) {
            // Actualizar revisión existente
            $sql_revision = "UPDATE revisiones_noticias 
                            SET estado_nuevo = ?, 
                                comentarios = ?, 
                                revisado_por = ?, 
                                fecha_revision = NOW() 
                            WHERE id_noticia = ?";
            $stmt_revision = $conexion->prepare($sql_revision);
            $stmt_revision->bind_param("ssii", $accion, $comentarios, $_SESSION['id'], $id_noticia);
        } else {
            // Insertar nueva revisión
            $sql_revision = "INSERT INTO revisiones_noticias (
                                id_noticia, estado_nuevo, comentarios, revisado_por, fecha_revision
                             ) VALUES (?, ?, ?, ?, NOW())";
            $stmt_revision = $conexion->prepare($sql_revision);
            $stmt_revision->bind_param("issi", $id_noticia, $accion, $comentarios, $_SESSION['id']);
        }

        // Ejecutar la operación de revisión
        $stmt_revision->execute();

        // Actualizar estado en la noticia
        $sql_noticia = "UPDATE noticias SET id_estatus = ? WHERE id_noticias = ?";
        $stmt_noticia = $conexion->prepare($sql_noticia);
        $stmt_noticia->bind_param("si", $accion, $id_noticia);
        $stmt_noticia->execute();
        $_SESSION['mensajerechazado'] = "Noticia rechazada correctamente.";
                $response['success'] = true;
        // Confirmar transacción
        $conexion->commit();

        $_SESSION['exito'] = "Revisión procesada correctamente";
        header("Location: revisar_noticia.php?id=$id_noticia");
        exit;
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        $conexion->rollback();
        header("Location: revisar_noticia.php?id=" . urlencode($id_noticia));
        exit();
        exit;
    }
}

// Redirección por defecto si no es POST
header("Location: revisar_noticia.php");
exit;
