<?php
require_once("../../config/conexion.php");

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

  <!-- opciones -->
   
  <div class="d-flex flex-row">
<div class="btn-group" role="group" aria-label="Basic example">
    <a href="../../app/clients/excel_esp.php"><button type="button" class="btn btn-success">Descargar</button></a>
    </div>
    </div> <br>


    <div class="table-responsive">
    <table class=""  id="table">
        <thead>
            <tr class="">
        <th>ACCIONES</th>
        <th>USUARIO</th>
        <th>ID CUENTA</th>
        <th>EXPEDIENTE</th>
        <th>CORREO</th>
        <th>FECHA INICIO</th>
        <th>NOMBRE</th>
        <th>ESTRATEGIA</th>
        <th>CONTACTO</th>
        <th>DIRECCIÓN</th>
        <th>TEL 1</th>
        <th>TEL 2</th>
        <th>CEL</th>
        <th>COMPANIA</th>
        <th>DIRECCIÓN TRABAJO</th>
        <th>PUESTO</th>
        <th>HORARIO</th>
        <th>TEL 1 TRABAJO</th>
        <th>TEL 2 TRABAJO</th>
        <th>EXT</th>
        <th>FECHA</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $ges=mysqli_query($conexion,"SELECT * FROM  vistaespeciales ORDER BY fecha_es  DESC");
           while($esp=mysqli_fetch_assoc($ges)){
            ?>
            <tr>
                <td>
                  <!--
                <button class="btn btn-danger"  data-bs-toggle="modal"
                   data-bs-target="#eliminar<?php //echo $esp['id_especial'];?>">
                   <span class="material-symbols-outlined">
                  delete</span></button>  -->
                </td>
                <td><?php echo $esp['usuario']; ?></td>
                <td><?php echo $esp['id_cuenta']; ?></td>
                <td><?php echo $esp['expediente_cu']; ?></td>
                <td><?php echo $esp['correo_es']; ?></td>
                <td><?php echo $esp['fecha_inicio_es']; ?></td>
                <td><?php echo $esp['nombre_cu']; ?></td>
                <td><?php echo $esp['estrategia_es']; ?></td>
                <td><?php echo $esp['contacto_es']; ?></td>
                <td><?php echo $esp['direccion_es']; ?></td>
                <td><?php echo $esp['tel1_es']; ?></td>
                <td><?php echo $esp['tel2_es']; ?></td>
                <td><?php echo $esp['cel_es']; ?></td>
                <td><?php echo $esp['compania_es']; ?></td>
                <td><?php echo $esp['direct_trab_es']; ?></td>
                <td><?php echo $esp['puesto_es']; ?></td>
                <td><?php echo $esp['horario_es']; ?></td>
                <td><?php echo $esp['tel1_trab_es']; ?></td>
                <td><?php echo $esp['tel2_trab_es']; ?></td>
                <td><?php echo $esp['extrabajo_es']; ?></td>
                <td><?php echo $esp['fecha_es']; ?></td>
            </tr>

 <!-- modal de elimiar busqueda -->
           <!-- Modal -->
           <div class="modal" tabindex="-1" id="eliminar<?php echo $esp['id_especial'];?>">
     <div class="modal-dialog modal-dialog-scrollable">
     <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Desea eliminar esta gestion?</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
      </div>
      <div class="modal-body">
       si lo elimina no podra recuperar la información
       </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <a href="../../app/clients/del_ges.php?id=<?php echo $esp['id_especial']; ?>" class="link">
         <button type="button" class="btn btn-danger">Elimninar</button> </a>
         </div>
          </div>
            </div>
           </div>
<!-- fin  modal de elimiar busqueda -->

            <?php } ?>
        </tbody>
    </table>  
    </div>
    <script>
     var myTable = document.querySelector("table");
    var dataTable = new DataTable(myTable);
  </script>






</section>


<?php
include ("../inc/scripts.php")
?>