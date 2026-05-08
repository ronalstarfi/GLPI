<?php
session_start();
if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
    
}
function validarFecha($fecha, $formato = 'Y-m-d')
{
    $dateTime = DateTime::createFromFormat($formato, $fecha);
    return $dateTime && $dateTime->format($formato) === $fecha;
}

require_once(__DIR__ . '/../../../config/conexion.php');

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
        $accion = $_POST['accion'];

        if ($accion === 'crear') {
            // Validar campos requeridos
            $required = ['title', 'date', 'category'];
            foreach ($required as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("El campo $field es requerido");
                }
            }

    

          

            // Procesar datos
            $title = trim($_POST['title']);
            $date = $_POST['date'];
            $description = trim($_POST['description']);
            $link = !empty($_POST['link']) ? filter_var($_POST['link'], FILTER_SANITIZE_URL) : '';
            $category = $_POST['category'];
            $image_path = '';

            // Validar fecha
            if (!validarFecha($date)) {
               throw new Exception("Fecha inválida");
            }

            // Validar y subir imagen
            if (!isset($_FILES['event_image']) || $_FILES['event_image']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Debe subir una imagen para el evento");
            }

            $target_dir = __DIR__ . "/images/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            $file = $_FILES['event_image'];
            $file_name = uniqid() . '_' . basename($file['name']);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Validar que es una imagen
            $check = getimagesize($file['tmp_name']);
            if ($check === false) {
                throw new Exception("El archivo no es una imagen válida");
            }

            // Validar tamaño (ejemplo: máximo 5MB)
            if ($file['size'] > 5000000) {
                throw new Exception("La imagen es demasiado grande (máximo 5MB)");
            }

            // Validar formato
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($imageFileType, $allowed_types)) {
                throw new Exception("Solo se permiten archivos JPG, JPEG, PNG y GIF");
            }

            // Mover archivo
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $image_path = 'images/' . $file_name;
            } else {
                throw new Exception("Error al subir la imagen");
            }

            // Insertar en BD
            $stmt = $conexion->prepare("INSERT INTO events (title, date, description, image_path, link, category) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $title, $date, $description, $image_path, $link, $category);

            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = "Evento agregado exitosamente";
            } else {
                throw new Exception("Error al agregar evento: " . $stmt->error);
            }
            $stmt->close();
        }
    } else {
        throw new Exception("Método no permitido");
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
} finally {
    $conexion->close();
    // Solo envía el JSON, nada más
    die(json_encode($response));
}
?>

<!--<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración de Eventos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .admin-container {
            max-width: 600px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .admin-container h1 {
            text-align: center;
            color: #007bff;
            margin-bottom: 30px;
        }

        .admin-container form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .admin-container form input[type="text"],
        .admin-container form textarea,
        .admin-container form input[type="file"],
        .admin-container form select {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn-volver {
            background-color: #3498db;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            margin-bottom: 10px;
        }

        .btn-volver:hover {
            background-color: #2980b9;
        }

        .admin-container form textarea {
            resize: vertical;
            min-height: 80px;
        }

        .admin-container form button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
        }

        .admin-container form button:hover {
            background-color: #218838;
        }

        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        input[type="date"] {
            width: 200px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="date"]::-webkit-datetime-edit-month-field,
        input[type="date"]::-webkit-datetime-edit-day-field,
        input[type="date"]::-webkit-datetime-edit-year-field {
            color: blue;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <h1>Agregar Nuevo Evento</h1>

        <form action="admin.php" method="POST" enctype="multipart/form-data">
            <a href="index.php" class="btn-volver">Volver a la Galeria</a>
            <label for="title">Título del Evento:</label>
            <input type="text" id="title" name="title" required>

            <label for="fecha">Fecha del Evento:</label>
            <input type="date" id="date" name="date">
            <label for="description">Descripción:</label>
            <textarea id="description" name="description"></textarea>

            <label for="event_image">Imagen del Evento:</label>
            <input type="file" id="event_image" name="event_image" accept="image/*">

            <label for="link">Enlace (URL) de Más Información:</label>
            <input type="text" id="link" name="link">

            <label for="category">Categoría:</label>
            <select id="category" name="category" required>
                <option value="">Selecciona una categoría</option>
                <option value="Conferencias">Conferencias</option>
                <option value="Ferias">Ferias</option>
                <option value="Webinars">Webinars</option>
                <option value="Talleres">Talleres</option>
                <option value="Otros">Otros</option>
            </select>

            <button type="submit">Agregar Evento</button>
        </form>
    </div>
</body>

</html>-->
