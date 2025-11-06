<?php
require_once "../conexion.php";

if (isset($_GET['id']) && isset($_GET['tipo'])) {
    $id = intval($_GET['id']);
    $tipo = $_GET['tipo']; // estudiante o encargado

    if ($tipo === "estudiante") {
        $sql = "SELECT foto_perfil FROM estudiante WHERE id = ?";
    } else {
        $sql = "SELECT foto_perfil FROM encargado WHERE id = ?";
    }

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($foto);

    if ($stmt->fetch() && $foto != null) {
        header("Content-Type: image/jpeg"); // cambia a image/png si usas PNG
        echo $foto;
        exit();
    }
}

// Si no tiene foto, usar la imagen por defecto
header("Location: ../imagenes/Foto perfil.png");
exit();
?>
