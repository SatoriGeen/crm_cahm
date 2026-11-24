<?php
// Evitamos warnings visuales en producción, pero mantenemos registro de errores
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once("../../config/conexion.php");

// --- CORRECCIÓN CRÍTICA DE ID ---
$id_cuenta_consulta = 0;

if (isset($id) && !empty($id)) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $id);
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $_GET['id']);
}

// Variables para pre-llenado (inicializadas vacías)
$pre_expediente = "";
$pre_usuario = "";
$pre_estado = "";
$pre_municipio = "";
$pre_id_juzgado = "";
$pre_nombre_juzgado = "";
$pre_secretaria = "";
$pre_fecha_pub = "";
$asignar_usuario_default = "";

if ($id_cuenta_consulta != 0) {
    $sql_last = "SELECT 
                    T.expediente_juzgado, 
                    T.numero_exhorto, /* <-- NUEVO CAMPO AGREGADO */
                    T.usuario_asignado_a_tarea, 
                    T.id_juzgado_fk,
                    T.expediente_cu,
                    T.secretaria, 
                    T.fecha_ultima_publicacion,
                    C.estado_juzgado, 
                    C.municipio_juzgado,
                    C.juzgado_asignado 
                 FROM TAREAS T
                 LEFT JOIN CATALOGO_JUZGADOS C ON T.id_juzgado_fk = C.id_juzgado
                 WHERE T.id_cuenta = '$id_cuenta_consulta' 
                 ORDER BY T.id_tarea DESC 
                 LIMIT 1";

    $res_last = mysqli_query($conexion, $sql_last);

    if ($res_last && mysqli_num_rows($res_last) > 0) {
        $last_task = mysqli_fetch_assoc($res_last);

        $pre_expediente = $last_task['expediente_juzgado'] ?? '';
        $pre_numero_exhorto = $last_task['numero_exhorto'] ?? ''; /* <-- NUEVA VARIABLE */
        $pre_expediente_cu = $last_task['expediente_cu'] ?? '';
        $pre_usuario = $last_task['usuario_asignado_a_tarea'] ?? '';

        $pre_secretaria = $last_task['secretaria'] ?? '';
        $pre_fecha_pub = $last_task['fecha_ultima_publicacion'] ?? '';

        if (!empty($pre_usuario)) {
            $asignar_usuario_default = "Sí";
        }

        $pre_id_juzgado = $last_task['id_juzgado_fk'] ?? '';
        $pre_estado = $last_task['estado_juzgado'] ?? '';
        $pre_municipio = $last_task['municipio_juzgado'] ?? '';
        $pre_nombre_juzgado = $last_task['juzgado_asignado'] ?? '';
    }
}

// Obtener usuarios
$usuarios = [];
$sql_u = "SELECT usuario, CONCAT(nom_u, ' ', apellidop_u, ' ', apellidom_u) AS nombre_completo 
        FROM USUARIOS 
        WHERE activo_u
        ORDER BY nombre_completo ASC";
$resultado_u = mysqli_query($conexion, $sql_u);

if ($resultado_u && mysqli_num_rows($resultado_u) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado_u)) {
        $usuarios[] = [
            'usuario' => $fila['usuario'],
            'nombre' => $fila['nombre_completo']
        ];
    }
}
?>

<div class="modal fade modal-xl" id="tareas" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <form class="modal-content" action="../../app/clients/agrega_tareas.php?id=<?= urlencode($id_cuenta_consulta); ?>" method="post">

            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">
                    Registrar tarea - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- ID de la tarea previa para vincular en bitácora -->
                <input type="hidden" name="tarea_previa_id" id="tarea_previa_id" value="">

                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label mt-4">Tipo tarea</label>
                        <select name="tipo_tarea" id="tipo_tarea_select" class="form-select" required>
                            <option value="">Selecciona</option>
                            <option value="Presencial">Presencial</option>
                            <option value="Remota/En línea">Remota/En línea</option>
                            <option value="Confirmar Dirección">Confirmar Dirección</option>
                            <option value="Seguimiento de Pago">Seguimiento de Pago</option>
                        </select>

                        <!-- Sub-tipo dinámico según el tipo de tarea -->
                        <div id="divSubtipo" style="display:none; margin-top:12px;">
                            <label class="form-label">Sub-tipo de tarea</label>
                            <select name="subtipo_tarea" id="subtipo_tarea_select" class="form-select">
                                <option value="">Selecciona sub-tipo...</option>
                            </select>
                            <!-- Input libre para "Otro" -->
                            <input type="text" id="subtipo_otro_input" class="form-control mt-2"
                                   placeholder="Especifica el sub-tipo..." style="display:none;"
                                   autocomplete="off">
                        </div>

                        <div id="divDireccion" style="display: none; background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 15px; border: 1px solid #dee2e6;">
                            <h6 class="mb-3 text-primary">Detalles de la Dirección a Confirmar</h6>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Calle</label>
                                    <input type="text" class="form-control dir-required" name="calle" id="input_calle" placeholder="Nombre de la calle">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">No. Ext.</label>
                                    <input type="text" class="form-control dir-required" name="no_exterior" placeholder="Ej. 123, Mz 4, Lt 2">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">No. Int.</label>
                                    <input type="text" class="form-control" name="no_interior" placeholder="">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Colonia</label>
                                    <input type="text" class="form-control dir-required" name="colonia">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">C.P.</label>
                                    <input type="text" class="form-control dir-required" name="cp" maxlength="5">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Municipio/Alcaldía</label>
                                    <input type="text" class="form-control dir-required" name="municipio_alcaldia">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Estado</label>
                                    <input type="text" class="form-control dir-required" name="estado">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Entre calles</label>
                                    <input type="text" class="form-control" name="entre_calles" placeholder="Ej. Calle 1 y Calle 2">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Coordenadas</label>
                                    <input type="text" class="form-control" name="coordenadas" placeholder="Ej. 19.432608, -99.133209">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipo de dirección</label>
                                    <select name="tipo_dir" class="form-select dir-required">
                                        <option value="">Selecciona</option>
                                        <option value="Domicilio particular">Domicilio particular</option>
                                        <option value="Trabajo">Trabajo / Empleo</option>
                                        <option value="Comercio propio">Comercio propio / PYME</option>
                                        <option value="Aval">Aval / Referencia</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Referencias</label>
                                    <textarea class="form-control" name="referencias" rows="2" placeholder="Color de fachada, portón, negocios cercanos..."></textarea>
                                </div>
                            </div>
                        </div><!-- /divDireccion -->
                    </div><!-- /col tipo_tarea -->
                    <div class="col-auto mb-3" style="min-width:160px;">
                        <label class="form-label mt-4">Prioridad</label>
                        <select name="prioridad_tarea" class="form-select" required>
                            <option value="">Selecciona</option>
                            <option value="Alta">Alta</option>
                            <option value="Media">Media</option>
                            <option value="Normal">Normal</option>
                            <option value="Baja">Baja</option>
                        </select>
                    </div>
                </div><!-- /row tipo+prioridad -->

                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label mt-4">Descripción tarea</label>
                        <input type="text" class="form-control" name="descripcion_tarea" minlength="1" maxlength="255" placeholder="Ingrese la descripción" required autocomplete="off">
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">Expediente</label>
                        <input type="text" class="form-control" name="expediente_juzgado"
                            value="<?= htmlspecialchars($pre_expediente); ?>"
                            minlength="1" maxlength="30" placeholder="Ingresa el expediente" autocomplete="off">
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">No. Exhorto</label>
                        <input type="text" class="form-control" name="numero_exhorto"
                            value="<?= htmlspecialchars($pre_numero_exhorto ?? ''); ?>"
                            minlength="1" maxlength="50" placeholder="Ingresa el exhorto" autocomplete="off">
                    </div>
                    <div class="col mb-3">
                        <label class="form-label mt-4">Fecha a realizar</label>
                        <input type="date" class="form-control" name="fecha_tarea" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label mt-2">Secretaría / Mesa</label>
                        <select id="select-secretaria" class="form-select" name="secretaria">
                            <option value="">Selecciona un estado primero</option>
                        </select>
                        <input type="text" class="form-control mt-2" id="input-secretaria-otro"
                            placeholder="Especifique la secretaría" style="display: none;" autocomplete="off">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label mt-2">Fecha última publicación</label>
                        <input type="date" class="form-control" name="fecha_ultima_publicacion"
                            value="<?= htmlspecialchars($pre_fecha_pub); ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Estado</label>
                        <select id="select-estado" class="form-select">
                            <option value="">Cargando...</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Municipio</label>
                        <select id="select-municipio" class="form-select" disabled>
                            <option value="">Selecciona un estado primero</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Juzgado</label>
                        <select name="juzgado_tarea_id" id="select-juzgado" class="form-select" disabled>
                            <option value="">Selecciona un municipio primero</option>
                        </select>

                        <input type="hidden" name="nombre_juzgado_texto" id="nombre_juzgado_texto" value="<?= htmlspecialchars($pre_nombre_juzgado) ?>">
                    </div>
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">¿Asignar usuario?</label>
                    <select name="asignar_usuario" id="procesoMost" class="form-select">
                        <option value="">Selecciona</option>
                        <option value="Sí" <?= ($asignar_usuario_default == 'Sí') ? 'selected' : '' ?>>Sí</option>
                        <option value="No">No</option>
                    </select>
                </div>

                <div id="siEleccion" style="display: <?= ($asignar_usuario_default == 'Sí') ? 'block' : 'none' ?>;">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Usuario</label>
                            <select name="usuario_asignado_a_tarea" id="usuario_asignado_select" class="form-select">
                                <option value="">Selecciona</option>
                                <?php foreach ($usuarios as $u): ?>
                                    <option value="<?= htmlspecialchars($u['usuario']) ?>"
                                        <?= ($u['usuario'] == $pre_usuario) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($u['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                </div>

                <div class="modal-footer">
                    <button type="reset" class="btn btn-warning">Limpiar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectProceso = document.getElementById('procesoMost');
        const divSiEleccion = document.getElementById('siEleccion');
        const selectUsuario = document.getElementById('usuario_asignado_select');

        function toggleUsuario() {
            if (selectProceso.value === 'Sí') {
                divSiEleccion.style.display = 'block';
                if (selectUsuario) selectUsuario.disabled = false;
            } else {
                divSiEleccion.style.display = 'none';
                if (selectUsuario) selectUsuario.disabled = true;
            }
        }

        if (selectProceso) {
            selectProceso.addEventListener('change', toggleUsuario);
            toggleUsuario();
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const estadoSelect = document.getElementById("select-estado");
        const municipioSelect = document.getElementById("select-municipio");
        const juzgadoSelect = document.getElementById("select-juzgado");
        const nombreJuzgadoHidden = document.getElementById("nombre_juzgado_texto");

        // Elementos nuevos de Secretaría
        const selectSecretaria = document.getElementById("select-secretaria");
        const inputSecretariaOtro = document.getElementById("input-secretaria-otro");

        // Valores pre-cargados (Usando json_encode para prevenir roturas de JS)
        const preEstado = <?= json_encode($pre_estado) ?>;
        const preMunicipio = <?= json_encode($pre_municipio) ?>;
        const preIdJuzgado = <?= json_encode($pre_id_juzgado) ?>;
        const preNombreJuzgado = <?= json_encode($pre_nombre_juzgado) ?>;
        const preSecretaria = <?= json_encode($pre_secretaria) ?>;

        // 1. CARGAR ESTADOS
        fetch("../../app/clients/get_estados.php")
            .then(res => res.json())
            .then(estados => {
                estadoSelect.innerHTML = '<option value="">Selecciona</option>';
                estados.forEach(estado => {
                    const isSelected = (preEstado && estado === preEstado) ? 'selected' : '';
                    estadoSelect.innerHTML += `<option value="${estado}" ${isSelected}>${estado}</option>`;
                });

                if (preEstado && preEstado !== "") {
                    cargarMunicipios(preEstado);
                    cargarSecretarias(preEstado); // Cargamos opciones de secretaría iniciales
                }
            })
            .catch(err => console.error("Error cargando estados:", err));

        // Evento principal: Cambio de Estado
        estadoSelect.addEventListener("change", function() {
            cargarMunicipios(this.value);
            cargarSecretarias(this.value); // Disparamos la actualización de secretaría
        });

        // --- LÓGICA DE SECRETARÍA DINÁMICA ---
        function cargarSecretarias(estado) {
            selectSecretaria.innerHTML = '<option value="">Selecciona</option>';
            let opciones = [];

            // Normalizamos el texto para evitar fallos por mayúsculas o acentos
            const estadoUpper = estado.toUpperCase().trim();

            if (estadoUpper === 'ESTADO DE MEXICO' || estadoUpper === 'ESTADO DE MÉXICO' || estadoUpper === 'MEXICO') {
                opciones = ['Par', 'Impar', 'Otro'];
            } else if (estadoUpper === 'CIUDAD DE MEXICO' || estadoUpper === 'CIUDAD DE MÉXICO' || estadoUpper === 'CDMX') {
                opciones = ['A', 'B', 'C', 'Otro'];
            } else if (estado !== "") {
                opciones = ['Otro']; // Cualquier otro estado fuerza a escribir
            }

            opciones.forEach(op => {
                selectSecretaria.innerHTML += `<option value="${op}">${op}</option>`;
            });

            // Lógica de pre-llenado si el usuario está editando o viendo el último registro
            if (preSecretaria && preSecretaria !== "") {
                if (opciones.includes(preSecretaria)) {
                    selectSecretaria.value = preSecretaria;
                } else {
                    selectSecretaria.value = 'Otro';
                    inputSecretariaOtro.value = preSecretaria;
                }
            }

            // Evaluamos la visibilidad del input de texto
            toggleInputSecretaria();
        }

        // Función para intercambiar entre Select e Input
        function toggleInputSecretaria() {
            if (selectSecretaria.value === 'Otro') {
                // Mostrar input, asignarle el nombre y quitárselo al select
                inputSecretariaOtro.style.display = 'block';
                inputSecretariaOtro.setAttribute('name', 'secretaria');
                selectSecretaria.removeAttribute('name');
            } else {
                // Ocultar input, quitarle el nombre y devolvérselo al select
                inputSecretariaOtro.style.display = 'none';
                inputSecretariaOtro.removeAttribute('name');
                selectSecretaria.setAttribute('name', 'secretaria');
            }
        }

        // Escuchar el cambio en el select de la secretaría
        selectSecretaria.addEventListener("change", toggleInputSecretaria);
        // --- FIN LÓGICA SECRETARÍA ---

        function cargarMunicipios(estado) {
            municipioSelect.disabled = true;
            juzgadoSelect.disabled = true;
            municipioSelect.innerHTML = '<option value="">Cargando...</option>';
            juzgadoSelect.innerHTML = '<option value="">Selecciona un municipio primero</option>';

            if (estado) {
                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect.disabled = false;
                        municipioSelect.innerHTML = '<option value="">Selecciona</option>';

                        municipios.forEach(m => {
                            const isSelected = (preMunicipio && m === preMunicipio) ? 'selected' : '';
                            municipioSelect.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });

                        if (preMunicipio && estadoSelect.value === preEstado) {
                            cargarJuzgados(estado, preMunicipio);
                        }
                    });
            }
        }

        municipioSelect.addEventListener("change", function() {
            const estado = estadoSelect.value;
            cargarJuzgados(estado, this.value);
        });

        function cargarJuzgados(estado, municipio) {
            juzgadoSelect.disabled = true;
            juzgadoSelect.innerHTML = '<option value="">Cargando...</option>';

            if (municipio) {
                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect.disabled = false;
                        juzgadoSelect.innerHTML = '<option value="">Selecciona</option>';

                        let encontrado = false;
                        let nombreRealJuzgado = "";

                        juzgados.forEach(j => {
                            const isSelected = (preIdJuzgado && j.id == preIdJuzgado) ? 'selected' : '';

                            if (isSelected) {
                                encontrado = true;
                                nombreRealJuzgado = j.nombre;
                            }

                            juzgadoSelect.innerHTML += `<option value="${j.id}" ${isSelected}>${j.nombre}</option>`;
                        });

                        if (encontrado && estadoSelect.value === preEstado && municipioSelect.value === preMunicipio) {
                            nombreJuzgadoHidden.value = nombreRealJuzgado;
                        }
                    });
            }
        }

        juzgadoSelect.addEventListener("change", function() {
            const selectedText = juzgadoSelect.options[juzgadoSelect.selectedIndex].text;
            nombreJuzgadoHidden.value = selectedText;
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectTipoTarea  = document.getElementById('tipo_tarea_select');
        const divDireccion     = document.getElementById('divDireccion');
        const divSubtipo       = document.getElementById('divSubtipo');
        const selectSubtipo    = document.getElementById('subtipo_tarea_select');
        const inputSubtipoOtro = document.getElementById('subtipo_otro_input');
        const dirRequiredFields = document.querySelectorAll('.dir-required');

        // Catálogo de sub-tipos (cargado dinámicamente desde el backend)
        let subtipos = {
            'Presencial': ['Diligencia', 'Audiencia', 'Turnar cédula', 'Sacar cita presencial', 'Otro'],
            'Remota/En línea': ['Sacar cita desde portal', 'Consulta de expediente', 'Envío de documentos', 'Seguimiento virtual', 'Otro'],
            'Seguimiento de Pago': ['Llamada de cobranza', 'Acuerdo de pago', 'Recordatorio', 'Otro']
        };

        // Consultar catálogo en BD para tener siempre los sub-tipos actualizados
        fetch('../../app/clients/get_subtipos_tarea.php')
            .then(res => res.json())
            .then(data => { if (data && Object.keys(data).length > 0) { subtipos = data; } })
            .catch(err => console.log('Usando catálogo local de subtipos:', err));

        function toggleSubtipo(tipo) {
            if (subtipos[tipo]) {
                // Rellenar opciones
                selectSubtipo.innerHTML = '<option value="">Selecciona sub-tipo...</option>';
                subtipos[tipo].forEach(function(st) {
                    const opt = document.createElement('option');
                    opt.value = st;
                    opt.textContent = st;
                    selectSubtipo.appendChild(opt);
                });
                divSubtipo.style.display = 'block';
                selectSubtipo.setAttribute('required', 'required');
                selectSubtipo.removeAttribute('name'); // lo quitamos hasta saber si es Otro
                // Reasignar nombre al select (el default)
                selectSubtipo.setAttribute('name', 'subtipo_tarea');
                inputSubtipoOtro.style.display = 'none';
                inputSubtipoOtro.removeAttribute('required');
                inputSubtipoOtro.removeAttribute('name');
                inputSubtipoOtro.value = '';
            } else {
                // Tipos sin sub-tipo (Confirmar Dirección)
                divSubtipo.style.display = 'none';
                selectSubtipo.removeAttribute('required');
                selectSubtipo.removeAttribute('name');
                inputSubtipoOtro.style.display = 'none';
                inputSubtipoOtro.removeAttribute('required');
                inputSubtipoOtro.removeAttribute('name');
            }
        }

        function toggleInputSubtipoOtro() {
            if (selectSubtipo.value === 'Otro') {
                inputSubtipoOtro.style.display = 'block';
                inputSubtipoOtro.setAttribute('required', 'required');
                inputSubtipoOtro.setAttribute('name', 'subtipo_tarea');
                selectSubtipo.removeAttribute('name');
            } else {
                inputSubtipoOtro.style.display = 'none';
                inputSubtipoOtro.removeAttribute('required');
                inputSubtipoOtro.removeAttribute('name');
                selectSubtipo.setAttribute('name', 'subtipo_tarea');
            }
        }

        if (selectTipoTarea) {
            selectTipoTarea.addEventListener('change', function() {
                // Dirección
                if (this.value === 'Confirmar Dirección') {
                    divDireccion.style.display = 'block';
                    dirRequiredFields.forEach(field => field.setAttribute('required', 'required'));
                } else {
                    divDireccion.style.display = 'none';
                    dirRequiredFields.forEach(field => field.removeAttribute('required'));
                }
                // Sub-tipo
                toggleSubtipo(this.value);
            });
        }

        if (selectSubtipo) {
            selectSubtipo.addEventListener('change', toggleInputSubtipoOtro);
        }
    });
</script>

<script>
    document.addEventListener("click", function(e) {
        // Si hicieron clic en un botón de "Dar Seguimiento"
        const btnSeguimiento = e.target.closest('.btn-seguimiento');
        const tareaPreviaInput = document.getElementById('tarea_previa_id');
        const descInput = document.querySelector('input[name="descripcion_tarea"]');

        if (btnSeguimiento) {
            const idTarea = btnSeguimiento.getAttribute('data-id');
            if (tareaPreviaInput) tareaPreviaInput.value = idTarea;
            if (descInput) descInput.value = 'Seguimiento a Tarea #' + idTarea + ' - ';
        } else {
            // Si abren el modal de tareas desde CUALQUIER OTRO botón (Ej. "Nueva Tarea")
            const btnAbreModal = e.target.closest('[data-bs-target="#tareas"]');
            if (btnAbreModal && !btnAbreModal.classList.contains('btn-seguimiento')) {
                if (tareaPreviaInput) tareaPreviaInput.value = '';
                if (descInput) descInput.value = '';
            }
        }
    });
</script>