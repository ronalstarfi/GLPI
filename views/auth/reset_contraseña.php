<?php
 if(isset($_GET['email']) && isset($_GET['token'])){
    $email=$_GET['email'];
    $token=$_GET['token'];
 }else{
    header("Location: login.php");
 }
$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingrese su Código - FONDAS</title>
    <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: "Georama", "Inter", sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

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
    </style>
</head>
<body>

    <div class="login-wrapper">
        <img src="/../fondas/assets/img/granjero5.png" class="oficina">
        
        <form class="ingreso" method="post" autocomplete="off">
            <div class="text-center">
                <img src="/../fondas/assets/img/logonuevo.png" class="logo">
                <h2 class="fw-bold mb-4" style="color: #2c3e50;">Verificación</h2>
                <p class="text-muted mb-4">Ingresa el código que hemos enviado a tu correo.</p>
            </div>
            
            <?php
            include(__DIR__ . '/../../config/conexion.php');
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                include(__DIR__ . '/../../apps/controllers_login/verificaciontoken.php');
            }
            ?>

            <div class="form-floating mb-4">
                <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Código de Verificación" required>
                <label for="codigo">Ingrese su código</label>
                
                <input type="hidden" id="email" name="email" value="<?php echo htmlspecialchars($email);?>">
                <input type="hidden" id="token" name="token" value="<?php echo htmlspecialchars($token);?>">
            </div>

            <div class="d-flex justify-content-center mb-4">
                <div class="g-recaptcha" data-sitekey="6LelMV4rAAAAAKhw_81g6I6IboyRCfYhUizqiBw9"></div>
            </div>

            <div class="d-grid gap-3">
                <button name="ingresar" type="submit" class="btn btn-primary-custom btn-lg fw-bold">Restablecer Contraseña</button>
            </div>
        </form>
    </div>

<script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
