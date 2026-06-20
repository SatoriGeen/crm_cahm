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

<?php
    $queryCodigos=mysqli_query($conexion,"SELECT * FROM RESULTADOS");
    $queryUsuarios=mysqli_query($conexion,"SELECT * FROM USUARIOS");
?>
  <div class="row">
    <!-- Buscar Gestiones para ver en Pantalla -->
    <div class="col-lg-6 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-primary text-white">Buscar Gestiones (Pantalla)</div>
        <div class="card-body">
          <form action="#" method="post">
            <div class="form-group">
              <label class="mb-2">Buscar por Nombre de Usuario:</label>
              <div class="input-group">
                <input type="text" class="form-control" name="usuario" placeholder="Ej. PEOJ000414" required>
                <button type="submit" name="buscar" class="btn btn-primary">Buscar</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Descargar Histórico en Excel (Movido de ges_his.php) -->
    <div class="col-lg-6 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-success text-white">Descargar Histórico Completo (Excel)</div>
        <div class="card-body">
          <form action="../../app/clients/excel_ges.php" method="post" class="row g-2 align-items-end">
            <div class="col-md-5">
              <label class="form-label mb-1">Usuario</label>
              <select class="form-select" name="usuario" required>
                <option value="">Selecciona</option>
                <?php while($usr=mysqli_fetch_array($queryUsuarios)){ ?>
                  <option value="<?= htmlspecialchars($usr[2]) ?>"><?= htmlspecialchars($usr[2]) ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label mb-1">Código de Resultado</label>
              <select class="form-select" name="codigo" required>
                <option value="">Selecciona</option>
                <?php while($codigo=mysqli_fetch_array($queryCodigos)){ ?>
                  <option value="<?= htmlspecialchars($codigo[2]) ?>"><?= htmlspecialchars($codigo[2]) ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-success w-100">Descargar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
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
