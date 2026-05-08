<?php
session_start();
$isLoggedIn = isset($_SESSION['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Organigrama</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet" />
</head>
<body class="gris">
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
          <a class="nav-link">Soporte</a>
        </li>

          <li class="nav-item dropdown">
            <a class="nav-link" href="/../fondas/views/pages/manuales.php" id="institucionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
              <li><a class="dropdown-item" href="ver_perfil.php"><i class="bi bi-file-person-fill"></i> Ver Perfil</a></li>
              <li><a href="/../fondas/apps/controllers_login/controlador_cerrar_sesion.php" class="dropdown-item">
                  <i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
              <hr class="usermenú linea">
              <li><a class="dropdown-item" href="#">Solicitar Soporte</a></li>
              <li><a class="dropdown-item" href="#">Reporte de Errores</a></li>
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
<main>
        <!-- Botón de ir arriba -->
<button id="btnSubir" title="Ir arriba">⮝</button>
<script>
  // Mostrar u ocultar el botón según el scroll
  window.onscroll = function() {
    let btn = document.getElementById("btnSubir");
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
      btn.style.display = "block";
    } else {
      btn.style.display = "none";
    }
  };

  // Al hacer clic, vuelve arriba suavemente
  document.getElementById('btnSubir').onclick = function() {
    window.scrollTo({top: 0, behavior: 'smooth'});
  };
</script>

<div class="contenedor-wrapper">

    <div class="paralelogramo"><h1 id="organigrama"><strong>ORGANIGRAMA GENERAL</strong></h1></div>

    <div class="organigrama">

    <div class="nivel1">
        <div class="nodo">
        <h2 >DIRECTORIO</h2>
        </div>
        <div class="nodo">
        <h2>AUDITORÍA INTERNA</h2>
        </div>
        <hr class="vertical-line">
        <hr class="horizontal-line">
        <div class="nodo">
        <h2 >PRESIDENCIA</h2>
        </div>
    </div>

    <h5>Nivel Superior</h5>
    <hr class="linea">
    <h5>Nivel de Asesoría y Apoyo</h5>

    <div class="nivel2">
        <div class="nodo">
        <h2>OFICINA DE PLANIFICACIÓN Y PRESUPUESTO</h2>
        </div>
        <div class="nodo">
        <h2>CONSULTORÍA JURÍDICA</h2>
        </div>
        <div class="nodo">
        <h2>OFICINA DE GESTIÓN HUMANA</h2>
        </div>
        <div class="nodo">
        <h2>OFICINA DE GESTIÓN ADMINISTRATIVA</h2>
        </div>
        <div class="nodo">
        <h2>OFICINA DE GESTIÓN COMUNICACIONAL</h2>
        </div>
        <div class="nodo">
        <h2 style="font-size: 24px; margin-bottom: 60px;">OFICINA DE TECNOLOGÍA DE LA INFORMACIÓN Y LA COMUNICACIÓN</h2>
        </div>
        <div class="nodo">
        <h2>OFICINA DE ATENCIÓN CIUDADANA</h2>
        </div>
    </div>

    <div class="conectoresnivel2">
      <hr class="lineanivel2">
      <hr class="lineanivel2">
      <hr class="lineanivel2">
      <hr class="lineanivel2">
    </div>

    <hr class="linea">
    <h5>Nivel Sustantivo</h5>

    <div class="nivel3 piso1">
        <div class="nodo">
        <h2>GERENCIA GENERAL</h2>
        </div>
    </div>

    <div class="conexionnivel3">
        <hr class="lineanivel3">
    </div>

    <div class="Verticales">
        <hr class="verticales">
        <hr class="verticales">
        <hr class="verticales">
        <hr class="verticales">
    </div>  

    <div class="nivel3 piso2">
        <div class="nodo">
        <h2>GERENCIA DE FINANCIAMIENTO</h2>
        </div>
        <div class="nodo">
        <h2>GERENCIA DE PRODUCCIÓN</h2>
        </div>
        <div class="nodo">
        <h2 style="font-size: 21px; margin-bottom: 60px;">GERENCIA DE LOGÍSTICA / DISTRIBUCIÓN Y COMERCIALIZACIÓN </h2>
        </div>
        <div class="nodo">
        <h2>GERENCIA DE COBRANZA</h2>
        </div>
    </div>

    <hr class="linea">
    <h5>Nivel Operativo Desconcentrado <br> Funcionalmente</h5>

    <div class="conectoresnivel4">
        <hr class="lineanivel4">
        <hr class="lineanivel4">
        <hr class="lineanivel4">
        <hr class="lineanivel4">
        <hr class="lineanivel4">
        <hr class="lineanivel4">
    </div>

    <div class="nivel3 piso1">
    <div class="nodo">
        <h2 id="nivel4">24 COORDINACIONES ESTADALES</h2>
    </div>
    </div>

    </div>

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




  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

    
</body>

</html>
</main>

<style>

#organigrama {
  margin-left: 70px;
  font-size: 50px;
  margin-top: 30px;
}

.organigrama {
  width: 1300px;
  margin: 0 auto;
  transform-origin: top left;
  position: relative;
}

.organigrama-wrapper {
  width: 100%;
  overflow-x: auto;
  padding: 20px 0;
}

.nivel1 {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 40px 0;
}

.nodo {
  background-color: rgb(84, 146, 1);
  padding: 2%;
  text-align: center;
  width: 335px;
  height: 115px;
  box-sizing: border-box;
  overflow: hidden;
  overflow-x: hidden;
  border-radius: 8px;
  box-shadow: 3px 3px 2px rgba(0, 0, 0, 0.67);
  z-index: 2;
}

.nivel1 .nodo h2 { 
  font-size: 38px;
}

/*Centrar Directorio y Presidencia*/
.nivel1 .nodo:nth-child(odd) h2 { 
  margin-top: 10px;
}

/*Centrar Auditoria Interna*/
.nivel1 .nodo:nth-child(2) h2 { 
  margin-top: -10px;
}

/*Nodo de Directorio*/
.nivel1 .nodo:first-child {
  margin-right: 1%;
  margin: 20px 0;
}

/*Nodo de Auditoria Interna*/
.nivel1 .nodo:nth-child(2) {
  margin-left: 52%;
  overflow: hidden;
  box-sizing: border-box;
}  

/*Nodo de Presidencia*/
.nivel1 .nodo:last-child {
  margin-right: 1%;
  margin: 20px 0;
}


/*Lines Conectoras*/
.linea {
  width: 100%;
  border-top: 5px dotted rgb(19, 58, 1);
}

.vertical-line, 
.horizontal-line {
  border: 0;
  position: absolute;
  border-top: 4px solid rgb(19, 58, 1);
  z-index: -1;
}

.vertical-line {
  transform: rotate(90deg);
  top: 785px;
  left: calc(622px - 50%);
  width: 104%;
}

.horizontal-line {
  top: 198px;
  left: calc(50% - 0px);
  width: 180px;
}

/*Lineas Nivel 2*/

.conectoresnivel2 {
  position: absolute;
  padding: 20px;
  left: 510px;
  top: 608px;
}

.conectoresnivel2 .lineanivel2 {
  border-color: rgb(19, 58, 1);
  margin-bottom: 174px;
  width: 244px;
}

.conectoresnivel2 .lineanivel2:nth-child(4) {
  width: 117px;
}

/*Lineas Nivel 3*/
.conexionnivel3 {
  position: relative;
  margin-top: -23px;
}

.lineanivel3 {
  width: 76.6%;
  border-top: 4px solid rgb(19, 58, 1);
  margin-left: 13%;
}

.Verticales{
  position: absolute;
  transform: rotate(90deg);
  display: grid;
  grid-template-columns: repeat(1, 1fr);
  gap: 293.5px; 
  right: 20px;
  left: 50%;
  top: 1456px;
  margin-left: -600px;
}

.verticales {
  margin-left: 120px;
  border-color: rgb(19, 58, 1);
  z-index: -1;
}

/*Lineas del Nivel 4*/
.conectoresnivel4 {
  position: absolute;
  padding: 0;
}

.lineanivel4 {
  border-top: 4px solid rgb(19, 58, 1);
  margin: 0;
  padding: 0;
  position: absolute;
}

.conectoresnivel4 .lineanivel4:nth-child(1) {
  transform: rotate(90deg);
  width: 385px;
  top: -86px;
  left: 130px;
}

.conectoresnivel4 .lineanivel4:nth-child(2) {
  width: 45px;
  top: 104px;
  left: 324px;
}

.conectoresnivel4 .lineanivel4:nth-child(3) {
  width: 40px;
  top: 86px;
  left: 351px;
  transform: rotate(90deg);
}

.conectoresnivel4 .lineanivel4:nth-child(4) {
  width: 92px;
  top: 105px;
  left: 349px;
  transform: rotate(60deg);
}

.conectoresnivel4 .lineanivel4:nth-child(5) {
  width: 40px;
  top: 123px;
  left: 398px;
  transform: rotate(90deg);
}

.conectoresnivel4 .lineanivel4:nth-child(6) {
  width: 64px;
  top: 102px;
  left: 417px;
}

/*Fin de las lineas Conectoras*/

h5 {
  margin-left: 12px;
  color: rgb(45, 38, 7);

}

/*Nievel 2*/
.nivel2 {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  justify-items: center;
  gap: 20px;
}

.nivel2 .nodo{
  margin: 20px;
  margin-left: 20px;
}

/*Nodos de la  izquierda*/
.nivel2 .nodo:nth-child(odd) {
  margin-right: -60px;
}

/*Nodos de la Derecha*/
.nivel2 .nodo:nth-child(even) {
  margin-left: -60px;
}

/*Centrado de las letras*/
.nivel2 .nodo:nth-child(1) h2 {
  margin-bottom: 38px;
  font-size: 26px;
  padding: 0%;
}

.nivel2 .nodo:nth-child(4) h2,
.nivel2 .nodo:nth-child(5) h2,
.nivel2 .nodo:nth-child(7) h2 {
  margin-top: 10px;
  font-size: 28px;
  padding: 0%;
}

.nivel2 .nodo:nth-child(2) h2,
.nivel2 .nodo:nth-child(3) h2 {
  margin-top: 6px;
}

/*Nivel 3*/

.nivel3 {
  align-items: center;
  margin: 40px;
}

.nivel3.piso2 {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin: 40px 0;
}

/*Genrencia General*/
.piso1 .nodo {
  margin: 0 36%;
}

.nivel3 .nodo h2 {
  margin-top: -7px;
}

/*Nivel 4*/
#nivel4 {
  margin-top: -19px;
  font-size: 29px;
}  

/* Media queries para escalar en dispositivos pequeños */
@media (max-width: 1300px) {
  .organigrama {
    transform: scale(0.9);
  }
}

@media (max-width: 1150px) {
  .organigrama {
    transform: scale(0.8);
  }
}

@media (max-width: 1000px) {
  .organigrama {
    transform: scale(0.7);
  }
}

@media (max-width: 460px) {
  .organigrama {
    transform: scale(1);
  }

  .contenedor-wrapper {
    overflow: auto;
  }

  #organigrama{
        margin-top: 13px;
        font-size: 28px;
        margin-left: 30px;
    }
}
</style>
