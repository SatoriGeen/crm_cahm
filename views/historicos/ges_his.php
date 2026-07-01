<?php
require_once("../../config/conexion.php");
//header('Content-Type: text/csv; charset=utf-8');


session_start();
if(!isset($_SESSION['rol'])){
  echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
}else if($_SESSION['estado']!=1){
  echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
}

?>

<?php

include ("../inc/links.php");
include ("../inc/navbar.php");

?>

<script>
  document.addEventListener("DOMContentLoaded",()=>{
    const milisegundos=5*10000;
    setInterval(()=>{
        fetch("../refresh.php");
    },milisegundos);

});
</script>

<br>

<section class="container p-5 ">
  <h1>Filtrado para descarga de gestiones</h1>

<?php
    $queryCodigos=mysqli_query($conexion,"SELECT  * FROM RESULTADOS");
    $queryUsuarios=mysqli_query($conexion,"SELECT * FROM USUARIOS");
?>

 <form class="form form-control" action="../../app/clients/excel_ges.php" method="post">


<label for="">Usuario</label>
 <select name="usuario" id="">
  <option value=""> Selecciona </option>
  <?php while($usuario=mysqli_fetch_array($queryUsuarios)){ ?>
    <option value=<?=   $usuario[2];  ?>> <?=   $usuario[2];  ?> </option>
    <?php  } ?>
 </select>

 <label for="">Codigo de resultado</label>
  <select name="codigo" id="">
    <option value="">Selecciona</option>
    <?php  while($codigo=mysqli_fetch_array($queryCodigos)){ ?>
    <option value=<?= $codigo[2]; ?>><?= $codigo[2]; ?></option>
    <?php } ?>
  </select>

  <input type="submit" class="btn  btn-success" value="descargar">
 </form>






</section>


<?php
include ("../inc/scripts.php")
?>