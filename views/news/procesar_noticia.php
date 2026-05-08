<?php
require_once 'config.php';
include(__DIR__ . '/../../apps/controllers_rol/funtciones.php');
header('Content-Type: application/json');
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
$isLoggedIn = isset($_SESSION['id']);
if (!VerificaPermisos("crear_noticias")) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}
$accion = $_POST['accion'] ?? '';
$response = ['success' => false, 'message' => ''];

try {
    if($accion === 'crear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $titulo = $_POST['titulo'];
        $resumen = $_POST['resumen'];
        $contenido = $_POST['contenido'];
        $autor = $_POST['autor'] ?? null;
        $autor_imagen = $_POST['autor-img'] ?? null;
        $publicar = $_POST['publicar'] ?? null;
        
        if($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $imagen_nombre = subirImagen($_FILES['imagen']);
            $imagen_complementaria_nombre = subirImagen($_FILES['imagen_complementaria']);
            if($imagen_nombre) {
                $stmt = $conn->prepare("INSERT INTO noticias (titulo, imagen_nombre, imagen_complementaria, resumen, contenido, id_usuario, autor, autor_img) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$titulo, $imagen_nombre, $imagen_complementaria_nombre, $resumen, $contenido, $publicar, $autor, $autor_imagen]);

                $_SESSION['mensaje'] = "Noticia creada correctamente, esta pendiente su revision";
                $response['success'] = true;
            } else {
                $response['message'] = "Error al subir la imagen";
            }
        } else {
            $response['message'] = "Debes seleccionar una imagen";
        }
    }
    elseif($accion === 'editar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $titulo = $_POST['titulo'];
        $resumen = $_POST['resumen'];
        $contenido = $_POST['contenido'];
        
        // Obtener la noticia actual
        $stmt = $conn->prepare("SELECT imagen_nombre FROM noticias WHERE id_noticias = ?");
        $stmt->execute([$id]);
        $noticia = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $imagen_nombre = $noticia['imagen_nombre'];
        
        // Procesar nueva imagen si se subió
        if($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            // Eliminar la imagen anterior
            if(file_exists('imagenes/' . $imagen_nombre)) {
                unlink('imagenes/' . $imagen_nombre);
            }
            
            // Subir la nueva imagen
            $imagen_nombre = subirImagen($_FILES['imagen']);
        }
        
        // Actualizar la noticia
        $stmt = $conn->prepare("UPDATE noticias SET titulo = ?, imagen_nombre = ?, resumen = ?, contenido = ?, id_estatus = default WHERE id_noticias = ?");
        $stmt->execute([$titulo, $imagen_nombre, $resumen, $contenido, $id]);
        
        $_SESSION['mensaje'] = "Noticia actualizada correctamente";
        $response['success'] = true;
    }
} catch(PDOException $e) {
    $response['message'] = "Error en la base de datos: " . $e->getMessage();
}

echo json_encode($response);
?>
