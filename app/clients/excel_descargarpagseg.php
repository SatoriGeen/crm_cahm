<?php
require_once("../../config/conexion.php");

session_start();
if (!isset($_SESSION['rol'])) {
    http_response_code(403);
    exit('Acceso no autorizado.');
}

// Cabeceras para descarga de CSV con UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Pagos_SEGAC_" . date('Y-m-d') . ".csv");
header("Pragma: no-cache");
header("Expires: 0");

$archivo = fopen("php://output", "w");

// BOM UTF-8 para que Excel lo abra correctamente sin problemas de acentos
fprintf($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Encabezados del CSV
fputcsv($archivo, [
    'ID_PAGO',
    'ID_CAHM',
    'CONTRATO',
    'NOMBRE CLIENTE',
    'EXPEDIENTE',
    'MONTO PAGADO',
    'FECHA DE PAGO',
    'FOLIO',
    'CUENTA',
    'TIPO PAGO',
    'ESTATUS PAGO',
    'FECHA VALIDACION'
]);

// Query original limpia
$consulta = "
    SELECT
        HPS.id_pago,
        HPS.id_cuenta,
        C.id_operacion,
        C.nombre_cu,
        C.expediente_cu,
        HPS.monto_ps,
        HPS.fecha_ps,
        HPS.folio_ps,
        HPS.cuenta_pago_ps,
        HPS.tipo_pago,
        HPS.estatus_ps,
        HPS.fecha_validacion_ps
    FROM HISTORICO_PAGOS_SEGAC HPS
    JOIN CUENTAS C ON HPS.id_cuenta = C.id_cuenta
    ORDER BY HPS.fecha_ps DESC
";

$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
    fputcsv($archivo, ['ERROR AL CONSULTAR LA BASE DE DATOS: ' . mysqli_error($conexion)]);
    fclose($archivo);
    exit();
}

while ($pago = mysqli_fetch_assoc($resultado)) {
    fputcsv($archivo, [
        $pago['id_pago'],
        $pago['id_cuenta'],
        $pago['id_operacion'],
        $pago['nombre_cu'],
        $pago['expediente_cu'],
        $pago['monto_ps'],
        $pago['fecha_ps'],
        $pago['folio_ps'],
        $pago['cuenta_pago_ps'],
        $pago['tipo_pago'],
        $pago['estatus_ps'],
        $pago['fecha_validacion_ps'] ?? ''
    ]);
}

fclose($archivo);
exit();

