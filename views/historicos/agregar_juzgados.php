<?php
session_start();
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1 || !in_array((int)$_SESSION['rol'], [1, 7, 8])) {  session_destroy();
    header("Location: ../../index.php");
    exit();
}

require_once("../../config/conexion.php");
include("../inc/links.php");
include("../inc/navbar.php");

$mensaje = "";

/* ==============================
   INSERTAR NUEVO JUZGADO
================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accion']) && $_POST['accion'] === "agregar") {
    $nombre_general = trim($_POST["juzgado_principal"]);
    $nombre = trim($_POST["juzgado_asignado"]);
    $estado = trim($_POST["estado_juzgado"]);
    $municipio = trim($_POST["municipio_juzgado"]);
    $num_juzgado = !empty($_POST["num_juzgado"]) ? intval($_POST["num_juzgado"]) : null;
    $num_piso = !empty($_POST["num_piso"]) ? strtoupper(trim($_POST["num_piso"])) : null;

    if ($nombre_general && $nombre && $estado && $municipio) {
        $stmt = $conexion->prepare(
            "INSERT INTO CATALOGO_JUZGADOS (juzgado_principal, juzgado_asignado, municipio_juzgado, estado_juzgado, num_juzgado, num_piso)
             VALUES (UPPER(?), UPPER(?), UPPER(?), UPPER(?), ?, ?)"
        );
        $stmt->bind_param("ssssis", $nombre_general, $nombre, $municipio, $estado, $num_juzgado, $num_piso);

        if ($stmt->execute()) {
            $mensaje = "<div class='alert alert-success'>Juzgado agregado correctamente.</div>";
        } else {
            $mensaje = "<div class='alert alert-danger'>Error al guardar.</div>";
        }
        $stmt->close();
    } else {
        $mensaje = "<div class='alert alert-warning'>Por favor, completa los campos obligatorios.</div>";
    }
}

/* ==============================
   EDITAR JUZGADO
================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accion']) && $_POST['accion'] === "editar") {
    $id = intval($_POST["id_juzgado"]);
    $nombre_general = trim($_POST["juzgado_principal"]);
    $nombre = trim($_POST["juzgado_asignado"]);
    $estado = trim($_POST["estado_juzgado"]);
    $municipio = trim($_POST["municipio_juzgado"]);
    $num_juzgado = !empty($_POST["num_juzgado"]) ? intval($_POST["num_juzgado"]) : null;
    $num_piso = !empty($_POST["num_piso"]) ? strtoupper(trim($_POST["num_piso"])) : null;

    if ($id && $nombre_general && $nombre && $estado && $municipio) {
        $stmt = $conexion->prepare(
            "UPDATE CATALOGO_JUZGADOS 
             SET juzgado_principal = UPPER(?), 
                 juzgado_asignado = UPPER(?), 
                 municipio_juzgado = UPPER(?), 
                 estado_juzgado = UPPER(?),
                 num_juzgado = ?,
                 num_piso = ?
             WHERE id_juzgado = ?"
        );
        $stmt->bind_param("ssssisi", $nombre_general, $nombre, $municipio, $estado, $num_juzgado, $num_piso, $id);

        if ($stmt->execute()) {
            $mensaje = "<div class='alert alert-success'>Juzgado actualizado correctamente.</div>";
        } else {
            $mensaje = "<div class='alert alert-danger'>Error al actualizar.</div>";
        }
        $stmt->close();
    }
}

/* ==============================
   ELIMINAR JUZGADO
================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accion']) && $_POST['accion'] === "eliminar") {
    $id = intval($_POST["id_juzgado"]);
    if ($id) {
        $stmt = $conexion->prepare("DELETE FROM CATALOGO_JUZGADOS WHERE id_juzgado = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $mensaje = "<div class='alert alert-success'>Juzgado eliminado correctamente.</div>";
        } else {
            $mensaje = "<div class='alert alert-danger'>Error al eliminar.</div>";
        }
        $stmt->close();
    }
}

/* ==============================
   SISTEMA DE FILTROS Y BÚSQUEDA
================================= */
$where_sql = "WHERE 1=1"; // Base para concatenar filtros
$url_filtros = ""; // Guardará los parámetros para la paginación

// Limpiamos los inputs para evitar inyección SQL básica en el LIKE
$buscar_juzgado = isset($_GET['buscar_juzgado']) ? mysqli_real_escape_string($conexion, trim($_GET['buscar_juzgado'])) : '';
$buscar_estado = isset($_GET['buscar_estado']) ? mysqli_real_escape_string($conexion, trim($_GET['buscar_estado'])) : '';
$buscar_municipio = isset($_GET['buscar_municipio']) ? mysqli_real_escape_string($conexion, trim($_GET['buscar_municipio'])) : '';

if (!empty($buscar_juzgado)) {
    // Busca tanto en principal como asignado
    $where_sql .= " AND (juzgado_principal LIKE '%$buscar_juzgado%' OR juzgado_asignado LIKE '%$buscar_juzgado%')";
    $url_filtros .= "&buscar_juzgado=" . urlencode(trim($_GET['buscar_juzgado']));
}
if (!empty($buscar_estado)) {
    $where_sql .= " AND estado_juzgado LIKE '%$buscar_estado%'";
    $url_filtros .= "&buscar_estado=" . urlencode(trim($_GET['buscar_estado']));
}
if (!empty($buscar_municipio)) {
    $where_sql .= " AND municipio_juzgado LIKE '%$buscar_municipio%'";
    $url_filtros .= "&buscar_municipio=" . urlencode(trim($_GET['buscar_municipio']));
}

/* ==============================
   PAGINACIÓN CORREGIDA
================================= */
$limite = 10;
$pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;

// Contamos el total REAL de resultados aplicando los filtros
$total_resultado = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM CATALOGO_JUZGADOS $where_sql");
$total = mysqli_fetch_assoc($total_resultado)['total'];
$total_paginas = ceil($total / $limite);

// Seguro anti-desborde: Si la página solicitada es mayor a las que existen, la regresamos a la última
if ($pagina > $total_paginas && $total_paginas > 0) {
    $pagina = $total_paginas;
}

$offset = ($pagina - 1) * $limite;

// Obtenemos los registros finales
$query_juzgados = "SELECT * FROM CATALOGO_JUZGADOS $where_sql ORDER BY estado_juzgado, municipio_juzgado, juzgado_asignado LIMIT $offset, $limite";
$juzgados = mysqli_query($conexion, $query_juzgados);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Catálogo de Juzgados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-azul {
            background-color: #1f3b73 !important;
            color: white !important;
        }

        .btn-azul {
            background-color: rgb(64, 98, 167);
            color: white;
        }

        .btn-azul:hover {
            background-color: rgb(54, 85, 145);
            color: white;
        }

        .filtro-card {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h3 class="mb-4">Catálogo de Juzgados</h3>

        <?= $mensaje ?>

        <button class="btn btn-azul mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregar">
            + Agregar juzgado
        </button>

        <div class="filtro-card mb-4 shadow-sm">
            <form method="GET" action="">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-0">Buscar Juzgado</label>
                        <input type="text" name="buscar_juzgado" class="form-control form-control-sm" placeholder="Ej. Penal, Civil..." value="<?= htmlspecialchars($_GET['buscar_juzgado'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-0">Estado</label>
                        <input type="text" name="buscar_estado" class="form-control form-control-sm" placeholder="Ej. Jalisco..." value="<?= htmlspecialchars($_GET['buscar_estado'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-0">Municipio</label>
                        <input type="text" name="buscar_municipio" class="form-control form-control-sm" placeholder="Ej. Zapopan..." value="<?= htmlspecialchars($_GET['buscar_municipio'] ?? '') ?>">
                    </div>
                    <div class="col-md-3 mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Filtrar</button>
                        <a href="<?= basename($_SERVER['PHP_SELF']) ?>" class="btn btn-sm btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th class="bg-azul">#</th>
                        <th class="bg-azul">Juzgado principal</th>
                        <th class="bg-azul">Juzgado asignado</th>
                        <th class="bg-azul text-center">No.</th>
                        <th class="bg-azul text-center">Piso</th>
                        <th class="bg-azul">Municipio</th>
                        <th class="bg-azul">Estado</th>
                        <th class="bg-azul text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($juzgados) > 0): ?>
                        <?php $i = $offset + 1; ?>
                        <?php while ($j = mysqli_fetch_assoc($juzgados)) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($j['juzgado_principal'] ?? '') ?></td>
                                <td><?= htmlspecialchars($j['juzgado_asignado'] ?? '') ?></td>
                                <td class="text-center"><?= htmlspecialchars($j['num_juzgado'] ?? '-') ?></td>
                                <td class="text-center"><?= htmlspecialchars($j['num_piso'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($j['municipio_juzgado'] ?? '') ?></td>
                                <td><?= htmlspecialchars($j['estado_juzgado'] ?? '') ?></td>
                                <td class="text-center">
                                    <?php if ((int)$_SESSION['rol'] !== 8): ?>
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditar"
                                            data-id="<?= $j['id_juzgado'] ?>"
                                            data-principal="<?= htmlspecialchars($j['juzgado_principal'] ?? '') ?>"
                                            data-asignado="<?= htmlspecialchars($j['juzgado_asignado'] ?? '') ?>"
                                            data-num_juzgado="<?= htmlspecialchars($j['num_juzgado'] ?? '') ?>"
                                            data-num_piso="<?= htmlspecialchars($j['num_piso'] ?? '') ?>"
                                            data-municipio="<?= htmlspecialchars($j['municipio_juzgado'] ?? '') ?>"
                                            data-estado="<?= htmlspecialchars($j['estado_juzgado'] ?? '') ?>">
                                            Editar
                                        </button>
                                        <form method="post" style="display:inline;" onsubmit="return confirm('¿Seguro de eliminar este juzgado?')">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id_juzgado" value="<?= $j['id_juzgado'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No se encontraron resultados para esta búsqueda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_paginas > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">

                    <li class="page-item <?= ($pagina <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $pagina - 1 ?><?= $url_filtros ?>">Anterior</a>
                    </li>

                    <?php for ($p = 1; $p <= $total_paginas; $p++): ?>
                        <li class="page-item <?= ($p == $pagina) ? 'active' : '' ?>">
                            <a class="page-link" href="?pagina=<?= $p ?><?= $url_filtros ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($pagina >= $total_paginas) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $pagina + 1 ?><?= $url_filtros ?>">Siguiente</a>
                    </li>

                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="modalAgregar" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <form method="post" class="modal-content">
                <input type="hidden" name="accion" value="agregar">
                <div class="modal-header bg-azul">
                    <h5 class="modal-title">Agregar Juzgado</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Juzgado principal</label><input type="text" name="juzgado_principal" class="form-control" required maxlength="250"></div>
                    <div class="mb-3"><label class="form-label">Juzgado asignado</label><input type="text" name="juzgado_asignado" class="form-control" required maxlength="250"></div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. de Juzgado</label>
                            <input type="number" name="num_juzgado" class="form-control" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. de Piso</label>
                            <input type="text" name="num_piso" class="form-control" min="0">
                        </div>
                    </div>

                    <div class="mb-3"><label class="form-label">Estado</label><input type="text" name="estado_juzgado" class="form-control" required maxlength="55"></div>
                    <div class="mb-3"><label class="form-label">Municipio</label><input type="text" name="municipio_juzgado" class="form-control" required maxlength="55"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-azul">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEditar" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <form method="post" class="modal-content">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_juzgado" id="edit_id">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Editar Juzgado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Juzgado principal</label><input type="text" name="juzgado_principal" id="edit_principal" class="form-control" required maxlength="250"></div>
                    <div class="mb-3"><label class="form-label">Juzgado asignado</label><input type="text" name="juzgado_asignado" id="edit_asignado" class="form-control" required maxlength="250"></div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. de Juzgado</label>
                            <input type="number" name="num_juzgado" id="edit_num_juzgado" class="form-control" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. de Piso</label>
                            <input type="text" name="num_piso" id="edit_num_piso" class="form-control" min="0">
                        </div>
                    </div>

                    <div class="mb-3"><label class="form-label">Estado</label><input type="text" name="estado_juzgado" id="edit_estado" class="form-control" required maxlength="55"></div>
                    <div class="mb-3"><label class="form-label">Municipio</label><input type="text" name="municipio_juzgado" id="edit_municipio" class="form-control" required maxlength="55"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Actualizar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalEditar = document.getElementById('modalEditar');
        modalEditar.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            document.getElementById('edit_id').value = button.getAttribute('data-id');
            document.getElementById('edit_principal').value = button.getAttribute('data-principal');
            document.getElementById('edit_asignado').value = button.getAttribute('data-asignado');
            document.getElementById('edit_num_juzgado').value = button.getAttribute('data-num_juzgado');
            document.getElementById('edit_num_piso').value = button.getAttribute('data-num_piso');
            document.getElementById('edit_estado').value = button.getAttribute('data-estado');
            document.getElementById('edit_municipio').value = button.getAttribute('data-municipio');
        });
    </script>
</body>

</html>