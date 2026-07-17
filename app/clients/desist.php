<?php
require_once("../../config/conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET['id'])) {
    $id_cuenta = intval($_GET['id']);

    // Actualizar las banderas en todas las tablas
    $queryUpOne = mysqli_query($conexion, "UPDATE DEMANDAS_P SET FLAG_ONE = 'Desistido' WHERE id_cuenta='$id_cuenta'");
    $queryUpTwo = mysqli_query($conexion, "UPDATE DEMANDAS_P2 SET FLAG_TWO = 'Desistido' WHERE id_cuenta='$id_cuenta'");
    $queryUpThree = mysqli_query($conexion, "UPDATE DEMANDAS_P3 SET FLAG_THREE = 'Desistido' WHERE id_cuenta='$id_cuenta'");
    $queryUpFour = mysqli_query($conexion, "UPDATE DEMANDAS_P4 SET FLAG_FOUR = 'Desistido' WHERE id_cuenta='$id_cuenta'");
    $queryUpFive = mysqli_query($conexion, "UPDATE DEMANDAS_PACT SET FLAG_ACT = 'Desistido' WHERE id_cuenta='$id_cuenta'");

    if ($queryUpOne) {
        // Obtener expediente para redirigir
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
        if ($red && mysqli_num_rows($red) > 0) {
            $exp = mysqli_fetch_assoc($red);
            $expediente_redirect = $exp['expediente_cu'] ?? '';
        } else {
            $expediente_redirect = '';
        }

        echo '<script>alert("Cuenta desistida correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_redirect . '&buscar=Buscar";</script>';
        exit();
    } else {
        echo '<script>alert("Error al actualizar la cuenta a desistido."); window.history.back();</script>';
    }
} else {
    echo '<script>alert("Solicitud no válida."); window.history.back();</script>';
}

// Cerrar la conexión
mysqli_close($conexion);
?>