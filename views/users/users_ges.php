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

<br> <br>
<section class="container p-5 ">

<div class="col-lg-4">
    <form action="#" method="post" class="">
    <div class="form-group">
        <div class="input-group mb-3">
      <input type="text" class="form-control" name="usuario" placeholder="Nombre">
      <input type="submit" name="buscar" value="Buscar" class="btn btn-primary">
      </div>
    </div>
    </form>
    </div>


   

<?php 
if(isset($_POST['buscar'])){

  

  $user=$_POST['usuario'];
?>

<div class="d-flex flex-row">
      <div class="btn-group" role="group" aria-label="Basic example">
        <button type="button" class="btn btn-success" onclick="Download()">DESCARGAR</button>
     </div>
    </div> <br>

  <div class="table-responsive">
<table id="ges-us">
    <thead>
      <tr>
        <th>Usuario</th>
        <th>Expediente</th>
        <th>Fecha</th>
      </tr>
    </thead>
    <tbody>
      <?php 
        $query=mysqli_query($conexion,"SELECT * FROM vistagestiones WHERE usuario='$user'");
        while($gestiones=mysqli_fetch_assoc($query)){
      ?>
      <tr>
      <td><?php echo $gestiones['usuario']; ?></td>
      <td><?php echo $gestiones['expediente_cu']; ?></td>
      <td><?php echo $gestiones['fecha_ges']; ?></td>
      </tr>

      <?php 
    } 
    ?>
    </tbody>
  </table>
</div>


<?php 
}
?>

<script>
    var myTable = document.querySelector("#ges-us");
    var dataTable = new DataTable(myTable);

    function Download(){

      dataTable.export({
      type: "csv",
      filename: "gestiones-usuario",
      selection: dataTable.currentPage
      }); 
    }

    
</script>



</section>

<?php
include ("../inc/scripts.php")
?>
