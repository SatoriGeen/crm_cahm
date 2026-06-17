<?php
require_once("../../config/conexion.php");

// se obtiene usuario actual
$porcentaje = isset($_POST['porcino']) ? mysqli_real_escape_string($conexion, $_POST['porcino']) : '';
$monto_final = isset($_POST['monto_final']) ? mysqli_real_escape_string($conexion, $_POST['monto_final']) : '';

session_start();
$usuario = $_SESSION['usuario'];

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';

    $prueba = mysqli_query($conexion, "SELECT id_cuenta FROM HISTORICOS_PAGOS WHERE id_hispago='$id_cuenta'");
    $id_cuenta_real = mysqli_fetch_assoc($prueba);

    // Verificar si $id_cuenta es un valor válido antes de ejecutar la consulta
    if ($id_cuenta === '') {
        die('ID de cuenta no proporcionado o no válido.');
    }

    if (isset($id_cuenta_real['id_cuenta'])) {
        $id_cuenta_value = $id_cuenta_real['id_cuenta'];
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'");
    } else {
        die('Error al obtener el ID de cuenta real.');
    }

    $accion = 11;
    $resultado = 43;
    $date = date('Y-m-d H:i:s');
    $Object = new DateTime();
    $Object->setTimezone(new DateTimeZone('America/Mexico_City'));
    $DateAndTime = $Object->format("Y-m-d H:i:s a");

    $query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
    $us = mysqli_fetch_assoc($query);

    $u =  $us['id_usuario'];

    $estatus_pag = 1;

    $actualizar = mysqli_query($conexion, "CALL INSERTAR_ESTATUS_PAGO('$id_cuenta', '$id_cuenta_value', '$DateAndTime', '$estatus_pag', '$monto_final', '$porcentaje')");


    if ($actualizar) {
        $expediente = '';
        if ($red && mysqli_num_rows($red) > 0) {
            $exp = mysqli_fetch_assoc($red);
            $expediente = $exp['expediente_cu'];
        }

        if ($expediente !== '') {
            echo '<script>alert("Registrado correctamente"); window.location="../../views/historicos/dat_pag.php?usuario=' . '&buscar=Buscar"; </script>';
        } else {
            echo '<script>alert("Error"); </script>';
        }
    } else {
        // Mensaje de error en caso de fallo en la inserción en GESTIONES
        echo '<script>alert("Error al registrar la gestión"); window.location="../../views/clients/datos_personales.php"; </script>';
    }
} else {
    // Mensaje de error si la acción no existe en la tabla ACCIONES
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php"; </script>';
}
