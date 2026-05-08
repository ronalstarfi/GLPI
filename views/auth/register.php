<?php
session_start();
include(__DIR__ . '/../../config/conexion.php');
$ip = $_SERVER['REMOTE_ADDR'];
@$captcha = $_POST['g-recaptcha-response'];
$secretkey = "6LelMV4rAAAAABJk6F3doUA9UkoVAIIu-Ki2sETN";
@$contraseña = $_GET['contraseña'];

if (empty($_SESSION['id'])) {
    http_response_code(403); // Prohibido
    die('Acceso denegado');
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar</title>
    <link rel="stylesheet" href="/../fondas/assets/estilo/style.css">
    <link rel="icon" href="/../fondas/assets/img/icofondas.ico">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>

    <img src="/../fondas/assets/img/granjero5.png" class="oficina">
    <form method="post" class="registrar" id="registroForm">
        <img src="/../fondas/assets/img/logonuevo.png" class="logo">

        <h2>Registrar usuario</h2>
        <?php


        include(__DIR__ . '/../../apps/controllers_login/controlador_register.php');
        ?>
                <div id="seccion1" class="seccion-formulario">
            <div class="input-group">
                <input type="text" id="nombre" name="nombre" placeholder=" ">
                <label for="nombre" class="input-label">Nombre</label>
                <span class="error-message" id="error-nombre"></span>
            </div>

            <div class="input-group">
                <input type="text" id="apellido" name="apellido" placeholder=" ">
                <label for="apellido" class="input-label">Apellido</label>
                <span class="error-message" id="error-apellido"></span>
            </div>
            <div class="input-group">
                <input type="text" id="cedula" name="cedula" placeholder=" ">
                <label for="cedula" class="input-label">Cedula</label>
                <span class="error-message" id="error-cedula"></span>
            </div>

            <button type="button" class="btn-siguiente" onclick="validarSeccion1()">Siguiente</button>
        </div>


        <div id="seccion2" class="seccion-formulario" style="display:none;">
            <div class="input-group">
                <input type="text" id="telefono" name="telefono" placeholder=" ">
                <label for="telefono" class="input-label">Numero de telefono</label>
                <span class="error-message" id="error-telefono"></span>
            </div>

            <div class="input-group">
                <input type="email" id="correo" name="correo" placeholder=" ">
                <label for="correo" class="input-label">Correo</label>
                <span class="error-message" id="error-email"></span>
            </div>

            <div class="input-group">
                <input type="email" id="confirmar-correo" name="confirmar_correo" placeholder=" ">
                <label for="confirmar-correo" class="input-label">Confirmar Correo</label>
            </div>
            <button type="button" class="btn-siguiente" onclick="validarSeccion2()">Siguiente</button>
        </div>

        <div id="seccion3" class="seccion-formulario" style="display:none;">
            <div class="input-group">
                <input type="text" id="cargo" name="cargo" placeholder=" ">
                <label for="cargo" class="input-label">Cargo</label>
                <span class="error-message" id="error-cargo"></span>
            </div>

            <div class="input-group">
                <input type="text" id="dependencia" name="dependencia" placeholder=" ">
                <label for="dependencia" class="input-label">Dependencia</label>
                <span class="error-message" id="error-dependencia"></span>
            </div>

            <div class="input-group">
                <input type="text" id="direccion" name="direccion" placeholder=" ">
                <label for="direccion" class="input-label">Direccion</label>
                <span class="error-message" id="error-direccion"></span>
            </div>

            <div class="input-group">
                        <input onclick="document.getElementById('date').showPicker()" type="date" id="fecha_nacimiento" name="fecha_nacimiento" max="<?= $date ?>" required>
                <label for="fecha_nacimiento" class="input-label">Fecha de Nacimiento</label>
                <span class="error-message" id="error-fecha_nacimiento"></span>
            </div>

            <button type="button" class="btn-siguiente" onclick="validarSeccion3()">Siguiente</button>
        </div>

        <div id="seccion4" class="seccion-formulario" style="display:none;">

            <div class="input-group">
                <div class="form-group">
                    <label for="rol">Rol:</label>
                    <select name="rol" id="rol" class="form-control" required>
                        <option value="" disabled selected>Selecciona un rol</option>

                        <?php
                        $query = "SELECT * FROM roles";
                        $result = mysqli_query($conexion, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <option value="<?php echo $row['id_rol']; ?>"><?php echo $row['nombre_rol']; ?></option>
                        <?php }
                        ?>

                    </select>
                </div>
            </div>

            <div class="input-group">
                <input type="password" id="contrasena" name="contrasena" placeholder=" ">
                <label for="contrasena" class="input-label">Contraseña</label>
                <span class="error-message" id="error-contrasena"></span>
            </div>

            <div class="input-group">
                <input type="password" id="confirmar-contrasena" name="confirmar_contrasena" placeholder=" ">
                <label for="confirmar-contrasena" class="input-label">Confirmar Contraseña</label>
                <span class="error-message" id="error-confirmar"></span>
            </div>
            <div class="input-group">
                <div class="g-recaptcha" data-sitekey="6LelMV4rAAAAAKhw_81g6I6IboyRCfYhUizqiBw9">
                </div>
                <input id="btnenviar-final" name="registrar" type="submit" value="Registrar" onclick="return validarFinal()">
            </div>
        </div>
    </form>
    <a href="/../fondas/views/RRHH/ver_perfil.php" class="btn-volver">◀ Volver</a>



    <script>
        // Aquí puedes agregar cualquier script adicional que necesites
        // Función para mostrar/ocultar secciones
        function mostrarSeccion(numeroSeccion) {
            document.querySelectorAll('.seccion-formulario').forEach(seccion => {
                seccion.style.display = 'none';
            });
            document.getElementById('seccion' + numeroSeccion).style.display = 'block';
        }

        // Validación de la sección 1
        function validarSeccion1() {
            let valido = true;
            const nombre = document.getElementById('nombre').value.trim();
            const apellido = document.getElementById('apellido').value.trim();
            const cedula = document.getElementById('cedula').value.trim();


            // Validar nombre
            if (nombre === '') {
                document.getElementById('error-nombre').textContent = 'El nombre es obligatorio';
                document.getElementById('error-nombre').style.display = 'block';
                valido = false;
            } else if (nombre.length < 3) {
                document.getElementById('error-nombre').textContent = 'El nombre debe tener al menos 3 caracteres';
                document.getElementById('error-nombre').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-nombre').style.display = 'none';
            }

            // Validar apellido
            if (apellido === '') {
                document.getElementById('error-apellido').textContent = 'El apellido es obligatorio';
                document.getElementById('error-apellido').style.display = 'block';
                valido = false;
            } else if (apellido.length < 3) {
                document.getElementById('error-apellido').textContent = 'El apellido debe tener al menos 3 caracteres';
                document.getElementById('error-apellido').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-apellido').style.display = 'none';
            }


            // Validar cédula (ejemplo para Venezuela)
            if (cedula === '') {
                document.getElementById('error-cedula').textContent = 'La cédula es obligatoria';
                document.getElementById('error-cedula').style.display = 'block';
                valido = false;
            } else if (!/^[VEve]\d{5,8}$/.test(cedula)) {
                document.getElementById('error-cedula').textContent = 'Formato de cédula inválido (Ej: V1234567)';
                document.getElementById('error-cedula').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-cedula').style.display = 'none';
            }



            // Si todo es válido, avanzar
            if (valido) {
                mostrarSeccion(2);
            }
        }


        // Validación de la sección 2
        function validarSeccion2() {
            let valido = true;
            const telefono = document.getElementById('telefono').value.trim();
            const email = document.getElementById('correo').value.trim();
            const confirmarEmail = document.getElementById('confirmar-correo').value.trim();


            // Validar teléfono
            if (telefono === '') {
                document.getElementById('error-telefono').textContent = 'El teléfono es obligatorio';
                document.getElementById('error-telefono').style.display = 'block';
                valido = false;
            } else if (telefono.length < 10 || telefono.length > 15 || !/^\d+$/.test(telefono)) {
                document.getElementById('error-telefono').textContent = 'El teléfono debe ser válido';
                document.getElementById('error-telefono').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-telefono').style.display = 'none';
            }

            // Validar email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === '') {
                document.getElementById('error-email').textContent = 'El email es obligatorio';
                document.getElementById('error-email').style.display = 'block';
                valido = false;
            } else if (!emailRegex.test(email)) {
                document.getElementById('error-email').textContent = 'Ingrese un email válido';
                document.getElementById('error-email').style.display = 'block';
                valido = false;
            } else if (!email === confirmarEmail) {
                document.getElementById('error-email').textContent = 'Los correos no coinciden';
                document.getElementById('error-email').style.display = 'block';
                valido = false;


            } else {
                document.getElementById('error-email').style.display = 'none';
            }

            // Si todo es válido, avanzar
            if (valido) {
                mostrarSeccion(3);
            }
        }

        // Validación de la sección 3
        function validarSeccion3() {
            let valido = true;
            const cargo = document.getElementById('cargo').value.trim();
            const dependencia = document.getElementById('dependencia').value.trim();


            // Validar cargo
            if (cargo === '') {
                document.getElementById('error-cargo').textContent = 'El cargo es obligatorio';
                document.getElementById('error-cargo').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-cargo').style.display = 'none';
            }

            // Validar dependencia
            if (dependencia === '') {
                document.getElementById('error-dependencia').textContent = 'La dependencia es obligatoria';
                document.getElementById('error-dependencia').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-dependencia').style.display = 'none';
            }

            // Validar dependencia
            if (direccion === '') {
                document.getElementById('error-direccion').textContent = 'La direccion es obligatoria';
                document.getElementById('error-direccion').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-direccion').style.display = 'none';
            }

            // Si todo es válido, avanzar
            if (valido) {
                mostrarSeccion(4);
            }
        }




        // Validación final al enviar
        function validarFinal() {
            let valido = true;
            const contrasena = document.getElementById('contrasena').value;
            const confirmar = document.getElementById('confirmar-contrasena').value;


            // Validar contraseña
            if (contrasena === '') {
                document.getElementById('error-contrasena').textContent = 'La contraseña es obligatoria';
                document.getElementById('error-contrasena').style.display = 'block';
                valido = false;
            } else if (contrasena.length < 4) {
                document.getElementById('error-contrasena').textContent = 'La contraseña debe tener al menos 4 caracteres';
                document.getElementById('error-contrasena').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-contrasena').style.display = 'none';
            }


            // Validar confirmación
            if (confirmar !== contrasena) {
                document.getElementById('error-confirmar').textContent = 'Las contraseñas no coinciden';
                document.getElementById('error-confirmar').style.display = 'block';
                valido = false;
            } else {
                document.getElementById('error-confirmar').style.display = 'none';
            }

            // Si todo es válido, el formulario se enviará
            return valido;
        }

        function guardarEstadoFormulario() {
            const formData = {};

            // Guardar todos los campos de entrada excepto botones
            document.querySelectorAll('#registroForm input:not([type="button"]):not([type="submit"])').forEach(input => {
                formData[input.name] = input.value;
            });

            // Guardar también qué sección está visible
            const seccionVisible = document.querySelector('.seccion-formulario[style="display: block;"]') ||
                document.querySelector('.seccion-formulario:not([style*="display: none"])');
            if (seccionVisible) {
                formData.ultimaSeccion = seccionVisible.id.replace('seccion', '');
            }

            // Almacenar en sessionStorage
            sessionStorage.setItem('formularioRegistro', JSON.stringify(formData));
        }

        // Función para cargar el estado guardado
        function cargarEstadoGuardado() {
            const datosGuardados = sessionStorage.getItem('formularioRegistro');
            if (datosGuardados) {
                const datos = JSON.parse(datosGuardados);

                // Rellenar los campos
                for (const [name, value] of Object.entries(datos)) {
                    const input = document.querySelector(`[name="${name}"]`);
                    if (input) input.value = value;
                }

                // Mostrar la última sección activa
                if (datos.ultimaSeccion) {
                    mostrarSeccion(parseInt(datos.ultimaSeccion));
                }
            }
        }

        // Modificar la función mostrarSeccion para guardar el estado
        function mostrarSeccion(numeroSeccion) {
            document.querySelectorAll('.seccion-formulario').forEach(seccion => {
                seccion.style.display = 'none';
            });
            document.getElementById('seccion' + numeroSeccion).style.display = 'block';
            guardarEstadoFormulario(); // Guardar después de cambiar de sección
        }

        // Escuchar cambios en los inputs para guardar automáticamente
        document.querySelectorAll('#registroForm input').forEach(input => {
            input.addEventListener('input', guardarEstadoFormulario);
        });

        // Limpiar el storage cuando se envía el formulario
        document.getElementById('registroForm').addEventListener('submit', function() {
            sessionStorage.removeItem('formularioRegistro');
        });

        // Cargar los datos guardados al iniciar la página
        document.addEventListener('DOMContentLoaded', cargarEstadoGuardado);
    </script>
</body>

</html>


<style>
    * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }

    body {
        background-color: rgb(235, 235, 235);
        margin: 0;
        font-family: 'Georama', sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding: 0px;
        overflow-x: hidden;
    }

    .olvido {
        position: relative;
        top: 70px;
    }

    /* Contenedor del formulario - versión móvil primero */
    .registrar {
        background-color: rgba(243, 243, 243, 0.533);
        border-radius: 15px;
        width: 100%;
        max-width: 450px;
        height: 700px;
        display: flex;
        min-height: 580px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 20px 0;
        margin-left: auto;
        overflow: auto;
    }

    /* Logo - versión móvil */
    .logo {
        width: 160px;
        display: block;
        margin: 0 auto -50px;
        opacity: 0.8;
        filter: contrast(80%) brightness(105%);
    }

    .form-group {
        font-family: 'Georama', sans-serif;
        margin-bottom: 1.5rem;
        width: 100%;
        max-width: 400px;
    }


    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }


    .form-control {
        display: block;
        width: 100%;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.3rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 12px;

        padding-right: 3rem;
    }

    .form-control:hover {
        border-color: #aab5c0;

    }

    .form-control:focus {
        border-color: #007bff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }


    .form-control:required:invalid {
        color: #777;
    }

    .form-control option {
        color: #333;
        background-color: #fff;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    .bien {
        color: rgba(12, 196, 52, 0.9);
        text-align: center;
        position: relative;
        top: 70px;
        font-size: 20px;
    }

    form h2 {
        position: relative;
        color: #273376;
        text-align: center;
        top: 60px;
        font-size: 40px;
    }

    form h4 {
        color: #be2323e5;
        text-align: center;
        position: relative;
        top: 70px;
        font-size: 20px;
    }

    .input-group {
        position: relative;
        margin-bottom: 35px;
        bottom: -80px;
        top: 100px;
    }

    .input-label {
        position: absolute;
        left: 15px;
        top: 22px;
        color: #999;
        transition: all 0.3s ease;
        pointer-events: none;
        font-size: 25px;
    }

    input {
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 18px;
        font-size: 25px;
        width: 348px;
        height: 65px;
        background-color: rgba(255, 255, 255, 0.8);
        top: 18px;
    }

    input:focus+.input-label,
    input:not(:placeholder-shown)+.input-label {
        top: -12px;
        left: 7px;
        font-size: 18px;
        color: #000000;
        background-color: rgba(243, 243, 243, 0.9);
        padding: 0 5px;
        background: none;
    }

    .g-recaptcha {
        margin: 0 auto;
        transform: scale(0.85);
        transform-origin: center;
        position: relative;
        left: 28px;
        bottom: 20px;
    }

    .btn-siguiente {
        background: #A70336;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        font-size: 25px;
        margin-top: 95px;
        transition: background 0.3s;
        position: relative;
        bottom: 13px;
    }

    .error-message {
        color: red;
        font-size: 16px;
    }

    #btnenviar-final {
        position: relative;
        background: #A70336;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        font-size: 25px;
        top: -15px;
        transition: background 0.3s;
        position: relative;
    }

    #btnenviar:hover {
        background: #A70336;
    }

    /* Imagen de oficina - oculta en móviles */
    .oficina {
        display: none;
    }

    /* Media Queries para pantallas más grandes */
    @media (min-width: 992px) {
        .olvido {
            position: relative;
            top: 30px;
        }

        body {
            flex-direction: row;
            justify-content: space-around;
            padding: 0;
        }

        .oficina {
            position: relative;
            display: block;
            width: 540px;
            right: -5px;
            height: 440px;
            filter: brightness(110%) contrast(85%);
            margin: 0;
            padding: 0;
        }

        .registrar {
            height: 400px;
            margin: 0;
            position: relative;
            transform: none;
            border-radius: 15px 0 0 15px;
            right: 50px;
        }

        .logo {
            position: relative;
            width: 105px;
            top: 10px;
        }

        .g-recaptcha {
            position: relative;
            left: 50px;
        }

        .input-group {
            top: 50px;
            margin-bottom: 20px;
        }

        #btnenviar {
            top: 400px;
            position: absolute;
        }

        /* Ajustamos el formulario para desktop */
        form h2 {
            position: relative;
            bottom: 20px;
            margin-top: 8px;
            margin-bottom: 40px;
            font-size: 37px;
        }

        form h4 {
            position: relative;
            top: 30px;
        }

        input {
            width: 409px;
            height: 55px;
            top: 50px;
        }

        input:focus+.input-label,
        input:not(:placeholder-shown)+.input-label {
            top: -19px;
            left: 7px;
            font-size: 18px;
            color: #000000;
            background-color: rgba(243, 243, 243, 0.9);
            padding: 0 5px;
            background: none;
        }

        .input-label {
            position: absolute;
            left: 15px;
            top: 7px;
            color: #999;
            transition: all 0.3s ease;
            pointer-events: none;
            font-size: 25px;
        }
    }

    /* Ajustes para pantallas muy grandes */
    @media (min-width: 1200px) {

        .registrar {
            width: 450px;
        }

        .oficina {
            width: 600px;
        }

        .btn-volver {
            position: fixed;
            top: 15px;
            left: 15px;
            background-color: #A70336;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            transition: background-color 0.3s;
            z-index: 1000;
        }

        .btn-volver:hover {
            background-color: #820229;
        }
    }
</style>
