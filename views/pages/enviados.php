<?php
session_start();

// Conexión a la base de datos
$servername = "localhost";  // Cambia si es diferente
$username = "jonasp";   // Tu usuario MySQL
$password = "1234";  // Tu contraseña MySQL
$dbname = "contact_form";

$conn = new mysqli($servername, $username, $password, $dbname);

// Revisa conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtener y limpiar datos del formulario
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $direccion = $conn->real_escape_string($_POST['direccion']);
    $mensaje = $conn->real_escape_string($_POST['mensaje']);

    // Insertar en la base de datos
    $sql = "INSERT INTO contactos (email, direccion, mensaje) VALUES ('$email', '$direccion', '$mensaje')";

    if ($conn->query($sql) === TRUE) {
        // Preparar correo para enviar a Papercut@user.com
        $to = "Papercut@user.com";
        $subject = "Nuevo mensaje de contacto";
        $body = "Has recibido un nuevo mensaje de contacto:\n\n"
                . "Correo: $email\n"
                . "Dirección: $direccion\n"
                . "Mensaje:\n$mensaje\n";
        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            echo "<script>alert('Mensaje enviado correctamente'); window.location.href = 'contactanos.php';</script>";
        } else {
            echo "<script>alert('Error al enviar correo'); window.location.href = 'contactanos.php';</script>";
        }
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
