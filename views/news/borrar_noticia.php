<?php
require_once 'config.php';
include(__DIR__ . '/../../config/conexion.php');
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}

if (!VerificaPermisos("borrar_noticia")) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
$isLoggedIn = isset($_SESSION['id']);



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Obtener información de la noticia para borrar la imagen
    $stmt = $conn->prepare("SELECT imagen_nombre FROM noticias WHERE id_noticias = ?");
    $stmt->execute([$id]);
    $noticia = $stmt->fetch(PDO::FETCH_ASSOC);
    $accion = 3;
    if ($noticia) {
        // Borrar la noticia
        $sql_noticia = "UPDATE noticias SET id_estatus = ? WHERE id_noticias = ?";
        $stmt_noticia = $conexion->prepare($sql_noticia);
        $stmt_noticia->bind_param("si", $accion, $id);
        $stmt_noticia->execute();

        $_SESSION['mensaje'] = "Noticia borrada correctamente";
    }
}

header("Location: noticias.php");
exit;
