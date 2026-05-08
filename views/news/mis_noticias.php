<?php
session_start();
include(__DIR__ . '/../../config/conexion.php');
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
$isLoggedIn = isset($_SESSION['id']);
if (!VerificaPermisos("ver_mis_noticias")) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mis Noticias</title>
    <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
    <link
        href="https://cdn.jsdelivr.net/npm/@hellouxpavel/cssanimation@latest/dist/cssanimation.min.css"
        rel="stylesheet" />
    <link
        href="https://cdn.jsdelivr.net/npm/@hellouxpavel/cssanimation@latest/dist/cssanimation-utility.min.css"
        rel="stylesheet" />
    <style>
        .container-mynews {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        h2 {
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn-mynews {
            display: inline-block;
            background: #123b01;
            color: #fff;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-mynews:hover {
            background: rgba(38, 71, 31, 1)
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-borrar {
            background-color: #be0d0dff;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
        }
    </style>
</head>


<script src="../fondas/assets/assets/js/bootstrap.bundle.min.js"></script>

  <div class="backgroundcintillo">
<img class="cintillo" src="/../fondas/assets/img/cintillo.png" alt="cintillo oficial">
</div>

  <header>
  

    <button class="abrir-menu" id="abrir"> <i class="bi bi-list"> </i></button>
    <nav class="nav" id="nav">

      <ul class="nav nav-underline" id="estorbo">
          <li class="nav-item">
        <a class="nav-link" aria-current="page" href="<?php echo $isLoggedIn ? '/../fondas/views/RRHH/gestion-humana.php' : '/../fondas/public/index.php'; ?>">Inicio</a>
        </li>
        <li class="nav-item dropdown">
          <button class="cerrar-menu" id="cerrar"><i class="bi bi-chevron-left"></i></button>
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
          <a class="nav-link" aria-current="page" href="../views/RRHH/gestion-humana.php">Intranet</a>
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
                  <?php if (VerificaPermisos("crear_noticias")): ?>
                                <hr class="usermenú linea">
                                <li><a onclick="abrirModal('crear')" class="dropdown-item"> <img src="/../fondas/assets/img/crearnoticiasicon.svg" alt="...">Crear</a></li>
                                <li><a href="mis_noticias.php" class="dropdown-item"> <img src="/../fondas/assets/img/crearnoticiasicon.svg" alt="...">Mis Noticias</a></li>
                            <?php endif; ?>
                            <?php if (VerificaPermisos("revisar_noticias")): ?>
                                <li><a href="revisar_noticia.php" class="dropdown-item"> <img src="/../fondas/assets/img/crearnoticiasicon.svg" alt="...">Revisar Noticias</a></li>
                            <?php endif; ?>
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
<div class="container-mynews" style="margin-top:50px; margin-bottom:50px;">
    <h1>Mis Noticias</h1>
    <a onclick="abrirModal('crear')" class="btn-mynews">Nueva Noticia</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Estado</th>
                <th>Comentario</th>
                <th>Acciones</th>

            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM noticias where id_usuario = " . $_SESSION['id'] . "";
            $result = mysqli_query($conexion, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_noticias'] . "</td>";
                echo "<td>" . $row['titulo'] . "</td>";
                echo "<td>";
                $result3 = $conexion->query("SELECT estados  FROM estados WHERE id_estatus = " . $row['id_estatus'] . "");
                if ($row3 = mysqli_fetch_assoc($result3)) {
                    echo $row3['estados'];
                }
                echo "</td>";
                echo "<td>";
                $result2 = $conexion->query("SELECT comentarios FROM revisiones_noticias WHERE id_noticia = " . $row['id_noticias'] . "");
                if ($row2 = mysqli_fetch_assoc($result2)) {
                    echo "" . $row2['comentarios'] . "";
                }
                echo "</td>"
            ?>
                <td>
                    <button type="button" class="btn-editar" onclick="abrirModal('editar', <?= htmlspecialchars($row['id_noticias']) ?>)">Editar</button>
                </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Modal para Crear Noticia -->
<?php if (VerificaPermisos("crear_noticias")): ?>
    <div id="modal-crear" class="modal">
        <div class="modal-contenido">
            <span class="cerrar-modal" onclick="cerrarModal()">&times;</span>
            <h2>Crear Nueva Noticia</h2>
            <form id="form-crear" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="crear">
                <div class="form-group">
                    <input type="hidden" name="autor" value="<?= $_SESSION['id'] ?>" required>
                </div>
                <div class="form-group">
                    <label for="titulo-crear">Título</label>
                    <input type="text" id="titulo-crear" name="titulo" required>
                </div>
                <div class="form-group">
                    <label for="imagen-crear">Imagen</label>
                    <input type="file" id="imagen-crear" name="imagen" accept="image/*" required>
                    <div id="preview-crear" class="image-preview"></div>
                </div>
                <div>
                    <label for="imagen_complementaria">Imagen Complementaria:</label>
                    <input type="file" id="imagen-crear" name="imagen_complementaria" required accept="image/*">
                </div>
                <div class="form-group">
                    <label for="resumen-crear">Resumen</label>
                    <textarea id="resumen-crear" name="resumen" required></textarea>
                </div>
                <div class="form-group">
                    <label for="contenido-crear">Contenido Completo</label>
                    <textarea id="contenido-crear" name="contenido" rows="6" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-guardar">Guardar</button>
                    <button type="button" class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>


<?php if (!empty($_SESSION['id'])): ?>
    <div id="modal-editar" class="modal">
        <div class="modal-contenido">
            <span class="cerrar-modal" onclick="cerrarModal()">&times;</span>
            <h2>Editar Noticia</h2>
            <form id="form-editar" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" id="id-editar" name="id" value="">
                <div class="form-group">
                    <label for="titulo-editar">Título</label>
                    <input type="text" id="titulo-editar" name="titulo" required>
                </div>
                <div class="form-group">
                    <label>Imagen Actual</label>
                    <img id="imagen-actual" src="" alt="Imagen actual" class="imagen-actual">
                    <label for="imagen-editar">Cambiar Imagen (opcional)</label>
                    <input type="file" id="imagen-editar" name="imagen" accept="image/*">
                    <div id="preview-editar" class="image-preview"></div>
                </div>
                <div class="form-group">
                    <label for="resumen-editar">Resumen</label>
                    <textarea id="resumen-editar" name="resumen" required></textarea>
                </div>
                <div class="form-group">
                    <label for="contenido-editar">Contenido Completo</label>
                    <textarea id="contenido-editar" name="contenido" rows="6" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-guardar">Actualizar</button>
                    <button type="button" class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>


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

      <a href="https://maps.app.goo.gl/f2mXNdi6DAScPt2H9" target="_blank" rel="noopener noreferrer" style="display: inline-block; margin-left: auto;">
      <img src="/../fondas/assets/img/lugarfondas.png" alt="Ubicación FONDAS" style="border-radius: 15px; max-width: 550px; height: center; cursor: pointer;">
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
    // Funciones para controlar los modales
    function abrirModal(tipo, id = null) {
        if (tipo === 'editar' && id) {
            // Cargar datos de la noticia a editar
            fetch(`obtener_noticia.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id-editar').value = data.id_noticias;
                    document.getElementById('titulo-editar').value = data.titulo;
                    document.getElementById('resumen-editar').value = data.resumen;
                    document.getElementById('contenido-editar').value = data.contenido;
                    document.getElementById('imagen-actual').src = `imagenes/${data.imagen_nombre}`;
                    document.getElementById('modal-editar').style.display = 'block';
                });
        } else {
            document.getElementById('modal-crear').style.display = 'block';
        }
    }

    function cerrarModal() {

        document.getElementById('modal-editar').style.display = 'none';
        document.getElementById('modal-crear').style.display = 'none';
    }

    // Cerrar modal al hacer click fuera del contenido
    window.onclick = function(event) {
        if (event.target.className === 'modal') {
            cerrarModal();
        }
    }


    document.getElementById('imagen-editar').addEventListener('change', function(e) {
        previewImage(e.target, 'preview-editar');
    });

    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        preview.innerHTML = '';

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '200px';
                img.style.maxHeight = '200px';
                preview.appendChild(img);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Manejar envío de formularios con AJAX


    document.getElementById('form-editar').addEventListener('submit', function(e) {
        e.preventDefault();
        enviarFormulario(this);
    });

    function enviarFormulario(form) {
        const formData = new FormData(form);

        fetch('procesar_noticia.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Error al procesar la solicitud');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error en la conexión');
            });
    }

    function abrirMenu(e, btn) {
        e.stopPropagation();
        e.preventDefault(); // Evita que el <a> se active
        document.querySelectorAll('.menu-opciones').forEach(function(menu) {
            if (menu !== btn.nextElementSibling) menu.style.display = 'none';
        });
        var menu = btn.nextElementSibling;
        menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }
</script>



</body>

</html>
