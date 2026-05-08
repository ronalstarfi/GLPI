<?php
include(__DIR__ . '/../../config/conexion.php');
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
require_once(__DIR__ . '/config.php');

if (!isset($_GET['id'])) {
  header("Location: index.php");
  exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM noticias WHERE id_noticias = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$noticia) {
  header("Location: index.php");
  exit;
}

$isLoggedIn = isset($_SESSION['id']);

// Mostrar noticias
$noticias = $conexion->query("SELECT * FROM noticias WHERE id_noticias != $id && id_estatus = '1' ORDER BY fecha_publicacion DESC LIMIT 12");

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Noticias</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
  <link rel="stylesheet" href="styles.css">
</head>

<body class="index">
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

        <?php
        if (empty($_SESSION['id'])) { ?>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/news/noticias.php">Noticias</a></li>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/news/galeria">Galerias</a></li>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/pages/contactanos.php">Contactanos</a></li>

        <?php
        } else { ?>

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

          </li>
        <?php } ?>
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
<script src="/../fondas/assets/js/dropdown-submenu.js"></script>
    </nav>

  </header>
  <div class="conjuntonews">
    <div class="noticia-completa">
      <h1><?= htmlspecialchars($noticia['titulo']) ?></h1>
      <img src="imagenes/<?= htmlspecialchars($noticia['imagen_nombre']) ?>" alt="<?= htmlspecialchars($noticia['titulo']) ?>">
      <div class="news-content">
        <p><?= htmlspecialchars($noticia['resumen']) ?></p>
      </div>



      <?php

      if (!empty($noticia['imagen_complementaria'])) {
        // Dividimos el contenido en dos partes para insertar la imagen complementaria
        $contenido = $noticia['contenido'];
        $mitad = (int)(strlen($contenido) / 2);
        $posicion = strpos($contenido, ' ', $mitad);

        if ($posicion !== false) {
          $primera_parte = substr($contenido, 0, $posicion);
          $segunda_parte = substr($contenido, $posicion);

          echo '<p class="news-contenido">' . nl2br(htmlspecialchars($primera_parte)) . '</p>';

          echo '<img src="imagenes/' . htmlspecialchars($noticia['imagen_complementaria']) . '" 
                  alt="Imagen complementaria" 
                  class="imagen-complementaria">';

          echo '<p class="news-contenido">' . nl2br(htmlspecialchars($segunda_parte)) . '</p>';
        } else {
          echo '<p class="news-contenido">' . nl2br(htmlspecialchars($contenido)) . '</p>';
        }
      } else {
        // Si no hay imagen complementaria, mostramos el contenido completo
        // Escapamos el contenido para evitar problemas de seguridad
      ?>
        <div class="news-contenido"><?= nl2br(htmlspecialchars($noticia['contenido'])) ?></div>
      <?php } ?>
      <div class="fecha"><strong> Publicado el: <?= date('d/m/Y H:i', strtotime($noticia['fecha_publicacion'])) ?></strong> <small class="autor"> <strong> Autor:<?= htmlspecialchars($noticia['autor']) ?> </strong></small></div>
      <div class="fecha"><small class="autor"><strong> Fotografia: <?= htmlspecialchars($noticia['autor_img']) ?></strong></small></div>
      <a href="noticias.php" class="btn-volver"><i class="bi bi-arrow-return-left"></i> </a>
    </div>
    <div class="noticias-recomendadas-container">
      <h2 class="titulo-recomendadas">Ultimas Noticias</h2>
      <div class="news-grid-vernoticia">
        <?php foreach ($noticias as $noticiaItem): ?>
          <div class="news-card little-news">
            <a href="ver_noticia.php?id=<?= $noticiaItem['id_noticias'] ?>" class="news-link little_link">
              <img src="imagenes/<?= htmlspecialchars($noticiaItem['imagen_nombre']) ?>" alt="<?= htmlspecialchars($noticiaItem['titulo']) ?>">
              <div class="news-content little_content">
                <h3><?= htmlspecialchars($noticiaItem['titulo']) ?></h3>
                <p><?= htmlspecialchars($noticiaItem['resumen']) ?></p>
                <small class="autor"> Autor:<?= htmlspecialchars($noticiaItem['autor']) ?></small>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <br>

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

  <img class="cintillo" src="/../fondas/assets/img/Cintillo_oficial.png" alt="cintillo oficial">
  <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
  <script src="/../fondas/assets/js/main.js"></script>
</body>

</html>
