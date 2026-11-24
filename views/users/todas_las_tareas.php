<?php
require_once("../../config/conexion.php");

session_start();

// ✅ Control de acceso por ROL (en lugar de lista blanca hardcodeada)
// Administradores (rol=1) y supervisores autorizados acceden a esta vista
$_acceso_permitido = isset($_SESSION['rol'], $_SESSION['estado'])
    && (int)$_SESSION['estado'] === 1
    && in_array((int)$_SESSION['rol'], [1, 3, 7, 8]);

if (!$_acceso_permitido) {
    session_unset();
    session_destroy();
    header("Location: ../../index.php");
    exit;
}

// ✅ Verificar reconexión MySQL (previene "MySQL server has gone away")
db_verificar_conexion();
$usuario_sesion = isset($_SESSION['usuario']) ? trim($_SESSION['usuario']) : '';

// OBTENER USUARIOS ACTIVOS PARA EL FILTRO
$usuarios = [];
$stmt_usu = $conexion->prepare(
    "SELECT usuario, CONCAT(nom_u, ' ', apellidop_u, ' ', apellidom_u) AS nombre_completo
     FROM USUARIOS WHERE activo_u = 1 ORDER BY nombre_completo ASC"
);
if ($stmt_usu) {
    $stmt_usu->execute();
    $res_usu = $stmt_usu->get_result();
    while ($fila = $res_usu->fetch_assoc()) {
        $usuarios[] = [
            'usuario' => $fila['usuario'],
            'nombre'  => $fila['nombre_completo']
        ];
    }
    $stmt_usu->close();
}

// CONTAR SOLICITUDES PENDIENTES PARA EL BOTÓN (UX)
$query_count = $conexion->query("SELECT COUNT(*) as total FROM SOLICITUDES_POSPONER_TAREA WHERE estado = 'pendiente'");
$count_pendientes = $query_count ? (int)$query_count->fetch_assoc()['total'] : 0;

// TODAS LAS TAREAS DEL SISTEMA
$query_todas_tareas = $conexion->query("
  SELECT
    t.id_tarea, t.expediente_cu, t.descripcion_tarea, t.estatus_tarea, t.prioridad_tarea,
    t.tipo_tarea, t.subtipo_tarea, t.juzgado_tarea, t.expediente_juzgado, t.numero_exhorto, t.fecha_tarea,
    t.usuario_ingreso, CONCAT(ui.nom_u, ' ', ui.apellidop_u, ' ', ui.apellidom_u) AS nombre_usuario_ingreso,
    t.usuario_asignado_a_tarea, CONCAT(ua.nom_u, ' ', ua.apellidop_u, ' ', ua.apellidom_u) AS nombre_asignado,
    t.comentarios_tarea, t.id_juzgado_fk, t.secretaria, t.fecha_ultima_publicacion,
    td.coordenadas, td.referencias, td.tipo_dir,
    cj.estado_juzgado, cj.municipio_juzgado, cj.num_juzgado, cj.num_piso,
    CONCAT_WS(', ',
      NULLIF(TRIM(CONCAT_WS(' ', td.calle, td.no_exterior, IF(td.no_interior != '', CONCAT('Int.', td.no_interior), NULL))), ''),
      NULLIF(TRIM(td.colonia), ''),
      IF(td.cp != '', CONCAT('C.P. ', td.cp), NULL),
      NULLIF(TRIM(td.municipio_alcaldia), ''),
      NULLIF(TRIM(td.estado), '')
    ) AS direccion_completa
  FROM TAREAS t
  LEFT JOIN USUARIOS ua ON t.usuario_asignado_a_tarea = ua.usuario
  LEFT JOIN USUARIOS ui ON t.usuario_ingreso = ui.usuario
  LEFT JOIN TAREAS_DIRECCIONES td ON t.id_tarea = td.id_tarea_fk
  LEFT JOIN CATALOGO_JUZGADOS cj ON t.id_juzgado_fk = cj.id_juzgado
  ORDER BY FIELD(IFNULL(t.prioridad_tarea, 'Normal'), 'Alta', 'Media', 'Normal', 'Baja'), t.fecha_tarea ASC
");

$todas_las_tareas = [];
if ($query_todas_tareas) {
    while ($row = $query_todas_tareas->fetch_assoc()) {
        $todas_las_tareas[] = $row;
    }
} else {
    error_log('[todas_las_tareas.php] Query principal falló: ' . $conexion->error);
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

    /* Clase para paginación */
    .page-item.active .page-link {
        background-color: #1f3b73;
        border-color: #1f3b73;
    }
</style>

<main class="w-100 m-auto container-fluid">
    <br>
    <section class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Administración General de Tareas</h1>
            <a href="mis_tareas.php" class="btn btn-secondary">← Volver a Mis Tareas</a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header bg-formal-blue">
                <h5 class="mb-0">Filtros Avanzados</h5>
            </div>
            <div class="card-body">
                <form id="filtros-tareas" class="row g-3">

                    <div class="col-12 col-md-2">
                        <label for="filtroModalExpediente" class="form-label">Expediente CAHM</label>
                        <input type="text" class="form-control" id="filtroModalExpediente" placeholder="Ingrese exp...">
                    </div>

                    <div class="col-12 col-md-2">
                        <label for="filtroModalExhorto" class="form-label">No. Exhorto</label>
                        <input type="text" class="form-control" id="filtroModalExhorto" placeholder="Buscar exhorto...">
                    </div>

                    <div class="col-12 col-md-2">
                        <label for="filtroModalFecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control" id="filtroModalFecha">
                    </div>
                    
                    <div class="col-12 col-md-2">
                        <label for="filtroModalPrioridad" class="form-label">Prioridad</label>
                        <select class="form-select" id="filtroModalPrioridad">
                            <option value="">Todas</option>
                            <option value="alta">Alta</option>
                            <option value="media">Media</option>
                            <option value="normal">Normal</option>
                            <option value="baja">Baja</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="filtroModalTipo" class="form-label">Tipo de Tarea</label>
                        <select class="form-select" id="filtroModalTipo">
                            <option value="">Todas</option>
                            <option value="Presencial">Presencial</option>
                            <option value="Remota/En línea">Remota/En línea</option>
                            <option value="Confirmar Direc">Confirmar Dirección</option>
                            <option value="Seguimiento de Pago">Seguimiento de Pago</option>
                        </select>
                    </div>
<div class="col-12 col-md-2">
                        <label for="filtroModalSubtipo" class="form-label">Sub-tipo de tarea</label>
                        <select class="form-select" id="filtroModalSubtipo">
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
                    <div class="col-12 col-md-2">
                        <label for="filtroModalTipoDir" class="form-label">Tipo de Dirección</label>
                        <select class="form-select" id="filtroModalTipoDir">
                            <option value="">Todas</option>
                            <option value="Domicilio particular">Domicilio particular</option>
                            <option value="Trabajo">Trabajo / Empleo</option>
                            <option value="Comercio propio">Comercio propio / PYME</option>
                            <option value="Aval">Aval / Referencia</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="filtroModalEstatus" class="form-label">Estatus</label>
                        <select class="form-select" id="filtroModalEstatus">
                            <option value="">Todos</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="hecha">Hecha</option>
                            <option value="atrasada">Atrasada</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-2 mt-3 mt-md-0">
                        <label for="filtroModalUsuario" class="form-label">Usuario asignado</label>
                        <select class="form-select" id="filtroModalUsuario">
                            <option value="">Todos</option>
                            <?php foreach ($usuarios as $u): ?>
                                <option value="<?= htmlspecialchars(strtolower($u['usuario'])) ?>"><?= htmlspecialchars($u['nombre']) ?></option>
                            <?php endforeach; ?>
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

                    <div class="col-12 d-flex flex-column flex-md-row justify-content-between mt-4 border-top pt-3 gap-3">
                        <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])): ?>
                        <button type="button" class="btn btn-warning fw-bold text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#modalGestionarSolicitudes">
                            <i class="bi bi-envelope-paper"></i> Gestionar Solicitudes
                            <?php if ($count_pendientes > 0): ?>
                                <span class="badge bg-danger ms-1 px-2 rounded-pill"><?= $count_pendientes ?></span>
                            <?php endif; ?>
                        </button>
                        <?php endif; ?>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-secondary shadow-sm" onclick="limpiarFiltros()"><i class="bi bi-eraser"></i> Limpiar Filtros</button>
                            <button type="button" id="btn-descargar-tareas" class="btn btn-success shadow-sm" onclick="descargarConFiltros()">
                                <i class="bi bi-file-earmark-excel"></i> Descargar Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-formal-blue d-flex justify-content-between align-items-center py-2 px-4 rounded-top">
                <h5 class="mb-0 d-flex align-items-center">
                    Todas las Tareas del Sistema
                </h5>
                <span class="badge bg-light text-dark fs-6" id="contador-tareas">0</span>
            </div>

            <div class="card-body p-0">
                <div id="scroll-top" class="overflow-auto" style="height: 20px;"></div>

                <div id="scroll-table" class="table-responsive" style="max-height: 600px; overflow: auto;">
                    <table class="table table-bordered table-hover table-striped mb-0" id="tabla-todas-tareas">
                        <thead class="bg-formal-blue text-white">
                            <tr>
                                <th>No. Tarea</th>
                                <th>Prioridad</th>
                                <th>Descripción</th>
                                <th>Tipo</th>
                                <th>Sub-tipo</th>
                                <th>Juzgado <button type="button" class="btn btn-sm btn-outline-light ms-1 border-0 p-0" onclick="ordenarTareas('numero')" title="Ordenar por No. de Juzgado">⇅</button></th>
                                <th>Secretaría</th>
                                <th>Exp. Juzgado / Exhorto</th>
                                <th>Fecha <button type="button" class="btn btn-sm btn-outline-light ms-1 border-0 p-0" onclick="ordenarTareas('fecha')">⇅</button></th>
                                <th>Última Publicación</th>
                                <th>Detalles de Visita</th>
                                <th>Asignado por</th>
                                <th>Asignado a</th>
                                <th>Comentarios</th>
                                <th>Estatus</th>
                                <th style="text-align:center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($todas_las_tareas)): ?>
                                <tr>
                                    <td colspan="12" class="text-center py-4">No hay tareas registradas en el sistema.</td>
                                </tr>
                                <?php else: foreach ($todas_las_tareas as $t):
                                    // Sincronización de zona horaria y cálculo de estatus
                                    date_default_timezone_set('America/Mexico_City');
                                    $estatus_bd = strtolower(trim($t['estatus_tarea']));
                                    $fecha_limpia = substr(trim($t['fecha_tarea']), 0, 10);
                                    $today = date("Y-m-d");

                                    $es_atrasada = ($estatus_bd !== 'hecha' && $fecha_limpia !== "" && $fecha_limpia < $today);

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
                                        data-usuario="<?php echo htmlspecialchars(strtolower($t['usuario_asignado_a_tarea'])); ?>"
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
                                                <div class="mt-2"><span class="badge bg-light text-secondary border">Sin registro de piso/número</span></div>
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
                                                    <a href="https://maps.google.com/?q=<?php echo urlencode($t['coordenadas']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1" title="Ver en Maps"><i class="bi bi-geo-alt-fill"></i> Ver Mapa</a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <div class="text-center"><span class="badge bg-light text-secondary border">No requiere visita</span></div>
                                            <?php endif; ?>
                                        </td>

                                        <td><span class="badge bg-light text-dark border"><i class="bi bi-person-fill"></i> <?php echo htmlspecialchars($t['nombre_usuario_ingreso']); ?></span></td>
                                        <td><span class="badge bg-light text-primary border"><i class="bi bi-person-fill"></i> <?php echo htmlspecialchars($t['nombre_asignado']); ?></span></td>
                                        <td style="min-width: 200px;"><?php echo htmlspecialchars($t['comentarios_tarea']); ?></td>

                                        <td class="text-center"><span class="badge <?php echo $clase; ?>"><?php echo $texto_badge; ?></span></td>

                                        <td class="text-center" style="min-width: 150px;">
                                            <div class="d-flex flex-column align-items-center gap-2">
                                                <form action="../../views/clients/datos_personales.php" method="get">
                                                    <input type="hidden" name="expediente" value="<?php echo htmlspecialchars($t['expediente_cu']); ?>">
                                                    <input type="hidden" name="buscar" value="Buscar">
                                                    <input type="hidden" name="expediente_interno" value="<?php echo htmlspecialchars($t['expediente_cu']); ?>">
                                                    <button type="submit" class="btn btn-outline-primary btn-sm px-3 w-100">Exp: <?php echo htmlspecialchars($t['expediente_cu']); ?></button>
                                                </form>

                                                <?php
                                                $es_asignado = (!empty($usuario_sesion) && strcasecmp(trim($t['usuario_asignado_a_tarea']), $usuario_sesion) === 0);
                                                $es_admin = (isset($_SESSION['rol']) && (int)$_SESSION['rol'] === 1);
                                                if ($estatus_bd !== 'hecha' && ($es_asignado || $es_admin)): ?>
                                                    <div class="dropdown">
                                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle px-3 w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">Calificar</button>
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

                                                <?php if (in_array((int)$_SESSION['rol'], [1, 7])) { ?>
                                                    <form action="../clients/editar_tarea.php" method="GET" class="w-100">
                                                        <input type="hidden" name="id_tarea" value="<?php echo $t['id_tarea']; ?>">
                                                        <button type="submit" class="btn btn-primary btn-sm px-3 w-100">Editar</button>
                                                    </form>

                                                    <form action="../../app/clients/eliminar_tarea.php" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta tarea? Esta acción no se puede deshacer.');" class="w-100">
                                                        <input type="hidden" name="id_tarea" value="<?php echo $t['id_tarea']; ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm px-3 w-100">Eliminar</button>
                                                    </form>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                            <?php endforeach;
                            endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light">
                <span id="info-paginacion" class="text-muted small fw-bold"></span>
                <ul class="pagination pagination-sm mb-0 shadow-sm" id="controles-paginacion">
                </ul>
            </div>

        </div>

        <div class="modal fade" id="modalGestionarSolicitudes" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-formal-blue text-white">
                        <h5 class="modal-title"><i class="bi bi-calendar-x"></i> Gestionar Solicitudes de Posponer</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body bg-light">
                        <div class="table-responsive bg-white rounded shadow-sm border">
                            <table class="table table-bordered table-hover mb-0">
                                <thead class="bg-secondary text-white text-center align-middle">
                                    <tr>
                                        <th>ID Tarea</th>
                                        <th>Expediente</th>
                                        <th>Usuario Solicita</th>
                                        <th>Nueva Fecha</th>
                                        <th>Motivo</th>
                                        <th>Fecha Solicitud</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="align-middle">
                                    <?php
                                    // Cambiamos INNER JOIN por LEFT JOIN para que no se oculten las solicitudes de tareas eliminadas
                                    $sql_pendientes = "
                                            SELECT s.*, t.expediente_cu
                                            FROM SOLICITUDES_POSPONER_TAREA s
                                            LEFT JOIN TAREAS t ON s.id_tarea = t.id_tarea
                                            WHERE s.estado = 'pendiente'
                                            ORDER BY s.fecha_solicitud DESC";

                                    $res_pendientes = mysqli_query($conexion, $sql_pendientes);

                                    if (mysqli_num_rows($res_pendientes) == 0) {
                                        echo "<tr><td colspan='7' class='text-center py-4 text-muted'>No hay solicitudes pendientes en este momento.</td></tr>";
                                    } else {
                                        while ($sol = mysqli_fetch_assoc($res_pendientes)) {

                                            // Validamos si la tarea principal sigue existiendo o ya fue borrada
                                            if (!empty($sol['expediente_cu'])) {
                                                $expediente_mostrar = "<span class='text-primary fw-bold'>" . htmlspecialchars($sol['expediente_cu']) . "</span>";
                                            } else {
                                                $expediente_mostrar = "<span class='badge bg-danger'>Tarea Eliminada</span>";
                                            }

                                            echo "<tr>";
                                            echo "<td class='text-center fw-bold'>{$sol['id_tarea']}</td>";
                                            echo "<td class='text-center'>{$expediente_mostrar}</td>";
                                            echo "<td><i class='bi bi-person-circle text-muted'></i> " . htmlspecialchars($sol['usuario_solicita']) . "</td>";
                                            echo "<td class='text-center text-nowrap'>" . htmlspecialchars($sol['nueva_fecha']) . "</td>";
                                            echo "<td><small>" . nl2br(htmlspecialchars($sol['motivo'])) . "</small></td>";
                                            echo "<td class='text-center text-nowrap'><small class='text-muted'>{$sol['fecha_solicitud']}</small></td>";
                                            echo "<td class='text-center'>
                                                    <div class='d-flex justify-content-center gap-2'>";

                                            // Botón Aprobar (Solo si la tarea existe y no es huérfana)
                                            if (!empty($sol['expediente_cu'])) {
                                                echo "  <form method='POST' action='../../app/clients/procesar_solicitud.php' class='m-0'>
                                                            <input type='hidden' name='id_solicitud' value='{$sol['id_tar_pos']}'>
                                                            <input type='hidden' name='accion' value='aprobar'>
                                                            <button type='submit' class='btn btn-success fw-bold shadow-sm'>
                                                                <i class='bi bi-check-circle me-1'></i> Aprobar
                                                            </button>
                                                        </form>";
                                            }

                                            // Botón Rechazar / Limpiar (Siempre se muestra para poder limpiar la tabla)
                                            echo "      <form method='POST' action='../../app/clients/procesar_solicitud.php' class='m-0'>
                                                            <input type='hidden' name='id_solicitud' value='{$sol['id_tar_pos']}'>
                                                            <input type='hidden' name='accion' value='rechazar'>
                                                            <button type='submit' class='btn btn-danger fw-bold shadow-sm'>
                                                                <i class='bi bi-x-circle me-1'></i> Rechazar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>



    <script>
        // Sincronización del Scroll Horizontal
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
        // LÓGICA DE CATÁLOGO DINÁMICO (Carga en Cascada)
        document.addEventListener("DOMContentLoaded", function() {
            const estadoSelect = document.getElementById("filtroEstadoJz");
            const municipioSelect = document.getElementById("filtroMunicipioJz");
            const juzgadoSelect = document.getElementById("filtroNombreJz");
            const numSelect = document.getElementById("filtroNumJz");
            const pisoSelect = document.getElementById("filtroPisoJz");

            // Eventos para filtrar en tiempo real
            document.querySelectorAll('#filtros-tareas input, #filtros-tareas select').forEach(element => {
                element.addEventListener('change', aplicarFiltros);
                if (element.tagName === 'INPUT') element.addEventListener('keyup', aplicarFiltros);
            });

            if (estadoSelect) {
                fetch("../../app/clients/get_estados.php")
                    .then(res => res.json())
                    .then(estados => {
                        estadoSelect.innerHTML = '<option value="">Todos</option>';
                        estados.forEach(estado => {
                            estadoSelect.innerHTML += `<option value="${estado}">${estado}</option>`;
                        });
                    }).catch(err => console.log("Catálogo de estados no encontrado."));

                estadoSelect.addEventListener("change", function() {
                    resetSelect(municipioSelect, "Selecciona un estado");
                    resetSelect(juzgadoSelect, "Selecciona un municipio");
                    resetSelect(numSelect, "Selecciona juzgado");
                    resetSelect(pisoSelect, "Selecciona juzgado");

                    if (this.value) {
                        municipioSelect.disabled = false;
                        municipioSelect.innerHTML = '<option value="">Cargando...</option>';
                        fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(this.value)}`)
                            .then(res => res.json())
                            .then(municipios => {
                                municipioSelect.innerHTML = '<option value="">Todos</option>';
                                municipios.forEach(m => {
                                    municipioSelect.innerHTML += `<option value="${m}">${m}</option>`;
                                });
                            });
                    }
                });
            }

            if (municipioSelect) {
                municipioSelect.addEventListener("change", function() {
                    resetSelect(juzgadoSelect, "Selecciona un municipio");
                    resetSelect(numSelect, "Selecciona juzgado");
                    resetSelect(pisoSelect, "Selecciona juzgado");

                    if (this.value) {
                        juzgadoSelect.disabled = false;
                        juzgadoSelect.innerHTML = '<option value="">Cargando...</option>';
                        fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estadoSelect.value)}&municipio=${encodeURIComponent(this.value)}`)
                            .then(res => res.json())
                            .then(juzgados => {
                                juzgadoSelect.innerHTML = '<option value="">Todos</option>';
                                juzgados.forEach(j => {
                                    juzgadoSelect.innerHTML += `<option value="${j.nombre}">${j.nombre}</option>`;
                                });
                            });
                    }
                });
            }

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
    </script>

    <script>
        // VARIABLES GLOBALES PARA PAGINACIÓN Y FILTRADO
        let paginaActual = 1;
        const tareasPorPagina = 20;
        let filasFiltradasGlobal = [];
        let ordenActual = {
            campo: '',
            ascendente: true
        };

        function limpiarTexto(texto) {
            if (!texto) return "";
            return String(texto).normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
        }

        function ordenarTareas(campo) {
            console.log("Ordenando por:", campo);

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

            // 3. LA MAGIA: Mover las filas físicamente en el HTML
            if (filasFiltradasGlobal.length > 0) {
                // Detecta automáticamente el cuerpo de la tabla
                const tbody = filasFiltradasGlobal[0].parentNode;
                filasFiltradasGlobal.forEach(fila => tbody.appendChild(fila));
            }

            // 4. Repaginar para mostrar los cambios
            paginaActual = 1;
            mostrarPaginaActual();
        }

        function aplicarFiltros() {
            try {
                const expediente = limpiarTexto(document.getElementById('filtroModalExpediente')?.value);
                const exhorto = limpiarTexto(document.getElementById('filtroModalExhorto')?.value);
                const fechaFiltro = document.getElementById('filtroModalFecha')?.value || "";
                const tipo = limpiarTexto(document.getElementById('filtroModalTipo')?.value);
                const subtipo = limpiarTexto(document.getElementById('filtroModalSubtipo')?.value);
                const tipoDir = limpiarTexto(document.getElementById('filtroModalTipoDir')?.value);
                const estatusFiltro = limpiarTexto(document.getElementById('filtroModalEstatus')?.value);
                const usuario = limpiarTexto(document.getElementById('filtroModalUsuario')?.value);

                const fEstado = limpiarTexto(document.getElementById('filtroEstadoJz')?.value);
                const fMunicipio = limpiarTexto(document.getElementById('filtroMunicipioJz')?.value);
                const fNombreJz = limpiarTexto(document.getElementById('filtroNombreJz')?.value);
                const fNum = limpiarTexto(document.getElementById('filtroNumJz')?.value);
                const fPiso = limpiarTexto(document.getElementById('filtroPisoJz')?.value);
                const prioridadFiltro = limpiarTexto(document.getElementById('filtroModalPrioridad')?.value);

                filasFiltradasGlobal = [];
                let contador = 0;

                const d = new Date();
                const hoyStr = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

                document.querySelectorAll("#tabla-todas-tareas tbody tr[data-status]").forEach(fila => {
                    if (fila.cells.length < 5) return;

                    fila.style.display = "none";

                    // Extracción segura del expediente
                    const inputExp = fila.querySelector("input[name='expediente']");
                    const expedienteCU = limpiarTexto(inputExp ? inputExp.value : fila.cells[4].innerText);

                    const exhortoBD = limpiarTexto(fila.getAttribute("data-exhorto"));
                    const fechaTarea = (fila.getAttribute("data-fecha") || "").trim().substring(0, 10);
                    const tipoTarea = limpiarTexto(fila.getAttribute("data-tipo"));
                    const subtipoTarea = limpiarTexto(fila.getAttribute("data-subtipo"));
                    const tipoDirTarea = limpiarTexto(fila.getAttribute("data-tipodir"));
                    const usuarioTarea = limpiarTexto(fila.getAttribute("data-usuario"));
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
                    const cUsu = usuario === "" || usuarioTarea.includes(usuario);
                    const cPrio = prioridadFiltro === "" || prioridadBD === prioridadFiltro;

                    const cEst = fEstado === "" || dEstado === fEstado;
                    const cMun = fMunicipio === "" || dMunicipio === fMunicipio;
                    const cNom = fNombreJz === "" || dNombreJz.includes(fNombreJz);
                    const cNum = fNum === "" || dNum === fNum;
                    const cPis = fPiso === "" || dPiso === fPiso;

                    let cEstatus = false;
                    if (estatusFiltro === "") cEstatus = true;
                    else if (estatusFiltro === "atrasada") cEstatus = esAtrasada;
                    else if (estatusFiltro === "pendiente") cEstatus = (estadoBD === "pendiente" && !esAtrasada);
                    else if (estatusFiltro === "hecha") cEstatus = (estadoBD === "hecha");

                    if (cExp && cExh && cFec && cTip && cSub && cTDi && cUsu && cEst && cMun && cNom && cNum && cPis && cEstatus && cPrio) {
                        filasFiltradasGlobal.push(fila);
                        contador++;
                    }
                });

                const contElement = document.getElementById("contador-tareas");
                if (contElement) contElement.textContent = contador;

                paginaActual = 1;
                mostrarPaginaActual();

            } catch (error) {
                console.error("Error en aplicarFiltros:", error);
            }
        }

        // FUNCIONES DE PAGINACIÓN
        function mostrarPaginaActual() {
            // Asegurarnos que todo esté oculto (limpieza del DOM)
            const tbody = document.querySelector("#tabla-todas-tareas tbody");
            Array.from(tbody.children).forEach(tr => {
                if (tr.hasAttribute('data-status')) tr.style.display = "none";
            });

            const inicio = (paginaActual - 1) * tareasPorPagina;
            const fin = inicio + tareasPorPagina;

            const filasAMostrar = filasFiltradasGlobal.slice(inicio, fin);
            filasAMostrar.forEach(fila => {
                fila.style.display = "";
            });

            renderizarControlesPaginacion();
        }

        function renderizarControlesPaginacion() {
            const totalTareas = filasFiltradasGlobal.length;
            const totalPaginas = Math.ceil(totalTareas / tareasPorPagina);
            const ul = document.getElementById("controles-paginacion");
            const info = document.getElementById("info-paginacion");

            ul.innerHTML = "";

            if (totalTareas === 0) {
                info.textContent = "Mostrando 0 resultados";
                return;
            }

            const inicioText = ((paginaActual - 1) * tareasPorPagina) + 1;
            const finText = Math.min(paginaActual * tareasPorPagina, totalTareas);
            info.textContent = `Mostrando ${inicioText} a ${finText} de ${totalTareas} tareas`;

            const liPrev = document.createElement("li");
            liPrev.className = `page-item ${paginaActual === 1 ? 'disabled' : ''}`;
            liPrev.innerHTML = `<a class="page-link" href="javascript:void(0);" onclick="cambiarPagina(${paginaActual - 1})">Anterior</a>`;
            ul.appendChild(liPrev);

            // Mostrar maximo 5 botones de números para no saturar si hay 100 páginas
            let maxBotones = 5;
            let inicioBoton = Math.max(1, paginaActual - Math.floor(maxBotones / 2));
            let finBoton = Math.min(totalPaginas, inicioBoton + maxBotones - 1);

            if (finBoton - inicioBoton + 1 < maxBotones) {
                inicioBoton = Math.max(1, finBoton - maxBotones + 1);
            }

            for (let i = inicioBoton; i <= finBoton; i++) {
                const liNum = document.createElement("li");
                liNum.className = `page-item ${paginaActual === i ? 'active' : ''}`;
                liNum.innerHTML = `<a class="page-link" href="javascript:void(0);" onclick="cambiarPagina(${i})">${i}</a>`;
                ul.appendChild(liNum);
            }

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
                document.getElementById('scroll-table').scrollTop = 0;
            }
        }

        function limpiarFiltros() {
            document.querySelectorAll('#filtros-tareas input, #filtros-tareas select').forEach(element => {
                element.value = '';
            });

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

            aplicarFiltros();
        }

        // FUNCIÓN DE DESCARGA CON FILTROS APLICADOS
        function descargarConFiltros() {
            const params = new URLSearchParams();

            const expediente = document.getElementById('filtroModalExpediente')?.value || '';
            const exhorto    = document.getElementById('filtroModalExhorto')?.value || '';
            const fecha      = document.getElementById('filtroModalFecha')?.value || '';
            const prioridad  = document.getElementById('filtroModalPrioridad')?.value || '';
            const tipo       = document.getElementById('filtroModalTipo')?.value || '';
            const tipoDir    = document.getElementById('filtroModalTipoDir')?.value || '';
            const estatus    = document.getElementById('filtroModalEstatus')?.value || '';
            const usuario    = document.getElementById('filtroModalUsuario')?.value || '';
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
            const subtipo2   = document.getElementById('filtroModalSubtipo')?.value || '';
            if (subtipo2)    params.set('subtipo', subtipo2);
            if (tipoDir)     params.set('tipo_dir', tipoDir);
            if (estatus)     params.set('estatus', estatus);
            if (usuario)     params.set('usuario', usuario);
            if (estadoJz)    params.set('estado_jz', estadoJz);
            if (municipioJz) params.set('municipio_jz', municipioJz);
            if (nombreJz)    params.set('nombre_jz', nombreJz);
            if (numJz)       params.set('num_jz', numJz);
            if (pisoJz)      params.set('piso_jz', pisoJz);

            const url = '../../app/clients/descargar_todas_tareas.php?' + params.toString();
            window.location.href = url;
        }

        // Inicializar al cargar la página
        window.addEventListener("DOMContentLoaded", () => {
            aplicarFiltros();
        });
    </script>
</main>

<?php
include("../inc/scripts.php");
?>