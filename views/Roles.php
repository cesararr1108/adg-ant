<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Roles Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
body {
    background-color: #f0f2f5;
}
.container {
    margin-top: 2rem;
} /* Centra y da espacio superior */
.main-container {
    min-height: 70vh; /* Altura mínima del 70% de la ventana */
    max-height: 85vh; /* Altura máxima del 85% de la ventana */
    display: flex; /* Asegura que las columnas se comporten como flex items */
}
.details-pane {
    height: 80vh; /* altura fija similar a la columna izquierda */
    overflow-y: auto; /* permite scroll */
    overflow-x: hidden;
	background: #fff;
}
.list-group-item {
    border-radius: 0;
    border-left: 0;
    border-right: 0;
}
.list-group-item.active {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.list-group-item-action:hover {
    background-color: #f8f9fa;
}

.roles-list {
    height: 80vh; /* Altura fija para que aparezca el scroll */
    overflow: hidden; /* Evita que se desborde */
}

#ListaRolesContainer {
    height: calc(80vh - 120px); /* Ajusta la altura restando el header */
    overflow-y: auto; /* Scroll vertical */
}
</style>

</head>
<body>

<div class="container p-3">
    <div class="row g-0 shadow-sm rounded overflow-hidden main-container">
        

        <div class="col-md-4 roles-list d-flex flex-column">
            <div class="p-3 border-bottom">
                <h4 class="mb-3">Roles del Sistema</h4>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="TxtBuscarRol" class="form-control" placeholder="Buscar rol...">
                </div>
            </div>
            <div id="ListaRolesContainer" class="list-group list-group-flush flex-grow-1">
                <div class="p-5 text-center text-muted">Cargando roles...</div>
            </div>
        </div>


        <div class="col-md-8 details-pane p-4">
            <input type="hidden" readonly id="IdRol" />
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 id="FormularioTitulo">Seleccione un Rol o cree uno nuevo</h3>
                <button class="btn btn-primary" id="btnNuevo"><i class="bi bi-plus-circle"></i> Nuevo Rol</button>
            </div>

            <div id="FormularioContenido">
                <div class="mb-3">
                    <label for="TxtRol" class="form-label">Nombre del Rol</label>
                    <input type="text" class="form-control" id="TxtRol" disabled>
                </div>

                <div class="mb-3">
                    <label for="SelectProceso" class="form-label">Proceso Asignado</label>
                    <select id="SelectProceso" class="form-select" disabled>
                       
                    </select>
                </div>

                <div id="TrListUserRol" style="display:none;" class="mb-4">
                    <h6>Usuarios Asociados</h6>
                    <div id="ListUserRol" class="d-flex flex-wrap gap-2">
                        
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <button class="btn btn-danger" id="btnEliminar" disabled><i class="bi bi-trash"></i> Eliminar</button>
                    <button class="btn btn-success" id="btnGuardar" disabled><i class="bi bi-check-circle"></i> <span id="SpanButtonText">Guardar</span></button>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../controllers/Roles.js?<?php echo(rand()); ?>"></script>

</body>
</html>
