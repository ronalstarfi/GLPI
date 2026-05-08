<?php
session_start();
$isLoggedIn = isset($_SESSION['id']);
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manuales del Sistema</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
  <style>
    .manual-card {
      transition: transform 0.3s;
      border-radius: 15px;
      border: 1px solid #ddd;
    }
    .manual-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .manual-icon {
      font-size: 3rem;
      color: #123b01;
    }
  </style>
</head>
<body class="indexp">
  <div class="backgroundcintillo">
    <img class="cintillo" src="/../fondas/assets/img/cintillo.png" alt="cintillo oficial">
  </div>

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
        <?php if (empty($_SESSION['id'])) { ?>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/news/noticias.php">Noticias</a></li>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/news/galeria">Galerías</a></li>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/pages/contactanos.php">Contáctanos</a></li>
        <?php } else { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="prensaDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Prensa
            </a>
            <ul class="dropdown-menu" aria-labelledby="prensaDropdown">
              <li><a class="dropdown-item" href="/../fondas/views/news/noticias.php">Noticias</a></li>
              <li><a class="dropdown-item" href="/../fondas/views/news/galeria">Galerías</a></li>
              <li><a class="dropdown-item" href="/../fondas/views/pages/contactanos.php">Contáctanos</a></li>
            </ul>
          </li>
        <?php } ?>
        <?php if (empty($_SESSION['id'])){?>
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="/../fondas/views/RRHH/gestion-humana.php">Intranet</a>
        </li>
        <?php }else{?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="intranetDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Intranet
              </a>
              <ul class="dropdown-menu" aria-labelledby="intranetDropdown">
              <li class="dropdown-submenu position-relative">
                <a class="dropdown-item dropdown-toggle" href="#" id="submenuDropdown">Recursos Humanos</a>
                <ul class="dropdown-menu" aria-labelledby="submenuDropdown" style="display: none; position: absolute; left: 100%; top: 0;">
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariof.php">Formulario Fideicomiso</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariorepo.php">Formulario Reposo</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariov.php">Formulario Plan Vacacional</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/formulariovaca.php">Formulario Vacacional</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/medica.php">Información Médicina-General</a></li>
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/normativas.php">Normativas</a></li>
                </ul>
              </li>
              </ul>
            </li>
        <?php }?>
        <?php if (!empty($_SESSION['id'])): ?>
        <li class="nav-item">
          <a class="nav-link fw-bold active" href="/../fondas/views/pages/manuales.php">Manuales</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" aria-current="page" onclick="window.location.href='/fondas/views/pages/soporte/ecosistema.php'">Soporte</a>
        </li>
          <li class="nav-item dropdown">
            <a class="nav-link" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="/../fondas/views/RRHH/ver_perfil.php"><i class="bi bi-file-person-fill"></i> Ver Perfil</a></li>
              <li><a href="/../fondas/apps/controllers_login/controlador_cerrar_sesion.php" class="dropdown-item">
                  <i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
              <hr class="usermenú linea">
              <li><a class="dropdown-item" href="/fondas/views/pages/soporte/ecosistema.php">Solicitar Soporte</a></li>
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
    </nav>
  </header>

  <main class="container my-5 py-4">
    <div class="text-center mb-5">
      <h1 style="color: #123b01; font-weight: 800;">Manuales del Sistema FONDAS</h1>
      <p class="lead text-muted">Descarga y consulta todos los manuales y documentaciones de nuestros módulos institucionales.</p>
    </div>

    <div class="row g-4">
      
      <!-- Manual de Usuario -->
      <div class="col-md-4">
        <div class="card h-100 text-center manual-card p-4">
          <div class="card-body">
            <i class="bi bi-book manual-icon mb-3"></i>
            <h4 class="card-title fw-bold" style="color: #123b01;">Manual de Usuario FONDAS</h4>
            <p class="card-text text-muted small">Guía completa para el uso de la intranet, gestión de perfil, y módulos institucionales.</p>
            <a href="#" class="btn btn-outline-success mt-3 rounded-pill w-100" onclick="alert('El manual se encuentra en actualización, estará disponible pronto.'); return false;">
              <i class="bi bi-cloud-arrow-down-fill"></i> Descargar PDF
            </a>
          </div>
        </div>
      </div>

      <!-- Normativas RRHH -->
      <div class="col-md-4">
        <div class="card h-100 text-center manual-card p-4">
          <div class="card-body">
            <i class="bi bi-file-earmark-medical manual-icon mb-3"></i>
            <h4 class="card-title fw-bold" style="color: #123b01;">Normativas de RRHH</h4>
            <p class="card-text text-muted small">Instrucciones y normativas a seguir para el otorgamiento de permisos, reposos y vacaciones.</p>
            <a href="/../fondas/assets/documents/NORMATIVAS-A-SEGUIR-PARA-OTORGAMIENTO-DE-PERMISOS.pdf" target="_blank" class="btn text-white mt-3 rounded-pill w-100" style="background-color: #2d6504;">
              <i class="bi bi-cloud-arrow-down-fill"></i> Descargar PDF
            </a>
          </div>
        </div>
      </div>

      <!-- Manual de Soporte Técnico -->
      <div class="col-md-4">
        <div class="card h-100 text-center manual-card p-4">
          <div class="card-body">
            <i class="bi bi-pc-display manual-icon mb-3"></i>
            <h4 class="card-title fw-bold" style="color: #123b01;">Sistema de Soporte</h4>
            <p class="card-text text-muted small">Manual para la creación de requerimientos técnicos, seguimiento de tickets y uso de la bandeja técnica.</p>
            <a href="#" class="btn btn-outline-success mt-3 rounded-pill w-100" onclick="alert('El manual se encuentra en actualización, estará disponible pronto.'); return false;">
              <i class="bi bi-cloud-arrow-down-fill"></i> Descargar PDF
            </a>
          </div>
        </div>
      </div>

      <!-- Formato de Vacaciones -->
      <div class="col-md-4">
        <div class="card h-100 text-center manual-card p-4">
          <div class="card-body">
            <i class="bi bi-sun manual-icon mb-3"></i>
            <h4 class="card-title fw-bold" style="color: #123b01;">Formatos de Vacaciones</h4>
            <p class="card-text text-muted small">Descarga los formatos estándar para la solicitud de vacaciones y plan vacacional institucional.</p>
            <a href="/../fondas/assets/documents/FORMATO-VACACIONES-1.pdf" target="_blank" class="btn text-white mt-3 rounded-pill w-100" style="background-color: #2d6504;">
              <i class="bi bi-cloud-arrow-down-fill"></i> Descargar PDF
            </a>
          </div>
        </div>
      </div>

    </div>
  </main>

  <footer class="footer mt-5">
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
            <li><i class="bi bi-geo-alt-fill"></i> Edificio FONDAS, Av. Fuerzas Armadas, Caracas, código postal 1010</li>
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
