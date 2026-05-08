<?php
require __DIR__ . '/../../config/conexion.php';

// Borrar los tickets de prueba generados anteriormente (los que tienen el hash en el asunto)
$conexion->query("DELETE FROM supp_tickets WHERE asunto REGEXP ' - [a-f0-9]{5}$'");

$estados = ['pendiente', 'en_proceso', 'resuelto', 'no_resuelto'];
$departamentos = ['Soporte Técnico', 'Redes', 'Hardware', 'Software', 'Atención al Cliente'];
$asuntos = [
    'Problema con la impresora',
    'No hay conexión a internet',
    'El sistema está lento',
    'Error al iniciar sesión',
    'Pantalla azul en el equipo',
    'Actualización de software fallida',
    'Recuperación de datos',
    'Cambio de contraseña',
    'Falla en el correo electrónico',
    'Problema con el servidor'
];

$descripciones = [
    'He intentado reiniciar pero el problema persiste.',
    'Apareció de repente esta mañana.',
    'Necesito ayuda urgente para continuar trabajando.',
    'El error dice código 500.',
    'A veces funciona y a veces no.',
    'No puedo abrir ningún archivo de Word.',
    'El cable de red parece estar roto.',
    'La impresora hace un ruido extraño y no imprime.',
    'No me llegan los correos de confirmación.',
    'El equipo se apaga solo después de 10 minutos.'
];

// Obtener TODOS los usuarios para distribuir como solicitantes
$res_usuarios = $conexion->query("SELECT id FROM usuarios");
$usuarios = [];
while ($row = $res_usuarios->fetch_assoc()) {
    $usuarios[] = $row['id'];
}
if (empty($usuarios)) {
    $usuarios[] = 1;
}

// Obtener TODOS los técnicos para distribuir como asignados
$res_tec = $conexion->query("SELECT id_usuario FROM supp_tecnicos");
$tecnicos = [];
while ($row = $res_tec->fetch_assoc()) {
    $tecnicos[] = $row['id_usuario'];
}

$start_date = strtotime('2026-01-01 08:00:00');
$end_date = strtotime('2026-05-07 16:00:00');

$inserted = 0;
for ($i = 0; $i < 60; $i++) {
    $rand_timestamp = mt_rand($start_date, $end_date);
    $fecha_creacion = date('Y-m-d H:i:s', $rand_timestamp);
    
    $asunto = $asuntos[array_rand($asuntos)] . ' - ' . substr(md5(mt_rand()), 0, 5);
    $departamento = $departamentos[array_rand($departamentos)];
    $descripcion = $descripciones[array_rand($descripciones)];
    $estado = $estados[array_rand($estados)];
    
    $id_usuario = $usuarios[array_rand($usuarios)];
    
    $asignado_a = 'NULL';
    if ($estado != 'pendiente' && !empty($tecnicos)) {
        $asignado_a = $tecnicos[array_rand($tecnicos)];
    }

    $sql = "INSERT INTO supp_tickets (id_usuario_solicitante, asunto, departamento, descripcion, estado, fecha_creacion, asignado_a) 
            VALUES ('$id_usuario', '$asunto', '$departamento', '$descripcion', '$estado', '$fecha_creacion', $asignado_a)";
            
    if ($conexion->query($sql)) {
        $inserted++;
    } else {
        echo "Error: " . $conexion->error . "\n";
    }
}

echo "Generados $inserted tickets distribuidos exitosamente.";
?>
