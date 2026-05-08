<?php

session_start();
include(__DIR__ . '/../../../config/conexion.php');
include(__DIR__ . '/../../../apps/controllers_rol/funtciones.php');
//Bloquear el acceso a Gestion humana sin un inicio de sesión
$isLoggedIn = isset($_SESSION['id']);
$message = "";

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galería de Eventos</title>
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style2.css">
  <link href="//cdn.jsdelivr.net/npm/featherlight@1.7.14/release/featherlight.min.css" type="text/css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
        if (empty($_SESSION['id'])) { ?>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="/../fondas/views/RRHH/gestion-humana.php">Intranet</a>
          </li>

        <?php
        } else { ?>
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
        <?php } ?>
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
              <?php if (VerificaPermisos("crear_galeria")): ?>
                <li><a onclick="abrirModal('crear')" class="dropdown-item"> <img src="/../fondas/assets/img/crearnoticiasicon.svg" alt="...">Crear Galeria</a></li>
                <hr class="usermenú linea">
              <?php endif; ?>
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
    <?php if (isset($_SESSION['mensaje'])): ?>
      <div class="mensaje"><?= $_SESSION['mensaje'] ?></div>
      <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>
    <?php

    $sql = "SELECT id, title, date, description, image_path, link, category 
        FROM events 
        WHERE id_estatus = 1
        ORDER BY category, id DESC";  // Agrupa por categoría, pero ordena por fecha descendente dentro de cada grupo

    $result = $conexion->query($sql);

    $groupedEvents = [];
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $category = isset($row['category']) ? $row['category'] : 'Sin Categoría';
        $groupedEvents[$category][] = $row;
      }
    }
    $conexion->close();

    if (!empty($groupedEvents)) {
      ksort($groupedEvents);

      foreach ($groupedEvents as $categoryName => $categoryEvents) {
        echo '<section class="event-category-section">';
        echo '<h2>' . htmlspecialchars($categoryName) . '</h2>';

        // --- INICIO: Nueva estructura del carrusel para cada categoría ---
        echo '<div class="carousel-wrapper">';
        echo '<button class="carousel-button prev"><i class="fas fa-chevron-left"></i></button>'; // Botón anterior
        echo '<div class="carousel-container">'; // Contenedor visible del carrusel
        echo '<div class="carousel-track">'; // Contenedor que se desliza
        foreach ($categoryEvents as $event) {
          echo '<div class="event-card carousel-item" style="position:relative;">';
          // Menú de acciones fuera del <a>

          if (!empty($_SESSION['id'])) {
            echo '<div class="menu-acciones">';
            echo '<button class="btn-menu" onclick="abrirMenu(event, this)" type="button" aria-label="Opciones">';
            echo '<i class="bi bi-three-dots-vertical"></i>';
            echo '</button>';

            echo '<div class="menu-opciones">';
            echo '<form action="borrar_galeria.php" method="POST" onsubmit="return confirm(\'¿Borrar esta noticia?\')">';
            echo '<input type="hidden" name="id" value="' . htmlspecialchars($event['id']) . '">';
            echo '<button type="submit" class="btn-borrar">Borrar</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
          }
          if (!empty($event['link'])) {
            echo '<div class="detalles">';
            echo '<a href="' . htmlspecialchars($event['link']) . '" target="_blank"><i class="bi bi-box-arrow-up"></i></a>';
            echo '</div>';
          }
          // Imagen y overlay
          echo '<a href="' . htmlspecialchars($event['image_path']) . '" data-featherlight="image" data-title="' . htmlspecialchars($event['title']) . ' - ' . $event['description'] . '">';
          echo '<img src="' . htmlspecialchars($event['image_path']) . '" alt="' . htmlspecialchars($event['title']) . '">';
          echo '<div class="overlay-text">';
          echo '<h3>' . htmlspecialchars($event['title']) . '</h3>';
          echo '<h2>' . htmlspecialchars($event['description']) . '</h2>';
          echo '<p class="event-date">' . htmlspecialchars($event['date']) . '</p>';
          echo '</div>';
          echo '</a>';
          echo '</div>';
        }
        echo '</div>'; // Cierra carousel-track
        echo '</div>'; // Cierra carousel-container
        echo '<button class="carousel-button next"><i class="fas fa-chevron-right"></i></button>'; // Botón siguiente
        echo '</div>'; // Cierra carousel-wrapper
        // --- FIN: Nueva estructura del carrusel ---

        echo '</div></section>';
      }
    } else {
      echo '<p>No hay eventos disponibles en este momento.</p>';
    }
    ?>
  </main>
  <div id="modal-crear" class="modal">
    <div class="admin-container">
      <h1>Agregar Nuevo Evento</h1>
      <?php if ($message): ?>
        <div class="message <?php echo strpos($message, 'exitosa') !== false ? 'success' : 'error'; ?>">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>
      <form id="form-crear" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="accion" value="crear">
        <a href="index.php" class="btn-volver">Volver a la Galeria</a>

        <label for="title">Título del Evento:</label>
        <input type="text" id="title" name="title" required>
        <?php
        $date = date('Y-m-d');  ?>

        <label for="date">
          Fecha del Evento:
        </label>
        <input onclick="document.getElementById('date').showPicker()" type="date" id="date" name="date" max="<?= $date ?>" required>

        <label for="description">Descripción:</label>
        <textarea id="description" name="description" placeholder="opcional"></textarea>

        <label for="event_image">Imagen del Evento:</label>
        <input type="file" id="event_image" name="event_image" accept="image/*" required>

        <label for="link">Enlace (URL) de Más Información:</label>
        <input type="url" placeholder="opcional" id="link" name="link">

        <label for="category">Categoría:</label>
        <select id="category" name="category" required>
          <option value="">Selecciona una categoría</option>
          <option value="Conferencias">Conferencias</option>
          <option value="Ferias">Ferias</option>
          <option value="Webinars">Webinars</option>
          <option value="Talleres">Talleres</option>
          <option value="Otros">Otros</option>
        </select>

        <button type="submit">Agregar Evento</button>
      </form>
    </div>
  </div>

  <!-- Modal para Editar Noticia -->

  <div id="modal-editar" class="modal">
    <div class="modal-contenido">
      <span class="cerrar-modal" onclick="cerrarModal()">&times;</span>
      <h2>Editar Evento</h2>
      <form id="form-editar" enctype="multipart/form-data" method="POST">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" id="id-editar" name="id" value="">

        <div class="form-group">
          <label for="titulo-editar">Título</label>
          <input type="text" id="titulo-editar" name="titulo" required>
        </div>

        <div class="form-group">
          <label for="fecha-editar">Fecha</label>
          <input type="date" id="fecha-editar" name="fecha" required>
        </div>

        <div class="form-group">
          <label>Imagen Actual</label>
          <img id="imagen-actual" src="" alt="Imagen actual" class="imagen-actual">
          <label for="imagen-editar">Cambiar Imagen (opcional)</label>
          <input type="file" id="imagen-editar" name="imagen" accept="image/*">
          <div id="preview-editar" class="image-preview"></div>
        </div>

        <div class="form-group">
          <label for="descripcion-editar">Descripción</label>
          <textarea id="descripcion-editar" name="descripcion" required></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-guardar">Actualizar</button>
          <button type="button" class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
  <script>
    function abrirModal(tipo, id = null) {
      if (tipo === 'editar' && id) {
        // Cargar datos del evento a editar
        fetch(`obtener_galeria.php?id=${id}`)
          .then(response => {
            if (!response.ok) throw new Error('Error al cargar datos');
            return response.json();
          })
          .then(data => {
            document.getElementById('id-editar').value = data.id;
            document.getElementById('titulo-editar').value = data.title;
            document.getElementById('fecha-editar').value = data.date;
            document.getElementById('descripcion-editar').value = data.description;
            document.getElementById('imagen-actual').src = `images/${data.image_path}`;
            document.getElementById('modal-editar').style.display = 'block';
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los datos del evento');
          });
      } else {
        document.getElementById('modal-crear').style.display = 'block';
      }
    }

    // Manejar envío del formulario de creación
    document.getElementById('form-crear').addEventListener('submit', function(e) {
      e.preventDefault();
      enviarFormulario(this);
    });

    document.getElementById('form-editar').addEventListener('submit', function(e) {
      e.preventDefault();
      enviarFormulario(this);
    });

    function enviarFormulario(form) {
      const formData = new FormData(form);
      const submitBtn = form.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      submitBtn.textContent = 'Procesando...';

      fetch('admin.php', {
          method: 'POST',
          body: formData
        })
        .then(response => {
          if (!response.ok) throw new Error('Error en la respuesta del servidor');
          return response.json();
        })
        .then(data => {
          if (data.success) {
            alert(data.message);
            window.location.reload();
          } else {
            throw new Error(data.message || 'Error al procesar la solicitud');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert(error.message);
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Agregar Evento';
        });
    }

    function cerrarModal() {
      document.getElementById('modal-crear').style.display = 'none';
      document.getElementById('modal-editar').style.display = 'none';
    }

    // Cerrar modal al hacer click fuera del contenido
    window.addEventListener('click', function(event) {
      if (event.target.className === 'modal') {
        cerrarModal();
      }
    });

    function abrirMenu(e, btn) {
      e.stopPropagation();
      e.preventDefault(); // Evita que el <a> se active
      document.querySelectorAll('.menu-opciones').forEach(function(menu) {
        if (menu !== btn.nextElementSibling) menu.style.display = 'none';
      });
      var menu = btn.nextElementSibling;
      menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }

    // Cierra el menú si se hace clic fuera
    document.addEventListener('click', function(e) {
      if (!e.target.closest('.menu-acciones')) {
        document.querySelectorAll('.menu-opciones').forEach(function(menu) {
          menu.style.display = 'none';
        });
      }
    });
  </script>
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




  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
  </footer>

  <script src="//code.jquery.com/jquery-latest.min.js"></script>
  <script src="//cdn.jsdelivr.net/npm/featherlight@1.7.14/release/featherlight.min.js" type="text/javascript" charset="utf-8"></script>
  <script src="carousel.js"></script>
  <script src="/fondas/assets/js/main.js"></script>
</body>

</html>
