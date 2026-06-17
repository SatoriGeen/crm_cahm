<?php 
require_once ("../../config/conexion.php");
session_start();
$id_cuenta=$_GET['id'];
$usuario=$_SESSION['usuario'];
$accion=$_POST['accion'];
$resultado=$_POST['resultado'];
$comentario=$_POST['comentario'];
$date = date('Y-m-d H:i:s');
$Object = new DateTime();  
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a"); 

$query=mysqli_query($conexion,"SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us=mysqli_fetch_assoc($query);

$u =  $us['id_usuario'];

$insert=mysqli_query($conexion,"CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");

// formulario para guardar registro de pago en gestion

if($insert=true){

    $red=mysqli_query($conexion,"SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
    $exp=mysqli_fetch_assoc($red);

    echo '<script> alert("la gestion se resgistro");
window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'&buscar=Buscar"; </script>';

}else{
    echo '<script> alert("la gestion no se pudo registrar");
window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'"; </script>';

}

?>