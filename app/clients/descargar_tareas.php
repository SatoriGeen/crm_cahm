<?php
require_once("../../config/conexion.php");
session_start(); // Importante para acceder al usuario logueado

mysqli_set_charset($conexion, "utf8");

// Validar que haya usuario en sesión
if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario'])) {
    die("Acceso no autorizado.");
}

$usuario = mysqli_real_escape_string($conexion, $_SESSION['usuario']);

// Cabeceras para forzar descarga CSV
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=tareas_usuario_$usuario.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Abrir salida
$archivo = fopen("php://output", "w");

// BOM para Excel (evita problemas con acentos)
fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Encabezados CSV
fputcsv($archivo, array(
    'ID Tarea',
    'Prioridad',
    'ID Cuenta',
    'Expediente CAHM',
    'Nombre Cliente',
    'Exp. Juzgado',
    'No. Exhorto',
    'Descripción',
    'Tipo',
    'Estatus',
    'Fecha de la Tarea',
    'Fecha Última Publicación',
    'Juzgado Tarea',
    'Secretaría',
    'Juzgado Principal',
    'Municipio del Juzgado',
    'Estado del Juzgado',
    'No. de Juzgado',
    'No. de Piso',
    'Asignado a',
    'Comentarios',
    'Fecha de Ingreso',
    'Usuario que Ingresó'
));

// Consulta filtrando por usuario logueado
$consulta = "
    SELECT 
        t.id_tarea,
        t.prioridad_tarea,
        t.id_cuenta,
        t.expediente_cu,
        c.nombre_cu,
        t.expediente_juzgado,
        t.numero_exhorto,
        t.descripcion_tarea,
        t.tipo_tarea,
        t.estatus_tarea,
        t.fecha_tarea,
        t.fecha_ultima_publicacion,
        IFNULL(cj.juzgado_asignado, t.juzgado_tarea) AS nombre_juzgado_final,
        t.secretaria,
        cj.juzgado_principal,
        cj.municipio_juzgado,
        cj.estado_juzgado,
        cj.num_juzgado,
        cj.num_piso,
        t.usuario_asignado_a_tarea,
        t.comentarios_tarea,
        t.fecha_inp_usuario,
        t.usuario_ingreso

    FROM TAREAS t

    LEFT JOIN CATALOGO_JUZGADOS cj 
        ON t.id_juzgado_fk = cj.id_juzgado

    -- JOIN con CUENTAS para obtener nombre del cliente
    LEFT JOIN CUENTAS c 
        ON t.id_cuenta = c.id_cuenta

    WHERE t.usuario_asignado_a_tarea = '$usuario'

    ORDER BY t.fecha_tarea DESC
";

$resultado = mysqli_query($conexion, $consulta);

// Validar errores SQL
if (!$resultado) {
    die("Error en la consulta SQL: " . mysqli_error($conexion));
}

// Escribir filas
while ($fila = mysqli_fetch_assoc($resultado)) {

    fputcsv($archivo, array(
        $fila['id_tarea'],
        $fila['prioridad_tarea'],
        $fila['id_cuenta'],
        $fila['expediente_cu'],
        $fila['nombre_cu'],
        $fila['expediente_juzgado'],
        $fila['numero_exhorto'],
        $fila['descripcion_tarea'],
        $fila['tipo_tarea'],
        $fila['estatus_tarea'],
        $fila['fecha_tarea'],
        $fila['fecha_ultima_publicacion'],
        $fila['nombre_juzgado_final'],
        $fila['secretaria'],
        $fila['juzgado_principal'],
        $fila['municipio_juzgado'],
        $fila['estado_juzgado'],
        $fila['num_juzgado'],
        $fila['num_piso'],
        $fila['usuario_asignado_a_tarea'],
        $fila['comentarios_tarea'],
        $fila['fecha_inp_usuario'],
        $fila['usuario_ingreso']
    ));
}

// Cerrar archivo
fclose($archivo);
exit();
