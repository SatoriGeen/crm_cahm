<?php
require_once("../../config/conexion.php");

if(isset($_POST['insert'])){
 
$rol=$_POST['rol'];
$usuario=$_POST['usuario'];
$nombre=$_POST['nombre'];
$apellidop=$_POST['apellidop'];
$apellidom=$_POST['apellidom'];
$curp=$_POST['curp'];
$rfc=$_POST['rfc'];
$cuentab=$_POST['cuentab'];
$password=$_POST['password'];
$activo=1;
$salario=$_POST['salario'];
$cost=['cost'=>10,];
$hash=password_hash($password,PASSWORD_DEFAULT,$cost);

$date = date('Y-m-d H:i:s');
$Object = new DateTime();  
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");  


//validacion para  que no haya usuarios repetidos
$validacion= mysqli_query($conexion,"SELECT usuario FROM USUARIOS where 
usuario='$usuario'");

if(mysqli_num_rows($validacion)>0){
    echo '<script> alert("el usuario ya existe, ingrese uno diferente");
    window.location = "../../views/users/users.php";</script>';
}else{

$query=("CALL SP_IN_USUARIO('$rol','$usuario','$nombre','$apellidop','$apellidom','$curp','$rfc',
'$cuentab','$hash','$activo','$salario','$DateAndTime')");
    $val=mysqli_query($conexion, $query);
    if($val==true){
      
      echo '<script> alert("Datos guardados");
      window.location = "../../views/users/users.php";</script>';
       
  
    }else{

      echo '<script> alert("Ocurrio un error");
      window.location = "../../views/users/users.php";</script>';
       
    
  
    }

 }

}

