<?php
session_start();
if (empty($_SESSION['id'])) { exit; }
include(__DIR__ . '/../../config/conexion.php');
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');

if (!VerificaPermisos("control_de_usuarios")) {
    echo "<div class='alert alert-danger'>No tienes permisos.</div>";
    exit;
}

// 2. Lógica de Paginación
$registros_por_pagina = 5; 
$pagina_actual = 1;

if (isset($_GET['pagina']) && is_numeric($_GET['pagina'])) {
  $pagina_actual = (int)$_GET['pagina'];
}

$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Contar el total de registros para paginación (Simplificado)
$total_registros_q = $conexion->query("SELECT COUNT(*) FROM usuarios");
$total_registros = $total_registros_q->fetch_row()[0];
$total_paginas = ceil($total_registros / $registros_por_pagina);

// --- 1. FORMULARIO DE BÚSQUEDA Y FILTROS ---
$search_term = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
$rol_filter = isset($_GET['rol']) ? $_GET['rol'] : '';
$estado_filter = isset($_GET['estado']) ? $_GET['estado'] : '';
?>

<?php if (isset($_SESSION['mensajeaprobado'])): ?>
    <div class="alert alert-success animate__animated animate__fadeIn"><?= $_SESSION['mensajeaprobado'] ?></div>
    <?php unset($_SESSION['mensajeaprobado']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['mensajeregistro'])): ?>
    <div class="alert alert-info animate__animated animate__fadeIn"><?= $_SESSION['mensajeregistro'] ?></div>
    <?php unset($_SESSION['mensajeregistro']); ?>
<?php endif; ?>

<form action="ecosistema.php" method="GET" class="search-form mb-4 d-flex gap-2 align-items-center flex-wrap">
    <!-- Preservamos el tab para que regrese aqui -->
    <input type="hidden" name="tab" value="usuarios">

    <div class="flex-grow-1">
        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o apellido..." value="<?php echo $search_term; ?>">
    </div>
    
    <div>
        <select name="rol" class="form-select">
            <option value="">-- Filtrar por Rol --</option>
            <?php
            $roles_result = mysqli_query($conexion, "SELECT * FROM roles");
            while ($rol = mysqli_fetch_assoc($roles_result)) {
              $selected = ($rol_filter == $rol['id_rol']) ? 'selected' : '';
              echo "<option value='" . $rol['id_rol'] . "' $selected>" . htmlspecialchars($rol['nombre_rol']) . "</option>";
            }
            ?>
        </select>
    </div>
    
    <div>
        <select name="estado" class="form-select">
            <option value="">-- Filtrar por Estado --</option>
            <?php
            $estados_result = mysqli_query($conexion, "SELECT * FROM estados");
            while ($estado = mysqli_fetch_assoc($estados_result)) {
              $selected = ($estado_filter == $estado['id_estatus']) ? 'selected' : '';
              echo "<option value='" . $estado['id_estatus'] . "' $selected>" . htmlspecialchars($estado['estados']) . "</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit" class="btn text-white fw-bold" style="background:#2d6504;">Filtrar</button>
    <a href="ecosistema.php?tab=usuarios" class="btn btn-secondary">Limpiar</a> 
</form>

<table class="table table-hover table-striped align-middle">
    <thead style="background:#123b01; color:white;">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query = "
      SELECT u.*, r.nombre_rol, e.estados
      FROM usuarios u
      LEFT JOIN login L ON L.id_usuario = u.id
      LEFT JOIN usuario_has_rol ur ON u.id = ur.id_usuario
      LEFT JOIN roles r ON ur.id_rol = r.id_rol
      LEFT JOIN estados e ON L.id_estatus = e.id_estatus
      WHERE 1=1
    ";

    $params = [];
    $types = '';

    if (!empty($search_term)) {
      $query .= " AND (u.nombre LIKE ? OR u.apellido LIKE ?)";
      $search_like = "%" . $search_term . "%";
      $params[] = $search_like;
      $params[] = $search_like;
      $types .= 'ss';
    }

    if (!empty($rol_filter)) {
      $query .= " AND ur.id_rol = ?";
      $params[] = $rol_filter;
      $types .= 'i';
    }

    if (!empty($estado_filter)) {
      $query .= " AND L.id_estatus = ?";
      $params[] = $estado_filter;
      $types .= 'i';
    }

    $query .= " GROUP BY u.id ORDER BY u.id DESC LIMIT $registros_por_pagina OFFSET $offset";

    $stmt = $conexion->prepare($query);
    if (!$stmt) { die('Error de base de datos'); }

    if (!empty($types)) { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
        echo "<td>" . htmlspecialchars($row['apellido']) . "</td>";
        echo "<td><span class='badge bg-secondary'>" . htmlspecialchars($row['nombre_rol']) . "</span></td>";
        echo "<td><span class='badge " . ($row['estados']=='Habilitado'?'bg-success':'bg-danger') . "'>" . htmlspecialchars($row['estados']) . "</span></td>";
        echo "<td>";
        if (VerificaPermisos("editar_usuarios")) {
            echo "<button class='btn btn-sm btn-outline-primary ms-1' onclick='abrirModalEstatus(" . $row['id'] . ", \"" . addslashes(htmlspecialchars($row['nombre'] . ' ' . $row['apellido'])) . "\")'><i class='bi bi-zoom-in'></i></button>";
            echo "<button class='btn btn-sm text-white ms-1' style='background:#FFC907;' onclick='abrirModalEditar(" . $row['id'] . ")'><i class='bi bi-pencil-fill'></i></button>";
        }
        echo "</td></tr>";
      }
    } else {
      echo "<tr><td colspan='6' class='text-center py-4 text-muted'>No se encontraron usuarios</td></tr>";
    }
    $stmt->close();
    ?>
    </tbody>
</table>

<!-- Paginación usando clases Bootstrap modernas -->
<nav>
  <ul class="pagination justify-content-center">
    <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
      <a class="page-link text-success" href="?tab=usuarios&pagina=<?php echo $pagina_actual - 1; ?><?php echo !empty($search_term) ? '&search='.$search_term : ''; ?><?php echo !empty($rol_filter) ? '&rol='.$rol_filter : ''; ?>">Anterior</a>
    </li>
    <li class="page-item disabled"><a class="page-link">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></a></li>
    <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
      <a class="page-link text-success" href="?tab=usuarios&pagina=<?php echo $pagina_actual + 1; ?><?php echo !empty($search_term) ? '&search='.$search_term : ''; ?><?php echo !empty($rol_filter) ? '&rol='.$rol_filter : ''; ?>">Siguiente</a>
    </li>
  </ul>
</nav>
