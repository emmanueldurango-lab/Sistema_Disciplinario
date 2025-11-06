<?php
require("../../Conexion.php");

// Recuperar el id del estudiante desde la URL
if (isset($_GET['id'])) {
    $id_estudiante = $_GET['id'];

    // Buscar los datos del estudiante en la base de datos
    $sql = "SELECT id_estudiante, nombre, apellidos, correo, foto_perfil 
            FROM estudiante 
            WHERE id_estudiante = '$id_estudiante'";

    $resultado = mysqli_query($conexion, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $row = mysqli_fetch_assoc($resultado);
        $id = htmlspecialchars($row['id_estudiante']);
        $nombre = htmlspecialchars($row['nombre']);
        $apellidos = htmlspecialchars($row['apellidos']);
        $correo = htmlspecialchars($row['correo']);
        $foto_perfil = htmlspecialchars($row['foto_perfil']); // corregido (antes estaba Foto_perfil)

        // Ruta base para las fotos
        $carpetaBase = "../../imagenes/estudiantes/";

        // Si el estudiante tiene foto guardada, úsala; si no, foto por defecto
        if (!empty($foto_perfil) && file_exists($carpetaBase . $foto_perfil)) {
            $foto_mostrar = $carpetaBase . $foto_perfil;
        } else {
            $foto_mostrar = $carpetaBase . "Foto perfil.png";
        }

        // Agregar un timestamp para evitar problemas de caché
        $foto_mostrar .= "?t=" . time();
    } else {
        echo "<p>No se encontró el estudiante.</p>";
        exit;
    }
} else {
    echo "<p>ID de estudiante no proporcionado.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Estudiante</title>
    <link rel="stylesheet" href="../../Css/vistaperfiles.css">
    <link rel="stylesheet" href="../../Css/footer.css">
</head>
<body>
    <div class="caja">
        <div class="content-box">
            
            <!-- 🔹 Foto del estudiante -->
            <div class="marco-foto">
                <img src="<?php echo htmlspecialchars($foto_mostrar); ?>" 
                     alt="Foto de Perfil" 
                     class="foto-perfil">
            </div>

            <!-- 🔹 Información del estudiante -->
            <div class="info">
                <?php if (isset($id)): ?>
                    <h2><?php echo htmlspecialchars($nombre . ' ' . $apellidos); ?></h2>
                    <p><strong>Documento:</strong> <?php echo htmlspecialchars($id); ?></p>
                    <p><strong>Correo:</strong> <?php echo htmlspecialchars($correo); ?></p>
                <?php endif; ?>
            </div>

            <!-- 🔹 Botones principales -->
            <div class="botones">
                <a href="crear falta.php?id=<?php echo urlencode($id); ?>" class="boton">Crear falta</a>
                <a href="faltas_estudiante.php?id=<?php echo urlencode($id); ?>" class="boton">Sus faltas</a>
            </div>

            <!-- 🔹 Botón de volver -->
            <div class="contenedor">
                <a href="Estudiantes.php" class="boton volver">Volver</a>
            </div>
        </div>
    </div>
</body>
</html>

