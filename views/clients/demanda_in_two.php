<?php
// Cambiar a 0 en producción
ini_set('display_errors', 1);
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

<div class="offcanvas offcanvas-start" tabindex="-1" id="demandatwo" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Proceso demanda</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="../../app/clients/dem_two.php?id=<?php echo $id_cuenta_consulta; ?>" method="POST">

            <div class="col mb-3">
                <label class="form-label mt-4">Folio cita</label>
                <input type="text" name="FOLIO_CITA" class="form-control">
            </div>
            <div class="col mb-3">
                <label class="form-label mt-4">Fecha folio cita</label>
                <input type="date" class="form-control" name="FECHA_CITA_FOLIO">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Exhorto</label>
                <select name="EXHORTO" id="cuenta_pago_ps" class="form-select">
                    <option value="">Selecciona</option>
                    <option value="Si">Si</option>
                    <option value="No">No</option>
                </select>
            </div>

            <div id="bancoFields" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Lugar</label>
                    <input type="text" name="LUGAR" class="form-control">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Juzgado</label>
                    <input type="text" name="JUZGADO" class="form-control">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha ingreso de exhorto</label>
                    <input type="date" class="form-control" name="FECHA_IN_EXHORTO">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">No. Exhorto</label>
                    <input type="text" name="EXPEDIENTE_EXHORTO" class="form-control">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha fin del exhorto</label>
                    <input type="date" class="form-control" name="FIN_EXHORTO">
                </div>
            </div>

            <div id="bancoFieldsNot" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha de autorizacion para cédula de notificación</label>
                    <input type="date" class="form-control" name="FECHA_CEDULA" id="fechaCedula">
                </div>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Previene</label>
                <select name="PREVIENE" id="prev" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="Si">Si</option>
                    <option value="No">No</option>
                </select>
            </div>

            <div id="siField" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Causa</label>
                    <input type="text" name="CAUSA" class="form-control">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha de respuesta</label>
                    <input type="date" class="form-control" name="FECHA_RESPUESTA_CAUSA">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Comentario</label>
                    <input type="text" name="COMENTARIO_DEM" class="form-control">
                </div>
            </div>

            <hr>
            <h5 class="mt-3">Registro de Tarea</h5>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label mt-4">Comentarios</label>
                    <input type="text" name="COMENTARIOS_DEM2" class="form-control" placeholder="Ingresa el comentario o descripcion de la tarea" required>
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Expediente</label>
                    <input type="text" class="form-control" name="expediente_juzgado"
                        value="<?= htmlspecialchars($pre_expediente) ?>"
                        minlength="1" maxlength="30" placeholder="Ingresa el expediente" autocomplete="off">
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha de próxima revisión</label>
                    <input type="date" class="form-control" name="FECHA_PROX_REVISION_P2" required>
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
                        <select id="select-estado_two" class="form-select" required>
                            <option value="">Cargando...</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Municipio</label>
                        <select id="select-municipio_two" name="municipio_juzgado" class="form-select" required disabled>
                            <option value="">Selecciona un estado primero</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Juzgado</label>
                        <select name="juzgado_tarea" id="select-juzgado_two" class="form-select" disabled required>
                            <option value="">Selecciona un municipio primero</option>
                        </select>

                        <input type="hidden" name="id_juzgado_fk" id="id_juzgado_fk_hidden_two" value="<?= htmlspecialchars($pre_id_juzgado) ?>">
                    </div>
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">¿Asignar usuario?</label>
                    <select name="asignar_usuario" id="procesoMost_two" class="form-select">
                        <option value="">Selecciona</option>
                        <option value="Sí" <?= ($asignar_usuario_default == 'Sí') ? 'selected' : '' ?>>Sí</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>

            <div id="siEleccion_two" style="display: <?= ($asignar_usuario_default == 'Sí') ? 'block' : 'none' ?>;">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Usuario</label>
                        <select name="usuario_asignado_a_tarea" id="usuario_asignado_select_two" class="form-select">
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
        const cuentaPagoSelect = document.getElementById('cuenta_pago_ps');
        const bancoFields = document.getElementById('bancoFields');
        const bancoFieldsNot = document.getElementById('bancoFieldsNot');
        const fechaCedula = document.getElementById('fechaCedula');

        if (cuentaPagoSelect) {
            cuentaPagoSelect.addEventListener('change', function() {
                if (cuentaPagoSelect.value === 'Si') {
                    bancoFields.style.display = 'block';
                    bancoFieldsNot.style.display = 'none';
                    if (fechaCedula) fechaCedula.removeAttribute('required');
                } else if (cuentaPagoSelect.value === 'No') {
                    bancoFields.style.display = 'none';
                    bancoFieldsNot.style.display = 'block';
                } else {
                    bancoFields.style.display = 'none';
                    bancoFieldsNot.style.display = 'none';
                    if (fechaCedula) fechaCedula.removeAttribute('required');
                }
            });
        }

        const deman = document.getElementById('prev');
        const siField = document.getElementById('siField');

        if (deman) {
            deman.addEventListener('change', function() {
                if (deman.value === 'Si') {
                    siField.style.display = 'block';
                } else {
                    siField.style.display = 'none';
                }
            });
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectProceso_two = document.getElementById('procesoMost_two');
        const divSiEleccion_two = document.getElementById('siEleccion_two');
        const selectUsuario_two = document.getElementById('usuario_asignado_select_two');

        function toggleUsuario() {
            if (selectProceso_two.value === 'Sí') {
                divSiEleccion_two.style.display = 'block';
                if (selectUsuario_two) selectUsuario_two.disabled = false;
            } else {
                divSiEleccion_two.style.display = 'none';
                if (selectUsuario_two) selectUsuario_two.disabled = true;
            }
        }

        if (selectProceso_two) {
            selectProceso_two.addEventListener('change', toggleUsuario);
            toggleUsuario(); // Ejecutar al inicio
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Renombramos las variables internas para que no choquen con Proceso 1 o 3
        const estadoSelect_two = document.getElementById("select-estado_two");
        const municipioSelect_two = document.getElementById("select-municipio_two");
        const juzgadoSelect_two = document.getElementById("select-juzgado_two");
        const idJuzgadoHidden_two = document.getElementById("id_juzgado_fk_hidden_two");

        // Valores desde PHP (VARIABLES RENOMBRADAS _p2)
        const preEstado_p2 = "<?= $pre_estado ?>";
        const preMunicipio_p2 = "<?= $pre_municipio ?>";
        const preIdJuzgado_p2 = "<?= $pre_id_juzgado ?>";

        // Cargar Estados
        fetch("../../app/clients/get_estados.php")
            .then(res => res.json())
            .then(estados => {
                estadoSelect_two.innerHTML = '<option value="">Selecciona</option>';
                estados.forEach(estado => {
                    const isSelected = (preEstado_p2 && estado === preEstado_p2) ? 'selected' : '';
                    estadoSelect_two.innerHTML += `<option value="${estado}" ${isSelected}>${estado}</option>`;
                });

                if (preEstado_p2 && preEstado_p2 !== "") {
                    cargarMunicipios_two(preEstado_p2);
                }
            })
            .catch(err => console.error("Error cargando estados:", err));

        estadoSelect_two.addEventListener("change", function() {
            cargarMunicipios_two(this.value);
        });

        function cargarMunicipios_two(estado) {
            municipioSelect_two.disabled = true;
            juzgadoSelect_two.disabled = true;
            municipioSelect_two.innerHTML = '<option value="">Cargando...</option>';
            juzgadoSelect_two.innerHTML = '<option value="">Selecciona un municipio primero</option>';

            if (estado) {
                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect_two.disabled = false;
                        municipioSelect_two.innerHTML = '<option value="">Selecciona</option>';

                        municipios.forEach(m => {
                            const isSelected = (preMunicipio_p2 && m === preMunicipio_p2) ? 'selected' : '';
                            municipioSelect_two.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });

                        if (preMunicipio_p2 && estadoSelect_two.value === preEstado_p2) {
                            cargarJuzgados_two(estado, preMunicipio_p2);
                        }
                    });
            }
        }

        municipioSelect_two.addEventListener("change", function() {
            const estado = estadoSelect_two.value;
            cargarJuzgados_two(estado, this.value);
        });

        function cargarJuzgados_two(estado, municipio) {
            juzgadoSelect_two.disabled = true;
            juzgadoSelect_two.innerHTML = '<option value="">Cargando...</option>';

            if (municipio) {
                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect_two.disabled = false;
                        juzgadoSelect_two.innerHTML = '<option value="">Selecciona</option>';

                        let encontrado = false;
                        juzgados.forEach(j => {
                            const isSelected = (preIdJuzgado_p2 && j.id == preIdJuzgado_p2) ? 'selected' : '';
                            if (isSelected) encontrado = true;

                            // Value = NOMBRE, Data-ID = ID
                            juzgadoSelect_two.innerHTML += `<option value="${j.nombre}" data-id="${j.id}" ${isSelected}>${j.nombre}</option>`;
                        });

                        if (encontrado && estadoSelect_two.value === preEstado_p2 && municipioSelect_two.value === preMunicipio_p2) {
                            idJuzgadoHidden_two.value = preIdJuzgado_p2;
                        }
                    });
            }
        }

        juzgadoSelect_two.addEventListener("change", function() {
            const selectedOption = juzgadoSelect_two.options[juzgadoSelect_two.selectedIndex];
            const realID = selectedOption.getAttribute('data-id');
            idJuzgadoHidden_two.value = realID ? realID : '';
        });
    });
</script>