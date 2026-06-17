<?php
require_once("../../config/conexion.php");

$result = mysqli_query($conexion, "SELECT DISTINCT estado_juzgado FROM CATALOGO_JUZGADOS ORDER BY estado_juzgado ASC");
$estados = [];

while ($row = mysqli_fetch_assoc($result)) {
    $estados[] = $row['estado_juzgado'];
}

echo json_encode($estados);
