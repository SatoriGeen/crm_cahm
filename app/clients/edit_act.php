<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario

$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$fecha_ps = isset($_POST['fecha_ps']) ? mysqli_real_escape_string($conexion, $_POST['fecha_ps']) : '';
$hora_pago_ps = isset($_POST['hora_pago_ps']) ? mysqli_real_escape_string($conexion, $_POST['hora_pago_ps']) : '';
$monto_ps = isset($_POST['monto_ps']) ? mysqli_real_escape_string($conexion, $_POST['monto_ps']) : '';
$folio_ps = isset($_POST['folio_ps']) ? mysqli_real_escape_string($conexion, $_POST['folio_ps']) : '';
$cuenta_pago_ps = isset($_POST['cuenta_pago_ps']) ? mysqli_real_escape_string($conexion, $_POST['cuenta_pago_ps']) : '';
$tipo_pago = isset($_POST['tipo_pago']) ? mysqli_real_escape_string($conexion, $_POST['tipo_pago']) : '';
$usuario=$_SESSION['usuario'];

// para obtener datos antiguos

$fecha = mysqli_query($conexion,"SELECT fecha_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id_cuenta'");
$fecha_us=mysqli_fetch_assoc($fecha);

$fecha_ed =  $fecha_us['fecha_ps'];


$monto = mysqli_query($conexion,"SELECT monto_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id_cuenta'");
$monto_us=mysqli_fetch_assoc($monto);

$monto_ed =  $monto_us['monto_ps'];


$folio = mysqli_query($conexion,"SELECT folio_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id_cuenta'");
$folio_us=mysqli_fetch_assoc($folio);

$folio_ed =  $folio_us['folio_ps'];


$tp = mysqli_query($conexion,"SELECT tipo_pago FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id_cuenta'");
$tp_ed=mysqli_fetch_assoc($tp);

$tipa =  $tp_ed['tipo_pago'];


$cue = mysqli_query($conexion,"SELECT cuenta_pago_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id_cuenta'");
$cue_ed=mysqli_fetch_assoc($cue);

$cuentapa =  $cue_ed['cuenta_pago_ps'];

// gestion

$accion = 11;
$resultado = 45;
$monto_ed_formato = '$' . number_format($monto_ed, 2, '.', ',');
$monto_ps_formato = '$' . number_format($monto_ps, 2, '.', ',');
$comentario = "Se modifica pago | [DATOS ANTERIORES] fecha: " . $fecha_ed . ", cantidad: " . $monto_ed_formato . ", folio: " . $folio_ed . ", tipo pago: " . $tipa
. ", tipo cuenta: " . $cuentapa . " | ------> | [DATOS ACTUALES] fecha: " . $fecha_ps . ", cantidad: " . $monto_ps_formato . ", folio: " . $folio_ps
. ", tipo pago: " . $tipo_pago . ", tipo cuenta: " . $cuenta_pago_ps;
$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query=mysqli_query($conexion,"SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us=mysqli_fetch_assoc($query);

$u =  $us['id_usuario'];


// procedimiento para sacar 

$prueba = mysqli_query($conexion, "SELECT id_cuenta FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id_cuenta'");
    $id_cuenta_real = mysqli_fetch_assoc($prueba);

    // Verificar si $id_cuenta es un valor válido antes de ejecutar la consulta
    if ($id_cuenta === '') {
        die('ID de cuenta no proporcionado o no válido.');
    }

    if(isset($id_cuenta_real['id_cuenta'])) {
        $id_cuenta_value = $id_cuenta_real['id_cuenta'];
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'");
    } else {
        die('Error al obtener el ID de cuenta real.');
    }

// Llamada al procedimiento almacenado para insertar datos en la tabla 

$insert = mysqli_query($conexion, "CALL SP_EDITPAG('$id_cuenta', '$fecha_ps', '$monto_ps', '$folio_ps', '$cuenta_pago_ps', '$tipo_pago')");

// Verificar si la acción existe en la tabla ACCIONES antes de realizar la inserción en GESTIONES
$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // Insertar en la tabla GESTIONES si la acción existe
    $inserta = mysqli_query($conexion,"CALL SP_GESTION('$u','$id_cuenta_value','$accion','$resultado','$DateAndTime','$comentario')");

    if ($inserta) {

        $exp = mysqli_fetch_assoc($red);

        // Redirección después de una inserción exitosa
        echo '<script>alert("El pago se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '&buscar=Buscar"; </script>';
    } else {
        // Mensaje de error en caso de fallo en la inserción en GESTIONES
        echo '<script>alert("Error al registrar la gestión"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
    }
} else {
    // Mensaje de error si la acción no existe en la tabla ACCIONES
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
}

// Cerrar la conexión después de realizar todas las operaciones necesarias
mysqli_close($conexion);

?>
