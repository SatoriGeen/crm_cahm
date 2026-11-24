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
  <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])): ?>
    <div class="mb-3">
      <h5 class="mb-3">Descargas de Macros y Búsquedas</h5>
      <a href="../../app/clients/excel_busqueda_macro.php" class="btn btn-success mb-2">Datos de búsquedas para macro "cuentas en general"</a>
      <a href="../../app/clients/excel_busqueda_macro_activas.php" class="btn btn-success mb-2">Datos de búsquedas para macro "cuentas activas"</a>
      <a href="../../app/clients/excel_bsq.php" class="btn btn-success mb-2">Historico de búsquedas</a>
      <a href="../../app/clients/excel_busquedas_activas.php" class="btn btn-success mb-2">Historico de búsquedas "cuentas activas"</a>
    </div>

    <div class="mb-3 mt-4">
      <h5 class="mb-3">Procesos Legales</h5>
      <a href="../../app/clients/excel_descargar_proceso_one.php" class="btn btn-success mb-2">Proceso 1</a>
      <a href="../../app/clients/excel_descargar_proceso_two.php" class="btn btn-success mb-2">Proceso 2</a>
      <a href="../../app/clients/excel_descargar_proceso_act.php" class="btn btn-success mb-2">Proceso 3</a>
      <a href="../../app/clients/excel_descargar_proceso_three.php" class="btn btn-success mb-2">Proceso 4</a>
      <a href="../../app/clients/excel_descargar_proceso_four.php" class="btn btn-success mb-2">Proceso 5</a>
    </div>

    <div class="mb-3 mt-4">
      <h5 class="mb-3">Financieras, Judiciales y Consultas</h5>
      <a href="../../app/clients/excel_descargarpagseg.php" class="btn btn-success mb-2">Pagos SEGAC registrados</a>
      <a href="../../app/clients/excel_pagos_esperados.php" class="btn btn-primary mb-2"><i class="bi bi-calendar-event"></i> Pagos pendientes por validar</a>
      <a href="../../app/clients/excel_pagos_tareas.php" class="btn btn-warning mb-2"><i class="bi bi-list-check"></i> Pagos incumplidos y pendientes</a>
      <a href="../../app/clients/excel_descargar_cartera_seg.php" class="btn btn-success mb-2">Cuentas SEGAC</a>
      <a href="../../app/clients/excel_descargar_p_gen.php" class="btn btn-success mb-2">Pagos "cuentas en general"</a>
      <a href="../../app/clients/excel_descargar_dem.php" class="btn btn-success mb-2">Demandas en proceso</a>
      <a href="../../app/clients/excel_descargar_direcciones_dem.php" class="btn btn-success mb-2">Direcciones</a>
      <a href="../../app/clients/excel_descargar_cons.php" class="btn btn-success mb-2">Consultas</a>
    </div>
  <?php elseif ((int)$_SESSION['rol'] === 9): ?>
    <div class="mb-3 mt-2">
      <h5 class="mb-3">Seguimiento de Pagos</h5>
      <a href="../../app/clients/excel_pagos_esperados.php" class="btn btn-primary mb-2"><i class="bi bi-calendar-event"></i> Pagos pendientes por validar</a>
      <a href="../../app/clients/excel_pagos_tareas.php" class="btn btn-warning mb-2"><i class="bi bi-list-check"></i> Pagos incumplidos y pendientes</a>
    </div>
  <?php elseif ((int)$_SESSION['rol'] === 3): ?>
    <div class="mb-3 mt-2">
      <h5 class="mb-3">Direcciones</h5>
      <a href="../../app/clients/excel_descargar_direcciones_dem.php" class="btn btn-success mb-2"><i class="bi bi-geo-alt"></i> Direcciones</a>
    </div>
  <?php endif; ?>


</section>

<?php
include("../inc/scripts.php")
?>