<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

$notificado = isset($_POST['NOTIFICADO']) ? mysqli_real_escape_string($conexion, $_POST['NOTIFICADO']) : '';
$causa = isset($_POST['CAUSA']) ? mysqli_real_escape_string($conexion, $_POST['CAUSA']) : '';
$carta_cont = isset($_POST['CARTA_CONTACTO']) ? mysqli_real_escape_string($conexion, $_POST['CARTA_CONTACTO']) : '';
$acuerdo_act = isset($_POST['ACUERDO_ACTUARIO']) ? mysqli_real_escape_string($conexion, $_POST['ACUERDO_ACTUARIO']) : '';
$tipo_conv = isset($_POST['TIPO_CONVENIO_P3']) ? mysqli_real_escape_string($conexion, $_POST['TIPO_CONVENIO_P3']) : '';
$fecha_rev_p3 = isset($_POST['FECHA_PROX_REVISION_P3']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_P3']) : '';
$flag_three = "En proceso";
$comentarios_dem3 = isset($_POST['COMENTARIOS_DEM3']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM3']) : '';

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u = $us['id_usuario'];

// Obtener ID cuenta real
$prueba = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P3 WHERE ID_DEMANDA='$id_cuenta'");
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

// Construir comentario dinámicamente
$comentarioParts = [];
if (!empty($notificado)) $comentarioParts[] = "Se notifica: " . $notificado;
if (!empty($causa)) $comentarioParts[] = "Causa: " . $causa;
if (!empty($carta_cont)) $comentarioParts[] = "Se deja carta: " . $carta_cont;
if (!empty($acuerdo_act)) $comentarioParts[] = "Se llega a un acuerdo con actuario: " . $acuerdo_act;
if (!empty($tipo_conv)) $comentarioParts[] = "Tipo convenio: " . $tipo_conv;
if (!empty($fecha_rev_p3)) $comentarioParts[] = "Fecha de próxima revisión: " . $fecha_rev_p3;
if (!empty($comentarios_dem3)) $comentarioParts[] = "Comentarios: " . $comentarios_dem3;

$comentario = implode(", ", $comentarioParts);

$accion = 9;
$resultado = 49;

// Guardar datos en DEMANDAS_P3
$insert = mysqli_query($conexion, "CALL Actualizar_Demanda_p3(
    '$id_cuenta', 
    '$id_cuenta_value', 
    '$notificado', 
    '$causa', 
    '$u', 
    '$DateAndTime', 
    '$carta_cont', 
    '$acuerdo_act', 
    '$fecha_rev_p3',
    '$tipo_conv', 
    '$flag_three', 
    '$comentarios_dem3'
)");

$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // Insertar en gestión si hay algo que registrar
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
