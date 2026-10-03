<?php
// Usar 0 en producción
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

<div class="offcanvas offcanvas-start" tabindex="-1" id="demandafour" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Proceso demanda</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">

        <form action="../../app/clients/dem_four.php?id=<?php echo $id_cuenta_consulta; ?>" method="POST">

            <div class="col mb-3">
                <label class="form-label mt-4">Fecha de publicacion</label>
                <input type="date" class="form-control" name="FECHA_PUBLICACION" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Contestó en 8 dias</label>
                <select name="CONTESTA_EN_8_DIAS" id="aprev" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="Si">Si</option>
                    <option value="No">No</option>
                </select>
            </div>

            <div id="asiField" style="display:none;">
                <div class="col-md-6 mb-3">
                    <button type="button" class="btn btn-warning w-100" data-bs-toggle="offcanvas" data-bs-target="#demandatwo" aria-controls="demandatwo">Proceso 2</button>
                </div>
            </div>

            <div id="anoField" style="display:none;">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Se ingresa fecha de promocion por rebeldia</label>
                <select name="aprobatoria" id="aprobatoria" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="Si">Si</option>
                    <option value="No">No</option>
                </select>
            </div>

            <div id="asigiField" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha de promocion por rebeldia</label>
                    <input type="date" class="form-control" name="FECHA_PROM_REB">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Accion</label>
                    <select name="ACCION" id="cuenta_pago_ps" class="form-select">
                        <option value="">Selecciona</option>
                        <option value="Embargo de bienes">Embargo de bienes</option>
                        <option value="Cuentas bancarias">Cuentas bancarias</option>
                        <option value="Retención de salario">Retención de salario</option>
                    </select>
                </div>
            </div>

            <div id="anogiField" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Causa</label>
                    <input type="text" class="form-control" name="CAUSA" placeholder="Ingrese la causa">
                </div>
            </div>

            <div>
                <hr>
                <h5 class="mt-3">Registro de Tarea</h5>

                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label mt-4">Comentarios</label>
                        <input type="text" name="COMENTARIOS_DEM4" class="form-control">
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">Expediente</label>
                        <input type="text" class="form-control" name="expediente_juzgado"
                            value="<?= htmlspecialchars($pre_expediente) ?>"
                            minlength="1" maxlength="30" placeholder="Ingresa el expediente" autocomplete="off">
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">Fecha de proxima revision</label>
                        <input type="date" class="form-control" name="FECHA_PROX_REVISION_P4" required>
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
                            <select id="select-estado_four" class="form-select" required>
                                <option value="">Cargando...</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Municipio</label>
                            <select id="select-municipio_four" name="municipio_juzgado" class="form-select" required disabled>
                                <option value="">Selecciona un estado primero</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Juzgado</label>
                            <select name="juzgado_tarea" id="select-juzgado_four" class="form-select" disabled required>
                                <option value="">Selecciona un municipio primero</option>
                            </select>

                            <input type="hidden" name="id_juzgado_fk" id="id_juzgado_fk_hidden_four" value="<?= htmlspecialchars($pre_id_juzgado) ?>">
                        </div>
                    </div>

                    <div class="col mb-3">
                        <label class="form-label mt-4">¿Asignar usuario?</label>
                        <select name="asignar_usuario" id="procesoMost_four" class="form-select">
                            <option value="">Selecciona</option>
                            <option value="Sí" <?= ($asignar_usuario_default == 'Sí') ? 'selected' : '' ?>>Sí</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>

                <div id="siEleccion_four" style="display: <?= ($asignar_usuario_default == 'Sí') ? 'block' : 'none' ?>;">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Usuario</label>
                            <select name="usuario_asignado_a_tarea" id="usuario_asignado_select_four" class="form-select">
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
        const ademan = document.getElementById('aprev');
        const asiField = document.getElementById('asiField');
        const anoField = document.getElementById('anoField');

        if (ademan) {
            ademan.addEventListener('change', function() {
                if (ademan.value === 'Si') {
                    asiField.style.display = 'block';
                    anoField.style.display = 'none';
                } else if (ademan.value === 'No') {
                    asiField.style.display = 'none';
                    anoField.style.display = 'block';
                } else {
                    asiField.style.display = 'none';
                    anoField.style.display = 'none';
                }
            });
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const roca = document.getElementById('aprobatoria');
        const asigiField = document.getElementById('asigiField');
        const anogiField = document.getElementById('anogiField');

        if (roca) {
            roca.addEventListener('change', function() {
                if (roca.value === 'Si') {
                    asigiField.style.display = 'block';
                    anogiField.style.display = 'none';
                } else if (roca.value === 'No') {
                    asigiField.style.display = 'none';
                    anogiField.style.display = 'block';
                } else {
                    asigiField.style.display = 'none';
                    anogiField.style.display = 'none';
                }
            });
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectProceso_four = document.getElementById('procesoMost_four');
        const divSiEleccion_four = document.getElementById('siEleccion_four');
        const selectUsuario_four = document.getElementById('usuario_asignado_select_four');

        function toggleUsuario() {
            if (selectProceso_four.value === 'Sí') {
                divSiEleccion_four.style.display = 'block';
                if (selectUsuario_four) selectUsuario_four.disabled = false;
            } else {
                divSiEleccion_four.style.display = 'none';
                if (selectUsuario_four) selectUsuario_four.disabled = true;
            }
        }

        if (selectProceso_four) {
            selectProceso_four.addEventListener('change', toggleUsuario);
            toggleUsuario();
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const estadoSelect_four = document.getElementById("select-estado_four");
        const municipioSelect_four = document.getElementById("select-municipio_four");
        const juzgadoSelect_four = document.getElementById("select-juzgado_four");
        const idJuzgadoHidden_four = document.getElementById("id_juzgado_fk_hidden_four");

        // Valores desde PHP
        const preEstado_p4 = "<?= $pre_estado ?>";
        const preMunicipio_p4 = "<?= $pre_municipio ?>";
        const preIdJuzgado_p4 = "<?= $pre_id_juzgado ?>";

        // Cargar Estados
        fetch("../../app/clients/get_estados.php")
            .then(res => res.json())
            .then(estados => {
                estadoSelect_four.innerHTML = '<option value="">Selecciona</option>';
                estados.forEach(estado => {
                    const isSelected = (preEstado_p4 && estado === preEstado_p4) ? 'selected' : '';
                    estadoSelect_four.innerHTML += `<option value="${estado}" ${isSelected}>${estado}</option>`;
                });

                if (preEstado_p4 && preEstado_p4 !== "") {
                    cargarMunicipios_four(preEstado_p4);
                }
            })
            .catch(err => console.error("Error cargando estados:", err));

        estadoSelect_four.addEventListener("change", function() {
            cargarMunicipios_four(this.value);
        });

        function cargarMunicipios_four(estado) {
            municipioSelect_four.disabled = true;
            juzgadoSelect_four.disabled = true;
            municipioSelect_four.innerHTML = '<option value="">Cargando...</option>';
            juzgadoSelect_four.innerHTML = '<option value="">Selecciona un municipio primero</option>';

            if (estado) {
                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect_four.disabled = false;
                        municipioSelect_four.innerHTML = '<option value="">Selecciona</option>';

                        municipios.forEach(m => {
                            const isSelected = (preMunicipio_p4 && m === preMunicipio_p4) ? 'selected' : '';
                            municipioSelect_four.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });

                        if (preMunicipio_p4 && estadoSelect_four.value === preEstado_p4) {
                            cargarJuzgados_four(estado, preMunicipio_p4);
                        }
                    });
            }
        }

        municipioSelect_four.addEventListener("change", function() {
            const estado = estadoSelect_four.value;
            cargarJuzgados_four(estado, this.value);
        });

        function cargarJuzgados_four(estado, municipio) {
            juzgadoSelect_four.disabled = true;
            juzgadoSelect_four.innerHTML = '<option value="">Cargando...</option>';

            if (municipio) {
                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect_four.disabled = false;
                        juzgadoSelect_four.innerHTML = '<option value="">Selecciona</option>';

                        let encontrado = false;
                        juzgados.forEach(j => {
                            // Comparación ID vs ID
                            const isSelected = (preIdJuzgado_p4 && j.id == preIdJuzgado_p4) ? 'selected' : '';
                            if (isSelected) encontrado = true;

                            // Value = NOMBRE (Visible), Data-ID = ID (Oculto)
                            juzgadoSelect_four.innerHTML += `<option value="${j.nombre}" data-id="${j.id}" ${isSelected}>${j.nombre}</option>`;
                        });

                        // Forzar el valor en el hidden
                        if (encontrado && estadoSelect_four.value === preEstado_p4 && municipioSelect_four.value === preMunicipio_p4) {
                            idJuzgadoHidden_four.value = preIdJuzgado_p4;
                        }
                    });
            }
        }

        // EVENTO MANUAL: Saca el data-id y lo pone en el hidden
        juzgadoSelect_four.addEventListener("change", function() {
            const selectedOption = juzgadoSelect_four.options[juzgadoSelect_four.selectedIndex];
            const realID = selectedOption.getAttribute('data-id');
            idJuzgadoHidden_four.value = realID ? realID : '';
        });
    });
</script>