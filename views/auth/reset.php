<?php
session_start();
$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";

$paso = 1;
$error = '';
$usuario_nombre = '';
$usuario_apellido = '';
$usuario_cedula = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include(__DIR__ . '/../../config/conexion.php');

    if (isset($_POST['validar_cedula'])) {
        $cedula = $_POST['cedula'] ?? '';
        if (!empty($cedula)) {
            $stmt = $conexion->prepare("SELECT nombre, apellido FROM usuarios WHERE cedula = ?");
            $stmt->bind_param("s", $cedula);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($resultado->num_rows > 0) {
                $row = $resultado->fetch_assoc();
                $usuario_nombre = $row['nombre'];
                $usuario_apellido = $row['apellido'];
                $usuario_cedula = $cedula;
                $paso = 2; // Avanzamos al paso 2
            } else {
                $error = "La cédula no se encuentra registrada en el sistema.";
            }
            $stmt->close();
        }
    } elseif (isset($_POST['seleccionar_metodo'])) {
        $usuario_nombre = $_POST['nombre_oculto'] ?? '';
        $usuario_apellido = $_POST['apellido_oculto'] ?? '';
        $usuario_cedula = $_POST['cedula_oculta'] ?? '';
        $metodo = $_POST['metodo_recuperacion'] ?? '';
        
        if ($metodo == 'correo') {
            $paso = 3; // Step 3 for email
        } elseif ($metodo == 'sms') {
            $paso = 4; // Step 4 for SMS
        } elseif ($metodo == 'preguntas') {
            $paso = 5; // Step 5 for Security Questions
        } else {
            $error = "Por favor, seleccione un método válido.";
            $paso = 2;
        }
    } elseif (isset($_POST['enviar_correo'])) {
        $usuario_nombre = $_POST['nombre_oculto'] ?? '';
        $usuario_apellido = $_POST['apellido_oculto'] ?? '';
        $usuario_cedula = $_POST['cedula_oculta'] ?? '';
        $paso = 3; // Mantenemos el estado si hay un error
        include(__DIR__ . '/../../apps/controllers_login/restablecer.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - FONDAS</title>
    <!-- Incluimos Bootstrap para usar el selector de nacionalidad y recaptcha de forma prolija, pero mantenemos el diseño solicitado -->
    <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }

        .bg {
            /* Puedes cambiar la imagen de fondo si lo deseas */
            background-color: #e9ecef;
            height: 100%;
            background-position: center;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .box {
            background: rgba(255, 255, 255, 0.95);
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        h3 {
            color: #A70336;
            /* Color FONDAS adaptado al nuevo diseño */
            text-transform: uppercase;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 24px;
        }

        .instrucciones {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.4;
        }

        .instrucciones strong {
            color: #A70336;
        }

        .custom-input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 15px;
        }

        .custom-input:focus {
            outline: none;
            border-color: #A70336;
        }

        .btn-accion {
            background: #A70336;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
            transition: 0.3s;
            font-size: 16px;
        }

        .btn-accion:hover {
            background: #8e022e;
        }

        .btn-outline {
            background: transparent;
            color: #A70336;
            border: 2px solid #A70336;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            transition: 0.3s;
            font-size: 15px;
        }

        .btn-outline:hover {
            background: #f8e6eb;
        }

        .method-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            text-align: left;
            cursor: pointer;
            transition: 0.2s;
        }

        .method-card:hover {
            border-color: #A70336;
            background-color: #fcf4f6;
        }

        .method-card input[type="radio"] {
            margin-right: 10px;
        }

        .method-card label {
            cursor: pointer;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            width: 100%;
            margin: 0;
        }

        .link-volver {
            display: block;
            margin-top: 20px;
            color: #A70336;
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .link-volver:hover {
            color: #6a0122;
        }

        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #f5c6cb;
        }

        .user-info {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="bg">
        <div class="box">
            <!-- Logo institucional FONDAS -->
            <img src="/../fondas/assets/img/logonuevo.png" style="width: 130px; margin-bottom: 20px;">

            <h3>Recuperar Contraseña</h3>

            <?php if (!empty($error)): ?>
                <div class="error-box"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off" class="ingreso">
                <?php if ($paso == 1): ?>
                    <div class="instrucciones">
                        Ingrese su Cédula de Identidad para verificar su cuenta en el sistema.
                    </div>

                    <div class="d-flex gap-2" style="margin: 8px 0;">
                        <select class="custom-input notranslate" translate="no" id="nacionalidad" name="nacionalidad"
                            style="width: 80px; flex-shrink: 0; margin: 0;">
                            <option value="V">V</option>
                            <option value="E">E</option>
                            <option value="J">J</option>
                            <option value="G">G</option>
                        </select>
                        <input type="text" class="custom-input" id="cedula_num" placeholder="Número de Cédula" required
                            autocomplete="off" style="margin: 0; flex-grow: 1;">
                        <input type="hidden" id="cedula" name="cedula">
                    </div>

                    <button name="validar_cedula" type="submit" class="btn-accion">VALIDAR CÉDULA</button>

                <?php elseif ($paso == 2): ?>
                    <div class="instrucciones">
                        Seleccione un método para restablecer su contraseña.
                    </div>

                    <div class="user-info">
                        <div style="font-weight: bold; color: #333; font-size: 16px; margin-bottom: 5px;">
                            <?php echo htmlspecialchars($usuario_nombre . ' ' . $usuario_apellido); ?>
                        </div>
                        <div style="color: #666; font-size: 14px;">
                            C.I: <?php echo htmlspecialchars($usuario_cedula); ?>
                        </div>
                    </div>

                    <input type="hidden" name="cedula_oculta" value="<?php echo htmlspecialchars($usuario_cedula); ?>">
                    <input type="hidden" name="nombre_oculto" value="<?php echo htmlspecialchars($usuario_nombre); ?>">
                    <input type="hidden" name="apellido_oculto" value="<?php echo htmlspecialchars($usuario_apellido); ?>">

                    <div class="method-card">
                        <label>
                            <input type="radio" name="metodo_recuperacion" value="preguntas" required>
                            Responder Preguntas de Seguridad
                        </label>
                    </div>
                    <div class="method-card">
                        <label>
                            <input type="radio" name="metodo_recuperacion" value="correo">
                            Enviar código por Correo Electrónico
                        </label>
                    </div>
                    <div class="method-card">
                        <label>
                            <input type="radio" name="metodo_recuperacion" value="sms">
                            Enviar código por Mensaje de Texto (SMS)
                        </label>
                    </div>

                    <button name="seleccionar_metodo" type="submit" class="btn-accion">CONTINUAR</button>

                <?php elseif ($paso == 3): ?>
                    <div class="instrucciones">
                        Confirme el envío del código a su <strong>correo electrónico</strong> registrado.
                    </div>

                    <input type="hidden" name="cedula_oculta" value="<?php echo htmlspecialchars($usuario_cedula); ?>">
                    <input type="hidden" name="nombre_oculto" value="<?php echo htmlspecialchars($usuario_nombre); ?>">
                    <input type="hidden" name="apellido_oculto" value="<?php echo htmlspecialchars($usuario_apellido); ?>">

                    <input type="email" class="custom-input" id="correo" name="email" placeholder="Correo Electrónico" required>

                    <div class="d-flex justify-content-center mt-3 mb-2">
                        <div class="g-recaptcha" data-sitekey="6LelMV4rAAAAAKhw_81g6I6IboyRCfYhUizqiBw9"
                            style="transform: scale(0.9); transform-origin: center;"></div>
                    </div>

                    <button name="enviar_correo" type="submit" class="btn-accion">ENVIAR VERIFICACIÓN</button>
                    <button type="button" class="btn-outline" onclick="window.history.back()">Cambiar Método</button>

                <?php elseif ($paso == 4): ?>
                    <div class="instrucciones">
                        Confirme el envío del código por <strong>SMS</strong> a su teléfono registrado.
                    </div>

                    <input type="hidden" name="cedula_oculta" value="<?php echo htmlspecialchars($usuario_cedula); ?>">
                    
                    <input type="text" class="custom-input" id="telefono" name="telefono" placeholder="Número de Teléfono" required>

                    <button name="enviar_sms" type="button" class="btn-accion" onclick="alert('Módulo SMS en construcción. Se requiere integrar API (ej: Twilio).')">ENVIAR SMS</button>
                    <button type="button" class="btn-outline" onclick="window.history.back()">Cambiar Método</button>

                <?php elseif ($paso == 5): ?>
                    <div class="instrucciones">
                        Responda sus <strong>Preguntas de Seguridad</strong>.
                    </div>

                    <input type="hidden" name="cedula_oculta" value="<?php echo htmlspecialchars($usuario_cedula); ?>">
                    
                    <div style="text-align: left; margin-bottom: 10px; font-weight: bold; color: #555;">Pregunta 1:</div>
                    <select class="custom-input mb-2" disabled>
                        <option>¿Nombre de tu primera mascota?</option>
                    </select>
                    <input type="text" class="custom-input mb-3" placeholder="Respuesta" required>

                    <div style="text-align: left; margin-bottom: 10px; font-weight: bold; color: #555;">Pregunta 2:</div>
                    <select class="custom-input mb-2" disabled>
                        <option>¿Ciudad donde se conocieron tus padres?</option>
                    </select>
                    <input type="text" class="custom-input" placeholder="Respuesta" required>

                    <button name="verificar_preguntas" type="button" class="btn-accion" onclick="alert('Módulo de Preguntas en construcción. Requiere actualizar la Base de Datos.')">VERIFICAR</button>
                    <button type="button" class="btn-outline" onclick="window.history.back()">Cambiar Método</button>

                <?php endif; ?>
            </form>

            <a href="/../fondas/views/auth/login.php" class="link-volver">← Volver al inicio de sesión</a>
        </div>
    </div>

    <?php if ($paso == 1): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const cedulaNumEl = document.getElementById('cedula_num');
                const nacionalidadEl = document.getElementById('nacionalidad');
                const cedulaHiddenEl = document.getElementById('cedula');
                const form = document.querySelector('.ingreso');

                function actualizarCedula() {
                    const raw = (cedulaNumEl.value || '').trim().replace(/\D/g, '');
                    cedulaNumEl.value = raw;
                    cedulaHiddenEl.value = nacionalidadEl.value + raw;
                }

                cedulaNumEl.addEventListener('input', actualizarCedula);
                nacionalidadEl.addEventListener('change', actualizarCedula);

                form.addEventListener('submit', function () {
                    actualizarCedula();
                });
            });
        </script>
    <?php endif; ?>
</body>

</html>
