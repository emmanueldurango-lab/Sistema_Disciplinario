<?php
session_start();
require_once "../../Conexion.php";

// Validar sesión del estudiante
if (!isset($_SESSION['id_estudiante'])) {
    header("Location: ../login_Estudiante.php");
    exit();
}

require_once "../../Conexion.php";

$id = $_SESSION['id_estudiante'];
$carpetaBase = "../../imagenes/estudiantes/";

if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] == 0) {
    $carpetaDestino = "../../imagenes/estudiantes/";
    if (!is_dir($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    // Guardar con nombre único
    $extension = pathinfo($_FILES['profileImage']['name'], PATHINFO_EXTENSION);
    $nuevoNombre = "estudiante_" . $id . "." . strtolower($extension);
    $rutaFinal = $carpetaDestino . $nuevoNombre;

    if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $rutaFinal)) {
        $sql = "UPDATE estudiante SET foto_perfil = ? WHERE id_estudiante = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nuevoNombre, $id);
        $stmt->execute();

        $_SESSION['foto_perfil'] = $nuevoNombre;
        header("Location: Editarperf_Estudiante.php");
        exit();
    }
}

header("Location: Editarperf_Estudiante.php?error=1");
exit();

?>


