/**
 * Controlador: ServiciosSistemas.js
 * Maneja las peticiones AJAX al modelo
 */

var tblOperadores, tblContratos, tblCiclos, tblFacturas, tblPendientes, tblAlertas, tblUsuarios;
var rutaModelo = '../models/ServiciosSistemas.php';
var timerBuscarUsuario;
var rolActual = '';

var filtrosRegistrados = false;

$(document).ready(function() {
    obtenerRolUsuarioActual(function() {
        configurarAccesoTabsPorRol();
        inicializarTablas();

        if(esSistemas()) {
            cargarOperadores();
            inicializarAutocompleteUsuarios();
        } else {
            filtrarFacturas();
            filtrarPendientesMes();
        }
    });
    
    // Cargar datos al cambiar de pestaña
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
        var target = $(e.target).attr('data-bs-target');

        if(!esSistemas()) {
            var tabsBloqueadas = ['#operador', '#contratos', '#ciclos', '#alertas', '#usuarios'];
            if(tabsBloqueadas.indexOf(target) !== -1) {
                var tabFacturas = document.querySelector('#facturas-tab');
                if(tabFacturas) {
                    bootstrap.Tab.getOrCreateInstance(tabFacturas).show();
                }
                return;
            }
        }

        switch(target) {
            case '#operador':
                cargarOperadores();
                break;
            case '#contratos':
                cargarContratos();
                cargarComboOperadores();
                break;
            case '#ciclos':
                cargarCiclos();
                cargarComboContratos('contratoCiclo');
                break;
            case '#facturas':
                filtrarFacturas();
                cargarComboContratos('contratoFactura');
                break;
            case '#pendientes':
                filtrarPendientesMes();
                break;
            case '#alertas':
                filtrarAlertasMes();
                break;
            case '#usuarios':
                cargarUsuariosSistema();
                break;
        }
    });
});

function configurarAccesoTabsPorRol() {
    if(esSistemas()) return;

    var tabs = ['operador', 'contratos', 'ciclos', 'alertas', 'usuarios'];
    tabs.forEach(function(t) {
        $('#' + t + '-tab').closest('li').hide();
        $('#' + t).hide().removeClass('show active');
    });

    var tabFacturas = document.querySelector('#facturas-tab');
    if(tabFacturas) {
        bootstrap.Tab.getOrCreateInstance(tabFacturas).show();
    }
}

function parseFechaHora(fechaHora) {
    if(!fechaHora) return null;
    var v = String(fechaHora).trim();
    if(!v) return null;

    // Espera 'YYYY-MM-DD HH:MM:SS' o 'YYYY-MM-DD'
    var parts = v.split(' ');
    var datePart = parts[0];
    var d = parseFechaISO(datePart);
    if(!d) return null;

    if(parts.length > 1) {
        var timePart = parts[1];
        var t = timePart.split(':');
        var hh = parseInt(t[0] || '0', 10);
        var mm = parseInt(t[1] || '0', 10);
        var ss = parseInt(t[2] || '0', 10);
        if(!Number.isNaN(hh) && !Number.isNaN(mm) && !Number.isNaN(ss)) {
            return new Date(d.getFullYear(), d.getMonth(), d.getDate(), hh, mm, ss, 0);
        }
    }
    return d;
}

function diffDiasEntre(a, b) {
    if(!a || !b) return null;
    var diffMs = b.getTime() - a.getTime();
    var dias = diffMs / (1000 * 60 * 60 * 24);
    return Math.round(dias * 10) / 10;
}

function registrarFiltrosDataTables() {
    if(filtrosRegistrados) return;
    filtrosRegistrados = true;

    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        // Operadores: filtrar por estado (A/I) basado en texto renderizado en la columna Estado
        if(settings.nTable && settings.nTable.id === 'tblOperadores') {
            var filtroEstado = $('#filtroOperadorEstado').val();
            if(!filtroEstado) return true;

            var estadoTxt = (data[3] || '').toString().toLowerCase();
            if(filtroEstado === 'A') return (estadoTxt.indexOf('activo') !== -1 && estadoTxt.indexOf('inactivo') === -1);
            if(filtroEstado === 'I') return estadoTxt.indexOf('inactivo') !== -1;
            return true;
        }

        // Contratos: Organización / Oficina / Estado
        if(settings.nTable && settings.nTable.id === 'tblContratos') {
            var org = $('#filtroContratoOrganizacion').val();
            var ofi = $('#filtroContratoOficina').val();
            var est = $('#filtroContratoEstado').val();

            // índices según columnas en tblContratos:
            // 0 ID, 1 Operador, 2 NumContrato, 3 Desc, 4 Organizacion, 5 Oficina, 6 Estado, 7 Fecha
            var colOrg = (data[4] || '').toString();
            var colOfi = (data[5] || '').toString();
            var colEst = (data[6] || '').toString().toLowerCase();

            if(org && colOrg.indexOf(org) === -1) return false;
            if(ofi && colOfi.indexOf(ofi) === -1) return false;

            if(est) {
                if(est === 'A' && (colEst.indexOf('activo') === -1 || colEst.indexOf('inactivo') !== -1)) return false;
                if(est === 'I' && colEst.indexOf('inactivo') === -1) return false;
            }

            return true;
        }

        // Ciclos: Contrato / Estado
        if(settings.nTable && settings.nTable.id === 'tblCiclos') {
            var contrato = $('#filtroCicloContrato').val();
            var estCiclo = $('#filtroCicloEstado').val();

            // índices según columnas en tblCiclos:
            // 0 ID, 1 Contrato, 2 Organización, 3 Nombre Servicio, 4 Día Inicio, 5 Día Fin, 6 Estado
            var colContrato = (data[1] || '').toString();
            var colEstado = (data[6] || '').toString().toLowerCase();

            if(contrato && colContrato.indexOf(contrato) === -1) return false;

            if(estCiclo) {
                if(estCiclo === 'A' && (colEstado.indexOf('activo') === -1 || colEstado.indexOf('inactivo') !== -1)) return false;
                if(estCiclo === 'I' && colEstado.indexOf('inactivo') === -1) return false;
            }

            return true;
        }

        return true;
    });
}

function aplicarFiltroOperadores() {
    registrarFiltrosDataTables();
    if(tblOperadores) tblOperadores.draw();
}

function aplicarFiltroContratos() {
    registrarFiltrosDataTables();
    if(tblContratos) tblContratos.draw();
}

function aplicarFiltroCiclos() {
    registrarFiltrosDataTables();
    if(tblCiclos) tblCiclos.draw();
}

function obtenerRolUsuarioActual(callback) {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_rol_usuario_actual' },
        dataType: 'json',
        success: function(resp) {
            rolActual = (resp && resp.rol) ? String(resp.rol).toUpperCase().trim() : '';
            if(typeof callback === 'function') callback();
        },
        error: function() {
            rolActual = '';
            if(typeof callback === 'function') callback();
        }
    });
}

function puedeAprobar() {
    return rolActual === 'SISTEMAS' || rolActual === 'GERENCIA ADMINISTRATIVA' || rolActual === 'GERENCIA GENERAL';
}
function puedeCausar() {
    return rolActual === 'SISTEMAS' || rolActual === 'CONTABILIDAD';
}
function puedePagar() {
    return rolActual === 'SISTEMAS' || rolActual === 'TESORERIA';
}

function esSistemas() {
    return rolActual === 'SISTEMAS';
}

function obtenerPeriodoDesdeInput(selector) {
    var v = $(selector).val();
    if(!v) return { anio: '', mes: '' };
    var parts = String(v).split('-');
    if(parts.length !== 2) return { anio: '', mes: '' };
    return { anio: parts[0], mes: parts[1] };
}

function ultimoDiaDelMes(anio, mes) {
    var y = parseInt(anio, 10);
    var m = parseInt(mes, 10);
    if(Number.isNaN(y) || Number.isNaN(m)) return 28;
    return new Date(y, m, 0).getDate();
}

function setPendientesRangoMesActualYAnterior() {
    var hoy = new Date();
    var y = hoy.getFullYear();
    var m = hoy.getMonth(); // 0-11

    // Inicio: primer día del mes anterior
    var inicio = new Date(y, m - 1, 1);
    // Fin: último día del mes actual
    var fin = new Date(y, m + 1, 0);

    var desde = `${inicio.getFullYear()}-${String(inicio.getMonth() + 1).padStart(2,'0')}-01`;
    var hasta = `${fin.getFullYear()}-${String(fin.getMonth() + 1).padStart(2,'0')}-${String(fin.getDate()).padStart(2,'0')}`;

    $('#pendientesDesde').val(desde);
    $('#pendientesHasta').val(hasta);
}

function parseFechaISO(fecha) {
    if(!fecha) return null;
    // Espera YYYY-MM-DD
    var parts = String(fecha).split('-');
    if(parts.length !== 3) return null;
    var y = parseInt(parts[0], 10);
    var m = parseInt(parts[1], 10) - 1;
    var d = parseInt(parts[2], 10);
    if(Number.isNaN(y) || Number.isNaN(m) || Number.isNaN(d)) return null;
    // Mediodía para evitar problemas de zona horaria
    return new Date(y, m, d, 12, 0, 0, 0);
}

function esVencimientoCritico(data) {
    if(!data) return false;
    if(data.ESTADO === 'P') return false;
    var fv = parseFechaISO(data.FECHA_VENCIMIENTO);
    if(!fv) return false;

    var hoy = new Date();
    var hoyMediodia = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate(), 12, 0, 0, 0);
    var diffMs = fv.getTime() - hoyMediodia.getTime();
    var diffDias = Math.ceil(diffMs / (1000 * 60 * 60 * 24));

    // <= 2 días (incluye vencidas no pagadas)
    return diffDias <= 2;
}

function diasHastaVencimiento(fechaVencimiento) {
    var fv = parseFechaISO(fechaVencimiento);
    if(!fv) return '';
    var hoy = new Date();
    var hoyMediodia = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate(), 12, 0, 0, 0);
    var diffMs = fv.getTime() - hoyMediodia.getTime();
    return Math.ceil(diffMs / (1000 * 60 * 60 * 24));
}

// ==================== INICIALIZACIÓN DE TABLAS ====================
function inicializarTablas() {
    tblOperadores = $('#tblOperadores').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        responsive: true,
        initComplete: function() {
            aplicarFiltroOperadores();
        },
        columns: [
            { data: 'ID_SERVICIO' },
            { data: 'NOMBRE_SERVICIO' },
            { data: 'DESCRIPCION' },
            { data: 'ESTADO', render: function(data) {
                return data == 'A' ? '<span class="estado-activo">Activo</span>' : '<span class="estado-inactivo">Inactivo</span>';
            }},
            { data: 'FECHA_CREACION' },
            { data: null, render: function(data) {
                return `
                    <button class="btn btn-warning btn-action" onclick="editarOperador(${data.ID_SERVICIO})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-action" onclick="eliminarOperador(${data.ID_SERVICIO})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                `;
            }}
        ]
    });

    tblContratos = $('#tblContratos').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        responsive: true,
        initComplete: function() {
            aplicarFiltroContratos();
        },
        columns: [
            { data: 'ID_CONTRATO' },
            { data: 'OPERADOR' },
            { data: 'NUMERO_CONTRATO' },
            { data: 'DESCRIPCION' },
            { data: 'ORGANIZACION', render: function(data) {
                var orgs = {
                    '1000': 'MULTIDROGAS',
                    '2000': 'ROMA'
                };
                return orgs[data] ? (data + ' - ' + orgs[data]) : (data || '');
            }},
            { data: 'OFICINA', render: function(data) {
                var oficinas = {
                    '1100': 'MONTERIA',
                    '1200': 'CARTAGENA',
                    '2100': 'MEDELLIN',
                    '2200': 'BOGOTA',
                    '2300': 'CALI',
                    '2400': 'BQUILLA'
                };
                return oficinas[data] ? (data + ' - ' + oficinas[data]) : (data || '');
            }},
            { data: 'ESTADO', render: function(data) {
                return data == 'A' ? '<span class="estado-activo">Activo</span>' : '<span class="estado-inactivo">Inactivo</span>';
            }},
            { data: 'FECHA_CREACION' },
            { data: null, render: function(data) {
                return `
                    <button class="btn btn-warning btn-action" onclick="editarContrato(${data.ID_CONTRATO})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-action" onclick="eliminarContrato(${data.ID_CONTRATO})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                `;
            }}
        ]
    });

    tblCiclos = $('#tblCiclos').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        responsive: true,
        columns: [
            { data: 'ID_CICLO' },
            { data: 'CONTRATO' },
            { data: 'ORGANIZACION', render: function(data) {
                var orgs = {
                    '1000': 'MULTIDROGAS',
                    '2000': 'ROMA'
                };
                return orgs[data] ? (data + ' - ' + orgs[data]) : (data || '');
            }},
            { data: 'NOMBRE_SERVICIO' },
            { data: 'DIA_INICIO_FACTURA' },
            { data: 'DIA_FIN_FACTURA' },
            { data: 'ESTADO', render: function(data) {
                return data == 'A' ? '<span class="estado-activo">Activo</span>' : '<span class="estado-inactivo">Inactivo</span>';
            }},
            { data: null, render: function(data) {
                return `
                    <button class="btn btn-warning btn-action" onclick="editarCiclo(${data.ID_CICLO})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-action" onclick="eliminarCiclo(${data.ID_CICLO})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                `;
            }}
        ]
    });

    tblFacturas = $('#tblFacturas').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        responsive: true,
        rowCallback: function(row, data) {
            if(esVencimientoCritico(data)) {
                $(row).addClass('tr-vencimiento-critico');
            } else {
                $(row).removeClass('tr-vencimiento-critico');
            }
        },
        columns: [
            { data: 'ID_FACTURA' },
            { data: 'CONTRATO' },
            { data: 'CICLO' },
            { data: 'NUMERO_FACTURA' },
            { data: 'FECHA_FACTURA' },
            { data: 'FECHA_VENCIMIENTO' },
            { data: 'ESTADO', render: function(data) {
                var estados = {
                    'R': '<span class="badge estado-preliminar">Preliminar</span>',
                    'A': '<span class="badge estado-aprobada">Aprobada</span>',
                    'C': '<span class="badge estado-causada">Causada</span>',
                    'P': '<span class="badge estado-pagada">Pagada</span>'
                };
                return estados[data] || data;
            }},
            { data: null, render: function(data) {
                var btns = `
                    <button class="btn btn-info btn-action" onclick="verFactura(${data.ID_FACTURA})" title="Ver">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-warning btn-action" onclick="editarFactura(${data.ID_FACTURA})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                `;
                
                // Botones según estado
                if(data.ESTADO == 'A') {
                    btns += `<button class="btn btn-warning btn-action" onclick="abrirModalCausar(${data.ID_FACTURA})" title="Causar">
                        <i class="bi bi-journal-check"></i>
                    </button>`;
                }
                if(data.ESTADO == 'C') {
                    btns += `<button class="btn btn-success btn-action" onclick="abrirModalPagar(${data.ID_FACTURA})" title="Pagar">
                        <i class="bi bi-cash-coin"></i>
                    </button>`;
                }
                
                btns += `<button class="btn btn-danger btn-action" onclick="eliminarFactura(${data.ID_FACTURA})" title="Eliminar">
                    <i class="bi bi-trash"></i>
                </button>`;
                
                return btns;
            }}
        ]
    });

    tblPendientes = $('#tblPendientes').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        responsive: true,
        rowCallback: function(row, data) {
            if(esVencimientoCritico(data)) {
                $(row).addClass('tr-vencimiento-critico');
            } else {
                $(row).removeClass('tr-vencimiento-critico');
            }
        },
        columns: [
            { data: 'ID_FACTURA' },
            { data: 'CONTRATO' },
            { data: 'CICLO' },
            { data: 'NUMERO_FACTURA' },
            { data: 'FECHA_FACTURA' },
            { data: 'FECHA_VENCIMIENTO' },
            { data: null, className: 'text-center', render: function(data) {
                return diasHastaVencimiento(data.FECHA_VENCIMIENTO);
            }},
            { data: 'ESTADO', render: function(data) {
                var estados = {
                    'R': '<span class="badge estado-preliminar">Preliminar</span>',
                    'A': '<span class="badge estado-aprobada">Aprobada</span>',
                    'C': '<span class="badge estado-causada">Causada</span>'
                };
                return estados[data] || data;
            }},
            { data: null, render: function(data) {
                var btns = `
                    <button class="btn btn-info btn-action" onclick="verFactura(${data.ID_FACTURA})" title="Ver">
                        <i class="bi bi-eye"></i>
                    </button>
                `;

                if(data.ESTADO == 'R' && puedeAprobar()) {
                    btns += `
                        <button class="btn btn-success btn-action" onclick="abrirModalAprobar(${data.ID_FACTURA})" title="Aprobar">
                            <i class="bi bi-check-circle"></i>
                        </button>
                    `;
                }
                if(data.ESTADO == 'A' && puedeCausar()) {
                    btns += `
                        <button class="btn btn-warning btn-action" onclick="abrirModalCausar(${data.ID_FACTURA})" title="Causar">
                            <i class="bi bi-journal-check"></i>
                        </button>
                    `;
                }
                if(data.ESTADO == 'C' && puedePagar()) {
                    btns += `
                        <button class="btn btn-success btn-action" onclick="abrirModalPagar(${data.ID_FACTURA})" title="Pagar">
                            <i class="bi bi-cash-coin"></i>
                        </button>
                    `;
                }

                return btns;
            }}
        ]
    });

    if($('#tblAlertas').length) {
        tblAlertas = $('#tblAlertas').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
            responsive: true,
            rowCallback: function(row, data) {
                $(row).removeClass('table-danger table-warning');
                if(data.ESTADO_ALERTA === 'ATRASADA') {
                    $(row).addClass('table-danger');
                } else if(data.ESTADO_ALERTA === 'POR_LLEGAR' || data.ESTADO_ALERTA === 'EN_RANGO') {
                    $(row).addClass('table-warning');
                }
            },
            columns: [
                { data: 'ID_CICLO' },
                { data: 'CONTRATO' },
                { data: 'CICLO' },
                { data: 'FECHA_INICIO' },
                { data: 'FECHA_FIN' },
                { data: null, className: 'text-center', render: function(data) {
                    return diasHastaVencimiento(data.FECHA_VENCIMIENTO);
                }},
                { data: 'ESTADO_ALERTA', render: function(data) {
                    var map = {
                        'POR_LLEGAR': '<span class="badge text-bg-info">Por llegar</span>',
                        'EN_RANGO': '<span class="badge text-bg-warning">Debe llegar</span>',
                        'ATRASADA': '<span class="badge text-bg-danger">Atrasada</span>',
                        'REGISTRADA': '<span class="badge text-bg-secondary">Registrada</span>'
                    };
                    return map[data] || (data || '');
                }},
                { data: null, render: function(data) {
                    return `
                        <button class="btn btn-primary btn-action" onclick="crearPreliminarDesdeAlerta(${data.ID_CONTRATO}, ${data.ID_CICLO})" title="Crear Preliminar">
                            <i class="bi bi-plus-circle"></i>
                        </button>
                    `;
                }}
            ]
        });
    }

    tblUsuarios = $('#tblUsuarios').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        responsive: true,
        columns: [
            { data: 'ID_USUARIO' },
            { data: 'USUARIO' },
            { data: 'NOMBRES' },
            { data: 'APELLIDOS' },
            { data: 'CORREO' },
            { data: 'ROL' },
            { data: 'ORGANIZACION', render: function(data) {
                var orgs = {
                    '1000': 'MULTIDROGAS',
                    '2000': 'ROMA'
                };
                return orgs[data] ? (data + ' - ' + orgs[data]) : (data || '');
            }},
            { data: 'OFICINA', render: function(data) {
                var oficinas = {
                    '1100': 'MONTERIA',
                    '1200': 'CARTAGENA',
                    '2100': 'MEDELLIN',
                    '2200': 'BOGOTA',
                    '2300': 'CALI',
                    '2400': 'BQUILLA'
                };
                return oficinas[data] ? (data + ' - ' + oficinas[data]) : (data || '');
            }},
            { data: 'ESTADO', render: function(data) {
                return data == 'A' ? '<span class="estado-activo">Activo</span>' : '<span class="estado-inactivo">Inactivo</span>';
            }},
            { data: 'FECHA_CREACION' },
            { data: null, render: function(data) {
                return `
                    <button class="btn btn-warning btn-action" onclick="editarUsuarioSistema(${data.ID_USUARIO})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-action" onclick="eliminarUsuarioSistema(${data.ID_USUARIO})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                `;
            }}
        ]
    });

}

// ==================== OPERADORES ====================
function cargarOperadores() {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'listar_operadores' },
        dataType: 'json',
        success: function(data) {
            if(!Array.isArray(data)) {
                console.error('Respuesta inválida listar_operadores:', data);
                Swal.fire('Error', 'Respuesta inválida al listar operadores (ver consola)', 'error');
                tblOperadores.clear().draw();
                return;
            }
            tblOperadores.clear().rows.add(data).draw();
            aplicarFiltroOperadores();
        },
        error: function(xhr, status, error) {
            console.error('Error al cargar operadores:', error);
            console.error('Respuesta servidor:', xhr && xhr.responseText ? xhr.responseText : '');
            Swal.fire('Error', 'No se pudieron cargar los operadores (ver consola)', 'error');
        }
    });
}

function abrirModalOperador() {
    $('#frmOperador')[0].reset();
    $('#idOperador').val('');
    $('#tituloModalOperador').text('Nuevo Operador');
    $('#estadoOperador').val('A');
    new bootstrap.Modal(document.getElementById('modalOperador')).show();
}

function editarOperador(id) {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_operador', id: id },
        dataType: 'json',
        success: function(data) {
            $('#idOperador').val(data.ID_SERVICIO);
            $('#nombreOperador').val(data.NOMBRE_SERVICIO);
            $('#descripcionOperador').val(data.DESCRIPCION);
            $('#estadoOperador').val(data.ESTADO);
            $('#tituloModalOperador').text('Editar Operador');
            new bootstrap.Modal(document.getElementById('modalOperador')).show();
        }
    });
}

function guardarOperador() {
    var id = $('#idOperador').val();
    var nombre = $('#nombreOperador').val().trim();
    var descripcion = $('#descripcionOperador').val().trim();
    var estado = $('#estadoOperador').val();
    
    if(!nombre) {
        Swal.fire('Error', 'El nombre del operador es requerido', 'error');
        return;
    }
    
    var op = id ? 'actualizar_operador' : 'guardar_operador';
    var datos = {
        op: op,
        nombre: nombre,
        descripcion: descripcion,
        estado: estado
    };
    if(id) datos.id = id;
    
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: datos,
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                Swal.fire('Éxito', response.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalOperador')).hide();
                cargarOperadores();
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

function eliminarOperador(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
                url: rutaModelo,
                type: 'POST',
                data: { op: 'eliminar_operador', id: id },
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire('Eliminado', response.message, 'success');
                        cargarOperadores();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

// ==================== CONTRATOS ====================
function cargarContratos() {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'listar_contratos' },
        dataType: 'json',
        success: function(data) {
            tblContratos.clear().rows.add(data).draw();
            aplicarFiltroContratos();
        },
        error: function(xhr, status, error) {
            console.error('Error al cargar contratos:', error);
        }
    });
}

function cargarComboOperadores() {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'combo_operadores' },
        dataType: 'json',
        success: function(data) {
            var html = '<option value="">Seleccione...</option>';
            data.forEach(function(item) {
                html += `<option value="${item.ID_SERVICIO}">${item.NOMBRE_SERVICIO}</option>`;
            });
            $('#operadorContrato').html(html);
        }
    });
}

function abrirModalContrato() {
    $('#frmContrato')[0].reset();
    $('#idContrato').val('');
    $('#tituloModalContrato').text('Nuevo Contrato');
    $('#estadoContrato').val('A');
    cargarComboOperadores();
    new bootstrap.Modal(document.getElementById('modalContrato')).show();
}

function editarContrato(id) {
    cargarComboOperadores();
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_contrato', id: id },
        dataType: 'json',
        success: function(data) {
            $('#idContrato').val(data.ID_CONTRATO);
            setTimeout(function() {
                $('#operadorContrato').val(data.ID_OPERADOR);
            }, 300);
            $('#numeroContrato').val(data.NUMERO_CONTRATO);
            $('#organizacionContrato').val(data.ORGANIZACION);
            $('#oficinaContrato').val(data.OFICINA);
            $('#descripcionContrato').val(data.DESCRIPCION);
            $('#estadoContrato').val(data.ESTADO);
            $('#tituloModalContrato').text('Editar Contrato');
            new bootstrap.Modal(document.getElementById('modalContrato')).show();
        }
    });
}

function guardarContrato() {
    var id = $('#idContrato').val();
    var idOperador = $('#operadorContrato').val();
    var numero = $('#numeroContrato').val().trim();
    var organizacion = $('#organizacionContrato').val();
    var oficina = $('#oficinaContrato').val();
    var descripcion = $('#descripcionContrato').val().trim();
    var estado = $('#estadoContrato').val();
    
    if(!idOperador || !numero || !organizacion || !oficina) {
        Swal.fire('Error', 'El operador, número de contrato, organización y oficina son requeridos', 'error');
        return;
    }
    
    var op = id ? 'actualizar_contrato' : 'guardar_contrato';
    var datos = {
        op: op,
        idOperador: idOperador,
        numero: numero,
        organizacion: organizacion,
        oficina: oficina,
        descripcion: descripcion,
        estado: estado
    };
    if(id) datos.id = id;
    
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: datos,
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                Swal.fire('Éxito', response.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalContrato')).hide();
                cargarContratos();
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

function eliminarContrato(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
                url: rutaModelo,
                type: 'POST',
                data: { op: 'eliminar_contrato', id: id },
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire('Eliminado', response.message, 'success');
                        cargarContratos();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

// ==================== CICLOS ====================
function cargarCiclos() {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'listar_ciclos' },
        dataType: 'json',
        success: function(data) {
            tblCiclos.clear().rows.add(data).draw();
            llenarFiltroCicloContrato(data);
            aplicarFiltroCiclos();
        }
    });
}

function llenarFiltroCicloContrato(data) {
    if(!$('#filtroCicloContrato').length) return;
    var actual = $('#filtroCicloContrato').val() || '';
    var map = {};
    (data || []).forEach(function(row) {
        if(row && row.CONTRATO) {
            map[row.CONTRATO] = true;
        }
    });
    var contratos = Object.keys(map).sort();
    var html = '<option value="">Todos</option>';
    contratos.forEach(function(c) {
        html += `<option value="${c}">${c}</option>`;
    });
    $('#filtroCicloContrato').html(html);
    $('#filtroCicloContrato').val(actual);
}

function cargarComboContratos(selectId) {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'combo_contratos' },
        dataType: 'json',
        success: function(data) {
            var html = '<option value="">Seleccione...</option>';
            data.forEach(function(item) {
                html += `<option value="${item.ID_CONTRATO}">${item.DESCRIPCION}</option>`;
            });
            $('#' + selectId).html(html);
        }
    });
}

function abrirModalCiclo() {
    $('#frmCiclo')[0].reset();
    $('#idCiclo').val('');
    $('#tituloModalCiclo').text('Nuevo Ciclo');
    $('#estadoCiclo').val('A');
    $('#organizacionCiclo').val('');
    cargarComboContratos('contratoCiclo');
    new bootstrap.Modal(document.getElementById('modalCiclo')).show();
}

function editarCiclo(id) {
    cargarComboContratos('contratoCiclo');
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_ciclo', id: id },
        dataType: 'json',
        success: function(data) {
            $('#idCiclo').val(data.ID_CICLO);
            $('#organizacionCiclo').val(data.ORGANIZACION || '');
            setTimeout(function() {
                $('#contratoCiclo').val(data.ID_CONTRATO);
            }, 300);
            $('#nombreServicioCiclo').val(data.NOMBRE_SERVICIO);
            $('#diaInicioCiclo').val(data.DIA_INICIO_FACTURA);
            $('#diaFinCiclo').val(data.DIA_FIN_FACTURA);
            $('#estadoCiclo').val(data.ESTADO);
            $('#tituloModalCiclo').text('Editar Ciclo');
            new bootstrap.Modal(document.getElementById('modalCiclo')).show();
        }
    });
}

function guardarCiclo() {
    var id = $('#idCiclo').val();
    var idContrato = $('#contratoCiclo').val();
    var organizacion = $('#organizacionCiclo').val();
    var nombreServicio = $('#nombreServicioCiclo').val().trim();
    var diaInicio = $('#diaInicioCiclo').val();
    var diaFin = $('#diaFinCiclo').val();
    var estado = $('#estadoCiclo').val();
    
    if(!idContrato || !organizacion || !nombreServicio || !diaInicio || !diaFin) {
        Swal.fire('Error', 'Todos los campos marcados con * son requeridos', 'error');
        return;
    }
    
    var op = id ? 'actualizar_ciclo' : 'guardar_ciclo';
    var datos = {
        op: op,
        idContrato: idContrato,
        organizacion: organizacion,
        nombreServicio: nombreServicio,
        diaInicio: diaInicio,
        diaFin: diaFin,
        estado: estado
    };
    if(id) datos.id = id;
    
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: datos,
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                Swal.fire('Éxito', response.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalCiclo')).hide();
                cargarCiclos();
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

function eliminarCiclo(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
                url: rutaModelo,
                type: 'POST',
                data: { op: 'eliminar_ciclo', id: id },
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire('Eliminado', response.message, 'success');
                        cargarCiclos();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

// ==================== FACTURAS ====================
function cargarFacturas(filtros) {
    filtros = filtros || {};
    var dataReq = { op: 'listar_facturas' };
    if(filtros.anio && filtros.mes) {
        dataReq.anio = filtros.anio;
        dataReq.mes = filtros.mes;
    }
    if(filtros.desde) dataReq.desde = filtros.desde;
    if(filtros.hasta) dataReq.hasta = filtros.hasta;
    if(filtros.estado) dataReq.estado = filtros.estado;
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: dataReq,
        dataType: 'json',
        success: function(data) {
            tblFacturas.clear().rows.add(data).draw();
        }
    });
}

function filtrarFacturas() {
    var desde = $('#facturasDesde').val();
    var hasta = $('#facturasHasta').val();
    var estado = $('#facturasEstado').val();
    var p = obtenerPeriodoDesdeInput('#facturasMes');

    if(desde && hasta && desde > hasta) {
        Swal.fire('Error', 'La fecha Desde no puede ser mayor que la fecha Hasta', 'error');
        return;
    }

    var filtros = { estado: estado };
    if(desde || hasta) {
        filtros.desde = desde || '';
        filtros.hasta = hasta || '';
    } else {
        filtros.anio = p.anio;
        filtros.mes = p.mes;
    }
    cargarFacturas(filtros);
}

function cargarPendientes(desde, hasta) {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'listar_facturas_pendientes', desde: desde || '', hasta: hasta || '' },
        dataType: 'json',
        success: function(data) {
            tblPendientes.clear().rows.add(data).draw();
        }
    });
}

function filtrarPendientes() {
    var desde = $('#pendientesDesde').val();
    var hasta = $('#pendientesHasta').val();

    if(desde && hasta && desde > hasta) {
        Swal.fire('Error', 'La fecha Desde no puede ser mayor que la fecha Hasta', 'error');
        return;
    }

    cargarPendientes(desde, hasta);
}

function filtrarPendientesMes() {
    var p = obtenerPeriodoDesdeInput('#pendientesMes');
    var desdeActual = $('#pendientesDesde').val();
    var hastaActual = $('#pendientesHasta').val();

    if(p.anio && p.mes) {
        var ult = ultimoDiaDelMes(p.anio, p.mes);
        var desde = `${p.anio}-${p.mes}-01`;
        var hasta = `${p.anio}-${p.mes}-${String(ult).padStart(2,'0')}`;
        $('#pendientesDesde').val(desde);
        $('#pendientesHasta').val(hasta);
    } else if(!desdeActual && !hastaActual) {
        // Default: mes actual + mes anterior
        setPendientesRangoMesActualYAnterior();
    }
    filtrarPendientes();
}

function cargarAlertasFacturas(anio, mes) {
    if(!tblAlertas) return;
    var dataReq = { op: 'listar_alertas_facturas' };
    if(anio && mes) {
        dataReq.anio = anio;
        dataReq.mes = mes;
    }
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: dataReq,
        dataType: 'json',
        success: function(data) {
            tblAlertas.clear().rows.add(data).draw();
        }
    });
}

function filtrarAlertasMes() {
    if(!tblAlertas) return;
    var p = obtenerPeriodoDesdeInput('#alertasMes');
    // Si no selecciona mes: default mes actual + mes anterior (lo hace el modelo)
    cargarAlertasFacturas(p.anio, p.mes);
}

function crearPreliminarDesdeAlerta(idContrato, idCiclo) {
    if(!esSistemas()) {
        Swal.fire('Error', 'Acción disponible solo para SISTEMAS', 'error');
        return;
    }

    abrirModalFactura();
    $('#estadoFactura').val('R');

    // Esperar a que se cargue el combo de contratos
    setTimeout(function() {
        $('#contratoFactura').val(idContrato);
        cargarCiclosPorContrato();
        setTimeout(function() {
            $('#cicloFactura').val(idCiclo);
        }, 500);
    }, 400);
}

function cargarCiclosPorContrato() {
    var idContrato = $('#contratoFactura').val();
    if(!idContrato) {
        $('#cicloFactura').html('<option value="">Seleccione...</option>');
        return;
    }
    
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'listar_ciclos_por_contrato', idContrato: idContrato },
        dataType: 'json',
        success: function(data) {
            var html = '<option value="">Seleccione...</option>';
            data.forEach(function(item) {
                html += `<option value="${item.ID_CICLO}">${item.NOMBRE_SERVICIO}</option>`;
            });
            $('#cicloFactura').html(html);
        }
    });
}

function abrirModalFactura() {
    $('#frmFactura')[0].reset();
    $('#idFactura').val('');
    $('#tituloModalFactura').text('Nueva Factura');
    $('#estadoFactura').val('R').prop('disabled', true);
    cargarComboContratos('contratoFactura');
    $('#cicloFactura').html('<option value="">Seleccione...</option>');
    new bootstrap.Modal(document.getElementById('modalFactura')).show();
}

function editarFactura(id) {
    cargarComboContratos('contratoFactura');
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_factura', id: id },
        dataType: 'json',
        success: function(data) {
            $('#idFactura').val(data.ID_FACTURA);
            $('#estadoFactura').prop('disabled', true);
            setTimeout(function() {
                $('#contratoFactura').val(data.ID_CONTRATO);
                cargarCiclosPorContrato();
                setTimeout(function() {
                    if(data.ID_CICLO) $('#cicloFactura').val(data.ID_CICLO);
                }, 500);
            }, 300);
            $('#numeroFactura').val(data.NUMERO_FACTURA);
            $('#numeroPreliminarSap').val(data.NUMERO_PRELIMINAR_SAP);
            $('#descripcionFactura').val(data.DESCRIPCION);
            $('#fechaFactura').val(data.FECHA_FACTURA);
            $('#fechaVencimiento').val(data.FECHA_VENCIMIENTO);
            $('#estadoFactura').val(data.ESTADO);
            $('#tituloModalFactura').text('Editar Factura');
            new bootstrap.Modal(document.getElementById('modalFactura')).show();
        }
    });
}

function guardarFactura() {
    var id = $('#idFactura').val();
    var idContrato = $('#contratoFactura').val();
    var idCiclo = $('#cicloFactura').val();
    var numeroFactura = $('#numeroFactura').val().trim();
    var numeroPreliminarSap = $('#numeroPreliminarSap').val().trim();
    var descripcion = $('#descripcionFactura').val().trim();
    var fechaFactura = $('#fechaFactura').val();
    var fechaVencimiento = $('#fechaVencimiento').val();
    var estado = $('#estadoFactura').val();
    if(!id) {
        estado = 'R';
        $('#estadoFactura').val('R');
    }
    
    if(!idContrato || !numeroFactura || !fechaFactura || !fechaVencimiento) {
        Swal.fire('Error', 'Todos los campos marcados con * son requeridos', 'error');
        return;
    }
    
    var archivoFactura = $('#archivoFactura')[0].files[0];
    
    var guardar = function(rutaFactura) {
        var op = id ? 'actualizar_factura' : 'guardar_factura';
        var datos = {
            op: op,
            idContrato: idContrato,
            idCiclo: idCiclo,
            numeroFactura: numeroFactura,
            numeroPreliminarSap: numeroPreliminarSap,
            descripcion: descripcion,
            fechaFactura: fechaFactura,
            fechaVencimiento: fechaVencimiento,
            estado: estado,
            rutaFactura: rutaFactura || ''
        };
        if(id) datos.id = id;
        
        $.ajax({
            url: rutaModelo,
            type: 'POST',
            data: datos,
            dataType: 'json',
            success: function(response) {
                if(response.status == 'success') {
                    Swal.fire('Éxito', response.message, 'success');
                    bootstrap.Modal.getInstance(document.getElementById('modalFactura')).hide();
                    cargarFacturas();
                    if(esSistemas()) cargarAlertasFacturas();
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            }
        });
    };
    
    // Si hay archivo, subirlo primero
    if(archivoFactura) {
        var formData = new FormData();
        formData.append('op', 'subir_archivo');
        formData.append('tipo', 'factura');
        formData.append('numeroFactura', numeroFactura);
        formData.append('archivo', archivoFactura);
        
        $.ajax({
            url: rutaModelo,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if(response.status == 'success') {
                    guardar(response.ruta);
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            }
        });
    } else {
        guardar('');
    }
}

function verFactura(id) {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_factura', id: id },
        dataType: 'json',
        success: function(data) {
            $('#verContrato').text(data.CONTRATO);
            $('#verCiclo').text(data.CICLO);
            $('#verNumeroFactura').text(data.NUMERO_FACTURA);
            $('#verPreliminarSap').text(data.NUMERO_PRELIMINAR_SAP || 'N/A');
            $('#verDescripcion').text(data.DESCRIPCION || 'N/A');
            $('#verFechaFactura').text(data.FECHA_FACTURA);
            $('#verFechaVencimiento').text(data.FECHA_VENCIMIENTO);
            
            var estados = {
                'R': 'Preliminar', 'A': 'Aprobada', 'C': 'Causada', 'P': 'Pagada'
            };
            $('#verEstado').text(estados[data.ESTADO] || data.ESTADO);
            
            $('#verUsuarioCreo').text(data.USUARIO_CREO || 'N/A');
            $('#verFechaCreo').text(data.FECHA_CREO || '');
            $('#verUsuarioAprobo').text(data.USUARIO_APROBO || 'N/A');
            $('#verFechaAprobo').text(data.FECHA_APROBO || '');
            $('#verDescripcionAprobo').text(data.DESCRIPCION_APROBO || 'N/A');
            $('#verUsuarioCauso').text(data.USUARIO_CAUSO || 'N/A');
            $('#verFechaCauso').text(data.FECHA_CAUSO || '');
            $('#verUsuarioPago').text(data.USUARIO_PAGO || 'N/A');
            $('#verFechaPago').text(data.FECHA_PAGO || '');

            $('#verDiasRA').text('').hide();
            $('#verDiasAC').text('').hide();
            $('#verDiasCP').text('').hide();

            var fCreo = parseFechaHora(data.FECHA_CREO);
            var fAprobo = parseFechaHora(data.FECHA_APROBO);
            var fCauso = parseFechaHora(data.FECHA_CAUSO);
            var fPago = parseFechaHora(data.FECHA_PAGO);

            var dRA = diffDiasEntre(fCreo, fAprobo);
            if(dRA !== null) {
                $('#verDiasRA').text(`Δ ${dRA} días`).show();
            }
            var dAC = diffDiasEntre(fAprobo, fCauso);
            if(dAC !== null) {
                $('#verDiasAC').text(`Δ ${dAC} días`).show();
            }
            var dCP = diffDiasEntre(fCauso, fPago);
            if(dCP !== null) {
                $('#verDiasCP').text(`Δ ${dCP} días`).show();
            }
            
            if(data.RUTA_FACTURA) {
                $('#verRutaFactura').attr('href', data.RUTA_FACTURA).show();
            } else {
                $('#verRutaFactura').hide();
            }
            
            if(data.RUTA_SOPORTE_PAGO) {
                $('#verRutaSoportePago').attr('href', data.RUTA_SOPORTE_PAGO).show();
            } else {
                $('#verRutaSoportePago').hide();
            }
            
            new bootstrap.Modal(document.getElementById('modalVerFactura')).show();
        }
    });
}

function eliminarFactura(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
                url: rutaModelo,
                type: 'POST',
                data: { op: 'eliminar_factura', id: id },
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire('Eliminado', response.message, 'success');
                        cargarFacturas();
                        if(esSistemas()) cargarAlertasFacturas();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

// ==================== FLUJO DE FACTURA ====================
function abrirModalAprobar(id) {
    $('#frmAprobar')[0].reset();
    $('#idFacturaAprobar').val(id);
    new bootstrap.Modal(document.getElementById('modalAprobarFactura')).show();
}

function aprobarFactura() {
    var id = $('#idFacturaAprobar').val();
    var descripcion = $('#descripcionAprobar').val().trim();
    
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'aprobar_factura', id: id, descripcion: descripcion },
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                Swal.fire('Éxito', response.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalAprobarFactura')).hide();
                cargarFacturas();
                filtrarPendientes();
                if(esSistemas()) cargarAlertasFacturas();
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

function abrirModalCausar(id) {
    $('#idFacturaCausar').val(id);
    new bootstrap.Modal(document.getElementById('modalCausarFactura')).show();
}

function causarFactura() {
    var id = $('#idFacturaCausar').val();
    
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'causar_factura', id: id },
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                Swal.fire('Éxito', response.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalCausarFactura')).hide();
                cargarFacturas();
                filtrarPendientes();
                if(esSistemas()) cargarAlertasFacturas();
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

function abrirModalPagar(id) {
    $('#frmPagar')[0].reset();
    $('#idFacturaPagar').val(id);
    new bootstrap.Modal(document.getElementById('modalPagarFactura')).show();
}

function pagarFactura() {
    var id = $('#idFacturaPagar').val();
    var archivoSoporte = $('#archivoSoportePago')[0].files[0];

    if(!archivoSoporte) {
        Swal.fire('Error', 'Debe adjuntar el soporte de pago (PDF)', 'error');
        return;
    }
    
    var registrarPago = function(rutaSoporte) {
        $.ajax({
            url: rutaModelo,
            type: 'POST',
            data: { op: 'pagar_factura', id: id, rutaSoportePago: rutaSoporte || '' },
            dataType: 'json',
            success: function(response) {
                if(response.status == 'success') {
                    Swal.fire('Éxito', response.message, 'success');
                    bootstrap.Modal.getInstance(document.getElementById('modalPagarFactura')).hide();
                    cargarFacturas();
                    filtrarPendientes();
                    if(esSistemas()) cargarAlertasFacturas();
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            }
        });
    };
    
    // Obtener número de factura para el nombre del archivo
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_factura', id: id },
        dataType: 'json',
        success: function(dataFactura) {
            var formData = new FormData();
            formData.append('op', 'subir_archivo');
            formData.append('tipo', 'soporte');
            formData.append('numeroFactura', dataFactura.NUMERO_FACTURA);
            formData.append('archivo', archivoSoporte);
            
            $.ajax({
                url: rutaModelo,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        registrarPago(response.ruta);
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

function cargarUsuariosSistema() {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'listar_usuarios_sistemas' },
        dataType: 'json',
        success: function(data) {
            tblUsuarios.clear().rows.add(data).draw();
        }
    });
}

function abrirModalUsuarioSistema() {
    $('#frmUsuarioSistema')[0].reset();
    $('#idUsuarioSistema').val('');
    $('#buscarUsuario').val('').prop('disabled', false);
    $('#usuarioSistema').val('');
    $('#sugerenciasUsuarios').empty();
    $('#tituloModalUsuarioSistema').text('Nuevo Usuario');
    $('#estadoUsuarioSistema').val('A');
    new bootstrap.Modal(document.getElementById('modalUsuarioSistema')).show();
}

function editarUsuarioSistema(id) {
    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: { op: 'obtener_usuario_sistema', id: id },
        dataType: 'json',
        success: function(data) {
            $('#idUsuarioSistema').val(data.ID_USUARIO);
            var label = data.USUARIO;
            if(data.NOMBRES || data.APELLIDOS) {
                label = data.USUARIO + ' - ' + (data.NOMBRES || '') + ' ' + (data.APELLIDOS || '');
            }
            $('#buscarUsuario').val(label).prop('disabled', true);
            $('#usuarioSistema').val(data.USUARIO);
            $('#correoUsuarioSistema').val(data.CORREO);
            $('#rolUsuarioSistema').val(data.ROL);
            $('#organizacionUsuarioSistema').val(data.ORGANIZACION);
            $('#oficinaUsuarioSistema').val(data.OFICINA);
            $('#estadoUsuarioSistema').val(data.ESTADO);
            $('#sugerenciasUsuarios').empty();
            $('#tituloModalUsuarioSistema').text('Editar Usuario');
            new bootstrap.Modal(document.getElementById('modalUsuarioSistema')).show();
        }
    });
}

function guardarUsuarioSistema() {
    var id = $('#idUsuarioSistema').val();
    var usuario = $('#usuarioSistema').val().trim();
    var correo = $('#correoUsuarioSistema').val().trim();
    var rol = $('#rolUsuarioSistema').val();
    var organizacion = $('#organizacionUsuarioSistema').val();
    var oficina = $('#oficinaUsuarioSistema').val();
    var estado = $('#estadoUsuarioSistema').val();

    if(!usuario || !correo || !rol || !organizacion || !oficina) {
        Swal.fire('Error', 'Debe seleccionar un usuario, diligenciar el correo, seleccionar el rol, la organización y la oficina', 'error');
        return;
    }

    var op = id ? 'actualizar_usuario_sistema' : 'guardar_usuario_sistema';
    var datos = {
        op: op,
        usuario: usuario,
        correo: correo,
        rol: rol,
        organizacion: organizacion,
        oficina: oficina,
        estado: estado
    };
    if(id) datos.id = id;

    $.ajax({
        url: rutaModelo,
        type: 'POST',
        data: datos,
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                Swal.fire('Éxito', response.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalUsuarioSistema')).hide();
                cargarUsuariosSistema();
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

function eliminarUsuarioSistema(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
                url: rutaModelo,
                type: 'POST',
                data: { op: 'eliminar_usuario_sistema', id: id },
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire('Eliminado', response.message, 'success');
                        cargarUsuariosSistema();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

function inicializarAutocompleteUsuarios() {
    $(document).on('click', function(e) {
        if(!$(e.target).closest('#buscarUsuario, #sugerenciasUsuarios').length) {
            $('#sugerenciasUsuarios').empty();
        }
    });

    $('#buscarUsuario').on('keyup', function() {
        if($('#buscarUsuario').prop('disabled')) {
            return;
        }

        var term = $(this).val().trim();
        clearTimeout(timerBuscarUsuario);

        if(term.length < 2) {
            $('#sugerenciasUsuarios').empty();
            return;
        }

        timerBuscarUsuario = setTimeout(function() {
            $.ajax({
                url: rutaModelo,
                type: 'POST',
                data: { op: 'buscar_usuarios_base', term: term },
                dataType: 'json',
                success: function(data) {
                    var html = '';
                    if(Array.isArray(data) && data.length > 0) {
                        data.forEach(function(item) {
                            var label = item.usuario + ' - ' + (item.nombres || '') + ' ' + (item.apellidos || '');
                            html += `<button type=\"button\" class=\"list-group-item list-group-item-action\" data-usuario=\"${item.usuario}\" data-nombres=\"${item.nombres || ''}\" data-apellidos=\"${item.apellidos || ''}\">${label}</button>`;
                        });
                    }
                    $('#sugerenciasUsuarios').html(html);
                }
            });
        }, 300);
    });

    $('#sugerenciasUsuarios').on('click', '.list-group-item', function() {
        var usuario = $(this).data('usuario');
        var nombres = $(this).data('nombres');
        var apellidos = $(this).data('apellidos');

        $('#usuarioSistema').val(usuario);
        $('#buscarUsuario').val(usuario + ' - ' + (nombres || '') + ' ' + (apellidos || ''));
        $('#sugerenciasUsuarios').empty();
    });
}