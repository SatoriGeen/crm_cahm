<?php 
require_once("../../config/conexion.php");

if (isset($_POST['up'])) {
    $id = $_GET['id']; 
    $pass=$_POST['password'];
    $cost=['cost'=>10,];
$hash=password_hash($pass,PASSWORD_DEFAULT,$cost);
  


      $query = "UPDATE USUARIOS  SET password_u='$hash'  WHERE id_usuario='$id'";
      
      $val=mysqli_query($conexion, $query);
      if($val==true){
        echo '<script> alert("Datos Actualiazados");
        window.location = "../../views/users/users.php";</script>';
    
      }else{
        echo '
      <script>  
          alert("ocurrio un error");
          window.location = "../../views/users/users.php";
      </script>';
      }
      
    
    
                      
    }
