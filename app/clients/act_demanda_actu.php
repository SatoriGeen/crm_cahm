<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

$nombre_actu = isset($_POST['NOMBRE_ACTUARIO']) ? mysqli_real_escape_string($conexion, $_POST['NOMBRE_ACTUARIO']) : '';
$tel_actu = isset($_POST['TELEFONO_ACTUARIO']) ? mysqli_real_escape_string($conexion, $_POST['TELEFONO_ACTUARIO']) : '';
$fecha_cita = isset($_POST['FECHA_CITA']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_CITA']) : '';
$hora_cita = isset($_POST['HORA']) ? mysqli_real_escape_string($conexion, $_POST['HORA']) : '';
$fecha_rev_pact = isset($_POST['FECHA_PROX_REVISION_PACT']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_PACT']) : '';
$fecha_resp_cita = isset($_POST['FECHA_RESPUESTA_CITA']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_RESPUESTA_CITA']) : '';
$flag_one = "En proceso";

$comentarios_demaact = isset($_POST['COMENTARIOS_DEMACT']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEMACT']) : '';

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u = $us['id_usuario'];

// Obtener id_cuenta real
$prueba = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_PACT WHERE ID_DEMANDA='$id_cuenta'");
$id_cuenta_real = mysqli_fetch_assoc($prueba);

if ($id_cuenta === '') {
    die('ID de cuenta no proporcionado o no válido.');
}

if (isset($id_cuenta_real['id_cuenta'])) {
    $id_cuenta_value = $id_cuenta_real['id_cuenta'];
    $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'");
} else {
    die('Error al obtener el ID de cuenta real.');
}

$accion = 9;
$resultado = 48;

// Construcción dinámica del comentario
$campos = [
    "Nombre actuario" => $nombre_actu,
    "Teléfono actuario" => $tel_actu,
    "Fecha de cita" => $fecha_cita,
    "Hora de cita" => $hora_cita,
    "Fecha de próxima revisión" => $fecha_rev_pact,
    "Fecha de respuesta de cita" => $fecha_resp_cita,
    "Comentarios" => $comentarios_demaact
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty(trim($valor))) {
        $comentario_parts[] = "$etiqueta: $valor";
    }
}
$comentario = implode(", ", $comentario_parts);

// Insertar actualización en DEMANDAS_PACT
$insert = mysqli_query($conexion, "CALL Actualizar_Demanda_pact(
    '$id_cuenta',
    $id_cuenta_value,
    '$nombre_actu',
    '$tel_actu',
    '$fecha_cita',
    '$hora_cita',
    '$u',
    '$DateAndTime',
    '$fecha_rev_pact',
    '$fecha_resp_cita',
    '$flag_one',
    '$comentarios_demaact'
)");

$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // Inserción en GESTIONES
    $inserta = mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta_value','$accion','$resultado','$DateAndTime','$comentario')");

    if ($inserta) {
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'");
        $exp = mysqli_fetch_assoc($red);
        echo '<script>alert("Se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '&buscar=Buscar"; </script>';
    } else {
        echo '<script>alert("Error al registrar"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
}

mysqli_close($conexion);
