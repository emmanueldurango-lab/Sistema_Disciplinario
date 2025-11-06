<?php
require("../../Conexion.php");

// ======================
// 🔹 VALIDAR ID DEL ESTUDIANTE
// ======================
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_estudiante = $_GET['id'];
} else {
    echo "<h2>ID del estudiante no proporcionado.</h2>";
    exit;
}

// ======================
// 🔹 FILTRO POR MES (si se selecciona)
// ======================
$mes = $_GET['mes'] ?? 'Todos';

// Array para convertir el nombre del mes a número
$meses = [
    'Enero' => 1, 'Febrero' => 2, 'Marzo' => 3, 'Abril' => 4,
    'Mayo' => 5, 'Junio' => 6, 'Julio' => 7, 'Agosto' => 8,
    'Septiembre' => 9, 'Octubre' => 10, 'Noviembre' => 11, 'Diciembre' => 12
];

// Base de la consulta
$sql = "SELECT id_falta, descripcion, fecha_registro, tipo_falta, des_falta
        FROM faltas
        WHERE id_estudiante = '$id_estudiante'";

// Si el mes no es "Todos", filtramos por mes numérico
if ($mes !== 'Todos' && isset($meses[$mes])) {
    $mes_num = $meses[$mes];
    $sql .= " AND MONTH(fecha_registro) = '$mes_num'";
}

// Orden descendente por fecha
$sql .= " ORDER BY fecha_registro DESC";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faltas estudiante</title>
  <link rel="stylesheet" href="../../Css/faltas_estudiante.css">
  <link rel="stylesheet" href="../../Css/footer.css">
</head>
<body>
  <header>
    <div class="logo-container">
      <img id="Logoinicio" src="../../imagenes/Logo Colegio.png.png" alt="logo compañía" class="logo-img">
      <div class="Titulo-container">
        <h1 class="logo-nombre">Sistema Disciplinario</h1>
        <h3 class="Entidad-nombre">IE. San Juan Bautista De La Salle</h3>
      </div>
    </div>
  </header>

  <h4>Faltas del Estudiante</h4>

  <!-- 🔹 FILTRO POR MES -->
  <form method="GET" class="contenedor">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_estudiante); ?>">
      <label for="mes">Filtre las faltas por mes:</label>
      <select name="mes" id="mes" onchange="this.form.submit()">
          <option value="Todos" <?php if($mes=='Todos') echo 'selected'; ?>>Todos los meses</option>
          <?php
          foreach ($meses as $nombreMes => $numero) {
              $selected = ($mes === $nombreMes) ? 'selected' : '';
              echo "<option value='$nombreMes' $selected>$nombreMes</option>";
          }
          ?>
      </select>
  </form>

  <!-- 🔹 TARJETAS DE FALTAS -->
  <div class='caja'>
  <?php
  if ($resultado && mysqli_num_rows($resultado) > 0) {
      while ($row = mysqli_fetch_assoc($resultado)) {
          $tipo = htmlspecialchars($row['tipo_falta']);
          $des_falta = htmlspecialchars($row['des_falta']);
          $fecha = htmlspecialchars($row['fecha_registro']);

          // Estructura de decisión
          if ($tipo == "Falta tipo I") {
              $clase = "falta_tipo_i";
          } elseif ($tipo == "Falta tipo II") {
              $clase = "falta_tipo_ii";
          } else {
              $clase = "falta_tipo_iii";
          }

          // 🔹 Forma correcta de insertar clase con variable
          echo "
          <div class='tarjeta $clase'>
              <div class='tipo'>$tipo</div>
              <div class='descripcion'>$des_falta</div>
              <div class='fecha'>$fecha</div>
              <a href='detalle_falta.php?id_falta=" . urlencode($row['id_falta']) . "' class='moreinfo'>Más información</a>
          </div>";
      }
  } else {
      echo "<div class='sin-faltas'>No se encontraron faltas para este estudiante en este mes.</div>";
  }
  ?>
</div>


  <a href='vistaperfiles.php?id=<?php echo urlencode($id_estudiante); ?>' class='volver'>Volver al perfil</a>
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

