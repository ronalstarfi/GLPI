<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../../config/conexion.php';

$id_rol = isset($_GET['id_rol']) ? intval($_GET['id_rol']) : 0;

// Obtener todos los permisos con su categoría
$permisos = [];
$res = mysqli_query($conexion, "SELECT id_permiso, nombre_permiso, categoria FROM permisos");
while ($row = mysqli_fetch_assoc($res)) {
    $permisos[$row['categoria']][] = $row;
}

// Obtener permisos asignados al rol
$asignados = [];
$res2 = mysqli_query($conexion, "SELECT id_permiso FROM roles_has_permission WHERE id_rol = $id_rol");
while ($row2 = mysqli_fetch_assoc($res2)) {
    $asignados[] = $row2['id_permiso'];
}

echo json_encode([
    'permisos' => $permisos, // agrupados por categoría
    'asignados' => $asignados
]);
exit;
    ?>