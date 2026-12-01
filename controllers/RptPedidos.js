// JavaScript Document
$(function(){

	listarOficinas('../models/Usuarios.php')
	.then(oficinas=>{ console.log(oficinas)
		p='<option value="0">Todas</option>';

	    oficinas.forEach(element => {
			if($("#SesOrg").val().substring(0,1)== element.OFICINA_VENTAS.substring(0,1)){
				p+=`<option value="${element.OFICINA_VENTAS}">${element.DESCRIPCION}</option>`
			}
			
		});

		$("#oficinas").html(p);
	})
	.catch(e=>{
		console.error(e)
	})

	Limpiar();
	$("#txtZonas").select2({
	   placeholder: 'Seleccione una o varias zonas'
	});
	ZonasVentas('0');

	$("#oficinas").change(function(){

		$("#txtZonas").val('')
		$("#txtZonas").trigger("change");
		$("#checkbox1").attr("checked",false);
		ZonasVentas($(this).val());
	})

	$("#txtFecha1,#txtFecha2").val(FechaActual());
	$("#txtFecha1,#txtFecha2").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100
	 });
	 $("#txtCliente").autocomplete({
    	source : function(request,response){
                $.ajax({
                    type: "POST",
                    url: "../models/RptPedidos.php",
                    dataType: "json",
                    data:{
						op:"CLIENTES",
						term: request.term,
						Org : $("#Organizacion").val()
                    },
                    success:function(data){
						response(data);
                    }
                });
            },
		minLength: 2,
	    search : function(){$(this).addClass('cargando');},
	    open   : function(){$(this).removeClass('cargando');},
	    select : function(event,ui){
			$("#txtCodigo").val(ui.item.codigo_sap);
		}
 });
	
	$("#checkbox1").click(function(){
		if($("#checkbox1").is(':checked') ){
		  $('#txtZonas').select2('destroy').find('option').prop('selected', 'selected').end().select2();
		}else{
		  $('#txtZonas').select2('destroy').find('option').prop('selected', false).end().select2();
		}
	});

});

function LoadImg(texto){
	 html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".form-control").attr("disabled",true);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
	$(".form-control").attr("disabled",false);
}
//Funcion para carga de zonas de ventas para consulta de pedidos
function PermisosZonas(){
	var rol = $("#Rol").val();
	var sw  = 0;
	$.ajax({
		type    : "POST",
		encoding: "UTF-8",
		url     : "../models/PW-SAP.php",
		async   : false,
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		},
		beforeSend : function(){
		},
		data: {
			op  : "S_PERMISO_ZONA",
			rol : rol
		},
		success: function(data){
			if(data.length > 0){sw = 1}
		}
	}).fail(function(data){
	console.error(data);
	});
	return sw;
}
function ZonasVentas(oficina='0'){

	var sw    = PermisosZonas();
	var idUsr = $("#UsrId").val();
    $.ajax({
			type    : "POST",
			encoding: "UTF-8",
			url     : "../models/PW-SAP.php",
			async   : false,
			dataType: "json",
			error   : function(OBJ, ERROR, JQERROR){
			},
			beforeSend : function(){
			},
			data: {
				op : "S_ZONAS_VENTA",
				sw    : sw,
				idUsr : idUsr
			},
			success: function(data){
			  /// var zonas = '<option value="0">000000 - TODAS</option>';
			   var zonas = '';

			   for(var i=0;i<data.length;i++){
				console.log({
					oficina,
					zona:data[i].zona.substring(0,2),
					subofic : oficina.substring(0,2)
				})
				if(oficina!='0'){
					if(data[i].zona.substring(0,2)==oficina.substring(0,2)){
						zonas+='<option value="'+data[i].zona+'">'+data[i].zona+' - '+data[i].descripcion+'</option>';
					}
				}else{
					zonas+='<option value="'+data[i].zona+'">'+data[i].zona+' - '+data[i].descripcion+'</option>';
				}
				   
			   }//for	
			   $("#txtZonas").html(zonas);	
			}
	}).fail(function(data){
		console.error(data);
	});
}
function Limpiar(){
 $("#Organizacion").val(parent.parent.$("#org").val());
 $("#txtCliente").val('');
 $("#txtCodigo").val('');
 $("#txtFecha1,#txtFecha2").val(FechaActual());
 $("#Result").html('');
 $("#txtCliente").focus();
 $("#txtEstado").val('A');
 $("#txtEjecutivo").val('all');
}
function Enter(ob){
 tecla = (document.all) ? ob.keyCode : ob.which;
	if(tecla== 13 ){ 
		Consultar();
	}
}

function Consultar(){
 var fh_ini       = $("#txtFecha1").val();
 var fh_fin       = $("#txtFecha2").val();
 var codigo       = $("#txtCodigo").val();
 var zona         =   new Array();

 $("#txtZonas option").each(function(){			 
	if($(this).is(":selected")){
		zona.push($(this).val());
	}
 });
 var estado       = $("#txtEstado").val();
if(zona.length > 0){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptPedidos.php",
		dataType: "json",
		beforeSend: function(){
		 LoadImg("Cargando...");
		},
		
		data: {
			op      : "PEDIDOS",
			fh_ini  : fh_ini,
			fh_fin  : fh_fin,
			codigo  : codigo,
			zona    : zona,
			estado  : estado,
			Org     : $("#Organizacion").val()
		},
	    async:true,
		success: function(data){//$("#Result").html(data);return false;
		 if(data!='' && data != null){
				 var tabla = '<table class="table" align="center">'+ 
							  '<thead>'+
								'<tr>'+
								 '<th>Fecha</th>'+
								 '<th>Bodega</th>'+
								 '<th>Tmp</th>'+
								 '<th>SAP</th>'+
								 '<th>Codigo</th>'+
								 '<th>Cliente</th>'+
								 '<th>Razon</th>'+
								 '<th>Zona</th>'+
								 '<th>Usuario</th>'+
								 '<th>OT</th>'+
								 '<th>Factura</th>'+
								 '<th>Despacho</th>'+
                                 '<th>Valor</th>'+
                                 '<th>Duración</th>'+
								 //'<th>ENVIAR</th>'+
								'</tr>'+
							  '</thead>'+
							  '<tbody>';
				 var cont = 0;
                 var vtotal = 0;  
	         var vtiempo = 0;
				 for(var i=0; i<=data.length-1; i++){					 
					 tabla+='<tr onDblClick="RevisarPedido('+data[i].NUMERO+')">'+
							  '<td>'+data[i].FECHA_PEDIDO+'</td>'+
							  '<td>'+data[i].BODEGA+'</td>'+
							  '<td>'+data[i].NUMERO+'</td>'+
							  '<td>'+data[i].NUMERO_SAP+'</td>'+
							  '<td>'+data[i].CODIGO_SAP+'</td>'+
							  '<td>'+data[i].NOMBRES+'</td>'+
							  '<td>'+data[i].RAZON+'</td>'+
							  '<td>'+data[i].ZONA+'</td>'+
							  '<td>'+data[i].USUARIO+'</td>'+
							  '<td>'+data[i].NUMERO_OT+'</td>'+
							  '<td>'+data[i].NUMERO_FACTURA+'</td>'+
							  '<td>'+data[i].ID_TRANSPORTE+'</td>'+
							  '<td>'+formatNum(data[i].VALOR_TOTAL,'$')+'</td>'+
							  '<td>'+data[i].TIEMPO_PED_TMP+'</td>'+
							 '</tr>';
				     cont++;
                     vtotal = vtotal + parseFloat(data[i].VALOR_TOTAL);  
                     vtiempo = vtiempo + parseFloat(data[i].TIEMPO_PED_TMP);
				 }
					tabla+='</tbody>'+
					       '<thead>'+
						    '<tr>'+
							 '<th colspan="15">TOTAL PEDIDOS : '+cont+' VALOR TOTAL : '+formatNum(vtotal,'$')+' TIEMPO : '+formatNum(vtiempo,'') +'</th>'+
							'</tr>'+
						   '</thead>'+
						   '</table>';
					$("#Result").html(tabla);
		 }else{
		  $("#Result").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
		 }
		}
 }).done(function(){
	UnloadImg(); 
 });
}else{
	swal('Opps','Debe seleccionar por lo menos una zona de ventas!','warning');
}
}
//Funcion que verifica los materiales del pedifo
function RevisarPedido(numero){
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/PW-SAP.php",
		global:false,
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op     : "S_PEDIDO_DETALLE",
			numero : numero
		},
		success: function(data){
		 if(data!='' && data !=null){
			            var cont    = 0;
						var vtotal  = 0;
						var vunit   = 0;
						var vneto   = 0;
						var ctotal  = 0;
						var tabla   = '';
						var detalle = '';
						var notas   = '';
						var style   = '';
						for(var i=0; i<=data.length-1; i++){
							cont++;
							vtotal+=parseInt(data[i].valor_total);
							vunit +=parseInt(data[i].valor_unitario);
							vneto +=parseInt(data[i].valor_neto);
							ctotal+=parseInt(data[i].cantidad);
							notas  = data[i].notas;
							if(data[i].cantidad == 0){
								data[i].cantidad = '';
								data[i].valor_total  = '';
						    }else{
						        data[i].valor_total  = formatNum(data[i].valor_total,'$');
							}
							if(parseInt(data[i].stock)<parseInt(data[i].cantidad)){
							 style = 'style = "background-color:#FB8A8B;"';
							}else{
						     style = '';
							}
						  detalle+='<tr '+style+'>'+
								   '<td>'+data[i].codigo+'</td>'+
								   '<td>'+data[i].descripcion+'</td>'+
								   '<td>'+formatNum(data[i].valor_unitario,'$')+'</td>'+
								   '<td>'+data[i].iva+'</td>'+
								   '<td>'+data[i].descuento+'</td>'+
								   '<td>'+formatNum(data[i].valor_neto,'$')+'</td>'+
								   '<td>'+data[i].cantidad+'</td>'+
								   '<td>'+data[i].stock+'</td>'+
								   '<td>'+data[i].valor_total+'</td>'+
								  '</tr>';
						}
					tabla  = '<table class="table" align="center" width="90%">'+
				               '<thead>'+
							    '<tr>'+
								  '<th colspan="2">Items:'+cont+'</th>'+
								  '<th>'+formatNum(vunit,'$')+'</th>'+
								  '<th></th>'+
								  '<th></th>'+
								  '<th>'+formatNum(vneto,'$')+'</th>'+
								  '<th>'+formatNum(ctotal)+'</th>'+
								  '<th></th>'+
								  '<th>'+formatNum(vtotal,'$')+'</th>'+
							    '</tr>'+
								'<tr>'+
								 '<th>Codigo</th>'+
								 '<th>Descripcion</th>'+
								 '<th>Valor</th>'+
								 '<th>Iva</th>'+
								 '<th>Dcto</th>'+
								 '<th>Valor</th>'+
								 '<th>Cantidad</th>'+
								 '<th>Stock</th>'+
								 '<th>Total</th>'+
							    '</tr>'+							   
						       '</thead>'+
								 '<tbody>'+detalle+'</tbody>'+
								 '<thead>'+
									'<tr>'+
										  '<th colspan="2">Items:'+cont+'</th>'+
										  '<th>'+formatNum(vunit,'$')+'</th>'+
										  '<th></th>'+
										  '<th></th>'+
										  '<th>'+formatNum(vneto,'$')+'</th>'+
										  '<th>'+formatNum(ctotal)+'</th>'+
										  '<th></th>'+
										  '<th>'+formatNum(vtotal,'$')+'</th>'+
									'</tr>'+
								 '</thead>'+
								'</table>';
		  }
		  $("#dvListaPedido").html(tabla);
		  $("#ModalPedidos").modal("show");	 
		}
	});
    
}
//Funcion que exporta la informacion a excel
function Exportar(div){
  if($("#"+div).html()!=''){
   window.open('data:application/vnd.ms-excel,' + encodeURIComponent($("#"+div).html()));
   e.preventDefault(); 	
  }else{
   swal('Oops..!','No hay nada que exportar','warning');
  }
}
//Funcion para guardar pedido en SAP------------------------------------
function Guardar(num,numsap,dias){
  if(numsap == 0 && dias <= 1 && num!=''){
	  swal({title: "Esta seguro de enviar el pedido numero "+num+"?",   
	        text : "Despues de aceptar no podra reversar la operacion!",   
			type : "warning",      
			showCancelButton: true,   
			confirmButtonColor: "#82ED81",   
			cancelButtonColor: "#FFA3A4",
			confirmButtonText: "Enviar!",   
			cancelButtonText: "No Enviar",   
			closeOnConfirm: false,   
			closeOnCancel: false
		  }).then((result) => {
		  if(result.value){
			   $.ajax({ 
					type: "POST",
					encoding:"UTF-8",
					url: "../models/WS-PW.php",
					global: false,
					error: function(OBJ, ERROR, JQERROR){
					 alert(JQERROR+" ");
					},
					data : ({numero:num}),
					dataType: "html",
					async:false,
					success: function(data){
						if(data>0){
							swal("Excelente!", "Pedido numero :"+data+" guardado satisfactoriamente", "success");
							//Envio de email para usuarios---
							  EnviarMail('P',num);    //--
							  Consultar();
							//-------------------------------
							return false;
						}else{
							swal("Oops..!", "Error al recibir respuesta :\n"+data, "error");
							return false;
						}
					}
				});       
		  }else {     
		   swal("Cancelado", "La operacion de guardado de pedido ha sido cancelada!", "error");   
		  } 
	  });
  }else{
	 swal("Oops!", "No es podible guardar este pedido\nRazones: Fecha fuera de tiempo o ya ha sido guardado!", "warning"); 
  }
}
//Envio de Email de pedidos--------------------------------------------
function EnviarMail(tipo,numero){
 $.ajax({ 
	type: "GET",
	encoding:"UTF-8",
	url: "../resources/tcpdf/pedidos.php",
	global: false,
	error: function(OBJ, ERROR, JQERROR){
	 alert(JQERROR+" ");
	},
	data : ({
		  ped  : numero,
		  tipo : tipo
	}),
	dataType: "html",
	async:true,
	success: function(data){
	}
 });
}