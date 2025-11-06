<?php
session_start();
require("../../Conexion.php"); 

$nombre = $_SESSION['usuario'] ?? '';
$apellido = $_SESSION['apellidos'] ?? '';
$nombrecompleto = trim($nombre . ' ' . $apellido);

// Unifica la sesión del ID
$id = $_SESSION['id'] ?? $_SESSION['id_encargado'] ?? null;

// Imagen por defecto
$carpetaBase = "../../imagenes/encargados/";
$foto_perfil = $carpetaBase . "Foto perfil.png";

if ($id) {
    $sql = "SELECT foto_perfil FROM encargado WHERE id_encargado = ? LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($rutaFoto);

    if ($stmt->fetch() && !empty($rutaFoto)) {
        $foto_perfil = $carpetaBase . $rutaFoto . "?t=" . time(); // 👈 evitar caché
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="../../Java/Funciones.js">
    <link rel="stylesheet" href="../../Css/estilosperfil.css">
    <link rel="stylesheet" href="../../Css/footer.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <button class="editar" onclick="window.location.href='Editarperf_Encargado.php'">Informacion</button>
            <button class="cerrar" onclick="confirmarCerrarSesion()">Cerrar Sesión</button>
        </div>
    </div>

    <button class="boton-volver" onclick="window.location.href='InicioEncargado.php';">Volver</button>


<script>
function goBack() {
    window.history.back();

    setTimeout(function() {
        location.reload();
    }, 100);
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
<script>
        function confirmarCerrarSesion() {
    const confirmacion = confirm("¿Estás seguro de que deseas cerrar sesión?");
    if (confirmacion) {
        window.location.href = '../../index.php'; 
    }
}
        </script>

</body>
</html>
