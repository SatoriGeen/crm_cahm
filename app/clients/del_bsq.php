<?php 
require_once ("../../config/conexion.php");

if(isset($_GET['id'])){
    $id=$_GET['id'];

        $delete = mysqli_query($conexion,"CALL SP_DEL_BSQ('$id')");
        if($delete==true){
            echo '<script> alert("datos borrados con exito");
window.location="../../views/historicos/bsq_his.php"; </script>';
        }else{
            echo '<script> alert("ocurrio un error");
            window.location="../../views/historicos/bsq_his.php"; </script>';
        }
  }else{

    echo '<script> alert("no existe el id");
    window.location="../../views/historicos/bsq_his.php"; </script>';
  }
?>