document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('btnGenerarPagareCB');
    if (!btn) return;

    function numeroALetras(num) {
        const unidades = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
        const decenas = ['DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE'];
        const dieces = ['', '', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
        const centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];
        function convertirGrupo(n) {
            let o = ''; if (n === 100) return 'CIEN';
            let c = Math.floor(n / 100), d = Math.floor((n % 100) / 10), u = n % 10;
            if (c > 0) o += centenas[c] + ' ';
            if (d === 1) { o += decenas[u]; }
            else if (d === 2 && u > 0) { o += 'VEINTI' + unidades[u].toLowerCase(); }
            else { if (d > 0) o += dieces[d]; if (d > 0 && u > 0) o += ' Y '; if (u > 0) o += unidades[u]; }
            return o.trim();
        }
        function convertir(n) {
            if (n === 0) return 'CERO';
            let miles = Math.floor(n / 1000), cientos = n % 1000, t = '';
            if (miles > 0) t += miles === 1 ? 'MIL ' : convertirGrupo(miles) + ' MIL ';
            if (cientos > 0) t += convertirGrupo(cientos);
            return t.trim();
        }
        let entero = Math.floor(num), centavos = Math.round((num - entero) * 100);
        let texto = convertir(entero) + ' PESOS ' + (centavos < 10 ? '0' : '') + centavos + '/100 M.N.';
        texto = texto.replace(/UNO PESOS/g, 'UN PESOS').replace(/ Y UNO PESOS/g, ' Y UN PESOS').replace(/VEINTIUNO PESOS/g, 'VEINTIUN PESOS');
        return texto.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
    }

    btn.addEventListener('click', function () {
        const idCuenta      = (this.getAttribute('data-id-cuenta')   || '').trim();
        const expedienteCu  = (this.getAttribute('data-expediente')  || '').trim();
        const preDemandado  = (this.getAttribute('data-demandado')   || '').trim();
        const preDireccion  = (this.getAttribute('data-direccion')   || '').trim();
        const preEstado     = (this.getAttribute('data-estado')      || '').trim();
        const preMunicipio  = (this.getAttribute('data-municipio')   || '').trim();
        const prePrincipal  = (this.getAttribute('data-principal')   || '').trim();
        const preFechaFirma = (this.getAttribute('data-fechafirma')  || '').trim();
        const preFechaMora  = (this.getAttribute('data-fechamora')   || '').trim();

        Swal.fire({
            title: 'Datos para Pagaré (Código de Barras)',
            width: '900px',
            html: `
            <form id="formPagareCB" class="text-start" style="font-size:14px;">

                <h6 class="fw-bold border-bottom pb-1">1. Datos del Suscriptor</h6>
                <div class="row mb-3">
                    <div class="col-md-12 mb-2">
                        <label class="form-label mb-0 fw-bold">Nombre del Suscriptor (Demandado):</label>
                        <input type="text" id="cb_demandado" class="form-control form-control-sm" value="${preDemandado}">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label mb-0 fw-bold">Domicilio del Suscriptor:</label>
                        <textarea id="cb_domicilio" class="form-control form-control-sm" rows="2">${preDireccion}</textarea>
                    </div>
                </div>

                <h6 class="fw-bold border-bottom pb-1">2. Lugar de Expedición y Jurisdicción</h6>
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <label class="form-label mb-0 fw-bold">Estado:</label>
                        <input type="text" id="cb_estado" class="form-control form-control-sm" value="${preEstado}" placeholder="Ej. Estado de México">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label mb-0 fw-bold">Ciudad / Municipio:</label>
                        <input type="text" id="cb_municipio" class="form-control form-control-sm" value="${preMunicipio}" placeholder="Ej. Toluca">
                    </div>
                </div>

                <h6 class="fw-bold border-bottom pb-1">3. Condiciones del Pagaré</h6>
                <div class="row mb-3">
                    <div class="col-md-4 mb-2">
                        <label class="form-label mb-0 fw-bold">Suerte Principal ($):</label>
                        <input type="number" id="cb_principal" class="form-control form-control-sm" value="${prePrincipal}">
                    </div>
                    <div class="col-md-8 mb-2">
                        <label class="form-label mb-0 fw-bold">Suerte Principal (en letras):</label>
                        <input type="text" id="cb_principal_letra" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label mb-0 fw-bold">% Tasa Anual de Interés:</label>
                        <input type="number" id="cb_tasa_anual" class="form-control form-control-sm" value="53" step="0.01">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label mb-0 fw-bold">Fecha Firma Pagaré:</label>
                        <input type="date" id="cb_fecha_firma" class="form-control form-control-sm" value="${preFechaFirma}">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label mb-0 fw-bold">Fecha Inicio Primer Periodo (Mora):</label>
                        <input type="date" id="cb_fecha_mora" class="form-control form-control-sm" value="${preFechaMora}">
                    </div>
                </div>

                <h6 class="fw-bold border-bottom pb-1">4. Configuración de Periodos de Pago</h6>
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <label class="form-label mb-0 fw-bold">Días de Pago en el Mes:</label>
                        <select id="cb_dias_pago" class="form-select form-select-sm">
                            <option value="quince y último">Días 15 y último del mes</option>
                            <option value="quince">Solo día 15</option>
                            <option value="último">Solo último día del mes</option>
                            <option value="otro">Otro (especificar)</option>
                        </select>
                        <input type="text" id="cb_dias_pago_otro" class="form-control form-control-sm mt-1" placeholder="Especifica los días..." style="display:none;">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label mb-0 fw-bold">Duración del Periodo (días naturales):</label>
                        <select id="cb_periodo_dias" class="form-select form-select-sm">
                            <option value="15">15 días</option>
                            <option value="30">30 días (mensual)</option>
                            <option value="7">7 días (semanal)</option>
                            <option value="otro">Otro (especificar)</option>
                        </select>
                        <input type="number" id="cb_periodo_dias_otro" class="form-control form-control-sm mt-1" placeholder="Número de días..." style="display:none;" min="1">
                    </div>
                </div>

            </form>`,
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Generar Pagaré',
            cancelButtonText: 'Cancelar',

            didOpen: () => {
                const inputPrincipal = document.getElementById('cb_principal');
                const inputLetra     = document.getElementById('cb_principal_letra');

                function calcularLetras() {
                    const val = parseFloat(inputPrincipal.value) || 0;
                    inputLetra.value = val > 0 ? numeroALetras(val) : '';
                }
                inputPrincipal.addEventListener('input', calcularLetras);
                inputPrincipal.addEventListener('change', calcularLetras);
                calcularLetras();

                // Mostrar/ocultar campo libre de días de pago
                document.getElementById('cb_dias_pago').addEventListener('change', function() {
                    document.getElementById('cb_dias_pago_otro').style.display = this.value === 'otro' ? 'block' : 'none';
                });

                // Mostrar/ocultar campo libre de periodo
                document.getElementById('cb_periodo_dias').addEventListener('change', function() {
                    document.getElementById('cb_periodo_dias_otro').style.display = this.value === 'otro' ? 'block' : 'none';
                });
            },

            preConfirm: () => {
                const demandado = document.getElementById('cb_demandado').value.trim();
                const principal = document.getElementById('cb_principal').value.trim();
                const municipio = document.getElementById('cb_municipio').value.trim();
                const estado    = document.getElementById('cb_estado').value.trim();

                // Resolver días de pago
                let diasPagoSelect = document.getElementById('cb_dias_pago').value;
                let diasPago = diasPagoSelect === 'otro'
                    ? document.getElementById('cb_dias_pago_otro').value.trim()
                    : diasPagoSelect;

                // Resolver periodo
                let periodoSelect = document.getElementById('cb_periodo_dias').value;
                let periodoDias = periodoSelect === 'otro'
                    ? document.getElementById('cb_periodo_dias_otro').value.trim()
                    : periodoSelect;

                if (!demandado || !principal || !municipio || !estado || !diasPago || !periodoDias) {
                    Swal.showValidationMessage('Por favor llena todos los campos obligatorios.');
                    return false;
                }

                return {
                    tipo_documento:         'pagare_cb',
                    id_cuenta:              idCuenta,
                    expediente_cu:          expedienteCu,
                    demandado:              demandado,
                    domicilio_demandado:    document.getElementById('cb_domicilio').value,
                    municipio:              municipio,
                    estado:                 estado,
                    suerte_principal:       principal,
                    suerte_principal_letra: document.getElementById('cb_principal_letra').value,
                    porcentaje_anual:       document.getElementById('cb_tasa_anual').value,
                    fecha_firma_pagare:     document.getElementById('cb_fecha_firma').value,
                    fecha_firma:            document.getElementById('cb_fecha_mora').value,
                    // Variables nuevas exclusivas de este pagaré
                    dias_pago:              diasPago,
                    periodo_dias:           periodoDias,
                };
            }
        }).then((result) => {
            if (!result.isConfirmed) return;

            Swal.fire({ title: 'Generando Pagaré...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            fetch('generar_documento.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(result.value)
            })
            .then(async response => {
                if (!response.ok) {
                    const errorText = await response.text();
                    throw new Error(errorText || 'Error desconocido del servidor');
                }
                return response.blob();
            })
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = 'PAGARE_CB_' + result.value.demandado.replace(/ /g, '_') + '.docx';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                Swal.fire({ icon: 'success', title: 'Pagaré generado', text: 'La descarga ha comenzado.', timer: 2000, showConfirmButton: false });
            })
            .catch(error => Swal.fire('Error', error.message || 'Hubo un problema al generar el documento.', 'error'));
        });
    });
});
