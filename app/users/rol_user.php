<?php 
require_once("../../config/conexion.php");

if (isset($_POST['up'])) {
    $id = $_GET['id']; 
    $rol=$_POST['rol'];


  


      $query = "UPDATE USUARIOS  SET id_rol='$rol'  WHERE id_usuario='$id'";
      
      $val=mysqli_query($conexion, $query);
      if($val==true){
        echo '<script> alert("Datos Actualizados");
        window.location = "../../views/users/users.php";</script>';
    
      }else{
        echo '
      <script>  
          alert("ocurrio un error");
          window.location = "../../views/users/users.php";
      </script>';
      }
      
    
    
                      
    }
