<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Orden correcto: validar sesión PRIMERO, limpiar ANTES de redirigir
if (!isset($_SESSION['rol']) || (int)$_SESSION['estado'] !== 1) {
    session_unset();
    session_destroy();
    header("Location: ../../index.php");
    exit;
}

$usuario = $_SESSION['usuario'];

// Consultamos info básica del usuario para el perfil
// ✅ Prepared Statement (elimina SQL Injection)
$stmt = $conexion->prepare("SELECT * FROM vistausuario WHERE usuario = ? LIMIT 1");
if ($stmt) {
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} else {
    $user = [];
}

// ✅ Control de acceso por rol (en lugar de lista blanca hardcodeada)
$es_admin = in_array((int)$_SESSION['rol'], [1, 3, 7, 8]);
?>

<?php
include("../inc/links.php");
include("../inc/navbar.php");
?>

<main class="w-100 m-auto container-fluid bg-light min-vh-100">
  <br>
  <section class="container p-5">

    <div class="text-center mb-5">
      <img class="mb-4 shadow-sm rounded-circle p-2 bg-white" src="../../public/img/avatar.svg" alt="Perfil" width="90" height="90">
      <h1 class="display-5 fw-bold text-dark">Bienvenido, <span class="text-warning"><?php echo htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8'); ?></span></h1>
      <p class="lead text-muted">¿Qué deseas gestionar hoy?</p>
    </div>

    <div class="row justify-content-center g-4">

      <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm h-100 text-center border-0 rounded-4 transition-hover">
          <div class="card-body p-5">
            <i class="bi bi-list-task text-primary mb-3 d-block" style="font-size: 3.5rem;"></i>
            <h4 class="card-title fw-bold">Mis Tareas</h4>
            <p class="card-text text-secondary mt-3 mb-4">
              Revisa tus pendientes, actualiza el estatus de tus asignaciones y gestiona tus solicitudes de aplazamiento.
            </p>
            <a href="mis_tareas.php" class="btn btn-primary btn-lg w-100 rounded-pill">Ir a Mis Tareas</a>
          </div>
        </div>
      </div>

      <?php if ($es_admin): ?>
        <div class="col-md-5 col-lg-4">
          <div class="card shadow-sm h-100 text-center border-0 rounded-4 transition-hover">
            <div class="card-body p-5">
              <i class="bi bi-briefcase-fill text-success mb-3 d-block" style="font-size: 3.5rem;"></i>
              <h4 class="card-title fw-bold">Administración General</h4>
              <p class="card-text text-secondary mt-3 mb-4">
                Vista global del sistema de tareas, filtra expedientes y gestiona las tareas del equipo.
              </p>
              <a href="todas_las_tareas.php" class="btn btn-success btn-lg w-100 rounded-pill">Panel de Control</a>
            </div>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </section>
  <br>

  <style>
    .transition-hover {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .transition-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }
  </style>

</main>

<?php
include("../inc/scripts.php");
?>