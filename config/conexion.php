<?php
require_once "config.php";


        $conexion = new mysqli (DB_HOST,DB_USER,DB_PASSWORD,DB_NAME);
        $conexion->set_charset(DB_CHARSET);
        if(mysqli_connect_errno()){
            echo "Error en la conexión:".mysqli_connect_errno();
        }else{
            
            
        }
