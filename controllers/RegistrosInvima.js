const urlFile = "https://app.pwmultiroma.com";

const subirArchivosAdj = async (idConsulta, arrayArchivos, numeroRegistro) => {
    for (let i = 0; i < arrayArchivos.length; i++) {
        if (arrayArchivos[i]) {
            const long = arrayArchivos[i].name.split('.').length;
            let extension = arrayArchivos[i].name.split('.')[long - 1];
            let nuevoNombre = "registroinvima";

            let UploadFile = await subirArchivos(arrayArchivos[i], {
                validateSize: false,
                maxSize: 0,
                validateExt: false,
                typesFile: {},
                ruta: "/web/RegistrosInvima",
            }, (params = { nuevo_nombre: `${nuevoNombre}_${numeroRegistro}`.replaceAll(" ", "_") }));

            if (UploadFile.ok) {
                const name = `${nuevoNombre}_${numeroRegistro}`.replaceAll(" ", "_");
                await enviarPeticion({ 
                    nombre: `${name}.${extension}`, 
                    idConsulta, 
                    link: "../models/RegistrosInvima.php", 
                    op: "U_ADJUNTOS", 
                });
            } else {
                console.log(i);
            }
        }
    }
}

const formatDate = (dateString) => {
    const processedDateString = dateString.replace(/:(\d{3})([AP]M)/, " $2");
    const date = new Date(processedDateString);
    const options = {
        day: "numeric",
        month: "long",
        year: "numeric",
        hour: "numeric",
        minute: "numeric",
        hour12: true
    };
    return new Intl.DateTimeFormat("es-ES", options).format(date);
}

const onChangeTipoConsulta = (tipoConsulta) => {
    if (tipoConsulta === '1') {
        $('#divCodigoEAN').removeClass('d-none');
        $('#divCodigoMaterial').addClass('d-none');
        $('#nombreProducto').attr("disabled", false);
        $('#nombreLaboratorio').attr("disabled", false);

    } else if (tipoConsulta === '2') {
        $('#divCodigoEAN').addClass('d-none');
        $('#divCodigoMaterial').removeClass('d-none');
        $('#nombreProducto').attr("disabled", true);
        $('#nombreLaboratorio').attr("disabled", true);

    } else {
        $('#divCodigoEAN').addClass('d-none');
        $('#divCodigoMaterial').addClass('d-none');
        $('#nombreProducto').attr("disabled", false);
        $('#nombreLaboratorio').attr("disabled", false);
    }
}

const onChangeEmpresa = (empresa) => {
    if (empresa === '1000') {
        $('#sede').html(`
         <option value="">Seleccione la sede</option>
         <option value="1100">1100 - MONTERÍA</option>
         <option value="1200">1200 - CARTAGENA</option>
      `);
    } else if (empresa === '2000') {
        $('#sede').html(`
         <option value="">Seleccione la sede</option>
         <option value="2100">2100 - MEDELLÍN</option>
         <option value="2200">2200 - BOGOTÁ</option>
         <option value="2300">2300 - CALI</option>
         <option value="2400">2400 - BARRANQUILLA</option>
      `);
    } else {
        $('#sede').html(`
         <option value="">Seleccione la sede</option>
      `);
    }
}

const getDatosConsulta = async () => {
    const organizacion = $('#org').val();
    try {
        const { data } = await enviarPeticion({ 
            op: "G_DATOS_CONSULTA", 
            link: "../models/RegistrosInvima.php", 
            organizacion 
        });
        
        if (data.length) {
            let elements = ``;
            data.forEach(item => {
                elements += `
                <tr>
                    <td class="size-13 no-wrap">${item.ID}</td>
                    <td class="size-12 no-wrap">${item.ORGANIZACION}</td>
                    <td class="size-12 no-wrap">${item.OFICINA}</td>
                    <td class="size-13 no-wrap">${item.CODIGO_MATERIAL}</td>
                    <td class="size-13 no-wrap">${item.CODIGO_EAN}</td>
                    <td class="size-12 no-wrap">${item.NOMBRE_MATERIAL}</td>
                    <td class="size-12 no-wrap">${item.LOTE_MATERIAL}</td>
                    <td class="size-12 no-wrap">${item.LABORATORIO}</td>
                    <td class="size-12 no-wrap">${item.DIRECTOR_TECNICO}</td>
                    <td class="size-12 no-wrap">${item.TIPO_CONSULTA}</td>
                    <td class="size-12 no-wrap text-center">
                        <button class="btn btn-sm shadow-sm text-danger adjunto" data-item="${item.ADJUNTO}">
                            <i class="fa-solid fa-file-pdf"></i>
                        </button>
                    </td>
                    <td class="size-13 no-wrap">${formatDate(item.FECHA_CONSULTA)}</td>
                    <td class="size-12 no-wrap">${item.NUMERO_SANITARIO}</td>
                    <td class="size-12 no-wrap">${item.NUMERO_EXPEDIENTE}</td>
                    <td class="size-13 no-wrap">${item.FECHA_VENCIMEINTO}</td>
                    <td class="size-12 no-wrap">${item.ESTADO_REGISTRO}</td>
                    <td class="size-12 no-wrap">${item.COMENTARIO}</td>
                </tr>`;
            });
            $('#tablaConsultas tbody').html(elements);
        } else {
            $('#tablaConsultas tbody').html(`<td colspan="16" class="lead text-center">No hay datos disponibles</td>`);
        }
    } catch (error) {
        console.log(error);
    }
}

const getAlertas = async () => {
    const organizacion = $('#org').val();
    try {
        const { data } = await enviarPeticion({ 
            op: "G_ALERTAS", 
            link: "../models/RegistrosInvima.php",
            organizacion
        });
        
        if (data.length) {
            let tabla = `
            <table class="table table-bordered table-hover table-sm" id="tablaAlertas">
                <thead>
                    <tr>
                        <th class="bag-info text-green size-14 no-wrap">ID</th>
                        <th class="bag-info text-green size-14 no-wrap">CÓDIGO MATERIAL</th>
                        <th class="bag-info text-green size-14 no-wrap">NOMBRE PRODUCTO</th>
                        <th class="bag-info text-green size-14 no-wrap">LOTE PRODUCTO</th>
                        <th class="bag-info text-green size-14 no-wrap">LABORATORIO</th>
                        <th class="bag-info text-green size-14 no-wrap">NÚMERO REGISTRO SANITARIO</th>
                        <th class="bag-info text-green size-14 no-wrap">FECHA VENCTO. REG. INVIMA</th>
                        <th class="bag-info text-green size-14 no-wrap">DÍAS RESTANTES</th>
                        <th class="bag-info text-green size-14 no-wrap">TIPO ALERTA</th>
                    </tr>
                </thead>
                <tbody>`;

                
                data.forEach(item => {
                let colorAlerta = "";
                let colorTexto = "#000";
                let colorTexto2 = "";
                const diasAlertas = parseInt(item.DIAS_RESTANTES);

                if (diasAlertas >= 85) colorAlerta = "#77dd77";

                if (diasAlertas < 1) {
                    colorAlerta = "#db0c0c";
                    colorTexto2 = "#db0c0c";
                    colorTexto = "#FFF";
                }

                if (diasAlertas >= 1 && diasAlertas < 25) colorAlerta = "#FC8F54";

                if (diasAlertas > 25 && diasAlertas < 85) colorAlerta = "#ffda9e";

                tabla += `
                <tr>
                    <td class="size-13 no-wrap">${item.ID}</td>
                    <td class="size-13 no-wrap">${item.CODIGO_MATERIAL}</td>
                    <td class="size-12 no-wrap">${item.NOMBRE_MATERIAL}</td>
                    <td class="size-12 no-wrap">${item.LOTE_MATERIAL}</td>
                    <td class="size-12 no-wrap">${item.LABORATORIO}</td>
                    <td class="size-12 no-wrap">${item.NUMERO_SANITARIO}</td>
                    <td class="size-13 no-wrap">${item.FECHA_VENCIMEINTO}</td>
                    <td class="size-13 no-wrap text-center">
                        <span class="badge dias-restantes" style="background-color: ${colorAlerta}; color: ${colorTexto};">${item.DIAS_RESTANTES}</span>                        
                    </td>
                    <td class="size-12 no-wrap ${(diasAlertas < 1) && 'fw-bold'}" style="color: ${colorTexto2};">${item.TIPO_ALERTA}</td>
                </tr>`;
            });

            tabla += `</tbody></table>`;
            $('#contenedorTablaAlertas').html(tabla);
        } else {
            $('#contenedorTablaAlertas').html(`<p class="lead text-center">No hay datos disponibles</p>`);
        }
    } catch (error) {
        console.log(error);
    }
}

const guardarDatosConsulta = async () => {
    let nombreDirectorTecnico = $('#nombreDirectorTecnico').val();
    let adjunto = document.getElementById('adjunto').files[0];
    let nombreLaboratorio = $('#nombreLaboratorio').val();
    let numeroExpediente = $('#numeroExpediente').val();
    let fechaVencimiento = $('#fechaVencimiento').val();
    let numeroSanitario = $('#numeroSanitario').val();
    let codigoMaterial = $('#codigoMaterial').val();
    let nombreProducto = $('#nombreProducto').val();
    let estadoRegistro = $('#estadoRegistro').val();
    let fechaConsulta = $('#fechaConsulta').val();
    let tipoConsulta = $('#tipoConsulta').val();
    let loteProducto = $('#loteProducto').val();
    let comentario = $('#comentario').val();
    let codigoEAN = $('#codigoEAN').val();
    let empresa = $('#empresa').val();
    let sede = $('#sede').val();

    fechaConsulta = `${fechaConsulta} ${new Date().toLocaleTimeString()}`;

    if (!tipoConsulta ||
        !nombreProducto ||
        !nombreLaboratorio ||
        !nombreDirectorTecnico ||
        !numeroSanitario ||
        !numeroExpediente ||
        !fechaVencimiento ||
        !estadoRegistro ||
        !fechaConsulta ||
        !empresa ||
        !adjunto ||
        !sede ||
        !loteProducto) {
        swal.fire("Campos requeridos", "Todos los campos son obligatorios", "error");
        return;
    }

    if (tipoConsulta === '1' && !codigoEAN) {
        swal.fire("Campo requerido", "Por favor, ingrese el Código EAN", "error");
        return;
    } else if (tipoConsulta === '2' && !codigoMaterial) {
        swal.fire("Campo requerido", "Por favor, ingrese el Código Material", "error");
        return;
    }

    if (estadoRegistro === '5' && !comentario) {
        swal.fire("Campo requerido", "Por favor, ingrese un comentario indicando situación del registro", "error");
        return;
    }

    try {
        const resp = await enviarPeticion({
            op: "I_DATOS_CONSULTA",
            link: "../models/RegistrosInvima.php",
            nombreDirectorTecnico,
            nombreLaboratorio,
            numeroExpediente,
            fechaVencimiento,
            numeroSanitario,
            codigoMaterial,
            nombreProducto,
            estadoRegistro,
            fechaConsulta,
            tipoConsulta,
            loteProducto,
            comentario,
            codigoEAN,
            empresa,
            sede
        });

        if (resp.ok) {
            swal.fire("Consulta guardada", "La consulta se ha guardado exitosamente", "success");
            $('#nombreDirectorTecnico').val('');
            $('#nombreLaboratorio').val('');
            $('#numeroExpediente').val('');
            $('#fechaVencimiento').val('');
            $('#numeroSanitario').val('');
            $('#codigoMaterial').val('');
            $('#nombreProducto').val('');
            $('#estadoRegistro').val('');
            $('#tipoConsulta').val('');
            $('#loteProducto').val('');
            $('#comentario').val('');
            $('#codigoEAN').val('');
            $('#empresa').val('');
            $('#adjunto').val('');
            $('#sede').val('');
            await subirArchivosAdj(resp.idConsulta, [adjunto], numeroSanitario.trim());
            await getDatosConsulta();
            await getAlertas();
            $('#btnConsultas').click();
        }

    } catch (error) {
        console.log(error);
    }
}

const getMaterial = async (codigo) => {
    try {
        const { data } = await enviarPeticion({ op: "G_MATERIAL", link: "../models/RegistrosInvima.php", codigo });
        return data;
    } catch (error) {
        console.log(error);
    }
}

const getEAN = async (ean) => {
    try {
        const { data } = await enviarPeticion({ op: "G_EAN", link: "../models/RegistrosInvima.php", ean });
        return data;
    } catch (error) {
        console.log(error);
    }
}

const getDirector = async (nombre) => {
    try {
        const { data } = await enviarPeticion({ op: "G_DIRECTOR", link: "../models/RegistrosInvima.php", nombre });
        return data;
    } catch (error) {
        console.log(error);
    }
}

const filtrar = (filtro, tabla) => {
    const filas = document.querySelectorAll(`#${tabla} tbody tr`);

    filas.forEach(fila => {
        const celdas = fila.querySelectorAll('td');
        const coincide = Array.from(celdas).some(td => td.textContent.toLowerCase().includes(filtro));

        fila.style.display = coincide ? '' : 'none';
    });
}

function exportarExcel(nombreArchivo = "consultas.xlsx", nombreHoja = "Datos", tablaId = "") {
    const tabla = document.getElementById(tablaId);
    if (!tabla) {
        console.log("No se encontró la tabla");
        return;
    }

    const wb = XLSX.utils.table_to_book(tabla, {
        sheet: nombreHoja,
        raw: true,
    });

    XLSX.writeFile(wb, nombreArchivo);
}

// EJECUCIÓN DE LAS FUNCIONALIDADES PRINCIPALES AL CARGAR EL DOM
$(function () {
    getDatosConsulta();
    getAlertas();

    const fechaConsulta = document.querySelector('#fechaConsulta');
    const fechaActual = new Date().toISOString().split("T")[0];
    fechaConsulta.value = fechaActual;

    $('#tipoConsulta').change(function () {
        let tipoConsulta = $(this).val();
        onChangeTipoConsulta(tipoConsulta);
    });

    $('#estadoRegistro').change(function () {
        let estado = $(this).val();

        if (estado === '5') {
            $('#divComentario').removeClass('d-none');
        } else {
            $('#divComentario').addClass('d-none');
        }
    });

    $("#codigoEAN, #codigoMaterial").on("input", function () {
        this.value = this.value.replace(/\D/g, "");
    });

    $('#empresa').change(function () {
        let empresa = $(this).val();
        onChangeEmpresa(empresa);
    });

    $('#nombreProducto, #nombreLaboratorio, #nombreDirectorTecnico, #loteProducto').on('input', function () {
        let value = $(this).val().toUpperCase();
        $(this).val(value);
    });

    $('#btnGuardar').click(function () {
        guardarDatosConsulta();
    });

    $(document).on('click', '.adjunto', function () {
        const adjunto = $(this).attr('data-item');

        if (adjunto) {
            let url = `${urlFile}/web/RegistrosInvima/${adjunto}`;
            let extension = adjunto.split('.').pop().toLowerCase();
            let contenido = '';

            if (extension === 'pdf') {
                contenido = `<iframe src="${url}?t=${new Date().getTime()}" width="100%" height="600px"></iframe>`;
            } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
                contenido = `<img src="${url}?t=${new Date().getTime()}" style="width:100%; height:auto;" />`;
            } else {
                contenido = `<p>No se puede visualizar este tipo de archivo. <a href="${url}" target="_blank">Descargar</a></p>`;
            }

            $("#visorPDF").html(contenido);
            $("#modalVistaArchivos").modal('show');
        }
    });

    $('#codigoMaterial').autocomplete({
        source: async function (request, response) {
            const data = await getMaterial(request.term);

            const resultado = data.map(item => ({
                label: `${item.CODIGO_MATERIAL} - ${item.NOMBRE_MATERIAL}`,
                value: item.CODIGO_MATERIAL,
                data: item
            }));

            response(resultado);
        },
        minLength: 3,
        select: function (event, ui) {
            $('#nombreProducto').val(ui.item.data.NOMBRE_MATERIAL);
            $('#nombreLaboratorio').val(ui.item.data.DESCRIPCION1);
            if (ui.item.data.NUMERO_SANITARIO) {
                $('#numeroSanitario').val(ui.item.data.NUMERO_SANITARIO);
            }
        }
    });

    $('#codigoEAN').autocomplete({
        source: async function (request, response) {
            const data = await getEAN(request.term);

            const resultado = data.map(item => ({
                label: `${item.CODIGO_EAN} - ${item.NOMBRE_MATERIAL}`,
                value: item.CODIGO_EAN,
                data: item
            }));

            response(resultado);
        },
        minLength: 3,
        select: function (event, ui) {
            $('#codigoMaterial').val(ui.item.data.CODIGO_MATERIAL);
            $('#nombreProducto').val(ui.item.data.NOMBRE_MATERIAL);
            $('#nombreLaboratorio').val(ui.item.data.DESCRIPCION1);
            $('#numeroSanitario').val(ui.item.data.NUMERO_SANITARIO);
        }
    });

    $('#nombreDirectorTecnico').autocomplete({
        source: async function (request, response) {
            const data = await getDirector(request.term);

            const resultado = data.map(item => ({
                label: `${item.IDENTIFICACION} - ${item.NOMBRE}`,
                value: item.NOMBRE,
                data: item
            }));

            response(resultado);
        },
        minLength: 3,
        select: function (event, ui) {}
    });

    $("#filtroConsultas").keyup(function () {
        let filtro = $(this).val().toLowerCase();
        filtrar(filtro, "tablaConsultas");
    });

    $("#filtroConsultas2").keyup(function () {
        let filtro = $(this).val().toLowerCase();
        filtrar(filtro, "tablaAlertas");
    });

    $("#btnExportar").on("click", () => {
        const rows = $('#tablaConsultas tbody tr').length;
        if (!rows) return;

        exportarExcel("consultas.xlsx", "Datos", "tablaConsultas");
    });

    $("#btnExportar2").on("click", () => {
        const rows = $('#tablaAlertas tbody tr').length;
        if (!rows) return;

        exportarExcel("alertas.xlsx", "Datos", "tablaAlertas");
    });
});