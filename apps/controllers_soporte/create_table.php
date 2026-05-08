<?php
include(__DIR__ . '/../../config/conexion.php');
$sql = "CREATE TABLE IF NOT EXISTS `auditoria_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) DEFAULT NULL,
  `usuario_nombre` varchar(255) DEFAULT NULL,
  `accion` varchar(100) DEFAULT NULL,
  `modulo` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `ip_origen` varchar(50) DEFAULT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if ($conexion->query($sql)) {
    echo "Table created.";
} else {
    echo "Error: " . $conexion->error;
}
?>
