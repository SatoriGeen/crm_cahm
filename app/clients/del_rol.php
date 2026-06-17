<?php
require_once("../../config/conexion.php");

if(isset($_GET['id'])){
    $id=$_GET['id'];

        $delete = mysqli_query($conexion,"CALL SP_DEL_ROL('$id')");
        if($delete==true){
            echo '<script> alert("se borro con exito");
            window.location = "../../views/users/rol.php";</script>';
        }else{
            echo '<script> alert("ocurrio un error");
            window.location = "../../views/users/rol.php";</script>';
        }
  }else{

    echo '<script> alert("el dato no existe");
    window.location = "../../views/users/rol.php";</script>';
  }
?>