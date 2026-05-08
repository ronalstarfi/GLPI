<?php
// Script de Keep-Alive para Clever Cloud
include(__DIR__ . '/../config/conexion.php');

if ($conexion->connect_error) {
    http_response_code(500);
    die("Database Connection Failed");
}

// Ejecutar una consulta súper ligera para registrar actividad en el host
$result = $conexion->query("SELECT 1");

if ($result) {
    http_response_code(200);
    echo "OK";
} else {
    http_response_code(500);
    echo "Query Error";
}

$conexion->close();
?>
