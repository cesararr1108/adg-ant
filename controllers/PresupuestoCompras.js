const listarAnios=async (id,id2)=>{
	
	const anios=await getListYear();
	if(anios.length==0 ){return ; }
	   
	let options=''; 
	
	anios.forEach(anio=>{
	
	  selected='';
	  if(anio.actual){
		  selected='selected'
	  }
	  options+=`<option ${selected} value="${anio.anio}">${anio.anio}</option>` 
	}) 
	$("#"+id).html(options);
	$("#"+id2).html(options);
	   
}
const listarMeses=async (id,id2)=>{
	
	const meses=await getListMonth();
	
	if(meses.length==0 ){return ; }

	let options=''; 
	
	meses.forEach(mes=>{
		
	  selected='';
	  if(mes.actual){
		  selected='selected'
	  }
	  options+=`<option ${selected} value="${mes.index}">${mes.mes}</option>` 
	})  ;
	$("#"+id).html(options);
	$("#"+id2).html(options);
}

const obtenerPromedios=async (centro)=>{


	data={
		centro,
		link:'../models/PresupuestoCompras.php',
		op:'promedios'
	}
	const respuesta = await enviarPeticion(data);


	$(`.prom_rot_${centro}`).val(formatNum(respuesta[0].valor,'$')).prop("disabled",false);
}

const setTemp=(valor)=>{
	$("#tmp").val(valor);	
}

const validarTmp=(valorComparar)=>{
	return valorComparar!=$.trim($("#tmp").val())
}

const actualizar=async (ob,id,campo)=>{
	
	try{
		
	   if(id>0){
		   
		 valor=$.trim($(ob).val());

		  op      =valor.length>0 ?  'editar':'delete'; 
		  sw_editar=$.trim($("#tmp").val())!=valor;
		   
		   if(sw_editar){
			   
				 data={
					link:'../models/PresupuestoCompras.php',
					op,
					valor,
					campo,
					id
				 }
				 $(ob).prop("disabled",true)
				 const respuesta=await enviarPeticion(data);
				 $(ob).prop("disabled",false)				  
		  }

		}		
	}catch(e){console.log(e);
		$(ob).val($("#tmp").val());
		$(ob).prop("disabled",false);
	}

}


const generarFilasCentros = async (centro) => {
  try {
    const data = {
      centro,
      link: '../models/PresupuestoCompras.php',
      op: 'consultar',
      mes: $("#meses").val(),
      anio: $("#anios").val(),
    };

    $("#tabla-presupuesto").html(`<div class="alert alert-info">Cargando ...</div>`);
    const respuesta = await enviarPeticion(data);

    let tabla = `<table class="table table-sm">
      <thead>
      <tr>
        <th valign="top">Centro</th>
        <th>Oficina</th>
        <th>Presupuesto</th>
        <th>Inventario actual</th>
        <th class="text-left">Promedio de rotación últimos 3 meses</th>
        <th>Nota</th>
      </tr>
      </thead>
      <tbody>`;

    for (const item of respuesta) {
      let sw = false;

      if (centro != '0') {
        if (item.centro == centro) {
          sw = true;
        }
      } else {
        sw = true;
      }

      if (item.centro != '0' && sw) {
        
        const resultado = await enviarPeticion({
												  op     : 'inventario',
												  link   : '../models/PresupuestoCompras.php',
												  centro : item.centro
												});
        const CostoInv = resultado[0].COSTOTOTAL;

        tabla += `<tr>
					  <td>${item.centro}</td>
					  <td>${item.oficina}-${item.descripcion}</td>
					  <td><input type="text" class="form-control" onfocus="setTemp(this.value)" onblur="actualizar(this,${item.id},1)" value="${formatNum(item.presupuesto, '$')}" /></td>
					  <td align="center"><input type="text" disabled class="form-control" value="${formatNumberES(CostoInv)}" /> </td>
					  <td><input type="text" class="form-control" value="${formatNumberES(item.valor)}"  /></td>
					  <td><textarea class="form-control alert-warning" onfocus="setTemp(this.value)"  rows="2" onblur="actualizar(this,${item.id},2)" >${item.notas}</textarea></td>
				  </tr>`;
      }
    }

    tabla += `</tbody></table>`;

    $("#tabla-presupuesto").html(tabla);

    $("input[type='text']").on('focus', function () {
      $(this).val(unformatNum($(this).val())).select();
    });

    $("input[type='text']").on('blur', function () {
      $(this).val(formatNum($(this).val(), '$'));
    });
  } catch (e) {
    console.error(e);
    $("#tabla-presupuesto").html(`<div class="alert alert-danger">Ha ocurrido un error</div>`);
  }
}


const guardar = async (data,fila)=>{

	const resultado=await enviarPeticion(data);

	if(resultado){
		Swal.fire('Excelente','Registros actualizados correctamente','success');
	}else{
		Swal.fire('Oops','Error al actualizar los datos, verifique e intente nuevamente','error');
	}

}
const limpiar=()=>{
	
}

const buscarPresupuestos =async (data)=>{
	
	try{
		showLoadingSwalAlert2('Cargando presupuesto',false)
		const resultados =await enviarPeticion(data);
		dissminSwal();
		if(resultados==0){ $("#result").html(`<div class="alert alert-danger"><i class="glyphicon glyphicon-alert m-1"></i> Sin resultados!</div>`) }

		$("#n_reg").html(resultados.length)

		let table=`<table class="table table-sm">
				<thead>
					<tr>
					   <th>Centro</th>
					   <th>Presupuesto</th>
					   <th>Prom rot.</th>
					   <th>Venta real costo</th>
					   <th>Inv inicial</th>
					   <th>Compras mes</th>
					   <th>Inv Final</th>
					   <th>%cumplimiento</th>
					</tr>
				</thead>
			  `

		resultados.forEach(item=>{

			table+=`<tr>
						<td>${item.centro}</td>
						<td>${formatNumberES(item.presupuesto)}</td>
						<td>${formatNumberES(item.rotacion)}</td>
						<td>${formatNumberES(item.ventas)}</td>
						<td>${formatNumberES(item.inv_inicial)}</td>
						<td>${formatNumberES(item.compras)}</td>
						<td>${formatNumberES(item.inv_final)}</td>
						<td>${item.cumplimiento}</td>
					</tr>`
		});

		table+=`</table>`;

		$("#result").html(table);		
	}catch(e){
		console.error(e)
		dissminSwal();
	}

}




$(function(){
	
	try{
		
		if($("#rol").val()==5 || $("#rol").val()==1 ){
			
		    mostrarTodas=false;
			if($("#oficina").val()=='2200' || $("#rol").val()==1){
			  mostrarTodas = true;
			}
		    obtenerCentrosSuministradores(mostrarTodas,'centros',$("#oficina").val());
			obtenerCentrosSuministradores(mostrarTodas,'s_centros',$("#oficina").val());  
		}
		
		listarAnios('anios','s_anios');
		listarMeses('meses','s_meses');
		$("#iniciar").click(function(){
			generarFilasCentros($("#centros").val());
		})
		
	}catch(e){
		console.error(e)
	}

   $("#guardar").click(function(){
	   
   	   let oficina   = $.trim($("#oficina").val());
	   let mes       = $("#meses").val();
	   let anio      = $("#anios").val();
	   let arraySend = new Array();
	   
	   
	   $("#tabla-presupuesto table tr:gt(0)").each(function(index){
		   let fila        = $(this);
		   let centro      = $.trim(fila.find("td").eq(0).html());
		   let presupuesto = $.trim( unformatNum(fila.find("td").eq(2).find("input").val()) );
		   let inv_ini     = $.trim( unformatNum(fila.find("td").eq(3).find("input").val()) );
		   let rotacion    = $.trim( unformatNum(fila.find("td").eq(3).find("input").val()) );
		   let cadena      = $.trim(fila.find("td").eq(1).html()).split("-");
		   let notas       = $.trim( fila.find("td").eq(5).find("textarea").val());
		   
		   arraySend.push({
			   centro,
			   presupuesto,
			   oficina:cadena[0],
			   notas,
			   inv_ini,
			   rotacion
		   });
	   });

	   
	   try{
		   guardar({
					op    : 'guardar',
					link  : '../models/PresupuestoCompras.php' ,
					items : arraySend,
					mes,
					anio
		    });		   
	   }catch(e){
		   console.error(e)
	   }

   });
	
   $("#buscar").click(function(){

	   buscarPresupuestos({
						   link   : '../models/PresupuestoCompras.php' , 
						   op     : 'seguimiento',
						   mes    : $("#s_meses").val(),
						   anio   : $("#s_anios").val(),
						   centro : $("#s_centros").val()
	  });
   })	
	
	
})