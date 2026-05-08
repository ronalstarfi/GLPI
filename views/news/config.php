<?php
session_start();

$host = 'localhost';
$dbname = 'prueba';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit;
}

// Función para subir imágenes
function subirImagen($imagen) {
    $directorio = 'imagenes/';
    if(!is_dir($directorio)) {
        mkdir($directorio, 0755, true);
    }
    
    $nombre_archivo = uniqid() . '.' . pathinfo($imagen['name'], PATHINFO_EXTENSION);
    $ruta_destino = $directorio . $nombre_archivo;
    
    if(move_uploaded_file($imagen['tmp_name'], $ruta_destino)) {
        return $nombre_archivo;
    }
    return false;
}
?>
