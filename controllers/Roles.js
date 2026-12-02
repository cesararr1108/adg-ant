$(document).ready(function () {

    CargarListaRoles();
    CargarProcesos();
    limpiarFormulario();


    $("#btnNuevo").click(function () {
        limpiarFormulario();
        habilitarFormulario("Creación de Nuevo Rol");
        $("#TxtRol").focus();
    });


    $("#btnGuardar").click(EnviarRol);

    $("#btnEliminar").click(Eliminar);


    $("#TxtBuscarRol").keyup(function () {
        var textoBusqueda = $(this).val().toLowerCase();

        $("#ListaRolesContainer .list-group-item").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(textoBusqueda) > -1);
        });
    });


    $("#TxtRol").on('input', function () {
        if ($(this).val().trim() !== "") {
            $("#btnGuardar").prop("disabled", false);
        } else {
            $("#btnGuardar").prop("disabled", true);
        }
    });

});


function limpiarFormulario() {
    $("#IdRol").val("");
    $("#TxtRol").val("");
    $("#SelectProceso").val("");
    $("#ListUserRol").html("");
    $("#TrListUserRol").hide();

    $("#FormularioTitulo").text("Seleccione un Rol o cree uno nuevo");
    $("#SpanButtonText").text("Guardar");

    $("#FormularioContenido input, #FormularioContenido select, #FormularioContenido button").prop("disabled", true);
}


function habilitarFormulario(titulo) {
    $("#FormularioTitulo").text(titulo);
    $("#TxtRol").prop("disabled", false);
    $("#SelectProceso").prop("disabled", false);

    $("#btnGuardar").prop("disabled", false);
    $("#btnEliminar").prop("disabled", false);
}


function CargarListaRoles() {
    $.ajax({
        url: "../models/Roles.php",
        type: "POST",
        data: {
            op: "2"
        },
        dataType: "json",
        success: function (data) {
            var listaHTML = '';
            if (data && data.length > 0) {
                data.forEach(function (rol) {
                    listaHTML += `<a href="#" class="list-group-item list-group-item-action" data-id="${rol.ID}">
                        ${rol.TITULO}
                    </a>`;
                });
                $("#ListaRolesContainer").html(listaHTML);


                $("#ListaRolesContainer .list-group-item").click(function (e) {
                    e.preventDefault();
                    var rolId = $(this).data("id");


                    $("#ListaRolesContainer .list-group-item").removeClass("active");
                    $(this).addClass("active");


                    cargarDetallesRol(rolId);
                });

            } else {
                $("#ListaRolesContainer").html('<div class="p-3 text-center text-muted">No se encontraron roles.</div>');
            }
        },
        error: function () {
            $("#ListaRolesContainer").html('<div class="p-3 text-center text-danger">Error al cargar los roles.</div>');
        }
    });
}


function cargarDetallesRol(rolId) {
    $.ajax({
        url: "../models/Roles.php",
        type: "POST",
        data: {
            op: "3",
            dato: rolId
        },
        dataType: "json",
        success: function (data) {
            if (data && data.length > 0) {
                var rol = data[0];


                habilitarFormulario("Editando Rol: " + rol.TITULO);
                $("#IdRol").val(rol.ID);
                $("#TxtRol").val(rol.TITULO);
                $("#SelectProceso").val(rol.PROCESO_ID);
                $("#SpanButtonText").text("Actualizar");


                var usuariosHTML = '';
                var tieneUsuarios = false;
                data.forEach(function (item) {
                    if (item.USUARIO && item.USUARIO !== "N") {
                        usuariosHTML += `<span class="badge bg-secondary"><i class="bi bi-person"></i> ${item.USUARIO}</span>`;
                        tieneUsuarios = true;
                    }
                });

                if (tieneUsuarios) {
                    $("#ListUserRol").html(usuariosHTML);
                } else {
                    $("#ListUserRol").html('<span class="text-muted">No hay usuarios asociados.</span>');
                }
                $("#TrListUserRol").show();
            }
        },
        error: function () {
            alert("Error al cargar los detalles del rol.");
        }
    });
}


function CargarProcesos() {
    $.ajax({
        url: "../models/Roles.php",
        type: "POST",
        data: {
            op: "8"
        },
        dataType: "json",
        success: function (data) {
            if (data && data.length > 0) {
                var options = '<option value="">-- Seleccione un Proceso --</option>';
                data.forEach(function (item) {
                    options += `<option value="${item.ID}">${item.PROCESO}</option>`;
                });
                $("#SelectProceso").html(options);
            }
        }
    });
}

function EnviarRol() {
    if ($("#TxtRol").val().trim() === "") {
        alert("Debe digitar un título para el Rol.");
        $("#TxtRol").focus();
        return;
    }

    var op = ($("#IdRol").val() > 0) ? "5" : "4";
    var process = (op === "5") ? "Actualizado" : "Guardado";

    $.ajax({
        url: "../models/Roles.php",
        type: "POST",
        data: {
            op: op,
            IdRol: $("#IdRol").val(),
            titulo: $("#TxtRol").val(),
            proceso_id: $("#SelectProceso").val()
        },
        dataType: "html",
        success: function (data) {
            if (data > 0) {
                alert("Registro " + process + " correctamente.");
                limpiarFormulario();
                CargarListaRoles();
            } else {
                alert("Error: No se pudo procesar el registro.");
            }
        },
        error: function () {
            alert("Error de comunicación al guardar el rol.");
        }
    });
}


function Eliminar() {
    if (confirm("¿Está seguro de que desea eliminar este rol? Esta acción no se puede deshacer.")) {
        $.ajax({
            url: "../models/Roles.php",
            type: "POST",
            data: {
                op: "7",
                IdRol: $("#IdRol").val()
            },
            dataType: "html",
            success: function (data) {
                if (data > 0) {
                    if (data == 2) {
                        alert("El rol no se puede eliminar porque existen usuarios asociados a él.");
                    } else {
                        alert("El Rol se eliminó correctamente.");
                        limpiarFormulario();
                        CargarListaRoles();
                    }
                } else {
                    alert("No se pudo eliminar el Rol.");
                }
            }
        });
    }
}
