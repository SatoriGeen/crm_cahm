<?php
require_once("../../config/conexion.php");

$estado = mysqli_real_escape_string($conexion, $_GET['estado']);
$municipio = mysqli_real_escape_string($conexion, $_GET['municipio']);

// MODIFICADO: Seleccionamos también el id_juzgado
$query = "SELECT id_juzgado, juzgado_asignado, juzgado_principal 
          FROM CATALOGO_JUZGADOS 
          WHERE estado_juzgado = '$estado' 
          AND municipio_juzgado = '$municipio' 
          ORDER BY juzgado_asignado ASC";

$result = mysqli_query($conexion, $query);

$juzgados = [];
while ($row = mysqli_fetch_assoc($result)) {
    // MODIFICADO: Guardamos un array asociativo (Objeto JSON)
    $juzgados[] = [
        'id' => $row['id_juzgado'],
        'nombre' => $row['juzgado_asignado'],
        'principal' => $row['juzgado_principal']
    ];
}

echo json_encode($juzgados);
?>