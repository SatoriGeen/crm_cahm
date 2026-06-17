<?php
require_once("../../config/conexion.php");

session_start();

// --- 1. RECEPCIÓN Y LIMPIEZA DE DATOS ---
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

// Obtener ID de usuario
$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u =  $us['id_usuario'];
$usuario_nombre = $us['usuario'];

// Datos del formulario generales
$tipo_procedimiento = isset($_POST['TIPO_PROCEDIMIENTO']) ? mysqli_real_escape_string($conexion, $_POST['TIPO_PROCEDIMIENTO']) : '';
$proceso = isset($_POST['PROCESO']) ? mysqli_real_escape_string($conexion, $_POST['PROCESO']) : '';
$fecha_de_ingreso = isset($_POST['FECHA_DE_INGRESO']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_DE_INGRESO']) : '';
$expediente = isset($_POST['EXPEDIENTE']) ? mysqli_real_escape_string($conexion, $_POST['EXPEDIENTE']) : '';
$actor = isset($_POST['ACTOR_DEM']) ? mysqli_real_escape_string($conexion, $_POST['ACTOR_DEM']) : '';
$fecha_audiencia = isset($_POST['FECHA_AUDICENCIA']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_AUDICENCIA']) : '';
$hora_ja = isset($_POST['HORA_JA']) ? mysqli_real_escape_string($conexion, $_POST['HORA_JA']) : '';
$lic_cargo = isset($_POST['LIC_A_CARGO']) ? mysqli_real_escape_string($conexion, $_POST['LIC_A_CARGO']) : '';
$abogado_encargado = isset($_POST['ABOGADO_ASIGNADO']) ? mysqli_real_escape_string($conexion, $_POST['ABOGADO_ASIGNADO']) : '';
$direccion_esc = isset($_POST['DIRECCION_ESCRITO']) ? mysqli_real_escape_string($conexion, $_POST['DIRECCION_ESCRITO']) : '';
$val_pag = isset($_POST['VALOR_PAGARE']) ? mysqli_real_escape_string($conexion, $_POST['VALOR_PAGARE']) : '';
$fecha_venc_pag = isset($_POST['FECHA_VENC_PAGARE']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_VENC_PAGARE']) : '';
$p_aut = isset($_POST['P_AUT']) ? mysqli_real_escape_string($conexion, $_POST['P_AUT']) : '';
$fecha_rev_p1 = isset($_POST['FECHA_PROX_REVISION_P1']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_P1']) : '';
$fecha_firma_pagare = isset($_POST['FECHA_FIRMA_PAGARE']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_FIRMA_PAGARE']) : '';
$interes_moratorio = isset($_POST['INTERES_MORATORIO']) ? mysqli_real_escape_string($conexion, $_POST['INTERES_MORATORIO']) : '';
$interes_ordinario = isset($_POST['INTERES_ORDINARIO']) ? mysqli_real_escape_string($conexion, $_POST['INTERES_ORDINARIO']) : '';
$fecha_endoso_pag = isset($_POST['FECHA_ENDOSO_PAG']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_ENDOSO_PAG']) : '';
$fecha_endoso_prop = isset($_POST['FECHA_ENDOSO_PROP']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_ENDOSO_PROP']) : '';
$beneficiario_endoso = isset($_POST['BENEFICIARIO_ENDOSO']) ? mysqli_real_escape_string($conexion, $_POST['BENEFICIARIO_ENDOSO']) : '';
$tipo_endoso = isset($_POST['TIPO_ENDOSO']) ? mysqli_real_escape_string($conexion, $_POST['TIPO_ENDOSO']) : '';
$comentarios_dem1 = isset($_POST['COMENTARIOS_DEM1']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM1']) : '';

// --- DATOS DE TAREAS Y JUZGADOS ---
$nombre_juzgado = isset($_POST['juzgado_tarea']) ? mysqli_real_escape_string($conexion, $_POST['juzgado_tarea']) : '';

// 1. AQUI RECIBIMOS EL ID DEL JUZGADO (NUEVO)
$id_juzgado_fk_raw = isset($_POST['id_juzgado_fk']) ? $_POST['id_juzgado_fk'] : '';
// Validamos: si es numérico lo usamos, si no, será NULL para SQL
$sql_id_juzgado = (is_numeric($id_juzgado_fk_raw)) ? $id_juzgado_fk_raw : "NULL";

$municipio_juzgado = isset($_POST['municipio_juzgado']) ? mysqli_real_escape_string($conexion, $_POST['municipio_juzgado']) : '';
$tipo_tarea = isset($_POST['tipo_tarea']) ? mysqli_real_escape_string($conexion, $_POST['tipo_tarea']) : '';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? mysqli_real_escape_string($conexion, $_POST['usuario_asignado_a_tarea']) : '';

// Valores por defecto
$flag_one = "En proceso";
$estatus_tarea = 'Pendiente';
$comentarios_tarea = '';

// Fechas
$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

// Obtener expediente de la cuenta
$red_cu = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
$exp_cu = mysqli_fetch_assoc($red_cu);
$expediente_cu = $exp_cu['expediente_cu'] ?? '';

// Validar usuario asignado
if (empty($usuario_asignado_a_tarea)) {
    $usuario_asignado_a_tarea = $usuario_nombre;
}

// --- 2. LOGICA DEL LUGAR DE INGRESO ---
$lugar_in = $municipio_juzgado;

if (empty($lugar_in) && !empty($nombre_juzgado)) {
    $query_cat = mysqli_query($conexion, "SELECT municipio_juzgado FROM CATALOGO_JUZGADOS WHERE juzgado_asignado = '$nombre_juzgado' OR juzgado_principal = '$nombre_juzgado' LIMIT 1");
    if ($cat = mysqli_fetch_assoc($query_cat)) {
        $lugar_in = $cat['municipio_juzgado'];
    }
}

// --- 3. INSERCIÓN EN TAREAS (CORREGIDO) ---
$insert_query = "INSERT INTO TAREAS (
    id_cuenta,
    expediente_cu,
    descripcion_tarea,
    estatus_tarea,
    tipo_tarea,
    juzgado_tarea,   -- Nombre (Texto)
    id_juzgado_fk,   -- ID (Entero) -> AQUI ESTABA EL FALTANTE
    expediente_juzgado,
    fecha_tarea,
    usuario_asignado_a_tarea,
    comentarios_tarea,
    fecha_inp_usuario,
    usuario_ingreso
) VALUES (
    '$id_cuenta',
    '$expediente_cu',
    '$comentarios_dem1',
    '$estatus_tarea',
    '$tipo_tarea',
    '$nombre_juzgado',
    $sql_id_juzgado, -- Variable procesada (numero o NULL sin comillas)
    '$expediente',
    '$fecha_rev_p1',
    '$usuario_asignado_a_tarea',
    '$comentarios_tarea',
    '$DateAndTime',
    '$usuario_nombre'
)";

$insert = mysqli_query($conexion, $insert_query);

if (!$insert) {
    die("Error al registrar la tarea: " . mysqli_error($conexion));
}

// --- 4. CONSTRUCCIÓN DEL COMENTARIO PARA GESTIÓN ---
$campos = [
    "Tipo procedimiento" => $tipo_procedimiento,
    "Proceso" => $proceso,
    "Fecha de ingreso" => $fecha_de_ingreso,
    "Juzgado" => $nombre_juzgado,
    "Expediente" => $expediente,
    "Lugar ingreso" => $lugar_in,
    "Actor" => $actor,
    "Fecha audiencia" => $fecha_audiencia,
    "Hora de audiencia" => $hora_ja,
    "Lic a cargo" => $lic_cargo,
    "Abogado encargado" => $abogado_encargado,
    "Fecha vencimiento pagare" => $fecha_venc_pag
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty($valor)) {
        $comentario_parts[] = "$etiqueta: $valor";
    }
}
$comentario = implode(", ", $comentario_parts);

// --- 5. LLAMADA A PROCEDIMIENTOS ALMACENADOS ---

// Insertar Demanda
$insert_demanda = mysqli_query($conexion, "CALL Insertar_Demanda_p(
    '$id_cuenta', '$tipo_procedimiento', '$proceso', '$fecha_de_ingreso', '$nombre_juzgado', '$expediente',
    '$lugar_in', '$u', '$DateAndTime', '$actor', '$fecha_audiencia', '$hora_ja', '$lic_cargo', '$abogado_encargado', 
    '$direccion_esc', '$val_pag', '$fecha_venc_pag', '$p_aut', '$fecha_rev_p1', '$flag_one', '$interes_moratorio', 
    '$interes_ordinario', '$fecha_endoso_pag', '$fecha_endoso_prop', '$beneficiario_endoso', '$comentarios_dem1', 
    '$tipo_endoso', '$fecha_firma_pagare'
)");

// Insertar Gestión
$accion = 9;
$resultado = 46;
$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");

if (mysqli_num_rows($check_action_query) > 0) {
    $inserta_gestion = mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");

    if ($inserta_gestion) {
        echo '<script>alert("Se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_cu . '&buscar=Buscar"; </script>';
    } else {
        echo '<script>alert("Datos guardados, pero error al registrar Gestión"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_cu . '"; </script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe en el catálogo"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_cu . '"; </script>';
}

mysqli_close($conexion);
