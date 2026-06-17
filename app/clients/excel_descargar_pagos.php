<?php
require_once("../../config/conexion.php");

session_start();

$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';

// Verificar si $id_cuenta es un valor válido antes de ejecutar la consulta
if ($id_cuenta === '') {
    die('ID de cuenta no proporcionado o no válido.');
}

// Consultar el expediente asociado a la cuenta
$expediente_query = mysqli_query($conexion, "SELECT CUENTAS.expediente_cu, CUENTAS.nombre_cu FROM HISTORICOS_PAGOS JOIN CUENTAS ON HISTORICOS_PAGOS.id_cuenta = CUENTAS.id_cuenta WHERE HISTORICOS_PAGOS.id_cuenta = $id_cuenta");

if (!$expediente_query) {
    die('Error al obtener el expediente: ' . mysqli_error($conexion));
}

$expediente_data = mysqli_fetch_assoc($expediente_query);
$expediente = $expediente_data['expediente_cu'];
$nombre = $expediente_data['nombre_cu'];

// Configurar las cabeceras para un archivo CSV con codificación UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Pagos del expediente: $expediente.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura con codificación UTF-8
$archivo = fopen("php://output", "w,ccs=UTF-8");

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'ID_HISPAGO', 'ID_CUENTA', 'EXPEDIENTE', 'NOMBRE CLIENTE', 'MONTO', 'FECHA', 'SUCURSAL'
));

// Consulta la base de datos y escribe los datos en el archivo CSV
$historicosPagos = mysqli_query($conexion, "SELECT * FROM HISTORICOS_PAGOS WHERE id_cuenta = $id_cuenta");

if (!$historicosPagos) {
    die('Error en la consulta a la base de datos: ' . mysqli_error($conexion));
}

while ($pago = mysqli_fetch_assoc($historicosPagos)) {
    // Escritura de datos en el archivo CSV con codificación UTF-8
    fputcsv($archivo, array_map('utf8_decode', array(
        $pago['id_hispago'],
        $pago['id_cuenta'],
        $expediente,
        $nombre,
        $pago['monto_hp'],
        $pago['fecha_hp'],
        $pago['sucursal_hp']
    )));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
?>
