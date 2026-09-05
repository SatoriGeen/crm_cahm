<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../../config/conexion.php");

$expediente_actual = isset($_GET['expediente']) ? trim($_GET['expediente']) : '';
if (empty($expediente_actual)) {
    echo "<div class='alert alert-danger'>No se recibió un expediente.</div>";
    exit;
}

$limite = isset($_GET['limite']) ? max(1, (int)$_GET['limite']) : 10;
$pagina = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
$offset = ($pagina - 1) * $limite;

/* === FILTROS SQL (Con Joins) === */
$where = ["t.expediente_cu = ?"];
$params = [$expediente_actual];
$types = "s";

// Campos directos de TAREAS
$campos_t = [
    "descripcion_tarea" => "t.descripcion_tarea",
    "tipo_tarea" => "t.tipo_tarea",
    "usuario_asignado_a_tarea" => "t.usuario_asignado_a_tarea",
    "fecha_tarea" => "t.fecha_tarea",
    "comentarios_tarea" => "t.comentarios_tarea",
    "expediente_juzgado" => "t.expediente_juzgado",
    "numero_exhorto" => "t.numero_exhorto",
    "prioridad_tarea" => "t.prioridad_tarea"
];
// Campos directos de CATALOGO
$campos_cj = [
    "estado_juzgado" => "cj.estado_juzgado",
    "municipio_juzgado" => "cj.municipio_juzgado",
    "juzgado_tarea" => "cj.juzgado_asignado",
    "num_juzgado" => "cj.num_juzgado",
    "num_piso" => "cj.num_piso"
];

foreach ($campos_t as $get_key => $db_col) {
    if (!empty($_GET[$get_key])) {
        if ($get_key === "fecha_tarea") {
            $where[] = "$db_col = ?";
            $params[] = $_GET[$get_key];
        } else {
            $where[] = "$db_col LIKE ?";
            $params[] = "%" . $_GET[$get_key] . "%";
        }
        $types .= "s";
    }
}
foreach ($campos_cj as $get_key => $db_col) {
    if (!empty($_GET[$get_key])) {
        $where[] = "$db_col = ?";
        $params[] = $_GET[$get_key];
        $types .= "s";
    }
}

// Filtro especial para Estatus (Atrasada vs Pendiente vs Hecha)
$filtro_estatus = !empty($_GET['estatus_tarea']) ? $_GET['estatus_tarea'] : '';
date_default_timezone_set('America/Mexico_City');
$hoy = date("Y-m-d");

if ($filtro_estatus === 'Atrasada') {
    $where[] = "LOWER(t.estatus_tarea) != 'hecha' AND LEFT(t.fecha_tarea, 10) < ?";
    $params[] = $hoy;
    $types .= "s";
} elseif ($filtro_estatus === 'Pendiente') {
    $where[] = "LOWER(t.estatus_tarea) = 'pendiente' AND LEFT(t.fecha_tarea, 10) >= ?";
    $params[] = $hoy;
    $types .= "s";
} elseif ($filtro_estatus === 'HECHA') {
    $where[] = "LOWER(t.estatus_tarea) = 'hecha'";
}

$where_sql = implode(" AND ", $where);

$sql_total = "SELECT COUNT(*) AS total FROM TAREAS t LEFT JOIN CATALOGO_JUZGADOS cj ON t.id_juzgado_fk = cj.id_juzgado WHERE $where_sql";
$stmt_total = $conexion->prepare($sql_total);
$stmt_total->bind_param($types, ...$params);
$stmt_total->execute();
$total_tareas = $stmt_total->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_tareas / $limite);

$query = "SELECT t.*, 
    td.coordenadas, td.referencias, td.tipo_dir, td.calle, td.no_exterior, td.no_interior, td.colonia, td.cp, td.municipio_alcaldia AS municipio_dir, td.estado AS estado_dir, td.entre_calles,
    cj.num_juzgado, cj.num_piso, cj.estado_juzgado, cj.municipio_juzgado,
    CONCAT_WS(', ', NULLIF(TRIM(CONCAT_WS(' ', td.calle, td.no_exterior, IF(td.no_interior != '', CONCAT('Int.', td.no_interior), NULL))), ''), NULLIF(TRIM(td.colonia), ''), IF(td.cp != '', CONCAT('C.P. ', td.cp), NULL), NULLIF(TRIM(td.municipio_alcaldia), ''), NULLIF(TRIM(td.estado), '')) AS direccion_completa
    FROM TAREAS t
    LEFT JOIN TAREAS_DIRECCIONES td ON t.id_tarea = td.id_tarea_fk
    LEFT JOIN CATALOGO_JUZGADOS cj ON t.id_juzgado_fk = cj.id_juzgado
    WHERE $where_sql ORDER BY FIELD(IFNULL(t.prioridad_tarea, 'Normal'), 'Alta', 'Media', 'Normal', 'Baja'), t.fecha_tarea ASC LIMIT ? OFFSET ?";
$params_reg = $params;
$types_reg = $types . "ii";
$params_reg[] = $limite;
$params_reg[] = $offset;
$stmt = $conexion->prepare($query);
$stmt->bind_param($types_reg, ...$params_reg);
$stmt->execute();
$result = $stmt->get_result();
?>

<div id="scroll-top-modal" class="overflow-auto bg-light rounded-top border-bottom" style="height: 12px; margin-bottom: 0px;">
    <div id="scroll-dummy-modal" style="height: 1px;"></div>
</div>

<div class="table-responsive bg-white shadow-sm border rounded-bottom" id="scroll-table-modal" style="max-height: 55vh; overflow-y: auto; overflow-x: auto;">
    <table id="tabla-modal-ajax" class="table table-bordered table-hover align-middle mb-0">
        <thead style="background-color: #1f3b73; color: white; position: sticky; top: 0; z-index: 10;" class="text-center shadow-sm">
            <tr>
                <th>ID</th>
                <th>Prioridad</th>
                <th>Descripción</th>
                <th>Tipo</th>
                <th>Juzgado</th>
                <th>Secretaría</th>
                <th>Exp. Juzgado / Exhorto</th>
                <th>Fecha</th>
                <th>Última Publicación</th>
                <th>Detalles de Visita</th>
                <th>Asignado a</th>
                <th>Comentarios</th>
                <th>Estatus</th>
                <th style="text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): while ($row = $result->fetch_assoc()):
                    $estatus_bd = strtolower(trim($row['estatus_tarea']));
                    $fecha_limpia = substr(trim($row['fecha_tarea']), 0, 10);
                    $es_atrasada = ($estatus_bd !== 'hecha' && $fecha_limpia !== "" && $fecha_limpia < $hoy);

                    if ($es_atrasada) {
                        $clase = 'bg-danger';
                        $texto_badge = 'Atrasada';
                    } elseif ($estatus_bd == 'pendiente') {
                        $clase = 'bg-warning text-dark';
                        $texto_badge = 'Pendiente';
                    } elseif ($estatus_bd == 'hecha') {
                        $clase = 'bg-success';
                        $texto_badge = 'Hecha';
                    } else {
                        $clase = 'bg-secondary';
                        $texto_badge = ucfirst($estatus_bd);
                    }

                    $prioridad = $row['prioridad_tarea'] ?? 'Normal';
                    if ($prioridad === 'Alta')       $clase_p = 'bg-danger';
                    elseif ($prioridad === 'Media')  $clase_p = 'bg-warning text-dark';
                    elseif ($prioridad === 'Normal') $clase_p = 'bg-success';
                    elseif ($prioridad === 'Baja')   $clase_p = 'bg-info text-dark';
                    else                             $clase_p = 'bg-secondary';
            ?>
                    <tr>
                        <td class="text-center fw-bold"><?= $row['id_tarea'] ?></td>
                        <td class="text-center"><span class="badge <?= $clase_p ?>"><?= htmlspecialchars($prioridad) ?></span></td>

                        <td style="min-width: 250px;"><?= htmlspecialchars($row['descripcion_tarea']) ?></td>

                        <td><?= htmlspecialchars($row['tipo_tarea']) ?></td>

                        <td style="min-width: 200px;">
                            <div class="mb-1 text-primary fw-bold"><?= htmlspecialchars($row['juzgado_tarea']) ?></div>
                            <?php if (!empty($row['num_juzgado']) || !empty($row['num_piso'])): ?>
                                <?php if (!empty($row['num_juzgado'])): ?><div class="small mb-1"><strong class="text-dark">No. Juzgado:</strong> <?= htmlspecialchars($row['num_juzgado']) ?></div><?php endif; ?>
                                <?php if (!empty($row['num_piso'])): ?><div class="small mb-1"><strong class="text-dark">Piso:</strong> <?= htmlspecialchars($row['num_piso']) ?></div><?php endif; ?>
                            <?php else: ?><div class="mt-1"><span class="badge bg-light text-secondary border">Sin registro</span></div><?php endif; ?>
                        </td>

                        <td style="min-width: 150px;"><?= htmlspecialchars($row['secretaria'] ?? 'N/A') ?></td>

                        <td class="text-center">
                            <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($row['expediente_juzgado'] ?: 'S/E') ?></div>
                            <?php if (!empty($row['numero_exhorto'])): ?>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.75rem;">Exhorto: <?= htmlspecialchars($row['numero_exhorto']) ?></span>
                            <?php endif; ?>
                        </td>

                        <td class="text-nowrap text-center"><?= $row['fecha_tarea'] ? date("d/m/Y", strtotime($row['fecha_tarea'])) : 'Sin fecha' ?></td>
                        
                        <td class="text-nowrap text-center"><?= $row['fecha_ultima_publicacion'] ? date("d/m/Y", strtotime($row['fecha_ultima_publicacion'])) : 'N/A' ?></td>

                        <td style="min-width: 250px; text-align: left;">
                            <?php if (!empty($row['direccion_completa']) || !empty($row['referencias']) || !empty($row['coordenadas']) || !empty($row['entre_calles'])): ?>
                                <?php if (!empty($row['direccion_completa'])): ?><div class="mb-1 small"><strong>Dir:</strong> <?= htmlspecialchars($row['direccion_completa']) ?></div><?php endif; ?>
                                <?php if (!empty($row['entre_calles'])): ?><div class="mb-1 small"><strong>Entre calles:</strong> <?= htmlspecialchars($row['entre_calles']) ?></div><?php endif; ?>
                                <?php if (!empty($row['tipo_dir'])): ?><div class="mb-1 small"><strong>Tipo:</strong> <?= htmlspecialchars($row['tipo_dir']) ?></div><?php endif; ?>
                                <?php if (!empty($row['coordenadas'])): ?><div class="mb-1 small"><strong>Coordenadas:</strong> <span class="text-primary"><?= htmlspecialchars($row['coordenadas']) ?></span></div><?php endif; ?>
                                <?php if (!empty($row['referencias'])): ?><div class="mb-1 small text-muted"><strong>Ref:</strong> <?= htmlspecialchars($row['referencias']) ?></div><?php endif; ?>
                            <?php else: ?><div class="text-center"><span class="badge bg-light text-secondary border">N/A</span></div><?php endif; ?>
                        </td>

                        <td><span class="badge bg-light text-primary border"><i class="bi bi-person-fill"></i> <?= htmlspecialchars($row['usuario_asignado_a_tarea']) ?></span></td>

                        <td style="min-width: 200px;"><small class="text-muted"><?= nl2br(htmlspecialchars($row['comentarios_tarea'])) ?></small></td>

                        <td class="text-center"><span class="badge <?= $clase ?>"><?= $texto_badge ?></span></td>

                        <td class="text-center" style="min-width: 130px;">
                            <div class="d-flex flex-column gap-1">

                                <?php if ($estatus_bd !== 'hecha'): ?>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-success btn-sm dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">Calificar</button>
                                        <ul class="dropdown-menu p-2 shadow-lg" style="min-width: 250px; z-index: 1055;">
                                            <?php if (!isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 8): ?>
                                                <?php if ($row['tipo_tarea'] === 'Confirmar Dirección' || $row['tipo_tarea'] === 'Confirmar Direc'): ?>
                                                    <li>
                                                        <button type="button" class="btn btn-success btn-sm w-100 btn-abrir-modal-dir"
                                                            data-id="<?= $row['id_tarea']; ?>" data-calle="<?= htmlspecialchars($row['calle'] ?? ''); ?>" data-noext="<?= htmlspecialchars($row['no_exterior'] ?? ''); ?>" data-noint="<?= htmlspecialchars($row['no_interior'] ?? ''); ?>" data-colonia="<?= htmlspecialchars($row['colonia'] ?? ''); ?>" data-cp="<?= htmlspecialchars($row['cp'] ?? ''); ?>" data-municipio="<?= htmlspecialchars($row['municipio_dir'] ?? ''); ?>" data-estado="<?= htmlspecialchars($row['estado_dir'] ?? ''); ?>" data-entre="<?= htmlspecialchars($row['entre_calles'] ?? ''); ?>" data-coordenadas="<?= htmlspecialchars($row['coordenadas'] ?? ''); ?>" data-tipodir="<?= htmlspecialchars($row['tipo_dir'] ?? ''); ?>" data-referencias="<?= htmlspecialchars($row['referencias'] ?? ''); ?>"><i class="bi bi-geo-alt"></i> Validar Dirección</button>
                                                    </li>
                                                <?php else: ?>
                                                    <li>
                                                        <form method="POST" action="../../app/clients/calificar_tarea_completada.php" class="px-2 py-1"><input type="hidden" name="id_tarea" value="<?= $row['id_tarea']; ?>"><input type="hidden" name="accion" value="completada"><label class="form-label small mb-1 fw-bold ">Marcar como Hecha:</label><textarea name="comentarios_completada" class="form-control form-control-sm mb-2" rows="2" placeholder="Notas..." required></textarea><button type="submit" class="btn btn-success btn-sm w-100">✔ Completada</button></form>
                                                    </li>
                                                <?php endif; ?>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                            <?php endif; ?>
                                            <li>
                                                <div class="px-2 py-1">
                                                    <label class="form-label small mb-1 fw-bold text-info">Derivar nueva tarea:</label>
                                                    <button type="button" class="btn btn-info btn-sm w-100 shadow-sm text-white btn-seguimiento" data-id="<?= $row['id_tarea'] ?>" data-bs-toggle="modal" data-bs-target="#tareas">
                                                        <i class="bi bi-clock-history"></i> Crear Seguimiento
                                                    </button>
                                                </div>
                                            </li>
                                            <li>
                                                <form method="POST" action="../../app/clients/solicitar_posponer_tarea.php" class="px-2 py-1"><input type="hidden" name="id_tarea" value="<?= $row['id_tarea']; ?>">
                                                    <div class="px-2 py-1"><label class="form-label small mb-1 fw-bold ">Aplazar:</label><input type="date" name="nueva_fecha" class="form-control form-control-sm mb-2" required><textarea name="motivo" class="form-control form-control-sm mb-2" rows="2" required></textarea><button type="submit" class="btn btn-warning btn-sm w-100 text-dark">Enviar Solicitud</button></div>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php
                                if (isset($_SESSION['rol']) && in_array((int)$_SESSION['rol'], [1, 7])):
                                ?>
                                    <a href="../clients/editar_tarea.php?id_tarea=<?= $row['id_tarea'] ?>" class="btn btn-primary btn-sm w-100 shadow-sm">Editar</a>
                                    <button type="button" class="btn btn-danger btn-sm w-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#eliminarTarea<?= $row['id_tarea'] ?>">Eliminar</button>

                                    <!-- Modal Confirmar Eliminar Tarea -->
                                    <div class="modal fade text-dark text-start" id="eliminarTarea<?= $row['id_tarea'] ?>" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> ¿Eliminar esta tarea?</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body bg-light">
                                                    <p class="mb-1">Estás a punto de eliminar permanentemente la tarea del <strong><?= htmlspecialchars($row['fecha_creacion']) ?></strong>.</p>
                                                    <small class="text-danger">Esta acción no se puede deshacer.</small>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                                                    <form action="../../app/clients/eliminar_tarea.php" method="POST" class="m-0">
                                                        <input type="hidden" name="id_tarea" value="<?= $row['id_tarea'] ?>">
                                                        <button type="submit" class="btn btn-danger px-4">Sí, Eliminar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                <?php endwhile;
            else: ?>
                <tr>
                    <td colspan="11" class="text-center py-4 text-muted">No hay tareas o no coinciden con los filtros.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($total_paginas > 1): ?>
    <nav class="mt-3">
        <ul class="pagination justify-content-end mb-0">
            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>"><a href="#" class="page-link paginador-link fw-bold" data-pagina="<?= $i ?>"><?= $i ?></a></li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<script>
    setTimeout(() => {
        const topScroll = document.getElementById('scroll-top-modal');
        const tableScroll = document.getElementById('scroll-table-modal');
        const tabla = document.getElementById('tabla-modal-ajax');

        if (topScroll && tableScroll && tabla) {
            document.getElementById('scroll-dummy-modal').style.width = tabla.scrollWidth + 'px';

            topScroll.addEventListener('scroll', () => {
                tableScroll.scrollLeft = topScroll.scrollLeft;
            });
            tableScroll.addEventListener('scroll', () => {
                topScroll.scrollLeft = tableScroll.scrollLeft;
            });
        }
    }, 150);
</script>