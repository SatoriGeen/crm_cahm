<?php
session_start();
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1 || !in_array((int)$_SESSION['rol'], [1, 7, 8])) {
    session_destroy();
    header("Location: ../../index.php");
    exit();
}

require_once("../../config/conexion.php");
mysqli_set_charset($conexion, "utf8mb4");

$mensaje = "";

/* ==============================
   AGREGAR SUBTIPO
================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accion']) && $_POST['accion'] === "agregar") {
    $tipo_padre = trim($_POST["tipo_padre"] ?? '');
    $nombre_subtipo = trim($_POST["nombre_subtipo"] ?? '');

    if ($tipo_padre !== '' && $nombre_subtipo !== '') {
        $stmt_check = $conexion->prepare("SELECT id_subtipo FROM CATALOGO_SUBTIPOS_TAREA WHERE tipo_padre = ? AND LOWER(nombre_subtipo) = LOWER(?)");
        $stmt_check->bind_param("ss", $tipo_padre, $nombre_subtipo);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();

        if ($res_check->num_rows > 0) {
            $mensaje = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                El sub-tipo ya existe para el tipo de tarea seleccionado.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        } else {
            $stmt = $conexion->prepare("INSERT INTO CATALOGO_SUBTIPOS_TAREA (tipo_padre, nombre_subtipo) VALUES (?, ?)");
            $stmt->bind_param("ss", $tipo_padre, $nombre_subtipo);
            if ($stmt->execute()) {
                $mensaje = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Sub-tipo agregado correctamente.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
            } else {
                $mensaje = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    Error al guardar: " . htmlspecialchars($conexion->error) . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
            }
            $stmt->close();
        }
        $stmt_check->close();
    } else {
        $mensaje = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
            Por favor, completa todos los campos requeridos.
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
    }
}

/* ==============================
   EDITAR SUBTIPO
================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accion']) && $_POST['accion'] === "editar") {
    $id_subtipo = intval($_POST["id_subtipo"] ?? 0);
    $tipo_padre = trim($_POST["tipo_padre"] ?? '');
    $nombre_subtipo = trim($_POST["nombre_subtipo"] ?? '');

    if ($id_subtipo > 0 && $tipo_padre !== '' && $nombre_subtipo !== '') {
        // Verificar duplicado excluyendo el actual
        $stmt_check = $conexion->prepare("SELECT id_subtipo FROM CATALOGO_SUBTIPOS_TAREA WHERE tipo_padre = ? AND LOWER(nombre_subtipo) = LOWER(?) AND id_subtipo != ?");
        $stmt_check->bind_param("ssi", $tipo_padre, $nombre_subtipo, $id_subtipo);
        $stmt_check->execute();
        if ($stmt_check->get_result()->num_rows > 0) {
            $mensaje = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                Ya existe otro registro con ese nombre para este tipo de tarea.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        } else {
            // Obtener nombre anterior por si queremos sincronizar en TAREAS
            $stmt_old = $conexion->prepare("SELECT nombre_subtipo, tipo_padre FROM CATALOGO_SUBTIPOS_TAREA WHERE id_subtipo = ?");
            $stmt_old->bind_param("i", $id_subtipo);
            $stmt_old->execute();
            $old_data = $stmt_old->get_result()->fetch_assoc();
            $stmt_old->close();

            $stmt = $conexion->prepare("UPDATE CATALOGO_SUBTIPOS_TAREA SET tipo_padre = ?, nombre_subtipo = ? WHERE id_subtipo = ?");
            $stmt->bind_param("ssi", $tipo_padre, $nombre_subtipo, $id_subtipo);
            if ($stmt->execute()) {
                // Sincronizar en TAREAS si cambió de nombre
                if ($old_data && ($old_data['nombre_subtipo'] !== $nombre_subtipo || $old_data['tipo_padre'] !== $tipo_padre)) {
                    $stmt_sync = $conexion->prepare("UPDATE TAREAS SET subtipo_tarea = ? WHERE tipo_tarea = ? AND subtipo_tarea = ?");
                    $stmt_sync->bind_param("sss", $nombre_subtipo, $old_data['tipo_padre'], $old_data['nombre_subtipo']);
                    $stmt_sync->execute();
                    $stmt_sync->close();
                }
                $mensaje = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Sub-tipo actualizado correctamente.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
            } else {
                $mensaje = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    Error al actualizar.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
}

/* ==============================
   ELIMINAR SUBTIPO
================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accion']) && $_POST['accion'] === "eliminar") {
    $id_subtipo = intval($_POST["id_subtipo"] ?? 0);
    if ($id_subtipo > 0) {
        $stmt = $conexion->prepare("DELETE FROM CATALOGO_SUBTIPOS_TAREA WHERE id_subtipo = ?");
        $stmt->bind_param("i", $id_subtipo);
        if ($stmt->execute()) {
            $mensaje = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                Sub-tipo eliminado correctamente del catálogo.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        } else {
            $mensaje = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Error al eliminar.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        }
        $stmt->close();
    }
}

/* ==============================
   FILTROS Y BÚSQUEDA
================================= */
$filtro_tipo = trim($_GET['filtro_tipo'] ?? '');
$filtro_nombre = trim($_GET['filtro_nombre'] ?? '');

$where_clauses = ["1=1"];
$params = [];
$types = "";

if ($filtro_tipo !== '') {
    $where_clauses[] = "tipo_padre = ?";
    $params[] = $filtro_tipo;
    $types .= "s";
}

if ($filtro_nombre !== '') {
    $where_clauses[] = "nombre_subtipo LIKE ?";
    $params[] = "%" . $filtro_nombre . "%";
    $types .= "s";
}

$where_sql = implode(" AND ", $where_clauses);

// Paginación
$registros_por_pagina = 15;
$pagina_actual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Total registros
$sql_count = "SELECT COUNT(*) as total FROM CATALOGO_SUBTIPOS_TAREA WHERE $where_sql";
$stmt_count = $conexion->prepare($sql_count);
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_registros = $stmt_count->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);
$stmt_count->close();

// Obtener datos
$sql_datos = "SELECT c.*, 
    (SELECT COUNT(*) FROM TAREAS t WHERE t.tipo_tarea = c.tipo_padre AND t.subtipo_tarea = c.nombre_subtipo) as total_usado
    FROM CATALOGO_SUBTIPOS_TAREA c 
    WHERE $where_sql 
    ORDER BY c.tipo_padre ASC, c.nombre_subtipo ASC 
    LIMIT ?, ?";

$stmt_datos = $conexion->prepare($sql_datos);
$params_limit = $params;
$params_limit[] = $offset;
$params_limit[] = $registros_por_pagina;
$types_limit = $types . "ii";
$stmt_datos->bind_param($types_limit, ...$params_limit);
$stmt_datos->execute();
$subtipos_lista = $stmt_datos->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_datos->close();

include("../inc/links.php");
include("../inc/navbar.php");
?>

<style>
    .bg-formal-blue { background-color: #1f3b73 !important; }
    .card-custom { border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .badge-tipo { font-size: 0.85rem; padding: 0.4em 0.8em; }
</style>
<br>
<div class="container-fluid px-4 py-3 text-start">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-primary fw-bold mb-1">
                <i class="bi bi-list-check"></i> Catálogo de Sub-tipos de Tareas
            </h2>
            <p class="text-muted mb-0">Gestiona las opciones de sub-tareas disponibles para cada tipo de tarea.</p>
        </div>
        <div>
            <a href="../users/home.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver al Menú
            </a>
        </div>
    </div>

    <?= $mensaje ?>

    <div class="row g-4">
        <!-- FORMULARIO AGREGAR -->
        <div class="col-lg-4">
            <div class="card card-custom shadow-sm mb-4">
                <div class="card-header bg-formal-blue text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Nuevo Sub-tipo de Tarea</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="accion" value="agregar">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tipo de Tarea Principal <span class="text-danger">*</span></label>
                            <select name="tipo_padre" class="form-select" required>
                                <option value="">Selecciona un tipo...</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Remota/En línea">Remota/En línea</option>
                                <option value="Seguimiento de Pago">Seguimiento de Pago</option>
                            </select>
                            <div class="form-text">El sub-tipo se mostrará cuando se seleccione este tipo de tarea.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre del Sub-tipo <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_subtipo" class="form-control" placeholder="Ej. Sacar copia de traslado, Cotejo..." required autocomplete="off">
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success fw-bold py-2">
                                <i class="bi bi-check-lg"></i> Guardar Sub-tipo
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- CARD INFORMATIVA -->
            <div class="card card-custom bg-white p-3 border-start border-4 border-info">
                <h6 class="text-info fw-bold mb-2"><i class="bi bi-info-circle"></i> Nota</h6>
                <p class="small text-muted mb-0">
                    Las tareas de tipo <strong>"Confirmar Dirección"</strong> utilizan el catálogo de tipos de dirección (Domicilio particular, Trabajo, etc.), por lo que no requieren sub-tipos en esta lista.
                </p>
            </div>
        </div>

        <!-- LISTADO Y FILTROS -->
        <div class="col-lg-8">
            <div class="card card-custom shadow-sm mb-3">
                <div class="card-body p-3">
                    <form method="GET" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <select name="filtro_tipo" class="form-select">
                                <option value="">Todos los tipos principales</option>
                                <option value="Presencial" <?= $filtro_tipo === 'Presencial' ? 'selected' : '' ?>>Presencial</option>
                                <option value="Remota/En línea" <?= $filtro_tipo === 'Remota/En línea' ? 'selected' : '' ?>>Remota/En línea</option>
                                <option value="Seguimiento de Pago" <?= $filtro_tipo === 'Seguimiento de Pago' ? 'selected' : '' ?>>Seguimiento de Pago</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="filtro_nombre" class="form-control" placeholder="Buscar por nombre..." value="<?= htmlspecialchars($filtro_nombre) ?>">
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-primary w-100" title="Filtrar">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="catalogo_subtipos_tareas.php" class="btn btn-outline-secondary" title="Limpiar">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card card-custom shadow-sm">
                <div class="card-header bg-formal-blue text-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0"><i class="bi bi-table"></i> Sub-tipos Registrados</h5>
                    <span class="badge bg-light text-dark"><?= $total_registros ?> registro<?= $total_registros != 1 ? 's' : '' ?></span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;" class="text-center">#</th>
                                    <th>Tipo de Tarea</th>
                                    <th>Sub-tipo</th>
                                    <th class="text-center" style="width: 120px;">Tareas asociadas</th>
                                    <th class="text-center" style="width: 130px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($subtipos_lista)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                            No se encontraron sub-tipos registrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($subtipos_lista as $idx => $st): 
                                        $badge_class = 'bg-secondary';
                                        if ($st['tipo_padre'] === 'Presencial') $badge_class = 'bg-primary';
                                        elseif ($st['tipo_padre'] === 'Remota/En línea') $badge_class = 'bg-info text-dark';
                                        elseif ($st['tipo_padre'] === 'Seguimiento de Pago') $badge_class = 'bg-warning text-dark';
                                    ?>
                                        <tr>
                                            <td class="text-center text-muted fw-bold"><?= $offset + $idx + 1 ?></td>
                                            <td>
                                                <span class="badge <?= $badge_class ?> badge-tipo">
                                                    <?= htmlspecialchars($st['tipo_padre']) ?>
                                                </span>
                                            </td>
                                            <td class="fw-semibold text-dark">
                                                <?= htmlspecialchars($st['nombre_subtipo']) ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($st['total_usado'] > 0): ?>
                                                    <span class="badge bg-light text-primary border">
                                                        <i class="bi bi-check-circle"></i> <?= $st['total_usado'] ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted small">0</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-outline-primary btn-editar-subtipo" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditar"
                                                            data-id="<?= $st['id_subtipo'] ?>"
                                                            data-tipo="<?= htmlspecialchars($st['tipo_padre'], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-nombre="<?= htmlspecialchars($st['nombre_subtipo'], ENT_QUOTES, 'UTF-8') ?>"
                                                            onclick="abrirModalEditar(<?= $st['id_subtipo'] ?>, '<?= htmlspecialchars(addslashes($st['tipo_padre']), ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars(addslashes($st['nombre_subtipo']), ENT_QUOTES, 'UTF-8') ?>')"
                                                            title="Editar">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="confirmarEliminar(<?= $st['id_subtipo'] ?>, '<?= htmlspecialchars(addslashes($st['nombre_subtipo'])) ?>', <?= (int)$st['total_usado'] ?>)"
                                                            title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PAGINACIÓN -->
                <?php if ($total_paginas > 1): ?>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Página <?= $pagina_actual ?> de <?= $total_paginas ?></small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <?php
                                $qs = http_build_query(['filtro_tipo' => $filtro_tipo, 'filtro_nombre' => $filtro_nombre]);
                                ?>
                                <li class="page-item <?= $pagina_actual <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?pagina=<?= $pagina_actual - 1 ?>&<?= $qs ?>">Anterior</a>
                                </li>
                                <?php for ($p = 1; $p <= $total_paginas; $p++): ?>
                                    <li class="page-item <?= $p === $pagina_actual ? 'active' : '' ?>">
                                        <a class="page-link" href="?pagina=<?= $p ?>&<?= $qs ?>"><?= $p ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $pagina_actual >= $total_paginas ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?pagina=<?= $pagina_actual + 1 ?>&<?= $qs ?>">Siguiente</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDITAR -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id_subtipo" id="edit_id_subtipo">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Editar Sub-tipo de Tarea</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tipo de Tarea Principal <span class="text-danger">*</span></label>
                    <select name="tipo_padre" id="edit_tipo_padre" class="form-select" required>
                        <option value="Presencial">Presencial</option>
                        <option value="Remota/En línea">Remota/En línea</option>
                        <option value="Seguimiento de Pago">Seguimiento de Pago</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre del Sub-tipo <span class="text-danger">*</span></label>
                    <input type="text" name="nombre_subtipo" id="edit_nombre_subtipo" class="form-control" required autocomplete="off">
                </div>
                <div class="alert alert-info small py-2 mb-0">
                    <i class="bi bi-info-circle"></i> Si modificas el nombre, las tareas registradas con este sub-tipo se actualizarán automáticamente.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary fw-bold">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- FORM OCULTO PARA ELIMINAR -->
<form id="formEliminar" method="POST" style="display:none;">
    <input type="hidden" name="accion" value="eliminar">
    <input type="hidden" name="id_subtipo" id="delete_id_subtipo">
</form>

<script>
function abrirModalEditar(id, tipo, nombre) {
    document.getElementById('edit_id_subtipo').value = id;
    document.getElementById('edit_tipo_padre').value = tipo;
    document.getElementById('edit_nombre_subtipo').value = nombre;
    const modalEl = document.getElementById('modalEditar');
    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    } else if (window.jQuery && typeof $(modalEl).modal === 'function') {
        $(modalEl).modal('show');
    }
}

function confirmarEliminar(id, nombre, totalUsado) {
    let advertencia = `¿Estás seguro de eliminar el sub-tipo "${nombre}" del catálogo?`;
    if (totalUsado > 0) {
        advertencia += `\n\n⚠️ NOTA: Existen ${totalUsado} tarea(s) registradas con este sub-tipo. Seguirán existiendo pero el sub-tipo ya no aparecerá como opción para nuevas tareas.`;
    }
    if (confirm(advertencia)) {
        document.getElementById('delete_id_subtipo').value = id;
        document.getElementById('formEliminar').submit();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const modalEditar = document.getElementById('modalEditar');
    if (modalEditar) {
        modalEditar.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            if (button && button.hasAttribute('data-id')) {
                document.getElementById('edit_id_subtipo').value = button.getAttribute('data-id');
                document.getElementById('edit_tipo_padre').value = button.getAttribute('data-tipo');
                document.getElementById('edit_nombre_subtipo').value = button.getAttribute('data-nombre');
            }
        });
    }
});
</script>

<?php include('../inc/scripts.php'); ?>
