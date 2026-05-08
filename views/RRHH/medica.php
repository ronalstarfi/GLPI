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
  <title>CitasMedicas - Directorio de Doctores</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico" />
  <style>
    h2 {
      text-align: center;
      font-weight: 700;
      font-size: 2.8rem;
      margin-bottom: 24px;
      color: #000000ff;
      letter-spacing: 0.08em;
      text-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
    }

    /* Botones */
    .botones {
      max-width: 1080px;
      margin: 0 auto 48px;
      display: flex;
      justify-content: center;
      gap: 28px;
    }

    .botones button {
      background: linear-gradient(45deg, #133a01, #133a01);
      border: none;
      border-radius: 14px;
      color: #f9f4e7;
      font-weight: 700;
      font-size: 1.15rem;
      padding: 16px 34px;
      box-shadow: 0 12px 22px #133a01;
      cursor: pointer;
      position: relative;
      transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: hidden;
      outline-offset: 4px;
    }

    @media (max-width: 600px) {

      .botones {
        margin: 0;
        flex-direction: column;
        gap: 0px;
      }
    }

    .botones button:focus-visible {
      outline: 3px solid #133a01;
      outline-offset: 4px;
    }

    .botones button:hover:not(:disabled) {
      background: linear-gradient(45deg, #133a01, #133a01);
      box-shadow: 0 15px 28px #133a01;
      transform: translateY(-4px) scale(1.04);
    }

    .botones button:active:not(:disabled) {
      transform: translateY(-1px);
      box-shadow: 0 8px 14px rgba(162, 191, 5, 0.35);
    }

    .botones button:disabled {
      background: #e5d199;
      color: #a48e5b;
      cursor: not-allowed;
      box-shadow: none;
    }

    .botones .btn-eliminar {
      background-image: linear-gradient(45deg, #a2bf05, #a2bf05);
      color: #f9f4e7;
      box-shadow: 0 12px 22px rgba(162, 191, 5, 0.5);
    }

    .botones .btn-eliminar:hover:not(:disabled) {
      background-image: linear-gradient(45deg, #a2bf05, #a2bf05);
      box-shadow: 0 15px 28px #a2bf05;
    }

    /* Contenedor de tarjetas */
    .doctores-grid {
      max-width: 1080px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
      padding: 0 8px;
    }

    /* Tarjeta del doctor */
    .doctor-card {
      background: rgb(37, 100, 8);
      border-radius: 24px;
      width: 200px;
      padding: 28px 24px 38px;
      box-shadow: 0 6px 28px rgba(20, 29, 78, 0.22);
      text-align: center;
      cursor: pointer;
      outline-offset: 6px;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition:
        transform 0.5s cubic-bezier(0.4, 0, 0.2, 1),
        box-shadow 0.5s ease,
        background-color 0.35s ease;
      position: relative;
      overflow: hidden;
    }

    /* Animación suave "flotante" */
    .doctor-card:hover,
    .doctor-card:focus {
      transform: translateY(-14px) scale(1.06);
      box-shadow: 0 28px 60px #133a01;
      background-color: #133a01;
      z-index: 20;
    }

    .doctor-card[aria-pressed="true"] {
      box-shadow: 0 0 16px 6px rgba(162, 191, 5, 0.6);
      border: 2.5px solid rgba(162, 191, 5, 0.7);
      background-color: rgb(43, 116, 9);
      z-index: 30;
    }

    /* Imagen con sombra y animacion escala */
    .doctor-img-wrapper {
      height: 40%;
      width: 50%;
      border-radius: 50%;
      overflow: hidden;
      box-shadow: 0 10px 36px #a2bf05;
      object-fit: cover;
      transition: box-shadow 0.3s ease;
      background-color: #e4f0dd;
    }

    .doctor-card:hover .doctor-img-wrapper,
    .doctor-card:focus .doctor-img-wrapper {
      box-shadow: 0 18px 50px #a2bf05;
    }

    .doctor-img {
      align-items: center;
      position: center;
      bottom: 36px;
      width: 100%;
      object-fit: cover;
      border-radius: 50%;
      display: block;
      transition: transform 0.5s ease;
    }

    .doctor-card:hover .doctor-img,
    .doctor-card:focus .doctor-img {
      transform: scale(1.14) rotate(2deg);
    }

    .doctor-card h3 {
      font-weight: 700;
      font-size: 1.5rem;
      margin-bottom: 10px;
      color: #ffffff;
      user-select: none;
      letter-spacing: 0.05em;
    }

    .especialidad {
      font-size: 1.1rem;
      color: #ffffff;
      user-select: none;
      margin-top: -4px;
      letter-spacing: 0.02em;
    }

    /* Modal personalizado */
    .modal-doctor {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(19, 58, 1, 0.32);
      backdrop-filter: blur(10px);
      justify-content: center;
      align-items: center;
      overflow: auto;
      z-index: 4500;
      padding: 24px 16px;
      transition: background-color 0.3s ease;
    }

    .modal-doctor[aria-hidden="false"] {
      display: flex;
      animation: modalFadeIn 0.4s ease forwards;
    }

    .modal-contenido {
      background: #f9fbf7;
      border-radius: 28px;
      width: 95vw;
      max-width: 420px;
      padding: 32px 34px 28px;
      text-align: center;
      box-shadow: 0 28px 72px #133a01;
      position: relative;
      outline: none;
      animation: modalSlideUp 0.45s ease forwards;
      max-height: 80vh;
      overflow-y: auto;
      padding-bottom: 40px;
    }

    .cerrar-modal {
      position: absolute;
      top: 24px;
      right: 24px;
      background: transparent;
      border: none;
      color: #a2bf05;
      font-size: 38px;
      cursor: pointer;
      transition: color 0.3s ease;
      line-height: 1;
    }

    .cerrar-modal:hover,
    .cerrar-modal:focus {
      color: #77a801;
      outline: none;
    }

    /* Scrollbar personalizado para mejor estética */
    .modal-contenido::-webkit-scrollbar {
      width: 10px;
      background: transparent;
    }

    .modal-contenido::-webkit-scrollbar-track {
      background: #e4f0dd;
      border-radius: 12px;
      box-shadow: inset 0 0 6px rgba(19, 58, 1, 0.14);
    }

    .modal-contenido::-webkit-scrollbar-thumb {
      background: linear-gradient(170deg, #133a01 70%, #133a01);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15), 0 2px 8px rgba(19, 58, 1, 0.18);
      border: 2.5px solid #f9fbf7;
    }

    .modal-contenido::-webkit-scrollbar-thumb:hover,
    .modal-contenido::-webkit-scrollbar-thumb:active {
      background: linear-gradient(170deg, #77a801, #2c6504);
    }

    /* Firefox scrollbar */
    .modal-contenido {
      scrollbar-width: thin;
      scrollbar-color: #133a01 #e4f0dd;
    }

    .doctor-info {
      margin-bottom: 12px !important;
      padding-bottom: 0 !important;
    }

    .doctor-img-modal {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow: 0 18px 54px #133a01;
      margin: 0 auto 28px;
      transition: transform 0.4s ease;
      border: 3px solid #2c6504;
    }

    .modal-contenido h3 {
      font-weight: 700;
      font-size: 2.1rem;
      color: #133a01;
      margin-bottom: 12px;
      letter-spacing: 0.04em;
    }

    .especialidad-modal {
      font-size: 1.25rem;
      color: #133a01;
      margin-bottom: 4px !important;
      user-select: none;
      line-height: 1.2;
    }

    .modal-contenido h4 {
      font-weight: 700;
      font-size: 1.3rem;
      color: #2c6504;
      border-bottom: 3px solid #2c6504;
      padding-bottom: 10px;
      letter-spacing: 0.05em;
      margin-bottom: 8px !important;
      user-select: none;
      margin-top: 0 !important;
      padding-top: 0 !important;
    }

    .horario-text {
      font-size: 1.10rem;
      color: #2c6504;
      font-weight: 600;
      user-select: none;
      line-height: 1.3;
      margin-top: 0 !important;
    }

    /* Inputs y botones del form */
    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="tel"],
    input[type="url"] {
      width: 100%;
      padding: 14px 20px;
      margin-bottom: 18px;
      border: 2.5px solid #133a01;
      border-radius: 14px;
      font-family: 'Georama', sans-serif;
      font-size: 1.15rem;
      font-weight: 400;
      color: #133a01;
      background: #f9fef8;
      box-shadow: 0 5px 9px rgba(19, 58, 1, 0.12);
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      outline: none;
      box-sizing: border-box;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="tel"]:focus,
    input[type="url"]:focus {
      border-color: #133a01;
      box-shadow: 0 0 12px 4px rgba(19, 58, 1, 0.53);
    }

    input::placeholder {
      color: #77a801;
      opacity: 1;
    }

    label {
      display: block;
      font-weight: 600;
      color: #133a01;
      margin-bottom: 8px;
      font-size: 1.1rem;
      letter-spacing: 0.04em;
      user-select: none;
    }

    button[type="submit"] {
      background: linear-gradient(45deg, #133a01, #133a01);
      border: none;
      border-radius: 14px;
      color: #eef8ed;
      font-weight: 700;
      font-size: 1.15rem;
      padding: 16px 36px;
      box-shadow: 0 10px 20px #133a01;
      cursor: pointer;
      transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.25s ease;
    }

    button[type="submit"]:hover {
      background: linear-gradient(45deg, #3e7e03, #3e7e03);
      box-shadow: 0 14px 28px #3e7e03;
      transform: translateY(-2px);
    }

    button[type="submit"]:active {
      transform: translateY(0);
      box-shadow: 0 8px 14px #2c6504;
    }

    #modalAgregarEditar .modal-contenido {
      max-width: 360px !important;
      padding: 28px 30px !important;
      text-align: left;
      border-radius: 22px;
      box-shadow: 0 22px 46px #a2bf05;
      background: #ecf7e8;
    }

    #inputEspecialidad {
      width: 100%;
      padding: 14px 20px;
      margin-bottom: 18px;
      border: 2.5px solid #133a01;
      border-radius: 14px;
      font-family: 'Georama', sans-serif;
      font-size: 1.15rem;
      font-weight: 400;
      color: #133a01;
      background: #f9fef8;
      box-shadow: 0 5px 9px rgba(86, 144, 2, 0.15);
      transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.25s ease;
      outline: none;
      box-sizing: border-box;
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      background-image: url('data:image/svg+xml;utf8,<svg fill="%23154a1d" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>');
      background-repeat: no-repeat;
      background-position: right 1rem center;
      background-size: 1.25rem;
      cursor: pointer;
    }

    #inputEspecialidad:focus {
      border-color: #133a01;
      box-shadow: 0 0 12px 4px #133a01;
      transform: scale(1.03);
    }

    #inputEspecialidad::-ms-expand {
      display: none;
    }

    #filtroEspecialidad:focus {
      border-color: #133a01;
      box-shadow: 0 0 10px 3px #133a01;
    }
  </style>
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
              <li><a class="dropdown-item" href="/fondas/views/pages/soporte/ecosistema.php">Solicitar Soporte</a></li>
              <?php if (VerificaPermisos("ver_tickets")): ?>
                <li><a class="dropdown-item" href="/fondas/views/pages/soporte/ecosistema.php">Registro de Tickets</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
      <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
      <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
      <script src="/../fondas/assets/js/dropdown-submenu.js"></script>

    </nav>

  </header>


  <h2 style="color: #000000ff;">Directorio Médico</h2>

  <div class="botones">
    <?php if (VerificaPermisos('ver_medico')) : ?>
      <button id="btnAgregar" aria-label="Agregar Doctor">Agregar Doctor</button>
      <button id="btnEliminar" class="btn-eliminar" aria-label="Eliminar Doctor Seleccionado" disabled>Inhabilitar Seleccionado</button>
      <button id="btnVerInhabilitados" aria-label="Ver Doctores Inhabilitados">Ver Inhabilitados</button>
    <?php endif; ?>
  </div>

  <div style="max-width: 1080px; margin: 16px auto; text-align: center;">
    <input id="filtroEspecialidad" type="text" placeholder="Buscar especialidad..." style="width: 280px; padding: 10px 14px; font-size: 1rem; border-radius: 10px; border: 2px solid #273376; margin-bottom: 20px; outline: none;" autocomplete="off" />
  </div>

  <div id="contenedorCards" class="doctores-grid" role="list" aria-label="Listado de Doctores">
    <!-- Renderizado dinámico de doctores -->
  </div>


  <!-- Modal detalles -->
  <div id="modalPersonalizado" class="modal-doctor" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalTitle" tabindex="-1">
      <div class="modal-contenido">
          <button class="cerrar-modal" aria-label="Cerrar modal">&times;</button>
          <div class="doctor-info">
              <img src="" alt="" class="doctor-img-modal" loading="lazy" />
              <h3 id="modalTitle"></h3>
              <p class="especialidad-modal"></p>
            </div>
          <h4>Horario</h4>
          <p class="horario-text"></p>
        </div>
  </div>

  <!-- Modal agregar/editar -->

  <div id="modalAgregarEditar" class="modal-doctor" aria-hidden="true" role="dialog" aria-modal="true" tabindex="-1" style="background:rgba(39, 51, 118, 0.29);">
    <div class="modal-contenido">
          <button class="cerrar-modal" aria-label="Cerrar modal">&times;</button>
          <h3 id="modalTituloAgregar">Agregar</h3>
          <form id="formDoctor" enctype="multipart/form-data">
              <input type="hidden" id="indiceDoctor" />
              <label for="inputNombre">Nombre:</label><br />
              <input type="text" id="inputNombre" required style="width:100%; margin-bottom: 12px;" autocomplete="off" />
              <label for="inputApellido">Apellido:</label><br />
              <input type="text" id="inputApellido" required style="width:100%; margin-bottom: 12px;" autocomplete="off" />
              <label for="inputEspecialidad">Especialidad:</label><br />
        <input list="especialidades" id="inputEspecialidad" name="especialidad" required autocomplete="off" />
        <datalist id="especialidades">
          <option value="Enfermería">
          <option value="Medicina General">
          <option value="Pediatría">
          <option value="Odontología">
        </datalist>
              <label for="inputHorario">Horario:</label><br />
              <input type="text" id="inputHorario" placeholder="horario Lun-Vie 8:00am-04:00pm" required style="width:100%; margin-bottom: 20px;" autocomplete="off" />
              <div style="text-align:center;">
                  <button type="submit" style="padding: 12px 28px; background:#273376; color:#fff; border:none; border-radius:8px; font-weight:700; font-size:1.1rem;">Guardar</button>
                </div>
           
      </form>
        </div>
  </div>
  <!-- Modal Motivo Inhabilitar -->
  <div id="modalMotivo" class="modal-doctor" aria-hidden="true" role="dialog" aria-modal="true" tabindex="-1" style="display:none;">
    <div class="modal-contenido">
      <button id="cerrarModalMotivo" class="cerrar-modal" aria-label="Cerrar modal">&times;</button>
      <h3>Motivos por inhabilitar</h3>
      <textarea id="inputMotivo" rows="4" style="width: 100%; margin-bottom: 12px;" placeholder="Escribe el motivo aquí..." required></textarea>
      <button id="btnConfirmarInhabilitar" style="background:#A70336; color:#fff; border:none; border-radius:8px; padding: 12px 28px; font-weight:700; font-size:1.1rem;">Confirmar</button>
    </div>
  </div>

  <script>
    const imgBaseURL = "/uploads/";
    let doctores = [];
    let doctorSeleccionadoIndex = null;

    const contenedorCards = document.getElementById("contenedorCards");
    const btnEliminar = document.getElementById("btnEliminar");
    const btnAgregar = document.getElementById("btnAgregar");
    const modalPersonalizado = document.getElementById("modalPersonalizado");
    const modalAgregarEditar = document.getElementById("modalAgregarEditar");

    const modalImg = modalPersonalizado.querySelector(".doctor-img-modal");
    const modalNombre = modalPersonalizado.querySelector("h3");
    const modalEspecialidad = modalPersonalizado.querySelector(".especialidad-modal");
    const modalHorario = modalPersonalizado.querySelector(".horario-text");
    const modalCerrarBtn = modalPersonalizado.querySelector(".cerrar-modal");
    const modalAgregarCerrarBtn = modalAgregarEditar.querySelector(".cerrar-modal");

    const formDoctor = document.getElementById("formDoctor");
    const modalTitulo = document.getElementById("modalTituloAgregar");

    const inputNombre = document.getElementById("inputNombre");
    const inputApellido = document.getElementById("inputApellido");
    const inputEspecialidad = document.getElementById("inputEspecialidad");
    const inputHorario = document.getElementById("inputHorario");
    const inputIndice = document.getElementById("indiceDoctor");

    // Funciones para mostrar tabla, abrir modales ... 
    function renderTabla() {
      contenedorCards.innerHTML = "";
      doctores.forEach((doc, index) => {
        const imgPath = doc.foto ? doc.foto : '/../fondas/assets/img/doctor_default.png';

        const card = document.createElement("div");
        card.className = "doctor-card";
        card.setAttribute("tabindex", "0");
        card.setAttribute("role", "listitem");
        card.setAttribute("aria-pressed", "false");

        card.innerHTML = `
        <div class="doctor-img-wrapper">
          <img src='/../fondas/assets/img/doctor_default.png' alt="Doctor ${doc.nombre}" class="doctor-img" loading="lazy" />
        </div>
        <h3>${doc.nombre}</h3>
        <p class="especialidad">${doc.especialidad}</p>
      `;

        card.addEventListener("click", () => {
          doctorSeleccionadoIndex = index;
          abrirModalDetalles(doc);
          if (btnEliminar) {
            btnEliminar.disabled = false;
          }
          limpiarSelections();
          card.setAttribute("aria-pressed", "true");
        });

        card.addEventListener("keydown", e => {
          if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            card.click();
          }
        });

        contenedorCards.appendChild(card);
      });
      if (btnEliminar) {
        if (doctorSeleccionadoIndex === null) {
          btnEliminar.disabled = true;
        }
      }
    }

    function limpiarSelections() {
      const cards = document.querySelectorAll(".doctor-card");
      cards.forEach(c => c.setAttribute("aria-pressed", "false"));
    }

    function abrirModalDetalles(doctor) {
      const imgPath = doctor.foto ? doctor.foto : '/../fondas/assets/img/doctor_default.png';

      modalImg.src = imgPath;
      modalImg.alt = `Doctor ${doctor.nombre}`;
      modalNombre.textContent = doctor.nombre;
      modalEspecialidad.textContent = doctor.especialidad;
      modalHorario.textContent = doctor.horario;

      modalPersonalizado.style.display = "flex";
      modalPersonalizado.setAttribute("aria-hidden", "false");

      modalPersonalizado.querySelector(".modal-contenido").focus();
    }


    // Eventos cierre de modales
    modalCerrarBtn.onclick = () => {
      modalPersonalizado.style.display = "none";
      modalPersonalizado.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
    };

    modalAgregarCerrarBtn.onclick = () => {
      modalAgregarEditar.style.display = "none";
      modalAgregarEditar.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
    };
    if (btnAgregar) {
      btnAgregar.onclick = () => {
        modalTitulo.textContent = "Agregar Doctor";
        formDoctor.reset();
        inputIndice.value = "";
        modalAgregarEditar.style.display = "flex";
        modalAgregarEditar.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
        inputNombre.focus();
      };
    }
    if (btnEliminar) {
      btnEliminar.onclick = async () => {
        if (doctorSeleccionadoIndex === null) {
          alert("Selecciona un doctor primero.");
          return;
        }
      
      const doctor = doctores[doctorSeleccionadoIndex];

      if (!doctor.nombre) {
        alert("Error: doctor no tiene nombre.");
        return;
      }


      if (confirm(`¿Seguro que quieres eliminar al doctor ${doctor.nombre}?`)) {
        try {
          const res = await fetch('/../fondas/views/RRHH/eliminar_doctor.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({
              nombre: doctor.nombre
            })
          });
          const result = await res.json();

          if (res.ok && result.status === 'ok') {
            alert('Doctor eliminado exitosamente');
            doctores.splice(doctorSeleccionadoIndex, 1);
            doctorSeleccionadoIndex = null;
              btnEliminar.disabled = true;
            renderTabla();
          } else {
            alert('Error al eliminar doctor: ' + (result.error || 'Error desconocido'));
          }
        } catch (error) {
          alert('Error en la comunicación con el servidor');
          console.error(error);
        }
      }
    }
    };

    formDoctor.onsubmit = async (e) => {
      e.preventDefault();

      const nombre = inputNombre.value.trim();
      const apellido = inputApellido.value.trim();
      const especialidad = inputEspecialidad.value.trim();
      const horario = inputHorario.value.trim();

      if (!(nombre && apellido && especialidad && horario)) {
        alert("Por favor rellena todos los campos.");
        return;
      }

      let formData = new FormData();
      formData.append('nombre', nombre + " " + apellido);
      formData.append('especialidad', especialidad);
      formData.append('horario', horario);

      try {
        const res = await fetch('/../fondas/views/RRHH/guardar_doctor.php', {
          method: 'POST',
          body: formData
        });

        const result = await res.json();

        if (res.ok && result.status === 'ok') {
          alert('Doctor guardado exitosamente');
          modalAgregarEditar.style.display = "none";
          modalAgregarEditar.setAttribute("aria-hidden", "true");
          document.body.style.overflow = "";

          location.reload();

        } else {
          alert('Error guardando doctor: ' + (result.error || 'Error desconocido'));
        }
      } catch (error) {
        alert('Error en la comunicación con el servidor');
        console.error(error);
      }
    };

    [modalPersonalizado, modalAgregarEditar].forEach(modal => {
      modal.addEventListener("click", e => {
        if (e.target === modal) {
          modal.style.display = "none";
          modal.setAttribute("aria-hidden", "true");
          document.body.style.overflow = "";
        }
      });
    });

    document.addEventListener("keydown", e => {
      if (e.key === "Escape") {
        [modalPersonalizado, modalAgregarEditar].forEach(modal => {
          if (modal.style.display === "flex") {
            modal.style.display = "none";
            modal.setAttribute("aria-hidden", "true");
            document.body.style.overflow = "";
          }
        });
      }
    });

    async function cargarDoctores() {
      try {
        const res = await fetch('/../fondas/views/RRHH/obtener_doctores.php');
        if (!res.ok) throw new Error('Error al obtener datos');
        doctores = await res.json();
        renderTabla();
      } catch (e) {
        alert('Error cargando lista de doctores');
        console.error(e);
      }
    }

    cargarDoctores();
    const filtroEspecialidadInput = document.getElementById("filtroEspecialidad");

function renderTabla() {
  const filtro = filtroEspecialidadInput.value.toLowerCase();
  contenedorCards.innerHTML = "";

  const doctoresFiltrados = doctores.filter(doc => 
    doc.especialidad.toLowerCase().includes(filtro)
      );

      doctoresFiltrados.forEach((doc, index) => {
        // el resto del código de renderizado igual, con además index relativo del filtro
        const imgPath = doc.foto ? doc.foto : '/../fondas/assets/img/doctor_default.png';

        const card = document.createElement("div");
        card.className = "doctor-card";
        card.setAttribute("tabindex", "0");
        card.setAttribute("role", "listitem");
        card.setAttribute("aria-pressed", "false");

        card.innerHTML = `
      <div class="doctor-img-wrapper">
        <img src='/../fondas/assets/img/doctor_default.png' alt="Doctor ${doc.nombre}" class="doctor-img" loading="lazy" />
      </div>
      <h3>${doc.nombre}</h3>
      <p class="especialidad">${doc.especialidad}</p>
    `;

    card.addEventListener("click", () => {
      doctorSeleccionadoIndex = doctores.indexOf(doc); // índice real en doctores
      abrirModalDetalles(doc);
      btnEliminar.disabled = false;
      limpiarSelections();
      card.setAttribute("aria-pressed", "true");
    });

    card.addEventListener("keydown", e => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        card.click();
      }
    });


    contenedorCards.appendChild(card);
  });

  if (doctorSeleccionadoIndex === null) {
 if (btnEliminar) {
    btnEliminar.disabled = true;
 }
  }
}

   // Evento para filtrar en tiempo real
filtroEspecialidadInput.addEventListener("input", () => {
  doctorSeleccionadoIndex = null;
  
 if (btnEliminar) {
  btnEliminar.disabled = true;
 }
  renderTabla();
});
// Referencias al modal motivos
const modalMotivo = document.getElementById("modalMotivo");
const btnConfirmarInhabilitar = document.getElementById("btnConfirmarInhabilitar");
const cerrarModalMotivo = document.getElementById("cerrarModalMotivo");
const inputMotivo = document.getElementById("inputMotivo");

// Modificar evento click del btnEliminar para abrir modal
btnEliminar.onclick = () => {
  if (doctorSeleccionadoIndex === null) {
    alert("Selecciona un doctor primero.");
    return;
  }
  // Abrir modal motivos
  inputMotivo.value = ""; // limpiar textarea
  modalMotivo.style.display = "flex";
  modalMotivo.setAttribute("aria-hidden", "false");
  inputMotivo.focus();
};

// Cerrar modal al presionar botón de cerrar
cerrarModalMotivo.onclick = () => {
  modalMotivo.style.display = "none";
  modalMotivo.setAttribute("aria-hidden", "true");
};

// Cerrar modal al clicar fuera del contenido
modalMotivo.addEventListener("click", (e) => {
  if (e.target === modalMotivo) {
    modalMotivo.style.display = "none";
    modalMotivo.setAttribute("aria-hidden", "true");
  }
});

// Confirmar inhabilitación con motivo
btnConfirmarInhabilitar.onclick = async () => {
  const motivo = inputMotivo.value.trim();
  if (!motivo) {
    alert("Por favor escribe el motivo para inhabilitar al doctor.");
    inputMotivo.focus();
    return;
  }

  const doctor = doctores[doctorSeleccionadoIndex];
  if (!doctor.nombre) {
    alert("Error: doctor no tiene nombre.");
    return;
  }

  if (confirm(`¿Seguro que quieres inhabilitar a ${doctor.nombre}?`)) {
    try {
      const response = await fetch('/../fondas/views/RRHH/eliminar_doctor.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          nombre: doctor.nombre,
          motivo: motivo
        })
      });

      const result = await response.json();
      if (response.ok && result.status === 'ok') {
        alert('Doctor inhabilitado exitosamente.');
        doctores.splice(doctorSeleccionadoIndex, 1);
        doctorSeleccionadoIndex = null;
        btnEliminar.disabled = true;
        renderTabla();
      } else {
        alert('Error al inhabilitar doctor: ' + (result.error || 'Error desconocido'));
      }
    } catch (error) {
      alert('Error en la comunicación con el servidor');
      console.error(error);
    }
  }

  modalMotivo.style.display = "none";
  modalMotivo.setAttribute("aria-hidden", "true");
};
document.getElementById('btnVerInhabilitados').addEventListener('click', () => {
     window.location.href = '/../fondas/views/RRHH/ver-inhabilitados.php';
});

  </script>
         
                  
                  
</body>
</html>
