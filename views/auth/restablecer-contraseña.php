<?php
session_start();
$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";
$email = $_GET['email'] ?? '';

if (!isset($_SESSION['reset_data']) || time() > $_SESSION['reset_data']['expiracion']) {
    // Destruir la sesión de reset por seguridad
    unset($_SESSION['reset_data']);
    header('Location: login.php?error=acceso_no_autorizado');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña - FONDAS</title>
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

        .error-container {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="bg">
        <div class="box">
            <!-- Logo institucional FONDAS -->
            <img src="/../fondas/assets/img/logonuevo.png" style="width: 130px; margin-bottom: 20px;">

            <h3>Nueva Contraseña</h3>

            <div class="instrucciones">
                Por favor, ingrese su nueva contraseña y confírmela.
            </div>

            <div class="error-container">
                <?php
                include(__DIR__ . '/../../config/conexion.php');
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    include(__DIR__ .'/../../apps/controllers_login/cambiar-contraseña.php');
                }
                ?>
            </div>

            <form method="post" autocomplete="off">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email);?>">

                <input type="password" class="custom-input" name="p1" placeholder="Nueva Contraseña" required>
                <input type="password" class="custom-input" name="p2" placeholder="Confirmar Contraseña" required>

                <div class="d-flex justify-content-center mt-3 mb-2">
                    <div class="g-recaptcha" data-sitekey="6LelMV4rAAAAAKhw_81g6I6IboyRCfYhUizqiBw9" style="transform: scale(0.9); transform-origin: center;"></div>
                </div>

                <button name="ingresar" type="submit" class="btn-accion">GUARDAR CONTRASEÑA</button>
            </form>
        </div>
    </div>
</body>
</html>
