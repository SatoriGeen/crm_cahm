<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

$tipo_procedimiento = isset($_POST['TIPO_PROCEDIMIENTO']) ? mysqli_real_escape_string($conexion, $_POST['TIPO_PROCEDIMIENTO']) : '';
$proceso = isset($_POST['PROCESO']) ? mysqli_real_escape_string($conexion, $_POST['PROCESO']) : '';
$fecha_de_ingreso = isset($_POST['FECHA_DE_INGRESO']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_DE_INGRESO']) : '';
$juzgado_de_ingreso = isset($_POST['JUZGADO_DE_INGRESO']) ? mysqli_real_escape_string($conexion, $_POST['JUZGADO_DE_INGRESO']) : '';
$expediente = isset($_POST['EXPEDIENTE']) ? mysqli_real_escape_string($conexion, $_POST['EXPEDIENTE']) : '';
$lugar_ingreso = isset($_POST['LUGAR_DE_INGRESO']) ? mysqli_real_escape_string($conexion, $_POST['LUGAR_DE_INGRESO']) : '';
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
$flag_one = "En proceso";

$fecha_firma_pagare = isset($_POST['FECHA_FIRMA_PAGARE']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_FIRMA_PAGARE']) : '';
$interes_moratorio = isset($_POST['INTERES_MORATORIO']) ? mysqli_real_escape_string($conexion, $_POST['INTERES_MORATORIO']) : '';
$interes_ordinario = isset($_POST['INTERES_ORDINARIO']) ? mysqli_real_escape_string($conexion, $_POST['INTERES_ORDINARIO']) : '';
$fecha_endoso_pag = isset($_POST['FECHA_ENDOSO_PAG']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_ENDOSO_PAG']) : '';
$fecha_endoso_prop = isset($_POST['FECHA_ENDOSO_PROP']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_ENDOSO_PROP']) : '';
$beneficiario_endoso = isset($_POST['BENEFICIARIO_ENDOSO']) ? mysqli_real_escape_string($conexion, $_POST['BENEFICIARIO_ENDOSO']) : '';
$tipo_endoso = isset($_POST['TIPO_ENDOSO']) ? mysqli_real_escape_string($conexion, $_POST['TIPO_ENDOSO']) : '';
$comentarios_dem1 = isset($_POST['COMENTARIOS_DEM1']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM1']) : '';

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u = $us['id_usuario'];

// procedimiento para sacar 
$prueba = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P WHERE ID_DEMANDA='$id_cuenta'");
$id_cuenta_real = mysqli_fetch_assoc($prueba);

// Verificar si $id_cuenta es válido
if ($id_cuenta === '') {
    die('ID de cuenta no proporcionado o no válido.');
}

if (isset($id_cuenta_real['id_cuenta'])) {
    $id_cuenta_value = $id_cuenta_real['id_cuenta'];
    $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'");
} else {
    die('Error al obtener el ID de cuenta real.');
}

// Construcción dinámica del comentario
$campos = [
    "Tipo procedimiento" => $tipo_procedimiento,
    "Proceso" => $proceso,
    "Fecha de ingreso" => $fecha_de_ingreso,
    "Juzgado de ingreso" => $juzgado_de_ingreso,
    "Expediente" => $expediente,
    "Lugar ingreso" => $lugar_ingreso,
    "Actor" => $actor,
    "Fecha audiencia" => $fecha_audiencia,
    "Hora de audiencia" => $hora_ja,
    "Lic a cargo" => $lic_cargo,
    "Abogado encargado" => $abogado_encargado,
    "Direccion escrito inicial" => $direccion_esc,
    "Suerte principal" => $val_pag,
    "Fecha vencimiento pagare" => $fecha_venc_pag,
    "Personas autorizadas" => $p_aut,
    "Interes moratorio" => $interes_moratorio,
    "Interes ordinario" => $interes_ordinario,
    "Fecha firma pagare" => $fecha_firma_pagare,
    "Fecha endoso pagare" => $fecha_endoso_pag,
    "Fecha endoso propietario" => $fecha_endoso_prop,
    "Beneficiario del endoso" => $beneficiario_endoso,
    "Tipo del endoso" => $tipo_endoso,
    "Fecha de próxima revisión" => $fecha_rev_p1,
    "Comentarios" => $comentarios_dem1
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty(trim($valor))) {
        $comentario_parts[] = "$etiqueta: $valor";
    }
}
$comentario = implode(", ", $comentario_parts);

$accion = 9;
$resultado = 46;

// Llamada al procedimiento almacenado para insertar datos en la tabla 
$insert = mysqli_query($conexion, "CALL Actualizar_Demanda_p('$id_cuenta', '$id_cuenta_value', '$tipo_procedimiento', '$proceso', '$fecha_de_ingreso', '$juzgado_de_ingreso', '$expediente'
, '$lugar_ingreso', '$u', '$DateAndTime', '$actor', '$fecha_audiencia', '$hora_ja', '$lic_cargo', '$abogado_encargado', '$direccion_esc', '$val_pag', '$fecha_venc_pag'
, '$p_aut', '$fecha_rev_p1', '$flag_one', '$interes_moratorio', '$interes_ordinario', '$fecha_endoso_pag', '$fecha_endoso_prop', '$beneficiario_endoso', '$comentarios_dem1'
, '$tipo_endoso', '$fecha_firma_pagare')");

$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // Insertar en la tabla GESTIONES si la acción existe
    $inserta = mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta_value','$accion','$resultado','$DateAndTime','$comentario')");

    $exp = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'"));

    if ($inserta) {
        echo '<script>alert("Se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '&buscar=Buscar"; </script>';
    } else {
        echo '<script>alert("Error al registrar Datos"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
    }
} else {
    $exp = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'"));
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
}

// Cerrar la conexión
mysqli_close($conexion);
