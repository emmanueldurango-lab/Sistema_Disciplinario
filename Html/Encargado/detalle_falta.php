<?php
require("../../Conexion.php");

if (!isset($_GET['id_falta']) || empty($_GET['id_falta'])) {
    echo "<h2>ID de la falta no proporcionado.</h2>";
    exit;
}

$id_falta = $_GET['id_falta'];

$sql = "SELECT f.id_falta, f.tipo_falta, f.des_falta, f.descripcion, f.fecha_registro, 
               e.nombre, e.apellidos, f.descargos, f.id_encargado, f.ruta_word
        FROM faltas f
        INNER JOIN estudiante e ON f.id_estudiante = e.id_estudiante
        WHERE f.id_falta = '$id_falta'";

$resultado = mysqli_query($conexion, $sql);
$falta = mysqli_fetch_assoc($resultado);

if (!$falta) {
    echo "<h2>No se encontró la información de la falta.</h2>";
    exit;
}

$id_encargado = $falta['id_encargado'];
$sql2 = "SELECT nombre, apellidos FROM encargado WHERE id_encargado = '$id_encargado'";
$resultado2 = mysqli_query($conexion, $sql2);
$encargado = mysqli_fetch_assoc($resultado2);

if (!$encargado) {
    echo "<h2>No se encontró la información del encargado.</h2>";
    exit;
}

// RUTA ABSOLUTA DEL SISTEMA (de la base de datos)
$ruta_absoluta = $falta['ruta_word'] ?? '';

// Verificamos si el archivo existe en el sistema
$archivo_existe = file_exists($ruta_absoluta);

// Convertimos a ruta web para el navegador (removemos la parte de C:/xampp/htdocs/)
$ruta_web = '';
if ($archivo_existe) {
    $ruta_web = str_replace('\\', '/', $ruta_absoluta); // reemplazamos backslashes
    $ruta_web = str_replace($_SERVER['DOCUMENT_ROOT'], '', $ruta_web);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle de falta</title>
  <link rel="stylesheet" href="../../Css/detalle_falta.css">
  <link rel="stylesheet" href="../../Css/footer.css">
</head>
<body>

<header>
    <div class="logo-container">
        <img src='../../imagenes/Logo Colegio.png.png' alt='logo compañía' class='logo-img'>
        <div class='Titulo-container'>
            <h1 class='logo-nombre'>Sistema Disciplinario</h1>
            <h3 class='Entidad-nombre'>IE. San Juan Bautista De La Salle</h3>
        </div>
    </div>
</header>

<h2>Detalle de la falta</h2>
<div class="caja">
    <div class="detalle-falta">
       <div class="info">
        <p id="fecha"><strong>Fecha registrada:</strong> <?php echo htmlspecialchars($falta['fecha_registro']); ?></p>
        <p id="estudiante"><strong>Estudiante:</strong> <?php echo htmlspecialchars($falta['nombre'] . ' ' . $falta['apellidos']); ?></p>
        <p id="docente"><strong>Docente que registró la falta:</strong> <?php echo htmlspecialchars($encargado['nombre'] . ' ' . $encargado['apellidos']); ?></p>
        <p id="tipo"><strong>Tipo de falta:</strong> <?php echo htmlspecialchars($falta['tipo_falta']); ?></p>
        <p id="falta"><strong>Falta cometida:</strong> <?php echo htmlspecialchars($falta['des_falta']); ?></p>
        <p id="descripcion"><strong>Descripción:</strong> <?php echo htmlspecialchars($falta['descripcion']); ?></p>
        <p id="descargos"><strong>Descargos:</strong> <?php echo htmlspecialchars($falta['descargos']); ?></p>
        </div>
        <div class="boton">
        <?php if ($archivo_existe): ?>
            <a href="<?php echo $ruta_web; ?>" download>
                <button>Descargar documento</button>
            </a>
        <?php else: ?>
            <p>No hay documento disponible para esta falta.</p>
        <?php endif; ?>
    </div>
    </div>

    
</div>

<a href="javascript:history.back()" class="volver">Volver</a>

<footer class="footer">
  <div class="footer-logos">
    <img src="../../imagenes/Logo Colegio.png.png" alt="Logo IE San juan bautista de la salle">
    <img src="../../imagenes/pascual.png" alt="Logo pascual bravo">
    <img src="../../imagenes/LOGOTIPO.png" alt="Logo proyecto" class="logo-empresa">
  </div>

  <div class="footer-creadores">
  <h4>Creado por:</h4>
  <ul>
    <li>Emmanuel Durango Londoño</li>
    <li>Ximena Delgado Alvarez</li>
    <li>Stiven Velez Carvajal</li>
    <li>Andres Camilo Valencia Garcia</li>
    <li>Sebastian de Jesus Garcia Bueno</li>
  </ul>
</div>

  <div class="footer-derechos">
    <p>© 2025 Todos los derechos reservados.</p>
  </div>
</footer>
</body>
</html>




