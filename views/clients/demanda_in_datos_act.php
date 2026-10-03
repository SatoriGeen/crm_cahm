<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once("../../config/conexion.php");

// --- 1. DETECCIÓN DE ID ---
$id_cuenta_consulta = 0;
if (isset($id) && !empty($id)) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $id);
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $_GET['id']);
}

// --- 2. VARIABLES DE PRE-LLENADO ---
$pre_expediente = "";
$pre_usuario = "";
$pre_estado = "";
$pre_municipio = "";
$pre_id_juzgado = "";
$pre_nombre_juzgado = "";
$asignar_usuario_default = "";

// --- 3. CONSULTA PODEROSA ---
if ($id_cuenta_consulta != 0) {
    $sql_last = "SELECT 
                    T.expediente_juzgado, 
                    T.usuario_asignado_a_tarea, 
                    T.id_juzgado_fk,
                    C.estado_juzgado, 
                    C.municipio_juzgado,
                    C.juzgado_principal 
                 FROM TAREAS T
                 LEFT JOIN CATALOGO_JUZGADOS C ON T.id_juzgado_fk = C.id_juzgado
                 WHERE T.id_cuenta = '$id_cuenta_consulta' 
                 ORDER BY T.id_tarea DESC 
                 LIMIT 1";

    $res_last = mysqli_query($conexion, $sql_last);

    if ($res_last && mysqli_num_rows($res_last) > 0) {
        $last_task = mysqli_fetch_assoc($res_last);

        $pre_expediente = $last_task['expediente_juzgado'] ?? '';
        $pre_usuario = $last_task['usuario_asignado_a_tarea'] ?? '';

        if (!empty($pre_usuario)) {
            $asignar_usuario_default = "Sí";
        }

        $pre_id_juzgado = $last_task['id_juzgado_fk'] ?? '';
        $pre_estado = $last_task['estado_juzgado'] ?? '';
        $pre_municipio = $last_task['municipio_juzgado'] ?? '';
        $pre_nombre_juzgado = $last_task['juzgado_principal'] ?? '';
    }
}

// Obtener usuarios
$usuarios = [];
$sql = "SELECT usuario, CONCAT(nom_u, ' ', apellidop_u, ' ', apellidom_u) AS nombre_completo 
        FROM USUARIOS 
        WHERE activo_u
        ORDER BY nombre_completo ASC";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = [
            'usuario' => $fila['usuario'],
            'nombre' => $fila['nombre_completo']
        ];
    }
}
?>

<div class="offcanvas offcanvas-start" tabindex="-1" id="demandafive" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Proceso demanda</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="../../app/clients/dem_act.php?id=<?php echo $id_cuenta_consulta; ?>" method="POST">

            <div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Nombre actuario</label>
                    <input type="text" name="NOMBRE_ACTUARIO" class="form-control" required>
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Telefono actuario</label>
                    <input type="number" name="TELEFONO_ACTUARIO" minlength="1" maxlength="10" class="form-control" required>
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha cita</label>
                    <input type="date" class="form-control" name="FECHA_CITA" required>
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Hora</label>
                    <input type="time" name="HORA" class="form-control" required>
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha de respuesta</label>
                    <input type="date" class="form-control" name="FECHA_RESPUESTA_CITA" required>
                </div>

                <hr>
                <h5 class="mt-3">Registro de Tarea</h5>

                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label mt-4">Comentarios</label>
                        <input type="text" name="COMENTARIOS_DEMACT" class="form-control">
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">Expediente</label>
                        <input type="text" class="form-control" name="expediente_juzgado"
                            value="<?= htmlspecialchars($pre_expediente) ?>"
                            minlength="1" maxlength="30" placeholder="Ingresa el expediente" autocomplete="off">
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">Fecha de proxima revision</label>
                        <input type="date" class="form-control" name="FECHA_PROX_REVISION_PACT" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label mt-4">Tipo tarea</label>
                        <select name="tipo_tarea" class="form-select" required>
                            <option value="">Selecciona</option>
                            <option value="Presencial">Presencial</option>
                            <option value="Remota/En línea">Remota/En línea</option>
                        </select>
                    </div>
            <div class="col mb-3">
                <label class="form-label mt-4">Prioridad</label>
                <select name="prioridad_tarea" class="form-select" required>
                    <option value="Normal">Normal</option>
                    <option value="Baja">Baja</option>
                    <option value="Media">Media</option>
                    <option value="Alta">Alta</option>
                </select>
            </div>


                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Estado</label>
                            <select id="select-estado_act" class="form-select" required>
                                <option value="">Cargando...</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Municipio</label>
                            <select id="select-municipio_act" name="municipio_juzgado" class="form-select" required disabled>
                                <option value="">Selecciona un estado primero</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Juzgado</label>
                            <select name="juzgado_tarea" id="select-juzgado_act" class="form-select" disabled required>
                                <option value="">Selecciona un municipio primero</option>
                            </select>

                            <input type="hidden" name="id_juzgado_fk" id="id_juzgado_fk_hidden_act" value="<?= htmlspecialchars($pre_id_juzgado) ?>">
                        </div>
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">¿Asignar usuario?</label>
                        <select name="asignar_usuario" id="procesoMost_act" class="form-select">
                            <option value="">Selecciona</option>
                            <option value="Sí" <?= ($asignar_usuario_default == 'Sí') ? 'selected' : '' ?>>Sí</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>

                <div id="siEleccion_act" style="display: <?= ($asignar_usuario_default == 'Sí') ? 'block' : 'none' ?>;">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Usuario</label>
                            <select name="usuario_asignado_a_tarea" id="usuario_asignado_select_act" class="form-select">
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

            <div>
                <br><br><br><br>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="submit" value="Guardar" class="btn btn-success w-100">
                    </div>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-danger w-100" data-bs-toggle="offcanvas" href="#desistir" role="button" aria-controls="offcanvasExample">Desistir</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectProceso_act = document.getElementById('procesoMost_act');
        const divSiEleccion_act = document.getElementById('siEleccion_act');
        const selectUsuario_act = document.getElementById('usuario_asignado_select_act');

        function toggleUsuario() {
            if (selectProceso_act.value === 'Sí') {
                divSiEleccion_act.style.display = 'block';
                if (selectUsuario_act) selectUsuario_act.disabled = false;
            } else {
                divSiEleccion_act.style.display = 'none';
                if (selectUsuario_act) selectUsuario_act.disabled = true;
            }
        }

        if (selectProceso_act) {
            selectProceso_act.addEventListener('change', toggleUsuario);
            toggleUsuario(); // Ejecutar al inicio
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const estadoSelect_act = document.getElementById("select-estado_act");
        const municipioSelect_act = document.getElementById("select-municipio_act");
        const juzgadoSelect_act = document.getElementById("select-juzgado_act");

        // Input oculto para el ID
        const idJuzgadoHidden_act = document.getElementById("id_juzgado_fk_hidden_act");

        // Valores desde PHP
        const preEstado = "<?= $pre_estado ?>";
        const preMunicipio = "<?= $pre_municipio ?>";
        const preIdJuzgado = "<?= $pre_id_juzgado ?>";

        // Cargar Estados
        fetch("../../app/clients/get_estados.php")
            .then(res => res.json())
            .then(estados => {
                estadoSelect_act.innerHTML = '<option value="">Selecciona</option>';
                estados.forEach(estado => {
                    const isSelected = (preEstado && estado === preEstado) ? 'selected' : '';
                    estadoSelect_act.innerHTML += `<option value="${estado}" ${isSelected}>${estado}</option>`;
                });

                if (preEstado && preEstado !== "") {
                    cargarMunicipios(preEstado);
                }
            })
            .catch(err => console.error("Error cargando estados:", err));

        estadoSelect_act.addEventListener("change", function() {
            cargarMunicipios(this.value);
        });

        function cargarMunicipios(estado) {
            municipioSelect_act.disabled = true;
            juzgadoSelect_act.disabled = true;
            municipioSelect_act.innerHTML = '<option value="">Cargando...</option>';
            juzgadoSelect_act.innerHTML = '<option value="">Selecciona un municipio primero</option>';

            if (estado) {
                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect_act.disabled = false;
                        municipioSelect_act.innerHTML = '<option value="">Selecciona</option>';

                        municipios.forEach(m => {
                            const isSelected = (preMunicipio && m === preMunicipio) ? 'selected' : '';
                            municipioSelect_act.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });

                        if (preMunicipio && estadoSelect_act.value === preEstado) {
                            cargarJuzgados(estado, preMunicipio);
                        }
                    });
            }
        }

        municipioSelect_act.addEventListener("change", function() {
            const estado = estadoSelect_act.value;
            cargarJuzgados(estado, this.value);
        });

        function cargarJuzgados(estado, municipio) {
            juzgadoSelect_act.disabled = true;
            juzgadoSelect_act.innerHTML = '<option value="">Cargando...</option>';

            if (municipio) {
                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect_act.disabled = false;
                        juzgadoSelect_act.innerHTML = '<option value="">Selecciona</option>';

                        let encontrado = false;
                        juzgados.forEach(j => {
                            // Comparar ID vs ID
                            const isSelected = (preIdJuzgado && j.id == preIdJuzgado) ? 'selected' : '';
                            if (isSelected) encontrado = true;

                            // Value = NOMBRE (Visible), Data-ID = ID (Oculto)
                            juzgadoSelect_act.innerHTML += `<option value="${j.nombre}" data-id="${j.id}" ${isSelected}>${j.nombre}</option>`;
                        });

                        // Forzar el valor en el hidden si se autoseleccionó
                        if (encontrado && estadoSelect_act.value === preEstado && municipioSelect_act.value === preMunicipio) {
                            idJuzgadoHidden_act.value = preIdJuzgado;
                        }
                    });
            }
        }

        // EVENTO: Actualizar hidden al cambiar manualmente
        juzgadoSelect_act.addEventListener("change", function() {
            const selectedOption = juzgadoSelect_act.options[juzgadoSelect_act.selectedIndex];
            const realID = selectedOption.getAttribute('data-id');
            idJuzgadoHidden_act.value = realID ? realID : '';
        });
    });
</script>