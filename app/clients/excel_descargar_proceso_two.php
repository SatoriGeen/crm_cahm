<?php
require_once("../../config/conexion.php");

mysqli_set_charset($conexion, "utf8");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=Datos_demandas_proceso_dos.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura
$archivo = fopen("php://output", "w");

fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'EXPEDIENTE',
    'NOMBRE CLIENTE',
    'PREVIENE',
    'CAUSA',
    'EXHORTO',
    'LUGAR',
    'JUZGADO',
    'EXPEDIENTE EXHORTO',
    'FECHA INICIO EXHORTO',
    'FECHA RESPUESTA CAUSA',
    'COMENTARIO DEMANDA',
    'FECHA CEDULA',
    'FECHA CITA FOLIO',
    'FOLIO CITA',
    'FECHA DE INGRESO DEL PROCESO',
    'FECHA DE PROXIMA REVISION',
    'COMENTARIOS'
));

// Consulta combinada con filtro FLAG_TWO
$consulta = "
    SELECT 
        C.id_cuenta, C.expediente_cu, C.nombre_cu,
        D2.ID_DEMANDA, D2.PREVIENE, D2.CAUSA, D2.EXHORTO, D2.LUGAR, D2.JUZGADO,
        D2.EXPEDIENTE_EXHORTO, D2.FECHA_IN_EXHORTO, D2.FECHA_RESPUESTA_CAUSA,
        D2.COMENTARIO_DEM, D2.USUARIO_INGRESO, D2.FECHA_INP_USUARIO,
        D2.FECHA_CEDULA, D2.FECHA_PROX_REVISION_P2, D2.FLAG_TWO,
        D2.FECHA_CITA_FOLIO, D2.FOLIO_CITA, D2.COMENTARIOS_DEM2
    FROM 
        CUENTAS C
    INNER JOIN 
        DEMANDAS_P2 D2 ON C.id_cuenta = D2.id_cuenta
    INNER JOIN(
        SELECT id_cuenta, MAX(FECHA_INP_USUARIO) AS FECHA_MAS_RECIENTE
        FROM DEMANDAS_P2
        GROUP BY id_cuenta)
        Ultima ON D2.id_cuenta = Ultima.id_cuenta
        AND D2.FECHA_INP_USUARIO = Ultima.FECHA_MAS_RECIENTE
    WHERE 
        D2.FLAG_TWO != 'Desistido' OR D2.FLAG_TWO IS NULL
";

$bs = mysqli_query($conexion, $consulta);

if ($bs) {
    while ($datos = mysqli_fetch_assoc($bs)) {
        fputcsv($archivo, array(
            $datos['expediente_cu'],
            $datos['nombre_cu'],
            $datos['PREVIENE'],
            $datos['CAUSA'],
            $datos['EXHORTO'],
            $datos['LUGAR'],
            $datos['JUZGADO'],
            $datos['EXPEDIENTE_EXHORTO'],
            $datos['FECHA_IN_EXHORTO'],
            $datos['FECHA_RESPUESTA_CAUSA'],
            $datos['COMENTARIO_DEM'],
            $datos['FECHA_CEDULA'],
            $datos['FECHA_CITA_FOLIO'],
            $datos['FOLIO_CITA'],
            $datos['FECHA_INP_USUARIO'],
            $datos['FECHA_PROX_REVISION_P2'],
            $datos['COMENTARIOS_DEM2']
        ));
    }
}

// Cierra el archivo CSV
fclose($archivo);
exit();
