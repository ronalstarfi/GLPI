<?php
session_start();
date_default_timezone_set('America/Caracas');
if (empty($_SESSION['id'])) {
    header('location: /../fondas/views/auth/login.php');
    exit();
}
include(__DIR__ . '/../../../apps/controllers_rol/funtciones.php');
include(__DIR__ . '/../../../config/conexion.php');
$isLoggedIn = isset($_SESSION['id']);

// Obtenemos los valores de nombre y apellido como en el perfil
$id_usuario = $_SESSION['id'];
$nombreQuery = $conexion->query("SELECT nombre, apellido FROM usuarios WHERE id = '$id_usuario'");
$datos_user = $nombreQuery->fetch_assoc();

// Obtenemos los tickets del usuario
$sql_tickets = "SELECT id_ticket, asunto, captura_ruta, estado, fecha_creacion FROM supp_tickets WHERE id_usuario_solicitante = ? ORDER BY fecha_creacion DESC";
$stmt_tickets = $conexion->prepare($sql_tickets);
$stmt_tickets->bind_param("i", $id_usuario);
$stmt_tickets->execute();
$tickets_result = $stmt_tickets->get_result();
$stmt_tickets->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecosistema de Soporte FONDAS</title>
    <!-- Bootstrap CSS -->
    <link href="/../fondas/assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Georama:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Main Style -->
    <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
    
    <style>
        body { font-family: 'Georama', sans-serif; background-color: #f4f6f9; }
        .ecosystem-nav {
            background: linear-gradient(135deg, #123b01 0%, #2d6504 100%);
            border-radius: 15px;
            padding: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .ecosystem-nav .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .ecosystem-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }
        .ecosystem-nav .nav-link.active {
            color: #123b01;
            background: #FFC907;
            box-shadow: 0 4px 10px rgba(255, 201, 7, 0.4);
        }
        .card-eco {
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .card-header-eco {
            background: #d1121d;
            color: white;
            font-weight: bold;
            border-radius: 20px 20px 0 0 !important;
        }

        /* --- Estilos Tickets --- */
        .estado-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.85em; font-weight: bold; }
        .estado-pendiente { background-color: #ffc107; color: #000; }
        .estado-en_proceso { background-color: #17a2b8; color: #fff; }
        .estado-resuelto { background-color: #28a745; color: #fff; }
        .estado-no_resuelto { background-color: #d1121d; color: #fff; }
        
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

        /* --- Estilos del Navbar Global --- */
        .ecosystem-top-nav {
            background: linear-gradient(135deg, #123b01 0%, #2d6504 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 10px 0;
            margin-bottom: 40px;
        }
        .ecosystem-top-nav .back-link {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .ecosystem-top-nav .back-link:hover {
            color: #FFC907;
            transform: translateX(-3px);
        }
        .ecosystem-top-nav .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 600;
            border-radius: 10px;
            padding: 8px 20px !important;
        }
        .ecosystem-top-nav .nav-link:hover {
            color: #fff !important;
            background: rgba(255,255,255,0.1);
        }
        .ecosystem-top-nav .nav-link.active {
            color: #123b01 !important;
            background: #FFC907 !important;
            box-shadow: 0 4px 10px rgba(255, 201, 7, 0.4);
        }
        .user-badge {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: bold;
            border: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body class="indexp">



<!-- === NAVBAR GLOBAL DEL ECOSISTEMA === -->
<nav class="navbar navbar-expand-lg ecosystem-top-nav">
    <div class="container-fluid px-md-5 d-flex justify-content-between align-items-center">
        
        <!-- Botón Volver -->
        <a href="/../fondas/public/index.php" class="text-decoration-none back-link d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left-circle-fill" style="font-size: 1.4rem;"></i> 
            <span class="d-none d-lg-inline">Volver a la Intranet</span>
        </a>

        <!-- Botón Hamburguesa Móvil -->
        <button class="navbar-toggler border-0 px-0" type="button" data-bs-toggle="collapse" data-bs-target="#ecosystemNavbarContent">
            <i class="bi bi-list text-white" style="font-size: 1.8rem;"></i>
        </button>

        <!-- Contenido Central / Links -->
        <div class="collapse navbar-collapse justify-content-center mt-3 mt-lg-0" id="ecosystemNavbarContent">
            <ul class="nav nav-pills align-items-center gap-2">
                
                <!-- Pill Oculto de Inicio para sincronización de Bootstrap -->
                <li class="nav-item d-none">
                    <a class="nav-link active" data-bs-toggle="pill" href="#tab-inicio" id="pill-inicio">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-crear-ticket" style="background: rgba(255,255,255,0.15);">
                        <i class="bi bi-plus-circle"></i> Nuevo Ticket
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-mis-tickets">
                        <i class="bi bi-clock-history"></i> Mis Tickets
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-graficos">
                        <i class="bi bi-bar-chart-fill"></i> Estadísticas
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-personal">
                        <i class="bi bi-person-badge-fill"></i> Control de Personal
                    </a>
                </li>
                
                <?php if (VerificaPermisos("control_de_usuarios")): ?>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-usuarios">
                        <i class="bi bi-people-fill"></i> Control de Usuarios
                    </a>
                </li>
                <?php endif; ?>

                <?php if (VerificaPermisos("control_de_rol")): ?>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-roles">
                        <i class="bi bi-shield-lock"></i> Roles y Permisos
                    </a>
                </li>
                <?php endif; ?>

                <?php if (VerificaPermisos("control_de_rol")): ?>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-auditoria">
                        <i class="bi bi-journal-code"></i> Auditoría
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- Badge para versión móvil -->
            <div class="d-block d-lg-none mt-3 text-center">
                <div class="user-badge d-inline-block">
                    <i class="bi bi-person-circle"></i> <?php echo $datos_user['nombre'] . ' ' . $datos_user['apellido']; ?>
                </div>
            </div>
        </div>

        <!-- Conectado (Badge Escritorio) -->
        <div class="d-none d-lg-block">
            <div class="user-badge">
                <i class="bi bi-person-circle"></i> <?php echo $datos_user['nombre'] . ' ' . $datos_user['apellido']; ?>
            </div>
        </div>

    </div>
</nav>
<!-- ========================== -->

<div class="container animate__animated animate__fadeIn">

    <!-- Contenido de las Pestañas -->
    <div class="tab-content" id="ecosistemaTabs">
        
        <!-- Pestaña de INICIO (Módulo Predeterminado Landing) -->
        <div class="tab-pane fade show active" id="tab-inicio">
            <div class="row align-items-center" style="min-height: 40vh;">
                <div class="col-12 text-center animate__animated animate__zoomIn">
                    <i class="bi bi-shield-check" style="font-size: 5rem; color: #123b01;"></i>
                    <h1 class="mt-4" style="color: #123b01; font-weight: 800; font-size: 2.5rem; max-width: 800px; margin: 0 auto;">
                        Bienvenido al Sistema de Soporte del Fondo para el Desarrollo Agrario Socialista
                    </h1>
                    <p class="mt-3 text-muted" style="font-size: 1.2rem;">Centro de Comando Institucional para la resolución de requerimientos tecnológicos.</p>
                    <button class="btn mt-4 px-5 py-3 shadow-lg" style="background: #FFC907; color: #123b01; font-weight: bold; font-size: 1.5rem; border-radius: 30px; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" onclick="document.querySelector('[href=\'#tab-crear-ticket\']').click();">
                        <i class="bi bi-headset"></i> Solicitar soporte
                    </button>
                </div>
            </div>
        </div>

        <!-- Pestaña 1: Mis Tickets (Acá migraremos crear_tickets luego) -->
        <div class="tab-pane fade" id="tab-mis-tickets">
            <div class="card card-eco border-0 shadow-sm">
                <div class="card-header text-white" style="background: #123b01; border-radius: 20px 20px 0 0 !important; padding: 15px 20px;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Tus Solicitudes Recientes</h5>
                </div>
                <div class="card-body p-4">
                    <form id="formFiltroMisTickets" class="row g-3 mb-4" onsubmit="event.preventDefault(); cargarMisTickets(1);">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-muted"><i class="bi bi-search"></i> Buscar</label>
                            <input type="text" class="form-control bg-light border-0 shadow-sm" id="mis_tickets_search" placeholder="ID, Asunto...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold text-muted"><i class="bi bi-calendar-event"></i> Desde</label>
                            <input type="date" class="form-control bg-light border-0 shadow-sm" id="mis_tickets_desde" value="">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold text-muted"><i class="bi bi-calendar-event"></i> Hasta</label>
                            <input type="date" class="form-control bg-light border-0 shadow-sm" id="mis_tickets_hasta" value="">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-muted"><i class="bi bi-list-ol"></i> Mostrar</label>
                            <select class="form-select bg-light border-0 shadow-sm" id="mis_tickets_limite" onchange="cargarMisTickets(1)">
                                <option value="5">5 registros</option>
                                <option value="10" selected>10 registros</option>
                                <option value="25">25 registros</option>
                                <option value="50">50 registros</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn fw-bold w-100 shadow-sm" style="background-color: #2d6504; color: white;">
                                <i class="bi bi-funnel-fill"></i> Filtrar
                            </button>
                        </div>
                    </form>
                    <div id="contenedorMisTickets">
                        <div class="text-center p-5">
                            <div class="spinner-border text-success"></div>
                            <p class="mt-3 text-muted">Cargando tickets...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña Estadísticas / Gráficos -->
        <div class="tab-pane fade" id="tab-graficos">
            <div class="card card-eco border-0 shadow-sm">
                <div class="card-header text-white" style="background: #123b01; border-radius: 20px 20px 0 0 !important; padding: 15px 20px;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill"></i> Estadísticas de Tickets</h5>
                </div>
                <div class="card-body p-4">
                    <!-- Filtros -->
                    <form id="formFiltrosEstadisticas" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Desde</label>
                            <input type="date" class="form-control bg-light border-0 shadow-sm" name="fecha_desde" id="filtro_desde">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Hasta</label>
                            <input type="date" class="form-control bg-light border-0 shadow-sm" name="fecha_hasta" id="filtro_hasta">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Personal</label>
                            <select class="form-select bg-light border-0 shadow-sm" name="personal" id="filtro_personal">
                                <option value="">Todos</option>
                                <?php
                                $usuarios_graf = $conexion->query("SELECT id, nombre, apellido FROM usuarios");
                                while($ug = $usuarios_graf->fetch_assoc()) {
                                    echo "<option value='".$ug['id']."'>".$ug['nombre']." ".$ug['apellido']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Estado</label>
                            <select class="form-select bg-light border-0 shadow-sm" name="estado" id="filtro_estado">
                                <option value="">Todos</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="en_proceso">En Proceso</option>
                                <option value="resuelto">Resuelto</option>
                                <option value="no_resuelto">No Resuelto</option>
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-warning fw-bold px-4" onclick="cargarGraficos()">
                                <i class="bi bi-search"></i> Filtrar Gráficos
                            </button>
                        </div>
                    </form>
                    
                    <div class="row" id="contenedorGraficos" style="display: none;">
                        <div class="col-md-6 mb-4">
                            <div class="p-3 border rounded shadow-sm bg-white">
                                <h6 class="text-center fw-bold mb-3">Distribución por Estado</h6>
                                <canvas id="chartEstados" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="p-3 border rounded shadow-sm bg-white">
                                <h6 class="text-center fw-bold mb-3">Tickets por Mes</h6>
                                <canvas id="chartMeses" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tabla de Detalles de Tickets -->
                    <div class="row mt-2" id="contenedorDetallesTickets" style="display: none;">
                        <div class="col-12">
                            <h5 class="fw-bold mb-3" style="color: #123b01;"><i class="bi bi-list-columns-reverse"></i> Detalle de Tickets Encontrados</h5>
                            <div class="table-responsive bg-white rounded shadow-sm border">
                                <table class="table table-hover align-middle mb-0" style="color: #313131;">
                                    <thead class="table-light">
                                        <tr>
                                            <th># Ticket</th>
                                            <th>Asunto</th>
                                            <th>Solicitante</th>
                                            <th>Estado</th>
                                            <th>Fecha y Hora</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyDetallesTickets">
                                        <!-- Inyectado mediante JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña Control de Personal (Técnicos) -->
        <div class="tab-pane fade" id="tab-personal">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-eco border-0 shadow-sm">
                        <div class="card-header text-white" style="background: #123b01; border-radius: 20px 20px 0 0 !important; padding: 15px 20px;">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge"></i> Personal Técnico Registrado</h5>
                        </div>
                        <div class="card-body p-4" id="contenedorEspecialidades">
                            <!-- Se inyecta por JS -->
                            <div class="text-center p-5">
                                <div class="spinner-border text-success" role="status"></div>
                                <p class="mt-3">Cargando personal técnico...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña Crear Ticket -->
        <div class="tab-pane fade" id="tab-crear-ticket">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card card-eco border-0 shadow-lg" style="border-radius: 20px;">
                        <div class="card-header text-white text-center" style="background: linear-gradient(90deg, #123b01 0%, #2d6504 100%); border-radius: 20px 20px 0 0 !important; padding: 25px 20px;">
                            <h4 class="mb-0 fw-bold"><i class="bi bi-headset"></i> Generar Nuevo Requerimiento de Soporte</h4>
                            <p class="mb-0 mt-2" style="color: rgba(255,255,255,0.8); font-size: 0.95rem;">Por favor complete los campos detalladamente para que el equipo técnico le asista con rapidez.</p>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            
                            <?php if (isset($_SESSION['error_ticket'])): ?>
                            <div class="alert alert-danger shadow-sm" style="background-color: #f8dbdd; border-left: 5px solid #d1121d; color: #d1121d; border-radius: 10px;" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $_SESSION['error_ticket']; ?>
                                <button type="button" class="btn-close float-end" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php unset($_SESSION['error_ticket']); ?>
                            <?php endif; ?>

                            <?php if (isset($_SESSION['success_ticket'])): ?>
                            <div class="alert alert-success shadow-sm" style="background-color: #d4edda; border-left: 5px solid #28a745; color: #155724; border-radius: 10px;" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success_ticket']; ?>
                                <button type="button" class="btn-close float-end" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php unset($_SESSION['success_ticket']); ?>
                            <?php endif; ?>

                            <form action="/../fondas/apps/controllers_soporte/guardar_ticket.php" method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="departamento" class="form-label" style="font-weight: 600; color: #313131;"><i class="bi bi-building text-success"></i> Departamento Solicitante</label>
                                        <select class="form-select form-select-lg bg-light border-0 shadow-sm" style="border-radius: 12px; font-size: 1rem;" id="departamento" name="departamento" required>
                                            <option value="" disabled selected>Seleccione su departamento...</option>
                                            <option value="Recursos Humanos">Recursos Humanos</option>
                                            <option value="Administración">Administración</option>
                                            <option value="Tecnología de la Información">Tecnología de la Información</option>
                                            <option value="Consultoría Jurídica">Consultoría Jurídica</option>
                                            <option value="Operaciones">Operaciones</option>
                                            <option value="Presupuesto">Presupuesto</option>
                                            <option value="Despacho">Despacho</option>
                                            <option value="Atención al Ciudadano">Atención al Ciudadano</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="asunto" class="form-label" style="font-weight: 600; color: #313131;"><i class="bi bi-card-heading text-success"></i> Asunto General</label>
                                        <input type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" style="border-radius: 12px; font-size: 1rem;" id="asunto" name="asunto" placeholder="Ej: Falla de red, Actualización..." required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="descripcion" class="form-label" style="font-weight: 600; color: #313131;"><i class="bi bi-card-text text-success"></i> Descripción Detallada del Requerimiento</label>
                                    <textarea class="form-control form-control-lg bg-light border-0 shadow-sm" style="border-radius: 12px; font-size: 1rem;" id="descripcion" name="descripcion" rows="5" placeholder="Explique explícitamente el problema, los equipos involucrados o el módulo del sistema que presenta fallas..." required></textarea>
                                </div>
                                <div class="mb-4">
                                    <label for="captura" class="form-label" style="font-weight: 600; color: #313131;"><i class="bi bi-camera text-success"></i> Captura de Pantalla o Evidencia (Opcional)</label>
                                    <input class="form-control form-control-lg bg-light border-0 shadow-sm" style="border-radius: 12px; font-size: 1rem;" type="file" id="captura" name="captura" accept="image/jpeg, image/png, image/jpg">
                                    <div class="form-text mt-2"><i class="bi bi-info-circle"></i> Sube una imagen clara del error para agilizar la asistencia técnica.</div>
                                </div>
                                <div class="d-grid mt-5">
                                    <button type="submit" class="btn-enviar-ticket py-3 shadow">
                                        <i class="bi bi-send-fill me-2"></i> Enviar Solicitud a la Central
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Pestaña Control de Usuarios -->
        <div class="tab-pane fade" id="tab-usuarios">
            <div class="card card-eco">
                <div class="card-header card-header-eco d-flex justify-content-between align-items-center" style="background:#123b01;">
                    <span><i class="bi bi-people-fill"></i> Sistema de Administración de Usuarios</span>
                    <button class="btn btn-sm btn-light text-success fw-bold" onclick="window.location.href='/../fondas/views/auth/register.php'"><i class="bi bi-person-plus-fill"></i> Agregar Usuario</button>
                </div>
                <div class="card-body table-responsive" id="usuarios-container">
                    <!-- Aquí se inyectará el CRUD vía Backend separado -->
                    <div class="text-center p-5">
                        <div class="spinner-border text-success" role="status">
                          <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Cargando base de datos del personal...</p>
                    </div>
                </div>
            </div>
        </div>

         <!-- Pestaña Gestión de Roles -->
         <div class="tab-pane fade" id="tab-roles">
            <div class="card card-eco">
                <div class="card-header card-header-eco d-flex justify-content-between align-items-center" style="background:#123b01;">
                    <span><i class="bi bi-shield-lock"></i> Administración de Roles y Permisos</span>
                    <button class="btn btn-sm btn-light text-success fw-bold" onclick="window.location.href='/../fondas/views/RRHH/crear_rol.php'"><i class="bi bi-plus-circle-fill"></i> Nuevo Rol</button>
                </div>
                <div class="card-body table-responsive" id="roles-container">
                     <div class="text-center p-5">
                        <div class="spinner-border text-success" role="status">
                          <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Cargando reglas y roles...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña Auditoría -->
        <div class="tab-pane fade" id="tab-auditoria">
            <div class="card card-eco border-0 shadow-sm">
                <div class="card-header text-white" style="background: #123b01; border-radius: 20px 20px 0 0 !important; padding: 15px 20px;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-journal-code"></i> Registro de Auditoría y Trazabilidad</h5>
                </div>
                <div class="card-body p-4">
                    <div id="auditoria-container">
                        <div class="text-center p-5">
                            <div class="spinner-border text-success"></div>
                            <p class="mt-3 text-muted">Cargando auditoría...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal Borderless para previsualizar Captura (Pura Imagen) -->
<div class="modal fade" id="modalEvidencia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 90vw;">
        <div class="modal-content" style="background: transparent; border: none; box-shadow: none;">
            <div class="modal-body p-0 text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1055; filter: drop-shadow(0px 0px 5px rgba(0,0,0,1)); border-radius:50%; border:2px solid white; padding: 10px;"></button>
                <img id="imagenEvidencia" src="" alt="Evidencia" class="img-fluid" style="max-height: 85vh; object-fit: contain; box-shadow: 0 10px 40px rgba(0,0,0,0.8); border-radius: 8px;">
            </div>
        </div>
    </div>
</div>

<script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function verEvidencia(ruta) {
        document.getElementById('imagenEvidencia').src = '/fondas/assets/img/tickets/' + ruta;
        new bootstrap.Modal(document.getElementById('modalEvidencia')).show();
    }

    // Según las Reglas de Programación, usamos Javascript para invocar a los back_*.php
    document.addEventListener('DOMContentLoaded', () => {

        // Detectar cambio de pestaña para cargar datos solo si se demandan (Lazy Loading)
        const tabEls = document.querySelectorAll('a[data-bs-toggle="pill"]');
        tabEls.forEach(el => {
            el.addEventListener('shown.bs.tab', function (event) {
                const targetId = event.target.getAttribute('href');
                if (targetId === '#tab-usuarios') {
                    cargarUsuarios();
                } else if (targetId === '#tab-roles') {
                    cargarRoles();
                } else if (targetId === '#tab-auditoria') {
                    cargarAuditoria(1);
                } else if (targetId === '#tab-personal') {
                    cargarPersonalTecnico();
                } else if (targetId === '#tab-mis-tickets') {
                    cargarMisTickets(1);
                }
            })
        });
        
        // Pestañas dinámicas: Si en la URL viene ?tab=usuarios o similar
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.has('tab')){
            let targetTab = new bootstrap.Tab(document.querySelector(`[href="#tab-${urlParams.get('tab')}"]`));
            if(targetTab) targetTab.show();
        }

        // Si la predeterminada era usuarios (por url), forzar carga
        if(document.querySelector('#tab-usuarios').classList.contains('active')){
            cargarUsuarios();
        }
    });

    function cargarUsuarios() {
        const container = document.getElementById('usuarios-container');
        fetch('/../fondas/apps/controllers_soporte/back_listar_usuarios.php')
        .then(res => res.text())
        .then(html => {
            container.innerHTML = html;
        }).catch(err => {
            container.innerHTML = `<div class="alert alert-danger">Error de Conexión. El backend aislado no responde. ${err}</div>`;
        });
    }

    function cargarRoles() {
        // Para cuando implementemos back_listar_roles.php
        document.getElementById('roles-container').innerHTML = '<p class="text-center p-5 text-muted">Componente en proceso de migración de back_listar_roles.php...</p>';
    }

    function cargarAuditoria(pagina = 1) {
        const container = document.getElementById('auditoria-container');
        
        // Evitar que falle si los campos de filtro aún no están renderizados (carga inicial)
        let search = '';
        let desde = '';
        let hasta = '';
        let limite = 10;
        
        if (document.getElementById('auditoria_search')) {
            search = document.getElementById('auditoria_search').value;
            desde = document.getElementById('auditoria_desde').value;
            hasta = document.getElementById('auditoria_hasta').value;
            limite = document.getElementById('auditoria_limite').value;
        }

        fetch('/../fondas/apps/controllers_soporte/back_auditoria.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `search=${encodeURIComponent(search)}&fecha_desde=${encodeURIComponent(desde)}&fecha_hasta=${encodeURIComponent(hasta)}&limite=${encodeURIComponent(limite)}&pagina=${pagina}`
        })
        .then(res => res.text())
        .then(html => {
            container.innerHTML = html;
        }).catch(err => {
            container.innerHTML = `<div class="alert alert-danger text-center"><i class="bi bi-exclamation-triangle-fill"></i> Error de conexión: ${err.message}. Por favor recargue la página.</div>`;
        });
    }

    // --- Control de Personal (Técnicos) ---
    function cargarPersonalTecnico() {
        fetch('/../fondas/apps/controllers_soporte/back_control_personal.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=listar_tecnicos'
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('contenedorEspecialidades').innerHTML = html;
        });
    }

    function cargarMisTickets(pagina = 1) {
        console.log("Iniciando cargarMisTickets...");
        const search = document.getElementById('mis_tickets_search').value;
        const desde = document.getElementById('mis_tickets_desde').value;
        const hasta = document.getElementById('mis_tickets_hasta').value;
        const limite = document.getElementById('mis_tickets_limite').value;
        
        fetch('/../fondas/apps/controllers_soporte/back_mis_tickets.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `search=${encodeURIComponent(search)}&fecha_desde=${encodeURIComponent(desde)}&fecha_hasta=${encodeURIComponent(hasta)}&limite=${encodeURIComponent(limite)}&pagina=${pagina}`
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('contenedorMisTickets').innerHTML = html;
        }).catch(err => {
            console.error('Fetch error:', err);
            document.getElementById('contenedorMisTickets').innerHTML = `<div class="alert alert-danger text-center"><i class="bi bi-exclamation-triangle-fill"></i> Error de conexión: ${err.message}. Por favor recargue la página.</div>`;
        });
    }

    function abrirModalAsistenciaTecnico(id, nombre, llegada, salida) {
        document.getElementById('asistencia_tecnico_id').value = id;
        document.getElementById('asistencia_tecnico_nombre').innerText = nombre;
        document.getElementById('msgAsistenciaModal').innerHTML = '';
        
        document.getElementById('modal_time_llegada').innerText = (llegada !== '-') ? llegada : 'No registrada';
        document.getElementById('modal_time_salida').innerText = (salida !== '-') ? salida : 'No registrada';
        
        const btnEntrada = document.getElementById('btn_marcar_entrada');
        const btnSalida = document.getElementById('btn_marcar_salida');
        
        btnEntrada.disabled = (llegada !== '-');
        btnSalida.disabled = (salida !== '-' || llegada === '-'); // Desactivar salida si ya marcó, o si no ha marcado entrada
        
        var modal = new bootstrap.Modal(document.getElementById('modalAsistenciaTecnico'));
        modal.show();
    }

    function marcarAsistencia(tipo) {
        const id_tecnico = document.getElementById('asistencia_tecnico_id').value;
        if (!id_tecnico) return;

        fetch('/../fondas/apps/controllers_soporte/back_control_personal.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=marcar_asistencia&tipo=' + tipo + '&id_tecnico=' + id_tecnico
        })
        .then(res => res.json())
        .then(data => {
            const msgBox = document.getElementById('msgAsistenciaModal');
            if (data.success) {
                msgBox.innerHTML = `<div class="alert alert-success mt-3 shadow-sm py-2"><i class="bi bi-check-circle-fill"></i> ${data.message}</div>`;
                cargarPersonalTecnico(); // Refrescar el status Activo/Ausente
                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('modalAsistenciaTecnico')).hide();
                }, 1500);
            } else {
                msgBox.innerHTML = `<div class="alert alert-danger mt-3 shadow-sm py-2"><i class="bi bi-exclamation-triangle-fill"></i> ${data.message}</div>`;
            }
        }).catch(err => console.error(err));
    }

    function guardarEspecialidad(id_tecnico) {
        const inputStr = document.getElementById('especialidad_' + id_tecnico).value;
        fetch('/../fondas/apps/controllers_soporte/back_control_personal.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=guardar_especialidad&id_tecnico=' + id_tecnico + '&especialidad=' + encodeURIComponent(inputStr)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarPersonalTecnico();
            } else {
                alert("Error: " + data.message);
            }
        });
    }
    // --------------------------------------

    // Lógica para Gráficos y Estadísticas
    let chartEstadosInstance = null;
    let chartMesesInstance = null;

    function cargarGraficos() {
        const formData = new FormData(document.getElementById('formFiltrosEstadisticas'));
        
        fetch('/../fondas/apps/controllers_soporte/back_estadisticas_tickets.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                renderizarGraficos(data);
            } else {
                console.error("Error al cargar gráficos", data);
            }
        }).catch(err => console.error(err));
    }

    function renderizarGraficos(data) {
        document.getElementById('contenedorGraficos').style.display = 'flex';
        
        const ctxEstados = document.getElementById('chartEstados').getContext('2d');
        const ctxMeses = document.getElementById('chartMeses').getContext('2d');

        if(chartEstadosInstance) chartEstadosInstance.destroy();
        if(chartMesesInstance) chartMesesInstance.destroy();

        // Gráfico de Estados (Doughnut)
        chartEstadosInstance = new Chart(ctxEstados, {
            type: 'doughnut',
            data: {
                labels: ['Pendiente', 'En Proceso', 'Resuelto', 'No Resuelto'],
                datasets: [{
                    data: [
                        data.totales.pendiente, 
                        data.totales.en_proceso, 
                        data.totales.resuelto, 
                        data.totales.no_resuelto
                    ],
                    backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#d1121d']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        // Gráfico de Meses (Bar - Unstacked)
        chartMesesInstance = new Chart(ctxMeses, {
            type: 'bar',
            data: {
                labels: data.meses.length ? data.meses : ['Sin datos'],
                datasets: [
                    {
                        label: 'Resueltos',
                        data: data.meses.length ? data.dataset.resuelto : [0],
                        backgroundColor: '#28a745',
                        maxBarThickness: 40
                    },
                    {
                        label: 'En Proceso',
                        data: data.meses.length ? data.dataset.en_proceso : [0],
                        backgroundColor: '#17a2b8',
                        maxBarThickness: 40
                    },
                    {
                        label: 'Pendientes',
                        data: data.meses.length ? data.dataset.pendiente : [0],
                        backgroundColor: '#ffc107',
                        maxBarThickness: 40
                    },
                    {
                        label: 'No Resueltos',
                        data: data.meses.length ? data.dataset.no_resuelto : [0],
                        backgroundColor: '#d1121d',
                        maxBarThickness: 40
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: false },
                    y: { 
                        stacked: false, 
                        beginAtZero: true,
                        ticks: { stepSize: 1 } // Evitar decimales en la cantidad de tickets
                    }
                }
            }
        });

        // Renderizar Tabla de Detalles
        const tbody = document.getElementById('tbodyDetallesTickets');
        const contenedorTabla = document.getElementById('contenedorDetallesTickets');
        
        tbody.innerHTML = '';
        if (data.detalles && data.detalles.length > 0) {
            data.detalles.forEach(ticket => {
                let badgeClass = "estado-pendiente";
                let estadoNom = "Pendiente";
                if (ticket.estado === 'en_proceso') { badgeClass = 'estado-en_proceso'; estadoNom = 'En Proceso'; }
                if (ticket.estado === 'resuelto') { badgeClass = 'estado-resuelto'; estadoNom = 'Resuelto'; }
                if (ticket.estado === 'no_resuelto') { badgeClass = 'estado-no_resuelto'; estadoNom = 'No Resuelto'; }
                
                // Formatear Fecha (Día, Mes, Año, Hora)
                const fechaObj = new Date(ticket.fecha_creacion);
                const fechaStr = fechaObj.toLocaleString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true });

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>#${String(ticket.id_ticket).padStart(4, '0')}</strong></td>
                    <td>${ticket.asunto}</td>
                    <td>${ticket.nombre ? ticket.nombre + ' ' + ticket.apellido : '<span class="text-muted">Desconocido</span>'}</td>
                    <td><span class="estado-badge ${badgeClass}">${estadoNom}</span></td>
                    <td>${fechaStr}</td>
                `;
                tbody.appendChild(tr);
            });
            contenedorTabla.style.display = 'block';
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2"></i><br>No se encontraron tickets con estos filtros.</td></tr>';
            contenedorTabla.style.display = 'block';
        }
    }

    // Funciones de Modales de Usuarios
    function toggleMotivo(valor) {
        document.getElementById('motivo_container').style.display = (valor === 'inhabilitada') ? 'block' : 'none';
    }

    function abrirModalEditar(id) {
        fetch('/../fondas/apps/controllers_rol/obtener_usuario.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if(data.error) { alert(data.error); return; }
            document.getElementById('edit_id').value = data.id_usuario || data.id; 
            document.getElementById('edit_nombre').value = data.nombre;
            document.getElementById('edit_apellido').value = data.apellido;
            document.getElementById('edit_cedula').value = data.cedula;
            document.getElementById('edit_telefono').value = data.telefono;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_direccion').value = data.direccion;
            document.getElementById('edit_fechan').value = data.fecha_nacimiento;
            document.getElementById('edit_rol').value = data.id_rol;
            
            var modal = new bootstrap.Modal(document.getElementById('modalEditarUsuario'));
            modal.show();
        }).catch(err => console.error(err));
    }

    function abrirModalEstatus(id, nombreCompleto) {
        document.getElementById('status_user_id').value = id;
        document.getElementById('status_user_name').innerText = nombreCompleto;
        document.getElementById('status_accion').value = "";
        document.getElementById('motivo_container').style.display = "none";
        var modal = new bootstrap.Modal(document.getElementById('modalEstatusUsuario'));
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Interceptar form estatus para modo SPA
        document.getElementById('formEstatusUsuario').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch(this.action, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('modalEstatusUsuario')).hide();
                    cargarUsuarios();
                } else { alert(data.message); }
            });
        });

        // Interceptar form editar para modo SPA
        document.getElementById('formEditarUsuario').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch(this.action, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('modalEditarUsuario')).hide();
                    cargarUsuarios();
                } else { alert(data.message); }
            });
        });
    });
</script>

<!-- Modal Editar Usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> Editar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEditarUsuario" action="/../fondas/apps/controllers_rol/procesar_usuario.php" method="POST">
        <div class="modal-body">
            <input type="hidden" name="proceso" value="rol">
            <input type="hidden" name="id" id="edit_id">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="edit_nombre" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Apellido</label>
                    <input type="text" class="form-control" name="apellido" id="edit_apellido" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Cédula</label>
                    <input type="text" class="form-control" name="cedula" id="edit_cedula" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Teléfono</label>
                    <input type="text" class="form-control" name="telefono" id="edit_telefono" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" id="edit_email" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Dirección</label>
                    <input type="text" class="form-control" name="direccion" id="edit_direccion">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Fecha de Nacimiento</label>
                    <input type="text" class="form-control" name="fechan" id="edit_fechan">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Rol de Usuario</label>
                    <select name="rol" id="edit_rol" class="form-select" required>
                      <?php
                        $roles_list = mysqli_query($conexion, "SELECT * FROM roles");
                        while ($r = mysqli_fetch_assoc($roles_list)) {
                          echo "<option value='".$r['id_rol']."'>".htmlspecialchars($r['nombre_rol'])."</option>";
                        }
                      ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-warning fw-bold">Guardar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Estatus -->
<div class="modal fade" id="modalEstatusUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="bi bi-shield-exclamation"></i> Cambiar Estatus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEstatusUsuario" action="/../fondas/apps/controllers_rol/procesar_usuario.php" method="POST">
        <div class="modal-body">
            <input type="hidden" name="proceso" value="estatus">
            <input type="hidden" name="user_id" id="status_user_id">
            <div class="text-center mb-3">
                <i class="bi bi-person-circle" style="font-size: 3rem; color: #d1121d;"></i>
                <h4 id="status_user_name" class="mt-2 text-danger"></h4>
            </div>
            
            <div class="mb-3">
                <label>Seleccionar Nueva Acción</label>
                <select name="accion" id="status_accion" class="form-select" onchange="toggleMotivo(this.value);" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="aprobado">Habilitar Usuario (Aprobado)</option>
                    <option value="inhabilitada">Inhabilitar Usuario</option>
                </select>
            </div>
            <div class="mb-3" id="motivo_container" style="display:none;">
                <label>Motivo de Inhabilitación</label>
                <textarea name="motivo" class="form-control" placeholder="Escriba el motivo..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger fw-bold">Ejecutar Acción</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal Asistencia Técnico -->
<div class="modal fade" id="modalAsistenciaTecnico" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header text-white" style="background: #123b01; border-radius: 20px 20px 0 0;">
        <h5 class="modal-title fw-bold"><i class="bi bi-clock-history"></i> Control de Asistencia</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-4">
        <input type="hidden" id="asistencia_tecnico_id">
        <i class="bi bi-person-circle" style="font-size: 4rem; color: #d1121d;"></i>
        <h4 id="asistencia_tecnico_nombre" class="mt-2 mb-4 fw-bold text-dark"></h4>
        
        <div class="d-flex justify-content-center gap-3 mb-3">
            <div class="w-100">
                <button id="btn_marcar_entrada" class="btn btn-success btn-lg shadow-sm w-100 fw-bold" style="border-radius: 12px;" onclick="marcarAsistencia('llegada')">
                    <i class="bi bi-box-arrow-in-right"></i> ENTRADA
                </button>
                <div class="text-muted small mt-2 fw-bold">Llegada: <span id="modal_time_llegada" class="text-success"></span></div>
            </div>
            <div class="w-100">
                <button id="btn_marcar_salida" class="btn btn-danger btn-lg shadow-sm w-100 fw-bold" style="border-radius: 12px;" onclick="marcarAsistencia('salida')">
                    <i class="bi bi-box-arrow-right"></i> SALIDA
                </button>
                <div class="text-muted small mt-2 fw-bold">Salida: <span id="modal_time_salida" class="text-danger"></span></div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Procesar Ticket -->
<div class="modal fade" id="modalProcesarTicket" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title fw-bold"><i class="bi bi-gear-fill"></i> Procesar Ticket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formProcesarTicket">
        <div class="modal-body">
            <input type="hidden" name="id_ticket" id="procesar_id_ticket">
            <p class="text-center mb-4">Actualizar el estado del ticket <strong id="lbl_ticket_id"></strong></p>
            
            <div class="mb-3">
                <label>Nuevo Estado</label>
                <select name="estado" id="procesar_estado" class="form-select" required>
                    <option value="pendiente">Pendiente</option>
                    <option value="en_proceso">En Proceso</option>
                    <option value="resuelto">Resuelto</option>
                    <option value="no_resuelto">No Resuelto</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Comentario / Observación (Opcional)</label>
                <textarea name="comentario" id="procesar_comentario" class="form-control" rows="3" placeholder="Detalle la solución o motivo del cambio..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-warning fw-bold">Actualizar Estado</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function abrirModalProcesarTicket(id_ticket) {
    document.getElementById('procesar_id_ticket').value = id_ticket;
    document.getElementById('lbl_ticket_id').innerText = '#' + id_ticket.toString().padStart(4, '0');
    document.getElementById('procesar_estado').value = 'en_proceso'; // Default a "En Proceso" como lo pidieron
    document.getElementById('procesar_comentario').value = '';
    var modal = new bootstrap.Modal(document.getElementById('modalProcesarTicket'));
    modal.show();
}

document.getElementById('formProcesarTicket').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('/../fondas/apps/controllers_soporte/back_procesar_ticket.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('modalProcesarTicket')).hide();
            // Recargar la tabla donde se originó (Mis Tickets en este caso)
            if (typeof cargarMisTickets === 'function') {
                cargarMisTickets();
            }
        } else {
            alert(data.message || 'Error al procesar el ticket');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ocurrió un error en la conexión.');
    });
});

function verDetalleAuditoria(id_auditoria) {
    fetch('/../fondas/apps/controllers_soporte/back_detalle_auditoria.php?id=' + id_auditoria)
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || 'Error al obtener detalle');
            return;
        }
        let row = data.data;
        document.getElementById('audit_id').innerText = '#' + row.id;
        document.getElementById('audit_fecha').innerText = row.fecha;
        document.getElementById('audit_usuario').innerText = row.usuario;
        document.getElementById('audit_cedula').innerText = row.cedula || 'N/A';
        document.getElementById('audit_rol').innerText = row.rol || 'Desconocido';
        document.getElementById('audit_accion').innerText = row.accion;
        document.getElementById('audit_modulo').innerText = row.modulo;
        document.getElementById('audit_ip').innerText = row.ip;
        document.getElementById('audit_user_agent').innerText = row.user_agent || 'No disponible';
        document.getElementById('audit_desc').innerText = row.descripcion;
        
        // Historial
        const histContainer = document.getElementById('audit_historial_container');
        if (data.historial && data.historial.length > 0) {
            let htmlHistorial = '<ul class="list-group list-group-flush" style="font-size:0.9rem;">';
            data.historial.forEach(h => {
                htmlHistorial += `<li class="list-group-item bg-transparent text-dark border-secondary px-0">
                    <i class="bi bi-arrow-right-short text-warning"></i> 
                    <strong>${h.fecha}</strong> - <span class="badge bg-secondary">${h.accion}</span> por <strong>${h.usuario}</strong><br>
                    <small class="text-muted ms-3">${h.descripcion}</small>
                </li>`;
            });
            htmlHistorial += '</ul>';
            document.getElementById('audit_historial_content').innerHTML = htmlHistorial;
            histContainer.style.display = 'block';
        } else {
            histContainer.style.display = 'none';
        }
        
        var modal = new bootstrap.Modal(document.getElementById('modalDetalleAuditoria'));
        modal.show();
    })
    .catch(err => {
        console.error(err);
        alert('Error de conexión');
    });
}
</script>

<!-- Modal Detalle Auditoría -->
<div class="modal fade" id="modalDetalleAuditoria" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
      <div class="modal-header bg-dark text-white" style="border-radius: 15px 15px 0 0;">
        <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-code-fill"></i> Detalle de Ejecución</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <div class="row mb-3">
            <div class="col-md-6">
                <span class="text-muted fw-bold">Registro ID:</span> <span id="audit_id" class="badge bg-secondary"></span>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="text-muted fw-bold">Fecha:</span> <span id="audit_fecha"></span>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <span class="text-muted fw-bold">Usuario:</span> <span id="audit_usuario" class="fw-bold text-dark"></span> <span class="text-muted">(C.I: <span id="audit_cedula"></span>)</span><br>
                <span class="text-muted fw-bold" style="font-size:0.85em;">Rol de Usuario:</span> <span id="audit_rol" class="badge bg-primary"></span>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="text-muted fw-bold">Acción:</span> <span id="audit_accion" class="badge bg-info text-dark"></span>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <span class="text-muted fw-bold">Módulo:</span> <span id="audit_modulo"></span>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="text-muted fw-bold">IP Origen:</span> <code id="audit_ip" style="background:#e9ecef; padding:2px 5px; border-radius:5px;"></code><br>
                <span class="text-muted fw-bold" style="font-size:0.85em;">Equipo/Navegador:</span> <small id="audit_user_agent" class="text-secondary" style="font-size:0.8em; word-break: break-all;"></small>
            </div>
        </div>
        <hr>
        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-terminal"></i> Datos Procesados / Ejecutados:</h6>
        <div style="background-color: #1e1e1e; color: #d4d4d4; padding: 15px; border-radius: 10px; font-family: monospace; overflow-x: auto; font-size: 0.95rem; box-shadow: inset 0 2px 5px rgba(0,0,0,0.5);">
            <pre id="audit_desc" class="mb-0" style="white-space: pre-wrap; word-wrap: break-word;"></pre>
        </div>
        
        <div id="audit_historial_container" class="mt-4" style="display:none;">
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-clock-history"></i> Historial Relacionado:</h6>
            <div id="audit_historial_content" style="background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 10px; padding: 10px;">
                <!-- Historial inyectado por JS -->
            </div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Cerrar Inspector</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
