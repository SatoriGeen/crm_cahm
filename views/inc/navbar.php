<?php
// navbar.php — Verificar que la sesión esté activa
if (!isset($_SESSION['usuario'])) {
    die("Sesión no válida.");
}

$usuario = $_SESSION['usuario'];

// ✅ Una sola query consolidada (4 queries reducidas a 1 roundtrip)
//    Usa SUM(CASE WHEN...) para contar atrasadas, de hoy y pendientes en una sola pasada
$stmtCount = $conexion->prepare("
    SELECT
        SUM(CASE WHEN fecha_tarea < CURDATE() THEN 1 ELSE 0 END) AS atrasadas,
        SUM(CASE WHEN fecha_tarea = CURDATE() THEN 1 ELSE 0 END) AS hoy,
        SUM(CASE WHEN fecha_tarea > CURDATE() THEN 1 ELSE 0 END) AS pendientes
    FROM TAREAS
    WHERE estatus_tarea = 'PENDIENTE'
      AND usuario_asignado_a_tarea = ?
");
if (!$stmtCount) {
    error_log('[navbar.php] Prepare query conteo tareas falló: ' . $conexion->error);
    $totalAtrasadas = $totalHoy = $totalPendientes = 0;
} else {
    $stmtCount->bind_param("s", $usuario);
    $stmtCount->execute();
    $rowCount = $stmtCount->get_result()->fetch_assoc();
    $stmtCount->close();
    $totalAtrasadas  = (int)($rowCount['atrasadas']  ?? 0);
    $totalHoy        = (int)($rowCount['hoy']        ?? 0);
    $totalPendientes = (int)($rowCount['pendientes'] ?? 0);
}
$totalGeneral = $totalAtrasadas + $totalHoy + $totalPendientes;

// ✅ Prepared Statement para nombre del usuario
$stmtN = $conexion->prepare("SELECT nom_u FROM USUARIOS WHERE usuario = ? LIMIT 1");
if (!$stmtN) {
    error_log('[navbar.php] Prepare query nombre falló: ' . $conexion->error);
    $nombreUsuario = htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8');
} else {
    $stmtN->bind_param("s", $usuario);
    $stmtN->execute();
    $rowN = $stmtN->get_result()->fetch_assoc();
    $stmtN->close();
    // ✅ Escapar el nombre antes de emitir al HTML (previene XSS)
    $nombreUsuario = htmlspecialchars($rowN['nom_u'] ?? $usuario, ENT_QUOTES, 'UTF-8');
}
?>

<nav class="navbar navbar-light bg-light fixed-top">
  <div class="container-fluid">
    <img src="../../public/img/logo.png" alt="" width="30" height="24" class="d-inline-block align-text-top me-2">

    <a class="navbar-brand <?php echo ($totalGeneral > 0) ? 'text-danger fw-bold' : ''; ?>" href="#">
      <?php
      if ($totalGeneral > 0) {
          $mensajes = [];
          if ($totalAtrasadas  > 0) $mensajes[] = $totalAtrasadas  . ($totalAtrasadas  === 1 ? " tarea atrasada"  : " tareas atrasadas");
          if ($totalHoy        > 0) $mensajes[] = $totalHoy        . " para hoy";
          if ($totalPendientes > 0) $mensajes[] = $totalPendientes . ($totalPendientes === 1 ? " pendiente"       : " pendientes");
          // ✅ $nombreUsuario ya viene escapado
          echo "⚠️ " . $nombreUsuario . " — tienes " . htmlspecialchars(implode(", ", $mensajes), ENT_QUOTES, 'UTF-8');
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

          <?php if ((int)$_SESSION['rol'] === 1) { ?>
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

          <?php
          $rol_sesion = (int)$_SESSION['rol'];
          // ✅ Usar roles en lugar de usuarios hardcodeados
          $es_historicos = in_array($rol_sesion, [1, 6]);
          // Para secciones especiales se mantiene verificación por usuario como fallback
          $usuario_sesion = $_SESSION['usuario'];
          $tiene_historicos = $es_historicos || in_array($usuario_sesion, ["PEOJ000414", "AASA940320"]);
          ?>
          <?php if ($tiene_historicos) { ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="offcanvasNavbarDropdownHistoricos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Históricos
              </a>
              <ul class="dropdown-menu" aria-labelledby="offcanvasNavbarDropdownHistoricos">
                <li><a class="dropdown-item" href="../historicos/descargar_his.php">Descargas</a></li>
                <?php if ($es_historicos) { ?>
                  <li><a class="dropdown-item" href="../users/users_ges.php">Buscar Gestiones</a></li>
                  <li><a class="dropdown-item" href="../historicos/ges_his.php">Gestiones</a></li>
                <?php } ?>
                <?php if ($rol_sesion === 1) { ?>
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