<?php
session_start();
session_write_close(); // Libera el bloqueo de sesión en XAMPP para evitar que se quede cargando
// include(__DIR__ . '/../config/conexion.php'); // Descomentar cuando la DB exista

$pageTitle = "GLPI - Sistema de Tickets";
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle; ?></title>
  
  <!-- Estilos base traídos de la estructura -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/estilo/style.css">
  
  <!-- Iconos locales (Comentado el CDN para evitar bloqueos de red) -->
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> -->
</head>

<body class="bg-light">
  
  <!-- Navbar Principal -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">
        <i class="bi bi-ticket-detailed"></i> GLPI Tickets
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Nuevo Ticket</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Mis Tickets</a>
          </li>
          <!-- Dropdown Usuario -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i> Usuario
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">Perfil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="#">Cerrar Sesión</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenido Principal -->
  <main class="container py-5">
    
    <div class="row mb-4">
      <div class="col">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted">Bienvenido al nuevo sistema de tickets GLPI.</p>
      </div>
    </div>

    <!-- Tarjetas de Resumen (Lienzo en blanco) -->
    <div class="row g-4">
      
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body text-center">
            <div class="display-4 text-primary mb-2">
              <i class="bi bi-envelope-open"></i>
            </div>
            <h5 class="card-title">Tickets Abiertos</h5>
            <h2 class="fw-bold">0</h2>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body text-center">
            <div class="display-4 text-warning mb-2">
              <i class="bi bi-clock-history"></i>
            </div>
            <h5 class="card-title">En Proceso</h5>
            <h2 class="fw-bold">0</h2>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body text-center">
            <div class="display-4 text-success mb-2">
              <i class="bi bi-check-circle"></i>
            </div>
            <h5 class="card-title">Resueltos</h5>
            <h2 class="fw-bold">0</h2>
          </div>
        </div>
      </div>

    </div>
    
    <!-- Área de Trabajo Futura -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
            <h5 class="card-title fw-bold">Actividad Reciente</h5>
          </div>
          <div class="card-body">
            <p class="text-muted">Aún no hay tickets registrados. Aquí se mostrará la tabla de gestión próximamente.</p>
          </div>
        </div>
      </div>
    </div>

  </main>

  <!-- Footer -->
  <footer class="bg-white text-center py-4 mt-auto shadow-sm">
    <div class="container">
      <p class="text-muted mb-0">GLPI Sistema de Tickets &copy; <?php echo date('Y'); ?></p>
    </div>
  </footer>

  <!-- Scripts traídos de la estructura -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
