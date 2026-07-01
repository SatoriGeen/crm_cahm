<?php
require_once("../../config/conexion.php");

// Configurar las cabeceras para un archivo CSV con codificación UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Historico_de_consultas.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura con codificación UTF-8
$archivo = fopen("php://output", "w");

// BOM para Excel (Evita errores de acentos y caracteres raros)
fprintf($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'ID_CONSULTA', 'ID_USUARIO', 'EXPEDIENTE', 'NOMBRE CLIENTE', 'FECHA_CONSULTA'
));

// OPTIMIZACIÓN: En lugar de hacer un LEFT JOIN directo en MySQL sobre campos VARCHAR sin índices 
// (lo cual causa lentitud extrema en bases locales grandes O(N*M)), cargamos los nombres a memoria (HashMap) 
// con un solo escaneo y unimos en PHP en tiempo O(N+M).

$nombres_cuentas = [];
$query_cuentas = mysqli_query($conexion, "SELECT expediente_cu, nombre_cu FROM CUENTAS");
if ($query_cuentas) {
    while ($c = mysqli_fetch_assoc($query_cuentas)) {
        $nombres_cuentas[$c['expediente_cu']] = $c['nombre_cu'];
    }
}

// Consulta de registros
$consulta = "SELECT id_consulta, id_usuario, expediente, id_operacion, fecha_consulta FROM registros_consultas";
$registrosConsultas = mysqli_query($conexion, $consulta);

if (!$registrosConsultas) {
    die('Error en la consulta a la base de datos: ' . mysqli_error($conexion));
}

while ($row = mysqli_fetch_assoc($registrosConsultas)) {
    $expediente = $row['expediente'];
    $nombre_cliente = isset($nombres_cuentas[$expediente]) ? $nombres_cuentas[$expediente] : '';

    // Escritura de datos en el archivo CSV
    fputcsv($archivo, array(
        $row['id_consulta'],
        $row['id_usuario'],
        $expediente,
        $nombre_cliente,
        $row['fecha_consulta']
    ));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
?>
