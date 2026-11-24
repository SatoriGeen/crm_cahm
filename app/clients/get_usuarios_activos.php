<?php
require_once("../../config/conexion.php");

$result = mysqli_query(
    $conexion,
    "SELECT UPPER(TRIM(CONCAT_WS(' ', nom_u, apellidop_u, apellidom_u))) AS nombre_completo
     FROM USUARIOS
     WHERE activo_u = 1
     ORDER BY apellidop_u ASC, nom_u ASC"
);

$usuarios = [];
while ($row = mysqli_fetch_assoc($result)) {
    $usuarios[] = $row['nombre_completo'];
}

header('Content-Type: application/json');
echo json_encode($usuarios);
