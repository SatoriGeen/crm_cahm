<?php
// Verifica sesión de verificación
if (!isset($_SESSION['usuario'])) {
  die("No se ha definido el usuario en la sesión.");
}

$usuario = mysqli_real_escape_string($conexion, $_SESSION['usuario']);

// Consulta para contar tareas atrasadas (fecha anterior a hoy)
$queryAtrasadas = mysqli_query($conexion, "
    SELECT COUNT(*) AS TOTAL_ATRASADAS
    FROM TAREAS
    WHERE estatus_tarea = 'PENDIENTE'
    AND usuario_asignado_a_tarea = '$usuario'
    AND fecha_tarea < CURDATE()
");
if (!$queryAtrasadas) {
  die("Error en la consulta de tareas atrasadas: " . mysqli_error($conexion));
}
$conteoAtrasadas = mysqli_fetch_assoc($queryAtrasadas);
$totalAtrasadas = $conteoAtrasadas ? $conteoAtrasadas['TOTAL_ATRASADAS'] : 0;

// Consulta para contar tareas para hoy (fecha igual a hoy)
$queryHoy = mysqli_query($conexion, "
    SELECT COUNT(*) AS TOTAL_HOY
    FROM TAREAS
    WHERE estatus_tarea = 'PENDIENTE'
    AND usuario_asignado_a_tarea = '$usuario'
    AND fecha_tarea = CURDATE()
");
if (!$queryHoy) {
  die("Error en la consulta de tareas para hoy: " . mysqli_error($conexion));
}
$conteoHoy = mysqli_fetch_assoc($queryHoy);
$totalHoy = $conteoHoy ? $conteoHoy['TOTAL_HOY'] : 0;

// Consulta para contar tareas pendientes (fecha futura)
$queryPendientes = mysqli_query($conexion, "
    SELECT COUNT(*) AS TOTAL_PENDIENTES
    FROM TAREAS
    WHERE estatus_tarea = 'PENDIENTE'
    AND usuario_asignado_a_tarea = '$usuario'
    AND fecha_tarea > CURDATE()
");
if (!$queryPendientes) {
  die("Error en la consulta de tareas pendientes: " . mysqli_error($conexion));
}
$conteoPendientes = mysqli_fetch_assoc($queryPendientes);
$totalPendientes = $conteoPendientes ? $conteoPendientes['TOTAL_PENDIENTES'] : 0;

// Calcular el total general para la alerta visual
$totalGeneral = $totalAtrasadas + $totalHoy + $totalPendientes;

// Consulta para obtener nombre de usuario
$sqlNombre = "SELECT nom_u FROM USUARIOS WHERE usuario = '$usuario' LIMIT 1";
$resultNombre = mysqli_query($conexion, $sqlNombre);

if ($resultNombre && mysqli_num_rows($resultNombre) > 0) {
  $rowNombre = mysqli_fetch_assoc($resultNombre);
  $nombreUsuario = $rowNombre['nom_u'];
} else {
  $nombreUsuario = $usuario;
}
?>

<nav class="navbar navbar-light bg-light fixed-top">
  <div class="container-fluid">
    <img src="../../public/img/logo.png" alt="" width="30" height="24" class="d-inline-block align-text-top me-2">

    <a class="navbar-brand <?php echo ($totalGeneral > 0) ? 'text-danger fw-bold' : ''; ?>" href="#">
      <?php
      if ($totalGeneral > 0) {
        echo "⚠️ $nombreUsuario ";
        $mensajes = [];
        if ($totalAtrasadas > 0) {
          $mensajes[] = "$totalAtrasadas " . ($totalAtrasadas == 1 ? " tarea atrasada" : "tareas atrasadas");
        }
        if ($totalHoy > 0) {
          $mensajes[] = "$totalHoy para hoy";
        }
        if ($totalPendientes > 0) {
          $mensajes[] = "$totalPendientes " . ($totalPendientes == 1 ? "pendiente" : "pendientes");
        }
        echo "tienes " . implode(", ", $mensajes);
      } else {
        echo $nombreUsuario;
      }
      ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">

          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="../users/home.php">Inicio</a>
          </li>

          <?php if ($_SESSION['rol'] == 1) { ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="offcanvasNavbarDropdownUsuarios" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Usuarios
              </a>
              <ul class="dropdown-menu" aria-labelledby="offcanvasNavbarDropdownUsuarios">
                <li><a class="dropdown-item" href="../users/users.php">Información</a></li>
                <li><a class="dropdown-item" href="../users/rol.php">Roles</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="offcanvasNavbarDropdownCodigos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Códigos
              </a>
              <ul class="dropdown-menu" aria-labelledby="offcanvasNavbarDropdownCodigos">
                <li><a class="dropdown-item" href="../clients/acciones.php">Acciones</a></li>
                <li><a class="dropdown-item" href="../clients/resultado.php">Resultados</a></li>
              </ul>
            </li>
          <?php } ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="offcanvasNavbarDropdownCuentas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Cuentas
            </a>
            <ul class="dropdown-menu" aria-labelledby="offcanvasNavbarDropdownCuentas">
              <li><a class="dropdown-item" href="../clients/buscar_datos_personales.php">Datos Personales</a></li>
              <li><a class="dropdown-item" href="../clients/bus_cli.php">Buscar Cliente</a></li>
            </ul>
          </li>

          <?php if ($_SESSION['rol'] == 1 || $_SESSION['rol'] == 6 || $_SESSION['usuario'] == "PEOJ000414" || $_SESSION['usuario'] == "AASA940320") { ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="offcanvasNavbarDropdownHistoricos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Históricos
              </a>
              <ul class="dropdown-menu" aria-labelledby="offcanvasNavbarDropdownHistoricos">

                <li><a class="dropdown-item" href="../historicos/descargar_his.php">Descargas</a></li>
                <?php if ($_SESSION['rol'] == 1 || $_SESSION['rol'] == 6) { ?>
                  <li><a class="dropdown-item" href="../users/users_ges.php">Buscar Gestiones</a></li>
                  <li><a class="dropdown-item" href="../historicos/ges_his.php">Gestiones</a></li>
                <?php } ?>
                <?php if ($_SESSION['usuario'] == "HEMJ870304" || $_SESSION['usuario'] == "HEMR890328") { ?>
                  <li><a class="dropdown-item" href="../historicos/dat_pag.php">Pago a cuentas</a></li>
                  <li><a class="dropdown-item" href="../historicos/agregar_juzgados.php">Agregar nuevo juzgado</a></li>
                <?php } ?>
              </ul>
            </li>
          <?php } ?>

          <li class="nav-item">
            <a class="nav-link active" target="_blank" href="http://tickets.cahm.com.mx">Tickets</a>
          </li>

          <li class="nav-item">
            <a class="nav-link active" href="../../app/users/log_out.php">Cerrar Sesión</a>
          </li>

        </ul>
      </div>
    </div>
  </div>
</nav>