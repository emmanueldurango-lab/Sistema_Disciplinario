<?php
require("../../Conexion.php");

require_once __DIR__ . '/../../vendor/autoload.php';
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\IOFactory;

// Inicializar variables vacías para evitar "undefined variable"
$nombre = "";
$apellidos = "";
$correo = "";
$id = "";

// Verificar si la conexión fue exitosa
if (!$conexion) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

// Verificar si se recibió un ID válido por GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_estudiante = intval($_GET['id']); // Asegura que sea un número entero

    // Consulta segura usando prepared statements
    $stmt = $conexion->prepare("SELECT id_estudiante, nombre, apellidos, correo FROM estudiante WHERE id_estudiante = ?");
    $stmt->bind_param("i", $id_estudiante);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();
        $id = htmlspecialchars($row['id_estudiante']);
        $nombre = htmlspecialchars($row['nombre']);
        $apellidos = htmlspecialchars($row['apellidos']);
        $correo = htmlspecialchars($row['correo']);
    }
    $stmt->close();
}
?>

<?php
$mensajeModal = null;

if (isset($_GET['exito'])) {
    $mensajeModal = "Falta registrada correctamente. 😊";
} elseif (isset($_GET['error'])) {
    $mensajeModal = "❌ " . htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear Falta</title>
  <link rel="stylesheet" href="../../Css/crearfaltas.css">
  <link rel="stylesheet" href="../../Css/errores.css">
  <link rel="stylesheet" href="../../Css/footer.css">
  <script src="../../Java/Funciones.js" defer></script>
</head>
<body>
  <!-- HEADER -->
  <header>
    <div class="logo-container">
      <img id="Logoinicio" src="../../imagenes/Logo Colegio.png.png" alt="logo compañía" class="logo-img">
      <div class="Titulo-container">
        <h1 id="Nombredelaempresa" class="logo-nombre">Sistema Disciplinario</h1>
        <h3 id="Nombreentidad" class="Entidad-nombre">IE. San Juan Bautista De La Salle</h3>
      </div>
    </div>
  </header>

  <!-- MAIN -->
  <main>
    <h2>Crear falta a</h2>

    <?php if (!empty($nombre) && !empty($apellidos)): ?>
      <h4><?php echo $nombre . ' ' . $apellidos; ?></h4>
    <?php else: ?>
      <h4 style="color: red;">Estudiante no encontrado.</h4>
    <?php endif; ?>

<form action="procesarfaltas.php?id=<?php echo $id_estudiante; ?>" method="POST">
    <div class="caja">
  <!-- Columna izquierda -->
  <div class="col-izquierda">
    <label for="opcion1">Selecciona el tipo de falta</label>
    <select id="opcion1" name="tipo">
      <option value="">-- Selecciona --</option>
      <option value="100">Falta tipo I</option>
      <option value="200">Falta tipo II</option>
      <option value="300">Falta tipo III</option>
    </select>

    <div id="contenedor2" class="hidden">
      <label for="opcion2">Selecciona la falta cometida</label>
      <select id="opcion2" name="falta"></select>
    </div>

    <div id="estudiante" class="contenedor-firma">
      <h4>Firma del Estudiante</h4>
      <button id="FirmEstudiante" type="button" onclick="abrirModal('modalEstudiante')">Firmar Estudiante</button>
    </div>

    <div id="encargado" class="contenedor-firma">
      <h4>Firma del Encargado</h4>
      <button id="FirmEncargado" type="button" onclick="abrirModal('modalEncargado')">Firmar Encargado</button>
    </div>

    <div id="modalEstudiante" class="modal">
  <div class="modal-content">
    <span class="cerrar" onclick="cerrarModal('modalEstudiante')">&times;</span>
    <h3>Firma del Estudiante</h3>
    <canvas id="canvasEstudiante" width="300" height="150"></canvas>
    <div>
      <button type="button" onclick="limpiarFirma('canvasEstudiante')">Borrar</button>
      <button type="button" onclick="guardarFirma('canvasEstudiante','firmaEstudiante','modalEstudiante')">Guardar</button>
    </div>
  </div>
</div>

<!-- Modal Encargado -->
<div id="modalEncargado" class="modal">
  <div class="modal-content">
    <span class="cerrar" onclick="cerrarModal('modalEncargado')">&times;</span>
    <h3>Firma del Encargado</h3>
    <canvas id="canvasEncargado" width="300" height="150"></canvas>
    <div>
      <button type="button" onclick="limpiarFirma('canvasEncargado')">Borrar</button>
      <button type="button" onclick="guardarFirma('canvasEncargado','firmaEncargado','modalEncargado')">Guardar</button>
    </div>
  </div>
</div>

<!-- Inputs ocultos para guardar las firmas -->
<input type="hidden" id="firmaEstudiante" name="firmaEstudiante">
<input type="hidden" id="firmaEncargado" name="firmaEncargado">

  </div>

  <!-- Columna derecha -->
  <div class="col-derecha">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="5" placeholder="Ingrese una descripcion detallada de la situacion..."></textarea>

    <label for="descargos">Descargos</label>
    <textarea id="descargos" name="descargos" rows="5" placeholder="El estudiante realiza sus descargos..."></textarea>
  </div>
  <div class="btn-interaccion">
      <button type="button" onclick="window.location.href='vistaperfiles.php?id=<?php echo $id_estudiante; ?>';">Cancelar</button>
      <button type="submit" name="guardar" class="btn-guardar">Crear falta</button>
    </div>
</div>
</main>
</form>

<script>
const opcion1 = document.getElementById("opcion1");
const opcion2 = document.getElementById("opcion2");
const contenedor2 = document.getElementById("contenedor2");

opcion1.addEventListener("change", function () {
    opcion2.innerHTML = "";
    if (this.value === "100") {
        contenedor2.classList.remove("hidden");
        opcion2.innerHTML = `
            <option value="">-- Tipo I --</option>
            <option value="101">Fomentar la indisciplina en el aula de clase.</option>
            <option value="102">Llamar a los compañeros por apodos y/o hacer comentarios desagradables de cualquier miembro de la comunidad.</option>
            <option value="103">Utilizar un vocabulario soez e insultos para dirigirse a otros miembros de la comunidad educativa.</option>
            <option value="104">Juegos bruscos y de manos que generen conflicto.</option>
            <option value="105">Situaciones que afecten el normal desarrollo de las actividades académicas.</option>
            <option value="106">Crear falsas alarmas, tendientes a generar pánico colectivo, sin ninguna justificación.</option>
            <option value="107">Dar información distorsionada indisponiendo el hogar, la institución y demás miembros de la comunidad educativa.</option>
            <option value="108">Manifestaciones afectivas propias de la intimidad, de orden privado.</option>
            <option value="109">Presentarse al aula sin el material requerido para las clases.</option>
            <option value="110">Uso de distractores no requerido para la actividad académica y entorpecen el desarrollo de estas.</option>
            <option value="111">Comercialización de artículos o alimentos dentro de la institución.</option>
            <option value="112">Generar basura, tirar papeles y uso inadecuado de residuos dentro del aula de clase.</option>
            <option value="113">Rebeldía o desacato reiterado a las observaciones que se le hacen por alguna situación de convivencia que se presente.</option>
            <option value="114">Utilizar el nombre de la institución sin previa autorización del rector generando riesgos administrativos.</option>
            <option value="115">Lanzar objetos e irrespetar desde la institución a transeúntes, vecinos y vehículos.</option>
        `;
    } else if (this.value === "200") {
        contenedor2.classList.remove("hidden");
        opcion2.innerHTML = `
            <option value="">-- Tipo II --</option>
            <option value="201">Incurrir en actos de discriminación por condiciones de origen étnico; discapacidad física y/o cognitiva, mental; diversidades y características culturales.</option>
            <option value="202">Generar o involucrarse en chismes y chistes de mal gusto que vayan en contra de los principios morales, éticos, culturales, raciales, religiosos y políticos que afecten a cualquier miembro de la comunidad educativa.</option>
            <option value="203">Esconder, saquear o tomar sin permiso los implementos y enseres pertenecientes a cualquier miembro de la comunidad educativa como: maletas, billeteras, lapiceros, entre otros.</option>
            <option value="204">Utilizar, publicar o compartir cualquier tipo de material con contenido pornográfico.</option>
            <option value="205">Agredir de palabra y/o de hecho a cualquier miembro de la comunidad educativa que generen daño físico o mental.</option>
            <option value="206">Incurrir en actos de acoso, maltrato, agresión a cualquier miembro de la comunidad educativa a través de las redes sociales y/o aplicaciones móviles (Ciberacoso).</option>
            <option value="207">Utilizar un vocabulario soez para dirigirse a otros miembros de la comunidad educativa.</option>
            <option value="208">Alterar, destruir, falsificar o esconder libros, observadores, registros, informes evaluativos, certificados de estudio, firmas, documentos y otros.</option>
            <option value="209">La instigación y participación en peleas dentro o fuera de la institución. Igualmente, cuando es identificado por un docente o compañero.</option>
            <option value="210">El hurto de objetos, útiles escolares, tareas, dinero a compañeros y personas que laboran en la institución.</option>
            <option value="211">Participar en situaciones que afecten la convivencia pacífica dentro de la institución.</option>
            <option value="212">Difundir información que atente contra el buen nombre de los miembros de la comunidad educativa.</option>
            <option value="213">Resolver conflictos de manera inadecuada desconociendo el conducto regular.</option>
        `;
    } else if (this.value === "300") {
        contenedor2.classList.remove("hidden");
        opcion2.innerHTML = `
            <option value="">-- Tipo III --</option>
            <option value="301">Corrupción de menores (Incluso por otros menores).</option>
            <option value="302">Amenazar a compañeros, profesores, directivos, empleados de la institución o integrantes de la comunidad educativa, dentro o fuera de la institución.</option>
            <option value="303">Agredir a compañeros, profesores, directivos, empleados de la institución o integrantes de la comunidad educativa, dentro o fuera de la institución.</option>
            <option value="304">Portar, exhibir, guardar o utilizar armas o material explosivo de cualquier tipo dentro de la institución o en actividades programadas por la misma, para crear caos y/o hacer daño.</option>
            <option value="305">Las manifestaciones de afecto de carácter erótico o de tinte sexual dentro de la institución.</option>
            <option value="306">Realizar actos vandálicos con fines inmorales o destructivos dentro y fuera de la institución cuando el estudiante se encuentre en actos representativos institucionales.</option>
            <option value="307">Portar, usar, compartir, ofrecer dentro de la institución, sustancias alucinógenas, psicotrópicas que causen adicción o bebidas alcohólicas (Ley 1801 de 2016 Código Nacional de Policía).</option>
            <option value="308">Atentar contra la vida e integridad personal de cualquier miembro de la comunidad educativa, en forma directa o utilizando a terceros.</option>
            <option value="309">La intimidación o extorsión a través de diversos medios informáticos, físicos y/o directos, con la utilización de personas, vinculadas y no vinculadas a la institución.</option>
            <option value="310">Intento de suicidio y/o homicidio dentro de la institución.</option>
            <option value="311">Cualquier acto que de una u otra forma atente contra el derecho a la vida o integridad moral de las personas como: chantaje, atraco y/o lesión a mano armada, aborto, secuestro, sicariato, anónimos, acoso o corrupción de menores.</option>
            <option value="312">Todas aquellas situaciones donde se presente matoneo, bullying y ciberbullying y que traiga como consecuencia intento de suicidio por parte de cualquier miembro de la comunidad educativa.</option>
            <option value="313">Creación al interior de la institución de sectas o grupos que motivan a la ejecución de retos que induzcan al daño físico y psicológico propio y/o de cualquier miembro de la comunidad educativa.</option>
            <option value="314">Acosar, provocar sexualmente a cualquier miembro de la comunidad educativa.</option>
            <option value="315">Abusar, provocar y violentar sexualmente a cualquier miembro de la comunidad educativa.</option>
            <option value="316">Inducir a los compañeros a frecuentar casas de lenocinio (prostitución, drogas, etc).</option>
            <option value="317">Y demás situaciones que ante la ley se consideren como delitos.</option>
        `;
    } else {
        contenedor2.classList.add("hidden");
    }
});
</script>

<div class="modal" id="errorModal" style="display:none;">
    <div class="modal-content">
        <h3 id="mensaje-error"><?php echo $mensajeModal; ?></h3>
        <button class="close-btn" onclick="cerrarModalError()">Aceptar</button>
    </div>
</div>


<script>
function abrirModal(id) {
    document.getElementById(id).style.display = "flex";
}

function cerrarModal(id) {
    document.getElementById(id).style.display = "none";
}

// Inicialización del canvas
function inicializarCanvas(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    const ctx = canvas.getContext("2d");
    let pintando = false;

    // Mouse
    canvas.addEventListener("mousedown", e => { pintando = true; ctx.beginPath(); ctx.moveTo(e.offsetX, e.offsetY); });
    canvas.addEventListener("mouseup", () => pintando = false);
    canvas.addEventListener("mouseout", () => pintando = false);
    canvas.addEventListener("mousemove", e => { if (!pintando) return; ctx.lineWidth = 2; ctx.lineCap = "round"; ctx.strokeStyle = "black"; ctx.lineTo(e.offsetX, e.offsetY); ctx.stroke(); ctx.beginPath(); ctx.moveTo(e.offsetX, e.offsetY); });

    // Touch
    canvas.addEventListener("touchstart", e => {
        e.preventDefault();
        const rect = canvas.getBoundingClientRect();
        const touch = e.touches[0];
        pintando = true;
        ctx.beginPath();
        ctx.moveTo(touch.clientX - rect.left, touch.clientY - rect.top);
    });
    canvas.addEventListener("touchend", () => pintando = false);
    canvas.addEventListener("touchcancel", () => pintando = false);
    canvas.addEventListener("touchmove", e => {
        e.preventDefault();
        if (!pintando) return;
        const rect = canvas.getBoundingClientRect();
        const touch = e.touches[0];
        ctx.lineTo(touch.clientX - rect.left, touch.clientY - rect.top);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(touch.clientX - rect.left, touch.clientY - rect.top);
    });
}

function limpiarFirma(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    const ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
}

function guardarFirma(idCanvas, idInput, idModal) {
    const canvas = document.getElementById(idCanvas);
    const dataURL = canvas.toDataURL();
    document.getElementById(idInput).value = dataURL;
    cerrarModal(idModal);
}

// Un solo window.onload
window.addEventListener('load', function() {
    inicializarCanvas("canvasEstudiante");
    inicializarCanvas("canvasEncargado");

    <?php if ($mensajeModal): ?>
        document.getElementById("errorModal").style.display = "flex";
    <?php endif; ?>
});

// Cerrar modal de error y limpiar URL
function cerrarModalError() {
    document.getElementById("errorModal").style.display = "none";
    const url = new URL(window.location.href);
    url.search = '';
    window.history.replaceState({}, document.title, url);
}
</script>


<script>
document.getElementById("formFaltas").addEventListener("submit", function(e) {
    let tipo = document.getElementById("opcion1").value;
    let falta = document.getElementById("opcion2").value;
    let descripcion = document.getElementById("descripcion").value.trim();
    let descargos = document.getElementById("descargos").value.trim();
    let firmaEstudiante = document.getElementById("firmaEstudiante").value.trim();
    let firmaEncargado = document.getElementById("firmaEncargado").value.trim();

    if (!tipo || !falta || !descripcion || !descargos || !firmaEstudiante || !firmaEncargado) {
        e.preventDefault(); // Evita que se envíe el formulario

        const modal = document.getElementById("errorModal");
        modal.style.display = "flex";
        document.getElementById("mensaje-error").innerText = "❌ Por favor, complete todos los campos antes de enviar.";
        return false;
    }
});
</script>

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
