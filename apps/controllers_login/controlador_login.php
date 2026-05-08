<?php
session_start();

include(__DIR__ . '/../controllers_rol/funtciones.php');
$respuesta = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretkey&response=$captcha&remoteip=$ip");
$atributos = json_decode($respuesta, TRUE);

$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";
// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ingresar'])) {

    // Validar CAPTCHA primero
    if (!$atributos['success']) {
        $error = "Por favor, complete el CAPTCHA correctamente.";
    } else {
        // Sanitizar y validar entradas
        $cedula = filter_input(INPUT_POST, 'cedula', FILTER_SANITIZE_STRING);
        $password = $_POST['contraseña'] ?? '';

        // Validar campos requeridos
        if (empty($cedula) || empty($password)) {
            $error = "Por favor, ingrese cédula y contraseña.";
        } else {
            // Consulta preparada para prevenir inyecciones SQL
            $sql = "SELECT U.id, U.nombre, U.apellido, L.clave, L.intentos_fallidos, L.bloqueado_hasta, L.id_estatus
                    FROM usuarios U
                    LEFT JOIN login L ON L.id_usuario = U.id
                    WHERE U.cedula = ?
                    LIMIT 1";

            $stmt = $conexion->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("s", $cedula);
                $stmt->execute();
                $resultado = $stmt->get_result();

                if ($resultado->num_rows === 1) {
                    $datos = $resultado->fetch_assoc();


                    // Verificar si la cuenta está bloqueada temporalmente
                    if ($datos['id_estatus'] !== 1) {
                        $error = "Cuenta inactiva. Contacte al administrador.";
                    } elseif ($datos['bloqueado_hasta'] && strtotime($datos['bloqueado_hasta']) > time()) {
                        $error = "Cuenta bloqueada temporalmente. Intente más tarde.";
                    } else {
                        // Verificar contraseña
                        if (password_verify($password, $datos['clave'])) {
                            // Autenticación exitosa - Restablecer contador de intentos
                            $conexion->query("UPDATE login SET intentos_fallidos = 0, bloqueado_hasta = NULL 
                                            WHERE cedula = '$cedula'");

                            // Configurar sesión segura
                            $_SESSION['id'] = $datos['id'];
                            $_SESSION['nombre'] = $datos['nombre'];
                            $_SESSION['apellido'] = $datos['apellido'];
                            $_SESSION['ultimo_acceso'] = time();
                            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
                            $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
                            
                            // Regenerar ID de sesión para prevenir fixation
                            session_regenerate_id(true);

                            CargarPermisos($_SESSION['id'], $conexion);

                            // Redirección segura
                            header("Location: /../fondas/views/RRHH/gestion-humana.php");
                            exit;
                        } else {
                            // Contraseña incorrecta - Registrar intento fallido
                            $intentos = $datos['intentos_fallidos'] + 1;
                            $update_sql = "UPDATE login SET intentos_fallidos = $intentos";

                            // Bloquear cuenta después de 3 intentos fallidos
                            if ($intentos >= 3) {
                                $bloqueo_hasta = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                                $update_sql .= ", bloqueado_hasta = '$bloqueo_hasta'";
                            }

                            $update_sql .= " WHERE cedula = '$cedula'";
                            $conexion->query($update_sql);

                            $error = "Usuario o contraseña incorrecta. Intente de nuevo.";
                        }
                    }
                } else {
                    // Usuario no encontrado
                    $error = "Usuario o contraseña incorrecta. Intente de nuevo.";
                }
                $stmt->close();
            } else {
                $error = "Error en el sistema. Por favor intente más tarde.";
            }
        }
    }

    // Mostrar error si existe
    if (!empty($error)) {
        echo '<h4>' . htmlspecialchars($error) . '</h4>';
    }
}
