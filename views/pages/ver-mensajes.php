<?php
session_start();
$isLoggedIn = isset($_SESSION['id']);

$conexion = new mysqli('localhost', "root", "", "prueba");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_id'])) {
    $idEliminar = intval($_POST['eliminar_id']);
    $stmt = $conexion->prepare("DELETE FROM mensajes_contacto WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $idEliminar);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: ver-mensajes.php');
    exit();
}

$sql = "SELECT id, email, direccion, mensaje, fecha FROM mensajes_contacto ORDER BY fecha DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mensajes Recibidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
       body {
    font-family: 'Poppins', sans-serif;
    background: rgba(62, 126, 3, 0.1); 
    min-height: 100vh;
    padding: 2rem 1rem;
    color: #133a01; 
}
h1 {
    font-weight: 600;
    margin-bottom: 2rem;
    text-align: center;
    color: #569002; 
    text-shadow: 0 1px 3px rgba(19, 58, 1, 0.2);
}
.card-message {
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(44,62,80,0.1);
    margin-bottom: 1.5rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    background: #ffffff;
    position: relative;
}
.card-message:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(44,62,80,0.15);
}
.card-header {
    background: linear-gradient(90deg, #3d3602 70%, #2c2707 100%); 
    color: #a2bf05; 
    font-weight: 600;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
}
.card-body {
    padding: 1rem 1.25rem;
    font-size: 1rem;
    color: #133a01; 
}
.message-text {
    white-space: pre-wrap;
}
.fecha {
    font-size: 0.85rem;
    color: #77a801; 
    font-style: italic;
}
.no-messages {
    font-size: 1.1rem;
    color: #2c2707; 
    text-align: center;
    margin-top: 3rem;
}
.btn-back {
    margin-bottom: 2rem;
    display: inline-flex;
    align-items: center;
    color: #569002; 
    font-weight: 600;
    text-decoration: none;
    border: 2px solid #569002;
    border-radius: 25px;
    padding: 0.4rem 1.2rem;
    transition: background-color 0.3s, color 0.3s;
}
.btn-back:hover {
    background-color: #569002;
    color: white;
    text-decoration: none;
}
.btn-back i {
    margin-right: 0.5rem;
}
.btn-eliminar {
    background-color: #a2bf05; 
    border: none;
    color: #133a01; 
    font-weight: 600;
    border-radius: 20px;
    padding: 0.3rem 0.8rem;
    font-size: 0.85rem;
    cursor: pointer;
    transition: background-color 0.3s;
}
.btn-eliminar:hover {
    background-color: #77a801; 
}
@media (max-width: 576px) {
    body {
        padding: 1rem 0.5rem;
    }
    .card-body {
        font-size: 0.95rem;
    }
}

    </style>
</head>
<body>
    <div class="container">
        <a href="contactanos.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver a Contactanos
        </a>
        <h1>Mensajes Recibidos</h1>

        <?php
        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                ?>
                <div class="card card-message">
                    <div class="card-header">
                        <div>
                            <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($fila['email']); ?>
                            <div class="fecha"><?php echo date('d/m/Y H:i', strtotime($fila['fecha'])); ?></div>
                        </div>
                        <form method="post" onsubmit="return confirm('¿Estás seguro de eliminar este mensaje?');" style="margin:0;">
                            <input type="hidden" name="eliminar_id" value="<?php echo $fila['id']; ?>">
                            <button type="submit" class="btn-eliminar" title="Eliminar mensaje">
                                <i class="fas fa-trash-alt"></i> Eliminar
                            </button>
                        </form>
                    </div>
                    <div class="card-body">
                        <p><strong>Dirección:</strong> <?php echo htmlspecialchars($fila['direccion']); ?></p>
                        <p class="message-text"><?php echo nl2br(htmlspecialchars($fila['mensaje'])); ?></p>
                    </div>
                </div>
                <?php
            }
        } else {
            ?>
            <p class="no-messages">No hay mensajes para mostrar.</p>
            <?php
        }
        $conexion->close();
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
