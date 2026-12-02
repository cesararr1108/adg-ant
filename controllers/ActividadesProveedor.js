 let datosExcel = []; 
 const oficinas =async ()=>{
    try {
        const resp = await enviarPeticion({
            link:'../models/ActividadesProveedor.php',
            op:'oficinas'
        });

        if(resp.length==0){
            Swal.fire('Error','No hay oficinas disponibles','error');    
        return
        }
        let p='<option value="">Seleccione una oficina</option>';
        resp.forEach(e => {
            p+=`<option value="${e.oficina_ventas}">${e.descripcion}</option>`;
        });
        document.getElementById('oficinas').innerHTML=p;
    } catch (error) { console.log(error);
        Swal.fire('Error',error?.responseText ? error?.responseText : error?.message||'Error desconocido','error');   
    }
 }

 const tipos =async  ()=>{

    try {
        const resp = await enviarPeticion({
            link : '../models/ActividadesProveedor.php',
            op:'tipos'
        });
        console.log({resp});
        let  p ='<option value="">Seleccionar</option>';

        resp.forEach(item=>{
            p+=`<option value="${item.id}">${item.tipo}</option>`
        })
        $("#tipos").html(p)
    } catch (error) {
        console.error(error)
    }
 }
 const eventos =async (oficina)=>{

    try {
     
        const resp = await enviarPeticion({
            link:'../models/ActividadesProveedor.php',
            op:'eventos',
            oficina
        });
   
         let p='<option value="">Seleccione un evento</option>';
        if(resp.length==0){
            document.getElementById('eventos').innerHTML=p; 
           return;
        }
       
        resp.forEach(e => {
            p+=`<option value="${e.id}">${e.nombre}</option>`;
        });
        document.getElementById('eventos').innerHTML=p;
    } catch (error) { console.log(error);
        Swal.fire('Error',error?.responseText ? error?.responseText : error?.message||'Error desconocido','error');   
    }
 }
 

 const enviarAPHP= async (datosExcel)=>{
        console.log({
                datosExcel
        })
        const nuevoArray = datosExcel.map(({codigo, descuento}) => ({
            codigo,
            descuento
        }));
        try {
           const resp =await enviarPeticion({
                link:'../models/ActividadesProveedor.php',
                op:'leerExcel', 
                data:JSON.stringify( nuevoArray )
            });
            console.log({resp});  
            
            if(resp.length==0){
                Swal.fire("Ups","No se obtuvieron resultados","error")
                return;
            }

            let tb = `
                    <div class="alert alert-primary mb-3">Se encontraron ${resp.length} referencias</div>

                    <table class="table table-sm table-striped " id="tablaDescuentos">
                      <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Laboratorio</th>
                            <th>Descuento</th>
                        </tr>
                      </thead>
                      <tbody>
            `

            resp.forEach(item=>{
                tb+=`
                    <tr>
                        <td class="codigo">${item.codigo}</td>
                        <td>${item.descripcion}</td>
                        <td>${item.laboratorio}</td>
                        <td class="descuento">${item.descuento}</td>
                        <td><button class="btn btn-outline-danger eliminar-item" >
                           <i class="fa-regular fa-trash-can"></i>
                        </button></td>
                    </tr>
                `
            });

            tb+=`</tbody>
            </table>`

            $("#resultado").html(tb);

            $(".eliminar-item").on('click',function(){
                $(this).parent().parent().remove()
            })

    } catch (error) {
        console.log(error);
    }

}


function pintarResultado(data) {
    let html = `
        <div class="mb-3 alert alert-danger">Hay filas con erroes , por favor corregirlas y volver a intentarlo</div>
        <table border="1" cellpadding="5" class="table table-bordered tablaErrores">
          <thead>
            <tr>
                <th>Fila</th>
                <th>Código</th>
                <th>Descuento</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
    `;
    console.log({
        data
    }) 
    data.forEach(fila => {
        const tieneError = fila.errores.length > 0;
        const color = tieneError ? "#f8d7da" : "#d4edda";

        html += `
            <tr style="background:${color}">
                <td>${fila.filaExcel}</td>
                <td class="codigo">${fila.codigo}</td>
                <td class="descuento">${fila.descuento}</td>
                <td>
                    ${tieneError
                        ? fila.errores.join("<br>")
                        : "✔ OK"}
                </td>
            </tr>
        `;
    });

    html += "</tbody></table>";

    $("#resultado").html(html);
}

const limpiar =()=>{
    $("#titulo").val('');
    $("#fecha_inicial").val('')
    $("#fecha_final").val('')
    $("#oficinas").val('')
    $("#asociar_evento").prop("checked",false);
    $("#eventos").attr("disabled",true).val('')
    $("#notas").val('')
    $("#formFile").val('')
    $("#formFile2").val('')
    $("#resultado").val('')
    $("#tipos").val('')
    $(".row-upload-excel").hide();
    $(".row-evento").hide()
}


function NombreFichero(fic) {
  fic = fic.split('\\');
  return fic[fic.length-1];
}


 $(function(){
    const hoy = new Date().toISOString().split("T")[0];
    document.getElementById("fecha_inicial").min = hoy;


    $("#consultar").click(async function(){
        try {
            const resp = await enviarPeticion({
                link : '../models/ActividadesProveedor.php',
                op:'seguimiento',
                estado :$("#seg_estado").val(),
                seg_fecha_inicial : $("#seg_fecha_inicial").val(),
                seg_fecha_final   : $("#seg_fecha_final").val(),
                nit : $("#nit").val()
            })

            if(resp.length==0){
                $("#resultados_seg").html(`
                        <div class="alert alert-warning">
                            No se encontraron registros!
                        </div>
                    `)
                return;
            }
            let tab  =`
                <table class="table datos-historicos-solicitudes">
                    <thead>
                        <tr>
                            <th>Proveedor</th>
                            <th>Fecha</th>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Oficina</th>
                            <th>Fecha inicial</th>
                            <th>Fecha final</th>
                            <th>Evento</th>
                            <th>Usuario</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
            `
            resp.forEach(item=>{

                let estado = '';
                switch(item.estado){
                    case "P": estado = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800" title="Pendiente"><i class="fa-solid fa-clock text-[10px]"></i> Pendiente</span>`; break;
                    case "S": estado = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800" title="Revisión"><i class="fa-solid fa-magnifying-glass text-[10px]"></i> Revisión</span>`; break;
                    case "R": estado = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700" title="Rechazada"><i class="fa-solid fa-xmark text-[10px]"></i> Rechazada</span>`; break;
                    case "F": estado = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700" title="Finalizada"><i class="fa-solid fa-check text-[10px]"></i> Finalizada</span>`; break;
                }

                tab+=`
                    <tr>
                        <td>${item.proveedor}</td>
                        <td>${item.fecha}</td>
                        <td>${item.titulo}</td>
                        <td>${item.tipo}</td>
                        <td>${item.oficina_ventas}</td>
                        <td>${item.fecha_inicial}</td>
                        <td>${item.fecha_final}</td>
                        <td>${item.evento}</td>
                        <td>${item.usuario}</td>
                        <td>${estado}</td>
                        <td>
                            <div class="flex items-center gap-1">
                                <button title="Ver detalle"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-500 hover:bg-slate-50 hover:text-slate-700 transition-colors">
                                    <i class="fa-solid fa-bars-staggered text-xs"></i>
                                </button>
                                <button title="Eliminar"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-red-200 bg-white text-red-400 hover:bg-red-50 hover:text-red-600 transition-colors">
                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `
            })

            tab +=`</tbody>
            </table>`
            $("#resultados_seg").html(tab);
            
        } catch (error) {
            console.error(error)
        }

    })

    $("#nuevo").click(function(){
        limpiar();
    })

    $("#fecha_inicial").change(function(){
        const fini = $(this).val();
        document.getElementById("fecha_final").min = fini;
        $("#fecha_final").val(fini)
    });

    oficinas();
    tipos();
    eventos($("#oficinas").val());

 $('#proveedor').autocomplete({
    source: function (request, response) {
      $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/CRM.php",
        dataType: "json",
        data: {
          term: request.term,
          op: 'B_CLIENTES',
          org: $("#Organizacion").val()
        },
        success: function (data) {
          response(data);
        }
      });
    },
    minLength: 3,
    select: function (event, ui) {
        console.log({ui})
        $("#nit").val(ui.item.NIT)
    }
  });

   $('#proveedor').keyup(function(){
       if($(this).val().length ==0 ){
           $("#nit").val('')
            return;
       }
   })


    $("#tipos").change(function(){
        const tipo = $(this).val();

        $(".row-upload-excel").hide();
        $(".row-evento").hide();

        switch($.trim(tipo)){
            case "1"://descuentos
                $(".row-upload-excel").show();
                $(".row-evento").show();
            break;
            case "2"://bonificados
               $(".row-upload-excel").show();
               $(".row-evento").show();
            break;
            case "3"://informacion
                $("#asociar_evento").prop("checked",false)
                $("#eventos").val('').attr("disabled",true)
                $(".row-evento").show();
            break;
        }
    })

    $("#oficinas").change(function(){
        eventos($(this).val());
    });
    $("#asociar_evento").change(function(){
        if($(this).is(':checked')){
            $("#eventos").prop('disabled',false);
        }else{
            $("#eventos").prop('disabled',true);
            $("#eventos").val('');
        }
    });

$("#guardar").click(async function(){
     
    if($.trim($("#titulo").val())==''){
        Swal.fire("Ups","Debe digitar la titulo","warning")
        $(this).val('')
        return;
    }
    if($.trim($("#oficinas").val())==''){
        Swal.fire("Ups","Debe seleccionar la oficina","warning")
        $(this).val('')
        return;
    }
    if($("#asociar_evento").is(":checked")){
        if($("#eventos").val()===''){
            Swal.fire("Ups","Debe seleccionar el evento ","warning")
            $(this).val('')
            return;
        }
    }

    if($("#tipos").val()==1 || $("#tipos").val()==2){
        if($("#resultado").html()==''){
            Swal.fire("Ups","Debe cargar el archivo excel de los materiales ","warning")
            $("#formFile").val('')
            return;
        } 
    }


const filasArray = Array.from(document.querySelectorAll("#tablaDescuentos tbody tr"));

const resultado = [];

for (const fila of filasArray) {
  
    const codigo = fila.querySelector(".codigo").innerText.trim();
    const descuento = fila.querySelector(".descuento").innerText.trim();

    resultado.push({
        codigo: Number(codigo),
        descuento: Number(descuento)
    });
}


    const resp =await enviarPeticion({
        link : '../models/ActividadesProveedor.php',
        op:'guardar',
        titulo : $("#titulo").val(),
        oficina_ventas : $("#oficinas").val(),
        id_evento :$("#eventos").val(),
        tipo : $("#tipos").val(),
        notas : $("#notas").val(),
        data : JSON.stringify( resultado),
        fecha_inicial :$("#fecha_inicial").val(),
        fecha_final :$("#fecha_final").val(),
        adjunto : NombreFichero($("#formFile2").val())
    })

    if(!resp.ok){
           Swal.fire("Ups","Error al insertar los datos","error")
       return;
    }
  
        const inputFile = document.getElementById('formFile2');
        let archivo = inputFile.files[0];
        if(archivo){
            respArch =subirArchivos(archivo,{ 
                                    validateSize:false,
                                    maxSize:0, 
                                    validateExt:false,
                                    typesFile:{},
                                    ruta:'/web/soportes-solicitudes-mercadeo'
                        }, 
                        {} )
        }

    Swal.fire("Ok","Se guardaron correctamente los datos","success")
    limpiar();
})

$("#formFile").change(function () {
   
    if($.trim($("#titulo").val())==''){
        Swal.fire("Ups","Debe digitar la titulo","warning")
        $(this).val('')
        return;
    }
    if($.trim($("#fecha_inicial").val())==''){
        Swal.fire("Ups","Debe seleccionar la fecha inicial","warning")
        $(this).val('')
        return;
    }
    if($.trim($("#fecha_final").val())==''){
        Swal.fire("Ups","Debe seleccionar la fecha final","warning")
        $(this).val('')
        return;
    }
    if($.trim($("#oficinas").val())==''){
        Swal.fire("Ups","Debe seleccionar la oficina","warning")
        $(this).val('')
        return;
    }
    if($("#asociar_evento").is(":checked")){
        if($("#eventos").val()===''){
            Swal.fire("Ups","Debe seleccionar el evento ","warning")
            $(this).val('')
            return;
        }
    }



    const file = this.files[0];
    if (!file) return;

    const reader = new FileReader();

    reader.onload = (e) => {
        const workbook = XLSX.read(e.target.result, { type: "binary" });
        const sheet = workbook.Sheets[workbook.SheetNames[0]];

        // defval evita undefined en celdas vacías
        const data = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: "" });

        const resultado = data.map((fila, index) => {
            const errores = [];
            const filaExcel = index + 1;

            // CODIGO
            if (!fila[0]) {
                errores.push("Código vacío");
            } else if (isNaN(fila[0])) {
                errores.push("Código no puede ser numérico");
            }

            // DESCUENTO
            if (fila[1] === "") {
                errores.push("Descuento vacío");
            } else if (typeof fila[1] === "string" && fila[1].includes(",")) {
                errores.push("Descuento debe usar punto (.)");
            } else if (isNaN(fila[1])) {
                errores.push("Descuento no numérico");
            }

            return {
                filaExcel,
                codigo: fila[0],
                descuento: fila[1],
                errores
            };
        });

     

        // Solo filas sin errores
        const conErrores = resultado.filter(r => r.errores.length >0);

        if (conErrores.length >0) {
              pintarResultado(conErrores);
              return;
        }
        enviarAPHP(resultado)
    };

    reader.readAsBinaryString(file);
});


 });