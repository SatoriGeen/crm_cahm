<?php
require_once("../../config/conexion.php");

// Configurar las cabeceras para un archivo CSV con codificación UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Historico_de_consultas.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura con codificación UTF-8
$archivo = fopen("php://output", "w,ccs=UTF-8");

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'ID_CONSULTA', 'ID_USUARIO', 'EXPEDIENTE', 'NOMBRE CLIENTE', 'FECHA_CONSULTA'
));

// Consulta la base de datos y escribe los datos en el archivo CSV
$consulta = "SELECT RC.id_consulta, RC.id_usuario, RC.expediente, C.nombre_cu, RC.id_operacion, RC.fecha_consulta
            FROM registros_consultas RC
            LEFT JOIN CUENTAS C ON RC.expediente = C.expediente_cu";
$registrosConsultas = mysqli_query($conexion, $consulta);

if (!$registrosConsultas) {
    die('Error en la consulta a la base de datos: ' . mysqli_error($conexion));
}

while ($consulta = mysqli_fetch_assoc($registrosConsultas)) {
    // Escritura de datos en el archivo CSV con codificación UTF-8
    fputcsv($archivo, array_map('utf8_decode', array(
        $consulta['id_consulta'],
        $consulta['id_usuario'],
        $consulta['expediente'],
        $consulta['nombre_cu'],
        $consulta['fecha_consulta']
    )));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
?>
