<?php
require_once("../../config/conexion.php");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=cuentas_creditos.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura
$archivo = fopen("php://output", "w");

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'ID CUENTA', 'ID OPERACION', 'ID CLIENTE', 'ID CARTERA', 'ID SUCURSAL', 'EXPEDIENTE CUENTAS', 'NOMBRE CLIENTE',
    'VENCIMIENTO CREDITOS', 'CAPITAL INSOLUTO', 'CAPITAL VENCIDO', 
    'DÍAS SIN MOVIMIENTO', 'DÍAS VENCIDOS', 'GASTOS COBRANZA', 'IVA GASTOS COBRANZA', 
    'CAPITAL CONTABLE', 'MORATORIOS', 'INTERÉS ORDINARIO', 'IVA INTERÉS ORDINARIO', 
    'IVA INTERÉS MORATORIO', 'TOTAL ADEUDO', 'MONTO VENCIDO', 'FECHA ASIGNACIÓN', 
    'BUCKET', 'PRODUCTO', 'TIPO CRÉDITO', 'PLAZO PAGO', 'PERIODO', 'MONTO CRÉDITO', 
    'PAGOS REALIZADOS', 'PAGO MENSUAL', 'PAGO ACTUAL', 'MONTO BATIR', 'MONTO CORRIENTE', 
    'MONTO CONTENER',
    'RFC CUENTAS', 'CURP CUENTAS', 'NSS CUENTAS', 'FECHA NACIMIENTO CUENTAS', 'EDAD CUENTAS',
    'DIRECCION CUENTAS', 'TEL 1 CUENTAS', 'TEL 2 CUENTAS', 'CEL CUENTAS', 'COMPANIA CUENTAS',
    'DIR TRABAJO CUENTAS', 'JEFE CUENTAS', 'PUESTO CUENTAS', 'TEL TRABAJO 1 CUENTAS', 
    'TEL TRABAJO 2 CUENTAS', 'EXTENSION TRABAJO CUENTAS', 'LIQUIDACION CUENTAS'
));

// Consulta la base de datos y escribe los datos en el archivo CSV
$consulta = "SELECT 
                C.id_cuenta, C.id_operacion, C.id_cliente, C.id_cartera, C.id_sucursal, 
                C.expediente_cu, C.nombre_cu, CC.*, 
                C.rfc_cu, C.curp_cu, C.nss_cu, C.fecha_nacimiento_cu, 
                C.edad_cu, C.direccion_cu, C.tel1_cu, C.tel2_cu, C.cel_cu, 
                C.compania_cu, C.dir_trab_cu, C.jefe_cu, C.puesto_cu, 
                C.tel_trab1_cu, C.tel_trab2_cu, C.extencion_trabajo, 
                C.liquidacion
            FROM 
                CUENTAS C 
            INNER JOIN 
                CREDITOS CC 
            ON 
                C.id_cuenta = CC.id_cuenta
            WHERE
                C.expediente_cu LIKE 'SEG%'";

$bs = mysqli_query($conexion, $consulta);

while ($datos = mysqli_fetch_assoc($bs)) {
    // Escritura de datos en el archivo CSV
    fputcsv($archivo, array(
        $datos['id_cuenta'], 
        $datos['id_operacion'], 
        $datos['id_cliente'], 
        $datos['id_cartera'], 
        $datos['id_sucursal'], 
        $datos['expediente_cu'],
        mb_convert_encoding($datos['nombre_cu'], 'UTF-8', 'UTF-8'),
        $datos['vencimiento_cre'], 
        $datos['capital_insoluto_cre'], 
        $datos['capital_vencido_cre'], 
        $datos['dias_sin_movimiento_cre'], 
        $datos['dias_vencidos_cre'], 
        $datos['gastos_cobranza_cre'], 
        $datos['iva_gastos_cobranza_cre'], 
        $datos['capital_contable_cre'], 
        $datos['moratorios_cre'], 
        $datos['interes_ordinario_cre'], 
        $datos['iva_interes_ordinario_cre'], 
        $datos['iva_interes_moratorio_cre'], 
        $datos['total_adeudo_cre'], 
        $datos['monto_vencido_cre'], 
        $datos['fecha_asignacion_cre'], 
        $datos['bucket_cre'], 
        $datos['producto_cre'], 
        $datos['tipo_credito_cre'], 
        $datos['plazo_pago_cre'], 
        $datos['periodo_cre'], 
        $datos['monto_cre'], 
        $datos['pagos_realizados_cre'], 
        $datos['pago_mensual_cre'], 
        $datos['pago_actual_cre'], 
        $datos['monto_batir_cre'], 
        $datos['monto_corrient_cre'], 
        $datos['monto_contener_cre'],
        $datos['rfc_cu'], 
        $datos['curp_cu'], 
        $datos['nss_cu'], 
        $datos['fecha_nacimiento_cu'], 
        $datos['edad_cu'], 
        $datos['direccion_cu'], 
        $datos['tel1_cu'], 
        $datos['tel2_cu'], 
        $datos['cel_cu'], 
        $datos['compania_cu'], 
        $datos['dir_trab_cu'], 
        $datos['jefe_cu'], 
        $datos['puesto_cu'], 
        $datos['tel_trab1_cu'], 
        $datos['tel_trab2_cu'], 
        $datos['extencion_trabajo'], 
        $datos['liquidacion']
    ));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
?>
