<?php
session_start();
require_once "../../Conexion.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../login_Encargado.php");
    exit();
}

$id = $_SESSION['id'];

if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] == 0) {
    $carpetaDestino = "../../imagenes/encargados/";
    if (!is_dir($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    // Guardar con nombre único
    $extension = pathinfo($_FILES['profileImage']['name'], PATHINFO_EXTENSION);
    $nuevoNombre = "encargado_" . $id . "." . strtolower($extension);
    $rutaFinal = $carpetaDestino . $nuevoNombre;

    if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $rutaFinal)) {
        $sql = "UPDATE encargado SET foto_perfil = ? WHERE id_encargado = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nuevoNombre, $id);
        $stmt->execute();

        $_SESSION['foto_perfil'] = $nuevoNombre;
        header("Location: Editarperf_Encargado.php");
        exit();
    }
}

header("Location: Editarperf_Encargado.php?error=1");
exit();

?>