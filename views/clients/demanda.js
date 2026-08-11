document.addEventListener('DOMContentLoaded', function() {
    const btnGenerarDemanda = document.getElementById('btnGenerarDemanda');

    if (btnGenerarDemanda) {

        function numeroALetras(num) {
            const unidades = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
            const decenas = ['DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE'];
            const dieces = ['', '', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
            const centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];
            function convertirGrupo(n) { let output = ''; if (n === 100) return "CIEN"; let c = Math.floor(n / 100); let d = Math.floor((n % 100) / 10); let u = n % 10; if (c > 0) output += centenas[c] + ' '; if (d === 1) { output += decenas[u]; } else if (d === 2 && u > 0) { output += 'VEINTI' + unidades[u].toLowerCase(); } else { if (d > 0) output += dieces[d]; if (d > 0 && u > 0) output += ' Y '; if (u > 0) output += unidades[u]; } return output.trim(); }
            function convertir(num) { if (num === 0) return 'CERO'; let miles = Math.floor(num / 1000); let cientos = num % 1000; let texto = ''; if (miles > 0) { if (miles === 1) { texto += 'MIL '; } else { texto += convertirGrupo(miles) + ' MIL '; } } if (cientos > 0) { texto += convertirGrupo(cientos); } return texto.trim(); }
            let entero = Math.floor(num); let centavos = Math.round((num - entero) * 100); let texto = convertir(entero) + ' PESOS ' + (centavos < 10 ? '0' : '') + centavos + '/100';
            texto = texto.replace(/UNO PESOS/g, 'UN PESOS').replace(/ Y UNO PESOS/g, ' Y UN PESOS').replace(/VEINTIUNO PESOS/g, 'VEINTIUN PESOS');
            return texto.toLowerCase().replace(/\b\w/g, function(letra) { return letra.toUpperCase(); });
        }

        btnGenerarDemanda.addEventListener('click', function() {
            let nombreDemandado = (this.getAttribute('data-demandado') || '').trim();
            let preEstado = (this.getAttribute('data-estado') || '').trim();
            let preMunicipio = (this.getAttribute('data-municipio') || '').trim();
            let preIdJuzgado = (this.getAttribute('data-id-juzgado') || '').trim();
            let prePrincipal = (this.getAttribute('data-principal') || '').trim();
            let preTasa = (this.getAttribute('data-tasa') || '').trim();
            let preFechaFirma = (this.getAttribute('data-fechafirma') || '').trim();
            let preFechaMora = (this.getAttribute('data-fechamora') || '').trim();
            let preDireccion = (this.getAttribute('data-direccion') || '').trim();

            Swal.fire({
                title: 'Datos para Escrito Inicial de Demanda',
                width: '950px',
                html: `
                <form id="formDemanda" class="text-start" style="font-size: 14px;">
                    
                    <h6 class="fw-bold border-bottom pb-1">1. Datos Generales</h6>
                    <div class="row mb-3"> 
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Estado:</label><select id="d_estado" class="form-select form-select-sm"><option value="">Cargando...</option></select></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Municipio:</label><select id="d_municipio" class="form-select form-select-sm" disabled><option value="">Selecciona</option></select></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Juzgado en Turno:</label><select id="d_juzgado" class="form-select form-select-sm" disabled><option value="">Selecciona</option></select></div>
                        <div class="col-md-6 mb-2 mt-2"><label class="form-label mb-0 fw-bold">Demandado:</label><input type="text" id="d_demandado" class="form-control form-control-sm" value="${nombreDemandado}"></div>
                        <div class="col-md-12 mb-2"><label class="form-label mb-0 fw-bold">Domicilio del Demandado:</label><textarea id="d_domicilio_dem" class="form-control form-control-sm" rows="2">${preDireccion}</textarea></div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-1">2. Datos del Promovente</h6>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-2">
                            <label class="form-label mb-0 fw-bold">Nombre del Promovente:</label>
                            <select id="d_promovente" class="form-select form-select-sm">
                                <option value="JOSE HERNANDEZ MORENO">JOSE HERNANDEZ MORENO</option>
                                <option value="APOYO ECONÓMICO FAMILIAR, S.A. DE C.V., SOFOM, E.N.R.">APOYO ECONÓMICO FAMILIAR, S.A. DE C.V., SOFOM, E.N.R.</option>
                                <option value="RUBEN HERNANDEZ MORENO">RUBEN HERNANDEZ MORENO</option>
                                <option value="ALMA ROSA ALVAREZ SANTIAGO">ALMA ROSA ALVAREZ SANTIAGO</option>
                                <option value="JAVIER ALPIZAR CERVANTES">JAVIER ALPIZAR CERVANTES</option>
                                <option value="BRAULIO ALPIZAR CASTILLO">BRAULIO ALPIZAR CASTILLO</option>
                                <option value="ESTHER MARGARITA PEREZ GONZALEZ">ESTHER MARGARITA PEREZ GONZALEZ</option>
                                <option value="JOHAN LEONARDO JIMÉNEZ CARMONA">JOHAN LEONARDO JIMÉNEZ CARMONA</option>
                                <option value="JORGE EMERSON COLIN FIERRO">JORGE EMERSON COLIN FIERRO</option>
                                <option value="JOSE JULIO PEREZ OLIVARES">JOSE JULIO PEREZ OLIVARES</option>
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-1">3. Cantidades y Fechas Clave</h6>
                    <div class="row mb-3">
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Suerte Principal ($):</label><input type="number" id="d_principal" class="form-control form-control-sm calculadora-trigger" value="${prePrincipal}"></div>
                        <div class="col-md-8 mb-2"><label class="form-label mb-0 fw-bold">Suerte Principal (En letras):</label><input type="text" id="d_principal_letra" class="form-control form-control-sm bg-light" readonly></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Fecha Suscripción:</label><input type="date" id="d_fecha_firma" class="form-control form-control-sm" value="${preFechaFirma}"></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Fecha Inicio Mora:</label><input type="date" id="d_fecha_mora" class="form-control form-control-sm calculadora-trigger" value="${preFechaMora}"></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Fecha Cálculo:</label><input type="date" id="d_fecha_calculo" class="form-control form-control-sm calculadora-trigger"></div>
                        
                        <div class="col-md-3 mb-2"><label class="form-label mb-0 fw-bold">Meses Exactos:</label><input type="number" id="d_meses" class="form-control form-control-sm bg-light" readonly></div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-1">4. Cálculo Moratorio y Ordinario</h6>
                    <div class="row mb-3">
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">% Mensual Moratorio:</label><input type="number" id="d_tasa_mora_mensual" class="form-control form-control-sm calculadora-trigger" value="${preTasa}"></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Moratorio Mensual ($):</label><input type="number" id="d_int_mensual" class="form-control form-control-sm bg-light" readonly></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Moratorio Total ($):</label><input type="number" id="d_int_total" class="form-control form-control-sm bg-light" readonly><input type="hidden" id="d_int_total_letra"></div>
                        
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">% Anual Ordinario:</label><input type="number" id="d_tasa_ordinaria" class="form-control form-control-sm calculadora-trigger" placeholder="Opcional"></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Ordinario Mensual ($):</label><input type="number" id="d_ord_mensual" class="form-control form-control-sm bg-light" readonly></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Ordinario Total ($):</label><input type="number" id="d_ord_total" class="form-control form-control-sm bg-light" readonly><input type="hidden" id="d_ord_total_letra"></div>

                        <div class="col-md-12 mt-3 text-end">
                            <label class="form-label mb-0 fw-bold fs-5">GRAN TOTAL (Principal + Intereses):</label>
                            <input type="text" id="d_gran_total" class="form-control form-control-lg bg-light fw-bold text-end" readonly>
                        </div>
                    </div>
                </form>
                `,
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Generar Escrito Inicial AEF',
                cancelButtonText: 'Cancelar',

                didOpen: () => {
                    const estadoSelect = document.getElementById("d_estado");
                    const municipioSelect = document.getElementById("d_municipio");
                    const juzgadoSelect = document.getElementById("d_juzgado");
                    const inputPrincipal = document.getElementById('d_principal');
                    const inputLetra = document.getElementById('d_principal_letra');

                    function actualizarPrincipalEnLetra() {
                        let valor = parseFloat(inputPrincipal.value);
                        inputLetra.value = (!isNaN(valor) && valor > 0) ? numeroALetras(valor) : '';
                    }
                    inputPrincipal.addEventListener('input', actualizarPrincipalEnLetra);
                    inputPrincipal.addEventListener('change', actualizarPrincipalEnLetra);
                    actualizarPrincipalEnLetra();

                    fetch("../../app/clients/get_estados.php").then(res => res.json()).then(estados => { let opciones = '<option value="">Selecciona</option>'; estados.forEach(estado => { opciones += `<option value="${estado}">${estado}</option>`; }); estadoSelect.innerHTML = opciones; if (preEstado) { estadoSelect.value = preEstado; cargarMunicipios(preEstado); } }).catch(err => console.error("Error cargando estados:", err));
                    estadoSelect.addEventListener("change", function() { cargarMunicipios(this.value); });
                    function cargarMunicipios(estado) { municipioSelect.disabled = true; juzgadoSelect.disabled = true; municipioSelect.innerHTML = '<option value="">Cargando...</option>'; juzgadoSelect.innerHTML = '<option value="">Selecciona un municipio</option>'; if (estado) { fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`).then(res => res.json()).then(municipios => { municipioSelect.disabled = false; let opciones = '<option value="">Selecciona</option>'; municipios.forEach(m => { opciones += `<option value="${m}">${m}</option>`; }); municipioSelect.innerHTML = opciones; if (preMunicipio && estado === preEstado) { municipioSelect.value = preMunicipio; cargarJuzgados(estado, preMunicipio); } }); } }
                    municipioSelect.addEventListener("change", function() { cargarJuzgados(estadoSelect.value, this.value); });
                    function cargarJuzgados(estado, municipio) { juzgadoSelect.disabled = true; juzgadoSelect.innerHTML = '<option value="">Cargando...</option>'; if (municipio) { fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`).then(res => res.json()).then(juzgados => { juzgadoSelect.disabled = false; let opciones = '<option value="">Selecciona</option>'; juzgados.forEach(j => { opciones += `<option value="${j.id}">${j.nombre}</option>`; }); juzgadoSelect.innerHTML = opciones; if (preIdJuzgado && municipio === preMunicipio) { juzgadoSelect.value = preIdJuzgado; } }); } }

                    const triggers = document.querySelectorAll('.calculadora-trigger');

                    function calcularIntereses() {
                        let principal = parseFloat(document.getElementById('d_principal').value) || 0;
                        let tasaMoraMensual = parseFloat(document.getElementById('d_tasa_mora_mensual').value) || 0; 
                        let tasaOrdAnual = parseFloat(document.getElementById('d_tasa_ordinaria').value) || 0;   
                        let fechaInicio = document.getElementById('d_fecha_mora').value;
                        let fechaFin = document.getElementById('d_fecha_calculo').value;

                        if (principal > 0 && fechaInicio && fechaFin) {
                            let f1 = new Date(fechaInicio + 'T00:00:00');
                            let f2 = new Date(fechaFin + 'T00:00:00');
                            let meses = (f2.getFullYear() - f1.getFullYear()) * 12 + (f2.getMonth() - f1.getMonth());
                            if (f2.getDate() < f1.getDate()) meses--;
                            if (meses < 0) meses = 0;
                            document.getElementById('d_meses').value = meses;

                            function formatearMoneda(numero) {
                                return Number(numero).toLocaleString('en-US', {
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 4
                                });
                            }

                            // 2. Interés Moratorio (Mensual)
                            let intMensualMora = 0; let intTotalMora = 0;
                            if (tasaMoraMensual > 0) {
                                intMensualMora = principal * (tasaMoraMensual / 100);
                                intTotalMora = intMensualMora * meses;
                            }
                            
                            document.getElementById('d_int_mensual').value = Number(intMensualMora.toFixed(4));
                            document.getElementById('d_int_total').value = Number(intTotalMora.toFixed(4));
                            document.getElementById('d_int_total_letra').value = numeroALetras(intTotalMora);

                            // 3. Interés Ordinario (Anual)
                            let intMensualOrd = 0; let intTotalOrd = 0;
                            if (tasaOrdAnual > 0) {
                                intMensualOrd = principal * ((tasaOrdAnual / 100) / 12);
                                intTotalOrd = intMensualOrd * meses;
                            }
                            
                            document.getElementById('d_ord_mensual').value = Number(intMensualOrd.toFixed(4));
                            document.getElementById('d_ord_total').value = Number(intTotalOrd.toFixed(4));
                            document.getElementById('d_ord_total_letra').value = numeroALetras(intTotalOrd);

                            // 4. Gran Total
                            let granTotal = principal + intTotalMora + intTotalOrd;
                            document.getElementById('d_gran_total').value = '$ ' + formatearMoneda(granTotal);

                        } else {
                            document.getElementById('d_meses').value = '';
                            document.getElementById('d_int_mensual').value = ''; document.getElementById('d_int_total').value = ''; document.getElementById('d_int_total_letra').value = '';
                            document.getElementById('d_ord_mensual').value = ''; document.getElementById('d_ord_total').value = ''; document.getElementById('d_ord_total_letra').value = '';
                            document.getElementById('d_gran_total').value = '';
                        }
                    }

                    triggers.forEach(input => {
                        input.addEventListener('input', calcularIntereses);
                        input.addEventListener('change', calcularIntereses);
                    });
                    
                    calcularIntereses();
                },

                preConfirm: () => {
                    const selectJuzgado = document.getElementById('d_juzgado');
                    const textoJuzgado = selectJuzgado.options[selectJuzgado.selectedIndex] ? selectJuzgado.options[selectJuzgado.selectedIndex].text : '';
                    const demandado = document.getElementById('d_demandado').value;
                    const principal = document.getElementById('d_principal').value;

                    if (!demandado || !principal || textoJuzgado === "Selecciona" || textoJuzgado === "") {
                        Swal.showValidationMessage('Por favor llena los datos obligatorios (Juzgado, Demandado y Suerte Principal)');
                        return false;
                    }

                    return {
                        tipo_documento: 'demanda',
                        juzgado: textoJuzgado,
                        demandado: demandado,
                        domicilio_dem: document.getElementById('d_domicilio_dem').value,
                        promovente: document.getElementById('d_promovente').value,
                        principal: principal,
                        principal_letra: document.getElementById('d_principal_letra').value,
                        fecha_firma: document.getElementById('d_fecha_firma').value,
                        fecha_mora: document.getElementById('d_fecha_mora').value,
                        fecha_calculo: document.getElementById('d_fecha_calculo').value,
                        meses: document.getElementById('d_meses').value,
                        
                        tasa_mora_mensual: document.getElementById('d_tasa_mora_mensual').value,
                        int_mensual: document.getElementById('d_int_mensual').value,
                        int_total: document.getElementById('d_int_total').value,
                        int_total_letra: document.getElementById('d_int_total_letra').value,

                        tasa_ordinaria: document.getElementById('d_tasa_ordinaria').value,
                        ord_mensual: document.getElementById('d_ord_mensual').value,
                        ord_total: document.getElementById('d_ord_total').value,
                        ord_total_letra: document.getElementById('d_ord_total_letra').value,

                        gran_total: document.getElementById('d_gran_total').value.replace(/[^0-9.-]+/g,"")
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Generando demanda...', text: 'Por favor espera un momento.', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
                    
                    fetch('generar_demanda.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(result.value) })
                        .then(async response => { 
                            if (!response.ok) { 
                                const errorText = await response.text(); 
                                throw new Error(errorText || 'Error desconocido del servidor'); 
                            } 
                            return response.blob(); 
                        })
                        .then(blob => {
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a'); a.style.display = 'none'; a.href = url; a.download = `Demanda_${result.value.demandado}.docx`; document.body.appendChild(a); a.click(); window.URL.revokeObjectURL(url);
                            Swal.fire({ icon: 'success', title: 'Demanda generada', text: 'La descarga ha comenzado.', timer: 2000, showConfirmButton: false });
                        })
                        .catch(error => { Swal.fire('Error', error.message || 'Hubo un problema.', 'error'); });
                }
            });
        });
    }
});