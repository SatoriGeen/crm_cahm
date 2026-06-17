<?php
require_once("../../config/conexion.php");

// Configurar las cabeceras para un archivo CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=busquedas_macro_general.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abre el archivo de salida en modo de escritura
$archivo = fopen("php://output", "w");

// Escribe los encabezados de la tabla en el archivo CSV
fputcsv($archivo, array(
    'ID CUENTA', 'EXPEDIENTE', 'CORREO', 'FECHA INICIO', 'NOMBRE', 'ESTRATEGIA',
    'CONTACTO', 'DIRECCION', 'TEL 1', 'TEL 2', 'CEL', 'COMPANIA',
    'DIRECCION EMPLEO', 'PUESTO', 'HORARIO', 'TEL 1 TRABAJO', 'TEL 2 TRABAJO',
    'EXT', 'FECHA BSQ'
));

// Consulta la base de datos y escribe los datos en el archivo CSV
$bs = mysqli_query($conexion, "SELECT * FROM vistabusquedas WHERE activo_cu=1 ORDER BY fecha_bsq DESC");

while ($busqueda = mysqli_fetch_assoc($bs)) {
    $direccion = $busqueda['calle_bsq'] . "," . $busqueda['num_ext_bsq'] . "," . $busqueda['num_int_bsq'] . "," . $busqueda['colonia_bsq'] . "," . $busqueda['cp_bsq'] . "," . $busqueda['municipio_bsq'] . "," . $busqueda['estado_bsq'];

    // Escritura de datos en el archivo CSV
    fputcsv($archivo, array(
        mb_convert_encoding($busqueda['id_cuenta'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['expediente_cu'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['correo_bsq'], 'UTF-8', 'UTF-8'),
        $busqueda['fecha_especial'],
        mb_convert_encoding($busqueda['nombre_cu'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['estrategia'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['contacto'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($direccion, 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['telefono1_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['telefono2_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['telefono3_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['compania_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['direccion_cu'], 'UTF-8', 'UTF-8'),
        '', // PUESTO - Puedes ajustar según necesidades
        mb_convert_encoding($busqueda['horario_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['telefono4_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['telefono5_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['extencion_bsq'], 'UTF-8', 'UTF-8'),
        mb_convert_encoding($busqueda['fecha_bsq'], 'UTF-8', 'UTF-8')
    ));
}

// Cierra el archivo CSV
fclose($archivo);

// Termina la ejecución del script
exit();
?>