
const oficinasVentas =()=>{

}
const zonasVentas =async (oficina )=>{  

    try {
        const resp = await enviarPeticion({
            link : '../models/ZonasLideresComerciales.php',
            op:'listar-zonas',
            oficina
        })

        let  p='<option value="">Seleccionar</option>';

        if(resp.length>0){
            resp.forEach(item=>{
                p+=`<option value="${item.zona_ventas}">${item.zona_ventas}- ${item.zona_descripcion}</option>`
            })
            $("#zonas-ventas").html(p).select2();
        }
    } catch (error) {
        console.error({
            error
        })        
    }
} 
const lideresComerciales =async (oficina)=>{
    try {
        const resp = await enviarPeticion({
             link :'../models/ZonasLideresComerciales.php',
             op:'listar-lideres',
             oficina
        });
        console.log({resp})
        let p =  `<option value="">Todos</optin>`;

        if(resp.length >0 ){
            resp.forEach(element => {
                p+=`<option value="${element.identificacion}">${element.nombres} (${element.rol})</option>`
            });
        }
        $("#lideres-comerciales").html(p);

    } catch (error) {
        console.error({error})
    }
}

const listarZonasLideres =async (oficina)=>{

    try {
        
        const resp = await enviarPeticion({
            link: '../models/ZonasLideresComerciales.php',
            op:'zonas-lideres',
            oficina
        }) ;

        if(resp.length==0){
            $("#result").html(`
                <div class="alert alert-danger">Sin resultados!</div>    
            `);
            return;
        }

        let tab = `<table class="table table-sm">
                     <thead>
                        <tr>
                            <th>Zona de ventas</th>
                            <th>Descripción</th>
                            <th>Lider</th>
                        </tr>
                     </thead>
                     <tbody>`
           resp.forEach(item=>{
                tab+=`<tr>
                        <td>${item.zonas_ventas}</td>
                        <td>${item.zona_descripcion}</td>
                        <td>${item.lider}</td>
                </tr>`
           });
           tab+=`</tbody>
           </table>`
           $("#result").html(tab);

    } catch (error) {
        console.error(error)
    }
}

$( function(){

   const oficinas =  OficinasVentasAll();
   $("#Oficinas").html(`<option value="">Seleccione</option>`);
   $("#Oficinas,#Oficinas_search").html(oficinas);
   zonasVentas($("#Oficinas").val());
   lideresComerciales($("#Oficinas").val());
   $("#Oficinas").on('change',function(){
      const oficina = $(this).val();
      lideresComerciales(oficina);
      zonasVentas($("#Oficinas").val());
   })


   $("#consultar").on('click',async function(){
        const oficina = $("#Oficinas").val()
        const usuario = $("#lideres-comerciales").val()
        const zonas_ventas = $("#zonas-ventas").val()

        const data = {
            oficina ,
            usuario,
            zonas_ventas,
            op:'guardar',
            link:'../models/ZonasLideresComerciales.php'
        }

        try {
            
            const resp = await enviarPeticion(data);
            console.log({resp})
            if(!resp.ok){
                Swal.fire("","Error al registrar las zonas","error")
                return;
            }

            Swal.fire("Ok","Registros guardados correctamente","success")
            $("#Oficinas").prop("selectedIndex", 0);
            zonasVentas($("#Oficinas").val());
            lideresComerciales($("#Oficinas").val());
            return;
        } catch (error) {   
            console.error({error})
        }
        


   })

   $("#listar").on('click',function(){
      listarZonasLideres($("#Oficinas_search").val())
   })
});