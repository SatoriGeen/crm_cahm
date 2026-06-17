<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario 

$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario=$_SESSION['usuario'];

$causa_desistimiento = isset($_POST['CAUSA_DES']) ? mysqli_real_escape_string($conexion, $_POST['CAUSA_DES']) : '';

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query=mysqli_query($conexion,"SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us=mysqli_fetch_assoc($query);

$u =  $us['id_usuario'];

$queryUpOne=mysqli_query($conexion,"UPDATE DEMANDAS_P SET FLAG_ONE = 'Desistido' WHERE id_cuenta='$id_cuenta'");
$queryUpTwo=mysqli_query($conexion,"UPDATE DEMANDAS_P2 SET FLAG_TWO = 'Desistido' WHERE id_cuenta='$id_cuenta'");
$queryUpThree=mysqli_query($conexion,"UPDATE DEMANDAS_P3 SET FLAG_THREE = 'Desistido' WHERE id_cuenta='$id_cuenta'");
$queryUpFour=mysqli_query($conexion,"UPDATE DEMANDAS_P4 SET FLAG_FOUR = 'Desistido' WHERE id_cuenta='$id_cuenta'");
$queryUpFive=mysqli_query($conexion,"UPDATE DEMANDAS_PACT SET FLAG_ACT = 'Desistido' WHERE id_cuenta='$id_cuenta'");

$accion = 9;
$resultado = 50;

$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // Insertar en la tabla GESTIONES si la acción existe
    $comentario_parts = [
        "Causa: '$causa_desistimiento'"
    ];
    $comentario = "Desistimiento | " . implode(" | ", $comentario_parts);
    $inserta = mysqli_query($conexion,"CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");

    if ($inserta) {
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
        $exp = mysqli_fetch_assoc($red);

        // Redirección después de una inserción exitosa
        echo '<script>alert("Se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '&buscar=Buscar"; </script>';
    } else {
        // Mensaje de error en caso de fallo en la inserción en GESTIONES
        echo '<script>alert("Error al registrar"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
    }
} else {
    // Mensaje de error si la acción no existe en la tabla ACCIONES
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' . $exp['expediente_cu'] . '"; </script>';
}

// Cerrar la conexión después de realizar todas las operaciones necesarias
mysqli_close($conexion);

?>