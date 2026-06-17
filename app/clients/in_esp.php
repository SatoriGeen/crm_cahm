<?php
require_once ("../../config/conexion.php");
session_start();
$id=$_GET['id'];
$fecha_inicio=$_POST['fecha_inicio'];
$contacto=$_POST['contacto'];
$estrategia=$_POST['estrategia'];
$correo=$_POST['correo'];
$tel1=$_POST['telefono1'];
$tel2=$_POST['telefono2'];
$tel3=$_POST['telefono3'];
$tel4=$_POST['telefono4'];
$tel5=$_POST['telefono5'];



$query="UPDATE BUSQUEDAS SET fecha_especial='$fecha_inicio',contacto='$contacto',estrategia='$estrategia',correo_bsq='$correo',
telefono1_bsq='$tel1',telefono2_bsq='$tel2',telefono3_bsq='$tel3',telefono4_bsq='$tel4',telefono5_bsq='$tel5' WHERE id_busqueda='$id'";
$update=mysqli_query($conexion,$query);

if($update==true){

    $red=mysqli_query($conexion,"SELECT expediente_cu FROM vistabusquedas WHERE id_busqueda='$id'");
    $exp=mysqli_fetch_assoc($red);

    echo '<script> alert("la cuenta se agrego a especial");
window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'&buscar=Buscar"; </script>';

}else{
    echo '<script> alert("la cuenta no se puedo agregar a especial");
window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'"; </script>';

}



?>