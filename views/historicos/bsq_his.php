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
    <a href="../../app/clients/excel_bsq.php"><button type="button" class="btn btn-success">Descargar</button></a>
    </div>
    </div> <br>


    <div class="table-responsive">
    <table class=""  id="bsq-table">
        <thead>
            <tr class="">
                <th>ACCIONES</th>
                <th>USUARIO</th>
                <th>EXPEDIENTE</th>
                <th>ACCIÓN</th>
                <th>RESULTADO</th>
                <th>COMPAÑIA</th>
                <th>CALLE</th>
                <th>NÚMERO EXTERIOR</th>
                <th>NÚMERO INTERIOR</th>
                <th>COLONIA</th>
                <th>CP</th>
                <th>MUNICIPIO</th>
                <th>ESTADO</th>
                <th>HORARIO</th>
                <th>TELEFONO</th>
                <th>EXTENCIÓN</th>
                <th>CORREO</th>
                <th>FECHA</th>
                <th>COMENTARIO</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $bs=mysqli_query($conexion,"SELECT * FROM vistabusquedas ORDER BY fecha_bu  DESC");
            while($busqueda=mysqli_fetch_assoc($bs)){
            ?>
            <tr>
                <td>
                <?php if(in_array((int)$_SESSION['rol'], [1, 7])){ ?>
                <button class="btn btn-danger"  data-bs-toggle="modal"
                   data-bs-target="#eliminar<?php echo $busqueda['id_busqueda'];?>">
                   <span class="material-symbols-outlined">
                  delete</span></button> 
                  <?php } ?>
                </td>
                <td><?php echo $busqueda['usuario']; ?></td>
                <td><?php echo $busqueda['expediente_cu']; ?></td>
                <td><?php echo $busqueda['clave_ac']; ?></td>
                <td><?php echo $busqueda['clave_re']; ?></td>
                <td><?php echo $busqueda['compania_bu']; ?></td>
                <td><?php echo $busqueda['calle_bu']; ?></td>
                <td><?php echo $busqueda['num_ext_bu']; ?></td>
                <td><?php echo $busqueda['num_int_bu']; ?></td>
                <td><?php echo $busqueda['colonia_bu']; ?></td>
                <td><?php echo $busqueda['cp_bu']; ?></td>
                <td><?php echo $busqueda['municipio_bu']; ?></td>
                <td><?php echo $busqueda['estado_bu']; ?></td>
                <td><?php echo $busqueda['horario_bu']; ?></td>
                <td><?php echo $busqueda['telefono_bu']; ?></td>
                <td><?php echo $busqueda['extencion_bu']; ?></td>
                <td><?php echo $busqueda['correo_bu']; ?></td>
                <td><?php echo $busqueda['fecha_bu']; ?></td>
                <td><?php echo $busqueda['comentario_bu']; ?></td>
                
                
            </tr>

 <!-- modal de elimiar busqueda -->
           <!-- Modal -->
           <div class="modal" tabindex="-1" id="eliminar<?php echo $busqueda['id_busqueda'];?>">
     <div class="modal-dialog modal-dialog-scrollable">
     <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Desea eliminar este busqueda?</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
      </div>
      <div class="modal-body">
       si lo elimina no podra recuperar la información
       </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <a href="../../app/clients/del_bsq.php?id=<?php echo  $busqueda['id_busqueda']; ?>" class="link">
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
     var myTable = document.querySelector("#bsq-table");
    var dataTable = new DataTable(myTable);
  </script>






</section>


<?php
include ("../inc/scripts.php")
?>