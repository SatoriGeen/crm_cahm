<?php
require_once("../../config/conexion.php");

//metodos para insertar roles a la db
if(isset($_POST['insert'])){
    $name=$_POST['rol'];

    $query=("CALL SP_IN_ROL('$name')");
    $val=mysqli_query($conexion, $query);
    if($val==true){
      
      echo '<script> alert("Datos guardados");
      window.location = "../../views/users/rol.php";</script>';
       
  
    }else{

      echo '<script> alert("Ocurrio un error");
      window.location = "../../views/users/rol.php";</script>';
       
    
  
    }

}