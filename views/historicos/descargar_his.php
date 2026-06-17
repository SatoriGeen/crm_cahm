<?php
require_once("../../config/conexion.php");

session_start();
if (!isset($_SESSION['rol'])) {
  echo '<script> window.location="../../index.php"; </script>';
  session_destroy();
  die();
} else if ($_SESSION['estado'] != 1) {
  echo '<script> window.location="../../index.php"; </script>';
  session_destroy();
  die();
}

?>

<?php

include("../inc/links.php");
include("../inc/navbar.php");

?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const milisegundos = 5 * 10000;
    setInterval(() => {
      fetch("../refresh.php");
    }, milisegundos);

  });
</script>

<br>

<section class="container p-5">
  <?php if ($_SESSION['usuario'] == "HEMJ870304" || $_SESSION['usuario'] == "HEMR890328"): ?>
    <div class="mb-3">
      <a href="../../app/clients/excel_busqueda_macro.php" class="btn btn-success mb-2">Datos de búsquedas para macro "cuentas en general"</a>
      <a href="../../app/clients/excel_busqueda_macro_activas.php" class="btn btn-success mb-2">Datos de búsquedas para macro "cuentas activas"</a>
      <a href="../../app/clients/excel_bsq.php" class="btn btn-success mb-2">Historico de búsquedas</a>
      <a href="../../app/clients/excel_busquedas_activas.php" class="btn btn-success mb-2">Historico de búsquedas "cuentas activas"</a>
    </div>
  <?php endif; ?>
  <!-- Descargas condicionales - solo para usuario específico -->
  <?php if ($_SESSION['usuario'] == "HEMJ870304" || $_SESSION['usuario'] == "HEMR890328" || $_SESSION['usuario'] == "PEOJ000414" || $_SESSION['usuario'] == "AASA940320"): ?>
    <div class="mb-3">
      <a href="../../app/clients/excel_descargar_proceso_one.php" class="btn btn-success mb-2">Proceso 1</a>
      <a href="../../app/clients/excel_descargar_proceso_two.php" class="btn btn-success mb-2">Proceso 2</a>
      <a href="../../app/clients/excel_descargar_proceso_act.php" class="btn btn-success mb-2">Proceso 3</a>
      <a href="../../app/clients/excel_descargar_proceso_three.php" class="btn btn-success mb-2">Proceso 4</a>
      <a href="../../app/clients/excel_descargar_proceso_four.php" class="btn btn-success mb-2">Proceso 5</a>
      <?php if ($_SESSION['usuario'] == "HEMJ870304" || $_SESSION['usuario'] == "HEMR890328"): ?>
        <a href="../../app/clients/excel_descargarpagseg.php" class="btn btn-success mb-2">Pagos SEGAC registrados</a>
        <a href="../../app/clients/excel_descargar_cartera_seg.php" class="btn btn-success mb-2">Cuentas SEGAC</a>
        <a href="../../app/clients/excel_descargar_p_gen.php" class="btn btn-success mb-2">Pagos "cuentas en general"</a>
        <a href="../../app/clients/excel_descargar_dem.php" class="btn btn-success mb-2">Demandas en proceso</a>
        <a href="../../app/clients/excel_descargar_direcciones_dem.php" class="btn btn-success mb-2">Direcciones</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if ($_SESSION['usuario'] == "PEGE850701" || $_SESSION['usuario'] == "HEMR890328" || $_SESSION['usuario'] == "AICB050703"): ?>
    <div class="mb-3">
      <a href="../../app/clients/excel_descargar_dem.php" class="btn btn-success mb-2">Demandas en proceso</a>
      <a href="../../app/clients/excel_descargar_cons.php" class="btn btn-success mb-2">Consultas</a>
    </div>
  <?php endif; ?>


</section>

<?php
include("../inc/scripts.php")
?>