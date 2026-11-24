<?php
require_once("../../config/conexion.php");

session_start();

// ✅ Orden correcto: limpiar sesión ANTES de redirigir, usar header()
if (!isset($_SESSION['rol']) || (int)$_SESSION['estado'] !== 1) {
    session_unset();
    session_destroy();
    header("Location: ../../index.php");
    exit;
}

$usuario_actual = $_SESSION['usuario'];

// ✅ Verificar reconexión MySQL (previene "MySQL server has gone away")
db_verificar_conexion();

// 1. TAREAS DEL USUARIO — Prepared Statement (elimina SQL Injection en WHERE)
$stmt_tareas = $conexion->prepare("
  SELECT
    t.id_tarea, t.expediente_cu, t.descripcion_tarea, t.estatus_tarea, t.prioridad_tarea,
    t.tipo_tarea, t.subtipo_tarea, t.juzgado_tarea, t.expediente_juzgado, t.numero_exhorto, t.fecha_tarea,
    t.usuario_asignado_a_tarea, t.comentarios_tarea, t.id_juzgado_fk,
    t.secretaria, t.fecha_ultima_publicacion,
    t.usuario_ingreso, CONCAT(ui.nom_u, ' ', ui.apellidop_u, ' ', ui.apellidom_u) AS nombre_usuario_ingreso,
    td.coordenadas, td.referencias, td.tipo_dir,
    cj.estado_juzgado, cj.municipio_juzgado, cj.num_juzgado, cj.num_piso,
    td.calle, td.no_exterior, td.no_interior, td.colonia, td.cp,
    td.municipio_alcaldia AS municipio_dir, td.estado AS estado_dir, td.entre_calles,
    CONCAT_WS(', ',
      NULLIF(TRIM(CONCAT_WS(' ', td.calle, td.no_exterior, IF(td.no_interior != '', CONCAT('Int.', td.no_interior), NULL))), ''),
      NULLIF(TRIM(td.colonia), ''),
      IF(td.cp != '', CONCAT('C.P. ', td.cp), NULL),
      NULLIF(TRIM(td.municipio_alcaldia), ''),
      NULLIF(TRIM(td.estado), '')
    ) AS direccion_completa
  FROM TAREAS t
  LEFT JOIN TAREAS_DIRECCIONES td ON t.id_tarea = td.id_tarea_fk
  LEFT JOIN USUARIOS ui ON t.usuario_ingreso = ui.usuario
  LEFT JOIN CATALOGO_JUZGADOS cj ON t.id_juzgado_fk = cj.id_juzgado
  WHERE t.usuario_asignado_a_tarea = ?
  ORDER BY FIELD(IFNULL(t.prioridad_tarea, 'Normal'), 'Alta', 'Media', 'Normal', 'Baja'), t.fecha_tarea ASC
");

$tareas_bd = [];
if ($stmt_tareas) {
    $stmt_tareas->bind_param("s", $usuario_actual);
    $stmt_tareas->execute();
    $result_tareas = $stmt_tareas->get_result();
    while ($row = $result_tareas->fetch_assoc()) {
        $tareas_bd[] = $row;
    }
    $stmt_tareas->close();
} else {
    error_log('[mis_tareas.php] Prepare query tareas falló: ' . $conexion->error);
}
?>

<?php
include("../inc/links.php");
include("../inc/navbar.php");
?>

<style>
    .bg-formal-blue {
        background-color: #1f3b73 !important;
        color: white !important;
    }

    #contador-tareas {
        font-weight: bold;
        font-size: 1rem;
        padding: 6px 12px;
        background-color: #ffffff;
        color: #1f3b73;
        border-radius: 8px;
    }

    /* Estilos para el scroll sincronizado y cabecera estática */
    .table thead th {
        position: sticky;
        top: 0;
        background-color: #1f3b73;
        color: white;
        z-index: 2;
        text-align: center;
        vertical-align: middle;
    }

    #scroll-top {
        overflow-x: auto;
        overflow-y: hidden;
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        margin-bottom: 4px;
    }

    #scroll-top::-webkit-scrollbar {
        height: 8px;
    }

    .btn-ver-tareas {
        background-color: rgb(64, 98, 167);
        color: white;
        font-weight: bold;
    }

    .btn-ver-tareas:hover {
        background-color: rgb(44, 73, 131);
        color: white;
    }

    .btn-filter-tarea.active {
        border: 2px solid #000 !important;
        font-weight: bold;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        transform: scale(1.05);
        transition: all 0.2s ease-in-out;
    }

    @media (max-width: 768px) {
        .dropdown-menu {
            position: static !important;
            float: none;
            width: 100%;
            margin-top: 0.5rem;
        }

        .dropdown-menu.menu-calificar {
            min-width: 300px !important;
            width: auto !important;
            white-space: normal;
        }

        .btn-filter-tarea {
            display: block;
            width: 100%;
            margin-bottom: 8px;
        }

        .dropdown-toggle::after {
            display: none;
        }
    }
</style>

<main class="w-100 m-auto container-fluid">
    <br>
    <section class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Mis Tareas Asignadas</h1>

            </div>
            <a href="home.php" class="btn btn-secondary">← Volver al Menú</a>
        </div>

        <section class="p-0">

            <div class="modal fade" id="modalSolicitudesPosponer" tabindex="-1" aria-labelledby="modalSolicitudesPosponerLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-formal-blue text-white">
                            <h5 class="modal-title" id="modalSolicitudesPosponerLabel">Mis solicitudes de posposición</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped">
                                    <thead class="bg-secondary text-white">
                                        <tr>
                                            <th>ID Tarea</th>
                                            <th>Nueva Fecha</th>
                                            <th>Motivo</th>
                                            <th>Estado</th>
                                            <th>Fecha Solicitud</th>
                                            <th>Administrador</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql_solicitudes = "SELECT * FROM SOLICITUDES_POSPONER_TAREA WHERE usuario_solicita = '$usuario_actual' ORDER BY fecha_solicitud DESC";
                                        $res_solicitudes = mysqli_query($conexion, $sql_solicitudes);
                                        if (mysqli_num_rows($res_solicitudes) == 0): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">No hay solicitudes.</td>
                                            </tr>
                                            <?php else: while ($s = mysqli_fetch_assoc($res_solicitudes)): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($s['id_tarea']) ?></td>
                                                    <td><?= htmlspecialchars($s['nueva_fecha']) ?></td>
                                                    <td><?= htmlspecialchars($s['motivo']) ?></td>
                                                    <td>
                                                        <?php if ($s['estado'] == 'pendiente'): ?><span class="badge bg-warning text-dark">Pendiente</span>
                                                        <?php elseif ($s['estado'] == 'aprobado'): ?><span class="badge bg-success">Aprobado</span>
                                                        <?php else: ?><span class="badge bg-danger">Rechazado</span><?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($s['fecha_solicitud']) ?></td>
                                                    <td><?= $s['usuario_responde'] ? htmlspecialchars($s['usuario_responde']) : '-' ?></td>
                                                </tr>
                                        <?php endwhile;
                                        endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button></div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalCompletarDireccion" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title"><i class="bi bi-check-circle"></i> Validar y Completar Tarea de Dirección</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <form method="POST" action="../../app/clients/calificar_tarea_direccion.php">
                            <div class="modal-body bg-light">
                                <input type="hidden" name="id_tarea" id="modalDir_id_tarea">
                                <input type="hidden" name="accion" value="completada_con_direccion">

                                <div class="alert alert-info py-2 small">
                                    Por favor, actualiza los datos si hubo algún cambio durante tu visita y agrega tus comentarios finales para cerrar la tarea.
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-md-6"><label class="form-label small fw-bold">Calle</label><input type="text" class="form-control form-control-sm" name="calle" id="modalDir_calle" required></div>
                                    <div class="col-md-3"><label class="form-label small fw-bold">No. Ext.</label><input type="text" class="form-control form-control-sm" name="no_exterior" id="modalDir_noext" required></div>
                                    <div class="col-md-3"><label class="form-label small fw-bold">No. Int.</label><input type="text" class="form-control form-control-sm" name="no_interior" id="modalDir_noint"></div>

                                    <div class="col-md-4"><label class="form-label small fw-bold">Colonia</label><input type="text" class="form-control form-control-sm" name="colonia" id="modalDir_colonia" required></div>
                                    <div class="col-md-2"><label class="form-label small fw-bold">C.P.</label><input type="text" class="form-control form-control-sm" name="cp" id="modalDir_cp" maxlength="5" required></div>
                                    <div class="col-md-3"><label class="form-label small fw-bold">Municipio</label><input type="text" class="form-control form-control-sm" name="municipio_alcaldia" id="modalDir_municipio" required></div>
                                    <div class="col-md-3"><label class="form-label small fw-bold">Estado</label><input type="text" class="form-control form-control-sm" name="estado" id="modalDir_estado" required></div>

                                    <div class="col-md-4"><label class="form-label small fw-bold">Entre calles</label><input type="text" class="form-control form-control-sm" name="entre_calles" id="modalDir_entre"></div>
                                    <div class="col-md-4"><label class="form-label small fw-bold">Coordenadas Reales</label><input type="text" class="form-control form-control-sm" name="coordenadas" id="modalDir_coordenadas" placeholder="Ej: 19.432, -99.133"></div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Tipo de dirección</label>
                                        <select name="tipo_dir" id="modalDir_tipodir" class="form-select form-select-sm" required>
                                            <option value="">Selecciona</option>
                                            <option value="Domicilio particular">Domicilio particular</option>
                                            <option value="Trabajo">Trabajo / Empleo</option>
                                            <option value="Comercio propio">Comercio propio / PYME</option>
                                            <option value="Aval">Aval / Referencia</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>
                                    <div class="col-12"><label class="form-label small fw-bold">Referencias Extras</label><input type="text" class="form-control form-control-sm" name="referencias" id="modalDir_referencias"></div>
                                </div>

                                <div class="mb-2 border-top pt-3">
                                    <label class="form-label text-success fw-bold">Comentarios de Conclusión (Obligatorio)</label>
                                    <textarea name="comentarios_completada" class="form-control" rows="3" placeholder="Narra los resultados de la visita, con quién te entrevistaste, etc..." required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-success">Guardar y Marcar como Hecha</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-md-end mb-3 gap-2">
                        <button type="button" class="btn btn-ver-tareas" data-bs-toggle="modal" data-bs-target="#modalSolicitudesPosponer">Mis solicitudes</button>
                        <button type="button" id="btn-descargar-tareas" class="btn btn-success" onclick="descargarConFiltros()"><i class="bi bi-download"></i> Descargar Excel</button>
                    </div>

                    <form id="filtros-tareas" class="row g-3">
                        <div class="col-12 col-md-2"><label for="filtroExpediente" class="form-label">Expediente CAHM</label><input type="text" class="form-control" id="filtroExpediente" placeholder="Buscar exp..."></div>
                        <div class="col-12 col-md-2"><label for="filtroExhorto" class="form-label">No. Exhorto</label><input type="text" class="form-control" id="filtroExhorto" placeholder="Buscar exh..."></div>
                        <div class="col-12 col-md-2"><label for="filtroFecha" class="form-label">Fecha</label><input type="date" class="form-control" id="filtroFecha"></div>
                        <div class="col-12 col-md-2">
                            <label for="filtroPrioridad" class="form-label">Prioridad</label>
                            <select id="filtroPrioridad" class="form-select">
                                <option value="">Todas</option>
                                <option value="alta">Alta</option>
                                <option value="media">Media</option>
                                <option value="normal">Normal</option>
                                <option value="baja">Baja</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="filtroTipo" class="form-label">Tipo de tarea</label>
                            <select id="filtroTipo" class="form-select">
                                <option value="">Todas</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Remota/En línea">Remota/En línea</option>
                                <option value="Confirmar Direc">Confirmar Dirección</option>
                                <option value="Seguimiento de Pago">Seguimiento de Pago</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="filtroSubtipo" class="form-label">Sub-tipo de tarea</label>
                            <select id="filtroSubtipo" class="form-select">
                                <option value="">Todos</option>
                                <optgroup label="&#9472;&#9472; Presencial &#9472;&#9472;">
                                    <option value="Diligencia">Diligencia</option>
                                    <option value="Audiencia">Audiencia</option>
                                    <option value="Turnar cédula">Turnar cédula</option>
                                    <option value="Sacar cita presencial">Sacar cita presencial</option>
                                </optgroup>
                                <optgroup label="&#9472;&#9472; Remota/En línea &#9472;&#9472;">
                                    <option value="Sacar cita desde portal">Sacar cita desde portal</option>
                                    <option value="Consulta de expediente">Consulta de expediente</option>
                                    <option value="Envío de documentos">Envío de documentos</option>
                                    <option value="Seguimiento virtual">Seguimiento virtual</option>
                                </optgroup>
                                <optgroup label="&#9472;&#9472; Seguimiento de Pago &#9472;&#9472;">
                                    <option value="Llamada de cobranza">Llamada de cobranza</option>
                                    <option value="Acuerdo de pago">Acuerdo de pago</option>
                                    <option value="Recordatorio">Recordatorio</option>
                                </optgroup>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="filtroTipoDir" class="form-label">Tipo de Dirección</label>
                            <select id="filtroTipoDir" class="form-select">
                                <option value="">Todas</option>
                                <option value="Domicilio particular">Domicilio particular</option>
                                <option value="Trabajo">Trabajo / Empleo</option>
                                <option value="Comercio propio">Comercio propio / PYME</option>
                                <option value="Aval">Aval / Referencia</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <div class="col-12 mt-4">
                            <h6 class="text-primary fw-bold border-bottom pb-2">Búsqueda Específica de Juzgado</h6>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label">Estado</label>
                            <select id="filtroEstadoJz" class="form-select filtro-dinamico">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Municipio</label>
                            <select id="filtroMunicipioJz" class="form-select filtro-dinamico" disabled>
                                <option value="">Selecciona un estado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Juzgado</label>
                            <select id="filtroNombreJz" class="form-select filtro-dinamico" disabled>
                                <option value="">Selecciona un municipio</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label">No. Juzgado</label>
                            <select id="filtroNumJz" class="form-select filtro-dinamico" disabled>
                                <option value="">Selecciona juzgado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label">Piso</label>
                            <select id="filtroPisoJz" class="form-select filtro-dinamico" disabled>
                                <option value="">Selecciona juzgado</option>
                            </select>
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="button" class="btn btn-secondary me-2" onclick="limpiarFiltros()">Limpiar Filtros</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-formal-blue d-flex justify-content-between align-items-center py-3 px-4 rounded-top">
                    <h5 class="mb-0 d-flex align-items-center">
                        Listado de Tareas
                        <span id="contador-tareas" class="ms-3">0</span>
                    </h5>
                    <div>
                        <button type="button" class="btn btn-light btn-sm me-2 btn-filter-tarea active" onclick="filtrarTareas('todas')" data-filtro="todas">Todas</button>
                        <button type="button" class="btn btn-warning btn-sm me-2 btn-filter-tarea" onclick="filtrarTareas('pendiente')" data-filtro="pendiente">Pendientes</button>
                        <button type="button" class="btn btn-success btn-sm me-2 btn-filter-tarea" onclick="filtrarTareas('hecha')" data-filtro="hecha">Hechas</button>
                        <button type="button" class="btn btn-danger btn-sm btn-filter-tarea" onclick="filtrarTareas('atrasada')" data-filtro="atrasada">Atrasadas</button>
                    </div>
                </div>

                <div class="card-body p-0">

                    <div id="scroll-top" class="overflow-auto" style="height: 20px;"></div>

                    <div id="scroll-table" class="table-responsive" style="max-height: 600px; overflow: auto;">
                        <table class="table table-bordered table-hover table-striped mb-0">
                            <thead class="bg-formal-blue">
                                <tr>
                                    <th>No. Tarea</th>
                                    <th>Prioridad</th>
                                    <th>Descripción</th>
                                    <th>Tipo</th>
                                    <th>Sub-tipo</th>
                                    <th>Juzgado <button type="button" class="btn btn-sm btn-outline-light ms-1 border-0 p-0" onclick="ordenarTareas('numero')" title="Ordenar por No. de Juzgado">⇅</button></th>
                                    <th>Secretaría</th>
                                    <th>Exp. Juzgado / Exhorto</th>
                                    <th>Fecha <button type="button" class="btn btn-sm btn-outline-light ms-1 border-0" onclick="ordenarTareas('fecha')">⇅</button></th>
                                    <th>Última Publicación</th>
                                    <th>Detalles de Visita</th>
                                    <th>Asignado por</th>
                                    <th>Comentarios</th>
                                    <th>Estatus</th>
                                    <th style="text-align: center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tareas_bd)): ?>
                                    <tr>
                                        <td colspan="11" class="text-center py-4">No tienes tareas asignadas.</td>
                                    </tr>
                                    <?php else: foreach ($tareas_bd as $t):
                                        // 1. Estatus original
                                        $estatus_bd = strtolower(trim($t['estatus_tarea']));

                                        // 2. EXTRACCIÓN ESTRICTA DE FECHA
                                        $fecha_limpia = substr(trim($t['fecha_tarea']), 0, 10);

                                        // Sincronización de zona horaria
                                        date_default_timezone_set('America/Mexico_City');
                                        $today = date("Y-m-d");

                                        // 3. Calculamos atraso
                                        $es_atrasada = ($estatus_bd !== 'hecha' && $fecha_limpia < $today);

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
                                        // Prioridad
                                        $prioridad = $t['prioridad_tarea'] ?? 'Normal';
                                        $clase_prioridad = 'bg-secondary';
                                        if ($prioridad == 'Alta') $clase_prioridad = 'bg-danger';
                                        elseif ($prioridad == 'Media') $clase_prioridad = 'bg-warning text-dark';
                                        elseif ($prioridad == 'Normal') $clase_prioridad = 'bg-success';
                                        elseif ($prioridad == 'Baja') $clase_prioridad = 'bg-info text-dark';
                                    ?>
                                        <tr data-status="<?php echo $estatus_bd; ?>"
                                            data-prioridad="<?php echo htmlspecialchars(strtolower($prioridad)); ?>"
                                            data-fecha="<?php echo $fecha_limpia; ?>"
                                            data-tipo="<?php echo htmlspecialchars(strtolower($t['tipo_tarea'])); ?>"
                                            data-exhorto="<?php echo htmlspecialchars(strtolower($t['numero_exhorto'] ?? '')); ?>"
                                            data-estadojz="<?php echo htmlspecialchars(strtolower($t['estado_juzgado'] ?? '')); ?>"
                                            data-municipiojz="<?php echo htmlspecialchars(strtolower($t['municipio_juzgado'] ?? '')); ?>"
                                            data-juzgado="<?php echo htmlspecialchars(strtolower($t['juzgado_tarea'])); ?>"
                                            data-numjz="<?php echo htmlspecialchars(strtolower($t['num_juzgado'] ?? '')); ?>"
                                            data-pisojz="<?php echo htmlspecialchars(strtolower($t['num_piso'] ?? '')); ?>"
                                            data-tipodir="<?php echo htmlspecialchars(strtolower($t['tipo_dir'] ?? '')); ?>"
                                            data-subtipo="<?php echo htmlspecialchars(strtolower($t['subtipo_tarea'] ?? '')); ?>">

                                            <td class="text-center fw-bold"><?php echo htmlspecialchars($t['id_tarea']); ?></td>
                                            <td class="text-center"><span class="badge <?php echo $clase_prioridad; ?>"><?php echo htmlspecialchars($prioridad); ?></span></td>
                                            <td style="min-width: 250px;"><?php echo htmlspecialchars($t['descripcion_tarea']); ?></td>
                                            <td><?php echo htmlspecialchars($t['tipo_tarea']); ?></td>
                                            <td>
                                                <?php if (!empty($t['subtipo_tarea'])): ?>
                                                    <span class="badge bg-info text-dark"><?php echo htmlspecialchars($t['subtipo_tarea']); ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>

                                            <td style="min-width: 220px; text-align: left;">
                                                <div class="mb-1 text-primary fw-bold">
                                                    <?php echo htmlspecialchars($t['juzgado_tarea']); ?>
                                                </div>

                                                <?php if (!empty($t['num_juzgado']) || !empty($t['num_piso'])): ?>
                                                    <?php if (!empty($t['num_juzgado'])): ?>
                                                        <div class="small mb-1"><strong class="text-dark">No. Juzgado:</strong> <?php echo htmlspecialchars($t['num_juzgado']); ?></div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($t['num_piso'])): ?>
                                                        <div class="small mb-1"><strong class="text-dark">Piso:</strong> <?php echo htmlspecialchars($t['num_piso']); ?></div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <div class="mt-2">
                                                        <span class="badge bg-light text-secondary border">Sin registro de piso/número</span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            
                                            <td style="min-width: 150px;"><?php echo htmlspecialchars($t['secretaria'] ?? 'N/A'); ?></td>

                                            <td class="text-center" style="min-width: 150px;">
                                                <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($t['expediente_juzgado'] ?: 'S/E'); ?></div>
                                                <?php if (!empty($t['numero_exhorto'])): ?>
                                                    <span class="badge bg-light text-secondary border" style="font-size: 0.75rem;">Exhorto: <?php echo htmlspecialchars($t['numero_exhorto']); ?></span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="text-nowrap"><?php echo htmlspecialchars($fecha_limpia); ?></td>
                                            
                                            <td class="text-nowrap"><?php echo htmlspecialchars($t['fecha_ultima_publicacion'] ?? 'N/A'); ?></td>

                                            <td style="min-width: 280px; text-align: left;">
                                                <?php if (!empty($t['direccion_completa']) || !empty($t['referencias']) || !empty($t['coordenadas'])): ?>

                                                    <?php if (!empty($t['direccion_completa'])): ?>
                                                        <div class="mb-1"><strong>Dir:</strong> <?php echo htmlspecialchars($t['direccion_completa']); ?></div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($t['tipo_dir'])): ?>
                                                        <div class="mb-1 small"><strong>Tipo:</strong> <?php echo htmlspecialchars($t['tipo_dir']); ?></div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($t['referencias'])): ?>
                                                        <div class="mb-1 small text-muted"><strong>Ref:</strong> <?php echo htmlspecialchars($t['referencias']); ?></div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($t['coordenadas'])): ?>
                                                        <div class="mb-1 small text-muted"><strong>Coord:</strong> <?php echo htmlspecialchars($t['coordenadas']); ?></div>
                                                        <a href="https://maps.google.com/?q=<?php echo urlencode($t['coordenadas']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1" title="Ver en Maps">
                                                            <i class="bi bi-geo-alt-fill"></i> Ver Mapa
                                                        </a>
                                                    <?php endif; ?>

                                                <?php else: ?>
                                                    <div class="text-center">
                                                        <span class="badge bg-light text-secondary border">No requiere visita</span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <td><span class="badge bg-light text-dark border"><i class="bi bi-person-fill"></i> <?php echo htmlspecialchars($t['nombre_usuario_ingreso']); ?></span></td>
                                            <td style="min-width: 200px;"><?php echo htmlspecialchars($t['comentarios_tarea']); ?></td>

                                            <td class="text-center"><span class="badge <?php echo $clase; ?>"><?php echo $texto_badge; ?></span></td>

                                            <td class="text-center" style="min-width: 150px;">
                                                <div class="d-flex flex-column align-items-center gap-2">
                                                    <div>
                                                        <form action="../../views/clients/datos_personales.php" method="get" class="d-inline">
                                                            <input type="hidden" name="expediente" value="<?php echo htmlspecialchars($t['expediente_cu']); ?>">
                                                            <input type="hidden" name="buscar" value="Buscar">
                                                            <input type="hidden" name="expediente_interno" value="<?php echo htmlspecialchars($t['expediente_cu']); ?>">
                                                            <button type="submit" class="btn btn-outline-primary btn-sm px-3">Exp: <?php echo htmlspecialchars($t['expediente_cu']); ?></button>
                                                        </form>
                                                    </div>

                                                    <?php if ($estatus_bd !== 'hecha'): ?>
                                                        <div class="dropdown">
                                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">Calificar</button>
                                                            <ul class="dropdown-menu p-2 menu-calificar shadow">
                                                                <?php if (!isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 8): ?>
                                                                    <?php if ($t['tipo_tarea'] === 'Confirmar Dirección' || $t['tipo_tarea'] === 'Confirmar Direc'): ?>
                                                                        <li>
                                                                            <button type="button" class="btn btn-success btn-sm w-100 btn-abrir-modal-dir"
                                                                                data-id="<?php echo $t['id_tarea']; ?>"
                                                                                data-calle="<?php echo htmlspecialchars($t['calle'] ?? ''); ?>"
                                                                                data-noext="<?php echo htmlspecialchars($t['no_exterior'] ?? ''); ?>"
                                                                                data-noint="<?php echo htmlspecialchars($t['no_interior'] ?? ''); ?>"
                                                                                data-colonia="<?php echo htmlspecialchars($t['colonia'] ?? ''); ?>"
                                                                                data-cp="<?php echo htmlspecialchars($t['cp'] ?? ''); ?>"
                                                                                data-municipio="<?php echo htmlspecialchars($t['municipio_dir'] ?? ''); ?>"
                                                                                data-estado="<?php echo htmlspecialchars($t['estado_dir'] ?? ''); ?>"
                                                                                data-entre="<?php echo htmlspecialchars($t['entre_calles'] ?? ''); ?>"
                                                                                data-coordenadas="<?php echo htmlspecialchars($t['coordenadas'] ?? ''); ?>"
                                                                                data-tipodir="<?php echo htmlspecialchars($t['tipo_dir'] ?? ''); ?>"
                                                                                data-referencias="<?php echo htmlspecialchars($t['referencias'] ?? ''); ?>">
                                                                                <i class="bi bi-geo-alt"></i> Validar Dirección y Cerrar
                                                                            </button>
                                                                        </li>
                                                                    <?php else: ?>
                                                                        <li>
                                                                            <form method="POST" action="../../app/clients/calificar_tarea_completada.php" class="px-2 py-1">
                                                                                <input type="hidden" name="id_tarea" value="<?php echo $t['id_tarea']; ?>">
                                                                                <input type="hidden" name="accion" value="completada">
                                                                                <label class="form-label small mb-1 fw-bold ">Marcar como Hecha:</label>
                                                                                <textarea name="comentarios_completada" class="form-control form-control-sm mb-2" rows="2" placeholder="Notas de la gestión..." required></textarea>
                                                                                <button type="submit" class="btn btn-success btn-sm w-100">✔ Completada</button>
                                                                            </form>
                                                                        </li>
                                                                    <?php endif; ?>

                                                                    <li>
                                                                        <hr class="dropdown-divider">
                                                                    </li>
                                                                <?php endif; ?>

                                                                <li>
                                                                    <form action="../../views/clients/datos_personales.php" method="get" class="px-2 py-1">
                                                                        <input type="hidden" name="expediente" value="<?php echo htmlspecialchars($t['expediente_cu']); ?>">
                                                                        <input type="hidden" name="buscar" value="Buscar">
                                                                        <input type="hidden" name="seguimiento_id" value="<?php echo $t['id_tarea']; ?>">
                                                                        <label class="form-label small mb-1 fw-bold text-info">Derivar nueva tarea:</label>
                                                                        <button type="submit" class="btn btn-info btn-sm w-100 text-white shadow-sm"><i class="bi bi-diagram-3"></i> Crear Seguimiento</button>
                                                                    </form>
                                                                </li>

                                                                <li>
                                                                    <form method="POST" action="../../app/clients/solicitar_posponer_tarea.php" class="px-2 py-1">
                                                                        <input type="hidden" name="id_tarea" value="<?php echo $t['id_tarea']; ?>">
                                                                        <div class="px-2 py-1">
                                                                            <label class="form-label small mb-1 fw-bold ">Solicitar Aplazamiento:</label>
                                                                            <input type="date" name="nueva_fecha" class="form-control form-control-sm mb-2" required>
                                                                            <textarea name="motivo" class="form-control form-control-sm mb-2" rows="2" placeholder="Motivo del aplazamiento..." required></textarea>
                                                                            <button type="submit" class="btn btn-warning btn-sm w-100 text-dark">📨 Enviar Solicitud</button>
                                                                        </div>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                <?php endforeach;
                                endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 px-2">
                <span id="info-paginacion" class="text-muted small"></span>
                <ul class="pagination pagination-sm mb-0" id="controles-paginacion">
                </ul>
            </div>
        </section>
    </section>
    <br>

    <script>
        // 1. SINCRONIZACIÓN DEL SCROLL HORIZONTAL
        document.addEventListener('DOMContentLoaded', () => {
            const topScroll = document.getElementById('scroll-top');
            const tableScroll = document.getElementById('scroll-table');
            const tabla = tableScroll.querySelector('table');

            if (topScroll && tableScroll && tabla) {
                const dummy = document.createElement('div');
                dummy.style.width = tabla.scrollWidth + 'px';
                dummy.style.height = '1px';
                topScroll.appendChild(dummy);

                topScroll.addEventListener('scroll', () => {
                    tableScroll.scrollLeft = topScroll.scrollLeft;
                });
                tableScroll.addEventListener('scroll', () => {
                    topScroll.scrollLeft = tableScroll.scrollLeft;
                });
            }
        });
    </script>

    <script>
        let filtroEstatus = "todas";
        let ordenActual = {
            campo: '',
            ascendente: true
        };

        function limpiarTexto(texto) {
            if (!texto) return "";
            return String(texto).normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
        }

        // 2. ORDENAMIENTO DE COLUMNAS (Juzgado y Fecha)
        function ordenarTareas(campo) {
            console.log("Ordenando por:", campo); // Pequeño aviso en consola para que sepas que funciona

            // 1. Alternar entre ascendente y descendente
            if (ordenActual.campo === campo) {
                ordenActual.ascendente = !ordenActual.ascendente;
            } else {
                ordenActual.campo = campo;
                ordenActual.ascendente = true;
            }

            // 2. Ordenar el arreglo en memoria
            filasFiltradasGlobal.sort((a, b) => {
                if (campo === 'fecha') {
                    let valA = new Date(a.getAttribute("data-fecha") + "T00:00:00");
                    let valB = new Date(b.getAttribute("data-fecha") + "T00:00:00");
                    if (valA < valB) return ordenActual.ascendente ? -1 : 1;
                    if (valA > valB) return ordenActual.ascendente ? 1 : -1;
                    return 0;

                } else if (campo === 'numero') {
                    // Extraemos el número de juzgado del atributo oculto
                    let valA = (a.getAttribute("data-numjz") || "").trim().toLowerCase();
                    let valB = (b.getAttribute("data-numjz") || "").trim().toLowerCase();

                    // TRUCO: Si ambos están vacíos, son iguales
                    if (valA === "" && valB === "") return 0;
                    // TRUCO: Mandar los vacíos siempre al final para que no estorben
                    if (valA === "") return 1;
                    if (valB === "") return -1;

                    // Intentamos convertir a número
                    let numA = parseInt(valA, 10);
                    let numB = parseInt(valB, 10);
                    let isNumA = !isNaN(numA);
                    let isNumB = !isNaN(numB);

                    let resultado = 0;

                    if (isNumA && isNumB) {
                        resultado = numA - numB; // Ordenar números matemáticamente (2 va antes que 10)
                    } else if (isNumA && !isNumB) {
                        resultado = -1; // Los números van antes que las letras
                    } else if (!isNumA && isNumB) {
                        resultado = 1;
                    } else {
                        // Si ambos son solo letras
                        if (valA < valB) resultado = -1;
                        if (valA > valB) resultado = 1;
                    }

                    return ordenActual.ascendente ? resultado : -resultado;
                }
                return 0;
            });

            // 3. LA MAGIA: Mover las filas físicamente en el HTML (A prueba de balas)
            if (filasFiltradasGlobal.length > 0) {
                // Detecta automáticamente el cuerpo de la tabla en la que estés
                const tbody = filasFiltradasGlobal[0].parentNode;
                filasFiltradasGlobal.forEach(fila => tbody.appendChild(fila));
            }

            // 4. Repaginar para mostrar los cambios
            paginaActual = 1;
            mostrarPaginaActual();
        }

        // 3. CAMBIO DE PESTAÑAS (Todas, Pendientes, Hechas, Atrasadas)
        function filtrarTareas(filtro) {
            filtroEstatus = filtro;
            const botones = document.querySelectorAll(".btn-filter-tarea");
            botones.forEach(b => b.classList.remove("active"));
            document.querySelector(`[data-filtro="${filtro}"]`).classList.add("active");
            aplicarFiltros();
        }

        // 4. LÓGICA DE CATÁLOGO DINÁMICO (Carga en Cascada)
        document.addEventListener("DOMContentLoaded", function() {
            const estadoSelect = document.getElementById("filtroEstadoJz");
            const municipioSelect = document.getElementById("filtroMunicipioJz");
            const juzgadoSelect = document.getElementById("filtroNombreJz");
            const numSelect = document.getElementById("filtroNumJz");
            const pisoSelect = document.getElementById("filtroPisoJz");

            // Ejecutar filtro automáticamente al escribir o cambiar cualquier input/select
            document.querySelectorAll('#filtros-tareas input, #filtros-tareas select').forEach(element => {
                element.addEventListener('change', aplicarFiltros);
                if (element.tagName === 'INPUT') element.addEventListener('keyup', aplicarFiltros);
            });

            // Cargar Estados Iniciales
            if (estadoSelect) {
                fetch("../../app/clients/get_estados.php")
                    .then(res => res.json())
                    .then(estados => {
                        estadoSelect.innerHTML = '<option value="">Todos</option>';
                        estados.forEach(estado => {
                            estadoSelect.innerHTML += `<option value="${estado}">${estado}</option>`;
                        });
                    }).catch(err => console.log("Catálogo de estados no encontrado."));
            }

            // Al cambiar Estado
            if (estadoSelect) {
                estadoSelect.addEventListener("change", function() {
                    resetSelect(municipioSelect, "Selecciona un estado");
                    resetSelect(juzgadoSelect, "Selecciona un municipio");
                    resetSelect(numSelect, "Selecciona juzgado");
                    resetSelect(pisoSelect, "Selecciona juzgado");

                    if (this.value) {
                        municipioSelect.disabled = true;
                        municipioSelect.innerHTML = '<option value="">Cargando...</option>';
                        fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(this.value)}`)
                            .then(res => res.json())
                            .then(municipios => {
                                municipioSelect.disabled = false;
                                municipioSelect.innerHTML = '<option value="">Todos</option>';
                                municipios.forEach(m => {
                                    municipioSelect.innerHTML += `<option value="${m}">${m}</option>`;
                                });
                            });
                    }
                });
            }

            // Al cambiar Municipio
            if (municipioSelect) {
                municipioSelect.addEventListener("change", function() {
                    resetSelect(juzgadoSelect, "Selecciona un municipio");
                    resetSelect(numSelect, "Selecciona juzgado");
                    resetSelect(pisoSelect, "Selecciona juzgado");

                    if (this.value) {
                        juzgadoSelect.disabled = true;
                        juzgadoSelect.innerHTML = '<option value="">Cargando...</option>';
                        fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estadoSelect.value)}&municipio=${encodeURIComponent(this.value)}`)
                            .then(res => res.json())
                            .then(juzgados => {
                                juzgadoSelect.disabled = false;
                                juzgadoSelect.innerHTML = '<option value="">Todos</option>';
                                juzgados.forEach(j => {
                                    // Se asume que el JSON devuelve {nombre: "..."}
                                    juzgadoSelect.innerHTML += `<option value="${j.nombre}">${j.nombre}</option>`;
                                });
                            });
                    }
                });
            }

            // Al cambiar Juzgado
            if (juzgadoSelect) {
                juzgadoSelect.addEventListener("change", function() {
                    resetSelect(numSelect, "Selecciona juzgado");
                    resetSelect(pisoSelect, "Selecciona juzgado");

                    if (this.value) {
                        numSelect.disabled = false;
                        pisoSelect.disabled = false;
                        numSelect.innerHTML = '<option value="">Cargando...</option>';
                        pisoSelect.innerHTML = '<option value="">Cargando...</option>';

                        fetch(`../../app/clients/get_numeros_juzgado.php?nombre=${encodeURIComponent(this.value)}`)
                            .then(res => res.json())
                            .then(nums => {
                                numSelect.innerHTML = '<option value="">Todos</option>';
                                nums.forEach(n => numSelect.innerHTML += `<option value="${n}">${n}</option>`);
                            }).catch(() => numSelect.innerHTML = '<option value="">Todos</option>');

                        fetch(`../../app/clients/get_pisos_juzgado.php?nombre=${encodeURIComponent(this.value)}`)
                            .then(res => res.json())
                            .then(pisos => {
                                pisoSelect.innerHTML = '<option value="">Todos</option>';
                                pisos.forEach(p => pisoSelect.innerHTML += `<option value="${p}">${p}</option>`);
                            }).catch(() => pisoSelect.innerHTML = '<option value="">Todos</option>');
                    }
                });
            }

            function resetSelect(selectObj, defaultText) {
                if (selectObj) {
                    selectObj.disabled = true;
                    selectObj.innerHTML = `<option value="">${defaultText}</option>`;
                }
            }
        });

        // VARIABLES GLOBALES PARA PAGINACIÓN
        let paginaActual = 1;
        const tareasPorPagina = 20; // <-- Cambia este número si quieres mostrar 10, 50 o 100
        let filasFiltradasGlobal = []; // Guarda las filas que pasan el filtro

        // 5. FUNCIÓN PRINCIPAL DE FILTRADO
        function aplicarFiltros() {
            try {
                const expediente = limpiarTexto(document.getElementById('filtroExpediente')?.value);
                const exhorto = limpiarTexto(document.getElementById('filtroExhorto')?.value);
                const fechaFiltro = document.getElementById('filtroFecha')?.value || "";
                const tipo = limpiarTexto(document.getElementById('filtroTipo')?.value);
                const subtipo = limpiarTexto(document.getElementById('filtroSubtipo')?.value);
                const tipoDir = limpiarTexto(document.getElementById('filtroTipoDir')?.value);

                const fEstado = limpiarTexto(document.getElementById('filtroEstadoJz')?.value);
                const fMunicipio = limpiarTexto(document.getElementById('filtroMunicipioJz')?.value);
                const fNombreJz = limpiarTexto(document.getElementById('filtroNombreJz')?.value);
                const fNum = limpiarTexto(document.getElementById('filtroNumJz')?.value);
                const fPiso = limpiarTexto(document.getElementById('filtroPisoJz')?.value);
                const prioridadFiltro = limpiarTexto(document.getElementById('filtroPrioridad')?.value);

                filasFiltradasGlobal = []; // Limpiamos la lista en cada nuevo filtro
                let contador = 0;

                const d = new Date();
                const hoyStr = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

                document.querySelectorAll("#scroll-table tbody tr[data-status]").forEach(fila => {
                    if (fila.cells.length < 5) return;

                    // Ocultamos todas las filas por defecto para aligerar el navegador
                    fila.style.display = "none";

                    // Al usar selector de input name=expediente tenías un error si el elemento no existía o estaba dentro de un form que usa URL params.
                    // Ajuste: extraemos el valor usando el texto o si tienes un input escondido. Mejor sacarlo del data-atributo si lo pudieras añadir.
                    // Para evitar que falle, usamos una estrategia segura con .innerText en la celda si el input falla
                    const inputExp = fila.querySelector("input[name='expediente']");
                    const expedienteCU = limpiarTexto(inputExp ? inputExp.value : fila.cells[4].innerText);

                    const exhortoBD = limpiarTexto(fila.getAttribute("data-exhorto"));
                    const fechaTarea = (fila.getAttribute("data-fecha") || "").trim().substring(0, 10);
                    const tipoTarea = limpiarTexto(fila.getAttribute("data-tipo"));
                    const subtipoTarea = limpiarTexto(fila.getAttribute("data-subtipo"));
                    const tipoDirTarea = limpiarTexto(fila.getAttribute("data-tipodir"));
                    const estadoBD = fila.getAttribute("data-status");
                    const prioridadBD = limpiarTexto(fila.getAttribute("data-prioridad"));

                    const dEstado = limpiarTexto(fila.getAttribute("data-estadojz"));
                    const dMunicipio = limpiarTexto(fila.getAttribute("data-municipiojz"));
                    const dNombreJz = limpiarTexto(fila.getAttribute("data-juzgado"));
                    const dNum = limpiarTexto(fila.getAttribute("data-numjz"));
                    const dPiso = limpiarTexto(fila.getAttribute("data-pisojz"));

                    const esAtrasada = (estadoBD !== "hecha" && fechaTarea !== "" && fechaTarea < hoyStr);

                    const cExp = expediente === "" || expedienteCU.includes(expediente);
                    const cExh = exhorto === "" || exhortoBD.includes(exhorto);
                    const cFec = fechaFiltro === "" || fechaTarea === fechaFiltro;
                    const cTip = tipo === "" || tipoTarea.includes(tipo);
                    const cSub = subtipo === "" || subtipoTarea.includes(subtipo);
                    const cTDi = tipoDir === "" || tipoDirTarea.includes(tipoDir);
                    const cPrio = prioridadFiltro === "" || prioridadBD === prioridadFiltro;

                    const cEst = fEstado === "" || dEstado === fEstado;
                    const cMun = fMunicipio === "" || dMunicipio === fMunicipio;
                    const cNom = fNombreJz === "" || dNombreJz.includes(fNombreJz);
                    const cNum = fNum === "" || dNum === fNum;
                    const cPis = fPiso === "" || dPiso === fPiso;

                    let cEstatus = false;
                    if (filtroEstatus === "todas") cEstatus = true;
                    else if (filtroEstatus === "atrasada") cEstatus = esAtrasada;
                    else if (filtroEstatus === "pendiente") cEstatus = (estadoBD === "pendiente" && !esAtrasada);
                    else if (filtroEstatus === "hecha") cEstatus = (estadoBD === "hecha");

                    // Si cumple los filtros, la metemos a la lista de "Aprobadas"
                    if (cExp && cExh && cFec && cTip && cSub && cTDi && cEst && cMun && cNom && cNum && cPis && cEstatus && cPrio) {
                        filasFiltradasGlobal.push(fila);
                        contador++;
                    }
                });

                const contElement = document.getElementById("contador-tareas");
                if (contElement) contElement.textContent = contador;

                // Como hicimos un nuevo filtro, regresamos a la página 1 y mostramos resultados
                paginaActual = 1;
                mostrarPaginaActual();

            } catch (error) {
                console.error("Error en aplicarFiltros:", error);
            }
        }

        // --- FUNCIONES NUEVAS DE PAGINACIÓN VIRTUAL ---

        function mostrarPaginaActual() {
            // 1. Asegurarnos que todo esté oculto
            filasFiltradasGlobal.forEach(fila => fila.style.display = "none");

            // 2. Calcular qué porción del arreglo mostrar
            const inicio = (paginaActual - 1) * tareasPorPagina;
            const fin = inicio + tareasPorPagina;

            // 3. Extraer solo las filas de esta página y mostrarlas
            const filasAMostrar = filasFiltradasGlobal.slice(inicio, fin);
            filasAMostrar.forEach(fila => {
                fila.style.display = ""; // Quitar el 'none'
            });

            renderizarControlesPaginacion();
        }

        function renderizarControlesPaginacion() {
            const totalTareas = filasFiltradasGlobal.length;
            const totalPaginas = Math.ceil(totalTareas / tareasPorPagina);
            const ul = document.getElementById("controles-paginacion");
            const info = document.getElementById("info-paginacion");

            ul.innerHTML = ""; // Limpiar botones anteriores

            if (totalTareas === 0) {
                info.textContent = "Mostrando 0 resultados";
                return;
            }

            // Texto de información (Ej. "Mostrando 1 al 20 de 100")
            const inicioText = ((paginaActual - 1) * tareasPorPagina) + 1;
            const finText = Math.min(paginaActual * tareasPorPagina, totalTareas);
            info.textContent = `Mostrando ${inicioText} a ${finText} de ${totalTareas} tareas`;

            // Botón Anterior
            const liPrev = document.createElement("li");
            liPrev.className = `page-item ${paginaActual === 1 ? 'disabled' : ''}`;
            liPrev.innerHTML = `<a class="page-link" href="javascript:void(0);" onclick="cambiarPagina(${paginaActual - 1})">Anterior</a>`;
            ul.appendChild(liPrev);

            // Botón Siguiente
            const liNext = document.createElement("li");
            liNext.className = `page-item ${paginaActual === totalPaginas ? 'disabled' : ''}`;
            liNext.innerHTML = `<a class="page-link" href="javascript:void(0);" onclick="cambiarPagina(${paginaActual + 1})">Siguiente</a>`;
            ul.appendChild(liNext);
        }

        function cambiarPagina(nuevaPagina) {
            const totalPaginas = Math.ceil(filasFiltradasGlobal.length / tareasPorPagina);
            if (nuevaPagina >= 1 && nuevaPagina <= totalPaginas) {
                paginaActual = nuevaPagina;
                mostrarPaginaActual();

                // Opcional: Subir el scroll automáticamente al cambiar de página
                document.getElementById('scroll-table').scrollTop = 0;
            }
        }

        // 6. FUNCIÓN CORREGIDA PARA LIMPIAR TODO
        function limpiarFiltros() {
            // Vaciar campos de texto y fechas
            if (document.getElementById('filtroExpediente')) document.getElementById('filtroExpediente').value = '';
            if (document.getElementById('filtroExhorto')) document.getElementById('filtroExhorto').value = '';
            if (document.getElementById('filtroFecha')) document.getElementById('filtroFecha').value = '';

            // Vaciar selects básicos
            if (document.getElementById('filtroTipo')) document.getElementById('filtroTipo').value = '';
            if (document.getElementById('filtroTipoDir')) document.getElementById('filtroTipoDir').value = '';

            // Vaciar y resetear selects del catálogo
            if (document.getElementById('filtroEstadoJz')) document.getElementById('filtroEstadoJz').value = '';

            const municipioSelect = document.getElementById("filtroMunicipioJz");
            if (municipioSelect) {
                municipioSelect.innerHTML = '<option value="">Selecciona un estado</option>';
                municipioSelect.disabled = true;
            }

            const juzgadoSelect = document.getElementById("filtroNombreJz");
            if (juzgadoSelect) {
                juzgadoSelect.innerHTML = '<option value="">Selecciona un municipio</option>';
                juzgadoSelect.disabled = true;
            }

            const numSelect = document.getElementById("filtroNumJz");
            if (numSelect) {
                numSelect.innerHTML = '<option value="">Selecciona juzgado</option>';
                numSelect.disabled = true;
            }

            const pisoSelect = document.getElementById("filtroPisoJz");
            if (pisoSelect) {
                pisoSelect.innerHTML = '<option value="">Selecciona juzgado</option>';
                pisoSelect.disabled = true;
            }

            // Ejecutar el filtro para mostrar todas las tareas de nuevo
            aplicarFiltros();
        }

        // FUNCIÓN DE DESCARGA CON FILTROS APLICADOS
        function descargarConFiltros() {
            const params = new URLSearchParams();

            const expediente = document.getElementById('filtroExpediente')?.value || '';
            const exhorto    = document.getElementById('filtroExhorto')?.value || '';
            const fecha      = document.getElementById('filtroFecha')?.value || '';
            const prioridad  = document.getElementById('filtroPrioridad')?.value || '';
            const tipo       = document.getElementById('filtroTipo')?.value || '';
            const tipoDir    = document.getElementById('filtroTipoDir')?.value || '';
            const estadoJz   = document.getElementById('filtroEstadoJz')?.value || '';
            const municipioJz= document.getElementById('filtroMunicipioJz')?.value || '';
            const nombreJz   = document.getElementById('filtroNombreJz')?.value || '';
            const numJz      = document.getElementById('filtroNumJz')?.value || '';
            const pisoJz     = document.getElementById('filtroPisoJz')?.value || '';

            if (expediente)  params.set('expediente', expediente);
            if (exhorto)     params.set('exhorto', exhorto);
            if (fecha)       params.set('fecha', fecha);
            if (prioridad)   params.set('prioridad', prioridad);
            if (tipo)        params.set('tipo', tipo);
            const subtipo2   = document.getElementById('filtroSubtipo')?.value || '';
            if (subtipo2)    params.set('subtipo', subtipo2);
            if (tipoDir)     params.set('tipo_dir', tipoDir);
            if (estadoJz)    params.set('estado_jz', estadoJz);
            if (municipioJz) params.set('municipio_jz', municipioJz);
            if (nombreJz)    params.set('nombre_jz', nombreJz);
            if (numJz)       params.set('num_jz', numJz);
            if (pisoJz)      params.set('piso_jz', pisoJz);
            // Pasar también el filtro de estatus activo (pestañas)
            if (filtroEstatus && filtroEstatus !== 'todas') params.set('estatus', filtroEstatus);

            const url = '../../app/clients/descargar_tareas.php?' + params.toString();
            window.location.href = url;
        }

        // Inicializar
        window.addEventListener("DOMContentLoaded", () => {
            filtrarTareas("todas");
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Al hacer clic en el botón de validar dirección de cualquier fila
            document.addEventListener('click', function(e) {
                // Buscamos si el clic fue en el botón o en el ícono de adentro
                const btn = e.target.closest('.btn-abrir-modal-dir');

                if (btn) {
                    e.preventDefault();

                    // Extraemos los datos de la fila y los inyectamos en el formulario del Modal
                    document.getElementById('modalDir_id_tarea').value = btn.getAttribute('data-id');
                    document.getElementById('modalDir_calle').value = btn.getAttribute('data-calle');
                    document.getElementById('modalDir_noext').value = btn.getAttribute('data-noext');
                    document.getElementById('modalDir_noint').value = btn.getAttribute('data-noint');
                    document.getElementById('modalDir_colonia').value = btn.getAttribute('data-colonia');
                    document.getElementById('modalDir_cp').value = btn.getAttribute('data-cp');
                    document.getElementById('modalDir_municipio').value = btn.getAttribute('data-municipio');
                    document.getElementById('modalDir_estado').value = btn.getAttribute('data-estado');
                    document.getElementById('modalDir_entre').value = btn.getAttribute('data-entre');
                    document.getElementById('modalDir_coordenadas').value = btn.getAttribute('data-coordenadas');
                    document.getElementById('modalDir_tipodir').value = btn.getAttribute('data-tipodir');
                    document.getElementById('modalDir_referencias').value = btn.getAttribute('data-referencias');

                    // Mostrar el modal usando la API de Bootstrap
                    var modal = new bootstrap.Modal(document.getElementById('modalCompletarDireccion'));
                    modal.show();
                }
            });
        });
    </script>
</main>

<?php
include("../inc/scripts.php");
?>