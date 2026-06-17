<?php
require_once("../../config/conexion.php");

if (isset($_GET['nombre'])) {
    $nombre_juzgado = mysqli_real_escape_string($conexion, $_GET['nombre']);

    // Buscamos los números de ese juzgado específico sin que se repitan
    $query = "SELECT DISTINCT num_juzgado 
              FROM CATALOGO_JUZGADOS 
              WHERE juzgado_asignado = '$nombre_juzgado' 
              AND num_juzgado IS NOT NULL 
              ORDER BY num_juzgado ASC";

    $resultado = mysqli_query($conexion, $query);

    $numeros = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $numeros[] = $fila['num_juzgado'];
    }

    echo json_encode($numeros);
}
