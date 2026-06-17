<?php
require_once("../../config/conexion.php");

if (isset($_GET['nombre'])) {
    $nombre_juzgado = mysqli_real_escape_string($conexion, $_GET['nombre']);

    // Buscamos los pisos de ese juzgado específico sin que se repitan
    $query = "SELECT DISTINCT num_piso 
              FROM CATALOGO_JUZGADOS 
              WHERE juzgado_asignado = '$nombre_juzgado' 
              AND num_piso IS NOT NULL 
              ORDER BY num_piso ASC";

    $resultado = mysqli_query($conexion, $query);

    $pisos = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $pisos[] = $fila['num_piso'];
    }

    echo json_encode($pisos);
}
