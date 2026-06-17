<?php
require_once("../../config/conexion.php");

// Configurar las cabeceras para un archivo CSV con codificación UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Historico_de_pagos.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura con codificación UTF-8
$archivo = fopen("php://output", "w,ccs=UTF-8");

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'ID_PAGO', 'ID_CAHM', 'CONTRATO', 'MONTO', 'FECHA', 'SUCURSAL', 'BUCKET', 'CARTERA', 'EXPEDIENTE', 'NOMBRE CLIENTE'
));

// Consulta la base de datos y escribe los datos en el archivo CSV
$consulta = "SELECT HP.id_hispago, HP.id_hispago, HP.id_cuenta, C.id_operacion, HP.monto_hp, HP.fecha_hp, HP.sucursal_hp, HP.bucket, HP.cartera, C.expediente_cu, C.nombre_cu
            FROM HISTORICOS_PAGOS HP
            JOIN CUENTAS C ON HP.id_cuenta = C.id_cuenta";
$historicosPagos = mysqli_query($conexion, $consulta);

if (!$historicosPagos) {
    die('Error en la consulta a la base de datos: ' . mysqli_error($conexion));
}

while ($pago = mysqli_fetch_assoc($historicosPagos)) {
    // Escritura de datos en el archivo CSV con codificación UTF-8
    fputcsv($archivo, array_map('utf8_decode', array(
        $pago['id_hispago'],
        $pago['id_cuenta'],
        $pago['id_operacion'],
        $pago['monto_hp'],
        $pago['fecha_hp'],
        $pago['sucursal_hp'],
        $pago['bucket'],
        $pago['cartera'],
        $pago['expediente_cu'],
        $pago['nombre_cu']
    )));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
?>
