<?php
include(__DIR__ . '/../../config/conexion.php');
$respuesta = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretkey&response=$captcha&remoteip=$ip");
$atributos = json_decode($respuesta, TRUE);

if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}

$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";

// Asumimos que la conexión ($conexion) ya está establecida y es un objeto mysqli.

if (!empty($_POST["registrar"])) {

    // Validar captcha primero
    if (!$atributos['success']) {
        echo "<h4>Por favor, valida el captcha.</h4>";
    } elseif (
        // Validar que todos los campos, incluido el rol, no estén vacíos
        !empty($_POST['correo']) &&
        !empty($_POST['nombre']) &&
        !empty($_POST['apellido']) &&
        !empty($_POST['cedula']) &&
        !empty($_POST['telefono']) &&
        !empty($_POST['contrasena']) &&
        !empty($_POST['rol']) // Asegúrate de que el rol se envíe desde el formulario
    ) {
        // Asignar variables desde POST para más claridad
        $email = $_POST['correo'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $cedula = $_POST['cedula'];
        $telefono = $_POST['telefono'];
        $clave = $_POST['contrasena'];
        $rol_id = $_POST['rol']; 

        // --- Verificación segura de email existente con sentencia preparada ---
        $stmt_check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt_check->bind_param('s', $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            echo "<h4>El email ya está registrado.</h4>";
            $stmt_check->close();
        } else {
            $stmt_check->close();

            // --- Iniciar Transacción ---
            $conexion->begin_transaction();

            try {
                // 1. Insertar en la tabla 'usuarios'
                $stmt_user = $conexion->prepare("INSERT INTO usuarios (nombre, apellido, email, cedula, telefono ) VALUES (?, ?, ?, ?, ?)");
                $stmt_user->bind_param('sssss', $nombre, $apellido, $email, $cedula, $telefono);
                $stmt_user->execute();
                $hash = password_hash($clave, PASSWORD_DEFAULT);
                $nuevo_usuario_id = $conexion->insert_id;
                $stmt_user = $conexion->prepare("INSERT INTO login (cedula, clave, id_usuario) VALUES (?, ?, ?)");
                $stmt_user->bind_param('sss', $cedula, $hash, $nuevo_usuario_id); 
                $stmt_user->execute();


                if ($nuevo_usuario_id == 0) {
                    throw new Exception("No se pudo crear el usuario.");
                }

                // 3. Insertar en la tabla pivote 'usuario_roles'
                $stmt_role = $conexion->prepare("INSERT INTO usuario_has_rol (id_usuario, id_rol) VALUES (?, ?)");
                $stmt_role->bind_param('ii', $nuevo_usuario_id, $rol_id);
                $stmt_role->execute();

                // 4. Si todo fue exitoso, confirmar la transacción
                $conexion->commit();

                // Cerrar sentencias
                $stmt_user->close();
                $stmt_role->close();

                // Redirigir al login
                $_SESSION['mensajearegistro'] = "Usuario creado correctamente";
                header("Location: /fondas/views/RRHH/ver_perfil.php");
                exit;
            } catch (Exception $e) {
                // 5. Si algo falló, revertir todos los cambios
                $conexion->rollback();

                // Puedes registrar el error real para depuración: error_log($e->getMessage());
                die(error_log($e->getMessage()) . 'Error en la base de datos al registrar el usuario. ');
            }
        }
    } else {
        // Si algún campo está vacío
        echo "<h4>Todos los campos son obligatorios.</h4>";
    }
}
