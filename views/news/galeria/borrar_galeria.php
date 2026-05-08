<?php
session_start();
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
require_once(__DIR__ . '/../../../config/conexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    
    // Obtener información de la noticia
    $stmt1 = $conexion->prepare("SELECT image_path FROM events WHERE id = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->bind_result($image_path);
    $stmt1->fetch();
    $stmt1->close(); // ¡IMPORTANTE! Cerrar el primer statement
    $accion = 3;
    if ($image_path) {
    
        // Borrar la imagen
        $sql_noticia = "DELETE FROM events WHERE id = ?";
        $stmt_noticia = $conexion->prepare($sql_noticia);
        $stmt_noticia->bind_param("i", $id);
        $stmt_noticia->execute();

        $_SESSION['mensaje'] = "Imagen borrada correctamente";
    }
}

header("Location: index.php");
exit;
?>
