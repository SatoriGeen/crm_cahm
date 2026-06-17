<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario UPDATE `CATALOGO_JUZGADOS` SET `num_juzgado` = 7, `num_piso` = 7 WHERE `id_juzgado` = 27;
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$fecha_ps = isset($_POST['fecha_ps']) ? mysqli_real_escape_string($conexion, $_POST['fecha_ps']) : '';
$hora_pago_ps = isset($_POST['hora_pago_ps']) ? mysqli_real_escape_string($conexion, $_POST['hora_pago_ps']) : '';
$monto_ps = isset($_POST['monto_ps']) ? mysqli_real_escape_string($conexion, $_POST['monto_ps']) : '';
$folio_ps = isset($_POST['folio_ps']) ? mysqli_real_escape_string($conexion, $_POST['folio_ps']) : '';
$cuenta_pago_ps = isset($_POST['cuenta_pago_ps']) ? mysqli_real_escape_string($conexion, $_POST['cuenta_pago_ps']) : '';
$tipo_pago = isset($_POST['tipo_pago']) ? mysqli_real_escape_string($conexion, $_POST['tipo_pago']) : '';
$usuario = $_SESSION['usuario'];

$monto_pendiente_ps = isset($_POST['monto_pendiente_ps']) ? mysqli_real_escape_string($conexion, $_POST['monto_pendiente_ps']) : '';
$fecha_pendiente_ps = isset($_POST['fecha_pendiente_ps']) ? mysqli_real_escape_string($conexion, $_POST['fecha_pendiente_ps']) : '';

$accion = 11;
$resultado = 42;
$monto_ps_formato = '$' . number_format($monto_ps, 2, '.', ',');
$monto_pendiente_ps_formato = '$' . number_format($monto_pendiente_ps, 2, '.', ',');
$comentario = "Se registra pago, fecha: " . $fecha_ps  . ", por la cantidad de: " . $monto_ps_formato .
    "<br>Siguiente pago, fecha: " . $fecha_pendiente_ps  . ", por la cantidad de: " . $monto_pendiente_ps_formato . ", En cuenta: " . $cuenta_pago_ps;

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s"); // Formato estándar para DB PDATE `CATALOGO_JUZGADOS` SET `num_juzgado` = 3, `num_piso` = 6 WHERE `id_juzgado` = 32;


$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u =  $us['id_usuario'];

// 1. Llamada al procedimiento almacenado para inse UPDATE `CATALOGO_JUZGADOS` SET `num_juzgado` = 2, `num_piso` = 6 WHERE `id_juzgado` = 26;
$insert = mysqli_query($conexion, "CALL SP_PAGOSEG('$id_cuenta', '$fecha_ps', '$hora_pago_ps', '$monto_ps', '$folio_ps', '$cuenta_pago_ps', '$tipo_pago', '$u', '$monto_pendiente_ps', '$fecha_pendiente_ps')");

// Verificar si la acción existe
$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // 2. Insertar en la tabla GESTIONES UPDATE `CATALOGO_JUZGADOS` SET `num_juzgado` = 1, `num_piso` = 6 WHERE `id_juzgado` = 24;
    $inserta = mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");

    if ($inserta) {
        // Obtenemos alter table CATALOGO_JUZGADOS add column num_juzgado int;
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
        $exp = mysqli_fetch_assoc($red);
        $expediente_numero = $exp['expediente_cu'];

        // --- INICIO DE LÓGICA PARA AGREGAR TAREA AUTOMÁTICA alter table CATALOGO_JUZGADOSadd column num_piso int; alter table TAREASadd column secretaria varchar(255);---
        if (!empty($fecha_pendiente_ps)) {
            $usuario_asignado = 'HEMJ870304';
            $descripcion_tarea = "SEGUIMIENTO DE PAGO PENDIENTE: " . $monto_pendiente_ps_formato;
            $estatus_tarea = 'PENDIENTE';
            $tipo_tarea = 'Seguimiento de Pago';


            $sql_tarea = "INSERT INTO TAREAS (
                id_cuenta, 
                expediente_cu, 
                descripcion_tarea, 
                estatus_tarea, 
                tipo_tarea, 
                fecha_tarea, 
                usuario_asignado_a_tarea, 
                fecha_inp_usuario,
                usuario_ingreso
            ) VALUES (
                '$id_cuenta', 
                '$expediente_numero', 
                '$descripcion_tarea', 
                '$estatus_tarea', 
                '$tipo_tarea', 
                '$fecha_pendiente_ps', 
                '$usuario_asignado', 
                '$DateAndTime',
                '$usuario'
            )";

            mysqli_query($conexion, $sql_tarea);
        }
        // --- FIN DE LÓGICA DE TAREA ---

        // Redirección exitosa respetando tus parámetros
        echo '<script>alert("El pago se registró correctamente y se asignó tarea de seguimiento"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_numero . '&buscar=Buscar"; </script>';
    } else {
        echo '<script>alert("Error al registrar la gestión"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_numero . '"; </script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' . $id_cuenta . '"; </script>';
}

mysqli_close($conexion);
