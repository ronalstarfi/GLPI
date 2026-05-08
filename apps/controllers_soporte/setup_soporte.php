<?php
require __DIR__ . '/../../config/conexion.php';

$conexion->query("CREATE TABLE IF NOT EXISTS supp_tecnicos (
    id_tecnico INT AUTO_INCREMENT PRIMARY KEY, 
    id_usuario INT NOT NULL, 
    especialidades TEXT, 
    estado_actual ENUM('ausente', 'activo') DEFAULT 'ausente'
)");

$conexion->query("CREATE TABLE IF NOT EXISTS supp_asistencia (
    id_asistencia INT AUTO_INCREMENT PRIMARY KEY, 
    id_usuario INT NOT NULL, 
    fecha DATE NOT NULL, 
    hora_llegada TIME, 
    hora_salida TIME
)");

// Agregamos columna asignado_a a supp_tickets si no existe
$res = $conexion->query("SHOW COLUMNS FROM supp_tickets LIKE 'asignado_a'");
if ($res->num_rows == 0) {
    $conexion->query("ALTER TABLE supp_tickets ADD asignado_a INT NULL");
}

echo "OK";
?>
