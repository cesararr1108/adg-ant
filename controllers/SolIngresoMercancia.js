const desOficina =(oficina)=>{

    let des ='';
    
    switch(oficina){

        case "2100":
            des='Oficina Medellin cra 52#7-30 Av Guayabal';
        break;
        case "2200":
            des='Oficina Bogota Cl 20C #42-65 Localidad puente Aranda barrio Ortezal';
        break;
        case "2300":
            des='Oficina Cali Carrera 5 #36A-08 Barrio El porvenir ';
        break;
        case "2400":
            des='Oficina Barranquilla Calle 115 #2-399 Vía Galapa';
        break;
    }
    return des;
}
const oficinas =()=>{
    try{

		fetch(url_api+'datosmaestros/oficinas')
		.then(resp=>{
		   return resp.json()
		})
		.then(data => {
			p='<option value="">Seleccionar</option>';
			_ofi =$.trim('2000');
			
			data=data.filter(o=>o.oficina_ventas.substring(0,1)==_ofi.substring(0,1))
		
			data.forEach(oficina=>{
				p+=`<option value="${oficina.oficina_ventas}">${desOficina(oficina.oficina_ventas)}</option>`
			})
			
			$("#oficinas").html(p);
		})		
	}catch(e){
		console.error(e)
	}
}

const laboratorios =async ()=>{
    const  data={
        link :url_api+'laboratoriosconvocatoria/buscarporcriterio',
        filtro:''
    }

    const resp =await enviarPeticion(data);
    
    p='<option value="">Seleccionar</option>'
    resp.forEach(prov=>{
        p+=`<option value="${prov.codigo_sap}">${prov.nombres}</option>`
    })
    
    $("#codigo_sap").html(p).select2();
    
}

const limpiarCampos=()=>{
    $("#email").val("");
    $("#numero_orden").val("");
    $("#codigo_sap").val("").trigger("change");
    $("#transportista").val("").trigger("change");;
    //$("#fecha").val("");
    //$("#hora").val("")
    $("#cajas").val("");
    $("#nota").val("")
    $("#oficinas").val("")
    $("#numero_link").val("")
}
const desbloquearCampos=(sw)=>{
    $("#formulario input,select").attr("disabled",sw)
}

const validarOrden =async (numero,id)=>{

    try{

        const data={
            link:'../models/SolIngresoMercancia.php',
            op:'validarOrden',
            numero
        }   
        resp=await enviarPeticion(data);
        console.log({
            resp
        })
        if(!resp.existe){
            Swal.fire("Ups","Esta orden de compra no existe, por favor valide","warning");
            
            return;
        }

        limpiarCampos();
        desbloquearCampos(false);
        $("#"+id).val(numero);
 
    }catch(e){
        console.error(e)
        dissminSwal();
    }

}

const enviarEmail =async (numero)=>{
    resp =await enviarPeticion({
        link:'../models/SolIngresoMercancia.php',
        op:'email',
        numero
    });
}

const actualizarEmail=async (email)=>{
    resp =await enviarPeticion({
        link:'../models/SolIngresoMercancia.php',
        op:'update_email',
        email
    });
   if(!resp.ok){
    Swal.fire("Ups","No se puedo actualziar el correo, puedes intentarlo en la proxima ");
   }
}

const enviarSolicitud=async (data)=>{

    const resp =await enviarPeticion(data);

    if(resp.ok){
        Swal.fire("Ok","Solicitud enviada","success");
        numero=resp.data.id;
            /*
        if($("#guardaremail").is(":checked")){
            actualizarEmail($("#email").val());
        }*/

        if($("#email").val()!=''){
            enviarEmail(numero);
        }
       
        limpiarCampos();
    }
    console.log(resp)
}

const validarSolicitud =async (numero)=>{
    try{

        const data={
            link:'../models/SolIngresoMercancia.php',
            op:'validarSolicitud',
            numero
        }   
        resp=await enviarPeticion(data);
            console.log({
                validarSolicitud:resp
            })
        if(resp.existe){
            Swal.fire("Ups","Este numero de orden de compra ya se encuntra en proceso.","warning");
            return;
        }
    }catch(e){
        console.error(e)
    }

}

const infoIng=async (numero)=>{

try{

    if(isNaN(parseInt(numero))){
        $("#datos_ing").html('');
        return;
    }
    resp =await enviarPeticion({
        link:'../models/SolIngresoMercancia.php',
        op:'info_ing',
        numero
    });
    console.log({
        resp
    })
    if(resp.length>0){
        tabla =`<table class="table table-sm table-striped">
                  <thead>
                    <tr>
                        <th>Doc de ingreso</th>
                        <th>Unidades sol</th>
                        <th>Unidades ingresadas</th>
                        <th>Fecha de ingreso</th>
                    </tr>
                  </thead>
                    `;

        resp.forEach(item=>{
            tabla+=`
            <tr>
                <td>${item.DOC_INGRESO}</td>
                <td>${item.UND_SOLICITADAS}</td>
                <td>${item.UND_INGRESADAS}</td>
                <td>${item.FECHA}</td>
            </tr>`
        })
        tabla+=`</table>`
        $("#datos_ingresos").html(tabla);

    }
}catch(e){
    console.error(e)
}

}

const estadoSolicitud=async (numero)=>{


    try{
        if( isNaN(parseInt(numero)) || numero==0 ){
            Swal.fire("Ups","Numero de solicitud no valido","error");
            return;
        }
        showLoadingSwalAlert2(`<h4>Cargando información</h4>`,false);
        resp =await enviarPeticion({
            link :'../models/SolIngresoMercancia.php',
            op   :'estadoSolicitud',
            numero
        });
        

        if(resp.length==0){
            Swal.fire("Ups","No se encontro el numero de solicitud o numero de orden","warning")
            $("#result").html('');
            $("#datos_ingresos").html('');
            dissminSwal()
            return
        }

        if(resp.length>0){
            
            if(resp.length>1){
                html=`             
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-1"></i>
                  Este numero de orden tiene mas de un solicitd!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <hr>`
            }else{
                html=`                
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-1"></i>
                  Estado actual de la solicitud!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>`
            }
            numero_ord=''

             resp.forEach((item,idx)=>{

                numero_ord =item.numero_orden
                if(resp.length>1){
                    html+=`<hr> <div class="alert-danger p-2">Solicitud # ${item.id}</div>`
                }
                html+=`
                   <div class="row row-estado">
                    <div class="col">
                        <label>ESTADO</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                                <i class="fa-regular fa-star"></i>
                            </span>
                            <input type="text" value="${item.estado}" class="form-control"  readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                        <label>Fecha programada</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                                <i class="fa-regular fa-calendar-check"></i>
                            </span>
                            <input type="text" value="${item.fecha} a las ${item.hora}" class="form-control"  readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Numero de orden </label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                            <i class="fa-solid fa-fingerprint"></i>
                            </span>
                            <input type="text" value="${item.numero_orden}" class="form-control"  readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Oficina </label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                            <i class="fa-regular fa-building"></i>
                            </span>
                            <input type="text" value="${item.oficina_des}" class="form-control"  readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Transportista </label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                            <i class="fa-solid fa-truck-front"></i>
                            </span>
                            <input type="text" value="${item.transportador}" class="form-control"  readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Cajas </label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            </span>
                            <input type="text" value="${item.cajas}" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Nota </label>
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                                <i class="fa-solid fa-boxes-stacked"></i>
                            </span>
                            <textarea class="form-control alert-warning"  readonly>${item.nota}</textarea>
                          </div>
                        </div>
                    </div>
                `
             });

             $("#result").html(html);
             await infoIng(numero_ord);
             dissminSwal();
             $("#estado_sol").modal("show");
            return ;
        }
    }catch(e){
       
    }

}

const listarTransportadores =async ()=>{
    try{
        const  data={
            link :'../models/SolIngresoMercancia.php',
            op:'list_transportador'
        }

        const resp =await enviarPeticion(data);
        
        p='<option value="">Seleccionar</option>'
        resp.forEach(tr=>{
            p+=`<option value="${tr.id}">${tr.transportador}</option>`
        })
        
        $("#transportista").html(p).select2();  
    }catch(e){
        console.error(e)
    }

}

$(async function(){

    Swal.fire({
        title				: ' <i class="fa-solid fa-cog fa-spin"></i>',
        html				: 'cargando datos necesarios',
        allowOutsideClick	: false,
        allowEscapeKey	: false,
        showConfirmButton	: false,
        onOpen: () => {
          //Swal.showLoading();
        }
    });
    await oficinas();
    await laboratorios();
    await listarTransportadores();
    const formBasico    = document.getElementById('formulario');
    const enviar  = document.getElementById('enviar');

    enviar.addEventListener('click',async function(event){
        
        event.preventDefault();

      if (!formBasico.checkValidity()) {
          // Si hay campos inválidos, evitar que el formulario se envíe y mostrar los mensajes de validación
          event.preventDefault();
          event.stopPropagation();
          // Agregar la clase "was-validated" para mostrar los mensajes de validación en campos inválidos
          formBasico.classList.add("was-validated");
          return ;
      }
      let data=$("#formulario").serializeArray();

      let dataRequest = formatearArrayRequest(data) || {};
      dataRequest.link= url_api+'solicituding/create';
      dataRequest.estado ='P'
      dataRequest.oficina_des = $("#oficinas option:selected").text();

      console.log({dataRequest})
      enviarSolicitud(dataRequest);
      
    });


    $("#filtro_numero").focusout(async function(){
        numero =$.trim($(this).val());
       
        const data={
            link:'../models/SolIngresoMercancia.php',
            op:'validarOrden',
            numero
        }   
        resp=await enviarPeticion(data);

        if(!resp.existe){
            Swal.fire("Ups","Esta orden de compra no existe, por favor valide","warning");
            return;
        }

        if(numero.length>0){
            estadoSolicitud(numero);
        }
    })

    
    $("#numero_orden").focusout(async function(){
        let  numero =$.trim($(this).val());
        //
        
         if(numero.length>0){ 
           // validarSolicitud(numero); 
            const data={
                link:'../../calidad/models/SolIngresoMercancia.php',
                op:'validarSolicitud',
                numero
            }   
            resp=await enviarPeticion(data);
            console.log({
                resp
            })
            if(resp.registros>0){
                Swal.fire("Ups","Ya existe una solicitud en proceso con este numero de orden ","warning");
                return;
            }
            validarOrden(numero,$(this).attr("id"));
         }
     })



    dissminSwal();
    if($("#numero_link").val()!=''){
        $("#home-tab").trigger("click")
        estadoSolicitud($("#numero_link").val());
       
     }
})
