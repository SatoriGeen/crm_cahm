<?php
require_once("../../config/conexion.php");

mysqli_set_charset($conexion, "utf8");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=Datos_demandas_proceso_uno.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura
$archivo = fopen("php://output", "w");

fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'EXPEDIENTE',
    'NOMBRE CLIENTE',
    'TIPO PROCEDIMIENTO',
    'PROCESO',
    'FECHA DE INGRESO',
    'JUZGADO DE INGRESO',
    'EXPEDIENTE DEMANDA',
    'LUGAR DE INGRESO',
    'ACTOR',
    'FECHA AUDIENCIA',
    'HORA AUDIENCIA',
    'LIC A CARGO',
    'ABOGADO ASIGNADO',
    'DIRECCION ESCRITO',
    'VALOR PAGARE',
    'FECHA VENCIMIENTO DEL PAGARE',
    'PERSONAS AUTORIZADAS PARA ACUDIR A DILIGENCIAS',
    'FECHA FIRMA PAGARE',
    'INTERES MORATORIO',
    'INTERES ORDINARIO',
    'FECHA ENDOSO PAGARE',
    'FECHA ENDOSO EN PROPIEDAD O PROCURACION',
    'BENEFICIARIO ENDOSO',
    'TIPO ENDOSO',
    'FECHA DE INGRESO DEL PROCESO',
    'FECHA DE PROXIMA REVISION',
    'COMENTARIOS'
));

// Consulta combinada con la condición para excluir "Desistido"
$consulta = "
SELECT 
    C.id_cuenta, C.expediente_cu, C.nombre_cu,
    D.ID_DEMANDA, D.TIPO_PROCEDIMIENTO, D.PROCESO, D.FECHA_DE_INGRESO,
    D.JUZGADO_DE_INGRESO, D.EXPEDIENTE, D.LUGAR_DE_INGRESO,
    D.USUARIO_INGRESO, D.FECHA_INP_USUARIO, D.ACTOR_DEM, D.LIC_A_CARGO,
    D.HORA_JA, D.FECHA_AUDICENCIA, D.ABOGADO_ASIGNADO, D.DIRECCION_ESCRITO,
    D.VALOR_PAGARE, D.FECHA_VENC_PAGARE, D.P_AUT, D.FECHA_PROX_REVISION_P1,
    D.FLAG_ONE, D.FECHA_FIRMA_PAGARE, D.INTERES_MORATORIO, D.INTERES_ORDINARIO,
    D.FECHA_ENDOSO_PAG, D.FECHA_ENDOSO_PROP, D.BENEFICIARIO_ENDOSO, D.TIPO_ENDOSO,
    D.COMENTARIOS_DEM1
FROM 
    CUENTAS C
INNER JOIN 
    DEMANDAS_P D ON C.id_cuenta = D.id_cuenta
INNER JOIN (
    SELECT id_cuenta, MAX(FECHA_INP_USUARIO) AS FECHA_MAS_RECIENTE
    FROM DEMANDAS_P
    GROUP BY id_cuenta
) UltimaDemanda ON D.id_cuenta = UltimaDemanda.id_cuenta 
                AND D.FECHA_INP_USUARIO = UltimaDemanda.FECHA_MAS_RECIENTE
WHERE 
    D.FLAG_ONE != 'Desistido' OR D.FLAG_ONE IS NULL
";

/* Nota: He agregado "OR D.FLAG_ONE IS NULL" por si acaso hay registros 
   donde la columna esté vacía, para que esos sí se descarguen. 
*/

$bs = mysqli_query($conexion, $consulta);

if ($bs) {
    while ($datos = mysqli_fetch_assoc($bs)) {
        fputcsv($archivo, array(
            $datos['expediente_cu'],
            $datos['nombre_cu'],
            $datos['TIPO_PROCEDIMIENTO'],
            $datos['PROCESO'],
            $datos['FECHA_DE_INGRESO'],
            $datos['JUZGADO_DE_INGRESO'],
            $datos['EXPEDIENTE'],
            $datos['LUGAR_DE_INGRESO'],
            $datos['ACTOR_DEM'],
            $datos['FECHA_AUDICENCIA'],
            $datos['HORA_JA'],
            $datos['LIC_A_CARGO'],
            $datos['ABOGADO_ASIGNADO'],
            $datos['DIRECCION_ESCRITO'],
            $datos['VALOR_PAGARE'],
            $datos['FECHA_VENC_PAGARE'],
            $datos['P_AUT'],
            $datos['FECHA_FIRMA_PAGARE'],
            $datos['INTERES_MORATORIO'],
            $datos['INTERES_ORDINARIO'],
            $datos['FECHA_ENDOSO_PAG'],
            $datos['FECHA_ENDOSO_PROP'],
            $datos['BENEFICIARIO_ENDOSO'],
            $datos['TIPO_ENDOSO'],
            $datos['FECHA_INP_USUARIO'],
            $datos['FECHA_PROX_REVISION_P1'],
            $datos['COMENTARIOS_DEM1']
        ));
    }
}

fclose($archivo);
exit();
