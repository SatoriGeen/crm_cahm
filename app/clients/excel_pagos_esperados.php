<?php
require_once("../../config/conexion.php");

session_start();
if (!isset($_SESSION['rol'])) {
    http_response_code(403);
    exit('Acceso no autorizado.');
}

// Cabeceras para descarga de CSV con UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Pagos_Esperados_" . date('Y-m-d') . ".csv");
header("Pragma: no-cache");
header("Expires: 0");

$archivo = fopen("php://output", "w");

// BOM UTF-8 para que Excel lo abra sin problemas de acentos
fprintf($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Encabezados del CSV
fputcsv($archivo, [
    'EXPEDIENTE',
    'NOMBRE CLIENTE',
    'CARTERA',
    'DATOS BANCARIOS',
    'FECHA PAGO ESPERADO',
    'MONTO ESPERADO'
]);

// Query especializada: todos los pagos futuros/esperados con nombre de cartera
$consulta = "
    SELECT
        C.expediente_cu,
        C.nombre_cu,
        CAR.nom_car                     AS cartera,
        C.datos_bancarios_cu,
        PP.fecha_pp                     AS fecha_pago_esperado,
        PP.monto_pp                     AS monto_esperado
    FROM PAGOS_PENDIENTES PP
    JOIN  CUENTAS C         ON PP.id_cuenta        = C.id_cuenta
    LEFT JOIN CARTERAS CAR  ON C.id_cartera         = CAR.id_cartera
    LEFT JOIN HISTORICO_PAGOS_SEGAC HPS ON PP.id_pago_segac = HPS.id_pago
    WHERE HPS.estatus_ps IS NULL OR HPS.estatus_ps != 'Validado'
    ORDER BY PP.fecha_pp ASC
";

$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
    fputcsv($archivo, ['ERROR AL CONSULTAR LA BASE DE DATOS: ' . mysqli_error($conexion)]);
    fclose($archivo);
    exit();
}

while ($pago = mysqli_fetch_assoc($resultado)) {
    fputcsv($archivo, [
        $pago['expediente_cu'],
        $pago['nombre_cu'],
        $pago['cartera']                ?? '',
        $pago['datos_bancarios_cu']     ?? '',
        $pago['fecha_pago_esperado']    ?? '',
        $pago['monto_esperado']         ?? ''
    ]);
}

fclose($archivo);
exit();
