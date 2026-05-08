<?php
// Archivo backend para procesar el registro
include(__DIR__ . '/../../config/conexion.php');

// Importar clases de PHPMailer al espacio de nombres global
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Requerir los archivos de PHPMailer (ajusta la ruta según tu estructura)
require __DIR__ . '/../../PHPMailer/Exception.php';
require __DIR__ . '/../../PHPMailer/PHPMailer.php';
require __DIR__ . '/../../PHPMailer/SMTP.php';

function enviarCorreoBienvenida($correoDestino, $nombreUsuario) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor (Ajusta con tus credenciales)
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                     // Servidor SMTP
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = 'tu_correo@gmail.com';                // Tu correo
        $mail->Password   = 'tu_contraseña_de_aplicacion';        // Tu contraseña de app
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            
        $mail->Port       = 465;                                    

        // Remitente y destinatario
        $mail->setFrom('tu_correo@gmail.com', 'Sistema FONDAS');
        $mail->addAddress($correoDestino, $nombreUsuario);     

        // Contenido del correo
        $mail->isHTML(true);                                  
        $mail->Subject = '¡Bienvenido a FONDAS!';
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 10px; overflow: hidden;'>
                <div style='background-color: #A70336; padding: 20px; text-align: center;'>
                    <h2 style='color: white; margin: 0;'>Registro Exitoso</h2>
                </div>
                <div style='padding: 30px;'>
                    <p>Hola <b>{$nombreUsuario}</b>,</p>
                    <p>Tu registro en el sistema FONDAS se ha completado exitosamente.</p>
                    <p>Ya puedes iniciar sesión con tu cédula y la contraseña que creaste.</p>
                    <br>
                    <p>Saludos cordiales,<br>El equipo de FONDAS.</p>
                </div>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log del error: echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        return false;
    }
}

// Aquí iría tu lógica de registro a la base de datos
// if (isset($_POST['registrar'])) { 
//      ... insertar en BD ...
//      if ($insercion_exitosa) {
//          enviarCorreoBienvenida($_POST['correo'], $_POST['nombre']);
//      }
// }
?>
