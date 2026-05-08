<?php 


function CargarPermisos($id_usuario, $conexion) {
$sql ="SELECT p.nombre_permiso FROM permisos p 
JOIN roles_has_permission rp ON p.id_permiso = rp.id_permiso 
JOIN roles r ON rp.id_rol = r.id_rol JOIN usuario_has_rol ur ON
r.id_rol = ur.id_rol 
WHERE ur.id_usuario= ? AND r.id_estatus = 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt ->get_result();

$permisos=[];

while($row = $result->fetch_assoc()){
    $permisos[] = $row['nombre_permiso'];
}
  $_SESSION['permisos'] = $permisos;
}

function VerificaPermisos($permiso) {
    if (!isset($_SESSION['permisos'])) {
        return false;
    }
    return in_array($permiso, $_SESSION['permisos']);
}

?>