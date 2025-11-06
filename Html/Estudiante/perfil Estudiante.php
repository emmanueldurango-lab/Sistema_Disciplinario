<?php
session_start();
require("../../Conexion.php"); 

if (!isset($_SESSION['id_estudiante'])) {
    header("Location: ../login_Estudiante.php");
    exit();
}

$nombre = $_SESSION['usuario'] ?? '';
$apellido = $_SESSION['apellidos'] ?? '';
$nombrecompleto = trim($nombre . ' ' . $apellido);

$id = $_SESSION['id_estudiante'];

// Imagen por defecto
$carpetaBase = "../../imagenes/estudiantes/";
$foto_perfil = $carpetaBase . "Foto perfil.png";

$sql = "SELECT foto_perfil FROM estudiante WHERE id_estudiante = ? LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$stmt->bind_result($rutaFoto);

if ($stmt->fetch() && !empty($rutaFoto)) {
    $foto_perfil = $carpetaBase . $rutaFoto . "?t=" . time(); // evitar caché
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="../../Java/Funciones.js">
    <link rel="stylesheet" href="../../Css/estilosperfil.css">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Perfil de Usuario</title>
</head>
<body>
    <div class="content-box">
        <div class="marco-foto">
         <img src="<?php echo htmlspecialchars($foto_perfil); ?>" 
         alt="Foto de Perfil" 
         class="foto-perfil">
        </div>
        <h2 class="Nombre"><?php echo htmlspecialchars($nombrecompleto); ?></h2>
        <div class="buttons">
            <button class="editar" onclick="window.location.href='Editarperf_Estudiante.php'">Informacion</button>
            <button class="cerrar" onclick="confirmarCerrarSesion()">Cerrar Sesión</button>
        </div>
    </div>

    <button class="boton-volver" onclick="window.location.href='Inicio_Estudiante.php';">Volver</button>

    <script>
        function goBack() {
            window.history.back();
        }

        function confirmarCerrarSesion() {
            const confirmacion = confirm("¿Estás seguro de que deseas cerrar sesión?");
            if (confirmacion) {
                window.location.href = '../../index.php'; 
            }
        }
    </script>
    <script>
window.addEventListener('pageshow', function(event) {
    // Si la página viene del historial, recarga
    if (event.persisted || window.performance && window.performance.navigation.type === 2) {
        location.reload();
    }
});
</script>
</body>
</html>
