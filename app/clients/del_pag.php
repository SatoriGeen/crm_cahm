<?php 
require_once ("../../config/conexion.php");

session_start();
$usuario=$_SESSION['usuario'];

if(isset($_GET['id'])){

    // elimina pago

    $id = $_GET['id'];
    $id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';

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

    // comentario al eliminar pago

    $fecha = mysqli_query($conexion,"SELECT fecha_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id'");
    $fecha_us=mysqli_fetch_assoc($fecha);
    
    $fecha_ps =  $fecha_us['fecha_ps'];

    $monto = mysqli_query($conexion,"SELECT monto_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id'");
    $monto_us=mysqli_fetch_assoc($monto);
    
    $monto_ps =  $monto_us['monto_ps'];


    $folio = mysqli_query($conexion,"SELECT folio_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago='$id'");
    $folio_us=mysqli_fetch_assoc($folio);
    
    $folio_ps =  $folio_us['folio_ps'];

    $accion = 11;
    $resultado = 44;
    $monto_ps_formato = '$' . number_format($monto_ps, 2, '.', ',');
    $comentario = "Se elimina pago del dia: " . $fecha_ps  . ", por la cantidad de: " . $monto_ps_formato . ", Folio: " . $folio_ps;
    $date = date('Y-m-d H:i:s');
    $Object = new DateTime();
    $Object->setTimezone(new DateTimeZone('America/Mexico_City'));
    $DateAndTime = $Object->format("Y-m-d H:i:s a");
    
    $query=mysqli_query($conexion,"SELECT * FROM USUARIOS WHERE usuario='$usuario'");
    $us=mysqli_fetch_assoc($query);
    
    $u =  $us['id_usuario'];

    $inserta = mysqli_query($conexion,"CALL SP_GESTION('$u','$id_cuenta_value','$accion','$resultado','$DateAndTime','$comentario')");

    $actualizar = mysqli_query($conexion,"CALL SP_ELIMINAR_PAGO('$id')");
    // valida y retorno a datos personales "expediente"
        
        if ($actualizar) {
          $expediente = '';
          if ($red && mysqli_num_rows($red) > 0) {
              $exp = mysqli_fetch_assoc($red);
              $expediente = $exp['expediente_cu'];
          }
  
          if ($expediente !== '') {
              echo '<script>alert("El pago se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente . '&buscar=Buscar"; </script>';
          } else {
              echo '<script>alert("Error al obtener el expediente"); </script>';
          }
      } else {
          // Mensaje de error en caso de fallo en la inserción en GESTIONES
          echo '<script>alert("Error al registrar la gestión"); window.location="../../views/clients/datos_personales.php"; </script>';
      }

  }else{

    echo '<script> alert("no existe el id");
    window.location="../../views/clients/datos_personales.php"; </script>';
  }
?>