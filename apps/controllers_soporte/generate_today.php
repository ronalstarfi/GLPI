<?php
require __DIR__ . '/../../config/conexion.php';

$fecha_hoy = date('Y-m-d H:i:s');
$conexion->query("INSERT INTO supp_tickets (id_usuario_solicitante, asunto, departamento, descripcion, estado, fecha_creacion, asignado_a) VALUES (1, 'Ticket de prueba de hoy 1', 'Soporte Técnico', 'Prueba 1', 'pendiente', '$fecha_hoy', NULL)");
$conexion->query("INSERT INTO supp_tickets (id_usuario_solicitante, asunto, departamento, descripcion, estado, fecha_creacion, asignado_a) VALUES (1, 'Ticket de prueba de hoy 2', 'Redes', 'Prueba 2', 'en_proceso', '$fecha_hoy', 1)");
$conexion->query("INSERT INTO supp_tickets (id_usuario_solicitante, asunto, departamento, descripcion, estado, fecha_creacion, asignado_a) VALUES (1, 'Ticket de prueba de hoy 3', 'Hardware', 'Prueba 3', 'resuelto', '$fecha_hoy', 1)");

echo "3 tickets generados para hoy.";
?>
