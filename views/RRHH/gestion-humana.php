<?php
session_start();
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
if (empty($_SESSION['id'])) {
  header('location: /../fondas/views/auth/login.php');
  exit();
}
$isLoggedIn = isset($_SESSION['id']);
include(__DIR__ . '/../../config/conexion.php');
// Obtener el nombre del usuario desde la sesión

$sql = "SELECT nombre FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($nombre);
$stmt->fetch();
$stmt->close();
// Obtener el apellido del usuario desde la sesión
$sql = "SELECT apellido FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($apellido);
$stmt->fetch();
$stmt->close();
$isLoggedIn = isset($_SESSION['id']);



?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion Humana</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
</head>

<body class="index">
  <div class="backgroundcintillo">
<img class="cintillo" src="/../fondas/assets/img/cintillo.png" alt="cintillo oficial">
</div>

  <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
  <header>
  

    <button class="abrir-menu" id="abrir"> <i class="bi bi-list"> </i></button>
    <nav class="nav" id="nav">
          <button class="cerrar-menu" id="cerrar"><i class="bi bi-chevron-left"></i></button>
      <ul class="nav nav-underline" id="estorbo">
        <li class="nav-item">
        <a class="nav-link" aria-current="page" href="<?php echo $isLoggedIn ? '/../fondas/views/RRHH/gestion-humana.php' : '/../fondas/public/index.php'; ?>">Inicio</a>
        </li>
        <li class="nav-item dropdown">

          <a class="nav-link dropdown-toggle" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Institución
          </a>
          <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
            <li><a class="dropdown-item" href="/../fondas/views/pages/decreto.php">Decreto</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/quienesomos.php">¿Quiénes somos?</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/mision.php">Misión</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/vision.php">Visión</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/valores-institucionales.php">Valores Institucionales</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/organigrama.php">Estructura Organizativa</a></li>

          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Prensa
          </a>
          <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
            <li><a class="dropdown-item" href="/../fondas/views/news/noticias.php">Noticias</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/news/galeria">Galerias</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/contactanos.php">Contactanos</a></li>
          </ul>
        </li>
                               <?php
        if (empty($_SESSION['id'])){?>
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="/../fondas/views/RRHH/gestion-humana.php">Intranet</a>
        </li>

                        <?php
        }else{?>
                <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Intranet
              </a>
              <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
              <li class="dropdown-submenu position-relative">
                <a class="dropdown-item dropdown-toggle" href="#" id="submenuDropdown">Recursos Humanos</a>
                <ul class="dropdown-menu" aria-labelledby="submenuDropdown" style="display: none; position: absolute; left: 100%; top: 0;">
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariof.php">Formulario Fideicomiso</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariorepo.php">Formulario Reposo</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariov.php">Formulario Plan Vacacional</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariovaca.php">Formulario Vacacional</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/medica.php">Informacion Medicina-General</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/normativas.php">Normativas</a></li>
                </ul>
              </li>
              </ul>
            </li>
                <?php }?>
                              <?php
        if (!empty($_SESSION['id'])): ?>
        <li class="nav-item">
          <a class="nav-link" href="/../fondas/views/pages/manuales.php">Manuales</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="/../fondas/views/pages/soporte/ecosistema.php">Soporte</a>
        </li>

          <li class="nav-item dropdown">
            <a class="nav-link" href="/../fondas/views/pages/manuales.php" id="institucionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
              <li><a class="dropdown-item" href="/../fondas/views/RRHH/ver_perfil.php"><i class="bi bi-file-person-fill"></i> Ver Perfil</a></li>
              <li><a href="/../fondas/apps/controllers_login/controlador_cerrar_sesion.php" class="dropdown-item">
                  <i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
              <hr class="usermenú linea">
              <li><a class="dropdown-item" href="/../fondas/views/pages/soporte/ecosistema.php">Solicitar Soporte</a></li>
              <?php if (VerificaPermisos("ver_tickets")): ?>
              <li><a class="dropdown-item" href="/fondas/views/pages/soporte/ecosistema.php">Registro de Tickets</a></li>
              <?php endif;?>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
      <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
      <script src="/../fondas/assets/js/main.js"></script>
      <script src="/../fondas/assets/js/dropdown-submenu.js"></script>
<script src="/../fondas/assets/js/dropdown-submenu.js"></script>
    </nav>

  </header>

  <div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="8000">
    <div class="carousel-inner">
      <div class="carousel-item opaco active">
        <img src="/../fondas/assets/img/principal2 (1).jpg" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item opaco ">
        <img src="/../fondas/assets/img/principal3 (2).jpg" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item opaco ">
        <img src="/../fondas/assets/img/principal4 (1).jpg" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Siguiente</span>
    </button>
  </div>

  <div class="welcome-banner">
    <h1>Bienvenido <?php echo "$nombre ";
                    echo $apellido ?></h1>
    <p>Juntos construimos un mejor futuro</p>
    <a href="/../fondas/apps/controllers_login/controlador_cerrar_sesion.php" class="btn btn-outline-danger btn-sm cerrar-sesion-btn">
      <i class="bi bi-box-arrow-right"></i> Cerrar sesión
    </a>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script>
      document.querySelector('.cerrar-sesion-btn').addEventListener('click', function(e) {
        if (!confirm('¿Estás seguro que deseas cerrar sesión?')) {
          e.preventDefault();
        }
      });


    </script>
  </div>

  <div class="botones-container">
    <a href="formulariof.php" style="color: #000000;" class="btn1"></a>
    <div class="botones-grid">
      <button class="btn1"  onclick="window.location.href='generar_constancia.php'">
        <img src="/../fondas/assets/img/botn1.png" alt="Icono 1" class="btnimg" />Constancia de Trabajo
      </button>
      <button class="btn2" onclick="window.location.href='recibo_pago.php'" type="submit">
        <img src="/../fondas/assets/img/botn2.png" alt="Icono 2" class="btnimg" />Recibo de Pago
      </button>
      <button onclick="window.location.href='medica.php'" class="btn3">
        <img src="/../fondas/assets/img/botn3.png" alt="Icono 3" class="btnimg" />Informacion Medicina-General </button>
      <button class="btn4" onclick="window.location.href='formulariof.php'">
        <img src="/../fondas/assets/img/botn4.png" alt="Icono 4" class="btnimg" />Formulario Fideicomiso</button>
      <button class="btn5" onclick="window.location.href='formulariov.php'">
        <img src="/../fondas/assets/img/botn5.png" alt="Icono 5" class="btnimg" />Formulario Plan Vacacional</button>
      <button class="btn6" onclick="window.location.href='formulariorepo.php'">
        <img src="/../fondas/assets/img/botn6.png" alt="Icono 6" class="btnimg" />Formulario de Reposo</button>
      <button class="btn7" onclick="window.location.href='formulariovaca.php'">
        <img src="/../fondas/assets/img/boton7.png" alt="Icono 7" class="btnimg" />Formulario de Vacaciones</button>
      <button class="btn8" onclick="window.location.href='normativas.php'">
        <img src="/../fondas/assets/img/botn8.png" alt="Icono 8" class="btnimg" />Normativa Permisos</button>
    </div>
  </div>


  <div class="chavez-banner delay-4" style="margin-top: 20rem;">
    <div class="chavez-img-wrapper">
      <img src="/../fondas/assets/img/chavez.jpg" class="chavez-img" alt="Hugo Chávez">
    </div>
    <div class="chavez-quote">
      <p><em>"El socialismo es amor, es justicia, es igualdad, es paz."</em></p>
      <span>- Hugo Chávez Frías</span>
    </div>
  </div>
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
  <div class="container-footer" style="position: relative; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start;">
    <div style="flex: 1 1 100%; max-width: 100%; display: flex; flex-wrap: wrap; gap: 2rem;">
      <img class="logo-footer" src="/../fondas/assets/img/logofooter.png" alt="logo de la empresa" style="margin-bottom: 1rem; max-width: 150px;">    


<a href="https://maps.app.goo.gl/f2mXNdi6DAScPt2H9" target="_blank" rel="noopener noreferrer" class="map">
      <img src="/../fondas/assets/img/lugarfondas.PNG" alt="Ubicación FONDAS" class="map-img">
      </a>
    </div>

    <div style="flex: 1 1 100%; max-width: 100%; margin-top: 1rem;">
      <div class="footer-row" style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <div class="footer-link">
          <h4>Enlaces</h4>
          <ul>
            <li><a href="<?php echo $isLoggedIn ? '/../fondas/views/RRHH/gestion-humana.php' : '/../fondas/public/index.php'; ?>">Inicio</a></li>
            <li><a href="/../fondas/views/pages/quienesomos.php">¿Quiénes somos?</a></li>
            <li><a href="/../fondas/views/news/noticias.php"> Noticias</a></li>
            <li><a href="/../fondas/views/pages/contactanos.php"> Contáctanos</a></li>
          </ul>
        </div>

        <div class="footer-link">
          <h4>Contacto</h4>
          <ul>
            <li><i class="bi bi-geo-alt-fill"></i> Edificio Fondo para el Desarrollo Agrario Socialista (FONDAS), Av. Fuerzas Armadas, esquina de Salvador de León a Socarrás, Edificio FONDAS-La Hoyada, Caracas, código postal 1010</li>
          </ul>
        </div>
      </div>
    </div>

    <p style="width: 100%; text-align: center; margin-top: 1rem;">Copyright 2025 Fondas RIF G-20008280-1</p>
  </div>
</footer>

  <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
  <script src="/../fondas/assets/js/main.js"></script>
</body>

</html>
