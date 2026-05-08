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
  <title>Página Principal</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet" />
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
</head>
<body class="indexp">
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
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/news/galeria">Galerías</a></li>
          <li class="nav-item"><a class="nav-link" href="/../fondas/views/pages/contactanos.php">Contáctanos</a></li>

        <?php
        } else { ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Prensa
            </a>
            <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
              <li><a class="dropdown-item" href="/../fondas/views/news/noticias.php">Noticias</a></li>
              <li><a class="dropdown-item" href="/../fondas/views/news/galeria">Galerías</a></li>
              <li><a class="dropdown-item" href="/../fondas/views/pages/contactanos.php">Contáctanos</a></li>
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
                  <li><a class="dropdown-item" href="/../fondas/views/RRHH/medica.php">Información Médicina-General</a></li>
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
<main>

  <div class="paralelogramo"> <h1 style="font-size: 61px; margin-top: 20px; margin-left: 90px;"><strong>¿Quiénes somos?</strong></h1> </div>

    <p class="texto2">
Organismo adscrito al Ministerio del Poder Popular para la Agricultura Productiva y Tierras (MPPAPT), 
dedicado al financiamiento y acompañamiento técnico de pequeños y medianos productores y productoras 
del sector agrario, así como también a las Organizaciones de Base del Poder Popular, a fin de promover
 la inclusión social y garantizar la soberanía y seguridad alimentaria de la Nación. </p>
 </section>


 <div class="imgparalelogramo">
      <div class="paralelogramo2"></div>
      <div class="paralelogramo3"></div>
      <div class="paralelogramo4"></div>
</div>

<!--
  <section class="imagenes container flex">
    <div class="columnasm"><img src="/../fondas/assets/img/veneco.jpg" alt="Somos 1" /></div>
    <div class="columnasm"><img src="/../fondas/assets/img/somos2.png" alt="Somos 2" /></div>
    <div class="columnasm"><img src="/../fondas/assets/img/somos3.png" alt="Somos 3" /></div>
  </section>--> 
  <section class="contenido container flex">
    <article class="column1">
      
<p>Dentro de este marco en fecha 28 de Enero de 2008, se publicó en la Gaceta Oficial de la República 
  Bolivariana de Venezuela el Decreto-Ley N° 5837 denominado “Ley de Supresión y Liquidación del 
  “FONDO DE DESARROLLO AGROPECUARIO, PESQUERO, FORESTAL Y AFINES, FONDAFA”,
  <span class="dots">...</span>
  <span class="more-text" style="display:none;">  mediante el cual se 
  resuelve que el FONDAFA, debido a la estructura y esquema legal que regía su accionar, impedía 
  atender de manera eficaz y eficiente las actividades que desarrollan las nuevas organizaciones 
  sociales. Por tanto, la exposición de motivos de este decreto demuestra como un hecho innegable 
  que las instituciones financieras y empresas del Estado fueron concebidas de acuerdo a patrones 
  mercantiles, tanto en sus mecanismos de producción, como de distribución y de consumo. En 
  consecuencia, su razón de ser se centró en la ganancia individual tal como lo harían otras 
  instituciones financieras o empresas del sector privado, sin tomar en consideración el nuevo 
  enfoque socialista del Gobierno Revolucionario con la puesta en marcha del PLAN ESTRATÉGICO NACIONAL
   SIMÓN BOLÍVAR 2007-2013, plan que indica las líneas estratégicas y de acción coordinada con el 
   Estado Venezolano sobre la base del ordenamiento jurídico vigente.
   </span>
    </p>
    <button class="leer-mas-btn">Leer más...</button>
  </article>

    <article class="column2">
      
<p>En este sentido, se suprime FONDAFA y nace FONDAS, mediante Decreto Nº 5.838, con Rango, Valor 
  y Fuerza de Ley de Creación del Fondo para el Desarrollo Agrario Socialista (FONDAS) publicado en 
  Gaceta Oficial de la República Bolivariana de Venezuela N° 38.863, 
  <span class="dots">...</span>
  <span class="more-text" style="display:none;"> de fecha 01 de febrero de 2008, 
  el cual tiene por objeto la creación de un “instituto autónomo con personalidad jurídica, patrimonio
   propio, distinto e independiente de la República Bolivariana de Venezuela, como ente de gestión de 
   la política y plan nacional de financiamiento del sector agrario y afines; dirigido a la 
   construcción del socialismo; con autonomía funcional, técnica, financiera, organizativa y 
   operativa; que brinde apoyo financiero a los sectores vegetal, animal, forestal, acuícola y 
   pesquero entre otros”. Además, el Decreto menciona que el FONDAS se fundamenta en el carácter 
   eminentemente social de las actividades agrarias, desarrollándose como ejes axiológicos 
   transversales; la soberanía alimentaria, la satisfacción de las necesidades de la población y su 
   desarrollo sustentable y sostenible, mediante la articulación con los distintos entes adscritos al 
   Ministerio del Poder Popular para la Agricultura y Tierras.
   </span>
    </p>
    <button class="leer-mas-btn">Leer más...</button>
  </article>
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
  document.querySelectorAll('.leer-mas-btn').forEach(button => {
  button.addEventListener('click', () => {
    const article = button.closest('article');
    const dots = article.querySelector('.dots');
    const moreText = article.querySelector('.more-text');

    if (moreText.style.display === 'none') {
      moreText.style.display = 'inline';
      dots.style.display = 'none';
      button.textContent = 'Leer menos';
    } else {
      moreText.style.display = 'none';
      dots.style.display = 'inline';
      button.textContent = 'Leer más';
    }
  });
});
</script>
  </section>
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




  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

</body>

</html>
