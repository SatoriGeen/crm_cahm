<?php 
require_once ("../../config/conexion.php");

if(isset($_GET['id'])){
    
  $id = $_GET['id'];
  $id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';

  $prueba = mysqli_query($conexion, "SELECT id_cuenta FROM GESTIONES WHERE id_gestion='$id_cuenta'");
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

  $delete = mysqli_query($conexion,"CALL SP_ELIMINAR_GESTION('$id')");
  if($delete==true){
    $expediente = '';
    if($red && mysqli_num_rows($red) > 0) {
      $exp = mysqli_fetch_assoc($red);
      $expediente = $exp['expediente_cu'];
    }
    if ($expediente !== '') {
      echo '<script>alert("La gestión se eliminó correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente . '&buscar=Buscar"; </script>';
    } else {
        echo '<script>alert("Error al obtener el expediente"); </script>';
    }
  } else {

    echo '<script>alert("Error al eliminar la gestión"); window.location="../../views/clients/datos_personales.php"; </script>';
  }

  }else{

  echo '<script> alert("no existe el id");
  window.location="../../views/clients/datos_personales.php"; </script>';
  }
?>