<?php session_start(); ?>
<!doctype html>
<html>

<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <link rel="shortcut icon" href="">
  <meta charset="utf-8">
  <title>Solicitudes Proveedores</title>

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            cm:      { DEFAULT: '#FFD200', dark: '#c9a800', text: '#78580a' },
            roma:    { DEFAULT: '#008B95', dark: '#006e76', light: '#e0f5f6' },
            surface: '#f1f5f9',
          },
          fontFamily: {
            sans: ['Inter', 'ui-sans-serif', 'system-ui'],
          }
        }
      }
    }
  </script>

  <!-- FontAwesome -->
  <link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" />

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">

  <!-- jQuery UI (necesario para autocomplete) -->
  <link type="text/css" rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css?<?php echo (rand()); ?>" />
  
  <!-- Select2 -->
  <link rel="stylesheet" href="../resources/select2/css/select2.css">

  <!-- Bootstrap CSS (solo para tabs de Bootstrap) -->
  <link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

  <!-- Tema de organización: PHP lo inyecta directamente desde la sesión -->
  <?php
    $numOrg = !empty($_SESSION['ses_NumOrg']) ? trim($_SESSION['ses_NumOrg']) : '';
    $orgCssFile = '';
    if ($numOrg === '1000') $orgCssFile = '../resources/css/org-1000.css';
    elseif ($numOrg === '2000') $orgCssFile = '../resources/css/org-2000.css';
  ?>
  <link id="org-theme-css" rel="stylesheet" href="<?php echo $orgCssFile; ?>">

  <!-- XLSX -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>

  <style>
    /* ── Base ── */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { font-family: 'Inter', sans-serif; background: #f1f5f9; }

    /* ── Selectores críticos para el JS — NO MODIFICAR ── */
    .table-list-zonas, .table-list-grupos tr td { font-size: 0.85rem; }
    .select2-container { z-index: 9999 !important; }
    .input-monto { padding: 4px; border-radius: 5px; border: 1px solid #D4DEFF; outline: none; }
    .data-seguimiento thead th { position: sticky; top: 0; }
    .puesto-1 { position: sticky; top: 0; }
    .datos-historicos-solicitudes tbody tr td { font-size: 0.85rem; }

    /* ── Anular estilos de Bootstrap que colisionan con Tailwind ── */
    .tw-input {
      display: block; width: 100%; padding: 0.5rem 0.75rem;
      font-size: 0.875rem; line-height: 1.5;
      color: #1e293b; background: #fff;
      border: 1px solid #cbd5e1; border-radius: 0.5rem;
      transition: border-color .15s, box-shadow .15s;
      outline: none;
    }
    .tw-input:focus { border-color: #94a3b8; box-shadow: 0 0 0 3px rgba(148,163,184,.2); }
    /* foco por org → en org-1000.css / org-2000.css */

    /* ── Labels — color base neutro; el CSS de org lo sobreescribe ── */
    .field-label { color: #64748b; font-weight: 600; font-size: 0.78rem; text-transform: uppercase; letter-spacing: .04em; display: block; margin-bottom: .35rem; }

    /* ── Tabs: lógica propia — sin depender del CSS de Bootstrap ── */
    .tab-pane           { display: none; }
    .tab-pane.active    { display: block; }

    /* ── Tabs — estilos propios, máxima especificidad sobre Bootstrap ── */
    .adg-tab {
      border-bottom: 3px solid transparent !important;
      border-top: none !important; border-left: none !important; border-right: none !important;
      transition: all .2s; padding: .65rem 1.1rem; font-size: .875rem;
      color: #64748b !important; cursor: pointer; background: none !important;
      font-family: 'Inter', sans-serif; display: inline-block;
      text-decoration: none !important;
    }
    .adg-tab:hover { color: #1e293b !important; background: #f8fafc !important; }
    .adg-tab.active { color: #1e293b !important; font-weight: 700; border-bottom: 3px solid #64748b !important; }
    /* tab activo por org → en org-1000.css / org-2000.css */

    /* ── Botón primario — base neutro; el CSS de org lo sobreescribe ── */
    .btn-primary-org { background: #475569; color: #fff; border: none; font-weight: 700; cursor: pointer; }
    .btn-primary-org:hover { background: #334155; }
    /* botón por org → en org-1000.css / org-2000.css */

    /* ── Botón secundario ── */
    .btn-secondary-org { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-weight: 500; }
    .btn-secondary-org:hover { background: #e2e8f0; }

    /* ── Badge estados ── */
    .badge-pendiente  { background: #fef9c3; color: #854d0e; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; }
    .badge-aprobada   { background: #dcfce7; color: #166534; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; }
    .badge-rechazada  { background: #fee2e2; color: #991b1b; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; }
    .badge-revision   { background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; }
    .badge-finalizada { background: #d1fae5; color: #065f46; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; }

    /* ── Tabla seguimiento ── */
    .datos-historicos-solicitudes { width: 100%; border-collapse: collapse; font-size: .83rem; }
    .datos-historicos-solicitudes thead tr { background: #1e293b; color: #fff; }
    /* thead por org → en org-1000.css / org-2000.css */
    .datos-historicos-solicitudes thead th { padding: .6rem .9rem; font-weight: 600; font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; color: #fff !important; background: transparent !important; }
    .datos-historicos-solicitudes tbody td { padding: .5rem .9rem; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
    .datos-historicos-solicitudes tbody tr:hover { background: #f8fafc; }
    /* Quitar padding que Bootstrap añade a los botones dentro de la tabla */
    .datos-historicos-solicitudes td .inline-flex { font-size: inherit; }

    /* ── DataTables — integración con el diseño ── */
    /* Toolbar: buscador y paginación */
    div.dataTables_wrapper div.dataTables_filter input { border: 1px solid #cbd5e1 !important; border-radius: .5rem !important; padding: .35rem .65rem !important; font-size: .82rem !important; outline: none !important; }
    div.dataTables_wrapper div.dataTables_filter input:focus { border-color: #94a3b8 !important; box-shadow: 0 0 0 3px rgba(148,163,184,.2) !important; }
    div.dataTables_wrapper div.dataTables_length select { border: 1px solid #cbd5e1 !important; border-radius: .5rem !important; padding: .25rem .5rem !important; font-size: .82rem !important; }
    div.dataTables_wrapper div.dataTables_info { font-size: .78rem; color: #94a3b8; padding-top: .6rem; }
    div.dataTables_wrapper div.dataTables_paginate { padding-top: .4rem; }
    div.dataTables_wrapper div.dataTables_paginate .paginate_button { border-radius: .4rem !important; font-size: .8rem !important; }
    div.dataTables_wrapper div.dataTables_paginate .paginate_button.current,
    div.dataTables_wrapper div.dataTables_paginate .paginate_button.current:hover { background: #1e293b !important; color: #fff !important; border-color: #1e293b !important; }
    /* Botón paginación activo por org → org-1000.css / org-2000.css */

    /* Ordenamiento — flechas sobre fondo oscuro */
    table.dataTable thead th.sorting:after,
    table.dataTable thead th.sorting_asc:after,
    table.dataTable thead th.sorting_desc:after { opacity: .6; }

    /* ── Animación resultados ── */
    #resultado, #resultados_seg { animation: fadeUp .3s ease; overflow-x: auto; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }

    /* ── Select nativo estilo tw-input ── */
    select.tw-input { appearance: auto; }

    /* ── NIT oculto-visible ── */
    #nit { font-size: .75rem; color: #94a3b8; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 3px 8px; margin-top: 4px; width: 100%; background: #f8fafc; outline: none; }

    /* ── Header módulo ── */
    .module-header { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-radius: 12px; padding: .85rem 1.25rem; color: #fff; font-size: .95rem; font-weight: 600; letter-spacing: .02em; margin-bottom: 1rem; display: flex; align-items: center; gap: .6rem; }
    .module-header i { color: #fff; }
    /* borde e icono del header por org → en org-1000.css / org-2000.css */

    /* ── Notas textarea ── */
    textarea.tw-input { resize: vertical; min-height: 80px; background: #fffdf0; border-color: #fde68a; }
    textarea.tw-input:focus { border-color: #fbbf24; box-shadow: 0 0 0 3px rgba(251,191,36,.2); }

    /* ── tablaErrores (generada por JS — dentro del modal) ── */
    .tablaErrores { width: 100%; font-size: .82rem; border-collapse: collapse; }
    .tablaErrores th { background: #1e293b; color: #fff; padding: .6rem .9rem; text-align: left; font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; position: sticky; top: 0; z-index: 1; }
    .tablaErrores td { padding: .55rem .9rem; border-bottom: 1px solid #f1f5f9; color: #475569; vertical-align: middle; }
    .tablaErrores tbody tr:hover { background: #fef2f2; }
    .tablaErrores tbody tr td:first-child { font-weight: 700; color: #dc2626; }

    /* ── Modal errores Excel ── */
    #modal-errores-excel { display: none; }
    #modal-errores-excel.modal-visible { display: flex !important; animation: modalFadeIn .2s ease; }
    @keyframes modalFadeIn { from { opacity: 0; } to { opacity: 1; } }
    #modal-errores-panel { animation: modalSlideUp .25s ease; }
    @keyframes modalSlideUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }

    /* ── tablaDescuentos (generada por JS) ── */
    #tablaDescuentos { width:100%; border-collapse: collapse; font-size: .82rem; }
    #tablaDescuentos thead th { background: #1e293b; color: #fff; padding: .5rem .75rem; font-size: .75rem; text-transform: uppercase; }
    #tablaDescuentos tbody td { padding: .45rem .75rem; border-bottom: 1px solid #e2e8f0; }
    #tablaDescuentos tbody tr:hover { background: #f8fafc; }

    /* ── File picker personalizado ── */
    .file-picker-wrap { position: relative; }
    .file-picker-wrap input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; z-index: 2; }
    .file-picker-ui {
      display: flex; align-items: center; gap: .75rem;
      border: 1.5px dashed #cbd5e1; border-radius: .6rem;
      padding: .65rem 1rem; background: #f8fafc;
      transition: border-color .2s, background .2s;
      cursor: pointer;
    }
    .file-picker-wrap:hover .file-picker-ui,
    .file-picker-wrap:focus-within .file-picker-ui { border-color: #94a3b8; background: #f1f5f9; }
    .org-cm  .file-picker-wrap:hover .file-picker-ui,
    .org-cm  .file-picker-wrap:focus-within .file-picker-ui { border-color: #FFD200; background: #fffbea; }
    .org-roma .file-picker-wrap:hover .file-picker-ui,
    .org-roma .file-picker-wrap:focus-within .file-picker-ui { border-color: #008B95; background: #f0fafb; }

    .file-picker-icon {
      flex-shrink: 0; width: 2.2rem; height: 2.2rem;
      border-radius: .45rem; background: #e2e8f0;
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem; color: #64748b; transition: background .2s, color .2s;
    }
    .org-cm  .file-picker-wrap:hover .file-picker-icon  { background: #FFD200; color: #78580a; }
    .org-cm  .file-picker-wrap.has-file .file-picker-icon { background: #FFD200; color: #78580a; }
    .org-roma .file-picker-wrap:hover .file-picker-icon  { background: #008B95; color: #fff; }
    .org-roma .file-picker-wrap.has-file .file-picker-icon { background: #008B95; color: #fff; }
    .file-picker-wrap.has-file .file-picker-icon { background: #1e293b; color: #fff; }

    .file-picker-text { flex: 1; min-width: 0; }
    .file-picker-text .fp-label { font-size: .78rem; font-weight: 600; color: #475569; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .file-picker-text .fp-hint  { font-size: .7rem; color: #94a3b8; margin-top: 1px; }
    .file-picker-wrap.has-file .fp-hint  { color: #22c55e; font-weight: 500; }

    .file-picker-btn {
      flex-shrink: 0; padding: .35rem .85rem; border-radius: .4rem;
      font-size: .75rem; font-weight: 600; border: 1.5px solid #cbd5e1;
      background: #fff; color: #475569; white-space: nowrap;
      transition: background .2s, border-color .2s, color .2s;
    }
    /* file-picker-btn por org → en org-1000.css / org-2000.css */
  </style>
</head>

<body class="bg-slate-100 min-h-screen">

  <!-- Inputs de sesión — NO MODIFICAR: el JS los lee por ID -->
  <input type="hidden" id="Organizacion" value="<?php echo !empty($_SESSION['ses_NumOrg']) ? $_SESSION['ses_NumOrg'] : ''; ?>" readonly />
  <input type="hidden" id="Ses_oficina"  value="<?php echo !empty($_SESSION['ses_OfcVentas']) ? $_SESSION['ses_OfcVentas'] : ''; ?>" readonly />
  <input type="hidden" id="Ses_rol"      value="<?php echo !empty($_SESSION['ses_RolesId']) ? $_SESSION['ses_RolesId'] : ''; ?>" readonly />

  <!-- Wrapper principal -->
  <div class="max-w-5xl mx-auto px-4 py-8">

    <!-- ── Header del módulo ── -->
    <div class="module-header">
      <i class="fa-solid fa-boxes-stacked"></i>
      <span>0638 — SOLICITUDES PROVEEDORES</span>
    </div>

    <!-- ── Tabs ── -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

      <!-- Barra de tabs — JS vanilla, sin Bootstrap tabs -->
      <div class="flex border-b border-slate-200 px-2 pt-2 gap-1" id="nav-tab" role="tablist">
        <button class="adg-tab active" id="nav-home-tab"
          data-tab="nav-home"
          type="button" role="tab" aria-controls="nav-home" aria-selected="true">
          <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Creación de actividad
        </button>
        <button class="adg-tab" id="nav-profile-tab"
          data-tab="nav-profile"
          type="button" role="tab" aria-controls="nav-profile" aria-selected="false">
          <i class="fa-solid fa-magnifying-glass mr-1"></i> Seguimiento
        </button>
        <button class="adg-tab" id="nav-contact-tab"
          data-tab="nav-contact"
          type="button" role="tab" aria-controls="nav-contact" aria-selected="false">
          <i class="fa-solid fa-calendar-days mr-1"></i> Calendario
        </button>
      </div>

      <!-- ── Contenido de tabs ── -->
      <div class="tab-content p-6" id="nav-tabContent">

        <!-- ══════════════════════════════════
             TAB 1: Creación de actividad
        ══════════════════════════════════ -->
        <div class="tab-pane active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

          <!-- Descargar plantilla -->
          <div class="flex justify-end mb-5">
            <a href="https://pwmultiroma.com/documentos/001.xlsx" id="descargar_plantilla"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-emerald-500 text-emerald-600 text-sm font-semibold hover:bg-emerald-50 transition-colors">
              <i class="fa-solid fa-download"></i> Descargar plantilla Excel
            </a>
          </div>

          <!-- Grid de campos -->
          <div class="grid grid-cols-1 gap-5">

            <!-- Título -->
            <div>
              <label for="titulo" class="field-label">Título</label>
              <input type="text" maxlength="100" class="tw-input" id="titulo"
                     placeholder="Ingrese el título de la actividad">
            </div>

            <!-- Fechas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="fecha_inicial" class="field-label">Fecha inicial</label>
                <input type="date" class="tw-input" id="fecha_inicial">
              </div>
              <div>
                <label for="fecha_final" class="field-label">Fecha final</label>
                <input type="date" class="tw-input" id="fecha_final">
              </div>
            </div>

            <!-- Oficina -->
            <div>
              <label for="oficinas" class="field-label">Oficina</label>
              <select class="tw-input form-control" id="oficinas"></select>
            </div>

            <!-- Tipo -->
            <div>
              <label for="tipos" class="field-label">Tipo de actividad</label>
              <select class="tw-input form-control" id="tipos"></select>
            </div>

            <!-- Subir Excel (visible según tipo — JS maneja display) -->
            <div class="row-upload-excel" style="display:none">
              <label class="field-label">Subir Excel de materiales</label>
              <div class="file-picker-wrap" id="wrap-formFile">
                <input type="file" id="formFile" accept=".xlsx,.xls,.csv">
                <div class="file-picker-ui">
                  <div class="file-picker-icon">
                    <i class="fa-solid fa-file-excel"></i>
                  </div>
                  <div class="file-picker-text">
                    <div class="fp-label" id="fp-name-formFile">Ningún archivo seleccionado</div>
                    <div class="fp-hint" id="fp-hint-formFile">Excel, CSV · máx. recomendado 10 MB</div>
                  </div>
                  <span class="file-picker-btn">Examinar</span>
                </div>
              </div>
            </div>

            <!-- Evento comercial (visible según tipo — JS maneja display) -->
            <div class="row-evento" style="display:none">
              <label class="field-label">Evento comercial</label>
              <div class="flex flex-wrap items-center gap-3 mt-1">
                <label class="flex items-center gap-2 text-sm text-slate-500 cursor-pointer select-none">
                  <input type="checkbox" id="asociar_evento" class="w-4 h-4 cursor-pointer">
                  Asociar a evento
                </label>
                <div class="flex-1 min-w-[200px]">
                  <select class="tw-input form-control" id="eventos" disabled></select>
                </div>
              </div>
            </div>

            <!-- Archivo adicional -->
            <div>
              <label class="field-label">Archivo adicional</label>
              <div class="file-picker-wrap" id="wrap-formFile2">
                <input type="file" id="formFile2">
                <div class="file-picker-ui">
                  <div class="file-picker-icon">
                    <i class="fa-solid fa-paperclip"></i>
                  </div>
                  <div class="file-picker-text">
                    <div class="fp-label" id="fp-name-formFile2">Ningún archivo seleccionado</div>
                    <div class="fp-hint" id="fp-hint-formFile2">PDF, imagen, Excel u otro documento</div>
                  </div>
                  <span class="file-picker-btn">Examinar</span>
                </div>
              </div>
            </div>

            <!-- Notas -->
            <div>
              <label for="notas" class="field-label">Notas</label>
              <textarea class="tw-input" maxlength="500" id="notas"
                        placeholder="Observaciones adicionales (máx. 500 caracteres)..."></textarea>
            </div>

            <!-- Botones de acción -->
            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
              <button class="btn-secondary-org inline-flex items-center gap-2 px-5 py-2 rounded-lg text-sm transition-colors" id="nuevo">
                <i class="fa-regular fa-file"></i> Nuevo
              </button>
              <button class="btn-primary-org inline-flex items-center gap-2 px-5 py-2 rounded-lg text-sm transition-colors" id="guardar">
                <i class="fa-regular fa-floppy-disk"></i> Guardar
              </button>
            </div>

          </div><!-- /grid -->

          <!-- Área de resultados (JS escribe aquí) -->
          <div id="resultado" class="mt-5"></div>

        </div>
        <!-- /TAB 1 -->

        <!-- ══════════════════════════════════
             TAB 2: Seguimiento
        ══════════════════════════════════ -->
        <div class="tab-pane" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">

          <div class="grid grid-cols-1 gap-5">

            <!-- Fechas de búsqueda -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="seg_fecha_inicial" class="field-label">Fecha inicial</label>
                <input type="date" class="tw-input" id="seg_fecha_inicial">
              </div>
              <div>
                <label for="seg_fecha_final" class="field-label">Fecha final</label>
                <input type="date" class="tw-input" id="seg_fecha_final">
              </div>
            </div>

            <!-- Estado y Proveedor -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="seg_estado" class="field-label">Estado</label>
                <select class="tw-input form-control" id="seg_estado">
                  <option value="P">Pendientes</option>
                  <option value="A">Aprobadas</option>
                  <option value="R">Rechazadas</option>
                </select>
              </div>
              <div>
                <label for="proveedor" class="field-label">Proveedor</label>
                <input type="text" class="tw-input" id="proveedor" placeholder="Buscar proveedor...">
                <input type="text" readonly id="nit" placeholder="NIT">
              </div>
            </div>

            <!-- Botón consultar -->
            <div class="flex justify-end border-t border-slate-100 pt-3">
              <button class="btn-primary-org inline-flex items-center gap-2 px-5 py-2 rounded-lg text-sm transition-colors" id="consultar">
                <i class="fa fa-search"></i> Consultar
              </button>
            </div>

          </div><!-- /grid -->

          <!-- Resultados (JS escribe aquí) -->
          <div id="resultados_seg" class="mt-5"></div>

        </div>
        <!-- /TAB 2 -->

        <!-- ══════════════════════════════════
             TAB 3: Calendario (placeholder)
        ══════════════════════════════════ -->
        <div class="tab-pane" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
          <div class="flex flex-col items-center justify-center py-16 text-slate-400 gap-3">
            <i class="fa-solid fa-calendar-days text-4xl"></i>
            <span class="text-sm font-medium">Próximamente disponible</span>
          </div>
        </div>
        <!-- /TAB 3 -->

      </div><!-- /tab-content -->
    </div><!-- /card principal -->
  </div><!-- /wrapper -->

  <!-- ══════════════════════════════════════════════
       MODAL — Errores en el Excel
       El MutationObserver lo abre automáticamente
       cuando pintarResultado() escribe en #resultado
  ══════════════════════════════════════════════ -->
  <div id="modal-errores-excel"
       class="fixed inset-0 z-[9999] items-center justify-center p-4">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"
         onclick="cerrarModalErrores()"></div>

    <!-- Panel -->
    <div id="modal-errores-panel"
         class="relative bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col z-10">

      <!-- Header -->
      <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 rounded-t-2xl bg-white">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-red-50">
            <i class="fa-solid fa-triangle-exclamation text-lg text-red-500"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-800">Errores encontrados en el archivo</h3>
            <p class="text-xs text-slate-400 mt-0.5">Corrija los problemas indicados y vuelva a cargar el archivo</p>
          </div>
        </div>
        <button onclick="cerrarModalErrores()"
                class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
          <i class="fa-solid fa-xmark text-sm"></i>
        </button>
      </div>

      <!-- Contador de errores -->
      <div class="px-6 py-3 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 px-3 py-1.5 rounded-full">
          <i class="fa-solid fa-circle-xmark"></i>
          <span id="modal-errores-count">0 filas con errores</span>
        </span>
        <span class="text-xs text-slate-400">Las filas en verde están correctas</span>
      </div>

      <!-- Tabla (scroll) -->
      <div class="flex-1 overflow-auto" id="modal-errores-body">
        <!-- pintarResultado() → MutationObserver inyecta la tablaErrores aquí -->
      </div>

      <!-- Footer -->
      <div class="flex items-center justify-between px-6 py-4 border-t border-slate-200 rounded-b-2xl bg-slate-50">
        <a href="https://pwmultiroma.com/documentos/001.xlsx"
           class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1.5 transition-colors">
          <i class="fa-solid fa-download"></i> Descargar plantilla correcta
        </a>
        <button onclick="cerrarModalErrores()"
                class="btn-primary-org inline-flex items-center gap-2 px-5 py-2 rounded-lg text-sm transition-all">
          <i class="fa-solid fa-check"></i> Entendido
        </button>
      </div>

    </div>
  </div>

  <!-- ── Tab system vanilla JS ── -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var tabs  = document.querySelectorAll('#nav-tab .adg-tab');
      var panes = document.querySelectorAll('#nav-tabContent .tab-pane');

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          tabs.forEach(function (t)  { t.classList.remove('active'); t.setAttribute('aria-selected','false'); });
          panes.forEach(function (p) { p.classList.remove('active'); });
          tab.classList.add('active');
          tab.setAttribute('aria-selected', 'true');
          var target = document.getElementById(tab.dataset.tab);
          if (target) target.classList.add('active');
        });
      });

      // ── File picker ──
      ['formFile', 'formFile2'].forEach(function (id) {
        var input = document.getElementById(id);
        if (!input) return;
        var wrap  = document.getElementById('wrap-' + id);
        var label = document.getElementById('fp-name-' + id);
        var hint  = document.getElementById('fp-hint-' + id);
        var defaultHint = hint ? hint.textContent : '';
        input.addEventListener('change', function () {
          if (input.files && input.files.length > 0) {
            var file = input.files[0];
            var size = file.size < 1048576
              ? (file.size / 1024).toFixed(1) + ' KB'
              : (file.size / 1048576).toFixed(1) + ' MB';
            if (label) label.textContent = file.name;
            if (hint)  hint.textContent  = size + ' · listo para enviar';
            if (wrap)  wrap.classList.add('has-file');
          } else {
            if (label) label.textContent = 'Ningún archivo seleccionado';
            if (hint)  hint.textContent  = defaultHint;
            if (wrap)  wrap.classList.remove('has-file');
          }
        });
      });
    });
  </script>

  <!-- ── Modal errores Excel: funciones + MutationObserver ── -->
  <script>
    /* Abrir modal con el HTML de la tabla y el conteo de filas con error */
    function abrirModalErrores(htmlTabla, totalFilas, filasConError) {
      var modal = document.getElementById('modal-errores-excel');
      var body  = document.getElementById('modal-errores-body');
      var count = document.getElementById('modal-errores-count');

      body.innerHTML = '<div style="padding:.5rem 1.5rem 1.5rem">' + htmlTabla + '</div>';

      var textoFilas = filasConError === 1
        ? '1 fila con error'
        : filasConError + ' filas con errores';
      if (totalFilas > filasConError) {
        textoFilas += ' · ' + (totalFilas - filasConError) + ' correctas';
        /* Cambiar badge a mixto */
        count.closest('span').className = 'inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-full';
        count.previousElementSibling.className = 'fa-solid fa-triangle-exclamation';
      } else {
        count.closest('span').className = 'inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 px-3 py-1.5 rounded-full';
        count.previousElementSibling.className = 'fa-solid fa-circle-xmark';
      }
      count.textContent = textoFilas;

      modal.classList.add('modal-visible');
      document.body.style.overflow = 'hidden';
    }

    function cerrarModalErrores() {
      var modal = document.getElementById('modal-errores-excel');
      modal.classList.remove('modal-visible');
      document.body.style.overflow = '';
    }

    /* Cerrar con ESC */
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') cerrarModalErrores();
    });

    /* MutationObserver: intercepta cuando pintarResultado() escribe en #resultado */
    document.addEventListener('DOMContentLoaded', function () {
      var resultado = document.getElementById('resultado');
      if (!resultado) return;

      var observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
          if (!mutation.addedNodes.length) return;

          /* ¿Hay una tablaErrores en #resultado? */
          var tabla = resultado.querySelector('.tablaErrores');
          if (!tabla) return;

          /* Contar filas totales y filas con error (fondo rojo = tiene error) */
          var filas       = tabla.querySelectorAll('tbody tr');
          var totalFilas  = filas.length;
          var conError    = 0;
          filas.forEach(function (tr) {
            /* pintarResultado colorea las filas con style="background:#f8d7da" */
            var bg = tr.getAttribute('style') || '';
            if (bg.indexOf('f8d7da') !== -1) conError++;
          });

          /* Mover la tabla al modal y limpiar #resultado */
          var htmlModal = tabla.outerHTML;
          resultado.innerHTML = '';

          abrirModalErrores(htmlModal, totalFilas, conError);
        });
      });

      observer.observe(resultado, { childList: true, subtree: false });
    });
  </script>

  <!-- ── Scripts ── -->
  <script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php echo rand(); ?>"></script>
  <script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js?<?php echo rand(); ?>"></script>
  <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php echo rand(); ?>"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>

  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

  <!-- MutationObserver: inicializa DataTables cuando el JS inserta la tabla en #resultados_seg -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var contenedor  = document.getElementById('resultados_seg');
      if (!contenedor) return;

      var pendiente   = false;

      var observer = new MutationObserver(function () {
        if (pendiente) return;

        var tabla = contenedor.querySelector('.datos-historicos-solicitudes');
        if (!tabla) return;

        /* Si ya tiene DataTables activo en esta misma tabla, no reinicializar */
        if ($.fn.DataTable.isDataTable(tabla)) return;

        /* Destruir cualquier instancia previa con este ID (consulta anterior) */
        if ($.fn.DataTable.isDataTable('#dt-seguimiento')) {
          $('#dt-seguimiento').DataTable().destroy();
        }

        tabla.id = 'dt-seguimiento';

        pendiente = true;
        setTimeout(function () {
          pendiente = false;
          if ($.fn.DataTable.isDataTable('#dt-seguimiento')) return;

          $('#dt-seguimiento').DataTable({
            responsive  : true,
            language    : { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
            pageLength  : 10,
            lengthMenu  : [5, 10, 25, 50],
            order       : [[1, 'desc']],
            columnDefs  : [{ orderable: false, targets: -1 }]
          });
        }, 0);
      });

      observer.observe(contenedor, { childList: true, subtree: false });
    });
  </script>
  <script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../controllers/humana/Storage.js"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php echo rand(); ?>"></script>
  <script src="../resources/plugins/fullcalendar-6.1.10/dist/index.global.min.js"></script>
  <script src="../resources/select2/js/select2.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
  <script type="text/javascript" src="../controllers/ActividadesProveedor.js?<?php echo rand(); ?>"></script>
</body>

</html>