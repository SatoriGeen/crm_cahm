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
  <div class="row justify-content-center">
    <!-- Descargar Histórico en Excel -->
    <div class="col-lg-8 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-success text-white">Descargar Histórico de Gestiones (Excel)</div>
        <div class="card-body">
          <form action="../../app/clients/excel_ges.php" method="post" class="row g-2">
            <div class="col-md-4">
              <label class="form-label mb-1">Usuario</label>
              <select class="form-select" name="usuario">
                <option value="">Todos</option>
                <?php while($usr=mysqli_fetch_array($queryUsuarios)){ ?>
                  <option value="<?= htmlspecialchars($usr[2]) ?>"><?= htmlspecialchars($usr[2]) ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label mb-1">Código de Resultado</label>
              <select class="form-select" name="codigo">
                <option value="">Todos</option>
                <?php while($codigo=mysqli_fetch_array($queryCodigos)){ ?>
                  <option value="<?= htmlspecialchars($codigo[2]) ?>"><?= htmlspecialchars($codigo[2]) ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label mb-1">Expediente</label>
              <input type="text" class="form-control" name="expediente" placeholder="Opcional">
            </div>
            <div class="col-md-6 mt-3">
              <label class="form-label mb-1">Fecha Inicio</label>
              <input type="date" class="form-control" name="fecha_inicio">
            </div>
            <div class="col-md-6 mt-3">
              <label class="form-label mb-1">Fecha Fin</label>
              <input type="date" class="form-control" name="fecha_fin">
            </div>
            <div class="col-12 mt-3 d-flex justify-content-between">
              <button type="submit" name="btn_filtrar" value="1" class="btn btn-primary"><i class="bi bi-funnel"></i> Descargar con Filtros</button>
              <button type="submit" name="btn_todas" value="1" class="btn btn-success"><i class="bi bi-cloud-arrow-down"></i> Descargar TODAS</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</section>

<?php
include ("../inc/scripts.php")
?>
