<?php
require_once("../../config/conexion.php");

$estado = mysqli_real_escape_string($conexion, $_GET['estado']);
$result = mysqli_query($conexion, "SELECT DISTINCT municipio_juzgado FROM CATALOGO_JUZGADOS WHERE estado_juzgado = '$estado' ORDER BY municipio_juzgado ASC");

$municipios = [];
while ($row = mysqli_fetch_assoc($result)) {
    $municipios[] = $row['municipio_juzgado'];
}

echo json_encode($municipios);
