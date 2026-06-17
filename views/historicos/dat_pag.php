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

include("../inc/links.php");
include("../inc/navbar.php");

$abogadoSeleccionado = isset($_GET['usuario']) ? $_GET['usuario'] : '';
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
  <h1>Filtrado para selección de usuario</h1>

  <form method="GET" action="">
    <label for="">Usuario</label>
    <select name="usuario" id="">
      <option value="">Selecciona</option>
      <?php
      $queryUsuarios = mysqli_query($conexion, "SELECT * FROM USUARIOS where usuario in ('PEGE850701','HEMR890328','AICB050703','SaulDamian')");
      while ($usuario = mysqli_fetch_array($queryUsuarios)) {
      ?>
        <option value="<?= $usuario[2]; ?>" <?= ($usuario[2] == $abogadoSeleccionado) ? 'selected' : ''; ?>>
          <?= $usuario[2]; ?>
        </option>
      <?php } ?>
    </select>

    <input type="submit" class="btn btn-success" value="Consultar">
  </form>

  <?php
  if ($abogadoSeleccionado) {
    $query = "
      SELECT * 
      FROM DATOS_CUENTAS dc
      WHERE dc.ABOGADO_ASIGNADO = '$abogadoSeleccionado'
      AND dc.FECHA_DE_INGRESO = (
      SELECT MAX(FECHA_DE_INGRESO)
      FROM DATOS_CUENTAS
      WHERE id_cuenta = dc.id_cuenta
  );

      ";

    $result = mysqli_query($conexion, $query);

    if (mysqli_num_rows($result) > 0) {
      echo "<div class="table-responsive">
<table class='table table-bordered'>";
      echo "<thead><tr>
                  <th>FECHA INGRESO</th>
                  <th>ABOGADO ASIGNADO</th>
                  <th>VALOR PAGARE</th>
                  <th>EXPEDIENTE CU</th>
                  <th>NOMBRE CU</th>
                  <th>A PAGAR</th>
                  <th>Acciones</th>
                </tr></thead><tbody>";



      while ($row = mysqli_fetch_assoc($result)) {

        $cons_est = 'SELECT id_resultado FROM GESTIONES WHERE id_cuenta = ' . $row['id_cuenta'] . ' ORDER BY fecha_ges DESC';
        $resultado_est = mysqli_query($conexion, $cons_est);
        $accion_est = mysqli_fetch_assoc($resultado_est)['id_resultado'];

        if ($accion_est != 13) { ?>

          <tr>
            <td><?php echo $row['FECHA_DE_INGRESO']; ?></td>
            <td><?php echo $row['ABOGADO_ASIGNADO']; ?></td>
            <td><?php echo $row['VALOR_PAGARE'] ?></td>
            <td><?php echo $row['expediente_cu']; ?></td>
            <td><?php echo $row['nombre_cu']; ?></td>

            <?php if (substr($row['expediente_cu'], 0, 4) == 'LEGA' || substr($row['expediente_cu'], 0, 4) == 'SEGA') { ?>
              <td><?php echo $row['VALOR_15']; ?></td>
            <?php } else { ?>
              <td><?php echo $row['VALOR_30']; ?></td>
            <?php } ?>
            <td>
              <!-- Aquí llamamos al archivo que contiene el modal -->
              <button type="button" class="btn btn-warning m-2" data-bs-toggle="modal" data-bs-target="#pagDem<?php echo $row['id_cuenta']; ?>">Pagos realizados</button>

              <!-- Incluir el modal para cada cuenta -->
              <?php include('../clients/pag_dem.php'); ?>
            </td>
          </tr>

  <?php
        }
      }
      echo "</tbody></table>
</div>";
    } else {
      echo "<p>No se encontraron cuentas.</p>";
    }
  }
  ?>
</section>

<!-- Incluir los archivos de Bootstrap (si no están ya incluidos en links.php) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>