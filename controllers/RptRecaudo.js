$(function(){
  /*switch ($.trim($("#Organizacion").val())){
	  case "1000":
		  op='<option value="1000">TODAS</option>'+
		     '<option value="1100">MONTERIA</option>'+
			 '<option value="1200">CARTAGENA</option>';
		  $("#slctOficina").html(op);
	  break;
	  case "2000":
		  op='<option value="2000">TODAS</option>'+
		     '<option value="2100">MEDELLIN</option>'+
			 '<option value="2200">BOGOTA</option>';
		  $("#slctOficina").html(op);	 
	  break;
  }*/
	
  let OfcS = OficinasVentas('S');
  $("#slctOficina").html(OfcS);	
  $("#slctOficina").change(function(){
	 CargarVendedor();
  });
  CargarVendedor();
  CondicionesPago();
});

function CargarVendedor(){
	var id    = $("#TxtIdu").val();
	var RolId = $("#TxtRolId").val();
	var Org   = $("#Organizacion").val();
	var Ofi   = $("#slctOficina").val() 
  	$.ajax({     
		  url      : "../models/Presupuesto.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"s_ListVend",id:id,RolId:RolId,Org:Org,Ofi:Ofi}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ //alert(data); return false;
			  if(data.length>0){
        
			     op = '<option value="0">TODOS LOS EJECUTIVOS</option>';
			     for(var i=0;i<data.length;i++){
					 var d=data[i];
				    op+='<option value="'+d.codigo_sap+'">'+d.nombres+'</option>';
				 }
				 $("#slctEjecutivo").html(op);
			  }//data.length
			}
		});
	
}
function CondicionesPago(){
$.ajax({     
		  url      : "../models/Presupuesto.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"s_condiciones_pago"}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ //alert(data); return false;
			  if(data.length>0){
        
			     op = '<option value="0">TODAS LAS CONDICIONES</option>';
			     for(var i=0;i<data.length;i++){
					 var d=data[i];
				    op+='<option value="'+d.condicion+'">COND : '+d.condicion+' - DTO : '+d.descuento+' - DIAS : '+d.dias+'</option>';
				 }
				 $("#slctCondicion").html(op);
			  }//data.length
			}
		});
}
function Consultar(){
 var oficina   = $("#slctOficina").val();
 var ejecutivo = $("#slctEjecutivo").val();
 var condicion = $("#slctCondicion").val();
 var fechaIni  = $("#fhIni").val();
 var fechaFin  = $("#fhFin").val();
 var Org       = $("#Organizacion").val()
  $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptRecaudo.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		   $("#ResultRecaudo").html('<div class="loader"></div>');
		},
		data: {
		   op        : 'S_RECAUDO',
		   ejecutivo : ejecutivo,
		   oficina   : oficina,
		   condicion : condicion,
		   fechaIni  : fechaIni,
		   fechaFin  : fechaFin,
		   Org       : Org
		},
		success: function(data){
			if(data!='' && data !=null){
				var total   = 0;
				var cont    = 0;
				var detalle = '';
				for(var i=0; i<=data.length-1; i++){
				  detalle+='<tr >'+
							  '<td>'+data[i].CLASE+'</td>'+
							  '<td>'+data[i].NUMERO+'</td>'+
							  '<td>'+data[i].SOCIEDAD+'</td>'+
							  '<td>'+data[i].FECHA_DOCUMENTO+'</td>'+
							  '<td>'+data[i].FECHA_CONTABILIZACION+'</td>'+
							  '<td>'+data[i].CODIGO_SAP+'</td>'+
							  '<td>'+data[i].NOMBRES+'</td>'+
							  '<td>'+data[i].RAZON_COMERCIAL+'</td>'+
							  '<td>'+data[i].CONDICION_PAGO+'</td>'+
							  '<td>'+data[i].ZONA_VENTAS+'</td>'+
							  '<td>'+data[i].VENDEDOR+'</td>'+
							  '<td>'+data[i].OFICINA_VENTAS+'</td>'+
							  '<td>'+formatNum(data[i].VALOR,'$')+'</td>'+
							'</tr>';
				   total +=parseFloat(data[i].VALOR);
				   cont++;
				}
			var tabla ='<table class="form" width="100%" id="tdRecaudo">'+
			            '<thead>'+
						 '<tr>'+
						  '<td colspan="4"><b>VALOR TOTAL : '+formatNum(total,'$')+'</b></td>'+
						  '<td colspan="4"><b>PARTIDAS : '+cont+'</b></td>'+
						  '<td colspan="4"></td>'+
						 '</tr>'+
						 '<tr>'+
						  '<th>CLASE</th>'+
						  '<th>NUMERO</th>'+
						  '<th>SOCIEDAD</th>'+
						  '<th>FECHA DOCU</th>'+
						  '<th>FECHA CONT</th>'+
						  '<th>CODIGO</th>'+
						  '<th>NOMBRES</th>'+
						  '<th>RAZON COMERCIAL</th>'+
						  '<th>CONDICION</th>'+
						  '<th>ZONA</th>'+
						  '<th>VENDEDOR</th>'+
						  '<th>OFICINA</th>'+
						  '<th>VALOR</th>'+
						'</tr>'+
						'</thead>'+
						'<tbody>'+
						  detalle+
			            '</tbody>'+
					  '</table>';
			   $("#ResultRecaudo").html(tabla);
			}else{
			   $("#ResultRecaudo").html("<h3>No existen documentos para este tercero</h3>");
			}
		}
 });
}