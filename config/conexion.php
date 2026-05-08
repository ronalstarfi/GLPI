<?php
/**
 * Conexión Local (XAMPP)
 * Optimizada para uso sin latencia.
 */

$local_host = '127.0.0.1';
$local_user = 'root';
$local_pass = 'PARALELEPIPEDO3312';
$local_db = 'glpi_tickets'; // Base de datos para el sistema de tickets GLPI

$conexion = new mysqli($local_host, $local_user, $local_pass, $local_db);

if ($conexion->connect_error) {
    die("Error crítico: No se pudo conectar al servidor local XAMPP. " . $conexion->connect_error);
}

// Establecer codificación
$conexion->set_charset("utf8");
?>