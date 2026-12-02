var ArrCli		 =new Array();
var RechazadosArr=new Array();

function ExportarListado(tipo){
	$.ajax({
		type      : "POST",
		encoding  : "UTF-8",
		url       : "../models/Convocatoria.php",
		dataType  : "json",
		async     : false,
		beforeSend: function(){
		},
		data: {
			op     : 'EXPORT_LIST',
			evento : $("#slctEvento").val(),
			rol    : $("#Rol").val(),
			id     : $("#id_usu").val()			
		},
		success: function(data){
				var cabecera = {
						fecha_creacion : 'Fecha_creacion',
						codigo_sap     : 'Codigo_sap',
						estado         : 'Estado',      
						cartera        : 'Cartera',
						observacion    : 'Observacion',    
						anulado        : 'Anulado',
 						viajero        : 'Viajero',
						aprobado       : 'Aprobado',
						medio          : 'Medio',   
						nota           : 'Nota',
						aprobado       : 'Aprobado',   
						ciudad         : 'Ciudad',
						telefono       : 'Telefono',
						npersonas      : 'Npersonas',
						cedula         : 'Cedula',
						genero         : 'Genero',
						nom_cli_per    : 'Nom_cli_per',
						fecha_n        : 'Fecha_n',
						fecha_s        : 'Fecha_s',
						fecha_r        : 'Fecha_r',
						usuario        : 'Usuario',
						cliente        : 'Cliente',
						vendedor       : 'Vendedor',
						televendedor   : 'Televendedor',
						hab            : 'Hab',
						tour           : 'Tour',
						presupuesto    : 'Presupuesto',
						email          : 'Email',
						oficina        : 'Oficina',
					    zona           : 'zona',
						obs            : 'obs'
				  };
				 var items  = data;
				 var hoy    = new Date();
				 var fecha  = hoy.getDay()+'-'+(hoy.getMonth()+1)+'-'+hoy.getFullYear()+'-'+
							  hoy.getHours()+'_'+ hoy.getMinutes()+'_'+hoy.getSeconds(); 
				 if(tipo == 1){
				   var nombre = 'convocatoria_clientes_'+fecha;
				   exportCSVFile(cabecera, items, nombre);
				 }else{
				   exportExcel(items);
				 }
		}
	}).always(function(data){
	  console.log(data);
	});

}


function convertToCSV(objArray) {
	 const array = typeof objArray != "object" ? JSON.parse(objArray) : objArray;
	 let str = "";
	
	for (let i = 0; i < array.length; i++) {
	  let line = "";
	  for (let index in array[i]) {
	   if (line != "") line += ",";
	   line += array[i][index];
	  }
	  str += line + "\r\n";
	 }
	return str;
}

function exportCSVFile(headers, items, fileName) {
 if (headers) {
  items.unshift(headers);
 }
const jsonObject = JSON.stringify(items);
const csv = convertToCSV(jsonObject);
const exportName = fileName + ".csv" || "export.csv";
const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
 if (navigator.msSaveBlob) {
  navigator.msSaveBlob(blob, exportName);
 } else {
  const link = document.createElement("a");
  if (link.download !== undefined) {
   const url = URL.createObjectURL(blob);
   link.setAttribute("href", url);
   link.setAttribute("download", exportName);
   link.style.visibility = "hidden";
   document.body.appendChild(link);
   link.click();
   document.body.removeChild(link);
  }
 }
}

function exportExcel(filas){

  var table  = '<table class="form" witdh="100%" id="tdDetalleHidden">'+
                 '<thead>'+
				   '<tr>'+
				     '<th>Fecha_creacion</th>'+//1
					 '<th>Codigo_sap</th>'+    //2
					 '<th>Estado</th>'+        //3
					 '<th>Cartera</th>'+       //4
					 '<th>Observacion</th>'+   //5
					 '<th>Anulado</th>'+       //6
					 '<th>Viajero</th>'+       //7
					 '<th>Aprobado</th>'+      //8
					 '<th>Ciudad</th>'+        //9
					 '<th>Telefono</th>'+      //10
					 '<th>Npersonas</th>'+     //11
					 '<th>Cedula</th>'+        //12
					 '<th>Genero</th>'+        //13
					 '<th>Nom_cli_per</th>'+   //14
					 '<th>Fecha_n</th>'+       //15
					 '<th>Fecha_s</th>'+       //16
					 '<th>Fecha_r</th>'+       //17
					 '<th>Usuario</th>'+       //18
					 '<th>Cliente</th>'+       //19
					 '<th>Vendedor</th>'+      //20
					 '<th>Televendedor</th>'+  //21
					 '<th>Hab</th>'+           //22
					 '<th>Tour</th>'+          //23
					 '<th>Presupuesto</th>'+   //24
					 '<th>Email</th>'+         //25
					 '<th>Oficina</th>'+       //26
					 '<th>zona</th>'+          //27
					 '<th>Obs</th>'+           //28
				   '</tr>'+
				 '</thead>'+
				 '<tbody>';
  for(var i=0; i<=filas.length-1; i++){
	  d = filas[i];
	  table += '<tr>'+
					 '<td>'+d.fecha_creacion+'</td>'+
					 '<td>'+d.codigo_sap+'</td>'+
					 '<td>'+d.estado+'</td>'+
					 '<td>'+d.cartera+'</td>'+
					 '<td>'+d.observacion+'</td>'+
					 '<td>'+d.anulado+'</td>'+
					 '<td>'+d.viajero+'</td>'+
					 '<td>'+d.aprobado+'</td>'+
					 //'<td>'+d.medio+'</td>'+
					 //'<td>'+d.nota+'</td>'+
					 '<td>'+d.ciudad+'</td>'+
					 '<td>'+d.telefono+'</td>'+
					 '<td>'+d.npersonas+'</td>'+
					 '<td>'+d.cedula+'</td>'+
					 '<td>'+d.genero+'</td>'+
					 '<td>'+d.nom_cli_per+'</td>'+
					 '<td>'+d.fecha_n+'</td>'+
					 '<td>'+d.fecha_s+'</td>'+
					 '<td>'+d.fecha_r+'</td>'+
					 '<td>'+d.usuario+'</td>'+
					 '<td>'+d.cliente+'</td>'+
					 '<td>'+d.vendedor+'</td>'+
					 '<td>'+d.televendedor+'</td>'+
					 '<td>'+d.hab+'</td>'+
					 '<td>'+d.tour+'</td>'+
					 '<td>'+d.presupuesto+'</td>'+
					 '<td>'+d.email+'</td>'+
					 '<td>'+d.oficina+'</td>'+
					 '<td>'+d.zona+'</td>'+
					 '<td>'+d.obs+'</td>'+
				'</tr>'; 
  }
  table+='</tbody></table>';
  $("#table_hidden_excel").html(table);
  fnExcelReport('tdDetalleHidden');
  $("#table_hidden_excel").html('');
}

function GuardarZona(){ 
  $("#tdImportConvenio tr:gt(0)").each(function(index, element) {
     codigo_zona = $.trim($(this).find('td').eq(0).html());
	 cuota = $.trim(unformatNum($(this).find('td').eq(2).html()));
	 if(codigo_zona != '' && codigo_zona != 0){
		 $.ajax({     
			  url      : "../models/Convocatoria.php",
			  global   : false,
			  type     : "POST",
			  error: function(){
			  },
			  beforeSend: function(){
			  },		
			  data     : ({
					op     : "I_zona_cuota",
					id_conv : $("#slctEvento").val(),
					cod_zona    : codigo_zona,
					cuota   : cuota
			  }),
			  dataType : "html",
			  async    : false,
			  success  : function(data){	
 				console.log(data);
			  }
		}).always(function(data){
			console.log(data);
		});
	}
  });
}

function Listar_cumplimiento_cuotas()
{
     $.ajax({
		type: "POST",
		url: "../models/Convocatoria.php",
		async:true,
		dataType: "json",
		beforeSend: function(){},
		data: {
		   op:'Listar_cumplimiento_cuotas',
		   cod_conv:$("#slctEvento").val()		
		},
		success: function(data){ console.log(data)
			var control=0;
			var cuota=0;
			var conf=0;
			var pend=0;
			var codigo="";
			var sede="";
		   if(data!='' && data !=null){
			   if($("#Organizacion").val()==1000){sede='MONTERIA';} else {sede='MEDELLIN';}
				var tabla ='<table class="table">'+
							'<thead>'+
					         '<tr>'+
							  '<th colspan="6">'+sede+'</th>'+ 
							'</tr>'+ 
							 '<tr>'+
							  '<th>COD ZONA</th>'+
							  '<th>ZONA</th>'+
							  '<th>CUOTA</th>'+
							  '<th>CONFIRMADOS</th>'+
							  '<th>PENDIENTES</th>'+
							  '<th>CUMPLIMIENTO</th>'+
							 '</tr>'+
							'</thead>'+
							'<tbody>';
				for(var i=0; i<=data.length-1; i++){
					console.log(data)
				    codigo=data[i].CODIGO;
 					if( String(codigo).substr(0, 2)==11 || String(codigo).substr(0, 2)==21)
						{
					    cuota+=data[i].CUOTA;
					    conf+=data[i].CONVOCADO;
					    pend+=data[i].PENDIENTES;
						tabla+='<tr>'+
							  '<td>'+data[i].CODIGO+'</td>'+
							  '<td>'+data[i].ZONA+'</td>'+
							  '<td>'+data[i].CUOTA+'</td>'+
							  '<td>'+data[i].CONVOCADO+'</td>'+
							  '<td>'+data[i].PENDIENTES+'</td>'+
							  '<td>'+data[i].CUMPLIMIENTO+'</td>'+
							'</tr>';	
						}
					if(String(codigo).substr(0, 2)==12)
						{
						if(control!=12){
						cuotadet=String((((conf/cuota)*100))).substr(0, 4);
						tabla+='<tr>'+
							  '<th colspan="2">TOTALES</th>'+ 
							  '<th>'+cuota+'</th>'+ 
							  '<th>'+conf+'</th>'+ 
							  '<th>'+pend+'</th>'+ 
							  '<th>'+cuotadet+'%</th>'+ 
							'</tr>';
						tabla+='<tr>'+
							  '<th colspan="6">CARTAGENA</th>'+ 
							'</tr>'+ 
							 '<tr>'+
							  '<th>COD ZONA</th>'+
							  '<th>ZONA</th>'+
							  '<th>CUOTA</th>'+
							  '<th>CONFIRMADOS</th>'+
							  '<th>PENDIENTES</th>'+
							  '<th>CUMPLIMIENTO</th>'+
							 '</tr>';
							control=12;	
							cuota=0;
							conf=0;
							pend=0;
						}
							
					    cuota+=data[i].CUOTA;
					    conf+=data[i].CONVOCADO;
					    pend+=data[i].PENDIENTES;
						tabla+='<tr>'+
							  '<td>'+data[i].CODIGO+'</td>'+
							  '<td>'+data[i].ZONA+'</td>'+
							  '<td>'+data[i].CUOTA+'</td>'+
							  '<td>'+data[i].CONVOCADO+'</td>'+
							  '<td>'+data[i].PENDIENTES+'</td>'+
							  '<td>'+data[i].CUMPLIMIENTO+'</td>'+
							'</tr>';	
						} 
					if(String(codigo).substr(0, 2)==22)
						{
						if(control!=22){
							cuotadet2 =String(((conf/cuota)*100)).substr(0, 4);
						tabla+='<tr>'+
							  '<th colspan="2">TOTALES</th>'+ 
							  '<th>'+cuota+'</th>'+ 
							  '<th>'+conf+'</th>'+ 
							  '<th>'+pend+'</th>'+ 
							  '<th>'+cuotadet2+'%</th>'+ 
							'</tr>';
						tabla+='<tr>'+
							  '<th colspan="6">BOGOTA</th>'+ 
							'</tr>'+ 
							 '<tr>'+
							  '<th>COD ZONA</th>'+
							  '<th>ZONA</th>'+
							  '<th>CUOTA</th>'+
							  '<th>CONFIRMADOS</th>'+
							  '<th>PENDIENTES</th>'+
							  '<th>CUMPLIMIENTO</th>'+
							 '</tr>';
							control=22;	
							cuota=0;
							conf=0;
							pend=0;
						}
							
					    cuota+=data[i].CUOTA;
					    conf+=data[i].CONVOCADO;
					    pend+=data[i].PENDIENTES;
						tabla+='<tr>'+
							  '<td>'+data[i].CODIGO+'</td>'+
							  '<td>'+data[i].ZONA+'</td>'+
							  '<td>'+data[i].CUOTA+'</td>'+
							  '<td>'+data[i].CONVOCADO+'</td>'+
							  '<td>'+data[i].PENDIENTES+'</td>'+
							  '<td>'+data[i].CUMPLIMIENTO+'</td>'+
							'</tr>';	
						} 
					
				}
				cuotadet3=String((((conf/cuota)*100))).substr(0, 4);
			   tabla+='<tr>'+
							  '<th colspan="2">TOTALES</th>'+ 
							  '<th>'+cuota+'</td>'+ 
							  '<th>'+conf+'</th>'+ 
							  '<th>'+pend+'</th>'+ 
							  '<th>'+cuotadet3+'%</th>'+ 
							'</tr>';
				tabla+='</tbody></table>';
				$("#ResultCumplimiento").html('');
				$("#ResultCumplimiento").html(tabla);
			}else{
			    $("#ResultCumplimiento").html("<h3>No existen datos almacenados en esta tabla aun</h3>");
			}
		}
	}).fail(function(error){
		 console.error(error)
	 });
}

function Listar_zonas_cuota()
{
     $.ajax({
		type: "POST",
		url: "../models/Convocatoria.php",
		async:true,
		dataType: "json",
		beforeSend: function(){},
		data: {
		   op: 'Listar_zonas_cuota',
		   cod_conv: $("#slctEvento").val()		
		},
		success: function(data){
			console.log(data)
		   if(data!='' && data !=null){
				var tabla ='<table class="table">'+
							'<thead>'+
							 '<tr>'+
							  '<th>COD ZONA</th>'+
							  '<th>ZONA</th>'+
							  '<th>CUOTA</th>'+
							 '</tr>'+
							'</thead>'+
							'<tbody>';
				for(var i=0; i<=data.length-1; i++){
					console.log(data)
					tabla+='<tr>'+
							  '<td>'+data[i].CODIGO+'</td>'+
							  '<td>'+data[i].ZONA+'</td>'+
							  '<td>'+data[i].CUOTA+'</td>'+
							'</tr>';
				}
				tabla+='</tbody></table>';
$("#ResultImportConvenios").html(tabla);

			}else{
			    $("#ResultImportConvenios").html("<h3>No existen datos almacenados en esta tabla aun</h3>");
			}
		}
	}).fail(function(error){
		 console.error(error)
	 });
}


function CargarEvento(ob){
 var id      = $(ob).find("td").eq(0).html();
 var nombre  = $(ob).find("td").eq(1).html();
 var inicio  = $(ob).find("td").eq(2).html();
 var fin     = $(ob).find("td").eq(3).html();
 var oficina = $(ob).find("td").eq(4).html();
 var estado  = $(ob).find("td").eq(5).html();
 $("#txtEventoId").val(id);
 $("#txtEventoNombre").val(nombre);
 $("#txtEventoFhIni").val(inicio);
 $("#txtEventoFhFin").val(fin);
 $("#txtEventoOficina").val(oficina);
 $("#txtEstadoEvento").val(estado);
 $("#ModalListarEventos").modal('hide');
}
function ConsultarEvento(opc){
 var estado = '';
 if(opc == 'L'){
   estado = $.trim($("#FiltroEstadoEvento").val());
 }else{
   estado = 'A';
 }


 $.ajax({
	type    : "POST",
	url     : "../models/Convocatoria.php",
	dataType: "json",
	async   : true,
	beforeSend:function(){
		console.log("entrando ... ")
		$("select,input,button").attr("disabled",true)
	},
	data: {
		op     : "S_EVENTO",
		org    : $.trim($("#Organizacion").val()),
		estado : estado
	},
	success: function(data){
			console.log(data)
		$("select,input,button").attr("disabled",false)
	if(data.length>0){
		
	  if(opc == 'L'){
		  
		let  tb=`<table class="form" width="100%">
					<thead>
					<tr>
					<th>ID</th>
					<th>NOMBRE</th>
					<th>INICIO</th>
					<th>FIN</th>
					<th>OFICINA</th>
					<th>ESTADO</th>
					</tr>
					</thead>
				<tbody>` 
				
				data.forEach(item=>{
					
					tb+=`<tr onclick="CargarEvento(this)">
							<td>${item.id}</td>
							<td>${item.nombre}</td>
							<td>${item.fecha_inicio}</td>
							<td>${item.fecha_fin}</td>
							<td>${item.oficina}</td>
							<td>${item.estado}</td>
					</tr>`
					
				});
				tb+='</tbody></table>';
				$("#ResultEventos").html(tb);	
		  		Listar_cumplimiento_cuotas();
		  		Listar_zonas_cuota();
		  
		     }else{
					 var option = '';
				 	 
				     data.forEach(item=>{
						 option+='<option value="'+item.id+'">'+item.id+'-'+item.nombre+'</option>'  
					 })
				     $("#slctEvento").html(option);
			}
	  }
	}
	}).fail(function(data){
	   console.error(data);
	 $("select,input,button").attr("disabled",false)
	});
}


function CambioPresupuesto(){
   $.ajax({
	   type    : "POST",
	   encoding: "UTF-8",
	   url     : "../models/Convocatoria.php",
	   dataType: "html",
	   async   : false,
	   data: {
				op    		 : "CambioPresupuesto",
				id     		 : $.trim($("#id_cliente_select").val()),
				presupuesto  : $.trim($("#tb_presupuesto").val()) 
	   },
	   success: function(data){	
		   ConsultarConfirmados();
	     if(data>0){
	       swal('Excelente','Se actualizo el presupuesto','success');
		 }else{
	       swal('Oops','Error al actualizar','error');
		 }
		 LimpiarEvento();
	   }
  }).always(function(data){
    console.log(data);
  });
 }


function GuardarEvento(){
  if($.trim($("#txtEventoNombre").val())!=''){
  $.ajax({
	   type    : "POST",
	   encoding: "UTF-8",
	   url     : "../models/Convocatoria.php",
	   dataType: "html",
	   async   : false,
	   data: {
				op     : "I_EVENTO",
				id     : $.trim($("#txtEventoId").val()),
				org    : $.trim($("#Organizacion").val()),
				oficina: $.trim($("#txtEventoOficina").val()),						
				nombre : $.trim($("#txtEventoNombre").val()),
				inicio : $.trim($("#txtEventoFhIni").val()),
				fin    : $.trim($("#txtEventoFhFin").val()),
				estado : $.trim($("#txtEstadoEvento").val()),
	   },
	   success: function(data){	
	     if(data>0){
	       swal('Excelente','Evento actualizado correctamente','success');
		 }else{
	       swal('Oops','Error al insertar o actualizar el evento','error');
		 }
		 LimpiarEvento();
	   }
  }).always(function(data){
    console.log(data);
  });
  }else{ swal('Oops','El evento debe tener un nombre.','error');}
}

//-------EVENTOS COMERCIALES GESTION INICIO
function LimpiarEvento(){
	$("#txtEventoNombre").val('');
	$("#txtEventoId").val(0);
	$('#txtEventoFhFin,#txtEventoFhIni').datepicker('setDate', new Date());
	$("#txtEventoNombre").focus();
}
function ListarEvento(){
	ConsultarEvento('L');
	$("#ModalListarEventos").modal('show');
}
function Confirmar_cliente(){
 
  $.ajax({
	   type    : "POST",
	   url     : "../models/Convocatoria.php",
	   dataType: "html",
	   async   : false,
	   data: {
				op     : "Confirmar_cliente",
				id     : $.trim($("#id_cliente_select").val()) 
	   },
	   success: function(data){	
	     if(data>0){
	       swal('Excelente','Cliente actualizado correctamente','success');
		 }else{
	       swal('Oops','Error al insertar o actualizar el cliente','error');
		 }
		   //LimpiarEvento();
		   ConsultarConfirmados();
		   Listar_cumplimiento_cuotas();
	   }
  }).always(function(data){
    console.log(data);
  });
  
}


function Ciudades(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Solicitudes.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'B_CIUDADES',
		   dpto:$("#Dpto").val()
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				var slct='';
				if(i==0){slct = 'selected';}
				option +='<option value="'+data[i].CIUDAD+'" '+slct+'>'+data[i].DESCRIPCION+'</option>';
			}
			$("#Ciudad").html(option);
		}
 });
}


function datepicker(ob){
	
    $(ob).datepicker({ dateFormat: 'mm/dd/yy',
					   changeYear: true, 
					   yearRange: '1900:2019'});
	//$(".tab_datos_viajeros tr:gt(0)").find("td").eq(5).hide();
}
function Departamentos(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Solicitudes.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'B_DEPARTAMENTOS'
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].DEPARTAMENTO+'">'+data[i].DESCRIPCION+'</option>';
			}
			$("#Dpto").html(option);
			Ciudades();
		}
 });
}


function DetalleCliente(id,ob){
 
  //console.log($(ob).parent().parent().parent().parent().html())
  var obj         = $(ob).parent().parent().parent().parent().parent().parent();
  var fecha       = obj.find("td").eq(0).html();
  var ciudad      = obj.find("td").eq(4).html();
  var personas    = obj.find("td").eq(5).html();
  var viaja       = obj.find("td").eq(6).html();
  var nota        = obj.find("td").eq(7).html();
  var medio       = obj.find("td").eq(8).html();
  var habitacion  = obj.find("td").eq(9).html();
  var tour        = obj.find("td").eq(10).html();
  var presupuesto = obj.find("td").eq(11).html();
  var email       = obj.find("td").eq(12).html();
  
  $("#id_cliente_select").val(id);
  $("#tb_fecha").html(fecha);
  $("#tb_ciudad").html(ciudad);
  $("#tb_personas").html(personas);
  $("#tb_viaja").html(viaja);
  $("#tb_nota").html(nota);
  $("#tb_medio").html(medio);
  $("#tb_habitacion").html(habitacion);
  $("#tb_tour").html(tour);
  $("#tb_presupuesto").val(presupuesto);
  $("#tb_email").html(email);
  $.ajax({
	   type    : "POST",
	   encoding: "UTF-8",
	   url     : "../models/Convocatoria.php",
	   dataType: "json",
	   async   : false,
	   data: {
				op   : "LVIAJEROS",
				id   : id
			},
	    success: function(data){
		  console.log(data);
		  if(data.length>0){
			  var tabla = '<table class="form"  width="100%">'+
							 '<thead>'+
							     '<tr>'+
								   '<th colspan="6">DATOS DE VIAJEROS</th>'+
								 '</tr>'+
								 '<tr>'+
								   '<th>ID</th>'+
								   '<th>NOMBRES</th>'+
								   '<th>CEDULA</th>'+
								   '<th>NACIMIENTO</th>'+
								   '<th>SALIDA</th>'+
								   '<th>REGRESO</th>'+
								  '</tr>'+

							 '</thead>'+
							 '<tbody>';
			  for(var i=0;i<data.length;i++){
				 d=data[i];
				 tabla += '<tr>'+
					        '<td>'+d.id+'</td>'+
					        '<td>'+d.nombre+'</td>'+
					        '<td>'+d.cedula+'</td>'+
					        '<td>'+d.fecha_n+'</td>'+
					        '<td>'+d.fecha_s+'</td>'+
					        '<td>'+d.fecha_r+'</td>'+
						   '</tr>';
			  
			  }	
			  tabla+='</tbody></table>';
			  $("#ResultViajeros").html(tabla);		 
		  }else{
		    $("#ResultViajeros").html("");		 
		  }
	    }
  }).always(function(data){
    console.log(data);
  });
	$("#ModalListarDatos").modal('show');				  
  
}


//
function ConsultarConfirmados(){
	   RechazadosArr=[];
	   var id     = $("#id_usu").val();
	   var rol    = $("#Rol").val();
	   var evento = $("#slctEvento").val();
		$.ajax({
				   type    : "POST",
				   encoding: "UTF-8",
				   url     : "../models/Convocatoria.php",
				   dataType: "json",
				   async   : false,

				   data: {
							op     : "LDATA",
							id     : id,
							rol    : rol,
							evento : evento
						},
				  success: function(data){
					  console.log(data);
					  if(data.length>0){
						  tb='<table class="form form_sm" cellpadding="2" cellspacing="0" width="100%">'+
								         '<thead>'+
											 '<tr>'+
											   '<th>SAP</th>'+
							  				   '<th>OFICINA</th>'+
											   '<th>CLIENTE</th>'+
											   '<th>CIUDAD</th>'+
											   '<th>#PERSONAS</th>'+
											   '<th>VIAJA</th>'+
											   '<th>NOTA</th>'+
											   '<th>MEDIO</th>'+
											   '<th> </th>'+
											   '<th> </th>'+
											   '<th>PRESUPUESTO</th>'+
											   '<th>EMAIL</th>'+
											   '<th>VENDEDOR</th>'+
											   '<th>ESTADO</th>'+
											   '<th>GENERO</th>'+
											   '<th>CEDULA</th>'+
											   '<th>OPCIONES</th>'+
										    '</tr>'+
										   '</thead>';
										  cont_apro=0;
										  cont_rech=0;
										  cont_conv=0;
										 for(var i=0;i<data.length;i++){
											 d=data[i];
											 if(d.viajero == 1){
												 viaja="si";
											 }else{
												 viaja="no"; 
											 }
											 if(d.medio=='t'){
												 medio='Tierra';
											 }else{
											     medio='Aire';
												 if(d.nota>0){
													  medio='Tierra/Aire';
													}
											 }
											 medio=medio.toUpperCase();
											 var estado = '';
											 switch ($.trim(d.estado)){
												 case "co": estado='CONFIRMADO';    break;
												 case "sc": estado='NO CONFIRMADO'; break;
												 case "ca": estado='EN CARTERA';    break;
											 }
											 class_apro='';
											 
											  if(d.aprobado=="n"  && d.estado=='co'){
												 class_apro='alert-danger';  
												 det_r={
																	'cod':d.codigo_sap,
																	'nom':d.cliente,
																	'obs':d.observacion
																}
												RechazadosArr.push(det_r);
											  }
											  if(d.aprobado == "s"  && d.estado == 'co'){
												  class_apro='alert-success'; 
											  }
											 if(d.fecha_n=='1900-01-01'){d.fecha_n=''}
											 if(d.fecha_s=='1900-01-01'){d.fecha_s=''}
											 if(d.fecha_r=='1900-01-01'){d.fecha_r=''}
											 hb='';
											 switch($.trim(d.hab)){
												 case "s":  hb="Sencilla"; break;
												 case "d1": hb="Doble/1";  break;					 						
												 case "d2": hb="Doble/2";  break;
												 case "t":  hb="Triple";   break;
											 }
										     hb=hb.toUpperCase();
											 
											 if(d.tour=='s'){
												  tour='si';
												}else{
												   tour='no';
												}
								 tb+='<tr class="'+class_apro+'">'+
									  /*0*/  '<td style="display:none;" class="'+class_apro+'">'+d.fecha_creacion+'</td>'+
									  /*1*/  '<td class="'+class_apro+'">'+d.codigo_sap+'</td>'+
									  /*2*/  '<td class="'+class_apro+'">'+d.oficina+'</td>'+
									  /*3*/  '<td class="'+class_apro+'">'+d.cliente.toUpperCase()+'</td>'+
									  /*4*/  '<td>'+d.ciudad.toUpperCase()+'</td>'+
									  /*5*/  '<td>'+d.npersonas+'</td>'+
									  /*6*/  '<td>'+viaja.toUpperCase()+'</td>'+
									  /*7*/  '<td>'+formatNum(d.nota,'$')+'</td>'+
									  /*8*/  '<td>'+medio+'</td>'+
									  /*9*/  '<td>'+hb+'</td>'+
									  /*10*/ '<td>'+tour.toUpperCase()+'</td>'+
									  /*11*/ '<td>'+formatNum(d.presupuesto,'$')+'</td>'+
									  /*12*/ '<td>'+d.email.toUpperCase()+'</td>'+
									  /*13*/ '<td class="'+class_apro+'">'+d.vendedor+'</td>'+
									  /*14*/ '<td class="'+class_apro+'">'+estado+'</td>'+										  
									  /*15*/ '<td>'+d.genero+'</td>'+
									  /*16*/ '<td>'+d.cedula+'</td>'+
								 
									  /*17 '<td>'+formatNum(d.presupuesto,'$')+'</td>'+*/
									  /*18*/ '<td class="'+class_apro+'">'+			
											   '<div class="btn-group" role="group" aria-label="...">'+															
												 '<div class="btn-group" role="group">'+
													'<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="false">'+
													  'Opciones <span class="caret"></span>'+
													'</button>'+
													'<ul class="dropdown-menu">'+
													  '<li><a onclick="DetalleCliente('+d.id_data_pri+',this)">Detalle</a></li>';
													  if($("#Rol").val() == 3 || $("#Rol").val() == 1){
													   tb+='<li><a onclick="AprobarRechazar('+d.id_data_pri+',1,\''+d.aprobado+'\',\''+d.estado+'\')">Aprobar</a></li>'+
													       '<li><a onclick="AprobarRechazar('+d.id_data_pri+',2,\''+d.aprobado+'\',\''+d.estado+'\')">Rechazar</a></li>';
													  }
													  tb+='<li><a onclick="EliminarDataPri('+d.id_data_pri+',this)">Eliminar</a></li>'+
													'</ul>'+
												  '</div>'+
											    '</div>'+
											  '</td>'+
										    '</tr>';
											cont_conv=cont_conv+1;
											if(d.aprobado=="s"){cont_apro=cont_apro+1;}
											if(d.aprobado=="n"){cont_rech=cont_rech+1;}	
										 }//for
										 $("#span_apro").text(cont_apro);
										 $("#span_recha").text(cont_rech);
										 $("#span_conv").text(cont_conv);
										 tb+='</table>';
									$("#listaAgregados").html(tb);
					  }else{
						  $("#span_apro").text(0);
						  $("#span_recha").text(0);
						  $("#span_conv").text(0);
						  $("#listaAgregados").html('<div class="alert alert-danger" role="alert">'+
													  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
													  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS'+ 
													 '</div>');
					  }
					  
				  }
			 }).fail(function(data){
				  console.log(data); 
			 });
}


function  BuscarListConfirmados(valor){

  
  if(valor.length>0){
	  valor=valor.toUpperCase();
	  $(".form_sm tr:gt(0)").each(function(index, element) {
         tr =$(this);
		 cod=$.trim(tr.find("td").eq(1).html());  
		 ofi=$.trim(tr.find("td").eq(2).html());  
		 nom=$.trim(tr.find("td").eq(3).html()).toUpperCase();
		 ven=$.trim(tr.find("td").eq(13).html()).toUpperCase();
		 

		 if(ofi.indexOf(valor)!=-1 || cod.indexOf(valor)!=-1 || nom.indexOf(valor)!=-1 || ven.indexOf(valor)!=-1 ){
			tr.show(); 
		 }else{
			 tr.hide(); 
		 }
      });
  }else{
	  $(".form_sm tr:gt(0)").show();
  }
}


function VerRechazados(){
	
	if(RechazadosArr.length>0){
		
		ht='<table class="form" width="100%">'+
		     '<thead>'+
			    '<tr>'+
				   '<th>Codigo sap</th>'+
				   '<th>Cliente</th>'+
				   '<th>Nota</th>'+
				'</tr>'+
			 '<thead>';
			 
		for(var j=0;j<RechazadosArr.length;j++){
			r=RechazadosArr[j];
			ht+='<tr>'+
			      '<td>'+r.cod+'</td>'+
				  '<td>'+r.nom+'</td>'+
				  '<td>'+r.obs+'</td>'+
				'</tr>';
		}//for
		
		$("#div_list_rechazados").html(ht);
	}else{
	     $("#div_list_rechazados").html("<h3>Sin resultados</h3>");
	}
}


function AprobarRechazar(id,opc,aprobado,estado){
 var rol = $("#Rol").val();
 //alert(id+','+opc+','+aprobado+','+estado);
 if(rol == 17 || rol == 1){
	 if(estado == 'co'){
	    nota='';
	    if(opc == 2){
		    var motivo = prompt("Por favor indique el motivo de rechazo", "");
			  if (motivo != null) {
				nota=motivo;
			  }
		}
  	    $.ajax({
		   type    : "POST",
		   encoding: "UTF-8",
		   url     : "../models/Convocatoria.php",
		   dataType: "json",
		   async   : false,

		   data: {
					op   : "GAR",
					id   : id,
					opc  :opc,
					nota:nota
				},
		  success: function(data){
			  if(data>0){
				  ConsultarConfirmados();
			  }else{
				   swal("Oops", "No se pudo eliminar el registro!", "error"); 
			  }
		  }
	    });
	 }else{
		swal('Oops','Solo se pueden tratar clientes confirmados','error');
	 }
 }else{
   swal('Oops','Solo cartera puede autorizar o rechazar','error');
 }

	
}



function EliminarDataPri(id,ob){
	if(id>0){
		 $.ajax({
				   type    : "POST",
				   encoding: "UTF-8",
				   url     : "../models/Convocatoria.php",
				   dataType: "json",
				   async   : false,

				   data: {
							op   : "DDPRI",
							id   : id
						},
				  success: function(data){ alert('Eliminado: '+data);
					  if(data > 0){
						 ConsultarConfirmados();
						 swal('Correcto.','Eliminado','success');
					  }
				  }
		 });
	}else{
		
	}
}



function EliminarDataPerson(id,ob){
	
if(id>0){
		 $.ajax({
				   type    : "POST",
				   encoding: "UTF-8",
				   url     : "../models/Convocatoria.php",
				   dataType: "json",
				   async   : false,

				   data: {
							op   : "DVP",
							id   : id
						},
				  success: function(data){
					  
					  if(data>0){
						  $(ob).parent().parent().remove();
						  swal("Ok", "Eliminado correctamente!", "success"); 
						  //$("#Npersonas").val($(".tab_datos_viajeros tr").length-1);  
						  	if(parseInt($(".tab_datos_viajeros tr").length-1)==0){
								  $("#ListViajeros").html("");
								  $("#medio").val("t");
								  $("#Nota").attr("diabled",false);
		 					      $("#Nota").val(0);
							}
					  }
				  }
		 });	
}else{
	$(ob).parent().parent().remove();
	//$("#Npersonas").val($(".tab_datos_viajeros tr").length-1);
	if(parseInt($(".tab_datos_viajeros tr").length-1)==0){
		  $("#ListViajeros").html("");
		  $("#medio").val("t");
		  $("#Nota").attr("diabled",false);
		  $("#Nota").val(0);
	}
}

}


 //
 function Guardar(){
	 
	if($("#cod_sap").val()!=""){
		
		$("#cont_error").hide();
		$("#datos_errores").html("");
		
		var id_data_pri	= $("#id_pri").val();
		var npersonas	= $("#Npersonas").val();
		var telefono 	= $("#OtherPhone").val();
		var viajero  	= $("#viajero").val();		
		var ciudad      = $("#Ciudad").val();
		var dpto        = $("#Dpto").val();
		var medio       = $("#medio").val();
		var Nota        = $("#Nota").val();
		var cod_sap     = $("#cod_sap").val();
		var genero      = $("#genero").val();
		var cedula      = $("#cedula").val();
		var id_usu      = $("#id_usu").val();
		var estado      = $("#estado").val();
		var hab         = $("#SlcHabitacion").val();
		var Tour        = $("#SlcTour").val();
		var presu       = $("#Presupuesto").val();
		var email       = $("#Email").val();
		var idEvento    = $("#slctEvento").val();
		var obs         = $.trim($("#txt_notas").val());
		if(viajero=='s'){viajero=1;}else{viajero=0;}
	
		datos_viajeros=new Array();
		var sw   =true;
		$(".tab_datos_viajeros tr:gt(0)").each(function(index, element) {           
			x	        = $(this);
			ced	        = $.trim(x.find("td").eq(0).find("input").val());
			nom	        = $.trim(x.find("td").eq(1).find("input").val());
			fc_n        = $.trim(x.find("td").eq(2).find("input").val());
			fc_s        = $.trim(x.find("td").eq(3).find("input").val());
			fc_r        = $.trim(x.find("td").eq(4).find("input").val());
			id_data_per = $.trim(x.find("td").eq(6).html());
			
			//alert(ced+'  '+nom+'   '+fc_n+'   '+fc_s+'    '+fc_r);
			if(ced!="" && nom!="" && fc_n!="" && fc_s!="" && fc_r!=""){
			   det={
				   'ced':ced,
				   'nom':nom,
				   'fc_n':fc_n,
				   'fc_s':fc_s,
				   'fc_r':fc_r,
				   'id_data_per':id_data_per
				}
			   datos_viajeros.push(det);
			}else{
			       x.find("td").addClass("alert-danger");
				   x.find("td").eq(5).show();
				   sw=false;	
			}
        });
		
		console.log({datos_viajeros});
		
		//
		if(sw){
			
			 $.ajax({
				   type    : "POST",
				   encoding: "UTF-8",
				   url     : "../models/Convocatoria.php",
				   dataType: "json",
				   async   : false,
				   beforeSend: function(){
				   },
				   data: {
							op             : "I",
							id_data_pri    : id_data_pri,
							npersonas	   : npersonas,
							telefono 	   : telefono,
							viajero  	   : viajero,
							ciudad   	   : ciudad,
							dpto    	   : dpto,
							medio    	   : medio,
							Nota     	   : Nota,
							cod_sap        : cod_sap,
							genero         : genero,
							cedula         : cedula,
							id_usu         : id_usu,
							estado         : estado,
					   		hab			   : hab,
					   		Tour		   : Tour,
					   		presu  		   : presu,
					   	    email  		   : email,
							idEvento       : idEvento,
							datos_viajeros : datos_viajeros,
							obs            : obs
						},
				  success: function(data){
					  console.log(data);
					  if(data.length>0){
						  
						  if(data[0].id>0){
							  //imserto datos encabezados
							  msj=data[0].msj;
							  err='';
							  for(var i=0;i<msj.length;i++){
								  if(msj[i].error!=""){
									  err+='<span>Error al insertar <b>'+msj[i].ok+'</b></span>';
								  }
							  }
							  
							  if(err==''){
								 $("#datos_success").show();
								 $("#datos_errores").hide();
								 $("#datos_success").html("Datos guardados correctamente");  
								 LimpiarDatos();
							  }else{
								  $("#datos_errores").html(err);
								  $("#datos_errores").show();
								  $("#datos_success").hide();
								  // $("input,select").attr("disabled",false); 
							  }
						  }else{
							  //
							  alert("Error al insertar los datos principales");
							  console.log(data);  
						  }
					  }
				  }
				  
			 }).fail(function(data){ 
				 console.error(data);
			 });			
		}else{
		       alert("Faltan campos por digitar");	
		}	
	}
	 Listar_cumplimiento_cuotas();
 }
 

function EliminarViajeros(id){
	
	 $.ajax({
				   type    : "POST",
				   encoding: "UTF-8",
				   url     : "../models/Convocatoria.php",
				   dataType: "html",
				   async   : false,

				   data: {
							op   : "DV",
							id   : id
						},
				  success: function(data){
				
					  if(data>0){
						    
						  	$("#ListViajeros").html("");
							if($("#viajero").val()=='s'){
							  $("#Nota").attr("disabled",false);
							  $("#Nota").val(0);
							}
					  }
				  }
	 });

}

//
function LimpiarDatos(){
	
	$("#id_pri").val("0");
	//$("input,select").attr("disabled",false);
	$("#cod_sap").val("0");
	$("#Cliente").val("");
	$("#SpanDatosCli").text("");
	$("#Npersonas").val("0");
	$("#OtherPhone").val("");
	$("#viajero").val("n");
    Departamentos();
	$("#medio").val("t");
	$("#ListViajeros").html("");
	$("#Nota").val(0);
	$("#SlcHabitacion").val("s");
	$("#estado").val("sc");
	$("#SlcTour").val("s");
	$("#Email").val("");
	$("#Presupuesto").val("0");
	$(".load_cli").attr("disabled",true);
	$(".dsl").attr("disabled",true);
	$(".viajeaire").hide();
	$("#txt_notas").val('');
	setTimeout(function(){
			 $("#datos_success").hide();
			 $("#datos_errores").hide();
			 $("#datos_success").text("");
			 $("#datos_errores").text("");
		},2000)
	RechazadosArr=[];
}


function validarSiNumero(numero){
	x=0;
	if (/^([0-9])*$/.test(numero)){
	   x=1;
	}
	return x;
 }
 
 
 function FiltrarCli(expr,ArrayCli,op){
	expresion = new RegExp(expr, "i");	//
	switch (parseInt(op)){
		//por codigo
		case 1:	
		  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.codigo_sap));		  //
		  if(filtro.length==0){
			  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.nit));
		  }
		  if(filtro.length==0){
			  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.telefonos));
		  }
		break;
		//por descripcion 
		case 2:
		  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.nombres));
		  if(filtro.length==0){
			filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.razon_comercial));   
		  }
		break;
	}	
	return filtro;
}


function LoadImg(texto){
	 html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
}
//funcion que desbloquea la pantalla
function UnlockScreen(cadena){
 		  $(".centrado-porcentual").html(' <center><img src="../resources/icons/llorar.png"   /></center><br><center><h3 style="width:90%; padding-left:0; margin-left:0">AL PARECER HA OCURRIDO UN ERROR AL CARGAR LOS '+cadena+', POR FAVOR VUELVE A INTENTARLO</h3>  </center><br>'); 
		  $(".form-control").attr("disabled",false);
		setInterval(DesbloquearPantalla,3000);	
}


 function LoadArrayCli(){

     $.ajax({
		   type    : "POST",
		   url     : "../models/Convocatoria.php",
		   dataType: "json",
		   async   : true,
		   beforeSend: function(){
			  LoadImg('CARGANDO CLIENTE...');  
		   },
		   data: {
					op   : "B_CLIENTE",
					org  : $("#Organizacion").val(),
					sw   : 'a'
				},
		  success: function(data){
			console.log({data})
					if(data.length>0){
						
					  for(var i=0;i<data.length;i++){
						 d=data[i];
						 det={
								 'value'                :d.nombres+'|'+d.razon_comercial ,
								 'nombres'		        :d.nombres,
								 'razon_comercial'      :d.razon_comercial , 
								 'codigo_sap' 		    :$.trim(d.codigo_sap),
								 'nit'            		:$.trim(d.nit),
								 'email'      		    :d.email,
								 'telefonos'            :d.telefonos,
								 'cupo_credito'         :d.cupo_credito,
								 'direccion'    		:d.direccion,
								 'ciudad'     		    :d.ciudad,
								 'bodega'               :d.bodega,
								 'bodega_desc'          :d.bodega_desc,
								 'lista'                :d.lista,
								 'condicion_pago'     	:d.condicion_pago,
								 'vendedor'     		:d.vendedor,
								 'televendedor'         :d.televendedor,
								 'institucional'        :d.institucional,
								 'controlados'          :d.controlados,
								 'dias_pago'            :d.dias_pago ,
								 'descuento_financiero' :d.descuento_financiero ,
							     'oficina'              :d.oficina 
						 }//det
						 ArrCli.push(det);
					  }//for   for(var i=0;i<data.length;i++){
						
			
		}//				
		
	}
  }).done(function() {
	UnloadImg();
  }).fail(function(data){
	  console.error(data);	
	  UnlockScreen('TERCEROS'); 
  });
}

//peticiones http

const enviarPeticiones =(data)=>{
	
	return new Promise((resolve,reject)=>{
	
      $.ajax({
		   type    : "POST",
		   url     : "../models/Convocatoria.php",
		   dataType: "json",
		   async   : true,
		   data:data,
		  success: function(data){
			  resolve(data);
		  }
	 }).fail(function(error){
		  reject(error)
	  });
		
	})
}



$(document).ready(function(){
	
	LimpiarDatos();
	LoadArrayCli();
	obtenerOficinasVentas('N','txtEventoOficina',$("#Organizacion").val());
	Departamentos();
	Ciudades();
	  
	
	if($("#Rol").val() == 1 || $("#Rol").val() == 6 || $("#Rol").val() == 118){ ///Roles de Administrador, auxiliar mercadeeo y gerente de mercadeo son los unicos para poder ver y editar los eventos
	  $("#a_eventos").show();
	}else{
	  $("#a_eventos").hide();
	}	
	
	ConsultarEvento('S');
	
	$("#txtEventoFhFin,#txtEventoFhIni").datepicker({ dateFormat: 'yy-mm-dd',changeYear: true});
	$('#txtEventoFhFin,#txtEventoFhIni').datepicker('setDate', new Date());
	$("#FiltroEstadoEvento").change(function(){
	  ConsultarEvento('L');  
	});
	
    $('.fecha_inst').mask('00/00/0000');

	$("#enviar").click(function(){Guardar();});
	
	$("#Npersonas").keyup(function(){
		
		if($(this).val() > 0){
			$("#medio").trigger("change");
		}else{
			  if($("#id_pri").val() > 0){				 
				 if(confirm("Si realiza esta acción se eliminaran los datos de cedula,nombres de las personas agregadas. Esta seguro que desea realizar esta acción?")){
					  EliminarViajeros($("#id_pri").val()); 
				 }
			  }else{
					$("#ListViajeros").html("");
					if($("#viajero").val()=='s'){
					  $("#Nota").attr("disabled",false);
					  $("#Nota").val(0);
					}
			   }

		}
     });
	
	 $('#Cliente').autocomplete({
			  source : function(request,response) {
				Arr_cli = ArrCli;
				valor   = $.trim($("#Cliente").val());
				 if(validarSiNumero(valor)==1){
					 Arr_cli  = FiltrarCli(valor,Arr_cli,1); 
				 }else{
						 div_cadena=valor;
						 div_cadena=div_cadena.split(" ");
						 for(var x=0;x<div_cadena.length;x++){
						   expr     = $.trim(div_cadena[x]); 
						   Arr_cli  = FiltrarCli(expr,Arr_cli,2);
						 }
				 }
				response(Arr_cli.slice(0, 10));
			},
			maxResults :10,
			minLength: 3,
			search   : function(){},
			open     : function(event, ui){
			},
			select   : function(event, ui){
				
				//VerificarRegistro( ui);
				LimpiarDatos();
				cod_sap=ui.item.codigo_sap;
			    id_evento=$("#slctEvento").val();
				 $.ajax({
							   type      : "POST",
							   url       : "../models/Convocatoria.php",
							   dataType  : "json",
							   async     : false,
							   beforeSend: function(){
							   },
							   data: {
										op          : "C",
										cod_sap     :cod_sap,
								   		id_evento   : id_evento
									},
							  success: function(data){
								if(data.length>0){									
									tb='<table class="table table-striped tab_datos_viajeros" cellpadding="2" cellspacing="0">'+
								         '<thead>'+
											 '<thead>'+								   
											   '<tr>'+
											   '<th>Cédula</th>'+
											   '<th>Nombre Completo</th>'+
											   '<th>Fecha Nacimiento</th>'+
											   '<th>Salida</th>'+
											   '<th>Regreso</th>'+
											   '<th>Eliminar</th>'+
											   '</tr>'+
											 '</thead>';									
									var sw_medio=0;
									for(var i=0;i<data.length;i++){
										d=data[i];	
							             //alert(d.ocupado);
										if(d.ocupado==1){
										  swal('Información','El cliente '+d.cliente+'  ya se encuentra registrado por  '+d.usuario,'warning');
										  LimpiarDatos();
										}else{
											
											$(".datos_ter").show();	
										    //cargar para editar
											$("#id_pri").val(d.id_data_pri);
											$("#cod_sap").val(d.codigo_sap);
											$("#Npersonas").val(data.length);
											$("#OtherPhone").val(d.telefono);
											$("#SlcTour").val(d.tour);
											$("#Ciudad").val(d.ciudad);
											$("#medio").val(d.medio);
											$("#nota").val(d.nota);
											$("#estado").val(d.estado);
											$("#Presupuesto").val(d.presupuesto);
											$("#Email").val(d.email);
											$(".load_cli").attr("disabled",false);
										
											//datos viajero
											
											if(d.viajero==1){
												
												 $(".dsl").attr("disabled",false);
												 $("#viajero").val("s");
												 $("#SlcHabitacion").val(d.hab);
											     $("#lable_hb").show();
											  	 $("#SlcHabitacion").show();
												 //si es por aire el transporte
												if(d.medio=='a'){
													
													sw_medio=1;
													$("#Nota").val(0);
												    $(".viajeaire").show();
													fecha_n=d.fecha_n.split("-");
													fecha_s=d.fecha_s.split("-");
													fecha_r=d.fecha_r.split("-");
													//
													fecha_n=fecha_n[1]+"/"+fecha_n[2]+"/"+fecha_n[0];
													fecha_s=fecha_s[1]+"/"+fecha_s[2]+"/"+fecha_s[0];
													fecha_r=fecha_r[1]+"/"+fecha_r[2]+"/"+fecha_r[0];
													 tb+='<tr>'+
														/*0*/ '<td><input type="number" class="form-control"  value="'+d.cedula+'"/></td>'+
														/*1*/ '<td><input type="text" class="form-control"  value="'+d.nom_cli_per+'"/></td>'+
														/*2*/ '<td><input type="text" class="form-control fecha_inst" value="'+fecha_n+'" placeholder="dd/mm/aaaa" onfocus="datepicker(this)"/></td>'+
														/*3*/ '<td><input type="text" class="form-control fecha_inst" value="'+fecha_s+'" placeholder="dd/mm/aaaa" onfocus="datepicker(this)"/></td>'+
														/*4*/ '<td><input type="text" class="form-control fecha_inst" value="'+fecha_r+'" placeholder="dd/mm/aaaa" onfocus="datepicker(this)"/></td>'+
														/*5*/ '<td align="center">'+
																	'<button type="button" class="btn btn-default" aria-label="Left Align"'+
																	  ' onclick="EliminarDataPerson('+d.id_data_per+',this)">'+
																	  '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'+
																	'</button>'+
															  '</td>'+
													    /*6*/ '<td>'+d.id_data_per+'</td>'+
													 '</tr>';
												
												}else{//if(d.medio=='a'){ es por tierra
													//desbloqueo nota
													//desbloqueo medio
													$("#Nota").val(d.nota);
													$("#Nota").attr("disabled",false);
												}

											}//if(d.viajero=="s"){
											else{
												$("#viajero").val("n");
												$("#lable_hb").hide();
												$("#SlcHabitacion").hide();
											}
										}//else ocupado
										

									}//for
									if(sw_medio==1){
										tb+='</table>';	
					                	$("#ListViajeros").html(tb);	
									}

								}else{
									    LimpiarDatos();
										//$("input,select").attr("disabled",false);
										$("#cod_sap").val(ui.item.codigo_sap);
										$("#SpanDatosCli").text(ui.item.nit+' | '+ui.item.nombres+' | '+ui.item.ciudad+' | '+ui.item.telefonos+'  CODIGO SAP: '+ui.item.codigo_sap); 
										$(".load_cli").attr("disabled",false);	
										$(".datos_ter").show();	
								}//data.length
								
								
							  }//data function 
							  
				 }).fail(function(data){
					// $("input,select").attr("disabled",false);
					 console.log(data);
				 });
				
			}
		});
	
	
	$('#Cliente').keyup(function(){
	   if($.trim($(this).val())==''){
		        LimpiarDatos();
		      	$("#cod_sap").text("0");
				$("#Nitcli").text("");
				$("#Nombrecli").text("");
				$("#CiudadCli").text("");
				$("#TelefonoCli").text("");
				//debloqueo
				$(".load_cli").attr("disabled",true);	
				$("#datos_ter").hide();	
				$("#cod_sap").text("0");
				$("#SpanDatosCli").text("");	
	   }
	});
	
	

	$("#viajero").change(function(){
		
		 if($(this).val()=="n"){
			 
			$(".dsl").attr("disabled",true);
			$("#Ciudad").val("");
			$("#Ciudad").val("");
			$("#ListViajeros").html("");
			$("#cl_nota").val(0);
			$("#Nota").attr("disabled",true);
			$("#medio").val("t");
			$("#SlcHabitacion").hide("slow");
			$("#lable_hb").hide("slow");
			
		 }else{
			 $(".dsl").attr("disabled",false); 
			 $("#Nota").attr("disabled",false);
			 $("#SlcHabitacion").show("slow");
			 $("#lable_hb").show("slow");
			 
		 }
		 $("#medio").trigger("change");
	});
		
	


	$("#medio").change(function(){		
		if($("#viajero").val() == 's'){
			       nper = $("#Npersonas").val();				   
				   if(nper > 0){
						$(".viajeaire").show();
						var  sw = 0;
						if($(".tab_datos_viajeros").html() == undefined){
						  sw = 0;						
						}else{							
						 if(confirm("Se eliminaran los datos de las personas agregadas. Esta seguro que desea realizar esta acción?")){
						    EliminarViajeros($("#id_pri").val()); 						   
						    sw = 0;
						 }else{
						    sw = 1;
						 }					    
						}						
						if(sw == 0){						 
							tb='<table class="table table-striped tab_datos_viajeros" cellpadding="2" cellspacing="0">'+						   
									 '<thead>'+								   
									   '<tr>'+
									   '<th>Cédula</th>'+
									   '<th>Nombre Completo</th>'+
									   '<th>Fecha Nacimiento</th>'+
									   '<th>Salida</th>'+
									   '<th>Regreso</th>'+
									   '<th>Eliminar</th>'+
									   '</tr>'+
									 '</thead>';
							
							for(var i=0;i<nper;i++){
								tb+='<tr>'+
									 /*0*/ '<td><input type="number" class="form-control" value=""/></td>'+
									 /*1*/ '<td><input type="text" class="form-control" value=""/></td>'+
									 /*2*/ '<td><input type="text" class="form-control fecha_inst" onfocus="datepicker(this)" readonly /></td>'+
									 /*3*/ '<td><input type="text" class="form-control fecha_inst" onfocus="datepicker(this)" readonly/></td>'+
									 /*4*/ '<td><input type="text" class="form-control fecha_inst" onfocus="datepicker(this)" readonly/></td>'+	 
									 /*5*/ '<td align="center">'+
												'<button type="button" class="btn btn-default" aria-label="Left Align">'+
													'<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'+
												'</button>'+
										  '</td>'+
									/*6*/ '<td>0</td>'+
									'</tr>';
							}	//for(var i=0;i<nper;i++){	
							tb+='</table>';	
							$("#ListViajeros").html(tb);	
						}	   
				   }//  if(nper>0){
		}else{
			
			   if($("#id_pri").val()>0){			   
				     if(confirm("Si realiza esta acción se eliminaran los datos de cedula,nombres de las personas agregadas. Esta seguro que desea realizar esta acción?")){
						 EliminarViajeros($("#id_pri").val()); 
					 }else{  
						    vlr=$(this).val();
						    if(vlr=='a'){
							  $(this).val("t");   
							}else{
								$(this).val("a");
							}
					 }
				 
			   }else{
						$("#ListViajeros").html("");
						if($("#viajero").val()=='s'){
						  $("#Nota").attr("disabled",false);
						  $("#Nota").val(0);
						}   
			        }

		}
		
	});
	
	

	$("#a_clientesc").click(function(){
		if($("#id_usu").val() > 0){
			ConsultarConfirmados();
		}
	});
	
		
	if($("#Rol").val()==17){
		ConsultarConfirmados();
	}
	

	$("#Dpto").on('change',function(){
	  Ciudades();
    });
	$("#slctEvento").on('change',function(){
	  ConsultarConfirmados()
	});
	$("#a_cuota").on('click',function(){
		Listar_cumplimiento_cuotas();	});
	
	

  $("#fileZonas").change(function(e) {
	var ext = $("input#fileZonas").val().split(".").pop().toLowerCase();
	if($.inArray(ext,["csv"]) == -1) {
		alert('Solo se permiten archivos CSV');
		$("#fileZonas").val('');
		return false;
	}
	if(e.target.files != undefined) {
		var reader = new FileReader();
			reader.onload = function(e) {
					var csvval  = e.target.result.split("\n");
					var detalle = '';
					var vtotal  = 0;
					for(var i = 0;i<csvval.length;i++){//for 1		
						var row = csvval[i];
						if(row!=''){
							var col   = row.split(',');	 
 							detalle  += '<tr>'+
											 '<td>'+col[0]+'</td>'+
											 '<td>'+col[1]+'</td>'+
											 '<td>'+col[2]+'</td>'+
											'</tr>';
 						}
							
					 }//fin for
				   if(detalle!=''){
				     var tb = '<table class="form" width="100%" id="tdImportConvenio">'+
					           '<thead>'+
							    '<tr>'+
								 '<th>Código ZONA</th>'+
								 '<th>ZONA</th>'+
								 '<th>CUOTA</th>'+
								'</tr>'+
							   '</thead>'+
							   '<tbody>'+
							     detalle+
							   '</tbody>'+
					          '</table>';
					 $("#ResultImportConvenios").html(tb);
 				   }
				 
		  };
	   reader.readAsText(e.target.files.item(0));					
	}	
	return false;	
	});
	

	$("#div_subir_zonas").hide();
	$("#ResultImportConvenios").hide();
	if($("#Rol").val()==1 || $("#Rol").val()==6){
		$("#div_subir_zonas").show();
		$("#ResultImportConvenios").show();
	}
	
});



