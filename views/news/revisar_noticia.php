<?php
include(__DIR__ . '/../../config/conexion.php');
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
require_once 'config.php';
if (empty($_SESSION['id'])) {
  http_response_code(403); // Prohibido
  die('Acceso denegado');
}
$isLoggedIn = isset($_SESSION['id']);
if (!VerificaPermisos("revisar_noticias")) {
  http_response_code(403); // Prohibido
  die('Acceso denegado');
}
// Obtener noticia pendiente de revisión
$sql = "SELECT * FROM noticias WHERE id_estatus = '4'";
$noticias = $conexion->query($sql);
$opcion = $noticias->fetch_assoc();
if (!$opcion) {
  echo "<h1> redireccionando al portal de noticias...</h1>";
  echo "No hay noticias pendientes de revisión.";
  // Establecer el tiempo de espera en segundos (ej. 3 segundos)
  $tiempo_espera = 3;

  // Redirección usando la metaetiqueta refresh
  echo '<meta http-equiv="refresh" content="' . $tiempo_espera . '; url=noticias.php">';
  exit;
}
if (!empty($_GET["ingresar"])) {
  $id = $_GET['id'] ?? null;
  $stmt = $conn->prepare("SELECT * FROM noticias WHERE id_noticias = ?");
  $stmt->execute([$id]);
  $noticia = $stmt->fetch(PDO::FETCH_ASSOC);
}
@$error = $_GET['error'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Revision</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link rel="stylesheet" href="styles.css">
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
</head>

<body>
  <div class="backgroundcintillo">
<img class="cintillo" src="/../fondas/assets/img/cintillo.png" alt="cintillo oficial">
</div>

  <script src="../fondas/assets/assets/js/bootstrap.bundle.min.js"></script>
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
  <a href="noticias.php" class="btn-volver2"><i class="bi bi-arrow-left"></i> </a>
          <?php if (isset($_SESSION['mensajerechazado'])): ?>
            <div class="mensaje"><?= $_SESSION['mensajerechazado'] ?></div>
            <?php unset($_SESSION['mensajerechazado']); ?>
        <?php endif; ?>
  <h2 class="titulo_rev">Revisión de Noticia</h2>
  <form method="get" name="revisar_noticia" action="#">
    <?php if ($error) {
      echo "<h4 class=bien> Debe agregar un comentario si rechaza<h4>";
    }
    ?>
    <div class="campo-select">
      <select class="opciones" name="id" required>
        <option value="">Seleccione una noticia...</option>
        <?php foreach ($noticias as $opcion): ?>
          <option value="<?= htmlspecialchars($opcion['id_noticias']) ?>">
            <?= htmlspecialchars($opcion['titulo']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input type="submit" name="ingresar" value="Aceptar" class="btn-modern">
    </div>

  </form>




  <?php if (!empty($_GET["ingresar"])): ?>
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

          echo '<p class="news-contenido margin">' . nl2br(htmlspecialchars($primera_parte)) . '</p>';

          echo '<img src="imagenes/' . htmlspecialchars($noticia['imagen_complementaria']) . '" 
                  alt="Imagen complementaria" 
                  class="imagen-complementaria">';

          echo '<p class="news-contenido margin">' . nl2br(htmlspecialchars($segunda_parte)) . '</p>';
        } else {
          echo '<p class="news-contenido margin ">' . nl2br(htmlspecialchars($contenido)) . '</p>';
        }
      } else {
        // Si no hay imagen complementaria, mostramos el contenido completo
        // Escapamos el contenido para evitar problemas de seguridad
      ?>
        <div class="news-contenido"><?= nl2br(htmlspecialchars($noticia['contenido'])) ?></div>
      <?php } ?>
  <div class="fecha">Publicado el: <?= date('d/m/Y H:i', strtotime($noticia['fecha_publicacion'])) ?> <small class="autor"> Autor:<?= htmlspecialchars($noticia['autor']) ?></small></div>
   <div class="fecha"><small class="autor"> Autor de las imagenes:<?= htmlspecialchars($noticia['autor_img']) ?></small></div>
    </div>

  <?php endif; ?>
  <?php if (!empty($_GET["ingresar"])):
    $id = $_GET['id'] ?? null; ?>

    <form action="procesar_revision.php" method="post">
      <input type="hidden" name="revisado_por" value="<?= htmlspecialchars($_SESSION['id']) ?>">
      <input type="hidden" name="id_noticia" value="<?= htmlspecialchars($id) ?>">
      <h3 class="titulo_rev" style="margin-top: 100px;">Seleccione una acción:</h3>
      <div class="custom-select-wrapper">
        <div class="custom-select">
          <div class="custom-select__trigger">
            <span>Seleccione...</span>
            <div class="arrow"></div>
          </div>
          <div class="custom-options">
            <span class="custom-option" data-value="aprobado">Aprobar</span>
            <span class="custom-option" data-value="inhabilitada">Rechazar</span>
          </div>
        </div>
        <select name="accion" id="accion-select" required>
          <option value="">Seleccione...</option>
          <option value="aprobado">Aprobar</option>

          <option value="inhabilitada">Rechazar</option>
        </select>
        <div id="comentario-container">
          <label for="comentario">Motivo del rechazo:</label>
          <textarea id="comentarios" name="comentarios" rows="4"></textarea>


          <button type="submit" name="accion" value="rechazado" class="btn-rechazar">
            <i class="fas fa-paper-plane"></i> Enviar Rechazo
          </button>
        </div>
        <button type="submit" id=accion class="btn-aprobar">Enviar Aprobado</button>
      </div>



    </form>


  <?php endif ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const wrapper = document.querySelector('.custom-select-wrapper');
      if (wrapper) {
        const trigger = wrapper.querySelector('.custom-select__trigger');
        const customSelect = wrapper.querySelector('.custom-select');
        const options = wrapper.querySelectorAll('.custom-option');
        const nativeSelect = wrapper.querySelector('select');

        // Abrir/cerrar el menú desplegable
        trigger.addEventListener('click', () => {
          customSelect.classList.toggle('open');
        });

        // Manejar la selección de una opción
        options.forEach(option => {
          option.addEventListener('click', () => {
            const selectedValue = option.getAttribute('data-value');
            const selectedText = option.textContent;

            // Actualizar el texto del trigger
            trigger.querySelector('span').textContent = selectedText;

            // Actualizar el valor del select nativo (importante para formularios)
            nativeSelect.value = selectedValue;

            // Disparar un evento 'change' en el select nativo
            nativeSelect.dispatchEvent(new Event('change'));

            // Cerrar el menú
            customSelect.classList.remove('open');
          });
        });

        // Cerrar el menú si se hace clic fuera de él
        window.addEventListener('click', (e) => {
          if (!customSelect.contains(e.target)) {
            customSelect.classList.remove('open');
          }
        });
      }
    });

    // Esperamos a que todo el HTML esté cargado
    document.addEventListener('DOMContentLoaded', function() {

      // 1. Obtenemos los elementos que necesitamos por su ID
      const selectElemento = document.getElementById('accion-select');
      const comentarioContainer = document.getElementById('comentario-container');
      const btnEnviar = document.getElementById('accion')

      // 2. Añadimos un "escuchador" para el evento 'change' en el select
      selectElemento.addEventListener('change', function() {

        // Obtenemos el valor de la opción seleccionada
        const valorSeleccionado = this.value;

        // 3. Comparamos el valor y actuamos en consecuencia
        if (valorSeleccionado === 'inhabilitada') {
          // Si es 'rechazado', AÑADIMOS la clase para mostrar el contenedor
          comentarioContainer.classList.add('mostrar');
        } else {
          // Para cualquier otro caso ('aprobado' o ''), QUITAMOS la clase
          comentarioContainer.classList.remove('mostrar');
        }

        if (valorSeleccionado === 'aprobado') {
          // Si es 'rechazado', AÑADIMOS la clase para mostrar el contenedor
          btnEnviar.classList.add('mostrar');
        } else {
          // Para cualquier otro caso ('aprobado' o ''), QUITAMOS la clase
          btnEnviar.classList.remove('mostrar');
        }
      });
    });
  </script>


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


</body>
<style>
  .noticia-completa {
    margin: 0 auto;
  }

  form h2 {
    position: relative;
    color: rgb(11, 153, 47);
    text-align: center;
    top: 60px;
    font-size: 40px;
  }

  form h4 {
    color: #be2323e5;
    text-align: center;
    position: relative;
    top: 70px;
    font-size: 20px;
  }
</style>

</html>
