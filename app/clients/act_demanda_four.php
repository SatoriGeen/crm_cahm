<?php
require_once("../../config/conexion.php");

session_start();

// Validar y sanear las entradas del usuario
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

$contesta        = isset($_POST['CONTESTA_EN_8_DIAS']) ? mysqli_real_escape_string($conexion, $_POST['CONTESTA_EN_8_DIAS']) : '';
$accionDemanda   = isset($_POST['ACCION']) ? mysqli_real_escape_string($conexion, $_POST['ACCION']) : '';
$fecha_publi     = isset($_POST['FECHA_PUBLICACION']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PUBLICACION']) : '';
$fecha_prom      = isset($_POST['FECHA_PROM_REB']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROM_REB']) : '';
$causaa          = isset($_POST['CAUSA']) ? mysqli_real_escape_string($conexion, $_POST['CAUSA']) : '';
$fecha_rev_p4    = isset($_POST['FECHA_PROX_REVISION_P4']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_P4']) : '';
$flag_four       = "En proceso";
$comentarios_dem4 = isset($_POST['COMENTARIOS_DEM4']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM4']) : '';

// Fecha y hora actual
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

// Obtener ID de usuario
$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u = $us['id_usuario'];

// Obtener id_cuenta real
$prueba = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P4 WHERE ID_DEMANDA='$id_cuenta'");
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

// Acción y resultado
$accion = 9;
$resultado = 51;

// Construcción dinámica del comentario
$campos = [
    "Contestó en 8 días" => $contesta,
    "Acción" => $accionDemanda,
    "Fecha de publicación" => $fecha_publi,
    "Fecha promoción por rebeldía" => $fecha_prom,
    "Causa" => $causaa,
    "Fecha de próxima revisión" => $fecha_rev_p4,
    "Comentarios" => $comentarios_dem4
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty(trim($valor))) {
        $comentario_parts[] = "$etiqueta: $valor";
    }
}
$comentario = implode(", ", $comentario_parts);

// Insertar en DEMANDAS_P4
$insert = mysqli_query($conexion, "CALL Actualizar_Demanda_p4(
    '$id_cuenta',
    '$id_cuenta_value',
    '$contesta',
    '$accionDemanda',
    '$fecha_publi',
    '$u',
    '$DateAndTime',
    '$fecha_rev_p4',
    '$fecha_prom',
    '$causaa',
    '$flag_four',
    '$comentarios_dem4'
)");

// Verificar si la acción existe
$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");
$exists = mysqli_num_rows($check_action_query);

if ($exists) {
    // Insertar en GESTIONES si la acción existe
    $inserta = mysqli_query($conexion, "CALL SP_GESTION(
        '$u',
        '$id_cuenta_value',
        '$accion',
        '$resultado',
        '$DateAndTime',
        '$comentario'
    )");

    if ($inserta) {
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'");
        $exp = mysqli_fetch_assoc($red);
        echo '<script>alert("Se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' .
            $exp['expediente_cu'] . '&buscar=Buscar"; </script>';
    } else {
        $exp = mysqli_fetch_assoc($red);
        echo '<script>alert("Error al registrar"); window.location="../../views/clients/datos_personales.php?expediente=' .
            $exp['expediente_cu'] . '"; </script>';
    }
} else {
    $exp = mysqli_fetch_assoc($red);
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' .
        $exp['expediente_cu'] . '"; </script>';
}

mysqli_close($conexion);
