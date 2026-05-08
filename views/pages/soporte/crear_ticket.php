<?php
session_start();
include(__DIR__ . '/../../../apps/controllers_rol/funtciones.php');
if (empty($_SESSION['id'])) {
  header('location: /../fondas/views/auth/login.php');
  exit();
}
$isLoggedIn = isset($_SESSION['id']);
include(__DIR__ . '/../../../config/conexion.php');

// Obtener el nombre y apellido del usuario desde la sesión
$id_usuario = $_SESSION['id'];
$sql = "SELECT nombre, apellido FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$stmt->bind_result($nombre, $apellido);
$stmt->fetch();
$stmt->close();

// Fetch tickets of the current user
$sql_tickets = "SELECT id_ticket, asunto, estado, fecha_creacion FROM supp_tickets WHERE id_usuario_solicitante = ? ORDER BY fecha_creacion DESC";
$stmt_tickets = $conexion->prepare($sql_tickets);
$stmt_tickets->bind_param("i", $id_usuario);
$stmt_tickets->execute();
$tickets_result = $stmt_tickets->get_result();
$stmt_tickets->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soporte Técnico - FONDAS</title>
  <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
  <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    .soporte-container { padding: 40px 15px; margin-top: 20px; font-family: 'Georama', sans-serif;}
    .card-soporte { 
      border-radius: 20px; 
      border: none; 
      box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
      margin-bottom: 30px; 
    }
    .card-header-form { 
      background-color: #d1121d; 
      color: white; 
      border-radius: 20px 20px 0 0 !important; 
      padding: 15px 20px; 
    }
    .card-header-table { 
      background: linear-gradient(90deg, #123b01 100%);
      color: white; 
      border-radius: 20px 20px 0 0 !important; 
      padding: 15px 20px; 
    }
    .estado-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.85em; font-weight: bold; }
    .estado-pendiente { background-color: #ffc107; color: #000; }
    .estado-en_proceso { background-color: #17a2b8; color: #fff; }
    .estado-resuelto { background-color: #28a745; color: #fff; }
    .estado-no_resuelto { background-color: #d1121d; color: #fff; }
    
    /* Botón Submit al estilo institucional */
    .btn-enviar-ticket {
        background-color: #2d6504;
        color: #ffffff;
        padding: 12px 20px;
        font-size: 1.15rem;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: transform 0.25s, filter 0.3s;
    }
    .btn-enviar-ticket:hover {
        filter: brightness(85%);
        transform: scale(1.05);
        color: #ffffff;
    }
  </style>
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
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="/../fondas/views/RRHH/gestion-humana.php">Volver a Intranet</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link" href="#" id="institucionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i> Mi Perfil
          </a>
          <ul class="dropdown-menu" aria-labelledby="institucionDropdown">
            <li><a class="dropdown-item" href="/../fondas/views/RRHH/ver_perfil.php"><i class="bi bi-file-person-fill"></i> Ver Perfil</a></li>
            <li><a href="/../fondas/apps/controllers_login/controlador_cerrar_sesion.php" class="dropdown-item">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
          </ul>
        </li>
      </ul>
      <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
    </nav>
  </header>

  <div class="container soporte-container animate__animated animate__fadeIn">
    <div class="row">
      <!-- Columna Izquierda: Formulario -->
      <div class="col-md-5">
        <div class="card card-soporte">
          <div class="card-header card-header-form">
            <h4 class="mb-0"><i class="bi bi-headset"></i> Generar Nuevo Ticket</h4>
          </div>
          <div class="card-body" style="padding: 30px;">
            
            <?php if (isset($_SESSION['error_ticket'])): ?>
              <div class="alert alert-danger" style="background-color: #f8dbdd; border-left: 5px solid #d1121d; color: #d1121d;" role="alert">
                <?= $_SESSION['error_ticket']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php unset($_SESSION['error_ticket']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['success_ticket'])): ?>
              <div class="alert alert-success" style="background-color: #d4edda; border-left: 5px solid #28a745; color: #155724;" role="alert">
                <?= $_SESSION['success_ticket']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php unset($_SESSION['success_ticket']); ?>
            <?php endif; ?>

            <form action="/../../fondas/apps/controllers_soporte/guardar_ticket.php" method="POST">
              <div class="mb-3">
                <label for="asunto" class="form-label" style="font-weight: 600; color: #313131;">Asunto u Opción de Servicio</label>
                <input type="text" class="form-control" style="border-radius: 8px;" id="asunto" name="asunto" placeholder="Ej: Falla de red, PC no enciende, etc." required>
              </div>
              <div class="mb-4">
                <label for="descripcion" class="form-label" style="font-weight: 600; color: #313131;">Descripción Detallada</label>
                <textarea class="form-control" style="border-radius: 8px;" id="descripcion" name="descripcion" rows="5" placeholder="Explique brevemente el problema que presenta su equipo o sistema..." required></textarea>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn-enviar-ticket">
                  <i class="bi bi-send-fill"></i> Enviar Solicitud
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Columna Derecha: Historial de Tickets -->
      <div class="col-md-7">
        <div class="card card-soporte">
          <div class="card-header card-header-table">
            <h4 class="mb-0"><i class="bi bi-clock-history"></i> Mis Solicitudes de Soporte</h4>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive" style="border-radius: 0 0 20px 20px; overflow: hidden;">
              <table class="table table-hover mb-0" style="color: #313131;">
                <thead class="table-light">
                  <tr>
                    <th># Ticket</th>
                    <th>Asunto</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($tickets_result->num_rows > 0): ?>
                    <?php while($row = $tickets_result->fetch_assoc()): ?>
                      <!-- Parseo de estado y badge -->
                      <?php 
                        $badgeClass = "estado-pendiente";
                        $estadoNom = "Pendiente";
                        if ($row['estado'] == 'en_proceso') { $badgeClass = 'estado-en_proceso'; $estadoNom = 'En Proceso'; }
                        if ($row['estado'] == 'resuelto') { $badgeClass = 'estado-resuelto'; $estadoNom = 'Resuelto'; }
                        if ($row['estado'] == 'no_resuelto') { $badgeClass = 'estado-no_resuelto'; $estadoNom = 'No Resuelto'; }
                      ?>
                      <tr>
                        <td><strong>#<?= str_pad($row['id_ticket'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                        <td><?= htmlspecialchars($row['asunto']) ?></td>
                        <td><?= date('d/m/Y h:i A', strtotime($row['fecha_creacion'])) ?></td>
                        <td><span class="estado-badge <?= $badgeClass ?>"><?= $estadoNom ?></span></td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">No has generado ninguna solicitud de soporte.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="/../fondas/assets/js/main.js"></script>
</body>
</html>
