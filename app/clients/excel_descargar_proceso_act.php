<?php
require_once("../../config/conexion.php");

mysqli_set_charset($conexion, "utf8");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=Datos_demandas_proceso_tres.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abrir archivo de salida
$archivo = fopen("php://output", "w");

fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Encabezados del CSV
fputcsv($archivo, array(
    'EXPEDIENTE',
    'NOMBRE CLIENTE',
    'NOMBRE ACTUARIO',
    'TELÉFONO ACTUARIO',
    'FECHA CITA',
    'HORA',
    'FECHA RESPUESTA CITA',
    'FECHA DE INGRESO DEL PROCESO',
    'FECHA DE PROXIMA REVISION',
    'COMENTARIOS'
));

// Consulta a la base de datos con filtro FLAG_ACT
$consulta = "
    SELECT 
        C.id_cuenta, C.expediente_cu, C.nombre_cu,
        DACT.ID_DEMANDA, DACT.NOMBRE_ACTUARIO, DACT.TELEFONO_ACTUARIO,
        DACT.FECHA_CITA, DACT.HORA, DACT.FECHA_PROX_REVISION_PACT,
        DACT.FECHA_RESPUESTA_CITA, DACT.FLAG_ACT, DACT.USUARIO_INGRESO,
        DACT.FECHA_INP_USUARIO, DACT.COMENTARIOS_DEMACT
    FROM 
        CUENTAS C
    INNER JOIN 
        DEMANDAS_PACT DACT ON C.id_cuenta = DACT.id_cuenta
    INNER JOIN(
        SELECT id_cuenta, MAX(FECHA_INP_USUARIO) AS FECHA_MAS_RECIENTE
        FROM DEMANDAS_PACT
        GROUP BY id_cuenta
    )   Ultima ON DACT.id_cuenta = Ultima.id_cuenta
        AND DACT.FECHA_INP_USUARIO = Ultima.FECHA_MAS_RECIENTE
    WHERE 
        DACT.FLAG_ACT != 'Desistido' OR DACT.FLAG_ACT IS NULL
";

$bs = mysqli_query($conexion, $consulta);

if ($bs) {
    // Escribir cada fila en el archivo CSV
    while ($datos = mysqli_fetch_assoc($bs)) {
        fputcsv($archivo, array(
            $datos['expediente_cu'],
            $datos['nombre_cu'],
            $datos['NOMBRE_ACTUARIO'],
            $datos['TELEFONO_ACTUARIO'],
            $datos['FECHA_CITA'],
            $datos['HORA'],
            $datos['FECHA_RESPUESTA_CITA'],
            $datos['FECHA_INP_USUARIO'],
            $datos['FECHA_PROX_REVISION_PACT'],
            $datos['COMENTARIOS_DEMACT']
        ));
    }
}

// Cerrar el archivo
fclose($archivo);
exit();
