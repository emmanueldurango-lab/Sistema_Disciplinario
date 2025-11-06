<?php
$conexion = mysqli_connect(
    "sql109.infinityfree.com", // host
    "if0_40248130",            // usuario MySQL
    "QqZRYdBz9mChp31",      // ⚠️ tu contraseña real de InfinityFree
    "if0_40248130_sistema_disciplinario" // nombre de base de datos
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>