<?php session_start(); ?>
<!doctype html>
<html lang="es">

<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes Desbloqueo de Pedidos</title>
    <link rel="shortcut icon" href="">

    <!-- ── TIPOGRAFÍA ─────────────────────────────────────────────────────── -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ── TAILWIND CSS v3 (Play CDN) ────────────────────────────────────── -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#ecfeff', 100: '#cffafe', 200: '#a5f3fc',
                            300: '#67e8f9', 400: '#22d3ee', 500: '#06b6d4',
                            600: '#0891b2', 700: '#0e7490', 800: '#155e75',
                            900: '#164e63',
                        }
                    }
                }
            }
        }
    </script>

    <!-- ── ICONOS ─────────────────────────────────────────────────────────── -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- ── BOOTSTRAP CSS (para clases generadas dinámicamente en JS) ──────── -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- ── DATATABLES ─────────────────────────────────────────────────────── -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <!-- ── SWEETALERT2 ───────────────────────────────────────────────────── -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- ── FLOWBITE CSS ──────────────────────────────────────────────────── -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flowbite@2.3.0/dist/flowbite.min.css">

    <style>
        /* ── Tipografía base ─────────────────────────────────────────────── */
        html,
        body {
            font-family: 'Inter', sans-serif;
        }

        /* ── Tab nav ─────────────────────────────────────────────────────── */
        .tab-nav-btn {
            border-bottom: 2px solid transparent;
            color: #64748b;
            transition: all .15s;
        }

        .tab-nav-btn:hover {
            color: #0e7490;
            border-color: #a5f3fc;
        }

        .tab-nav-btn[aria-selected="true"] {
            color: #0e7490;
            border-color: #0e7490;
            font-weight: 600;
        }

        /* ── Selects y inputs ────────────────────────────────────────────── */
        .tw-select,
        .tw-input {
            width: 100%;
            padding: .45rem .75rem;
            font-size: .85rem;
            border: 1px solid #cbd5e1;
            border-radius: .5rem;
            background-color: #fff;
            color: #1e293b;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }


        .tw-select:focus,
        .tw-input:focus {
            border-color: #0e7490;
            box-shadow: 0 0 0 3px rgba(14, 116, 144, .1);
        }

        /* ── Botón exportar DataTables ───────────────────────────────────────── */
        .btn-export-excel {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .45rem 1.1rem;
            font-size: .8rem;
            font-weight: 600;
            color: #fff !important;
            background: linear-gradient(135deg, #16a34a, #15803d);
            border: none;
            border-radius: .6rem;
            cursor: pointer;
            margin: .75rem 0;
            transition: opacity .15s, box-shadow .15s;
            box-shadow: 0 2px 8px rgba(21, 128, 61, .25);
        }

        .btn-export-excel:hover {
            opacity: .88;
            box-shadow: 0 4px 12px rgba(21, 128, 61, .35);
        }

        .dt-buttons {
            padding-left: 1.25rem;
            padding-top: .25rem;
        }

        /* ── Correcciones SweetAlert2 ───────────────────────────────────────── */
        .swal2-container {
            z-index: 10000 !important;
            /* Por encima del modal (z=9999) */
        }

        .swal2-actions button {
            color: #fff !important;
            background-color: var(--swal2-confirm-button-color, #3085d6) !important;
            border-radius: .375rem !important;
            padding: .625em 1.1em !important;
            font-weight: 500 !important;
            opacity: 1 !important;
        }

        .swal2-actions button.swal2-cancel {
            background-color: #d33 !important;
        }


        /* ── Tablas JS dinámicas — estilo seguimiento ───────────────────────── */
        .tabla-estilo-wrapper {
            overflow-x: auto;
            border-radius: .75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .05);
            background: #fff;
        }

        .tabla-estilo {
            width: 100%;
            border-collapse: collapse;
            font-size: .78rem;
        }

        /* Fila de título principal (colspan) */
        .tabla-estilo thead tr:first-child th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: .72rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            padding: .6rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        /* Fila de columnas */
        .tabla-estilo thead tr:last-child th,
        .tabla-estilo thead th {
            background: #f1f5f9;
            color: #64748b;
            font-weight: 600;
            font-size: .68rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            padding: .5rem .75rem;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }

        .tabla-estilo tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .tabla-estilo tbody tr:hover {
            background: #f8fafc;
        }

        .tabla-estilo tbody td {
            padding: .45rem .75rem;
            vertical-align: middle;
            color: #374151;
        }

        /* ── Modal ───────────────────────────────────────────────────────── */
        #largeModal .modal-content {
            border-radius: 1rem;
            border: none;
        }

        #largeModal .modal-header {
            background: linear-gradient(135deg, #0e7490, #164e63);
            color: #fff;
            border-radius: 1rem 1rem 0 0;
            padding: 1rem 1.5rem;
        }

        #largeModal .modal-header .btn-close {
            filter: invert(1);
        }

        /* ── Scrollbar delgado ───────────────────────────────────────────── */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-slate-50 font-sans antialiased min-h-screen text-slate-800">

    <!-- ── INPUTS SESIÓN (ocultos) ────────────────────────────────────────── -->
    <input type="hidden" readonly id="anio" value="<?php echo date('Y'); ?>">
    <input type="hidden" id="Ses_oficina"
        value="<?php echo !empty($_SESSION['ses_OfcVentas']) ? $_SESSION['ses_OfcVentas'] : ''; ?>" readonly>
    <input type="hidden" id="Ses_dpto"
        value="<?php echo !empty($_SESSION['ses_DepId']) ? $_SESSION['ses_DepId'] : ''; ?>" readonly>
    <input type="hidden" id="Ses_org"
        value="<?php echo !empty($_SESSION['ses_NumOrg']) ? $_SESSION['ses_NumOrg'] : ''; ?>" readonly>
    <input type="hidden" id="Ses_rol"
        value="<?php echo !empty($_SESSION['ses_RolesId']) ? $_SESSION['ses_RolesId'] : ''; ?>" readonly>

    <!-- ════════════════════════════════════════════════════════════════════ -->
    <!-- MODAL — GESTIÓN DE SOLICITUD (Flowbite) -->
    <!-- ════════════════════════════════════════════════════════════════════ -->
    <div id="largeModal" tabindex="-1" aria-hidden="true" style="display:none; position:fixed; inset:0; z-index:9999;
                   background:rgba(15,23,42,.55);">
        <div style="width:100%; max-width:860px; max-height:95vh; display:flex; flex-direction:column; margin:auto;">
            <div class="relative bg-white rounded-2xl shadow-2xl flex flex-col"
                style="max-height:95vh; overflow:hidden;">

                <!-- ── Encabezado ── -->
                <div class="flex items-center justify-between px-6 py-3.5 rounded-t-2xl flex-shrink-0"
                    style="background: linear-gradient(135deg,#0e7490,#164e63);">
                    <div class="flex items-center gap-3 text-white">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">
                            <i class="fas fa-file-alt text-sm"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-sky-200 font-semibold tracking-widest uppercase">Módulo 0416</p>
                            <h2 class="text-sm font-bold tracking-wide">GESTIÓN DE SOLICITUD</h2>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="bandera_estado" class="text-xs font-semibold px-2.5 py-1 rounded-full"></span>
                        <span id="id_sol" class="hidden"></span>
                        <button type="button" onclick="cerrarModal()"
                            class="text-white/70 hover:text-white rounded-lg p-1.5 transition-all hover:bg-white/10">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- ── Cuerpo scrollable ── -->
                <div class="overflow-y-auto flex-1 p-5 space-y-4">

                    <!-- Alerta error -->
                    <div id="msj_error" class="d-none"></div>

                    <!-- ── Tarjetas resumen (cifras clave) ── -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <!-- Cupo -->
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Cupo</p>
                            <p id="cupo" class="text-sm font-bold text-blue-700">—</p>
                        </div>
                        <!-- Cartera -->
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Cartera
                                Actual</p>
                            <p id="cartera_actual" class="text-sm font-bold text-slate-700">—</p>
                        </div>
                        <!-- Saldo vencido -->
                        <div class="rounded-xl border border-red-100 bg-red-50 p-3">
                            <p class="text-[10px] font-semibold text-red-400 uppercase tracking-wider mb-1">Saldo
                                Vencido</p>
                            <p id="saldo_vencido" class="text-sm font-bold text-red-600">—</p>
                        </div>
                        <!-- Valor total -->
                        <div class="rounded-xl border border-sky-100 bg-sky-50 p-3">
                            <p class="text-[10px] font-semibold text-sky-500 uppercase tracking-wider mb-1">Valor Pedido
                            </p>
                            <p id="valor_total_modal" class="text-sm font-bold text-sky-700">—</p>
                        </div>
                    </div>

                    <!-- ── Datos del cliente ── -->
                    <div class="rounded-xl border border-slate-200 overflow-hidden">
                        <div
                            class="flex items-center justify-between bg-slate-50 px-4 py-2.5 border-b border-slate-200">
                            <span
                                class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                                <i class="bi bi-person-vcard-fill text-slate-400"></i> Datos del Cliente
                            </span>
                            <button type="button" onclick="copiarTodoCliente()"
                                class="text-[11px] text-slate-500 hover:text-slate-800 flex items-center gap-1.5 border border-slate-200 hover:bg-slate-100 px-2.5 py-1 rounded-lg transition-all">
                                <i class="bi bi-clipboard-check"></i> Copiar todo
                            </button>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-0 divide-x divide-y divide-slate-100">
                            <?php
                            $infoCampos = [
                                [
                                    'NIT',
                                    'nit',
                                    'text-slate-700',
                                    'bi-fingerprint'
                                ],
                                [
                                    'Código SAP',
                                    'codigo_sap',
                                    'text-slate-700',
                                    'bi-upc'
                                ],
                                [
                                    'Nombres',
                                    'nombres',
                                    'text-slate-700',
                                    'bi-person'
                                ],
                                [
                                    'Razón Comercial',
                                    'razon',
                                    'text-slate-700',
                                    'bi-shop'
                                ],
                                [
                                    'Valor Facturado',
                                    'valor_facturado_modal',
                                    'text-green-600 font-semibold',
                                    'bi-receipt-cutoff'
                                ],
                            ];
                            foreach ($infoCampos as $c):
                                $lbl = $c[0];
                                $fid = $c[1];
                                $fcls = $c[2];
                                $icon = $c[3];
                                ?>
                                <div
                                    class="p-3 flex flex-col gap-0.5 bg-white hover:bg-slate-50 transition-colors group relative">
                                    <p
                                        class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider flex items-center gap-1">
                                        <i class="bi <?php echo $icon; ?>"></i> <?php echo $lbl; ?>
                                    </p>
                                    <p id="<?php echo $fid; ?>" class="text-sm <?php echo $fcls; ?>">—</p>
                                    <button onclick="copiarTexto('<?php echo $fid; ?>','<?php echo $lbl; ?>')"
                                        class="absolute top-2 right-2 text-slate-300 hover:text-slate-600 transition-colors opacity-0 group-hover:opacity-100">
                                        <i class="bi bi-clipboard text-xs"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- ── Facturas / Cartera ── -->
                    <div>
                        <p
                            class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                            <i class="bi bi-receipt"></i> Cartera — Documentos
                        </p>
                        <div id="list_facturas"></div>
                    </div>

                </div>

                <!-- ── Panel gestión + Footer ── -->
                <div class="flex-shrink-0 border-t border-slate-200 bg-slate-50 rounded-b-2xl">
                    <!-- Panel de acción -->
                    <div id="panel-gestion"
                        class="px-5 py-4 grid grid-cols-1 md:grid-cols-3 gap-3 border-b border-slate-200">
                        <div class="md:col-span-1">
                            <label
                                class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Estado</label>
                            <select id="estado_final" class="tw-select">
                                <option value="0">Pendiente</option>
                                <option value="1">En Validación</option>
                                <option value="2">Rechazado</option>
                                <option value="3">Aprobado</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label
                                class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Respuesta
                                / Observación</label>
                            <input type="text" id="respuesta" class="tw-input" placeholder="Escriba la respuesta...">
                        </div>
                    </div>
                    <!-- Botones -->
                    <div class="flex items-center justify-between px-5 py-3">
                        <button type="button" onclick="cerrarModal()"
                            class="flex items-center gap-1.5 px-4 py-2 text-sm rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 transition-all">
                            <i class="fas fa-times text-xs"></i> Cerrar
                        </button>
                        <button type="button" id="actualizar_estado"
                            class="flex items-center gap-1.5 px-5 py-2 text-sm font-semibold rounded-lg text-white transition-all"
                            style="background:linear-gradient(135deg,#0e7490,#164e63);">
                            <i class="bi bi-check2-circle text-sm"></i> Actualizar Estado
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════════ -->
    <!-- LAYOUT PRINCIPAL -->
    <!-- ════════════════════════════════════════════════════════════════════ -->

    <!-- Header -->
    <header
        class="bg-gradient-to-r from-sky-100 to-sky-200 px-6 py-3.5 flex items-center gap-3 shadow-sm border-b border-sky-300">
        <div class="w-9 h-9 rounded-xl bg-brand-700/10 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-lock-open text-brand-700 text-sm"></i>
        </div>
        <div>
            <p class="text-[10px] text-brand-700 font-semibold tracking-[0.15em] uppercase">Módulo 0416</p>
            <h1 class="text-sm font-semibold tracking-wide text-brand-900 bg-">Solicitudes de Desbloqueo de Pedidos</h1>
        </div>
    </header>

    <!-- Tabs nav -->
    <nav class="bg-white border-b border-slate-200 px-6 shadow-sm">
        <ul class="flex gap-0" id="mainTabs" role="tablist" data-tabs-toggle="#mainTabsContent"
            data-tabs-active-classes="!text-brand-800 !border-brand-800 font-semibold"
            data-tabs-inactive-classes="border-transparent text-slate-500">

            <li role="presentation">
                <button id="home-tab" class="tab-nav-btn flex items-center gap-2 px-5 py-3.5 text-sm"
                    data-tabs-target="#bordered-home" type="button" role="tab" aria-controls="bordered-home"
                    aria-selected="true">
                    <i class="bi bi-card-checklist text-xs opacity-70"></i>
                    Solicitudes
                    <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold bg-blue-100 text-blue-700 rounded-full"
                        id="n_solicitudes"></span>
                </button>
            </li>

            <li role="presentation" id="liHistorial">
                <button id="profile-tab" class="tab-nav-btn flex items-center gap-2 px-5 py-3.5 text-sm"
                    data-tabs-target="#bordered-profile" type="button" role="tab" aria-controls="bordered-profile"
                    aria-selected="false">
                    <i class="bi bi-bookmark-plus text-xs opacity-70"></i>
                    Historial
                    <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold bg-cyan-100 text-cyan-700 rounded-full"
                        id="n_historial"></span>
                </button>
            </li>

            <li role="presentation" id="liSolEventComerciales">
                <button id="solicitudes-eventos-tab" class="tab-nav-btn flex items-center gap-2 px-5 py-3.5 text-sm"
                    data-tabs-target="#bordered-solicitudes-eventos" type="button" role="tab"
                    aria-controls="bordered-solicitudes-eventos" aria-selected="false">
                    <i class="bi bi-calendar-event text-xs opacity-70"></i>
                    Solicitudes Eventos Comerciales
                    <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold bg-blue-100 text-blue-700 rounded-full"
                        id="n_solicitudes_eventos"></span>
                </button>
            </li>
        </ul>
    </nav>

    <!-- ── CONTENIDO TABS ─────────────────────────────────────────────────── -->
    <main class="p-5" style="max-width:1900px; margin:0 auto;">
        <div id="mainTabsContent">

            <!-- ══ TAB 1 — SOLICITUDES ══════════════════════════════════════ -->
            <div id="bordered-home" role="tabpanel" aria-labelledby="home-tab">

                <!-- Filtros -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-5">
                    <div class="flex items-center gap-2 mb-4">
                        <i class="bi bi-search text-brand-700 text-sm"></i>
                        <h5 class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Filtros de
                            Búsqueda</h5>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-end">
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-building-fill me-1"></i> Oficina de Ventas
                            </label>
                            <select class="tw-select" id="oficina_ventas"></select>
                        </div>
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-hash me-1"></i> Número de Pedido
                            </label>
                            <input type="number" class="tw-input" id="numero_pedido" placeholder="Digite el número">
                        </div>
						<div>
						<label
							class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
							<i class="bi bi-flag-fill me-1"></i> Estado
						</label>
						<select class="tw-select" id="estado">
							<option value="" selected>Todas</option>
							<option value="0">Pendientes</option>
							<option value="1">Verificando</option>
							<option value="2">Rechazadas</option>
							<option value="3">Aprobadas</option>
						</select>
					</div>
                        <div class="flex items-end">
                            <button id="consultar"
                                class="flex items-center gap-2 px-5 py-2.5 bg-brand-700 hover:bg-brand-800 text-white text-sm font-medium rounded-xl shadow-sm transition-all duration-150">
                                <i class="bi bi-search text-xs"></i> Consultar
                            </button>
                        </div>
                    </div>
                </div>

                <div id="pendientes"></div>
            </div>

            <!-- ══ TAB 2 — HISTORIAL ═════════════════════════════════════════ -->
            <div id="bordered-profile" class="hidden" role="tabpanel" aria-labelledby="profile-tab">

                <!-- Filtros -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-5">
                    <div class="flex items-center gap-2 mb-4">
                        <i class="bi bi-clock-history text-brand-700 text-sm"></i>
                        <h5 class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Historial de
                            Solicitudes</h5>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-end">
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-calendar-event-fill me-1"></i> Fecha Inicial
                            </label>
                            <input type="date" id="hist_fecha_ini" class="tw-input"
                                value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-calendar-check-fill me-1"></i> Fecha Final
                            </label>
                            <input type="date" id="hist_fecha_fin" class="tw-input"
                                value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-building-fill me-1"></i> Oficina de Ventas
                            </label>
                            <select class="tw-select" id="hist_oficina_ventas"></select>
                        </div>
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-flag-fill me-1"></i> Estado
                            </label>
                            <select class="tw-select" id="hist_estado">
                                <option value="" selected>Todas</option>
                                <option value="0">Pendientes</option>
                                <option value="1">Verificando</option>
                                <option value="2">Rechazadas</option>
                                <option value="3">Aprobadas</option>
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-hash me-1"></i> Número de Pedido
                            </label>
                            <input type="number" class="tw-input" id="hist_numero_pedido"
                                placeholder="Digite el número">
                        </div>
                        <div class="flex items-end">
                            <button id="hist_consultar"
                                class="flex items-center gap-2 px-5 py-2.5 bg-brand-700 hover:bg-brand-800 text-white text-sm font-medium rounded-xl shadow-sm transition-all duration-150">
                                <i class="bi bi-search text-xs"></i> Consultar
                            </button>
                        </div>
                    </div>
                </div>

                <div id="historial"></div>
            </div>

            <!-- ══ TAB 3 — SOLICITUDES EVENTOS COMERCIALES ═══════════════════ -->
            <div id="bordered-solicitudes-eventos" class="hidden" role="tabpanel"
                aria-labelledby="solicitudes-eventos-tab">

                <!-- Filtros -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-5">
                    <div class="flex items-center gap-2 mb-4">
                        <i class="bi bi-calendar-event text-brand-700 text-sm"></i>
                        <h5 class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Solicitudes
                            Eventos Comerciales</h5>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-end">
                        <div class="md:col-span-2">
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-trophy me-1"></i> Evento Comercial
                            </label>
                            <select class="tw-select" id="evento_comercial"></select>
                        </div>
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-building-fill me-1"></i> Oficina de Ventas
                            </label>
                            <select class="tw-select" id="hist_oficina_ventas_zpic"></select>
                        </div>
                        <div>
                            <label
                                class="block text-[11px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">
                                <i class="bi bi-search me-1"></i> Búsqueda Avanzada
                            </label>
                            <input type="text" class="tw-input" id="hist_buscar_avanzada"
                                placeholder="Pedido, NIT, Cliente o SAP">
                        </div>
                        <div class="flex items-end">
                            <button id="hist_consultar_eventos"
                                class="flex items-center gap-2 px-5 py-2.5 bg-brand-700 hover:bg-brand-800 text-white text-sm font-medium rounded-xl shadow-sm transition-all duration-150">
                                <i class="bi bi-search text-xs"></i> Consultar
                            </button>
                        </div>
                    </div>
                </div>

                <div id="historial_eventos"></div>
            </div>

        </div>
    </main>

    <!-- Loading overlay -->
    <div id="Bloquear" style="display:none;
         position:fixed;top:0;left:0;width:100%;height:100%;
         background:rgba(15,23,42,.45);z-index:9990;"></div>
    <div class="centrado-porcentual" style="display:none;
         position:fixed;inset:0;z-index:10000;
         background:rgba(15,23,42,.65);
         display:none;align-items:center;justify-content:center;flex-direction:column;gap:.75rem;">
    </div>

    <!-- ── MODAL CONFIRMACIÓN CUSTOM ─────────────────────────────────────── -->
    <div id="confirm_modal"
        style="display:none; position:fixed; inset:0; z-index:10005; background:rgba(15,23,42,.6); align-items:center; justify-content:center; padding:1rem;">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm text-center transform scale-95 transition-transform"
            id="confirm_modal_content">
            <div class="mx-auto flex items-center justify-center w-16 h-16 rounded-full bg-amber-100 mb-4">
                <i class="bi bi-exclamation-triangle text-3xl text-amber-500"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2" id="confirm_title">¿Estás seguro?</h3>
            <p class="text-sm text-slate-500 mb-6" id="confirm_text">Esta acción no se puede deshacer.</p>

            <div class="flex items-center justify-center gap-3">
                <button type="button" id="btn_cancel_confirm"
                    class="px-5 py-2.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium rounded-lg text-sm transition-colors">
                    Cancelar
                </button>
                <button type="button" id="btn_accept_confirm"
                    class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-medium rounded-lg text-sm transition-colors shadow-sm shadow-sky-600/20">
                    Sí, actualizar
                </button>
            </div>
        </div>
    </div>

    <!-- ── MODAL ALERTA CUSTOM (ÉXITO/ERROR) ─────────────────────────────── -->
    <div id="alert_modal"
        style="display:none; position:fixed; inset:0; z-index:10006; background:rgba(15,23,42,.6); align-items:center; justify-content:center; padding:1rem;">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm text-center transform scale-95 transition-transform"
            id="alert_modal_content">
            <div id="alert_icon_container" class="mx-auto flex items-center justify-center w-16 h-16 rounded-full mb-4">
                <i id="alert_icon" class="bi text-3xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2" id="alert_title">Título</h3>
            <p class="text-sm text-slate-500 mb-6" id="alert_text">Mensaje</p>

            <button type="button" id="btn_accept_alert"
                class="w-full px-5 py-2.5 text-white font-medium rounded-lg text-sm transition-colors shadow-sm">
                Aceptar
            </button>
        </div>
    </div>

    <!-- ── SCRIPTS ─────────────────────────────────────────────────────────── -->
    <script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php echo rand(); ?>"></script>

    <!-- DataTables -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Utilidades propias -->
    <script src="../controllers/humana/Storage.js"></script>
    <script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php echo rand(); ?>"></script>

    <!-- Flowbite JS (tabs + modal) -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.3.0/dist/flowbite.min.js"></script>

    <script>
        // Modal controlado con JS puro — sin Flowbite Modal
        function abrirModal() {
            const m = document.getElementById('largeModal');
            m.style.display = 'flex';
            m.removeAttribute('aria-hidden');
            document.body.style.overflow = 'hidden';
        }
        function cerrarModal() {
            const m = document.getElementById('largeModal');
            m.style.display = 'none';
            m.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    </script>

    <!-- Controlador principal -->
    <script type="text/javascript" src="../controllers/SolicitudesDesbloqueoPedidos.js?<?php echo rand(); ?>"></script>

</body>

</html>