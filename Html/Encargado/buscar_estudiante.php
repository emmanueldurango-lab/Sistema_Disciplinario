<?php
require("../../Conexion.php");

if (isset($_GET['query']) && isset($_GET['tipo'])) {
    $query = mysqli_real_escape_string($conexion, $_GET['query']);
    $tipo = $_GET['tipo'];

    if ($tipo === "id") {
        $sql = "SELECT id_estudiante, nombre, apellidos FROM estudiante 
                WHERE id_estudiante LIKE '%$query%'
                LIMIT 10";
    } else {
        $sql = "SELECT id_estudiante, nombre, apellidos 
                FROM estudiante 
                WHERE nombre LIKE '%$query%' 
                   OR apellidos LIKE '%$query%'
                LIMIT 10";
    }

    $resultado = mysqli_query($conexion, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($row = mysqli_fetch_assoc($resultado)) {
            $id = htmlspecialchars($row['id_estudiante']);
            $nombre = htmlspecialchars($row['nombre']);
            $apellidos = htmlspecialchars($row['apellidos']);

            echo "<button class='btnbusqueda' onclick=\"window.location.href='vistaperfiles.php?id={$id}'\">";
            echo "{$id} - {$nombre} {$apellidos}";
            echo "</button><br>";
        }
    } else {
        echo "<p>No se encontraron resultados</p>";
    }
} else {
    echo "<p>Parámetros inválidos</p>";
}
?>
