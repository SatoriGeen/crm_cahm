<?php
require_once("../../config/conexion.php");

mysqli_set_charset($conexion, "utf8");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=Datos_demandas_proceso_cinco.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura
$archivo = fopen("php://output", "w");

fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Encabezados del CSV
fputcsv($archivo, array(
    'EXPEDIENTE',
    'NOMBRE CLIENTE',
    'CONTESTA EN 8 DIAS',
    'ACCION',
    'FECHA PUBLICACION',
    'FECHA PROMOCION POR REBELDIA',
    'CAUSA',
    'FECHA DE INGRESO DEL PROCESO',
    'FECHA DE PROXIMA REVISION',
    'COMENTARIOS'
));

// Consulta a la base de datos con filtro FLAG_FOUR
$consulta = "
    SELECT 
        C.id_cuenta, C.expediente_cu, C.nombre_cu,
        D4.ID_DEMANDA, D4.CONTESTA_EN_8_DIAS, D4.ACCION, D4.FECHA_PUBLICACION,
        D4.USUARIO_INGRESO, D4.FECHA_INP_USUARIO, D4.FECHA_PROX_REVISION_P4,
        D4.FECHA_PROM_REB, D4.CAUSA, D4.FLAG_FOUR, D4.COMENTARIOS_DEM4
    FROM 
        CUENTAS C
    INNER JOIN 
        DEMANDAS_P4 D4 ON C.id_cuenta = D4.id_cuenta
    INNER JOIN(
        SELECT id_cuenta, MAX(FECHA_INP_USUARIO) AS FECHA_MAS_RECIENTE
        FROM DEMANDAS_P4
        GROUP BY id_cuenta
    ) Ultima ON D4.id_cuenta = Ultima.id_cuenta
        AND D4.FECHA_INP_USUARIO = Ultima.FECHA_MAS_RECIENTE
    WHERE 
        D4.FLAG_FOUR != 'Desistido' OR D4.FLAG_FOUR IS NULL
";

$bs = mysqli_query($conexion, $consulta);

if ($bs) {
    // Escribir cada fila en el archivo CSV
    while ($datos = mysqli_fetch_assoc($bs)) {
        fputcsv($archivo, array(
            $datos['expediente_cu'],
            $datos['nombre_cu'],
            $datos['CONTESTA_EN_8_DIAS'],
            $datos['ACCION'],
            $datos['FECHA_PUBLICACION'],
            $datos['FECHA_PROM_REB'],
            $datos['CAUSA'],
            $datos['FECHA_INP_USUARIO'],
            $datos['FECHA_PROX_REVISION_P4'],
            $datos['COMENTARIOS_DEM4']
        ));
    }
}

// Cerrar el archivo
fclose($archivo);
exit();
