<?php
require_once("../../config/conexion.php");

mysqli_set_charset($conexion, "utf8");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=Datos_demandas_proceso_cuatro.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura
$archivo = fopen("php://output", "w");

fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Encabezados del CSV
fputcsv($archivo, array(
    'EXPEDIENTE',
    'NOMBRE CLIENTE',
    'NOTIFICADO',
    'CAUSA',
    'CARTA CONTACTO',
    'ACUERDO ACTUARIO',
    'TIPO CONVENIO',
    'FECHA DE INGRESO DEL PROCESO',
    'FECHA DE PROXIMA REVISION',
    'COMENTARIOS'
));

// Consulta a la base de datos con filtro FLAG_THREE
$consulta = "
    SELECT 
        C.id_cuenta, C.expediente_cu, C.nombre_cu,
        D3.ID_DEMANDA, D3.NOTIFICADO, D3.CAUSA, D3.USUARIO_INGRESO,
        D3.FECHA_INP_USUARIO, D3.CARTA_CONTACTO, D3.ACUERDO_ACTUARIO,
        D3.FECHA_PROX_REVISION_P3, D3.TIPO_CONVENIO_P3, D3.FLAG_THREE,
        D3.COMENTARIOS_DEM3
    FROM 
        CUENTAS C
    INNER JOIN 
        DEMANDAS_P3 D3 ON C.id_cuenta = D3.id_cuenta
    INNER JOIN(
        SELECT id_cuenta, MAX(FECHA_INP_USUARIO) AS FECHA_MAS_RECIENTE
        FROM DEMANDAS_P3
        GROUP BY id_cuenta)
        Ultima ON D3.id_cuenta = Ultima.id_cuenta
        AND D3.FECHA_INP_USUARIO = Ultima.FECHA_MAS_RECIENTE
    WHERE 
        D3.FLAG_THREE != 'Desistido' OR D3.FLAG_THREE IS NULL
";

$bs = mysqli_query($conexion, $consulta);

if ($bs) {
    // Escribir cada fila en el archivo CSV
    while ($datos = mysqli_fetch_assoc($bs)) {
        fputcsv($archivo, array(
            $datos['expediente_cu'],
            $datos['nombre_cu'],
            $datos['NOTIFICADO'],
            $datos['CAUSA'],
            $datos['CARTA_CONTACTO'],
            $datos['ACUERDO_ACTUARIO'],
            $datos['TIPO_CONVENIO_P3'],
            $datos['FECHA_INP_USUARIO'],
            $datos['FECHA_PROX_REVISION_P3'],
            $datos['COMENTARIOS_DEM3']
        ));
    }
}

// Cerrar el archivo
fclose($archivo);
exit();
