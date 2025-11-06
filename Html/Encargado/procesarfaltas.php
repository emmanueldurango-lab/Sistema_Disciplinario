<?php
require("../../Conexion.php");
require_once __DIR__ . '/../../vendor/autoload.php';
session_start();

use PhpOffice\PhpWord\TemplateProcessor;

// ======================
// 🔹 VALIDAR CONEXIÓN
// ======================
if (!$conexion) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

// ======================
// 🔹 VALIDAR SESIÓN
// ======================
$id_encargado = $_SESSION['id'] ?? null;
if (!$id_encargado) {
    header("Location: crear falta.php?error=" . urlencode("No se encontró ningún encargado en sesión"));
    exit();
}

// ======================
// 🔹 OBTENER ID ESTUDIANTE
// ======================
$id_estudiante = $_GET['id'] ?? null;
if (!$id_estudiante || !is_numeric($id_estudiante)) {
    header("Location: crear falta.php?error=" . urlencode("No se recibió un estudiante válido"));
    exit();
}

// ======================
// 🔹 PROCESAR FORMULARIO
// ======================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_tipo_falta = $_POST['tipo'] ?? null;
    $id_falta = $_POST['falta'] ?? null;
    $descripcion = $conexion->real_escape_string($_POST['descripcion'] ?? '');
    $descargos = $conexion->real_escape_string($_POST['descargos'] ?? '');
    $firma_estudiante = $_POST['firmaEstudiante'] ?? null;
    $firma_encargado = $_POST['firmaEncargado'] ?? null;

    // VALIDAR CAMPOS
    $errores = [];
    if (!$id_tipo_falta || !$id_falta) $errores[] = "Debes seleccionar el tipo de falta y la falta cometida.";
    if (empty(trim($descripcion))) $errores[] = "Debes ingresar una descripción.";
    if (empty(trim($descargos))) $errores[] = "Debes ingresar los descargos del estudiante.";
    if (empty($firma_estudiante)) $errores[] = "El estudiante debe firmar.";
    if (empty($firma_encargado)) $errores[] = "El encargado debe firmar.";

    if (!empty($errores)) {
        $msg = urlencode(implode(" | ", $errores));
        header("Location: crear falta.php?id=$id_estudiante&error=$msg");
        exit();
    }

    // OBTENER INFO DE LA BD
    $sql_tipo = $conexion->prepare("SELECT falta FROM tipo_falta WHERE id_tipo_falta = ?");
    $sql_tipo->bind_param("i", $id_tipo_falta);
    $sql_tipo->execute();
    $res_tipo = $sql_tipo->get_result();
    $tipo_falta = $res_tipo->fetch_assoc()['falta'] ?? 'Desconocido';
    $sql_tipo->close();

    if ($id_tipo_falta == 100) $tabla_falta = "faltas_tipo_i";
    elseif ($id_tipo_falta == 200) $tabla_falta = "faltas_tipo_ii";
    else $tabla_falta = "faltas_tipo_iii";

    $sql_falta = $conexion->prepare("SELECT descripcion FROM $tabla_falta WHERE id = ?");
    $sql_falta->bind_param("i", $id_falta);
    $sql_falta->execute();
    $res_falta = $sql_falta->get_result();
    $des_falta = $res_falta->fetch_assoc()['descripcion'] ?? 'No especificada';
    $sql_falta->close();

    $sql_est = $conexion->prepare("SELECT nombre, apellidos FROM estudiante WHERE id_estudiante = ?");
    $sql_est->bind_param("i", $id_estudiante);
    $sql_est->execute();
    $res_est = $sql_est->get_result()->fetch_assoc();
    $nombre_estudiante = $res_est ? $res_est['nombre'] . ' ' . $res_est['apellidos'] : 'Estudiante desconocido';
    $sql_est->close();

    $sql_enc = $conexion->prepare("SELECT nombre, apellidos FROM encargado WHERE id_encargado = ?");
    $sql_enc->bind_param("i", $id_encargado);
    $sql_enc->execute();
    $res_enc = $sql_enc->get_result()->fetch_assoc();
    $nombre_encargado = $res_enc ? $res_enc['nombre'] . ' ' . $res_enc['apellidos'] : 'Encargado desconocido';
    $sql_enc->close();

    // RUTAS
    $baseDir = __DIR__ . '/../../documentos';
    $rutaPlantilla = "$baseDir/plantillas/plantilla_falta.docx";
    $rutaFirmas = "$baseDir/firmas";
    $rutaWord = "$baseDir/generados";
    $nombreArchivo = "falta_" . $id_estudiante . "_" . time();
    $rutaWordFinal = "$rutaWord/{$nombreArchivo}.docx";

    // GUARDAR FIRMAS
    function guardarFirma($dataURL, $ruta) {
        $dataURL = str_replace('data:image/png;base64,', '', $dataURL);
        $dataURL = str_replace(' ', '+', $dataURL);
        file_put_contents($ruta, base64_decode($dataURL));
    }

    $nombreBase = "firma_" . $id_estudiante . "_" . time();
    $rutaFirmaEst = "$rutaFirmas/{$nombreBase}_est.png";
    $rutaFirmaEnc = "$rutaFirmas/{$nombreBase}_enc.png";
    guardarFirma($firma_estudiante, $rutaFirmaEst);
    guardarFirma($firma_encargado, $rutaFirmaEnc);

    // GENERAR WORD DESDE PLANTILLA
    if (!file_exists($rutaPlantilla)) {
        die("❌ No se encontró la plantilla Word en: $rutaPlantilla");
    }

    $template = new TemplateProcessor($rutaPlantilla);
    $template->setValue('nombre_estudiante', $nombre_estudiante);
    $template->setValue('nombre_encargado', $nombre_encargado);
    $template->setValue('tipo_falta', $tipo_falta);
    $template->setValue('des_falta', $des_falta);
    $template->setValue('descripcion', $descripcion);
    $template->setValue('descargos', $descargos);
    $template->setValue('id_falta', $id_falta);
    $template->setValue('id_estudiante', $id_estudiante);
    $template->setValue('fecha_registro', date('Y-m-d'));
    $template->setImageValue('firma_estudiante', ['path' => $rutaFirmaEst, 'width' => 200, 'height' => 80]);
    $template->setImageValue('firma_encargado', ['path' => $rutaFirmaEnc, 'width' => 200, 'height' => 80]);
    $template->saveAs($rutaWordFinal);

    // GUARDAR SOLO WORD EN BD
    $stmt = $conexion->prepare("
        INSERT INTO faltas 
        (id_estudiante, id_encargado, tipo_falta, des_falta, descripcion, descargos, firma_estudiante, firma_encargado, fecha_registro, ruta_word)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)
    ");
    $stmt->bind_param(
        "iisssssss",
        $id_estudiante,
        $id_encargado,
        $tipo_falta,
        $des_falta,
        $descripcion,
        $descargos,
        $rutaFirmaEst,
        $rutaFirmaEnc,
        $rutaWordFinal
    );
    $stmt->execute();
    $stmt->close();

    header("Location: crear falta.php?id=$id_estudiante&exito=1");
    exit();
}
?>


