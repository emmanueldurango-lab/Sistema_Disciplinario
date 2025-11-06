<?php
session_start();
require("../Conexion.php");

$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['Iniciar'])) {

    $id = mysqli_real_escape_string($conexion, $_POST['id']);
    $password = $_POST['password'];

   
    $query = "SELECT * FROM estudiante WHERE id_estudiante = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();

        // Verificar contraseña
        if (password_verify($password, $row['password'])) { 
            // Guardar datos en sesión
            $_SESSION['usuario'] = $row['nombre'];
            $_SESSION['id_estudiante'] = $row['id_estudiante']; // 👈 clave uniforme
            $_SESSION['apellidos'] = $row['apellidos'];
            $_SESSION['correo'] = $row['correo'];

            // Foto de perfil
            $_SESSION['foto_perfil'] = $row['foto_perfil'] ?: "imagenes/estudiantes/Foto perfil.png";

            header("Location: Estudiante/Inicio_Estudiante.php");
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Este usuario no existe.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="../Css/inicioyregistro.css" />
    <link rel="stylesheet" href="../Css/errores.css" />
</head>
<body>
    <div class="container">
        <div class="content-box">
            <div class="header">
                <h3>Iniciar Sesión</h3>
                <h4>Complete los siguientes campos para iniciar sesión</h4>
            </div>
            <form action="login_Estudiante.php" method="post" id="registration-form">
                <div class="input-group">
                    <input name="id" type="text" id="identificacion" placeholder="Ingrese su número de documento" required />
                </div>
                <div class="input-group">
                    <input name="password" type="password" id="password" placeholder="Ingrese su contraseña" required />
                </div>
                <div class="info">
                    <p>¿Aun no tienes una cuenta?</p>
                    <a id="registrarse" href="register.php">¡Registrate!</a>
                </div>
                <div class="buttons">
                    <a href="login.php">Volver</a>
                    <input name="Iniciar" type="submit" value="Iniciar"/>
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




