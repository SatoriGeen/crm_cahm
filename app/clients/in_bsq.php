<?php 
require_once ("../../config/conexion.php");
session_start();

$usuario=$_SESSION['usuario'];


$id_cuenta=$_GET['id'];
$accion=7;
$resultado=$_POST['resultado'];

$institucion=$_POST['institucion'];
$curp=$_POST['curp'];
$nss=$_POST['nss'];
$fecha_alta=$_POST['fecha_alta'];
$fecha_baja=$_POST['fecha_baja'];
$salario_diario=$_POST['salario_diario'];
//validar el salario mensual
if(empty($salario_diario)){
    $salario_mensual=0;
}else{
    $salario_mensual=$salario_diario*30;
}
$beneficiario1=$_POST['beneficiario1'];
$beneficiario2=$_POST['beneficiario2'];
$beneficiario3=$_POST['beneficiario3'];
$beneficiario4=$_POST['beneficiario4'];
$beneficiario5=$_POST['beneficiario5'];
$compania=$_POST['compania'];
$calle=$_POST['calle'];
$num_ext=$_POST['num_ext'];
$num_int=$_POST['num_int'];
$colonia=$_POST['colonia'];
$cp=$_POST['cp'];
$municipio=$_POST['municipio'];
$estado=$_POST['estado'];
$horario1_fecha1=$_POST['horario1_fecha1'];
$horario1_fecha2=$_POST['horario1_fecha2'];
$horario1_dia1=$_POST['horario1_dia1'];
$horario1_dia2=$_POST['horario1_dia2'];
$horario2_fecha1=$_POST['horario2_fecha1'];
$horario2_dia1=$_POST['horario2_dia1'];
$horario2_dia2=$_POST['horario2_dia2'];
$horario3_fecha1=$_POST['horario3_fecha1'];
$horario3_dia1=$_POST['horario3_dia1'];
$horario3_dia2=$_POST['horario3_dia2'];

if(  empty($horario1_fecha1) && empty($horario1_fecha2) && empty($horario1_dia1) && empty($horario1_dia2)  && empty($horario2_fecha1) && empty($horario2_dia1)  && empty($horario2_dia2) && empty($horario3_fecha1) && empty($horario3_dia1) && empty($horario3_dia2)){
    $horario="";
}elseif( empty($horario2_fecha1) && empty($horario2_dia1)  && empty($horario2_dia2) && empty($horario3_fecha1) && empty($horario3_dia1) && empty($horario3_dia2)){
    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2;
}elseif(!empty($horario2_fecha1) && !empty($horario2_dia1)  && !empty($horario2_dia2) && empty($horario3_fecha1) && empty($horario3_dia1) && empty($horario3_dia2)){

    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2." ".
    $horario2_fecha1." ".$horario2_dia1." A ".$horario2_dia2;

}elseif(empty($horario2_fecha1) && empty($horario2_dia1)  && empty($horario2_dia2) && !empty($horario3_fecha1) && !empty($horario3_dia1) && !empty($horario3_dia2)){
    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2." ".
    $horario3_fecha1." ".$horario3_dia1." A ".$horario3_dia2;


}elseif(!empty($horario2_fecha1) && !empty($horario2_dia1)  && !empty($horario2_dia2) && !empty($horario3_fecha1) && !empty($horario3_dia1) && !empty($horario3_dia2)){

    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2." ".
$horario2_fecha1." ".$horario2_dia1." A ".$horario2_dia2." ".$horario3_fecha1." ".$horario3_dia1." A ".$horario3_dia2;

}

$telefono1=$_POST['telefono1'];
$telefono2=$_POST['telefono2'];
$telefono3=$_POST['telefono3'];
$telefono4=$_POST['telefono4'];
$telefono5=$_POST['telefono5'];
$telefono6=$_POST['telefono6'];
$telefono7=$_POST['telefono7'];
$telefono8=$_POST['telefono8'];
$telefono9=$_POST['telefono9'];
$telefono10=$_POST['telefono10'];

$extension=$_POST['extension'];
$correo=$_POST['correo'];
$comentario=$_POST['comentario'];
$comentario_compuesto = "Compañia: " . $compania . ", Institución: " . $institucion . ", CURP: " . $curp . ", NSS: " . $nss 
. ", Fecha de alta: " . $fecha_alta . ", Salario diario: " . $salario_diario . ", Salario mensual: " . $salario_mensual . ", Comentarios: " . $comentario;
$entidad=$_POST['entidad'];
$link=$_POST['link'];

$date = date('Y-m-d H:i:s');
$Object = new DateTime();  
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a"); 



try{

    $query=mysqli_query($conexion,"SELECT * FROM USUARIOS WHERE usuario='$usuario'");
    $us=mysqli_fetch_assoc($query);
    $u =  $us['id_usuario'];

 $insert=mysqli_query($conexion," CALL SP_BUSQUEDA('$u','$id_cuenta','$accion','$resultado','$institucion',
 '$curp','$nss',
 '$fecha_alta','$fecha_baja','$salario_diario','$salario_mensual','$beneficiario1','$beneficiario2',
 '$beneficiario3','$beneficiario4','$beneficiario5','$compania','$calle','$num_ext',
 '$num_int','$colonia','$cp','$municipio','$estado','$horario','$telefono1','$telefono2','$telefono3',
 '$telefono4',
 '$telefono5','$telefono6','$telefono7','$telefono8','$telefono9','$telefono10','$extension','$correo',
 '$DateAndTime','$comentario','$entidad','$link')");


 if($resultado != 20){
    $insert=mysqli_query($conexion,"CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");    
 }
 else{
    $insert=mysqli_query($conexion,"CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario_compuesto')");
 }


if($insert=true){

    $red=mysqli_query($conexion,"SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
    $exp=mysqli_fetch_assoc($red);

    echo '<script> alert("la busqueda se resgistro");
window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'&buscar=Buscar"; </script>';

}else{
    echo '<script> alert("la busqueda no se pudo registrar");
window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'"; </script>';

}



}catch(Exception  $e){

    echo $e;

}



?>