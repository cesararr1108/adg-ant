
const oficinas=OficinasVentasAll();
$("#oficina").html(oficinas);
function renderHtml(id,html){
	$("#"+id).html(html);
}

async function getBudgetWebChannel(){//getBudgetWebChannel
	
	return new Promise((resolve,reject)=>{

	  $.ajax({     
		    url		: 	"../models/PresupuestoCw.php",/* url o donde esta el php que va a ejecutar la consulta sql */
			type	: 	"POST",/* tipo de dato enviado , como se envia */
			data 	: 	({  op:"presupuesto" ,ano:$("#anio").val(),oficina:$("#oficina").val() }),
			dataType: 	"json",/*tipo de dato de respuesta*/
			async	:	true,
			success	: function(data)/*respuesta */
			{ 
				resolve(data);
			}
		}).fail(function(error){
		 	reject(error);
	  });	

	})
	
}


function capturaKeyup(e){
	console.log(e)
}


/* 
    valida si las columnas son validas 
	@tr : la fila 
	return : true / false
*/
function validarFila(tr){
	
	let 	valido = true;
	const   nCol=tr.length;
	
	if(!excluir){
	   
		tr= tr.find("td:gt(0)");
		
		tr.each(function(index){
			
			if( index<nCol ){
				
				presupuesto=parseInt($.trim($(this).find("input").val()));
		
				if(isNaN(presupuesto)){
				   valido=false; 
					$(this).find("input").addClass("table-danger");
				}			   
			}

		})
		
	}else{
		 valido=false; 
	}
	
	setTimeout(function(){
		$(".datos tr").find("td").find("input").removeClass("table-danger");
	},2000)
	return valido;
}

async function save(data){
	
	return new Promise((resolve,reject)=>{
	
	  $.ajax({     
		    url		: 	"../models/PresupuestoCw.php",/* url o donde esta el php que va a ejecutar la consulta sql */
			type	: 	"POST",/* tipo de dato enviado , como se envia */
			data 	: 	(data),
			dataType: 	"json",/*tipo de dato de respuesta*/
			async	:	true,
			success	: function(data)/*respuesta */
			{ 
				resolve(data);
			}
		}).fail(function(error){
		 	reject(error);
	    });	
		
	});
}

async function getOficinas(){
	
	return new Promise((resolve,reject)=>{
	
	  $.ajax({     
		    url		: 	"../models/PresupuestoCw.php",/* url o donde esta el php que va a ejecutar la consulta sql */
			type	: 	"POST",/* tipo de dato enviado , como se envia */
			data 	: 	({op:'oficinas'}),
			dataType: 	"json",/*tipo de dato de respuesta*/
			async	:	true,
			success	: function(data)/*respuesta */
			{ 
				resolve(data);
			}
		}).fail(function(error){
		 	reject(error);
	    });	
		
	});
}



async function renderPresupuesto(){
 
	const  meses= ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
	
	let tabla=`<table class="table table-sm table-striped table-bordered datos" >
							<thead>
								<tr class="excluir" >
									<th>Oficina</th>
									<th>Enero</th>
									<th>Febrero</th>
									<th>Marzo</th>
									<th>Abril</th>
									<th>Mayo</th>
									<th>Junio</th>
									<th>Julio</th>
									<th>Agosto</th>
									<th>Septiembre</th>
									<th>Octubre</th>
									<th>Noviembre</th>
									<th>Diciembre</th>
								<tr>
							</thead>
						  <tbody>
						`;	
	getOficinas()
	.then(resp=>{

		tabla+=`<tr class="excluir">
					<td colspan="15" class="alert bg-info text-white "><i class="fa-solid fa-people-group m-2"></i> CLIENTES</td>
				</tr>`
		
		resp.forEach(item=>{
			
			color_ofcina='';
			
			switch(item.oficina_ventas){
				case "1100":
					color_ofcina='warning';
				break;
				case "1200":
					color_ofcina='danger';
				break;
				case "2100":
					color_ofcina='info';
				break;
				case "2200":
					color_ofcina='success';
				break;
				case "2300":
					color_ofcina='primary';
				break;
				case "2400":
					color_ofcina='dark';
				break;
		    }
			
			tabla+=`<tr>
						<td class="alert-${color_ofcina}"><b>${item.descripcion}</b></td>
						<td id="C_enero_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /> </td>
						<td id="C_febrero_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /></td>
						<td id="C_marzo_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /></td>
						<td id="C_abril_${item.oficina_ventas}"><input type="number" class="field_input"  disabled value="0" /></td>
						<td id="C_mayo_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /></td>
						<td id="C_junio_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /></td>
						<td id="C_julio_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /></td>
						<td id="C_agosto_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /></td>
						<td id="C_septiembre_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="C_octubre_${item.oficina_ventas}"><input type="number" class="field_input" disabled value="0" /></td>
						<td id="C_noviembre_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="C_diciembre_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td style="display:none" id="C_tipo_${item.oficina_ventas}">C</td>
						<td style="display:none" id="C_oficina_${item.oficina_ventas}">${item.oficina_ventas}</td>
					</tr>`
		})
		tabla+=`<tr class="excluir">
					<td colspan="15" class="alert bg-info text-white "> <i class="fa-solid fa-headphones-simple m-2"></i> TRANSFERENCISTAS</td>
				</tr>`
		resp.forEach(item=>{
			
			
			color_ofcina='';
			
			switch(item.oficina_ventas){
				case "1100":
					color_ofcina='warning';
				break;
				case "1200":
					color_ofcina='danger';
				break;
				case "2100":
					color_ofcina='info';
				break;
				case "2200":
					color_ofcina='success';
				break;
				case "2300":
					color_ofcina='primary';
				break;
				case "2400":
					color_ofcina='dark';
				break;
		    }
			
			tabla+=`<tr>
						<td class="alert-${color_ofcina}"><b>${item.descripcion}</b></td>
						<td id="T_enero_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_febrero_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_marzo_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_abril_${item.oficina_ventas}"><input type="number" class="field_input" value="0"disabled /></td>
						<td id="T_mayo_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_junio_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_julio_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_agosto_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_septiembre_${item.oficina_ventas}"><input type="number" class="field_input" value="0" disabled /></td>
						<td id="T_octubre_${item.oficina_ventas}"><input type="text" class="field_input" value="0"  disabled/></td>
						<td id="T_noviembre_${item.oficina_ventas}"><input type="text" class="field_input" value="0" disabled /></td>
						<td id="T_diciembre_${item.oficina_ventas}"><input type="text" class="field_input" value="0" disabled /></td>
						<td style="display:none" id="T_tipo_${item.oficina_ventas}">T</td>
						<td style="display:none" id="T_oficina_${item.oficina_ventas}">${item.oficina_ventas}</td>
					</tr>`
		})
		
		tabla+=`</tbody>
			</table>`
		
		$("#result").html(tabla);
		
		getBudgetWebChannel()
		.then(resp=>{
				
			resp.forEach(item=>{

				id_enero=item.tipo+"_enero_"+item.oficina;
				id_febrero=item.tipo+"_febrero_"+item.oficina;
				id_marzo=item.tipo+"_marzo_"+item.oficina;
				id_abril=item.tipo+"_abril_"+item.oficina;
				id_mayo=item.tipo+"_mayo_"+item.oficina;
				id_junio=item.tipo+"_junio_"+item.oficina;
				id_julio=item.tipo+"_julio_"+item.oficina;
				id_agosto=item.tipo+"_agosto_"+item.oficina;
				id_septiembre=item.tipo+"_septiembre_"+item.oficina;
				id_octubre=item.tipo+"_octubre_"+item.oficina;
				id_noviembre=item.tipo+"_noviembre_"+item.oficina;
				id_diciembre=item.tipo+"_diciembre_"+item.oficina;
				
				$("#"+id_enero).find("input").val((item.enero));
				$("#"+id_febrero).find("input").val((item.febrero));
				$("#"+id_marzo).find("input").val(item.marzo);
				$("#"+id_abril).find("input").val(item.abril);
				$("#"+id_mayo).find("input").val(item.mayo);
				$("#"+id_junio).find("input").val(item.junio);
				$("#"+id_julio).find("input").val(item.julio);
				$("#"+id_agosto).find("input").val(item.agosto);
				$("#"+id_septiembre).find("input").val(item.septiembre);
				$("#"+id_octubre).find("input").val(item.octubre);
				$("#"+id_noviembre).find("input").val(item.noviembre);
				$("#"+id_diciembre).find("input").val(item.diciembre);
					
			})
			
		}).catch(err=>console.log(err));
		
	})
	.catch(error=>{
		console.error(error);
	});
}

function disabledEnableBtn(){
	
	if( $("#guardar").is(":disabled") ){
	   		$("#guardar")
			.attr("disabled",false)
			.html('<i class="fa-solid fa-save m-1"></i> Guardar')
			.removeClass("btn-warning")
			.addClass("btn-success")		

	 }else{
 		$("#guardar")
			.attr("disabled",true)
			.html('<i class="fa-solid fa-pencil m-1"></i> Editar')
			.removeClass("btn-success")
			.addClass("btn-warning")
		 
	 }
	
}

function enabledDisabledTable(estado){
	
	$(".datos tbody tr:gt(0)").each(function(index){
		$(this).find("td").find("input").prop("disabled",estado);
	});
}

$(function(){

	$("#editar").click(function(){
	
		 const clasei=$(this).find("i").hasClass("fa-lock");//true o false

		 if(!clasei){//
			 $(this).find("i").removeClass("fa-unlock");
			 $(this).find("i").addClass("fa-lock");
			  enabledDisabledTable(true)
		 }else{//
			 $(this).find("i").removeClass("fa-lock");
			 $(this).find("i").addClass("fa-unlock");
			  enabledDisabledTable(false)
		 }

		 disabledEnableBtn();

	})
	
	$("#guardar").click(function(){
		
		cont_err=0;
		
		$(".datos tbody tr").each(function(index){
			
			tr=$(this);
			excluir= tr.hasClass("excluir");
			
			if(!excluir){
				
				valido=validarFila(tr);

				if(valido){

				  data={
					  'enero'		:tr.find("td").eq(1).find("input").val(),
					  'febrero'		:tr.find("td").eq(2).find("input").val(),
					  'marzo'		:tr.find("td").eq(3).find("input").val(),
					  'abril'		:tr.find("td").eq(4).find("input").val(),
					  'mayo'		:tr.find("td").eq(5).find("input").val(),
					  'junio'		:tr.find("td").eq(6).find("input").val(),
					  'julio'		:tr.find("td").eq(7).find("input").val(),
					  'agosto'		:tr.find("td").eq(8).find("input").val(),
					  'septiembre'	:tr.find("td").eq(9).find("input").val(),
					  'octubre'		:tr.find("td").eq(10).find("input").val(),
					  'noviembre'	:tr.find("td").eq(11).find("input").val(),
					  'diciembre'	:tr.find("td").eq(12).find("input").val(),
					  'tipo'		:tr.find("td").eq(13).html(),
					  'oficina'		:tr.find("td").eq(14).html()
				  }
			
				  request ={
					  'op'	:'save',
					  'data':JSON.stringify(data),
					  'anio':$("#anio").val()
				  }	

				  save(request)
				  .then(resp=>{
					 console.log(resp);
					 if(!resp.ok){
						//tr.find("td").find("input").addClass("table-success")
						  tr.find("td").find("input").addClass("table-danger")
						  cont_err++;
					 }
					  
				  })
				.catch(error=>{
					  console.log(error); cont_err++;
				  });			   
			  }else{
				  cont_err++;
			  }
		   }
   
		});
		
		if(cont_err>0){
		  Swal.fire("Error","Se produjeron errores en la operación","error"); 
		}else{
			 Swal.fire("Ok","Se guardaron correctamente los datos!","success"); 
			 $("#editar").find("i").removeClass("fa-unlock");
			 $("#editar").find("i").addClass("fa-lock");
			 enabledDisabledTable(true)
			 disabledEnableBtn();
		}
		
	})
	
	$("#consultar").click(function(){
		
		$("#result").html(`<div class="alert alert-info">Cargando...</div>`);
		getBudgetWebChannel()
		.then(resp=>{
			
			if(resp.length>0){

				tabla=`<table class="table table-sm table-striped table-bordered datos" >
							<thead>
								<tr >
									<th>Oficina</th>
									<th>Enero</th>
									<th>Febrero</th>
									<th>Marzo</th>
									<th>Abril</th>
									<th>Mayo</th>
									<th>Junio</th>
									<th>Julio</th>
									<th>Agosto</th>
									<th>Septiembre</th>
									<th>Octubre</th>
									<th>Noviembre</th>
									<th>Diciembre</th>
								<tr>
							</thead>
						  <tbody>
						`;
				tipo_des='';
				resp.forEach((item,index)=>{
					
					if(tipo_des!=item.tipo){
						
					 if(item.tipo=='C'){
						tipo='Cliente' 
					  }	else{
						  tipo='Transferencista'
					  }
					   	
					   tabla+=`<tr class="excluir">
								<td colspan="14" class="alert bg-info text-white">${tipo}</td>
							   </tr>`
						tipo_des=item.tipo;
					}
				 
				  ;
					
				  tabla+=`<tr>
							<td> ${item.oficina_ventas} </td>
							<td><input type="number" class="field_input" value="${item.enero}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.febrero}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.marzo}"  readonly /></td>
							<td><input type="number" class="field_input" value="${item.abril}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.mayo}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.junio}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.julio}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.agosto}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.septiembre}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.octubre}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.noviembre}" readonly /></td>
							<td><input type="number" class="field_input" value="${item.diciembre}" readonly /></td>
							<td style="none">${item.tipo}</td>
							<td style="none">${item.oficina}</td>
						 </tr>`;			

				});

			   tabla+=`</tbody>
					</table>`;

				$("#result").html(tabla);

				$(".field_input").focus(function(){
					$(this).select();
				});
	

			}else{
				$("#result").html(`<div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation p-1"></i>Sin resultados</div>`);
			}
		})
		.catch(e=>{
			console.error(e);
			$("#result").html(`<div class="alert alert-danger">${e.responseText}</div>`);
		})
	});
	
	

	
	getListYear()
	.then(resp=>{
		
		p='';
		resp.forEach(item=>{
			
			if(item.actual){
			   p+=`<option selected value="${item.anio}">${item.anio}</option>`;
			}else{
				p+=`<option value="${item.anio}">${item.anio}</option>`;
			}
			
		})
		
		renderHtml('anio',p);
	
		renderPresupuesto();
	})
	.catch(e=>{ console.error(e);
		renderHtml('anio','<option>'+e.responseText+'</option>');
	});
	
	$("#anio").change(function(){
		
		if($(this).val()!=$("#anio_actual").val()){
		   $(".datos tr td").find("input").attr("disabled","true"); 
		}
	})
	
});