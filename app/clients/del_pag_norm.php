<?php
require_once("../../config/conexion.php");

session_start();
$usuario = $_SESSION['usuario'];
$id = $_GET['id'];

$prueba = mysqli_query($conexion, "SELECT expediente_cu FROM vistahispagos WHERE id_hispago='$id'");
$exp = mysqli_fetch_assoc($prueba);
$expediente = $exp['expediente_cu'];


if (isset($_GET['id'])) {

    $actualizar = mysqli_query($conexion, "CALL SP_ELIMINAR_PAGO_NORM('$id')");
    // valida y retorno a datos personales "expediente"

    if ($actualizar) {

        if ($expediente !== '') {
            echo '<script>alert("El pago se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente . '&buscar=Buscar"; </script>';
        } else {
            echo '<script>alert("Error al obtener el expediente"); </script>';
        }
    } else {
        // Mensaje de error en caso de fallo en la inserción en GESTIONES
        echo '<script>alert("Error al registrar la gestión"); window.location="../../views/clients/datos_personales.php"; </script>';
    }
} else {

    echo '<script> alert("no existe el id");
    window.location="../../views/clients/datos_personales.php"; </script>';
}
