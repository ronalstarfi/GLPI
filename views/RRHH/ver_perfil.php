<?php
session_start();
if (empty($_SESSION['id'])) {
  header('location: /../fondas/views/auth/login.php');
  exit;
}
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
$isLoggedIn = isset($_SESSION['id']);
include(__DIR__ . '/../../config/conexion.php');


// Obtener todos los datos del usuario en una sola consulta SELECT nombre, apellido, telefono, hijos, direccion, fecha_nacimiento FROM usuarios WHERE id = ?"

$sql = "SELECT U.id, U.nombre, U.apellido, U.email, U.cargo, U.dependencia, U.telefono,  U.direccion, U.fecha_nacimiento
       FROM usuarios U
       LEFT JOIN login L ON L.id_usuario = U.id
       WHERE L.id_login = ?
      LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($id_usuario, $nombre, $apellido, $email, $cargo, $dependencia, $telefono, $direccion, $fecha_nacimiento);
$stmt->fetch();
$stmt->close();


if (empty($_SESSION['id'])) {
  header('location: /../fondas/views/auth/login.php');
}
$isLoggedIn = isset($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">

  <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet" />
</head>

<body class="indexp">
  <script src="/../fondas/assets/bootstrap.bundle.min.js"></script>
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

  <body>
    <div class="perfil-container">
      <nav class="perfil-menu">
        <button class="active" data-seccion="info" onclick="mostrarSeccion('info')"><i class="bi bi-person-vcard-fill"></i>&nbsp;&nbsp;&nbsp;Información Personal</button>
        <button data-seccion="seguridad" onclick="mostrarSeccion('seguridad')"><i class="bi bi-shield-lock-fill"></i>&nbsp;&nbsp;&nbsp;Seguridad</button>
      </nav>
      <section class="perfil-content" id="perfil-content">
        <!-- Contenido dinámico aquí -->
        <img src="/../fondas/assets/img/icofondas.ico" class="logo-verperfil"><br>
        <h1>Bienvenido <?php echo "$nombre ";
                        echo $apellido ?></h1>
      </section>
    </div>
    <script>
      function mostrarSeccion(seccion) {
        localStorage.setItem('perfilSeccion', seccion);

        // Quitar clase active de todos los botones
        document.querySelectorAll('.perfil-menu button').forEach(btn => btn.classList.remove('active'));
        // Agregar clase active solo al botón correspondiente
        const btnActivo = document.querySelector(`.perfil-menu button[data-seccion="${seccion}"]`);
        if (btnActivo) btnActivo.classList.add('active');

        let html = '';
        if (seccion === 'info') {
          html = `
                    <h2>Información Personal</h2>
                    <hr class="lineaperfil">
                    <img src="/../fondas/assets/img/login.png" alt="Avatar" class="perfil-avatar">
                    <p class="nombre"><strong><?php echo "$nombre $apellido" ?></strong></p>
                    <hr class="lineaperfil">
                    <p><strong>Correo:</strong> <?php echo "$email" ?></p>
                    <hr class="lineaperfil">
                    <p><strong>Teléfono o Extensión:</strong> <?php echo "$telefono" ?></p>
                    <hr class="lineaperfil">
                    <p><strong>Cargo:</strong> <?php echo "$cargo" ?></p>
                    <hr class="lineaperfil">
                    <p><strong>Dependencia:</strong> <?php echo "$dependencia" ?></p>
                    <hr class="lineaperfil">
                `;
        } else if (seccion === 'seguridad') {
          html = `
                                    <?php if (isset($_SESSION['mensajecontraseña'])): ?>
            <div class="mensaje"><?= $_SESSION['mensajecontraseña'] ?></div>
            <?php unset($_SESSION['mensajecontraseña']); ?>
        <?php endif; ?>
                    <h2>Seguridad</h2>
                    <p>Cambia tu contraseña o revisa la actividad reciente.</p>
                    <button type="button" onclick="cambiarModal(<?= htmlspecialchars($id_usuario) ?>)"  class="btn-primary">
                Cambiar Contraseña
                  </button>
                `;
        }
        document.getElementById('perfil-content').innerHTML = html;
      }

      // Al cargar la página, lee la última sección seleccionada o usa 'info' por defecto
      document.addEventListener('DOMContentLoaded', function() {
        const ultimaSeccion = localStorage.getItem('perfilSeccion') || 'info';
        mostrarSeccion(ultimaSeccion);
      });
    </script>


  </body>




  <div id="modal-editar2" class="modal1">
    <div class="modal-contenido">
      <span class="cerrar-modal" onclick="cerrarModal2()">&times;</span>

      <h2>Editar </h2>

      <form id="form-cambiar-pass" enctype="multipart/form-data">
        <input type="hidden" id="proceso2" name="proceso" value="">
        <input type="hidden" id="id-editar2" name="id" value="">
        <div id="modalCambioPass" class="modal-contenido">
          <h2>🔐 Cambiar Contraseña</h2>
          <p> <small><i class="bi bi-exclamation-circle" style="width:5px;"></i> Una contraseña avanzada tiene como mínimo 8 caracteres, contiene letras mayúsculas y minúsculas, al menos un número y un caracter especial, no puede coincidir con otras utilizadas anteriormente.
          Tu contraseña no puede ser el número de cédula o contener datos de contacto, nombres, apellidos u otras informaciones personales aportadas durante el registro.</p>
          <p>Por favor, ingresa tu contraseña actual y la nueva contraseña. </small></p>



          <div class="grupo-formulario">
            <label for="passActual">Contraseña Actual:</label>
            <input type="password" id="passActual" name="passActual" required>
          </div>

          <div class="grupo-formulario">
            <label for="passNueva">Nueva Contraseña:</label>
            <input type="password" id="passNueva" name="passNueva" required>
          </div>

          <div class="grupo-formulario">
            <label for="passConfirmar">Confirmar Nueva Contraseña:</label>
            <input type="password" id="passConfirmar" name="passConfirmar" required>
          </div>
        </div>


        <div class="form-actions">
          <button type="submit" class="btn-guardar">Actualizar</button>
          <button type="button" class="btn-cancelar" onclick="cerrarModal2()">Cancelar</button>
        </div>

      </form>
    </div>
  </div>




  <script>
    document.addEventListener('DOMContentLoaded', function() {

      // ---- MODAL 1 (Editar Rol/Usuario) ----
      const modal = document.getElementById('modal-editar');
      const formEditar = document.getElementById('form-editar'); // Formulario de Rol/Usuario

      // Comprobación de seguridad
      if (modal) {
        modal.addEventListener('click', function(event) {
          if (event.target === modal) {
            cerrarModal();
          }
        });
      }

      // Comprobación de seguridad y listener para el Form 1
      if (formEditar) {
        formEditar.addEventListener('submit', function(e) {
          e.preventDefault();
          enviarFormulario(this); // 'this' es 'form-editar'
        });
      }

      // ---- MODAL 2 (Cambiar Contraseña) ----
      const modal2 = document.getElementById('modal-editar2');
      const formPass = document.getElementById('form-cambiar-pass'); // Formulario de Contraseña (NUEVO ID)

      // Comprobación de seguridad
      if (modal2) {
        modal2.addEventListener('click', function(event) {
          if (event.target === modal2) {
            cerrarModal2(); // Corregido: debe cerrar modal2
          }
        });
      }

      // Comprobación de seguridad y listener para el Form 2
      if (formPass) {
        formPass.addEventListener('submit', function(e) {
          e.preventDefault();
          enviarFormulario(this); // 'this' es 'form-cambiar-pass'
        });
      }

      // Cierra los modales al inicio
      cerrarModal();
      cerrarModal2();
    });

    function abrirModal(tipo, id) {
      document.getElementById('form-editar').reset();
      const modal = document.getElementById('modal-editar');
      const tituloModal = document.getElementById('modal-titulo');
      const procesoInput = document.getElementById('proceso-editar');


      // Mostrar modal y cargar datos
      modal.style.display = 'block';

      document.getElementById('nombre-editar').parentElement.style.display = 'flex';
      document.getElementById('cedula-editar').parentElement.style.display = 'flex';
      document.getElementById('telefono-editar').parentElement.style.display = 'flex';
      document.getElementById('email-editar').parentElement.style.display = 'flex';
      document.getElementById('direccion-editar').parentElement.style.display = 'flex';
      document.getElementById('fechan-editar').parentElement.style.display = 'flex';
      document.getElementById('cargo-editar').parentElement.style.display = 'flex';
      document.getElementById('dependencia-editar').parentElement.style.display = 'flex';
      document.getElementById('rol-editar').parentElement.style.display = 'flex';
      document.getElementById('roles-checkboxes').parentElement.style.display = 'none';


      // Usamos el mismo fetch para ambos casos, ya que el backend debería devolver los mismos datos
      fetch(`/../fondas/apps/controllers_rol/obtener_usuario.php?id=${id}`)
        .then(response => {
          if (!response.ok) throw new Error('Error en la respuesta del servidor');
          return response.json();
        })
        .then(data => {
          if (data.error) throw new Error(data.error);

          // Llenar el formulario
          document.getElementById('id-editar').value = data.id || '';
          document.getElementById('nombre-editar').value = data.nombre || '';
          document.getElementById('apellido-editar').value = data.apellido || '';
          document.getElementById('cedula-editar').value = data.cedula || '';
          document.getElementById('telefono-editar').value = data.telefono || '';
          document.getElementById('email-editar').value = data.email || '';
          document.getElementById('direccion-editar').value = data.direccion || '';
          document.getElementById('fechan-editar').value = data.fecha_nacimiento || '';
          document.getElementById('cargo-editar').value = data.cargo || '';
          document.getElementById('dependencia-editar').value = data.dependencia || '';
          const rolEditar = document.getElementById('rol-editar');
          if (data.id_rol !== undefined && data.id_rol !== null && String(data.id_rol).trim() !== '') {
            rolEditar.value = data.id_rol;
          }
          document.getElementById('proceso').value = "rol";
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error al cargar los datos del usuario: ' + error.message);
          cerrarModal(); // Cierra el modal si hay un error
        });
    }

    function cambiarModal(id) {
      document.getElementById('form-cambiar-pass').reset();
      const modal = document.getElementById('modal-editar2');
      const tituloModal = document.getElementById('modal-titulo');
      const procesoInput = document.getElementById('proceso-editar');


      // Mostrar modal y cargar datos
      modal.style.display = 'block';

      // Usamos el mismo fetch para ambos casos, ya que el backend debería devolver los mismos datos
      fetch(`/../fondas/apps/controllers_rol/obtener_usuario.php?id=${id}`)
        .then(response => {
          if (!response.ok) throw new Error('Error en la respuesta del servidor');
          return response.json();
        })
        .then(data => {
          if (data.error) throw new Error(data.error);

          // Llenar el formulario
          document.getElementById('id-editar2').value = data.id || '';
          // si está vacío, no hace nada y deja el select como estaba
          document.getElementById('proceso2').value = "contraseña";
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error al cargar los datos del usuario: ' + error.message);
          cerrarModal(); // Cierra el modal si hay un error
        });
    }


    function cerrarModal2() {
      const modal2 = document.getElementById('modal-editar2');
      if (modal2) {
        modal2.style.display = 'none';
      }
      const form = document.getElementById('form-editar');
      if (form) {
        form.reset(); // Limpia el formulario
      }

    }


    function cerrarModal() {
      const modal = document.getElementById('modal-editar');
      if (modal) {
        modal.style.display = 'none';
      }
      const form = document.getElementById('form-editar');
      if (form) {
        form.reset(); // Limpia el formulario
      }

    }

    function enviarFormulario(form) {
      const formData = new FormData(form);
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;

      submitBtn.disabled = true;
      submitBtn.textContent = 'Actualizando...';

      fetch('/../fondas/apps/controllers_rol/procesar_usuario.php', {
          method: 'POST',
          body: formData
        })
        .then(response => {
          if (!response.ok) throw new Error('Error en la respuesta del servidor');
          return response.json();
        })
        .then(data => {
          if (data.success) {
            cerrarModal();
            setTimeout(() => {
              window.location.reload();
            }, 300); // Pequeño delay para que el usuario vea que algo pasó
          } else {
            throw new Error(data.message || 'Ocurrió un error desconocido');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error al actualizar: ' + error.message);
        })
        .finally(() => {
          // Rehabilitar botón en cualquier caso
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        });
    }
  </script>


</html>

<style>
  body {
    font-family: 'Georama', sans-serif;
  }

  .btn-primary {
    color: #f5f7fa;
    margin-left: 20px;
    background-color: rgb(62, 126, 3);
    border: none;
    transition: background-color 0.3s, border-color 0.3s, transform 0.2s ease;
    font-weight: 600;
    border-radius: 0.3rem;
    padding: 5px 10px;
  }

  .btn-secondary {
    color: #f5f7fa;
    background-color: rgba(0, 228, 38, 1);
    border: none;
    transition: background-color 0.3s, border-color 0.3s, transform 0.2s ease;
    font-weight: 600;
    border-radius: 0.3rem;
    padding: 5px 10px;
    margin-left: 20px;
  }

  .btn-danger {
    color: #f5f7fa;
    margin-left: 20px;
    background-color: rgba(170, 1, 1, 1);
    border: none;
    transition: background-color 0.3s, border-color 0.3s, transform 0.2s ease;
    font-weight: 600;
    border-radius: 0.3rem;
    padding: 5px 10px;
  }

  .btn2 {
    background-color: rgb(255, 192, 7);
  }

  .btn-primary:hover,
  .btn-primary:focus {
    background-color: rgb(62, 126, 3);
    border: none;
    transform: scale(1.05);
  }

  .btn-primary:active {
    transform: scale(0.98);
  }

  .btn-secondary {
    color: #f5f7fa;
    border: none;
    background-color: rgb(19, 58, 1);
  }

  .btn-outline-primary {
    color: #f5f7fa;
    background-color: rgb(19, 58, 1);
    border: none;
    transition: background-color 0.3s, border-color 0.3s, transform 0.2s ease;
    font-weight: 600;
    border-radius: 0.3rem;
    padding: 5px 10px;
    margin-left: 20px;
  }

  .control {
    color: black;
  }

  .perfil-container {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background-size: cover;
    width: 100%;
  }

  .perfil-menu {
    width: 100%;
    background: #f5f7fa;
    border-bottom: 1px solid #e0e0e0;
    padding: 15px 0;
    display: flex;
    flex-direction: row;
    gap: 10px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
  }

  .perfil-menu::-webkit-scrollbar {
    display: none;
  }

  .perfil-menu button {
    background: none;
    border: none;
    text-align: center;
    padding: 12px 20px;
    font-size: 1rem;
    color: #2c2707;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    min-width: max-content;
    border-radius: 25px;
    white-space: nowrap;
  }

  .perfil-menu button.active,
  .perfil-menu button:hover {
    background: rgba(118, 168, 1, 0.82);
    color: rgb(44, 39, 7);
  }

  .perfil-content {
    flex: 1;
    padding: 20px;
    background: #f5f7fa;
    overflow-y: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
  }

  .perfil-content::-webkit-scrollbar {
    display: none;
  }


  /* Modal Formulario Editar Usuario */
  #modal-editar .modal-contenido {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(44, 101, 4, 0.12);
    padding: 35px 30px 25px 30px;
    max-width: 480px;
    width: 96%;
    margin: 40px auto;
    position: relative;
  }

  #modal-editar h2 {
    color: #3d3602;
    font-size: 1.5rem;
    margin-bottom: 18px;
    text-align: center;
    font-weight: 700;
    letter-spacing: 0.5px;
  }

  #modal-editar .form-group,
  #modal-editar {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 18px;
  }

  label {
    font-weight: 600;
    color: #2c2707;
    margin-bottom: 3px;
    font-size: 1rem;
    letter-spacing: 0.2px;
    margin-right: 20px;
  }

  #modal-editar label {
    font-weight: 600;
    color: #2c2707;
    margin-bottom: 3px;
    font-size: 1rem;
    letter-spacing: 0.2px;
  }

  #modal-editar input[type="text"],
  #modal-editar input[type="email"],
  #modal-editar select {
    padding: 10px 14px;
    border: 1.5px solid #a2bf05;
    border-radius: 6px;
    background: #f8f9fa;
    color: #133a01;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    margin-bottom: 6px;
  }

  #modal-editar input[type="text"]:focus,
  #modal-editar input[type="email"]:focus,
  #modal-editar select:focus {
    border-color: #77a801;
    box-shadow: 0 0 0 2px rgba(118, 168, 1, 0.12);
  }

  #modal-editar select {
    cursor: pointer;
  }

  #modal-editar .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 14px;
    margin-top: 18px;
  }

  #modal-editar .btn-guardar,
  #modal-editar .btn-cancelar {
    padding: 9px 22px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: background 0.18s, color 0.18s, transform 0.15s;
    outline: none;
  }

  #modal-editar .btn-guardar {
    background: linear-gradient(90deg, #77a801 60%, #3e7e03 100%);
    color: #fff;
    box-shadow: 0 2px 8px rgba(62, 126, 3, 0.08);
  }

  #modal-editar .btn-guardar:hover,
  #modal-editar .btn-guardar:focus {
    background: linear-gradient(90deg, #3e7e03 60%, #77a801 100%);
    color: #fff;
    transform: scale(1.04);
  }

  #modal-editar .btn-cancelar {
    background: #e0e0e0;
    color: #3d3602;
  }

  #modal-editar .btn-cancelar:hover,
  #modal-editar .btn-cancelar:focus {
    background: #c3c3c3;
    color: #2c2707;
    transform: scale(1.04);
  }

  #modal-editar .cerrar-modal {
    position: absolute;
    top: 14px;
    right: 18px;
    font-size: 2rem;
    color: #aaa;
    cursor: pointer;
    transition: color 0.18s;
    z-index: 2;
  }

  #modal-editar .cerrar-modal:hover {
    color: #3e7e03;
  }

  @media (max-width: 600px) {
    #modal-editar .modal-contenido {
      padding: 18px 6px 15px 6px;
      max-width: 98vw;
    }

    #modal-editar h2 {
      font-size: 1.1rem;
    }

    #modal-editar .btn-guardar,
    #modal-editar .btn-cancelar {
      font-size: 0.95rem;
      padding: 8px 12px;
    }
  }


  #modal-editar2 .btn-guardar,
  #modal-editar2 .btn-cancelar {
    padding: 9px 22px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: background 0.18s, color 0.18s, transform 0.15s;
    outline: none;
  }

  #modal-editar2 .btn-guardar {
    background: linear-gradient(90deg, #77a801 60%, #3e7e03 100%);
    color: #fff;
    box-shadow: 0 2px 8px rgba(62, 126, 3, 0.08);
  }

  #modal-editar2 .btn-guardar:hover,
  #modal-editar2 .btn-guardar:focus {
    background: linear-gradient(90deg, #3e7e03 60%, #77a801 100%);
    color: #fff;
    transform: scale(1.04);
  }

  #modal-editar2 .btn-cancelar {
    background: #e0e0e0;
    color: #3d3602;
  }

  #modal-editar2 .btn-cancelar:hover,
  #modal-editar2 .btn-cancelar:focus {
    background: #c3c3c3;
    color: #2c2707;
    transform: scale(1.04);
  }

  #modal-editar2 .cerrar-modal {
    position: absolute;
    top: 14px;
    right: 18px;
    font-size: 2rem;
    color: #aaa;
    cursor: pointer;
    transition: color 0.18s;
    z-index: 2;
  }

  #modal-editar2 .cerrar-modal:hover {
    color: #3e7e03;
  }

  @media (max-width: 600px) {
    #modal-editar2 .modal-contenido {
      padding: 18px 6px 15px 6px;
      max-width: 98vw;
    }

    #modal-editar2 h2 {
      font-size: 1.1rem;
    }

    #modal-editar2 .btn-guardar,
    #modal-editar2 .btn-cancelar {
      font-size: 0.95rem;
      padding: 8px 12px;
    }
  }



  .custom-select-wrapper {
    position: relative;
    display: inline-block;
    width: 150px;
  }

  .input-group {
    position: relative;
    width: 50%;
  }

  .custom-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-color: #f8f9fa;
    border: 1px solid #a2bf05;
    border-radius: 6px;
    color: #133a01;
    cursor: pointer;
    outline: none;
    padding: 6px 30px 6px 12px;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
    transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
  }

  .custom-select:hover {
    border-color: #579003;
  }

  .custom-select:focus {
    border-color: #579003;
    box-shadow: 0 0 0 0.2rem rgb(44, 101, 4);
  }

  .custom-select-wrapper::after {
    content: '▼';
    font-size: 10px;
    color: #77a801;
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    pointer-events: none;
  }

  .paginacion {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px 0;
    font-family: Arial, sans-serif;
    gap: 15px;
  }


  .paginacion-info {
    font-size: 1em;
    color: #555;
    padding: 5px 10px;
  }

  .paginacion-enlace {
    text-decoration: none;
    color: #ffffff;
    background-color: #133a01;
    padding: 8px 15px;
    border-radius: 5px;
    border: 1px solid #133a01;
    transition: background-color 0.3s, transform 0.1s;
    font-weight: bold;
    font-size: 0.95em;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }


  .paginacion-enlace:hover {
    background-color: #257404ff;
    border-color: #257404ff;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
  }

  .paginacion-enlace:active {
    background-color: #257404ff;
    transform: translateY(1px);
  }

  .perfil-avatar {
    width: 150px;
    height: 150px;
    object-fit: cover;
    margin: 0 auto 10px auto;
    display: block;
  }

  .nombre {
    text-align: center;
    font-size: 1.5rem;
    margin-bottom: 10px;
  }

  h1 {
    color: rgb(19, 58, 1);
    text-align: center;
    font-size: 1.8rem;
    margin: 15px 0;
  }

  .lineaperfil {
    width: 100%;
    border-top: 2px solid rgb(144, 153, 144);
    margin: 15px 0;
  }

  i {
    font-size: 1.2rem;
  }

  h2 {
    color: rgb(44, 101, 4);
    font-size: 1.3rem;
  }

  p {
    color: rgb(44, 101, 4);
    line-height: 1.4;
  }

  .grupo-formulario {
    margin-bottom: 15px;
  }

  .grupo-formulario label {
    display: block;
    /* La etiqueta ocupa su propia línea */
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
  }

  .grupo-formulario input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 16px;
  }


  .boton-abrir,
  .boton-enviar {
    background-color: #133a01;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    transition: background-color 0.3s;
    margin-top: 10px;
  }

  .boton-abrir:hover,
  .boton-enviar:hover {
    background-color: #236803ff;
  }

  .inhabilitado {
    color: rgb(255, 192, 7);
    line-height: 1.4;
  }

  .logo-verperfil {
    width: 150px;
    margin: 0 auto;
    display: block;
  }

  .container-mynews {
    overflow-x: auto;
    margin: 15px 0;
  }

  .container-mynews table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    min-width: 600px;
  }

  .container-mynews th,
  .container-mynews td {
    border: 1px solid #e0e0e0;
    padding: 10px;
    text-align: left;
    font-size: 0.9rem;
  }

  .mensaje {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
  }

  /* Mensajes */
  .mensaje,
  .error {
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 4px;
  }

  .container-mynews th {
    background: #e6f4ea;
    color: #3d3602;
    font-weight: 600;
  }

  /* Media Queries para Responsividad */
  @media (min-width: 768px) {
    .perfil-container {
      flex-direction: row;
    }

    .perfil-menu {
      width: 360px;
      min-width: 250px;
      flex-direction: column;
      border-bottom: none;
      padding: 30px 0;
      gap: 18px;
      height: 100vh;
      position: sticky;
      top: 0;

    }

    .perfil-menu button {
      text-align: left;
      padding: 14px 32px;
      font-size: 1.1rem;
      border-radius: 0 30px 30px 0;
      width: 100%;
      box-sizing: border-box;
    }

    .perfil-menu button.active,
    .perfil-menu button:hover {
      font-size: 1.2rem;
    }

    .perfil-content {
      padding: 40px 50px;
    }

    .perfil-avatar {
      width: 230px;
      margin-left: 35%;
      margin-bottom: -15px;
      margin-top: -10px;
    }

    .nombre {
      margin-left: 35%;
      font-size: 2.0rem;
      margin-bottom: -2px;
      text-align: left;
    }

    h1 {
      font-size: 2.2rem;
    }

    i {
      font-size: 1.45rem;
    }

    h2 {
      font-size: 1.6rem;
    }

    .logo-verperfil {
      width: 190px;
    }

    .container-mynews table {
      min-width: auto;
    }

    .container-mynews th,
    .container-mynews td {
      padding: 12px;
      font-size: 1rem;
    }
  }

  @media (min-width: 1200px) {
    .perfil-menu {
      width: 300px;
      min-width: 300px;
    }

    .perfil-content {
      padding: 40px 60px;
    }
  }

  @media (max-width: 767px) {
    .container-mynews table {
      font-size: 0.85rem;
      width: 100%;
      table-layout: fixed;
    }

    .container-mynews th,
    .container-mynews td {
      padding: 8px 6px;
      word-wrap: break-word;
    }

    .container-mynews th {
      font-size: 0.8rem;
    }


    /* Ocultar columnas menos importantes en móviles */
    .container-mynews .optional-column {
      display: none;
    }
  }

  @media (max-width: 480px) {

    .perfil-content {
      padding: 15px;
    }

    .perfil-avatar {
      width: 120px;
      height: 120px;
    }

    .nombre {
      font-size: 1.3rem;
    }

    h1 {
      font-size: 1.5rem;
    }

    h2 {
      font-size: 1.1rem;
    }

    .logo-verperfil {
      width: 120px;
    }

    .btn-primary {
      margin-left: 10px;
      padding: 8px 12px;
      font-size: 0.9rem;
    }

    .custom-select-wrapper {
      width: 130px;
    }

    .custom-select {
      font-size: 12px;
      padding: 5px 25px 5px 10px;
    }
  }

  /* Estilos para los modales */
  .modal1 {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    color: black;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    overflow: auto;
  }

  .modal-contenido {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 30px;
    border-radius: 8px;
    width: 90%;
    max-width: 700px;
    position: relative;
    animation: animatetop 0.3s;
  }

  @keyframes animatetop {
    from {
      top: -50px;
      opacity: 0
    }

    to {
      top: 0;
      opacity: 1
    }
  }

  .cerrar-modal {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    right: 20px;
    top: 10px;
  }

  .cerrar-modal:hover {
    color: #333;
  }
</style>
<script>
  const categoriasPermisos = {
    "Noticias": [1, 2], // IDs de permisos de noticias
    "Galería": [3, 4] // IDs de permisos de galería
    // Agrega más categorías según tus permisos
  };
</script>
