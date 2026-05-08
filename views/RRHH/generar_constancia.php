<?php
session_start();
include(__DIR__ . '/../../config/conexion.php');

$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constancia de Trabajo</title>
    <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
</head>

<body>
    <div class="backgroundcintillo">
        <img class="cintillo" src="/../fondas/assets/img/cintillo.png" alt="cintillo oficial">
    </div>

    <!-- ELEMENTOS PARA FONDO ANIMADO -->
    <div class="bg-blob b1" aria-hidden="true"></div>
    <div class="bg-blob b2" aria-hidden="true"></div>
    <div class="bg-blob b3" aria-hidden="true"></div>

    <div class="page-content">

        <h1>Generar Constancia de Trabajo</h1>

        <form action="/../fondas/apps/controllers_reporte/constancia_trabajo.php" method="post">
            <input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $usuario['id']; ?>" required>
            <br><br>
            <div class="form-actions">
                <button type="submit" class="btn-constancia">Generar Constancia</button>
            </div>
        </form>
        <a href="/../fondas/views/RRHH/gestion-humana.php" class="btn-volver">◀ Volver</a>

    </div> <!-- /.page-content -->
</body>

</html>
<style>
    /* Estilos profesionales y sobrios */
    :root {
        --bg-1: #f6f8fa;
        --bg-2: #eef3f7;
        --card: #ffffff;
        --text: #243240;
        --muted: #6c757d;
        --accent: #0d6efd;
        /* color principal */
        --glass: rgba(255, 255, 255, 0.72);
    }

    html,
    body {
        height: 100%;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        color: var(--text);
        background: linear-gradient(180deg, var(--bg-1), var(--bg-2));
    }

    /* Fondos decorativos muy sutiles */
    .bg-blob {
        position: fixed;
        border-radius: 50%;
        filter: blur(36px);
        opacity: 0.12;
        pointer-events: none;
        z-index: 0;
        transform-origin: center;
    }

    .bg-blob.b1 {
        width: 320px;
        height: 320px;
        background: var(--accent);
        left: -80px;
        top: -40px;
        animation: float 12s ease-in-out infinite;
    }

    .bg-blob.b2 {
        width: 260px;
        height: 260px;
        background: #0b5ed7;
        right: -60px;
        bottom: -80px;
        animation: float 14s ease-in-out infinite;
    }

    .bg-blob.b3 {
        width: 180px;
        height: 180px;
        background: #3b82f6;
        left: 60%;
        top: 28%;
        animation: float 16s ease-in-out infinite;
    }

    @keyframes float {
        0% {
            transform: translateY(0) rotate(0deg);
        }

        50% {
            transform: translateY(-14px) rotate(8deg);
        }

        100% {
            transform: translateY(0) rotate(0deg);
        }
    }

    /* Contenedor principal: centro horizontal y aspecto tipo tarjeta */
    .page-content {
        position: relative;
        z-index: 1;
        max-width: 760px;
        margin: 48px auto;
        padding: 28px;
        background: var(--glass);
        backdrop-filter: blur(6px);
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(33, 37, 41, 0.08);
        color: var(--text);
        min-height: 220px;
    }

    /* H1: tamaño, peso y pequeño detalle visual */
    .page-content h1 {
        margin: 0 0 12px 0;
        font-size: 1.45rem;
        font-weight: 600;
        text-align: center;
        color: #1f2a37;
        letter-spacing: -0.2px;
        line-height: 1.2;
        position: relative;
    }

    /* Línea decorativa debajo del h1 */
    .page-content h1::after {
        content: "";
        display: block;
        width: 56px;
        height: 4px;
        background: linear-gradient(90deg, rgba(13, 110, 253, 0.95), rgba(13, 110, 253, 0.6));
        border-radius: 4px;
        margin: 10px auto 0;
        box-shadow: 0 6px 18px rgba(13, 110, 253, 0.06);
    }

    /* Botón centrado y discreto */
    .form-actions {
        display: flex;
        justify-content: center;
        margin-top: 18px;
    }

    .btn-constancia {
        background: linear-gradient(180deg, var(--accent), #0b5ed7);
        color: #fff;
        padding: 0.6rem 1.2rem;
        font-size: 0.98rem;
        font-weight: 600;
        border: 0;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(11, 94, 215, 0.12);
        cursor: pointer;
        transition: transform .12s ease, box-shadow .12s ease, opacity .12s;
        min-width: 200px;
        text-align: center;
    }

    .btn-constancia:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(11, 94, 215, 0.16);
    }

    .btn-constancia:active {
        transform: translateY(0);
    }

    .btn-constancia:focus {
        outline: 3px solid rgba(13, 110, 253, 0.12);
        outline-offset: 3px;
    }

    .btn-volver {
        position: fixed;
        top: 15px;
        left: 15px;
        background-color: #0b5ed7;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        font-size: 18px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        transition: background-color 0.3s;
        z-index: 1000;
    }

    .btn-volver:hover {
        background-color: #2074f1ff;
    }

    /* Ajustes responsive */
    @media (max-width: 600px) {
        .page-content {
            margin: 20px 12px;
            padding: 18px;
        }

        .page-content h1 {
            font-size: 1.25rem;
        }

        .bg-blob.b1,
        .bg-blob.b2,
        .bg-blob.b3 {
            display: none;
        }
    }
</style>
