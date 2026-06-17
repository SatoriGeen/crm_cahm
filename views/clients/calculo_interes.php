<div class="offcanvas offcanvas-start" tabindex="-1" id="intereses" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Calculo intereses</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="../../app/clients/guardar_calc.php?id=<?php echo $id; ?>" method="POST">
            <?php
            // Se asume que la variable $id está disponible en el script principal
            $query = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P WHERE ID_DEMANDA='$id'");
            $proceso_uno = mysqli_fetch_assoc($query);

            // CORRECCIÓN: Si $proceso_uno es null (porque la demanda no existe o el $id es inválido),
            // lo inicializamos para evitar el warning al intentar acceder a sus claves.
            if ($proceso_uno === null) {
                $proceso_uno = [
                    'FECHA_DE_INGRESO' => '',
                    'VALOR_PAGARE'     => ''
                ];
            }
            ?>


            <div class="col mb-3">
                <label class="form-label mt-4">Fecha inicial</label>
                <input type="date" class="form-control" name="fecha_ini" id="fecha_inicial" oninput="calcularResultado()" required value="<?= $proceso_uno['FECHA_DE_INGRESO']; ?>">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Fecha final</label>
                <input type="date" class="form-control" name="fecha_fini" id="fecha_final" oninput="calcularResultado()" required value="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Suerte principal</label>
                <input type="float" id="monto_b" class="form-control" name="monto_b" oninput="calcularResultado()" value="<?= $proceso_uno['VALOR_PAGARE']; ?>" placeholder="Ingrese el valor del pagare">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">% MENSUAL MORATORIO</label>
                <input type="float" id="monto_a" name="monto_a" class="form-control" oninput="calcularResultado()" placeholder="Ingrese el porcentaje mensual moratorio">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Monto calculado del porcentaje mensual moratorio</label>
                <input type="text" id="resultado" class="form-control" name="mensu" readonly>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">% ANUAL ORDINARIO</label>
                <input type="float" id="monto_o" name="monto_o" class="form-control" oninput="calcularResultado()" placeholder="Ingrese el porcentaje anual ordinario">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Monto calculado del porcentaje anual ordinario</label>
                <input type="text" id="resultado_o" class="form-control" name="resultado_tasa_o" readonly>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Meses considerados</label>
                <input type="text" id="meses_considerados" class="form-control" name="consi" readonly>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Total</label>
                <input type="text" id="resultado_combinado" class="form-control" name="total" readonly>
            </div>

            <div>
                <br><br><br><br>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="submit" value="Guardar" class="btn btn-success w-100">
                    </div>
                    <div class="col-md-6 mb-3">
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Función para calcular los meses exactos transcurridos
    function calcularDias() {
        var fechaInicial = document.getElementById('fecha_inicial').value;
        var fechaFinal = document.getElementById('fecha_final').value;

        if (fechaInicial && fechaFinal) {
            // Se le agrega 'T00:00:00' para evitar problemas de zona horaria al restar fechas
            var f1 = new Date(fechaInicial + 'T00:00:00');
            var f2 = new Date(fechaFinal + 'T00:00:00');

            // Cálculo legal de meses cerrados (mucho más exacto que dividir días entre 30)
            var mesesCompletos = (f2.getFullYear() - f1.getFullYear()) * 12 + (f2.getMonth() - f1.getMonth());

            // Si el día de término es menor al día de inicio, aún no se cumple el mes
            if (f2.getDate() < f1.getDate()) {
                mesesCompletos--;
            }

            // Evitar números negativos si ponen fechas al revés
            if (mesesCompletos < 0) mesesCompletos = 0;

            // Mostrar el valor exacto en el campo
            document.getElementById('meses_considerados').value = mesesCompletos;

            // ¡CORRECCIÓN CRÍTICA! Ahora retornamos el mismo número entero que ve el usuario
            return mesesCompletos;
        }
        return 0; // Si no hay fechas, retorna 0
    }

    // Función para calcular el resultado de los intereses
    function calcularResultado() {
        var montoB = parseFloat(document.getElementById('monto_b').value) || 0; // Suerte Principal
        var montoA = parseFloat(document.getElementById('monto_a').value) || 0; // % MENSUAL Moratorio
        var montoO = parseFloat(document.getElementById('monto_o').value) || 0; // % ANUAL Ordinario

        // 1. Obtenemos los meses cerrados
        var mesesConsiderados = calcularDias();

        // Declaramos los resultados en 0 para evitar errores si no se llenan
        var resultado_interes = 0;
        var resultadoTasaO = 0;

        // 2. Cálculo Moratorio (Monto A ya es Mensual, no se divide entre 12)
        if (montoA > 0) {
            var porcentaje = (montoA / 100);
            resultado_interes = porcentaje * montoB * mesesConsiderados;
        }

        // Mostrar Moratorio
        document.getElementById('resultado').value = '$' + resultado_interes.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        // 3. Cálculo Ordinario (Monto O es Anual, SI se divide entre 12)
        if (montoO > 0) {
            var porcentaje_o = (montoO / 100);
            var tasaOdividida = porcentaje_o / 12;
            resultadoTasaO = tasaOdividida * montoB * mesesConsiderados;

            // Mostrar Ordinario
            document.getElementById('resultado_o').value = '$' + resultadoTasaO.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        } else {
            document.getElementById('resultado_o').value = '';
        }

        // 4. Suma Total (Principal + Moratorio + Ordinario)
        var resultadoCombinado = montoB + resultado_interes + resultadoTasaO;

        // Mostrar Total combinado
        document.getElementById('resultado_combinado').value = '$' + resultadoCombinado.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
</script>