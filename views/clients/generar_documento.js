document.addEventListener('DOMContentLoaded', function() {

    function numeroALetras(num) {
        const unidades = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
        const decenas = ['DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE'];
        const dieces = ['', '', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
        const centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];
        function convertirGrupo(n) { let output = ''; if (n === 100) return "CIEN"; let c = Math.floor(n / 100); let d = Math.floor((n % 100) / 10); let u = n % 10; if (c > 0) output += centenas[c] + ' '; if (d === 1) { output += decenas[u]; } else if (d === 2 && u > 0) { output += 'VEINTI' + unidades[u].toLowerCase(); } else { if (d > 0) output += dieces[d]; if (d > 0 && u > 0) output += ' Y '; if (u > 0) output += unidades[u]; } return output.trim(); }
        function convertir(num) { if (num === 0) return 'CERO'; let miles = Math.floor(num / 1000); let cientos = num % 1000; let texto = ''; if (miles > 0) { if (miles === 1) { texto += 'MIL '; } else { texto += convertirGrupo(miles) + ' MIL '; } } if (cientos > 0) { texto += convertirGrupo(cientos); } return texto.trim(); }
        let entero = Math.floor(num); let centavos = Math.round((num - entero) * 100); let texto = convertir(entero) + ' PESOS ' + (centavos < 10 ? '0' : '') + centavos + '/100 M.N.';
        texto = texto.replace(/UNO PESOS/g, 'UN PESOS').replace(/ Y UNO PESOS/g, ' Y UN PESOS').replace(/VEINTIUNO PESOS/g, 'VEINTIUN PESOS');
        return texto.toLowerCase().replace(/\b\w/g, function(letra) { return letra.toUpperCase(); });
    }

    function numeroALetrasPorcentaje(num) {
        const unidades = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
        const decenas = ['DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE'];
        const dieces = ['', '', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
        const centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];
        function convertirGrupo(n) { let output = ''; if (n === 100) return "CIEN"; let c = Math.floor(n / 100); let d = Math.floor((n % 100) / 10); let u = n % 10; if (c > 0) output += centenas[c] + ' '; if (d === 1) { output += decenas[u]; } else if (d === 2 && u > 0) { output += 'VEINTI' + unidades[u].toLowerCase(); } else { if (d > 0) output += dieces[d]; if (d > 0 && u > 0) output += ' Y '; if (u > 0) output += unidades[u]; } return output.trim(); }
        
        let entero = Math.floor(num); 
        let decimales = Math.round((num - entero) * 100);
        let texto = convertirGrupo(entero);
        if(decimales > 0) {
            texto += " PUNTO " + convertirGrupo(decimales);
        }
        texto = texto.replace(/UNO/g, 'UN');
        let t = texto.toLowerCase();
        return t.charAt(0).toUpperCase() + t.slice(1);
    }

    // ==========================================
    // CONFIGURACIÓN DE FORMATOS
    // ==========================================
    const docConfigs = {
        escrito_inicial: {
            titulo: 'Datos para Escrito Inicial (Expedientes Legal EdoMex)',
            htmlCamposExtra: '',
            defaultTitular: 'FINANCIERA INDEPENDENCIA, SOCIEDAD ANONIMA BURSATIL DE CAPITAL VARIABLE, SOCIEDAD FINANCIERA DE OBJETO MULTIPLE, ENTIDAD NO REGULADA',
            incluirOpcionesAval: false
        },
        aef: {
            titulo: 'Datos para Demanda de Apoyo Económico Familiar (AEF)',
            htmlCamposExtra: '',
            defaultTitular: 'APOYO ECONOMICO FAMILIAR, SOCIEDAD ANONIMA DE CAPITAL VARIABLE, SOCIEDAD FINANCIERA DE OBJETO MULTIPLE, ENTIDAD NO REGULADA',
            incluirOpcionesAval: false
        },
        demanda_segac: {
            titulo: 'Datos para Demanda SEGAC (Estado de México)',
            htmlCamposExtra: `
                <div class="col-md-12 mb-2">
                    <label class="form-label mb-0 fw-bold">Nombre del Aval (Dejar en blanco si no aplica):</label>
                    <input type="text" id="e_ingreso_futuro_aval" class="form-control form-control-sm" placeholder="EJ. JUAN PEREZ LOPEZ">
                </div>
            `,
            defaultTitular: 'APOYO ECONOMICO FAMILIAR, SOCIEDAD ANONIMA DE CAPITAL VARIABLE, SOCIEDAD FINANCIERA DE OBJETO MULTIPLE, ENTIDAD NO REGULADA',
            incluirOpcionesAval: true
        },
        promocion: {
            titulo: 'Datos para Generar Promoción',
            htmlCamposExtra: '',
            defaultTitular: 'APOYO ECONOMICO FAMILIAR, SOCIEDAD ANONIMA DE CAPITAL VARIABLE, SOCIEDAD FINANCIERA DE OBJETO MULTIPLE, ENTIDAD NO REGULADA',
            incluirOpcionesAval: false
        }
    };

    function attachGenerador(btnId, tipoDocKey) {
        const btn = document.getElementById(btnId);
        if (!btn) return;

        btn.addEventListener('click', function() {
            let idCuenta = (this.getAttribute('data-id-cuenta') || '').trim();
            let expedienteCu = (this.getAttribute('data-expediente-interno') || this.getAttribute('data-expediente') || '').trim();
            let nombreDemandado = (this.getAttribute('data-demandado') || '').trim();
            let rfcDemandado = (this.getAttribute('data-rfc') || '').trim();
            let curpDemandado = (this.getAttribute('data-curp') || '').trim();
            let nssDemandado = (this.getAttribute('data-nss') || '').trim();
            let preEstado = (this.getAttribute('data-estado') || '').trim();
            let preMunicipio = (this.getAttribute('data-municipio') || '').trim();
            let preIdJuzgado = (this.getAttribute('data-id-juzgado') || '').trim();
            let prePrincipal = (this.getAttribute('data-principal') || '').trim();
            let preFechaFirma = (this.getAttribute('data-fechafirma') || '').trim();
            let preFechaMora = (this.getAttribute('data-fechamora') || '').trim();
            let preDireccion = (this.getAttribute('data-direccion') || '').trim();

            let config = docConfigs[tipoDocKey];

            Swal.fire({
                title: config.titulo,
                width: '950px',
                html: `
                <form id="formDoc" class="text-start" style="font-size: 14px;">
                    
                    <h6 class="fw-bold border-bottom pb-1">1. Datos Generales y Domicilios</h6>
                    <div class="row mb-3"> 
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Estado:</label><select id="e_estado" class="form-select form-select-sm"><option value="">Cargando...</option></select></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Municipio:</label><select id="e_municipio" class="form-select form-select-sm" disabled><option value="">Selecciona</option></select></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Juzgado Asignado:</label><select id="e_juzgado" class="form-select form-select-sm" disabled><option value="">Selecciona</option></select></div>
                        <div class="col-md-12 mb-2 mt-2"><label class="form-label mb-0 fw-bold">Demandado:</label><input type="text" id="e_demandado" class="form-control form-control-sm" value="${nombreDemandado}"></div>
                        <div class="col-md-4 mb-2 mt-2"><label class="form-label mb-0 fw-bold">RFC Demandado:</label><input type="text" id="e_rfc_demandado" class="form-control form-control-sm" value="${rfcDemandado}" placeholder="Opcional"></div>
                        <div class="col-md-4 mb-2 mt-2"><label class="form-label mb-0 fw-bold">CURP Demandado:</label><input type="text" id="e_curp_demandado" class="form-control form-control-sm" value="${curpDemandado}" placeholder="Opcional"></div>
                        <div class="col-md-4 mb-2 mt-2"><label class="form-label mb-0 fw-bold">NSS Demandado:</label><input type="text" id="e_nss_demandado" class="form-control form-control-sm" value="${nssDemandado}" placeholder="Opcional"></div>
                        <div class="col-md-12 mb-2"><label class="form-label mb-0 fw-bold">Domicilio del Demandado:</label><textarea id="e_domicilio_dem" class="form-control form-control-sm" rows="2">${preDireccion}</textarea></div>
                        
                        ${config.htmlCamposExtra}

                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-0 fw-bold">Domicilio de Embargo:</label>
                            <select id="e_tipo_domicilio" class="form-select form-select-sm">
                                <option value="mismo">Usar mismo Domicilio del Demandado</option>
                                <option value="otro">Ingresar otro domicilio</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-2" id="div_otro_domicilio" style="display:none;">
                            <label class="form-label mb-0 fw-bold">Especificar Domicilio de Embargo:</label>
                            <textarea id="e_domicilio_embargo" class="form-control form-control-sm" rows="2"></textarea>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-1">2. Personas e Involucrados</h6>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-2">
                            <label class="form-label mb-0 fw-bold">Titular Original del Documento:</label>
                            <select id="e_titular_original" class="form-select form-select-sm">
                                <option value="APOYO ECONOMICO FAMILIAR, SOCIEDAD ANONIMA DE CAPITAL VARIABLE, SOCIEDAD FINANCIERA DE OBJETO MULTIPLE, ENTIDAD NO REGULADA" ${config.defaultTitular.includes('APOYO') ? 'selected' : ''}>APOYO ECONOMICO FAMILIAR</option>
                                <option value="FINANCIERA INDEPENDENCIA, SOCIEDAD ANONIMA BURSATIL DE CAPITAL VARIABLE, SOCIEDAD FINANCIERA DE OBJETO MULTIPLE, ENTIDAD NO REGULADA" ${config.defaultTitular.includes('INDEPENDENCIA') ? 'selected' : ''}>FINANCIERA INDEPENDENCIA</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-0 fw-bold">Primer Endosante:</label>
                            <select id="e_primer_endosante" class="form-select form-select-sm">
                                <option value="JORGE EMERSON COLIN FIERRO">JORGE EMERSON COLIN FIERRO</option>
                                <option value="JOSE HERNANDEZ MORENO">JOSE HERNANDEZ MORENO</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-0 fw-bold">Fecha de endoso a CAHM:</label>
                            <input type="date" id="e_fecha_endoso_secundarios" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-0 fw-bold">¿Incluye Tabla Amortización?:</label>
                            <select id="e_incluye_tabla" class="form-select form-select-sm">
                                <option value="si">Sí</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-0 fw-bold">Endosatarios que ratifican en escrito inicial:</label>
                            <div id="lista_endosatarios_ratifican" class="border rounded p-2 bg-light" style="max-height:160px;overflow-y:auto;">
                                <span class="small text-muted">Cargando usuarios...</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-0 fw-bold">Endosatarios pendientes de ratificar:</label>
                            <div id="lista_endosatarios_pendientes" class="border rounded p-2 bg-light" style="max-height:160px;overflow-y:auto;">
                                <span class="small text-muted">Cargando usuarios...</span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-1">3. Cantidades y Fechas Clave</h6>
                    <div class="row mb-3">
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Suerte Principal ($):</label><input type="number" id="e_principal" class="form-control form-control-sm calc-trigger" value="${prePrincipal}"></div>
                        <div class="col-md-8 mb-2"><label class="form-label mb-0 fw-bold">Suerte Principal (En letras):</label><input type="text" id="e_principal_letra" class="form-control form-control-sm bg-light" readonly></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Fecha Firma (Pagaré):</label><input type="date" id="e_fecha_firma_pagare" class="form-control form-control-sm" value="${preFechaFirma}"></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Fecha Pago Inicial Tabla Amort:</label><input type="date" id="e_fecha_firma" class="form-control form-control-sm calc-trigger" value=""></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Fecha Ingreso Demanda (Cálculo):</label><input type="date" id="e_fecha_calculo" class="form-control form-control-sm calc-trigger"></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Fecha Pago Final Tabla Amort:</label><input type="date" id="e_vencimiento_final_credito" class="form-control form-control-sm" value="${preFechaMora}"></div>
                        <div class="col-md-12 mb-2"><label class="form-label mb-0 fw-bold">Tiempo transcurrido (Años y Meses):</label><input type="text" id="e_anios_meses" class="form-control form-control-sm bg-light" readonly></div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-1">4. Cálculo Interés Ordinario</h6>
                    <div class="row mb-3">
                        <div class="col-md-3 mb-2"><label class="form-label mb-0 fw-bold">% Anual Reducido:</label><input type="number" id="e_tasa_anual" class="form-control form-control-sm calc-trigger" value="53"></div>
                        <div class="col-md-5 mb-2"><label class="form-label mb-0 fw-bold">% Anual (En letras):</label><input type="text" id="e_tasa_anual_letra" class="form-control form-control-sm bg-light" readonly></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">% Mensual Aplicable:</label><input type="number" id="e_tasa_mensual" class="form-control form-control-sm bg-light" readonly></div>
                        
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Interés Mensual ($):</label><input type="number" id="e_int_mensual" class="form-control form-control-sm bg-light" readonly></div>
                        <div class="col-md-4 mb-2"><label class="form-label mb-0 fw-bold">Total Interés Acumulado ($):</label><input type="number" id="e_int_total" class="form-control form-control-sm bg-light" readonly><input type="hidden" id="e_int_total_letra"></div>
                        
                        <div class="col-md-12 mt-3 text-end">
                            <label class="form-label mb-0 fw-bold fs-5">GRAN TOTAL (Principal + Intereses):</label>
                            <input type="text" id="e_gran_total" class="form-control form-control-lg bg-light fw-bold text-end" readonly><input type="hidden" id="e_gran_total_letra">
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-1">5. Documentación Adicional a Adjuntar</h6>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-2">
                            <div class="border rounded p-2 bg-light">
                                <p class="small text-muted mb-2">Selecciona los documentos que se anexan al escrito. Cada selección agrega el texto correspondiente a los hechos automáticamente.</p>

                                <div class="form-check mb-1">
                                    <input class="form-check-input seg-doc-check" type="checkbox" id="doc_tabla_amort" value="tabla_amort">
                                    <label class="form-check-label fw-bold" for="doc_tabla_amort">Tabla de Amortización</label>
                                </div>
                                <div id="campos_tabla_amort" class="ms-4 mb-2 p-2 border rounded bg-white" style="display:none">
                                    <div class="row">
                                        <div class="col-md-6 mb-1"><label class="form-label mb-0 small fw-bold">Fecha inicio de amortizaciones:</label><input type="date" id="e_fecha_inicio_amort" class="form-control form-control-sm bg-light" readonly></div>
                                        <div class="col-md-6 mb-1"><label class="form-label mb-0 small fw-bold">Periodicidad de pagos:</label><select id="e_periodicidad_amort" class="form-select form-select-sm"><option value="7 días naturales">7 días naturales</option><option value="15 días naturales">15 días naturales</option><option value="30 días naturales">30 días naturales</option></select></div>
                                    </div>
                                </div>

                                <div class="form-check mb-1">
                                    <input class="form-check-input seg-doc-check" type="checkbox" id="doc_solicitud_credito" value="solicitud_credito">
                                    <label class="form-check-label fw-bold" for="doc_solicitud_credito">Solicitud de Crédito</label>
                                </div>

                                <div class="form-check mb-1">
                                    <input class="form-check-input seg-doc-check" type="checkbox" id="doc_formato_visita" value="formato_visita">
                                    <label class="form-check-label fw-bold" for="doc_formato_visita">Formato de Visita a Domicilio</label>
                                </div>

                                <div class="form-check mb-1">
                                    <input class="form-check-input seg-doc-check" type="checkbox" id="doc_ine" value="ine">
                                    <label class="form-check-label fw-bold" for="doc_ine">Copia Credencial para Votar (INE)</label>
                                </div>

                                <div class="form-check mb-1">
                                    <input class="form-check-input seg-doc-check" type="checkbox" id="doc_cheque" value="cheque">
                                    <label class="form-check-label fw-bold" for="doc_cheque">Cheque BBVA BANCOMER</label>
                                </div>
                                <div id="campos_cheque" class="ms-4 mb-2 p-2 border rounded bg-white" style="display:none">
                                    <div class="row">
                                        <div class="col-md-6 mb-1"><label class="form-label mb-0 small fw-bold">Fecha del Cheque:</label><input type="date" id="e_fecha_cheque" class="form-control form-control-sm"></div>
                                    </div>
                                </div>

                                <div class="form-check mb-1">
                                    <input class="form-check-input seg-doc-check" type="checkbox" id="doc_comprobante" value="comprobante">
                                    <label class="form-check-label fw-bold" for="doc_comprobante">Comprobante de Domicilio</label>
                                </div>
                                <div id="campos_comprobante" class="ms-4 mb-2 p-2 border rounded bg-white" style="display:none">
                                    <div class="row">
                                        <div class="col-md-5 mb-1">
                                            <label class="form-label mb-0 small fw-bold">Tipo:</label>
                                            <select id="e_tipo_comprobante" class="form-select form-select-sm">
                                                <option value="CFE">CFE</option>
                                                <option value="TELMEX">TELMEX</option>
                                                <option value="IZZI">IZZI</option>
                                                <option value="TOTALPLAY">TOTALPLAY</option>
                                                <option value="OTRO">Otro...</option>
                                            </select>
                                            <input type="text" id="e_tipo_comprobante_otro" class="form-control form-control-sm mt-1" placeholder="Especifica el tipo..." style="display:none;">
                                        </div>
                                        <div class="col-md-7 mb-1">
                                            <label class="form-label mb-0 small fw-bold">Emisor (Quien lo emite):</label>
                                            <select id="e_emisor_comprobante" class="form-select form-select-sm">
                                                <option value="COMISIÓN FEDERAL DE ELECTRICIDAD">COMISIÓN FEDERAL DE ELECTRICIDAD</option>
                                            </select>
                                            <input type="text" id="e_emisor_comprobante_otro" class="form-control form-control-sm mt-1" placeholder="Nombre completo del emisor..." style="display:none;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                `,
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Generar Documento',
                cancelButtonText: 'Cancelar',

                didOpen: () => {
                    const estadoSelect = document.getElementById("e_estado");
                    const municipioSelect = document.getElementById("e_municipio");
                    const juzgadoSelect = document.getElementById("e_juzgado");
                    
                    const tipoDomSelect = document.getElementById("e_tipo_domicilio");
                    const divOtroDom = document.getElementById("div_otro_domicilio");

                    tipoDomSelect.addEventListener("change", function() {
                        if(this.value === 'otro') {
                            divOtroDom.style.display = 'block';
                        } else {
                            divOtroDom.style.display = 'none';
                        }
                    });

                    // Mostrar/ocultar campos de documentacion adicional
                    const docFieldMap = { 'doc_tabla_amort': 'campos_tabla_amort', 'doc_cheque': 'campos_cheque', 'doc_comprobante': 'campos_comprobante' };
                    document.querySelectorAll('.seg-doc-check').forEach(cb => {
                        cb.addEventListener('change', function() {
                            if (docFieldMap[this.id]) document.getElementById(docFieldMap[this.id]).style.display = this.checked ? 'block' : 'none';
                        });
                    });

                    // Cargar usuarios activos para endosatarios
                    fetch("../../app/clients/get_usuarios_activos.php")
                        .then(res => res.json())
                        .then(usuarios => {
                            let htmlRat = '';
                            let htmlPen = '';
                            usuarios.forEach((nombre, idx) => {
                                htmlRat += '<div class="form-check mb-1"><input class="form-check-input endos-rat-check" type="checkbox" id="rat_' + idx + '" value="' + nombre + '"><label class="form-check-label fw-bold" for="rat_' + idx + '">' + nombre + '</label></div>';
                                htmlPen += '<div class="form-check mb-1"><input class="form-check-input endos-pen-check" type="checkbox" id="pen_' + idx + '" value="' + nombre + '"><label class="form-check-label fw-bold" for="pen_' + idx + '">' + nombre + '</label></div>';
                            });
                            const divRat = document.getElementById('lista_endosatarios_ratifican');
                            const divPen = document.getElementById('lista_endosatarios_pendientes');
                            if (divRat) divRat.innerHTML = htmlRat || '<span class="small text-muted">Sin usuarios activos</span>';
                            if (divPen) divPen.innerHTML = htmlPen || '<span class="small text-muted">Sin usuarios activos</span>';
                        })
                        .catch(err => console.error('Error cargando usuarios:', err));

                    // Sincronizar Fecha Pago Inicial Tabla Amort → Fecha inicio de amortizaciones
                    const fechaFirmaInput = document.getElementById('e_fecha_firma');
                    const fechaInicioAmort = document.getElementById('e_fecha_inicio_amort');
                    function sincronizarFechaAmort() {
                        if (fechaInicioAmort) fechaInicioAmort.value = fechaFirmaInput ? fechaFirmaInput.value : '';
                    }
                    if (fechaFirmaInput) {
                        fechaFirmaInput.addEventListener('input', sincronizarFechaAmort);
                        fechaFirmaInput.addEventListener('change', sincronizarFechaAmort);
                    }

                    // Emisores por tipo de comprobante
                    const emisoresPorTipo = {
                        'CFE':       ['COMISIÓN FEDERAL DE ELECTRICIDAD'],
                        'TELMEX':    ['TELÉFONOS DE MÉXICO, SOCIEDAD ANÓNIMA DE CAPITAL VARIABLE'],
                        'IZZI':      ['IZZI TELECOM, SOCIEDAD ANÓNIMA DE CAPITAL VARIABLE'],
                        'TOTALPLAY': ['TOTALPLAY TELECOMUNICACIONES, SOCIEDAD ANÓNIMA DE CAPITAL VARIABLE']
                    };

                    function actualizarEmisor(tipo) {
                        const selectEmisor = document.getElementById('e_emisor_comprobante');
                        const inputEmisorOtro = document.getElementById('e_emisor_comprobante_otro');
                        const inputTipoOtro = document.getElementById('e_tipo_comprobante_otro');
                        const esOtro = tipo === 'OTRO';

                        // Mostrar/ocultar campo libre de tipo
                        if (inputTipoOtro) inputTipoOtro.style.display = esOtro ? 'block' : 'none';

                        // Mostrar/ocultar select/input emisor
                        if (selectEmisor) selectEmisor.style.display = esOtro ? 'none' : 'block';
                        if (inputEmisorOtro) inputEmisorOtro.style.display = esOtro ? 'block' : 'none';

                        if (!esOtro && selectEmisor && emisoresPorTipo[tipo]) {
                            let opciones = '';
                            emisoresPorTipo[tipo].forEach(e => { opciones += `<option value="${e}">${e}</option>`; });
                            selectEmisor.innerHTML = opciones;
                        }
                    }

                    const selectTipoComp = document.getElementById('e_tipo_comprobante');
                    if (selectTipoComp) {
                        selectTipoComp.addEventListener('change', function() { actualizarEmisor(this.value); });
                        // Inicializar con el valor por defecto (CFE)
                        actualizarEmisor(selectTipoComp.value);
                    }


                    // Cargar Estados/Municipios/Juzgados
                    function actualizarTituloJurisdiccion() {
                        const titleEl = Swal.getTitle();
                        if (!titleEl || tipoDocKey !== 'escrito_inicial') return;
                        const txt = estadoSelect.options[estadoSelect.selectedIndex] ? estadoSelect.options[estadoSelect.selectedIndex].text : '';
                        const upper = txt.toUpperCase();
                        const esCdmx = (upper.includes('MEXICO') && upper.includes('CIUDAD')) || upper.includes('CDMX');
                        titleEl.textContent = esCdmx 
                            ? 'Datos para Escrito Inicial (Expedientes Legal CDMX)' 
                            : 'Datos para Escrito Inicial (Expedientes Legal EdoMex)';
                    }

                    fetch("../../app/clients/get_estados.php").then(res => res.json()).then(estados => { 
                        let opciones = '<option value="">Selecciona</option>'; 
                        estados.forEach(estado => { opciones += `<option value="${estado}">${estado}</option>`; }); 
                        estadoSelect.innerHTML = opciones; 
                        if (preEstado) { 
                            estadoSelect.value = preEstado; 
                            cargarMunicipios(preEstado); 
                        } 
                        actualizarTituloJurisdiccion();
                    }).catch(err => console.error("Error cargando estados:", err));

                    estadoSelect.addEventListener("change", function() { 
                        actualizarTituloJurisdiccion();
                        cargarMunicipios(this.value); 
                    });
                    function cargarMunicipios(estado) { municipioSelect.disabled = true; juzgadoSelect.disabled = true; municipioSelect.innerHTML = '<option value="">Cargando...</option>'; juzgadoSelect.innerHTML = '<option value="">Selecciona un municipio</option>'; if (estado) { fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`).then(res => res.json()).then(municipios => { municipioSelect.disabled = false; let opciones = '<option value="">Selecciona</option>'; municipios.forEach(m => { opciones += `<option value="${m}">${m}</option>`; }); municipioSelect.innerHTML = opciones; if (preMunicipio && estado === preEstado) { municipioSelect.value = preMunicipio; cargarJuzgados(estado, preMunicipio); } }); } }
                    municipioSelect.addEventListener("change", function() { cargarJuzgados(estadoSelect.value, this.value); });
                    function cargarJuzgados(estado, municipio) { juzgadoSelect.disabled = true; juzgadoSelect.innerHTML = '<option value="">Cargando...</option>'; if (municipio) { fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`).then(res => res.json()).then(juzgados => { juzgadoSelect.disabled = false; let opciones = '<option value="">Selecciona</option>'; juzgados.forEach(j => { opciones += `<option value="${j.id}" data-principal="${j.principal || ''}">${j.nombre}</option>`; }); juzgadoSelect.innerHTML = opciones; if (preIdJuzgado && municipio === preMunicipio) { juzgadoSelect.value = preIdJuzgado; } }); } }

                    const triggers = document.querySelectorAll('.calc-trigger');
                    const inputPrincipal = document.getElementById('e_principal');
                    const inputLetra = document.getElementById('e_principal_letra');

                    function calcularTodo() {
                        // 1. Suerte principal en letras
                        let principal = parseFloat(inputPrincipal.value) || 0;
                        inputLetra.value = (!isNaN(principal) && principal > 0) ? numeroALetras(principal) : '';

                        // 2. Tasas
                        let tasaAnual = parseFloat(document.getElementById('e_tasa_anual').value) || 0;
                        document.getElementById('e_tasa_anual_letra').value = tasaAnual > 0 ? numeroALetrasPorcentaje(tasaAnual) + ' por ciento' : '';
                        let tasaMensual = tasaAnual / 12;
                        document.getElementById('e_tasa_mensual').value = Number(tasaMensual.toFixed(4));

                        // 3. Fechas y Meses
                        let fechaInicio = document.getElementById('e_fecha_firma').value;
                        let fechaFin = document.getElementById('e_fecha_calculo').value;
                        let mesesCompletos = 0;

                        if (fechaInicio && fechaFin) {
                            let f1 = new Date(fechaInicio + 'T00:00:00');
                            let f2 = new Date(fechaFin + 'T00:00:00');
                            let m = (f2.getFullYear() - f1.getFullYear()) * 12 + (f2.getMonth() - f1.getMonth());
                            if (f2.getDate() < f1.getDate()) m--;
                            if (m < 0) m = 0;
                            mesesCompletos = m;

                            let anios = Math.floor(mesesCompletos / 12);
                            let mesesRestantes = mesesCompletos % 12;
                            document.getElementById('e_anios_meses').value = `${anios} a\u00f1os con ${mesesRestantes} meses (${mesesCompletos} meses completos)`;
                        } else {
                            document.getElementById('e_anios_meses').value = '';
                        }

                        // 4. Intereses
                        let intMensual = 0;
                        let intTotal = 0;
                        if(principal > 0 && tasaMensual > 0) {
                            intMensual = principal * (tasaMensual / 100);
                            intTotal = intMensual * mesesCompletos;
                        }
                        
                        document.getElementById('e_int_mensual').value = Number(intMensual.toFixed(4));
                        document.getElementById('e_int_total').value = Number(intTotal.toFixed(4));
                        document.getElementById('e_int_total_letra').value = intTotal > 0 ? numeroALetras(intTotal) : '';

                        // 5. Gran Total
                        let granTotal = principal + intTotal;
                        function formatearMoneda(numero) {
                            return Number(numero).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 4 });
                        }
                        document.getElementById('e_gran_total').value = granTotal > 0 ? '$ ' + formatearMoneda(granTotal) : '';
                        document.getElementById('e_gran_total_letra').value = granTotal > 0 ? numeroALetras(granTotal) : '';
                    }

                    triggers.forEach(input => {
                        input.addEventListener('input', calcularTodo);
                        input.addEventListener('change', calcularTodo);
                    });
                    
                    const draftKey = `draft_${tipoDocKey}_${idCuenta}`;

                    try {
                        let draft = sessionStorage.getItem(draftKey);
                        if (draft) {
                            draft = JSON.parse(draft);
                            const camposText = ['e_titular_original', 'e_primer_endosante', 'e_fecha_endoso_secundarios', 'e_incluye_tabla', 'e_tipo_domicilio', 'e_domicilio_embargo', 'e_fecha_firma_pagare', 'e_fecha_firma', 'e_fecha_calculo', 'e_vencimiento_final_credito', 'e_principal', 'e_tasa_anual', 'e_ingreso_futuro_aval'];
                            camposText.forEach(c => {
                                if (draft[c] !== undefined && document.getElementById(c)) {
                                    document.getElementById(c).value = draft[c];
                                }
                            });
                            if(draft.e_tipo_domicilio === 'otro' && document.getElementById("div_otro_domicilio")) {
                                document.getElementById("div_otro_domicilio").style.display = 'block';
                            }
                        }
                    } catch(e) { console.error("Error al cargar borrador", e); }

                    Swal.getPopup().addEventListener('input', () => {
                        let currentDraft = {
                            e_titular_original: document.getElementById('e_titular_original') ? document.getElementById('e_titular_original').value : '',
                            e_primer_endosante: document.getElementById('e_primer_endosante') ? document.getElementById('e_primer_endosante').value : '',
                            e_fecha_endoso_secundarios: document.getElementById('e_fecha_endoso_secundarios') ? document.getElementById('e_fecha_endoso_secundarios').value : '',
                            e_incluye_tabla: document.getElementById('e_incluye_tabla') ? document.getElementById('e_incluye_tabla').value : 'si',
                            e_tipo_domicilio: document.getElementById('e_tipo_domicilio') ? document.getElementById('e_tipo_domicilio').value : '',
                            e_domicilio_embargo: document.getElementById('e_domicilio_embargo') ? document.getElementById('e_domicilio_embargo').value : '',
                            e_fecha_firma_pagare: document.getElementById('e_fecha_firma_pagare') ? document.getElementById('e_fecha_firma_pagare').value : '',
                            e_fecha_firma: document.getElementById('e_fecha_firma') ? document.getElementById('e_fecha_firma').value : '',
                            e_fecha_calculo: document.getElementById('e_fecha_calculo') ? document.getElementById('e_fecha_calculo').value : '',
                            e_vencimiento_final_credito: document.getElementById('e_vencimiento_final_credito') ? document.getElementById('e_vencimiento_final_credito').value : '',
                            e_principal: document.getElementById('e_principal') ? document.getElementById('e_principal').value : '',
                            e_tasa_anual: document.getElementById('e_tasa_anual') ? document.getElementById('e_tasa_anual').value : '',
                            e_ingreso_futuro_aval: document.getElementById('e_ingreso_futuro_aval') ? document.getElementById('e_ingreso_futuro_aval').value : ''
                        };
                        sessionStorage.setItem(draftKey, JSON.stringify(currentDraft));
                    });

                    Swal.getPopup().addEventListener('change', () => {
                        Swal.getPopup().dispatchEvent(new Event('input'));
                    });

                    calcularTodo();
                },

                preConfirm: () => {
                    const selectJuzgado = document.getElementById('e_juzgado');
                    const selectMunicipio = document.getElementById('e_municipio');
                    const selectedOptionJuzgado = selectJuzgado.options[selectJuzgado.selectedIndex];
                    const textoJuzgado = selectedOptionJuzgado ? (selectedOptionJuzgado.getAttribute('data-principal') || selectedOptionJuzgado.text) : '';
                    const textoMunicipio = selectMunicipio.options[selectMunicipio.selectedIndex] ? selectMunicipio.options[selectMunicipio.selectedIndex].text : '';
                    const demandado = document.getElementById('e_demandado').value;
                    const principal = document.getElementById('e_principal').value;

                    if (!demandado || !principal || textoJuzgado === "Selecciona" || textoJuzgado === "") {
                        Swal.showValidationMessage('Por favor llena los datos obligatorios (Juzgado, Demandado y Suerte Principal)');
                        return false;
                    }

                    let domicilioDemandado = document.getElementById('e_domicilio_dem').value;
                    let tipoDom = document.getElementById('e_tipo_domicilio').value;
                    let domicilioEmbargo = tipoDom === 'otro' ? document.getElementById('e_domicilio_embargo').value : domicilioDemandado;

                    const selectEstado = document.getElementById('e_estado');
                    const textoEstado = selectEstado && selectEstado.options[selectEstado.selectedIndex] ? selectEstado.options[selectEstado.selectedIndex].text : '';
                    const upperEstado = textoEstado.toUpperCase();
                    const jurisdiccion = (upperEstado.includes('MEXICO') && upperEstado.includes('CIUDAD')) || upperEstado.includes('CDMX') ? 'cdmx' : 'edomex';

                    return {
                        tipo_documento: tipoDocKey,
                        jurisdiccion: jurisdiccion,
                        estado: textoEstado,
                        id_cuenta: idCuenta,
                        expediente_cu: expedienteCu,
                        juzgado: textoJuzgado,
                        municipio: textoMunicipio,
                        demandado: demandado,
                        rfc_demandado: document.getElementById('e_rfc_demandado').value,
                        curp_demandado: document.getElementById('e_curp_demandado').value,
                        nss_demandado: document.getElementById('e_nss_demandado').value,
                        domicilio_demandado: domicilioDemandado,
                        domicilio_embargo: domicilioEmbargo,
                        titular_original: document.getElementById('e_titular_original').value,
                        primer_endosante: document.getElementById('e_primer_endosante').value,
                        incluye_tabla: document.getElementById('e_incluye_tabla').value,
                        
                        ingreso_futuro_aval: document.getElementById('e_ingreso_futuro_aval') ? document.getElementById('e_ingreso_futuro_aval').value : '',

                        suerte_principal: principal,
                        suerte_principal_letra: document.getElementById('e_principal_letra').value,
                        fecha_firma_pagare: document.getElementById('e_fecha_firma_pagare').value,
                        fecha_firma: document.getElementById('e_fecha_firma').value,
                        fecha_ingreso_demanda: document.getElementById('e_fecha_calculo').value,
                        fecha_endoso_secundarios: document.getElementById('e_fecha_endoso_secundarios').value,
                        vencimiento_final_credito: document.getElementById('e_vencimiento_final_credito').value,

                        porcentaje_anual: document.getElementById('e_tasa_anual').value,
                        porcentaje_anual_letra: document.getElementById('e_tasa_anual_letra').value,
                        porcentaje_mensual: document.getElementById('e_tasa_mensual').value,
                        
                        meses: document.getElementById('e_anios_meses').value.match(/\((\d+) meses completos\)/) ? document.getElementById('e_anios_meses').value.match(/\((\d+) meses completos\)/)[1] : 0,
                        anios_meses: document.getElementById('e_anios_meses').value.split(' (')[0],
                        
                        monto_int_mensual: document.getElementById('e_int_mensual').value,
                        monto_int_calculado: document.getElementById('e_int_total').value,
                        monto_int_calculado_letra: document.getElementById('e_int_total_letra').value,

                        total: document.getElementById('e_gran_total').value.replace(/[^0-9.-]+/g,""),
                        total_letra: document.getElementById('e_gran_total_letra').value,

                        // Documentacion adicional
                        docs_seleccionados: Array.from(document.querySelectorAll('.seg-doc-check:checked')).map(cb => cb.value),
                        fecha_inicio_amort: document.getElementById('e_fecha_inicio_amort') ? document.getElementById('e_fecha_inicio_amort').value : '',
                        periodicidad_amort: document.getElementById('e_periodicidad_amort') ? document.getElementById('e_periodicidad_amort').value : '',
                        fecha_cheque: document.getElementById('e_fecha_cheque') ? document.getElementById('e_fecha_cheque').value : '',
                        tipo_comprobante: (function() {
                            const sel = document.getElementById('e_tipo_comprobante');
                            if (!sel) return '';
                            return sel.value === 'OTRO'
                                ? (document.getElementById('e_tipo_comprobante_otro') ? document.getElementById('e_tipo_comprobante_otro').value : '')
                                : sel.value;
                        })(),
                        emisor_comprobante: (function() {
                            const sel = document.getElementById('e_tipo_comprobante');
                            if (!sel) return '';
                            return sel.value === 'OTRO'
                                ? (document.getElementById('e_emisor_comprobante_otro') ? document.getElementById('e_emisor_comprobante_otro').value : '')
                                : (document.getElementById('e_emisor_comprobante') ? document.getElementById('e_emisor_comprobante').value : '');
                        })(),

                        // Endosatarios (concatenados con Y/O)
                        endosatarios_ratifican: Array.from(document.querySelectorAll('.endos-rat-check:checked')).map(cb => cb.value).join(' Y/O '),
                        endosatarios_pendientes: Array.from(document.querySelectorAll('.endos-pen-check:checked')).map(cb => cb.value).join(' Y/O ')
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const draftKey = `draft_${tipoDocKey}_${idCuenta}`;
                    sessionStorage.removeItem(draftKey);
                    
                    Swal.fire({ title: 'Generando documento...', text: 'Por favor espera un momento.', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
                    
                    fetch('generar_documento.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(result.value) })
                        .then(async response => { 
                            if (!response.ok) { 
                                const errorText = await response.text(); 
                                throw new Error(errorText || 'Error desconocido del servidor'); 
                            } 
                            return response.blob(); 
                        })
                        .then(blob => {
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a'); a.style.display = 'none'; a.href = url; 
                            
                            let docPrefix = tipoDocKey.toUpperCase();
                            if (tipoDocKey === 'escrito_inicial') {
                                docPrefix = (result.value.jurisdiccion === 'cdmx') ? 'ESCRITO_INICIAL_CDMX' : 'ESCRITO_INICIAL_EDOMEX';
                            }
                            a.download = `${docPrefix}_${result.value.demandado.replace(/ /g, '_')}.docx`; 
                            
                            document.body.appendChild(a); a.click(); window.URL.revokeObjectURL(url);
                            Swal.fire({ icon: 'success', title: 'Documento generado', text: 'La descarga ha comenzado.', timer: 2000, showConfirmButton: false });
                        })
                        .catch(error => { Swal.fire('Error', error.message || 'Hubo un problema.', 'error'); });
                }
            });
        });
    }

    // Attach listeners
    attachGenerador('btnGenerarEscritoInicial', 'escrito_inicial');
    // Nota: btnGenerarDemandaSegac lo maneja demanda_segac.js (tiene lógica especial de Aval)

});
