<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

// Obtener los valores del formulario
$fecha_inicial = isset($_POST['fecha_ini']) ? mysqli_real_escape_string($conexion, $_POST['fecha_ini']) : '';
$fecha_final = isset($_POST['fecha_fini']) ? mysqli_real_escape_string($conexion, $_POST['fecha_fini']) : '';
$monto_b = isset($_POST['monto_b']) ? mysqli_real_escape_string($conexion, $_POST['monto_b']) : 0;
$monto_a = isset($_POST['monto_a']) ? mysqli_real_escape_string($conexion, $_POST['monto_a']) : 0;
$monto_o = isset($_POST['monto_o']) ? mysqli_real_escape_string($conexion, $_POST['monto_o']) : 0;
$resultado_interes = isset($_POST['resultado_interes']) ? mysqli_real_escape_string($conexion, $_POST['resultado_interes']) : 0;
$resultado_tasa_o = isset($_POST['resultado_tasa_o']) ? mysqli_real_escape_string($conexion, $_POST['resultado_tasa_o']) : 0;
$total = isset($_POST['total']) ? mysqli_real_escape_string($conexion, $_POST['total']) : 0;
$consi = isset($_POST['consi']) ? mysqli_real_escape_string($conexion, $_POST['consi']) : 0;

// Obtener fecha y hora actuales
$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

// Obtener información del usuario logueado
$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u = $us['id_usuario'];

// Definir la acción y el comentario
$accion = 11; // Número de acción (puede ser un valor fijo o depender de algún criterio)
$resultado = 8; // Resultado (puede depender de la lógica que quieras)
$comentario_parts = [
    "Fecha inicial: '$fecha_inicial'",
    "Fecha final: '$fecha_final'",
    "Meses: '$consi'",
    "Suerte principal: '$monto_b'",
    "Porcentaje moratorio: '$monto_a%'",
    "Porcentaje ordinario: '$monto_o%'",
    "Total: '$total'"
];
$comentario = "Calculo intereses | " . implode(" | ", $comentario_parts);

// Verificar si la acción existe en la base de datos
$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // Insertar en la tabla GESTIONES si la acción existe
    $inserta = mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");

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
