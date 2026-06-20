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
    const milisegundos = 5 * 10000; // 50 segundos
    setInterval(() => {
      fetch("../refresh.php");
    }, milisegundos);
  });
</script>
<br> <br>
<section class="container p-5 ">
  <style>
    .form-card {
      background-color: #f8f9fa;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
    }

    .form-card input[type="text"] {
      height: 45px;
    }

    .form-card .btn {
      height: 45px;
    }
  </style>

  <div class="container">
    <div class="row">
      <!-- Buscar por Expediente Directo (Mover de buscar_datos_personales.php) -->
      <div class="col-lg-12">
        <form action="datos_personales.php" method="get" class="form-card mb-4" style="border: 2px solid #0d6efd;">
          <h5 class="mb-3 text-primary">Buscar Expediente</h5>
          <div class="input-group">
            <input type="text" class="form-control" name="expediente" placeholder="Escribe el No. Expediente..." required>
            <button type="submit" name="buscar" value="Buscar" class="btn btn-primary px-4">Buscar</button>
          </div>
        </form>
      </div>
    </div>

    <div class="row">
      <!-- Buscar por nombre -->
      <div class="col-lg-6">
        <form action="#" method="post" class="form-card">
          <div class="form-group mb-3">
            <input type="text" class="form-control" name="nombre" placeholder="Nombre">
          </div>
          <button type="submit" name="busnom" class="btn btn-primary w-100">Buscar</button>
        </form>
      </div>

      <!-- Buscar por operación ID -->
      <div class="col-lg-6">
        <form action="#" method="post" class="form-card">
          <div class="form-group mb-3">
            <input type="text" class="form-control" name="op" placeholder="Operación ID">
          </div>
          <button type="submit" name="opbus" class="btn btn-primary w-100">Buscar</button>
        </form>
      </div>
    </div>

    <div class="row">
      <!-- Buscar por Juzgado y Expediente -->
      <div class="col-lg-6">
        <form action="#" method="post" class="form-card">
          <div class="form-group mb-3">
            <input type="text" class="form-control mb-2" name="juzgado" placeholder="Juzgado de Ingreso">
            <input type="text" class="form-control mb-2" name="expediente" placeholder="No. Expediente">
          </div>
          <button type="submit" name="busdemanda" class="btn btn-primary w-100">Buscar Demandas</button>
        </form>
      </div>

      <!-- Buscar por Juzgado (Exhorto) -->
      <div class="col-lg-6">
        <form action="#" method="post" class="form-card">
          <div class="form-group mb-3">
            <input type="text" class="form-control mb-2" name="juzgado" placeholder="Juzgado (Exhorto)">
            <input type="text" class="form-control mb-2" name="expediente" placeholder="No. Exhorto">
          </div>
          <button type="submit" name="busdemanda_exhorto" class="btn btn-primary w-100">Buscar Exhortos</button>
        </form>
      </div>
    </div>
  </div>



  <!-- fin nuevo filtro de búsqueda -->

  <?php if (isset($_POST['busnom'])) { ?>
    <div class="table-responsive">
    <table class="table" id="table">
      <thead class="table-light">
        <tr>
          <th>Expediente</th>
          <th>Nombre</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $nombre = $_POST['nombre'];
        $query = mysqli_query($conexion, "SELECT distinct * FROM CUENTAS WHERE nombre_cu LIKE '%$nombre%' ");
        $va = mysqli_num_rows($query);
        if ($va == 0) {
          echo "NO SE ENCUENTRAN DATOS";
        } else {
          while ($datos = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
              <td><?php echo htmlspecialchars($datos['expediente_cu']); ?></td>
              <td><?php echo htmlspecialchars($datos['nombre_cu']); ?></td>
              <td>
                <form action="../../views/clients/datos_personales.php" method="get">
                  <input type="hidden" name="expediente" value="<?php echo htmlspecialchars($datos['expediente_cu']); ?>">
                  <input type="hidden" name="buscar" value="Buscar">
                  <button type="submit" class="btn btn-success">Ver detalles</button>
                </form>
              </td>
            </tr>
          <?php } ?>
      </tbody>
    </table>
    </div>

    <script>
      var myTable = document.querySelector("#table");
      var dataTable = new DataTable(myTable);
    </script>

<?php }
      } ?>


<?php if (isset($_POST['opbus'])) { ?>
  <div class="table-responsive">
  <table class="table">
    <thead class="table-light">
      <tr>
        <th>Expediente</th>
        <th>Nombre</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $op = $_POST['op'];
      $query = mysqli_query($conexion, "SELECT * FROM CUENTAS WHERE id_operacion='$op'");
      $va = mysqli_num_rows($query);
      if ($va == 0) {
        echo "NO SE ENCUENTRAN DATOS";
      } else {
        while ($datos = mysqli_fetch_assoc($query)) {
      ?>
          <tr>
            <td><?php echo htmlspecialchars($datos['expediente_cu']); ?></td>
            <td><?php echo htmlspecialchars($datos['nombre_cu']); ?></td>
            <td>
              <form action="../../views/clients/datos_personales.php" method="get">
                <input type="hidden" name="expediente" value="<?php echo htmlspecialchars($datos['expediente_cu']); ?>">
                <input type="hidden" name="buscar" value="Buscar">
                <button type="submit" class="btn btn-success">Ver detalles</button>
              </form>
            </td>
          </tr>
        <?php } ?>
    </tbody>
  </table>
  </div>

<?php }
    } ?>


<!-- Nuevos Resultados de Búsqueda por Juzgado y Expediente -->
<?php if (isset($_POST['busdemanda'])) { ?>
  <div class="table-responsive">
  <table class="table">
    <thead class="table-light">
      <tr>
        <th>No. Expediente</th>
        <th>Juzgado de Ingreso</th>
        <th>ID Cuenta</th>
        <th>Segundo Expediente</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      // Obtener los valores de los filtros
      // Obtener filtros del formulario
      $expediente = $_POST['expediente'];
      $juzgado = $_POST['juzgado'];

      // Escapar valores para evitar inyección (aún mejor sería usar consultas preparadas)
      $expediente = mysqli_real_escape_string($conexion, $expediente);
      $juzgado = mysqli_real_escape_string($conexion, $juzgado);

      // Construcción de la consulta
      $query_str = "
  SELECT *
  FROM DEMANDAS_P dp
  WHERE 1=1
";

      // Filtros dinámicos
      if (!empty($expediente)) {
        $query_str .= " AND dp.EXPEDIENTE LIKE '%$expediente%'";
      }

      if (!empty($juzgado)) {
        $query_str .= " AND dp.JUZGADO_DE_INGRESO LIKE '%$juzgado%'";
      }

      // Subconsulta para obtener el registro más reciente por id_cuenta y expediente
      $query_str .= "
  AND dp.FECHA_INP_USUARIO = (
    SELECT MAX(dp2.FECHA_INP_USUARIO)
    FROM DEMANDAS_P dp2
    WHERE dp2.id_cuenta = dp.id_cuenta
      AND dp2.EXPEDIENTE = dp.EXPEDIENTE
  )
  ORDER BY dp.FECHA_INP_USUARIO DESC
";

      // Ejecutar la consulta
      $query = mysqli_query($conexion, $query_str);


      $va = mysqli_num_rows($query);
      if ($va == 0) {
        echo "NO SE ENCUENTRAN DATOS";
      } else {
        while ($datos = mysqli_fetch_assoc($query)) {
          // Extraemos el id_cuenta de los datos obtenidos de DEMANDAS_P
          $id_cuenta = $datos['id_cuenta'];

          // Consulta a la tabla CUENTAS para obtener el segundo expediente
          $query2 = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = '$id_cuenta'");

          $expediente_cu = '';  // Variable para almacenar el segundo expediente

          if ($row = mysqli_fetch_assoc($query2)) {
            $expediente_cu = $row['expediente_cu']; // Obtenemos el expediente
          }
      ?>
          <tr>
            <td><?php echo htmlspecialchars($datos['EXPEDIENTE']); ?></td>
            <td><?php echo htmlspecialchars($datos['JUZGADO_DE_INGRESO']); ?></td>
            <td><?php echo htmlspecialchars($id_cuenta); ?></td> <!-- Mostramos id_cuenta -->
            <td><?php echo htmlspecialchars($expediente_cu); ?></td> <!-- Mostramos el segundo expediente -->
            <td>
              <form action="../../views/clients/datos_personales.php" method="get">
                <!-- Modificamos para enviar el segundo expediente (expediente_cu) -->
                <input type="hidden" name="expediente" value="<?php echo htmlspecialchars($expediente_cu); ?>">
                <input type="hidden" name="buscar" value="Buscar">
                <button type="submit" class="btn btn-success">Ver detalles</button>
              </form>
            </td>
          </tr>
        <?php } ?>
    </tbody>
  </table>
  </div>
<?php }
    } ?>

<!-- Nuevos Resultados de Búsqueda por Juzgado (EXHORTO) y Expediente EXHORTO -->
<?php if (isset($_POST['busdemanda_exhorto'])) { ?>
  <div class="table-responsive">
  <table class="table">
    <thead class="table-light">
      <tr>
        <th>No. Exhorto</th>
        <th>Juzgado</th>
        <th>ID Cuenta</th>
        <th>Segundo Expediente</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      // Obtener los valores del formulario
      $juzgado = $_POST['juzgado'];
      $expediente_exhorto = $_POST['expediente'];

      // Consulta base
      $query_str = "SELECT * FROM DEMANDAS_P2 WHERE 1=1";

      // Filtros dinámicos
      if (!empty($expediente_exhorto)) {
        $query_str .= " AND EXPEDIENTE_EXHORTO LIKE '%$expediente_exhorto%'";
      }
      if (!empty($juzgado)) {
        $query_str .= " AND JUZGADO LIKE '%$juzgado%'";
      }

      // Ejecutar consulta
      $query = mysqli_query($conexion, $query_str);

      $va = mysqli_num_rows($query);
      if ($va == 0) {
        echo "NO SE ENCUENTRAN DATOS";
      } else {
        while ($datos = mysqli_fetch_assoc($query)) {
          $id_cuenta = $datos['id_cuenta'];

          // Consulta para obtener el segundo expediente
          $query2 = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = '$id_cuenta'");
          $expediente_cu = '';
          if ($row = mysqli_fetch_assoc($query2)) {
            $expediente_cu = $row['expediente_cu'];
          }
      ?>
          <tr>
            <td><?php echo htmlspecialchars($datos['EXPEDIENTE_EXHORTO']); ?></td>
            <td><?php echo htmlspecialchars($datos['JUZGADO']); ?></td>
            <td><?php echo htmlspecialchars($id_cuenta); ?></td>
            <td><?php echo htmlspecialchars($expediente_cu); ?></td>
            <td>
              <form action="../../views/clients/datos_personales.php" method="get">
                <input type="hidden" name="expediente" value="<?php echo htmlspecialchars($expediente_cu); ?>">
                <input type="hidden" name="buscar" value="Buscar">
                <button type="submit" class="btn btn-success">Ver detalles</button>
              </form>
            </td>
          </tr>
        <?php } ?>
    </tbody>
  </table>
  </div>
<?php }
    } ?>


</section>

<?php
include("../inc/scripts.php");
?>