<?php
$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['registrar'])) {
    require("../Conexion.php"); // Conexión a la base de datos

    // Capturar datos del formulario
    $id = mysqli_real_escape_string($conexion, $_POST['id']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellidos = mysqli_real_escape_string($conexion, $_POST['apellidos']);
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $password = $_POST['password'];
    $confirmar = $_POST['cnfcontra'];

    // Validar contraseñas
    if ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Verificar ID duplicado
        $verificar_id = mysqli_query($conexion, "SELECT * FROM encargado WHERE id_encargado = '$id'");
        if (mysqli_num_rows($verificar_id) > 0) {
            $error = "Este usuario ya está registrado.";
        } else {
            // Ruta de imagen predeterminada (absoluta desde la raíz)
            $foto_perfil = "/imagenes/encargados/Foto perfil.png"; 

            // Insertar nuevo encargado
            $sql = "INSERT INTO encargado (id_encargado, nombre, apellidos, password, correo, foto_perfil)
                    VALUES ('$id', '$nombre', '$apellidos', '$passwordHash', '$correo', '$foto_perfil')";

            if (mysqli_query($conexion, $sql)) {
                echo '<script>
                        alert("Registro exitoso. Ahora puede iniciar sesión.");
                        window.location.href = "login_Encargado.php";
                      </script>';
                exit();
            } else {
                $error = "Error en el registro: " . mysqli_error($conexion);
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/x-icon" href="../imagenes/Logo Colegio.png.png">
    <title>Registro de Encargado</title>
    <link rel="stylesheet" href="../Css/inicioyregistro.css" />
    <link rel="stylesheet" href="../Css/errores.css" />
</head>
<body>
    <div class="container">
        <div class="content-box">
            <div class="header">
                <h3>Registro de Usuario</h3>
                <h4>Complete los siguientes campos para crear su cuenta</h4>
            </div>
            <form action="register_Encargado.php" method="post" id="registration-form">
                <div class="input-group">
                    <input name="id" type="text" id="identificacion" placeholder="Ingrese su número de documento" required />
                </div>
                <div class="input-group">
                    <input name="nombre" type="text" id="nombre" placeholder="Ingrese sus nombres" required />
                </div>
                <div class="input-group">
                    <input name="apellidos" type="text" id="apellidos" placeholder="Ingrese sus apellidos" required />
                </div>
                <div class="input-group">
                    <input name="correo" type="email" id="correo" placeholder="Ingrese su correo institucional" required />
                </div>
                <div class="input-group">
                    <input name="password" type="password" id="password" placeholder="Ingrese su contraseña" required />
                </div>
                <div class="input-group">
                    <input name="cnfcontra" type="password" id="confirm-password" placeholder="Confirme su contraseña" required />
                </div>
                <div class="info">
                    <p>¿Ya tienes una cuenta?</p>
                    <a id="registrarse" href="login.php">¡Inicia sesion!</a>
                </div>
                <div class="buttons">
                    <a href="register.php">Volver</a>
                    <input name="registrar" type="submit" value="Registrarse"/>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal de error -->
    <div class="modal" id="errorModal" style="<?php echo $error ? 'display:flex' : 'display:none'; ?>">
        <div class="modal-content">
            <h3 id="mensaje-error"><?php echo $error ? htmlspecialchars($error, ENT_QUOTES, 'UTF-8') : ''; ?></h3>
            <button class="close-btn" onclick="cerrarModal()">Aceptar</button>
        </div>
    </div>

    <script>
        function cerrarModal() {
            document.getElementById("errorModal").style.display = "none";
        }

        window.onload = function() {
            <?php if ($error): ?>
                document.getElementById("errorModal").style.display = "flex";
                console.log("Mostrando error: <?php echo $error ?>");
            <?php endif; ?>
        }
    </script>
</body>
</html>

