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
    'MONTO ESPERADO',
    'ESTATUS TAREA',
    'COMENTARIOS TAREA',
    'FECHA DE SEGUIMIENTO'
]);

// Query especializada: todos los pagos futuros con su respectiva tarea
$consulta = "
    SELECT
        C.expediente_cu,
        C.nombre_cu,
        CAR.nom_car                     AS cartera,
        C.datos_bancarios_cu,
        PP.fecha_pp                     AS fecha_pago_esperado,
        PP.monto_pp                     AS monto_esperado,
        T.estatus_tarea,
        T.comentarios_tarea,
        T.fecha_tarea                   AS fecha_seguimiento
    FROM PAGOS_PENDIENTES PP
    JOIN  CUENTAS C         ON PP.id_cuenta        = C.id_cuenta
    LEFT JOIN CARTERAS CAR  ON C.id_cartera         = CAR.id_cartera
    JOIN TAREAS T           ON T.id_pago_pendiente  = PP.id_pago
    WHERE T.estatus_tarea = 'PENDIENTE' OR T.estatus_tarea = 'Pendiente'
    ORDER BY PP.fecha_pp DESC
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
        $pago['monto_esperado']         ?? '',
        $pago['estatus_tarea']          ?? '',
        $pago['comentarios_tarea']      ?? '',
        $pago['fecha_seguimiento']      ?? ''
    ]);
}

fclose($archivo);
exit();
