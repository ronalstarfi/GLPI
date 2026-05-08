<?php
session_start();
include(__DIR__ . '/../../config/conexion.php');
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}

$proceso = $_POST['proceso'] ?? '';

if ($proceso == "estatus" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesamiento solo para métodos POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Obtener y validar datos del formulario
        $id = $_POST['user_id'] ?? null;
        $accion = $_POST['accion'] ?? null;
        $motivo = $_POST['motivo'] ?? null;
        if ($accion == 'aprobado') {
            $accion = 1;
        } elseif ($accion == 'inhabilitada') {
            $accion = 3;
        }
        // Validaciones básicas
        if (!$id || !$accion) {
            die("Datos incompletos");
        }

        // Iniciar transacción para operaciones atómicas
        $conexion->begin_transaction();

        try {

            // Actualizar estado en la noticia
            $sql_noticia = "UPDATE login SET id_estatus = ? , motivo_inhabilitacion= ? WHERE id_usuario = ?";
            $stmt_noticia = $conexion->prepare($sql_noticia);
            $stmt_noticia->bind_param("ssi", $accion, $motivo, $id);
            $stmt_noticia->execute();
            $_SESSION['mensajeaprobado'] = "Estatus actualizado correctamente";
            $response['success'] = true;
            // Confirmar transacción
            $conexion->commit();

            $_SESSION['exito'] = "Revisión procesada correctamente";
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Estatus actualizado']);
            exit;
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $conexion->rollback();
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error de base de datos']);
            exit();
        }
    }
} elseif ($proceso == "rol" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cedula = $_POST['cedula'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $fechan = $_POST['fechan'];



    // Prepara la respuesta que se enviará a JavaScript
    $response = [];

    // Actualizar los datos del usuario
    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, cedula = ?, telefono = ?, email = ?, direccion = ?, fecha_nacimiento = ? WHERE id = ?");

    if ($stmt) {
        // tipos: nombre, apellido, cedula, telefono, email, direccion, fecha_nacimiento, id
        $stmt->bind_param("sssssssi", $nombre, $apellido, $cedula, $telefono, $email, $direccion, $fechan, $id);
        if ($stmt->execute()) {
            $_SESSION['mensajeaprobado'] = "Usuario actualizado correctamente";
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = 'Error al ejecutar la consulta: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $response['success'] = false;
        $response['message'] = 'Error al preparar la consulta: ' . $conexion->error;
    }
    // Suponiendo $id_rol viene de $_POST['rol'] o similar
    $id_rol = isset($_POST['rol']) ? intval($_POST['rol']) : 0;

    if ($id_rol <= 0) {
        // manejar caso sin rol o error de input
        echo json_encode(['success' => false, 'message' => 'Seleccione un Rol.']);
        exit;
    }

    // Validar que el rol exista antes de insertar/actualizar
    $chk = $conexion->prepare("SELECT COUNT(*) FROM roles WHERE id_rol = ?");
    $chk->bind_param("i", $id_rol);
    $chk->execute();
    $chk->bind_result($existe);
    $chk->fetch();
    $chk->close();

    if (!$existe) {
        echo json_encode(['success' => false, 'message' => 'El rol seleccionado no existe.']);
        exit;
    }

    // Ahora sí realizar INSERT/UPDATE seguro en usuario_has_rol
    // Ejemplo: asignar rol a usuario
    $id_usuario = intval($_POST['id'] ?? 0);
    if ($id_usuario > 0) {
        // Eliminar asignaciones previas (si corresponde) y agregar nueva
        $del = $conexion->prepare("DELETE FROM usuario_has_rol WHERE id_usuario = ?");
        $del->bind_param("i", $id_usuario);
        $del->execute();
        $del->close();

        $ins = $conexion->prepare("INSERT INTO usuario_has_rol (id_usuario, id_rol) VALUES (?, ?)");
        $ins->bind_param("ii", $id_usuario, $id_rol);
        $ins->execute();
        $ins->close();

        echo json_encode(['success' => true]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'ID de usuario inválido.']);
        exit;
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
} elseif ($proceso == "cambiar-permisos" && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_rol = $_POST['id'] ?? null;
    $permisos = $_POST['roles'] ?? [];

    $response = [];

    if (!$id_rol) {
        $response['success'] = false;
        $response['message'] = 'ID de rol no recibido.';
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }

    // Elimina todos los permisos actuales del rol
    $conexion->query("DELETE FROM roles_has_permission WHERE id_rol = $id_rol");

    // Inserta los nuevos permisos seleccionados
    if (!empty($permisos)) {
        $stmt = $conexion->prepare("INSERT INTO roles_has_permission (id_rol, id_permiso) VALUES (?, ?)");
        foreach ($permisos as $id_permiso) {
            $stmt->bind_param("ii", $id_rol, $id_permiso);
            $stmt->execute();
        }
        $stmt->close();
    }

    $response['success'] = true;
    $response['message'] = 'Permisos actualizados correctamente.';
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
} elseif ($proceso == "estatusrol" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesamiento solo para métodos POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Obtener y validar datos del formulario
        $id = $_POST['rol_id'] ?? null;
        $accion = $_POST['accion'] ?? null;
        if ($accion == 'aprobado') {
            $accion = 1;
        } elseif ($accion == 'inhabilitada') {
            $accion = 3;
        }
        // Validaciones básicas
        if (!$id || !$accion) {
            die("Datos incompletos");
        }

        // Iniciar transacción para operaciones atómicas
        $conexion->begin_transaction();

        try {

            // Actualizar estado en la noticia
            $sql_noticia = "UPDATE roles SET id_estatus = ? WHERE id_rol = ?";
            $stmt_noticia = $conexion->prepare($sql_noticia);
            $stmt_noticia->bind_param("si", $accion, $id);
            $stmt_noticia->execute();
            $_SESSION['mensajeaprobado'] = "Estatus actualizado correctamente";
            $response['success'] = true;
            // Confirmar transacción
            $conexion->commit();

            $_SESSION['exito'] = "Revisión procesada correctamente";
            header("Location: /../fondas/views/RRHH/ver_perfil.php");
            exit;
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $conexion->rollback();
            header("Location: /../fondas/views/RRHH/ver_perfil.php");
            exit();
            exit;
        }
    }
} elseif ($proceso == "crear_rol" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nombrerol = $_POST['nombrerol'] ?? '';
        $descripcionrol = $_POST['descripcionrol'] ?? '';
        $permisos = $_POST['roles'] ?? [];
        if (!$nombrerol || !$descripcionrol) {
            die("Datos incompletos");
        }



        // Actualizar los datos del usuario
        $stmt = $conexion->prepare("INSERT INTO roles (nombre_rol, descripcion) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombrerol, $descripcionrol);

        // Usamos execute() que devuelve true/false para saber si tuvo éxito
        if ($stmt->execute()) {
            $_SESSION['mensajeaprobado'] = "Rol creado correctamente";
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = 'Error al ejecutar la consulta.';
        }
        $id_rol = $conexion->insert_id; // Obtener el ID del rol recién creado
        // Inserta los nuevos permisos seleccionados
        if (!empty($permisos)) {
            $stmt = $conexion->prepare("INSERT INTO roles_has_permission (id_rol, id_permiso) VALUES (?, ?)");
            foreach ($permisos as $id_permiso) {
                $stmt->bind_param("ii", $id_rol, $id_permiso);
                $stmt->execute();
            }
            $stmt->close();
        }
    }
} elseif ($proceso == "contraseña" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $passActual = $_POST['passActual'] ?? '';
    $passNueva = $_POST['passNueva'] ?? '';
    $id = $_POST['id'] ?? null; // usar null por defecto
    $passConfirmar = $_POST['passConfirmar'] ?? '';

    // Preparar respuesta
    $response = ['success' => false, 'message' => ''];

    // 1. Validaciones de datos vacíos
    if (!$passActual || !$passConfirmar || !$passNueva || !$id) {
        $response['message'] = 'Datos incompletos.';
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // 2. Validación de coincidencia de contraseña nueva
    if ($passNueva !== $passConfirmar) {
        $response['message'] = 'Las nuevas contraseñas no coinciden.';
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    try {
        // 3. Obtener el hash actual de la BD
        $sql = "SELECT clave FROM login WHERE id_usuario = ?";
        $stmtactual = $conexion->prepare($sql);
        if (!$stmtactual) {
            $response['message'] = 'Error al preparar la consulta.';
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
        $stmtactual->bind_param("i", $id);
        $stmtactual->execute();
        $resultado = $stmtactual->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();
        } else {
            $response['message'] = 'Usuario no encontrado.';
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }

        $stmtactual->close();

        // 4. Verificar la contraseña actual
        if (!password_verify($passActual, $usuario['clave'])) {
            $response['message'] = 'La contraseña actual es incorrecta.';
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }

        // 5. Si todo está bien, hashear la NUEVA contraseña
        $hash_nuevo = password_hash($passNueva, PASSWORD_DEFAULT);

        // 6. Actualizar la base de datos
        $stmt = $conexion->prepare("UPDATE login SET clave = ? WHERE id_usuario = ?");
        if ($stmt) {
            $stmt->bind_param('si', $hash_nuevo, $id);
            if ($stmt->execute()) {
                $_SESSION['mensajecontraseña'] = "Contraseña actualizada correctamente";
                $response['success'] = true;
                $response['message'] = 'Contraseña actualizada correctamente.';
            } else {
                $response['message'] = 'Error al ejecutar la actualización.';
            }
            $stmt->close();
        } else {
            $response['message'] = 'Error al preparar la actualización en la base de datos.';
        }
    } catch (Exception $e) {
        // Manejar errores de base de datos y enviar JSON
        $response['message'] = "Error en la base de datos: " . $e->getMessage();
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}



// Redirección por defecto si no es POST
header("Location: /../fondas/views/RRHH/ver_perfil.php");
exit;
