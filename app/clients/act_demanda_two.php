<?php
require_once("../../config/conexion.php");

session_start();

// validar y verificar las variables del usuario (input)
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

$previene = isset($_POST['PREVIENE']) ? mysqli_real_escape_string($conexion, $_POST['PREVIENE']) : '';
$causa = isset($_POST['CAUSA']) ? mysqli_real_escape_string($conexion, $_POST['CAUSA']) : '';
$exhorto = isset($_POST['EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['EXHORTO']) : '';
$lugar = isset($_POST['LUGAR']) ? mysqli_real_escape_string($conexion, $_POST['LUGAR']) : '';
$juzgado = isset($_POST['JUZGADO']) ? mysqli_real_escape_string($conexion, $_POST['JUZGADO']) : '';
$exp_exhorto = isset($_POST['EXPEDIENTE_EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['EXPEDIENTE_EXHORTO']) : '';
$fecha_in_exhorto = isset($_POST['FECHA_IN_EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_IN_EXHORTO']) : '';
$fecha_resp_causa = isset($_POST['FECHA_RESPUESTA_CAUSA']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_RESPUESTA_CAUSA']) : '';
$comentario_dem = isset($_POST['COMENTARIO_DEM']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIO_DEM']) : '';
$fecha_rev_p2 = isset($_POST['FECHA_PROX_REVISION_P2']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_P2']) : '';
$ced = isset($_POST['FECHA_CEDULA']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_CEDULA']) : '';
$flag_two = "En proceso";
$fin_exhorto = isset($_POST['FIN_EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['FIN_EXHORTO']) : '';

$fecha_cita_folio = isset($_POST['FECHA_CITA_FOLIO']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_CITA_FOLIO']) : '';
$folio_cita = isset($_POST['FOLIO_CITA']) ? mysqli_real_escape_string($conexion, $_POST['FOLIO_CITA']) : '';
$comentarios_dem2 = isset($_POST['COMENTARIOS_DEM2']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM2']) : '';

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u =  $us['id_usuario'];

// procedimiento para sacar 
$prueba = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P2 WHERE ID_DEMANDA='$id_cuenta'");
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
    "Previene" => $previene,
    "Causa" => $causa,
    "Fecha respuesta" => $fecha_resp_causa,
    "Comentario acerca de la demanda" => $comentario_dem,
    "Exhorto" => $exhorto,
    "Expediente exhorto" => $exp_exhorto,
    "Fecha cédula" => $ced,
    "Fecha cita folio" => $fecha_cita_folio,
    "Folio cita" => $folio_cita,
    "Lugar" => $lugar,
    "Juzgado" => $juzgado,
    "Fecha de próxima revisión" => $fecha_rev_p2,
    "Comentarios" => $comentarios_dem2
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty(trim($valor))) {
        $comentario_parts[] = "$etiqueta: $valor";
    }
}
$comentario = implode(", ", $comentario_parts);

$accion = 9;
$resultado = 47;

// llamada al procedimiento para la inserción de datos
$insert = mysqli_query($conexion, "CALL Actualizar_Demanda_p2('$id_cuenta', '$id_cuenta_value', '$previene', '$causa', '$exhorto', '$lugar', '$juzgado', '$exp_exhorto', 
'$fecha_in_exhorto', '$fecha_resp_causa', '$comentario_dem', '$u', '$DateAndTime', '$fecha_rev_p2', '$ced', '$flag_two', '$fecha_cita_folio', '$folio_cita'
, '$comentarios_dem2', '$fin_exhorto')");

$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // inserción en gestión
    $inserta = mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta_value','$accion','$resultado','$DateAndTime','$comentario')");

    $exp = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'"));

    if ($inserta) {
        echo '<script>alert("Se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '&buscar=Buscar"; </script>';
    } else {
        echo '<script>alert("Error al registrar"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
    }
} else {
    $exp = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'"));
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
}

mysqli_close($conexion);
