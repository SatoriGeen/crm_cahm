<?php
require_once("../../config/conexion.php");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=busquedas_activas.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura
$archivo = fopen("php://output", "w");

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'USUARIO', 'EXPEDIENTE', 'NOMBRE CLIENTE', 'ACCION', 'RESULTADO', 'INSTITUCION',
    'CURP', 'NSS', 'FECHA DE ALTA', 'FECHA DE BAJA', 'SALARIO DIARIO',
    'SALARIO MENSUAL', 'BENEFICIARIO 1', 'BENEFICIARIO 2', 'BENEFICIARIO 3',
    'BENEFICIARIO 4', 'BENEFICIARIO 5', 'COMPANIA', 'CALLE', 'NUMERO EXTERIOR',
    'NUMERO INTERIOR', 'COLONIA', 'CP', 'MUNICIPIO', 'ESTADO', 'HORARIO',
    'TELEFONO 1', 'TELEFONO 2', 'TELEFONO 3', 'TELEFONO 4', 'TELEFONO 5',
    'TELEFONO 6', 'TELEFONO 7', 'TELEFONO 8', 'TELEFONO 9', 'TELEFONO 10',
    'EXTENCION', 'CORREO', 'FECHA', 'COMENTARIO'
));

// Consulta la base de datos y escribe los datos en el archivo CSV
$bs = mysqli_query($conexion, "SELECT * FROM vistabusquedas WHERE activo_cu=1 ORDER BY fecha_bsq DESC");

while ($busqueda = mysqli_fetch_assoc($bs)) {
    // Escritura de datos en el archivo CSV
    fputcsv($archivo, array(
        mb_convert_encoding($busqueda['usuario'], 'UTF-8', 'UTF-8'),
        $busqueda['expediente_cu'],
        mb_convert_encoding($busqueda['nombre_cu'], 'UTF-8', 'UTF-8'),
        $busqueda['clave_ac'],
        $busqueda['clave_re'],
        $busqueda['institucion_bsq'],
        mb_convert_encoding($busqueda['curp_bsq'], 'UTF-8', 'UTF-8'),
        $busqueda['nss_bsq'],
        $busqueda['fecha_alta_bsq'],
        $busqueda['fecha_baja_bsq'],
        $busqueda['salario_diario_bsq'],
        $busqueda['salario_mensual_bsq'],
        mb_convert_encoding($busqueda['beneficiario1_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['beneficiario2_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['beneficiario3_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['beneficiario4_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['beneficiario5_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['compania_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['calle_bsq'], 'UTF-8', 'UTF-8'),
        $busqueda['num_ext_bsq'],
        $busqueda['num_int_bsq'],
        mb_convert_encoding($busqueda['colonia_bsq'], 'UTF-8', 'UTF-8'),
        $busqueda['cp_bsq'],
        mb_convert_encoding($busqueda['municipio_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['estado_bsq'], 'UTF-8', 'UTF-8'),
        $busqueda['horario_bsq'],
        $busqueda['telefono1_bsq'],
        $busqueda['telefono2_bsq'],
        $busqueda['telefono3_bsq'],
        $busqueda['telefono4_bsq'],
        $busqueda['telefono5_bsq'],
        $busqueda['telefono6_bsq'],
        $busqueda['telefono7_bsq'],
        $busqueda['telefono8_bsq'],
        $busqueda['telefono9_bsq'],
        $busqueda['telefono10_bsq'],
        $busqueda['extencion_bsq'],
        mb_convert_encoding($busqueda['correo_bsq'], 'UTF-8', 'UTF-8'),
        $busqueda['fecha_bsq'],
        mb_convert_encoding($busqueda['comentario_bsq'], 'UTF-8', 'UTF-8')
    ));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
?>
