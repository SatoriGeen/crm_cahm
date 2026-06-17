<?php 
require_once("../../config/conexion.php");

if (isset($_POST['update'])) {
    $id = $_GET['id']; 
    $usuario=$_POST['usuario'];
    $nombre=$_POST['nombre'];
    $apellidop=$_POST['apellidop'];
    $apellidom=$_POST['apellidom'];
    $curp=$_POST['curp'];
    $rfc=$_POST['rfc'];
    $cuentab=$_POST['cuentab'];
    $salario=$_POST['salario'];
  


      $query = "CALL SP_UP_USUARIO('$id','$usuario','$nombre','$apellidop','$apellidom','$curp','$rfc','$cuentab','$salario')";
      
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

    
