<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../PHPMailer/Exception.php';
require '../../PHPMailer/PHPMailer.php';
require '../../PHPMailer/SMTP.php';
// Varios destinatarios
$para  = $email; // atención a la coma

// título
$codigo = rand(1000, 9999);
$imagePath = '/../fondas/assets/img/logosinfondo.png';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {

  $mail->isSMTP();                                            //Send using SMTP
  $mail->Host       = ' smtp.gmail.com';                     //Set the SMTP server to send through
  $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
  $mail->Username   = 'noellesilvadr@gmail.com';                     //SMTP username
  $mail->Password   = 'firmsyfooxmvltld';                          //SMTP password
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
  $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

  //Recipients
  $mail->setFrom('pruebafondas@hotmail.com');
  $mail->addAddress($email, 'Usuario');     //Add a recipient
  $mail->addEmbeddedImage($_SERVER['DOCUMENT_ROOT'] . '/fondas/assets/img/logosinfondo.png', 'logoimg');

  //Content
  $mail->isHTML(true);                                  //Set email format to HTML
  $mail->Subject = 'Confirma tu cambio de contraseña';
  $mail->CharSet = 'UTF-8';
  $mail->Body    = ' <b><!DOCTYPE html>
<html>
<head>
   <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Verificación para restablecer contraseña</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      color: #333333;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 600px;
      margin: 0 auto;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      overflow: hidden;
    }
    .header {
      background-color: #4285f4;
      color: white;
      padding: 20px;
      text-align: center;
    }
    .content {
      padding: 30px;
      background-color: #ffffff;
    }
    .code {
      font-size: 28px;
      font-weight: bold;
      color: #4285f4;
      text-align: center;
      margin: 25px 0;
      letter-spacing: 3px;
    }
    .footer {
      background-color: #f5f5f5;
      padding: 15px;
      text-align: center;
      font-size: 12px;
      color: #777777;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Restablecer tu contraseña</h1>
    </div>
    
    <div class="content">
      <p>Hola,</p>
      <p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta. Utiliza el siguiente código de verificación:</p>
      
      <div class="code">' . $codigo . '</div>
      
      <p>Este código es válido por 30 minutos. Si no has solicitado un restablecimiento de contraseña, puedes ignorar este mensaje.</p>
      
      <p> <a href="http://localhost/fondas/views/auth/reset_contrase%C3%B1a.php?email=' . $email . '&token=' . $token . '"> para restablecer haz click aqui </a></p>

      <p>Gracias,</p>
      <p>El equipo de <img src="cid:logoimg" alt="logo de la empresa" style="width:120px; height:auto;"> </p>
    </div>
    
    <div class="footer">
      <p>© ' . date('Y') . ' . Todos los derechos reservados.</p>
      <p>Si tienes alguna pregunta, contáctanos en <a href="mailto:"></a></p>
    </div>
  </div>
</body>
</html></b>';
  $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

  $mail->send();
  $enviado=true;
  $_SESSION['reset_data'] = [
    'email' => $email,
    'codigo' => $codigo,
    'expiracion' => time() + 700
  ];
} catch (Exception $e) {
  echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
