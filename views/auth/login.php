<?php
ob_start(); // Prevenir el error "Headers already sent" al incluir el controlador después del HTML

$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";
@$contraseña = $_GET['contraseña'];
@$cedula = $_GET['cedula'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar</title>
    <!-- Incluir Bootstrap 5 nativo de FONDAS -->
    <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
    <!-- Estilo heredado opcional -->
    <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: "Georama", "Inter", sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0;
        }

        /* Desktop Layout Flex */
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4rem;
            width: 100%;
            max-width: 1200px;
            padding: 20px;
        }

        .oficina {
            display: none;
        }
        
        @media (min-width: 992px) {
            .oficina {
                display: block;
                max-width: 500px;
                width: 45%;
                filter: brightness(105%) contrast(90%);
            }
        }

        .ingreso {
            background-color: #ffffff;
            border-radius: 20px;
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin: 0;
        }

        .logo {
            max-width: 140px;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        /* Estilos Personalizados Botones */
        .btn-primary-custom {
            background-color: #A70336;
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(167, 3, 54, 0.2);
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background-color: #8e022e;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(167, 3, 54, 0.3);
        }

        .btn-secondary-custom {
            background-color: #f1f5f9;
            color: #475569;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .btn-secondary-custom:hover {
            background-color: #e2e8f0;
            color: #1e293b;
            transform: translateY(-2px);
        }

        .btn-volver {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #A70336;
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .btn-volver:hover {
            background-color: #820229;
            color: white;
            transform: translateY(-2px);
        }
        
        .recaptcha-wrapper {
            display: flex;
            justify-content: center;
        }

        /* Ajustes menores para compatibilidad de Bootstrap */
        .form-floating > label {
            color: #6c757d;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
    </style>
</head>

<body>

    <a href="/../fondas/public/index.php" class="btn-volver">◀ Volver</a>

    <div class="login-wrapper">
        <img src="/../fondas/assets/img/granjero5.png" class="oficina">
        
        <form id="loginForm" class="ingreso" method="post" autocomplete="off">
            <div class="text-center">
                <img src="/../fondas/assets/img/logonuevo.png" class="logo">
                
                <?php if ($contraseña) : ?>
                    <h5 class="text-success fw-bold mb-3">Contraseña cambiada</h5>
                <?php elseif ($cedula) : ?>
                    <h5 class="text-success fw-bold mb-3">Usuario registrado correctamente</h5>
                <?php endif; ?>
                
                <h2 class="fw-bold mb-4" style="color: #2c3e50;">Inicio de Sesión</h2>
            </div>
            
            <?php
            // Asegurarnos que esto no corrompa el layout si muestra errores
            include(__DIR__ . '/../../config/conexion.php');
            include(__DIR__ . '/../../apps/controllers_login/controlador_login.php');
            ?>

            <div class="mb-3 d-flex gap-2">
                <div class="form-floating" style="width: 100px; flex-shrink: 0;">
                    <select class="form-select notranslate" translate="no" id="nacionalidad" name="nacionalidad">
                        <option value="V">V</option>
                        <option value="E">E</option>
                        <option value="J">J</option>
                        <option value="G">G</option>
                    </select>
                    <label for="nacionalidad">Tipo</label>
                </div>
                
                <div class="form-floating flex-grow-1">
                    <input type="text" class="form-control" id="cedula_num" placeholder="Cédula" autocomplete="off">
                    <label for="cedula_num">Cédula</label>
                    <input type="hidden" id="cedula" name="cedula">
                </div>
            </div>
            <div id="error-cedula" class="invalid-feedback text-center mb-3" style="display: none !important;"></div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Contraseña" autocomplete="new-password">
                <label for="contraseña">Contraseña</label>
            </div>

            <div class="text-center mb-4">
                <a href="reset.php" class="text-decoration-none fw-medium" style="color: #3b82f6;">¿Olvidó su contraseña?</a>
            </div>
            
            <div class="recaptcha-wrapper mb-4">
                <div class="g-recaptcha" data-sitekey="6LelMV4rAAAAAKhw_81g6I6IboyRCfYhUizqiBw9"></div>
            </div>

            <div class="d-grid gap-3">
                <button id="btnenviar" name="ingresar" type="submit" class="btn btn-primary-custom btn-lg fw-bold">Iniciar Sesión</button>
                <a href="/../fondas/views/registrar/registrar.php" class="btn btn-secondary-custom btn-lg fw-bold">Registrarse</a>
            </div>

        </form>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const cedulaNumEl = document.getElementById('cedula_num');
  const nacionalidadEl = document.getElementById('nacionalidad');
  const cedulaHiddenEl = document.getElementById('cedula');
  const errorEl = document.getElementById('error-cedula');
  const form = document.getElementById('loginForm');

  function showError(msg){
    errorEl.textContent = msg;
    errorEl.style.setProperty('display', 'block', 'important');
    cedulaNumEl.classList.add('is-invalid');
  }
  function clearError(){
    errorEl.textContent = '';
    errorEl.style.setProperty('display', 'none', 'important');
    cedulaNumEl.classList.remove('is-invalid');
  }

  function validarCedula(){
    const raw = (cedulaNumEl.value || '').trim().replace(/\D/g, ''); // Solo números
    const letra = nacionalidadEl.value;

    if (!raw) {
      showError('El número de cédula es obligatorio');
      cedulaHiddenEl.value = '';
      return false;
    }

    // Reglas por tipo
    if (letra === 'V' || letra === 'E') {
      if (raw.length < 5 || raw.length > 8) {
        showError('Debe contener entre 5 y 8 dígitos.');
        return false;
      }
    } else if (letra === 'J' || letra === 'G') {
      if (raw.length < 8 || raw.length > 9) {
        showError('Debe contener 8 o 9 dígitos.');
        return false;
      }
    }

    // Formatear entrada
    cedulaNumEl.value = raw;
    cedulaHiddenEl.value = letra + raw;
    clearError();
    return true;
  }

  // Validación en tiempo real
  cedulaNumEl.addEventListener('input', validarCedula);
  cedulaNumEl.addEventListener('blur', validarCedula);
  nacionalidadEl.addEventListener('change', validarCedula);

  // Evitar envío si inválido
  form.addEventListener('submit', function(e) {
    if (!validarCedula()) {
      e.preventDefault();
      cedulaNumEl.focus();
    }
  });
});
</script>

</body>
</html>
