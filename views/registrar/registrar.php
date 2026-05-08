<?php
ob_start();
session_start();
include(__DIR__ . '/../../config/conexion.php');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - FONDAS</title>
    <!-- Usamos el mismo Bootstrap que acabamos de configurar -->
    <link rel="stylesheet" href="/../fondas/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: "Georama", "Inter", sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .registro-wrapper {
            background-color: #ffffff;
            border-radius: 20px;
            width: 100%;
            max-width: 700px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .logo {
            max-width: 120px;
            margin-bottom: 1.5rem;
        }

        .btn-primary-custom {
            background-color: #A70336;
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(167, 3, 54, 0.2);
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: #8e022e;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(167, 3, 54, 0.3);
        }

        .btn-volver {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #A70336;
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .btn-volver:hover {
            background-color: #820229;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    <a href="/../fondas/views/auth/login.php" class="btn-volver">◀ Volver al Login</a>

    <div class="registro-wrapper">
        <div class="text-center">
            <img src="/../fondas/assets/img/logonuevo.png" class="logo" alt="Logo Fondas">
            <h2 class="fw-bold mb-4" style="color: #2c3e50;">Registro de Nuevo Usuario</h2>
        </div>

        <?php
        // Aquí incluiremos el controlador cuando esté listo. 
        // include(__DIR__ . '/../../apps/controllers_login/controlador_registro_publico.php');
        ?>

        <form method="post" id="registroForm" action="">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required>
                        <label for="nombre">Nombre</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido"
                            required>
                        <label for="apellido">Apellido</label>
                    </div>
                </div>

                <!-- Cédula -->
                <div class="col-md-6">
                    <div class="d-flex gap-2">
                        <div class="form-floating" style="width: 100px; flex-shrink: 0;">
                            <select class="form-select" id="nacionalidad" name="nacionalidad">
                                <option value="V">V</option>
                                <option value="E">E</option>
                                <option value="J">J</option>
                                <option value="G">G</option>
                            </select>
                            <label for="nacionalidad">Tipo</label>
                        </div>
                        <div class="form-floating flex-grow-1">
                            <input type="text" class="form-control" id="cedula_num" placeholder="Cédula" required>
                            <label for="cedula_num">Cédula</label>
                            <input type="hidden" id="cedula" name="cedula">
                        </div>
                    </div>
                </div>

                <!-- Correo -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="correo" name="correo" placeholder="Correo"
                            required>
                        <label for="correo">Correo Electrónico</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Teléfono"
                            required>
                        <label for="telefono">Teléfono</label>
                    </div>
                </div>

                <div class="col-md-6"></div> <!-- Espaciador -->

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="contrasena" name="contrasena"
                            placeholder="Contraseña" required>
                        <label for="contrasena">Contraseña</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="confirmar_contrasena"
                            name="confirmar_contrasena" placeholder="Confirmar" required>
                        <label for="confirmar_contrasena">Confirmar Contraseña</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <div class="g-recaptcha" data-sitekey="6LelMV4rAAAAAKhw_81g6I6IboyRCfYhUizqiBw9"></div>
            </div>

            <div class="mt-4 d-grid">
                <button type="submit" name="registrar" value="1" class="btn btn-primary-custom btn-lg fw-bold">Completar
                    Registro</button>
            </div>
        </form>
    </div>

    <script src="/../fondas/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cedulaNumEl = document.getElementById('cedula_num');
            const nacionalidadEl = document.getElementById('nacionalidad');
            const cedulaHiddenEl = document.getElementById('cedula');
            const form = document.getElementById('registroForm');

            function validarCedula() {
                const raw = (cedulaNumEl.value || '').trim().replace(/\D/g, '');
                const letra = nacionalidadEl.value;
                cedulaNumEl.value = raw;
                cedulaHiddenEl.value = letra + raw;
                return raw.length >= 5;
            }

            cedulaNumEl.addEventListener('input', validarCedula);
            nacionalidadEl.addEventListener('change', validarCedula);

            form.addEventListener('submit', function (e) {
                validarCedula();
                const p1 = document.getElementById('contrasena').value;
                const p2 = document.getElementById('confirmar_contrasena').value;
                if (p1 !== p2) {
                    e.preventDefault();
                    alert('Las contraseñas no coinciden.');
                }
            });
        });
    </script>
</body>

</html>
