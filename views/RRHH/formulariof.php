<?php
session_start();
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
$isLoggedIn = isset($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Formulario Fideicomiso - Descarga PDF</title>

  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico" />

  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Georama', sans-serif;
      background-color: #f5f7fa;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

  


    main {
      flex-grow: 1;
      max-width: 900px;
      width: 90%;
      margin: 2rem auto 3rem;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    embed {
      width: 100%;
      height: 85vh;
      max-height: 850px;
      border-radius: 12px;
      border: 1px solid #ddd;
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
      background-color: white;
      display: block;
    }

    @media (max-width: 768px) {
      embed {
        height: 60vh;
        max-height: 600px;
      }
    }
    @media (max-width: 480px) {
      embed {
        height: 50vh;
        max-height: 450px;
      }
    }

    .container-descarga {
      margin-top: 2.5rem;
      width: 100%;
      text-align: center;
    }

    .btn-descarga {
      position: relative;
      display: inline-block;
      background: linear-gradient(90deg, #4caf50 0%, #388e3c 100%);
      color: #fff;
      font-size: 1.2rem;
      font-weight: 600;
      padding: 15px 40px;
      border-radius: 35px;
      border: none;
      cursor: pointer;
      box-shadow: 0 8px 20px rgba(72, 179, 77, 0.35);
      overflow: hidden;
      letter-spacing: 1px;
      user-select: none;
      transition: background 0.4s ease, transform 0.25s ease, box-shadow 0.3s ease;
    }

    .btn-descarga:hover,
    .btn-descarga:focus {
      background: linear-gradient(90deg, #388e3c 0%, #4caf50 100%);
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 12px 28px rgba(56, 142, 60, 0.45);
      outline: none;
    }

    .ripple {
      position: absolute;
      border-radius: 50%;
      transform: scale(0);
      animation: ripple 600ms linear;
      background-color: rgba(255, 255, 255, 0.6);
      pointer-events: none;
      z-index: 10;
    }

    @keyframes ripple {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }

  </style>
</head>
<body>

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
          <a class="nav-link" aria-current="page" onclick="window.location.href='/fondas/views/pages/soporte/ecosistema.php'">Soporte</a>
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

  <main>
    <embed 
      src="/../fondas/assets/documents/FORMATO-DE-SOLICITUD-DE-FIDEICOMISO.pdf" 
      type="application/pdf" 
      title="Formulario de Solicitud de Fideicomiso"
      aria-label="Visualizador de PDF"
    />
    <div class="container-descarga">
      <a href="/../fondas/assets/documents/FORMATO-DE-SOLICITUD-DE-FIDEICOMISO.pdf" 
         download 
         class="btn-descarga" 
         id="btnDownload"
         aria-label="Descargar Formulario Fideicomiso en PDF">
        Descargar PDF
      </a>
    </div>
  </main>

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

  <script>
    // Animación ripple botón descarga
    const btn = document.getElementById('btnDownload');
    btn.addEventListener('click', function(e) {
      const circle = document.createElement('span');
      const rect = btn.getBoundingClientRect();
      const diameter = Math.max(btn.clientWidth, btn.clientHeight);
      const radius = diameter / 2;

      circle.style.width = circle.style.height = diameter + 'px';
      circle.style.left = e.clientX - rect.left - radius + 'px';
      circle.style.top = e.clientY - rect.top - radius + 'px';
      circle.classList.add('ripple');

      const ripple = btn.querySelector('.ripple');
      if (ripple) ripple.remove();

      btn.appendChild(circle);
    });
  </script>
</body>
</html>
