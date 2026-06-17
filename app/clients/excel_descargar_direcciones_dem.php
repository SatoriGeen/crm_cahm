<?php
// Incluye tu archivo de conexión a la base de datos
require_once("../../config/conexion.php");

// 1. Configurar las cabeceras para forzar la descarga de un CSV en UTF-8
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=Tareas_Direcciones_Completo.csv");
header("Pragma: no-cache");
header("Expires: 0");

// 2. Abrir la salida de PHP
$archivo = fopen("php://output", "w");

// 3. Imprimir el BOM (Byte Order Mark) para que Excel reconozca automáticamente la codificación UTF-8
fputs($archivo, "\xEF\xBB\xBF");

// 4. Escribir los encabezados de las columnas en el CSV
$encabezados = array(
    'ID_DIRECCION',
    'ID_TAREA',
    'EXPEDIENTE',               // Nuevo campo de TAREAS
    'NOMBRE CLIENTE',
    'EXPEDIENTE_JUZGADO',       // Nuevo campo de TAREAS
    'USUARIO_ASIGNADO',         // Nuevo campo de TAREAS
    'FECHA_INGRESO_TAREA',            // Nuevo campo de TAREAS
    'ESTATUS',
    'CALLE',
    'NO_EXTERIOR',
    'NO_INTERIOR',
    'COLONIA',
    'C.P.',
    'MUNICIPIO_O_ALCALDIA',
    'ESTADO',
    'ENTRE_CALLES',
    'REFERENCIAS',
    'COORDENADAS'
);
fputcsv($archivo, $encabezados);

// 5. Consulta SQL con LEFT JOIN para traer los datos de ambas tablas
$consulta = "SELECT 
    TD.id_direccion, 
    TD.id_tarea_fk, 
    T.expediente_cu, 
    C.nombre_cu,
    T.expediente_juzgado, 
    T.usuario_asignado_a_tarea, 
    T.fecha_inp_usuario,
    T.estatus_tarea,
    TD.calle, 
    TD.no_exterior, 
    TD.no_interior, 
    TD.colonia, 
    TD.cp, 
    TD.municipio_alcaldia, 
    TD.estado, 
    TD.entre_calles, 
    TD.referencias, 
    TD.coordenadas 
FROM TAREAS_DIRECCIONES TD
LEFT JOIN TAREAS T ON TD.id_tarea_fk = T.id_tarea
LEFT JOIN CUENTAS C ON T.id_cuenta = C.id_cuenta";

$resultado = mysqli_query($conexion, $consulta);

// Verificar si hubo un error en la consulta
if (!$resultado) {
    die('Error en la consulta a la base de datos: ' . mysqli_error($conexion));
}

// 6. Recorrer los resultados e imprimirlos fila por fila en el CSV
while ($fila = mysqli_fetch_assoc($resultado)) {
    fputcsv($archivo, array(
        $fila['id_direccion'],
        $fila['id_tarea_fk'],
        $fila['expediente_cu'],            // Dato extraído de TAREAS
        mb_convert_encoding($fila['nombre_cu'], 'UTF-8', 'UTF-8'),
        $fila['expediente_juzgado'],       // Dato extraído de TAREAS
        $fila['usuario_asignado_a_tarea'], // Dato extraído de TAREAS
        $fila['fecha_inp_usuario'],        // Dato extraído de TAREAS
        $fila['estatus_tarea'],           // Dato extraído de TAREAS
        $fila['calle'],
        $fila['no_exterior'],
        $fila['no_interior'],
        $fila['colonia'],
        $fila['cp'],
        $fila['municipio_alcaldia'],
        $fila['estado'],
        $fila['entre_calles'],
        $fila['referencias'],
        $fila['coordenadas']
    ));
}

// 7. Cerrar el archivo y terminar la ejecución
fclose($archivo);
exit();
