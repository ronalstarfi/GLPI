<?php
session_start();
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
if (empty($_SESSION['id'])) {
    header('location: /../fondas/views/auth/login.php');
    exit();
}
$isLoggedIn = isset($_SESSION['id']);
include(__DIR__ . '/../../config/conexion.php');


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Rol</title>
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
                        <li><a class="dropdown-item" href="/../fondas/views/pages/quienesomos.php">¿Quienes somos?</a></li>
                        <li><a class="dropdown-item" href="/../fondas/views/pages/mision.php">Mision</a></li>
                        <li><a class="dropdown-item" href="/../fondas/views/pages/vision.php">Vision</a></li>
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

    <div class="container mt-5">
        <h2>Crear Nuevo Rol</h2>
        <form id="crearRolForm" method="POST" action="/../fondas/apps/controllers_rol/procesar_usuario.php">
            <input type="text" name="proceso" value="crear_rol">
            <div class="mb-3">
                <label for="nombrerol" class="form-label">Nombre del Rol</label>
                <input type="text" class="form-control" id="nombre" name="nombrerol" required>
            </div>
            <div class="mb-3 ">
                <label for="descripcionrol" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcionrol" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Permisos</label>
                <div id="permisosContainer">
                    <?php
                    $res = mysqli_query($conexion, "SELECT id_permiso, nombre_permiso, categoria FROM permisos");
                    while ($row = mysqli_fetch_assoc($res)) {


                    ?>
                        <label>
                            <input type="checkbox" name="roles[]" value="<?php echo $row['id_permiso']; ?>">
                            <?php echo htmlspecialchars($row['nombre_permiso']); ?> (<?php echo htmlspecialchars($row['categoria']); ?>)
                        </label>

                    <?php
                    }
                    ?>
                </div>



                <button type="submit" class="btn btn-primary">Crear Rol</button>

        </form>
    </div>

</body>

<style>
    .container.mt-5 {
        /* Estilo de "tarjeta" o caja para el formulario */
        max-width: 600px;
        margin-top: 50px !important;
        padding: 40px;
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border: 1px solid #e0e0e0;
    }

    /*  Estilo del Título */
    h2 {
        color: #333;
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 10px;
        border-bottom: 2px solid #007bff;
        font-weight: 600;
    }

    /*Estilo de las Etiquetas y Campos de Formulario */
    .mb-3 {
        margin-bottom: 20px !important;
    }

    .form-label {
        color: #555;
        font-weight: 500;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {

        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
    }

    textarea.form-control {
        resize: vertical;
    }

    #permisosContainer {
        display: flex;
        flex-wrap: wrap;
        gap: 15px 25px;
        padding: 15px;
        border: 1px dashed #ced4da;
        border-radius: 8px;
        background-color: #f8f9fa;
    }

    #permisosContainer label {
        display: flex;
        align-items: center;
        gap: 4px;
        color: #333;
    }

    .btn-primary {

        background-color: #007bff;
        border-color: #007bff;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 8px;
        transition: background-color 0.3s ease, transform 0.1s ease;
        width: 100%;
        margin-top: 20px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .btn-primary:active {

        transform: translateY(1px);
    }


    input[name="proceso"] {
        display: none;
    }
</style>

</html>
