<?php 
require_once("../../config/conexion.php");

if (isset($_POST['update'])) {
    $id = $_GET['id']; 
    $rol=$_POST['rol'];
    
  
      $query = "CALL SP_UP_ROL('$id','$rol')";
      
      $val=mysqli_query($conexion, $query);
      if($val==true){
        echo '<script> alert("Datos Actualiazados");
        window.location = "../../views/users/rol.php";</script>';
    
      }else{
        echo '
      <script>  
          alert("ocurrio un error");
          window.location = "../../views/users/rol.php";
      </script>';
      }
      
    
    
                      
    }

    