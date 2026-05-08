<?php
session_start();
$isLoggedIn = isset($_SESSION['id']);
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valores Institucionales</title>
   <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
     <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
</head>

<body class="indexp">
    <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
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
            <li><a class="dropdown-item" href="/../fondas/views/pages/quienesomos.php">¿Quienes somos?</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/mision.php">Mision</a></li>
            <li><a class="dropdown-item" href="/../fondas/views/pages/vision.php">Vision</a></li>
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
      <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
      <script src="/../fondas/assets/js/main.js"></script>
      <script src="/../fondas/assets/js/dropdown-submenu.js"></script>
<script src="/../fondas/assets/js/dropdown-submenu.js"></script>
    </nav>

  </header>
    <div class="paralelogramovl"> <h1><strong>Valores Institucionales</strong></h1> </div>

    <section class="valor flex">
        <div class="valorclum">
            <h2 class="h2v"><strong> 1.- Participación</h2></strong>
            <img src="/../fondas/assets/img/participacion.png" alt="Decreto 1">
            <hr class="valoresi">
            <p>Iniciativa de las servidoras y servidores públicos, en formar parte consciente y activa en el proceso
                 agrario socialista, sumándose a los grupos de trabajo, comisiones y actividades inherentes al sector
                  agrícola, fundamentados en el compromiso de la consolidación del nuevo modelo agrario en el país,
                  abarcando todos los niveles de acción, a fin de materializar la misión del FONDAS.</p>
        </div>
        <div class="valorclum">
            <h2 class="h2v"><strong> 2.- Eficacia y Eficiencia</h2></strong>
            <img src="/../fondas/assets/img/efectividad.png" alt="Decreto 2">
            <hr class="valoresi">
            <p>Los servidores y servidoras del FONDAS, poseen la capacidad de lograr los objetivos y metas propuestas
                 en el área agrícola, con los recursos disponibles aportados por el Gobierno Revolucionario en un tiempo 
                 predeterminado, ya sea en la planificación de la siembra por ciclos, en planes bienales propuestos por
                  el Estado venezolano o en cualquier otra misión en materia agraria que sea de su competencia.</p>
        </div>
        <div class="valorclum">
            <h2 class="h2v"> <strong>3.- Transparencia y Celeridad</h2></strong>
            <img src="/../fondas/assets/img/transpariencia(1).jpg" alt="Decreto 3">
            <hr class="valoresi">
            <p>Las servidoras y servidores del FONDAS, se caracterizan por realizar sus actos apegados a
                 la normativa legal vigente, presentándolos para su verificación con la transparencia que exige la 
                 ejecución de los mismos en materia agrícola de la administración pública, y a su vez son accesibles 
                 al conocimiento de toda persona natural o jurídica que tenga interés legítimo en el asunto, brindando
                  atención y respuesta oportuna a los requerimientos recibidos a través de las solicitudes de los
                   productores y productoras, cumpliendo con los lapsos de tiempo establecidos para ello..</p>
        </div>
    
    </section>

    <section class="valor flex">
        <div class="valorclum">
            <h2 class="h2v"><strong> 4.- Rendición de Cuentas</h2></strong>
            <img src="/../fondas/assets/img/rendimiento.jpeg" alt="Decreto 1">
            <hr class="valoresi">
            <p>FONDAS mediante un exhaustivo proceso administrativo a través de sus representantes, da cuenta de sus
                 decisiones tomadas y acciones ejecutadas en el sector agrícola, durante un período de tiempo determinado
                  ante el Ministerio del Poder Popular para la Agricultura Productiva y Tierras (MPPAPT), como su ente
                   rector, así como también frente a los productores y productoras vinculados con la institución, con 
                   los imprevistos de caso fortuito o fuerza mayor que puedan presentarse.</p>
        </div>
        <div class="valorclum">
            <h2 class="h2v"><strong> 5.- Solidaridad y Responsabilidad Social</h2></strong>
            <img src="/../fondas/assets/img//solidaridad.jpg" alt="Decreto 2">
            <hr class="valoresi">
            <p>El FONDAS sumando esfuerzos entre sus servidores y servidoras, está llamado a impulsar los cambios que 
                favorezcan el desarrollo integral de los productores y productoras que integran las comunidades de los 
                sectores agrícolas de la Nación, fundamentados principalmente en la igualdad, participación e inclusión 
                social, asegurando que los compromisos asumidos generen un impacto de valoración positivo en los sectores
                 beneficiados y especialmente en las personas que se encuentran en situación de exclusión social.</p>
        </div>
        <div class="valorclum">
            <h2 class="h2v"><strong> 6.- Buena Fe y Confianza</h2></strong>
            <img src="/../fondas/assets/img/confianza.png" alt="Decreto 3">
            <hr class="valoresi">
            <p>Los servidores y servidoras del FONDAS, tienen la buena disposición de ejecutar todas las tareas 
                desarrolladas a nivel nacional, en pro del beneficio de los productores y productoras, garantizando 
                atención financiera integral, abarcando la asistencia técnica, apoyo en la cosecha y comercialización 
                los rubros agrícolas, asegurando la retornabilidad de los recursos, para el logro de los objetivos
                 planteados por la institución orientados a trabajar con convicción y rectitud, en aras de alcanzar 
                 la seguridad y soberanía agroalimentaria de la Nación.</p>
        </div>

            <!-- Botón de ir arriba -->
<button id="btnSubir" title="Ir arriba"><i class="bi bi-caret-up"></i></button>
<script>
const btnSubir = document.getElementById('btnSubir');


// Mostrar el botón de subir solo si no estamos arriba
function toggleBtnSubir() {
  if (window.scrollY > 200) {
    btnSubir.style.display = "block";
  } else {
    btnSubir.style.display = "none";
  }
}

// Evento para subir
btnSubir.onclick = function() {
  window.scrollTo({top: 0, behavior: 'smooth'});
};

// Escuchar el scroll para mostrar/ocultar los botones según la posición
window.addEventListener('scroll', function() {
  toggleBtnSubir();
});

// Inicializar estado de los botones al cargar la página
window.addEventListener('DOMContentLoaded', function() {
  toggleBtnSubir();
});


</script>
    </section>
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
</body>

</html>
