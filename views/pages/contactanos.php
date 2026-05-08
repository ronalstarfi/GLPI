<?php
session_start();
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
$isLoggedIn = isset($_SESSION['id']);

include(__DIR__ . '/../../config/conexion.php');

if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}
function isEmailValid($email)
{
  // Validar formato de correo
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    return false;
  }
  // Verificar que el dominio tenga registros MX
  list(, $domain) = explode('@', $email);
  if (!checkdnsrr($domain, 'MX')) {
    return false;
  }
  return true;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $conexion->real_escape_string($_POST['email']);
  $direccion = $conexion->real_escape_string($_POST['direccion']);
  $mensaje = $conexion->real_escape_string($_POST['mensaje']);

  if (!isEmailValid($email)) {
    $_SESSION['mensaje'] = "El correo electrónico no es válido o no existe.";
    header('Location: contactanos.php');
    exit();
  }

  $sql = "INSERT INTO mensajes_contacto (email, direccion, mensaje) VALUES ('$email', '$direccion', '$mensaje')";

  if ($conexion->query($sql) === TRUE) {
    $_SESSION['mensaje'] = "Mensaje enviado correctamente";
    header('Location: contactanos.php');
    exit();
  } else {
    echo "Error: " . $conexion->error;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>contactanos</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">

  <!-- Poppins Google Fonts y FontAwesome -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" />
  <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
  <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
  <style>
    .campo {
      background-image: url(/../fondas/assets/img/campomini.png);
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      height: 100%;
    }

    .contactanos-container {
      width: 900px;
      max-width: 98vw;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(44, 62, 80, 0.12);
      display: flex;
      overflow: hidden;
      animation: fadeInUp 1.2s cubic-bezier(.39, .575, .565, 1) both;
      margin: 3rem auto;
      min-height: 400px;
    }

    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(60px) scale(0.96);
      }

      100% {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .contact-image {
      width: 50%;
      background: linear-gradient(135deg, #579003 60%, #569002 100%);
      display: flex;
      flex-direction: column;
      /* Apilar verticalmente */
      align-items: center;
      /* Centrar horizontalmente */
      justify-content: center;
      /* Centrar verticalmente */
      position: relative;
      padding: 2rem 1.5rem;
      box-sizing: border-box;
      text-align: center;
      /* Centrar texto */
    }

    .contact-title {
      font-family: 'Georama', sans-serif !important;
      font-size: 2.5rem;
      font-weight: 700;
      color: rgb(255, 255, 255);
      user-select: none;
      text-shadow: 0 2px 8px rgba(19, 58, 1, 0.6);
      margin: 0;
      line-height: 1.1;
      padding: 0 1rem;
    }

    .contact-subtitle {
      font-family: 'Georama', sans-serif !important;
      font-size: 1.2rem;
      font-weight: 400;
      color: rgb(255, 255, 255);
      margin-top: 5rem;
      max-width: 90%;
      user-select: none;
      text-shadow: 0 1px 4px rgba(19, 58, 1, 0.5);
      line-height: 1.3;
      text-align: justify;
    }

    .mensaje {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .contact-form-section {
      width: 50%;
      padding: 2.5rem 2rem;
      background: #f9fcef;
      display: flex;
      flex-direction: column;
      /* Vertical stacking */
      align-items: center;
    }

    .contact-form {
      width: 100%;
      max-width: 340px;
      position: relative;
      z-index: 1;
    }

    .contact-form .title {
      color: #133a01;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      letter-spacing: 1px;
      text-align: left;
    }

    .input-container {
      position: relative;
      margin-bottom: 1.5rem;
    }

    .input-container label {
      position: absolute;
      top: 50%;
      left: 20px;
      transform: translateY(-50%);
      background: #fff;
      padding: 0 6px;
      color: #569002;
      font-size: 1rem;
      pointer-events: none;
      transition: 0.2s;
    }

    .input:focus+label,
    .input:not(:placeholder-shown)+label {
      top: -10px;
      left: 15px;
      font-size: 0.85rem;
      color: #a2bf05;
      background: #fff;
    }

    .input {
      width: 100%;
      padding: 1rem 1.2rem;
      border: 2px solid #2c6504;
      border-radius: 30px;
      background: none;
      color: #133a01;
      font-size: 1rem;
      transition: border-color 0.3s;
      outline: none;
    }

    .input:focus {
      border-color: #77a801;
    }

    .contact-form button {
      width: 100%;
      padding: 0.9rem;
      border: none;
      border-radius: 30px;
      background: linear-gradient(90deg, #a2bf05 70%, #77a801 100%);
      color: #133a01;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(44, 62, 80, 0.12);
      transition: background 0.3s, box-shadow 0.3s;
    }

    .contact-form button:hover {
      background: linear-gradient(90deg, #569002 60%, #3e7e03 100%);
      box-shadow: 0 6px 24px rgba(44, 62, 80, 0.24);
    }

    /* Animación decorativa */
    .bubble {
      position: absolute;
      border-radius: 50%;
      opacity: 0.18;
      animation: float 6s infinite alternate ease-in-out;
    }

    .bubble.b1 {
      width: 80px;
      height: 80px;
      left: 30px;
      top: 40px;
      background: #a2bf05;
      animation-delay: 0s;
    }

    .bubble.b2 {
      width: 40px;
      height: 40px;
      right: 40px;
      bottom: 40px;
      background: #a2bf05;
      animation-delay: 2s;
    }

    .bubble.b3 {
      width: 60px;
      height: 60px;
      right: 60px;
      top: 80px;
      background: #a2bf05;
      animation-delay: 1s;
    }

    @keyframes float {
      from {
        transform: translateY(0);
      }

      to {
        transform: translateY(-30px);
      }
    }

    @media (max-width: 700px) {
      .contactanos-container {
        flex-direction: column;
        width: 98vw;
      }

      .contact-image,
      .contact-form-section {
        width: 100%;
        min-height: 200px;
      }

      .contact-form-section {
        padding: 2rem 1rem;
      }
    }

    .btn-ver-mensajes {
      background-color: #579003 !important;
      color: #2c2707 !important;
      border: none !important;
    }

    .btn-ver-mensajes:hover {
      background-color: #579003 !important;
      color: #2c2707 !important;
    }
  </style>
</head>

<body class="campo index contactanos-bg">

  <div class="backgroundcintillo">
    <img class="cintillo" src="/../fondas/assets/img/cintillo.png" alt="cintillo oficial">
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <header>


    <button class="abrir-menu" id="abrir"> <i class="bi bi-list"> </i></button>
    <nav class="nav" id="nav">
      <button class="cerrar-menu" id="cerrar"><i class="bi bi-chevron-left"></i></button>
      <ul class="nav nav-underline" id="estorbo">
        <li class="nav-item">
          <a class="nav-link" aria-current="page"
            href="<?php echo $isLoggedIn ? '/../fondas/views/RRHH/gestion-humana.php' : '/../fondas/public/index.php'; ?>">Inicio</a>
        </li>
        <li class="nav-item dropdown">

          <a class="nav-link dropdown-toggle" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Institución
          </a>
          <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
            <li><a class="dropdown-item" href="/../fondas/views/pages/decreto.php">Decreto</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/quienesomos.php">¿Quiénes somos?</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/mision.php">Misión</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/vision.php">Visión</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/valores-institucionales.php">Valores
                Institucionales</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/organigrama.php">Estructura Organizativa</a></li>

          </ul>
        </li>
        <?php
        if (empty($_SESSION['id'])) { ?>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/news/noticias.php">Noticias</a></li>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/news/galeria">Galerias</a></li>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/pages/contactanos.php">Contactanos</a></li>

          <?php
        } else { ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Prensa
            </a>
            <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
              <li><a class="dropdown-item" href="/../fondas/views/news/noticias.php">Noticias</a></li>
              <li><a class="dropdown-item" href="/../fondas/views/news/galeria">Galerias</a></li>
              <li><a class="dropdown-item" href="/../fondas/views/pages/contactanos.php">Contactanos</a></li>
            </ul>
          </li>

          </li>
        <?php } ?>
        <?php
        if (empty($_SESSION['id'])) { ?>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="/../fondas/views/RRHH/gestion-humana.php">Intranet</a>
          </li>

          <?php
        } else { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Intranet
            </a>
            <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
              <li class="dropdown-submenu position-relative">
                <a class="dropdown-item dropdown-toggle" href="#" id="submenuDropdown">Recursos Humanos</a>
                <ul class="dropdown-menu" aria-labelledby="submenuDropdown"
                  style="display: none; position: absolute; left: 100%; top: 0;">
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariof.php">Formulario Fideicomiso</a>
                  </li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariorepo.php">Formulario Reposo</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariov.php">Formulario Plan Vacacional</a>
                  </li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariovaca.php">Formulario Vacacional</a>
                  </li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/medica.php">Información Medicina-General</a>
                  </li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/normativas.php">Normativas</a></li>
                </ul>
              </li>
            </ul>
          </li>
        <?php } ?>
        <?php
        if (!empty($_SESSION['id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="/../fondas/views/pages/manuales.php">Manuales</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page"
              onclick="window.location.href='/fondas/views/pages/soporte/ecosistema.php'">Soporte</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link" href="/../fondas/views/pages/manuales.php" id="institucionDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="bi bi-person-circle"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
              <li><a class="dropdown-item" href="/../fondas/views/RRHH/ver_perfil.php"><i
                    class="bi bi-file-person-fill"></i> Ver Perfil</a></li>
              <li><a href="/../fondas/apps/controllers_login/controlador_cerrar_sesion.php" class="dropdown-item">
                  <i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
              <hr class="usermenú linea">
              <li><a class="dropdown-item" href="/fondas/views/pages/soporte/ecosistema.php">Solicitar Soporte</a></li>
              <?php if (VerificaPermisos("ver_tickets")): ?>
                <li><a class="dropdown-item" href="/fondas/views/pages/soporte/ecosistema.php">Registro de Tickets</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
      <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
      <script src="/../fondas/assets/js/main.js"></script>
      <script src="/../fondas/assets/js/dropdown-submenu.js"></script>
    </nav>

  </header>
  <main>
    <div class="container contactanos-container">

      <div class="contact-image">
        <h1 class="contact-title"><strong>CONTÁCTANOS</strong></h1>
        <p class="contact-subtitle"><strong>
            <li><i class="bi bi-geo-alt-fill"></i><strong> SEDE CENTRAL:</strong> La Hoyada, Av. Fuerzas Armadas,
              esquina de Salvador de León a Socarrás, Edificio FONDAS, Caracas,
              Rif.G-20008280-1. <br>Código postal 1010</li>
          </strong></p>
        <span class="bubble b1"></span>
        <span class="bubble b2"></span>
        <span class="bubble b3"></span>
      </div>

      <div class="contact-form-section">
        <!--- Boton de ver mensajes -->
        <?php if (VerificaPermisos("ver_mensaje_contactanos")): ?>
          <div class="mb-3 text-end">
            <a href="/../fondas/views/pages/ver-mensajes.php" class="btn btn-sm btn-ver-mensajes"
              style="font-size: 0.9rem;">
              Ver mensajes
            </a>
          </div>
        <?php endif; ?>

        <form class="contact-form" action="/../fondas/public/views/pages/contactanos.php" autocomplete="off"
          method="post">
          <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="mensaje"><?= $_SESSION['mensaje'] ?></div>
            <?php unset($_SESSION['mensaje']); ?>
          <?php endif; ?>
          <h3 class="title"></h3>
          <div class="input-container">
            <input type="email" name="email" class="input" required placeholder=" " id="email" />
            <label for="email">Correo</label>
          </div>
          <div class="input-container">
            <input type="text" name="direccion" class="input" required placeholder=" " id="direccion" />
            <label for="direccion">Dirección</label>
          </div>
          <div class="input-container">
            <textarea name="mensaje" class="input" required placeholder=" " id="mensaje" rows="3"
              style="resize:none"></textarea>
            <label for="mensaje">Mensaje</label>
          </div>
          <button type="submit">
            <i class="fas fa-paper-plane"></i> Enviar
          </button>
        </form>
      </div>
    </div>
  </main>
  <div class="social-icons">

    <a href="https://www.facebook.com/FondasVe/?locale=es_LA" class="social-icon">
      <img src="/../fondas/assets/img/facebook.png" alt="Facebook" class="red-social">
    </a>
    <a href="https://www.instagram.com/fondasve/" class="social-icon">
      <img src="/../fondas/assets/img/instagram.png" alt="Instagram" class="red-social">
    </a>
    <a href="https://www.youtube.com/@fondasvenezuela8661" class="social-icon">
      <img src="/../fondas/assets/img/youtube.png" alt="YouTube" class="red-social">
    </a>
    <a href="https://www.tiktok.com/@fondasve" class="social-icon">
      <img src="/../fondas/assets/img/tik_tok.png" alt="TikTok" class="red-social">
    </a>
    <a href="https://www.threads.com/@fondasve" class="social-icon">
      <img src="/../fondas/assets/img/threads.png" alt="Threads" class="red-social">
    </a>
  </div>
  <br>


  <footer class="footer">
    <div class="container-footer"
      style="position: relative; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start;">
      <div style="flex: 1 1 100%; max-width: 100%; display: flex; flex-wrap: wrap; gap: 2rem;">
        <img class="logo-footer" src="/../fondas/assets/img/logofooter.png" alt="logo de la empresa"
          style="margin-bottom: 1rem; max-width: 150px;">
        <a href="https://maps.app.goo.gl/f2mXNdi6DAScPt2H9" target="_blank" rel="noopener noreferrer" class="map">
          <img src="/../fondas/assets/img/lugarfondas.PNG" alt="Ubicación FONDAS" class="map-img">
        </a>
      </div>

      <div style="flex: 1 1 100%; max-width: 100%; margin-top: 1rem;">
        <div class="footer-row" style="display: flex; gap: 2rem; flex-wrap: wrap;">
          <div class="footer-link">
            <h4>Enlaces</h4>
            <ul>
              <li><a
                  href="<?php echo $isLoggedIn ? '/../fondas/views/RRHH/gestion-humana.php' : '/../fondas/public/index.php'; ?>">Inicio</a>
              </li>
              <li><a href="/../fondas/views/pages/quienesomos.php">¿Quiénes somos?</a></li>
              <li><a href="/../fondas/views/news/noticias.php"> Noticias</a></li>
              <li><a href="/../fondas/views/pages/contactanos.php"> Contáctanos</a></li>
            </ul>
          </div>

          <div class="footer-link">
            <h4>Contacto</h4>
            <ul>
              <li><i class="bi bi-geo-alt-fill"></i> Edificio Fondo para el Desarrollo Agrario Socialista (FONDAS), Av.
                Fuerzas Armadas, esquina de Salvador de León a Socarrás, Edificio FONDAS-La Hoyada, Caracas, código
                postal 1010</li>
            </ul>
          </div>
        </div>
      </div>

      <p style="width: 100%; text-align: center; margin-top: 1rem;">Copyright 2025 Fondas RIF G-20008280-1</p>
    </div>
  </footer>




  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

</body>

</html>
