<?php
require_once(__DIR__ . "/../../config/conexion.php");
$res = mysqli_query($conexion, "SHOW CREATE PROCEDURE Insertar_Demanda_p");
if (!$res) {
    echo "Error: " . mysqli_error($conexion);
} else {
    $row = mysqli_fetch_assoc($res);
    echo $row['Create Procedure'];
}
?>
