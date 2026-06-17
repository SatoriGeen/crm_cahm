<?php
require_once("../../config/conexion.php");

session_start();

// para insertar datos del formylario 1, tabla de acumulado - INICIO ---------------------------------------------------------------------------------------------------

// Validar y sanear las entradas del usuario
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : '';
$capital_insoluto_cre = isset($_POST['capital_insoluto_cre']) ? mysqli_real_escape_string($conexion, $_POST['capital_insoluto_cre']) : '';
$bucket_cre = isset($_POST['bucket_cre']) ? mysqli_real_escape_string($conexion, $_POST['bucket_cre']) : '';
$fecha_negociacion = isset($_POST['fecha_negociacion']) ? mysqli_real_escape_string($conexion, $_POST['fecha_negociacion']) : '';
$monto_negociado = isset($_POST['monto_negociado']) ? mysqli_real_escape_string($conexion, $_POST['monto_negociado']) : '';
$tipo_convenio = isset($_POST['tipo_convenio']) ? mysqli_real_escape_string($conexion, $_POST['tipo_convenio']) : '';
$frecuencia_pago = isset($_POST['frecuencia_pago']) ? mysqli_real_escape_string($conexion, $_POST['frecuencia_pago']) : '';
$plazo_pago = isset($_POST['plazo_pago']) ? mysqli_real_escape_string($conexion, $_POST['plazo_pago']) : '';
$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query=mysqli_query($conexion,"SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us=mysqli_fetch_assoc($query);

$u =  $us['id_usuario'];

$query=mysqli_query($conexion,"SELECT capital_insoluto_cre FROM CREDITOS WHERE id_cuenta='$id_cuenta'");
$us=mysqli_fetch_assoc($query);

$capInsol =  $us['capital_insoluto_cre'];


// Llamada al procedimiento almacenado para insertar datos en la tabla ACUMULADO
$insert = mysqli_query($conexion, "CALL SP_ACUMULADO('$id_cuenta', '$u', '$capInsol', '$bucket_cre', '$fecha_negociacion', '$monto_negociado', '$tipo_convenio', '$frecuencia_pago', '$plazo_pago','$DateAndTime')");

// Manejo de errores
if ($insert) {
    $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
    $exp = mysqli_fetch_assoc($red);

    // Redirección después de una inserción exitosa
    echo '<script>alert("La gestión se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '&buscar=Buscar"; </script>';
} else {
    // Mensaje de error en caso de falla
    echo '<script>alert("La gestión no se pudo registrar"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
}

// Cerrar la conexión después de realizar todas las operaciones necesarias
mysqli_close($conexion);

?>
