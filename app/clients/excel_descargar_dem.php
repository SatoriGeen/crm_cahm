<?php
require_once("../../config/conexion.php");

// Configurar las cabeceras para un archivo CSV con codificación UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Demandas.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura con codificación UTF-8
$archivo = fopen("php://output", "w,ccs=UTF-8");

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'EXPEDIENTE_CAHM',
    'CLIENTE',
    'TIPO_PROCEDIMIENTO',
    'PROCESO',
    'ACTOR',
    'FECHA_INGRESO',
    'JUZGADO_INGRESO',
    'EXPEDIENTE',
    'LUGAR_INGRESO',
    'PREVIENE',
    'CAUSA',
    'EXHORTO',
    'LUGAR',
    'JUZGADO',
    'EXPEDIENTE_EXHORTO',
    'FECHA_INGRESO_EXHORTO',
    'FECHA_RESPUESTA_CAUSA',
    'COMENTARIO',
    'NOTIFICADO',
    'CAUSA',
    'CONTESTA_EN_8_DIAS',
    'ACCION',
    'FECHA_CITA',
    'FECHA_PUBLICACION',
    'FECHA_PROCESO_1',
    'FECHA_PROCESO_2',
    'FECHA_PROCESO_3',
    'FECHA_PROCESO_4'
));

// Consulta la base de datos y escribe los datos en el archivo CSV
$consulta = "SELECT 
    VP1.id_cuenta, 
    VP1.expediente_cu, 
    VP1.nombre_cu, 
    VP1.TIPO_PROCEDIMIENTO, 
    VP1.PROCESO, 
    VP1.ACTOR_DEM, 
    VP1.FECHA_DE_INGRESO, 
    VP1.JUZGADO_DE_INGRESO, 
    VP1.EXPEDIENTE, 
    VP1.LUGAR_DE_INGRESO,
    VP2.PREVIENE, 
    VP2.CAUSA, 
    VP2.EXHORTO, 
    VP2.LUGAR,
    VP2.JUZGADO, 
    VP2.EXPEDIENTE_EXHORTO, 
    VP2.FECHA_IN_EXHORTO, 
    VP2.FECHA_RESPUESTA_CAUSA, 
    VP2.COMENTARIO_DEM, 
    VP3.NOTIFICADO, 
    VP3.CAUSA, 
    VP4.CONTESTA_EN_8_DIAS,
    VP4.ACCION, 
    VACT.FECHA_CITA,
    VP4.FECHA_PUBLICACION, 
    VP1.FECHA_INP_USUARIO, 
    VP2.FECHA_INP_USUARIO, 
    VP3.FECHA_INP_USUARIO, 
    VP4.FECHA_INP_USUARIO
FROM 
    VISTA_DEMANDAS_P VP1
LEFT JOIN 
    VISTA_DEMANDAS_P2 VP2 ON VP1.id_cuenta = VP2.id_cuenta
LEFT JOIN 
    VISTA_DEMANDAS_P3 VP3 ON VP1.id_cuenta = VP3.id_cuenta
LEFT JOIN 
    VISTA_DEMANDAS_P4 VP4 ON VP1.id_cuenta = VP4.id_cuenta
LEFT JOIN 
    VISTA_DEMANDAS_PACT VACT ON VP1.id_cuenta = VACT.id_cuenta
WHERE 
    VP1.FECHA_INP_USUARIO = (
        SELECT MAX(FECHA_INP_USUARIO)
        FROM VISTA_DEMANDAS_P
        WHERE id_cuenta = VP1.id_cuenta
    );

";
$historicoDemandas = mysqli_query($conexion, $consulta);

if (!$historicoDemandas) {
    die('Error en la consulta a la base de datos: ' . mysqli_error($conexion));
}


while ($deman = mysqli_fetch_assoc($historicoDemandas)) {
    // Escritura de datos en el archivo CSV con codificación UTF-8
    fputcsv($archivo, array_map('utf8_decode', array(
        $deman['expediente_cu'],
        $deman['nombre_cu'],
        $deman['TIPO_PROCEDIMIENTO'],
        $deman['PROCESO'],
        $deman['ACTOR_DEM'],
        $deman['FECHA_DE_INGRESO'],
        $deman['JUZGADO_DE_INGRESO'],
        $deman['EXPEDIENTE'],
        $deman['LUGAR_DE_INGRESO'],
        $deman['PREVIENE'],
        $deman['CAUSA'],
        $deman['EXHORTO'],
        $deman['LUGAR'],
        $deman['JUZGADO'],
        $deman['EXPEDIENTE_EXHORTO'],
        $deman['FECHA_IN_EXHORTO'],
        $deman['FECHA_RESPUESTA_CAUSA'],
        $deman['COMENTARIO_DEM'],
        $deman['NOTIFICADO'],
        $deman['CAUSA'],
        $deman['CONTESTA_EN_8_DIAS'],
        $deman['ACCION'],
        $deman['FECHA_CITA'],
        $deman['FECHA_PUBLICACION'],
        $deman['FECHA_INP_USUARIO'],
        $deman['FECHA_INP_USUARIO'],
        $deman['FECHA_INP_USUARIO'],
        $deman['FECHA_INP_USUARIO'],
    )));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
