<?php
session_start();

$conexion = new mysqli('localhost', 'root', '', 'prueba');
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$isLoggedIn = isset($_SESSION['id']);

// Activar doctor si viene POST con id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activar_id'])) {
    $idActivar = intval($_POST['activar_id']);
    $stmt = $conexion->prepare("UPDATE doctores SET activo = 1, motivo_inhabilitacion = NULL WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $idActivar);
        $stmt->execute();
        $stmt->close();
        $_SESSION['mensaje'] = "El doctor fue habilitado correctamente.";
    } else {
        $_SESSION['mensaje'] = "Error al habilitar doctor.";
    }
    header("Location: ver-inhabilitados.php");
    exit();
}

// Consultar doctores inhabilitados
$sql = "SELECT id, nombre, especialidad, horario, motivo_inhabilitacion FROM doctores WHERE activo = 0 ORDER BY nombre ASC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Doctores Inhabilitados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
    /* Paleta de colores */
    :root {
    --color-amarillo: #569002; 
    --color-azul: #133a01; 
    --color-rojo: #2c2707;
    --color-fondo:rgba(44, 39, 7, 0.3); 
    --color-texto-principal: var(--color-azul);
    --color-texto-secundario: var(--color-rojo);
}

body {
    background-color: var(--color-fondo);
    font-family: 'Georama  ', sans-serif;
    color: var(--color-texto-principal);
    padding: 2rem 1rem;
}

.container {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(39, 51, 118, 0.3);
    animation: fadeInTable 0.8s ease forwards;
    opacity: 1;
}

h1 {
    text-align: center;
    margin-bottom: 2rem;
    color: var(--color-texto-principal);
    letter-spacing: 1.5px;
    text-shadow: 1px 1px 2px rgba(19, 58, 1, 0.4);
}

th, td {
    padding: 0.85rem 1rem;
    text-align: left;
    border-bottom: 2px solid var(--color-amarillo);
    color: var(--color-texto-principal);
    transition: background-color 0.3s ease;
}

thead tr {
    background-color: var(--color-amarillo);
    color: var(--color-texto-principal);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

tbody tr:hover {
    background-color: var(--color-amarillo);
    color: var(--color-texto-principal);
}

.btn-activar {
    background: linear-gradient(45deg, var(--color-rojo), var(--color-amarillo));
    color: #fff;
    font-weight: 700;
    border: none;
    border-radius: 7px;
    padding: 0.5rem 1.2rem;
    cursor: pointer;
    box-shadow: 0 3px 6px rgba(86, 144, 2, 0.5);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.btn-activar:hover {
    animation: pulseButton 1s infinite;
    transform: scale(1.1);
    box-shadow: 0 5px 12px rgba(86, 144, 2, 0.6);
}

.message {
    margin-bottom: 1.5rem;
    padding: 1rem 1.2rem;
    border-radius: 8px;
    font-weight: 600;
    color: var(--color-amarillo);
    background: var(--color-azul);
    box-shadow: 0 3px 8px rgba(19, 58, 1, 0.4);
    text-align: center;
    user-select: none;
    animation: slideDown 0.5s ease forwards;
}

a.btn-secondary {
    background-color: var(--color-azul);
    color: var(--color-amarillo);
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 7px;
    font-weight: 600;
    transition: background-color 0.3s ease;
    display: inline-block;
    box-shadow: 0 2px 6px rgba(19, 58, 1, 0.6);
}

a.btn-secondary:hover {
    background-color: var(--color-rojo);
    color: #fff;
    text-decoration: none;
    box-shadow: 0 3px 10px rgba(86, 144, 2, 0.7);
}

p.no-data {
    color: var(--color-rojo);
    font-weight: 700;
    text-align: center;
    font-size: 1.1rem;
    margin-top: 1.5rem;
}

tbody td::before {
    color: var(--color-rojo);
}

/* Responsive adjustments remain unchanged */
@media (max-width: 600px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }
    
    thead th{
        text-wrap: auto;
        white-space: nowrap;
    }

 
    thead tr {
        display: none;
    }

    tbody tr {
        margin-bottom: 1.5rem;
        border-bottom: 2px solid var(--color-amarillo);
        padding-bottom: 1rem;
    }

    tbody td {
        padding-left: 71%;
        position: relative;
        text-align: left;
    }

    tbody td::before {
        position: absolute;
        top: 0.85rem;
        left: 1rem;
        width: 45%;
        white-space: nowrap;
        font-weight: 700;
        color: var(--color-rojo);
    }

    .btn-activar{
        position: relative;
        right: 20px;
    }

    tbody td:nth-of-type(1)::before { content: "Nombre"; }
    tbody td:nth-of-type(2)::before { content: "Especialidad"; }
    tbody td:nth-of-type(3)::before { content: "Horario"; }
    tbody td:nth-of-type(4)::before { content: "Motivo de Inhabilitación"; }
    tbody td:nth-of-type(5)::before { content: "Acción"; }
}
</style>
</head>
<body>
<div class="container">
    <h1>Doctores Inhabilitados</h1>

    <?php if (!empty($_SESSION['mensaje'])): ?>
        <div class="message"><?php echo htmlspecialchars($_SESSION['mensaje']); unset($_SESSION['mensaje']); ?></div>
    <?php endif; ?>

    <p><a href="medica.php" class="btn btn-secondary mb-3">&larr; Volver al Directorio Médico</a></p>

    <?php if ($resultado && $resultado->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Especialidad</th>
                    <th>Horario</th>
                    <th>Motivo de Inhabilitación</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['especialidad']); ?></td>
                    <td><?php echo htmlspecialchars($row['horario']); ?></td>
                    <td style="white-space: pre-wrap;"><?php echo htmlspecialchars($row['motivo_inhabilitacion']); ?></td>
                    <td>
                        <form method="post" onsubmit="return confirmarActivar('<?php echo addslashes(htmlspecialchars($row['nombre'])); ?>')">
                            <input type="hidden" name="activar_id" value="<?php echo $row['id']; ?>" />
                            <button type="submit" class="btn-activar">habilitar</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-data">No hay doctores inhabilitados actualmente.</p>
    <?php endif; ?>
</div>

<script>
function confirmarActivar(nombreDoctor) {
    return confirm(`¿Usted desea habilitar a ${nombreDoctor}?`);
}
</script>
</body>
</html>
