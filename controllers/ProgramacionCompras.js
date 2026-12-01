// JavaScript Document
$(function(){
	 LimpiarGestion();
	 $("#Organizacion").val(parent.parent.$("#org").val());
	 $("#btn1").click(function(){
		  ListarProg();
	 });
	 $("#btn3").click(function(){
		  Encargados();
	 });
	 $('#Fecha,#txtFechaEntrega,#fhReprogramar').datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100,
			 minDate: 0
	 });
	 $('#NewFecha').datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100,
			 minDate: 1
	 });
	 $('#FechaProg,#BsfhIni,#BsfhFin').datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100
	 });
	 $('#Fecha,#fhReprogramar,#FechaProg,#txtFechaEntrega,#BsfhIni,#BsfhFin').datepicker('setDate', new Date());
	     var fecha = new Date();
        fecha.setHours(fecha.getHours()+24);
	 $("#NewFecha").datepicker('setDate',fecha);
     GrupoArticulo();

	$("#Oficina,#OficinaSel,#OficinaAsig,#RepOficina").html(OficinasVentas('N'));
	ListarProg();
	$("#FechaProg,#OficinaSel").change(function(){ListarProg();});
	Encargados();
	/***********************************CARGA DE ARCHIVOS EN EXCEL************************************************************************/
    $("#ExcelFile1").change(function(e) {
	var ext = $("#ExcelFile1").val().split(".").pop().toLowerCase();
	if($.inArray(ext,["csv"]) == -1) {
		alert('Solo se permiten archivos CSV');
		$("#ExcelFile").val('');
		return false;
	}
	if (e.target.files != undefined) {
	var reader = new FileReader();
	reader.onload = function(e) {
	var csvval= e.target.result.split("\n");
	var tabla = "<table border='0' width='585' align='center' id='tdProgramacion' class='form'>"+
	              "<thead>"+
	              "<tr>"+
				   "<th>GRUPO ART</th>"+
				   "<th>FECHA PROG</th>"+
				   "<th>OFICINA</th>"+
		           "<th>TIPO</th>"+
				 "</tr>"+
				 "</thead>"+
				 "<tbody>";
	 for(var i=0;i<csvval.length;i++){
	    var row = csvval[i];
		if(row!=''){
			var col = row.split(',');
			tabla+="<tr>"+
					 "<td>"+col[0]+"</td>"+
					 "<td>"+col[1]+"</td>"+
					 "<td>"+col[2]+"</td>"+
				     "<td>"+col[3]+"</td>"+
				   "</tr>";
			
		}
	}
	tabla +="</tbody>"+
	        "</table>";
	$("#csvProg").html(tabla);
	};
	reader.readAsText(e.target.files.item(0));
	
	}

   return false;

});

$("#ExcelFile2").change(function(e) {
	var ext = $("#ExcelFile2").val().split(".").pop().toLowerCase();
	if($.inArray(ext,["csv"]) == -1) {
		alert('Solo se permiten archivos CSV');
		$("#ExcelFile").val('');
		return false;
	}
	if (e.target.files != undefined) {
	var reader = new FileReader();
	reader.onload = function(e) {
	var csvval= e.target.result.split("\n");
	var tabla = "<table border='0' width='585' align='center' id='tdCodigos' class='form'>"+
	              "<thead>"+
	              "<tr>"+
				   "<th>GRUPO ART.</th>"+
				   "<th>ASIGNADO</th>"+
				   "<th>OFICINA</th>"+
				 "</tr>"+
				 "</thead>"+
				 "<tbody>";
	 for(var i=0;i<csvval.length;i++){
	    var row = csvval[i];
		if(row!=''){
			var col = row.split(',');
			tabla+="<tr>"+
					 "<td>"+col[0]+"</td>"+
					 "<td>"+col[1]+"</td>"+
					 "<td>"+col[2]+"</td>"+
				   "</tr>";
			
		}
	}
	tabla +="</tbody>"+
	        "</table>";
	$("#VinResultados").html(tabla);
	};
	reader.readAsText(e.target.files.item(0));
	
	}

   return false;

});
$("#VlrInventario,#RotPromedio,#txtVlrCompras,#txtCifras,#txtComprasFecha,#txtValorOC,#Excesos,#Rotacion").maskMoney({ 
	selectAllOnFocus: true, //evento onkeyup 
	prefix: '$',
	thousands:'.', 
	decimal:',',
	precision: 0 
});
});//Fin document Ready

///funciones
function LimpiarGestion(){
	$("#txtRepresentante").val('');
	$("#Plazo").val('');
	$("#ProntoPago").val('');
	$("#VlrInventario").val('');
	$("#RotPromedio").val('');
	$("#DiasInventario").val('');
	$("#PySDev").val('');
	$("#CompromisoAnt").val('');
	$("#txtVlrCompras").val('');
	$("#PlazoAdic").val('');
	$("#DescuentoAdic").val('');
	$("#RebateAdic").val('');
	$("#txtCifras").val('');
	$("#txtComprasFecha").val('');
	$("#txtCumplimiento").val('');
	$("#AccionesMejora").val('');
	$("#ActividadMes").val('');
	$("#Teleferias").val('');
	$("#NegVolumen").val('');
	$("#ProgBeneficios").val('');
	$("#Excesos").val('');
	$("#Rotacion").val('');
	$("#Mercado").val('');
	$("#Backorder").val('');
	$("#GeneraOC").val('');
	$("#txtValorOC").val('');
	$("#txtFechaEntrega").val('');
	$("#Compromisos").val('');
	$("#fhReprogramar").val('');
	$("#Obs").val('');
	$("#ExcelFile1").val('');
	$("#ExcelFile2").val('');
}
function LimpiarAsinados(){
  $("#AsAtiende").val('');
  $("#VinResultados").html('');
}
function GrupoArticulo(){
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/ProgramacionCompras.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op   : "GRUPO_ART"
		},
		async:false,
		success: function(data){
		   var option = '';
		   var todos  = '<option value="">TODOS</option>';
			for(var i=0; i<=data.length-1; i++){
			  option += '<option value="'+data[i].GRUPO_ARTICULO+'">'+data[i].DESCRIPCION1+'</option>'
			}
			var html = todos+option;
			$("#GrupoArtRep").html(html);
			$("#GrupoArt,#GrupoArtAsig,#RepGrupoArticulo").html(option);
		}
    });
}
function ComparaFecha(fh){
 var sw = '';
 $.ajax({
		 url : "../models/ProgramacionCliente.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op:'ComparaFecha',
			fh : fh
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
		   sw = data;
		 }
 }); 
 if(sw==0){
   return true;
 }else{
   return false;
 }
}
function GuardarProg(){
  var grupo = $("#GrupoArt").val();
  var tipo  = $("#TipoProg").val();
  var ofic  = $("#Oficina").val();
  var fecha = $("#Fecha").val();
  // alert(ComparaFecha(fecha));
  //alert(tipo);  
  if((ComparaFecha(fecha)) || (tipo == 'I') || (tipo == 'U')){
  $.ajax({
		 url : "../models/ProgramacionCompras.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
			op    : "GUARDAR_PROG",
			grupo : grupo,
			tipo  : tipo,
			ofic  : ofic,
			fecha : fecha,
			org   : $("#Organizacion").val()
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){
		   if(data == 1){
			Swal.fire('Excelente!','Programacion creada correctamente','success');
		   }else{
			Swal.fire('Oops..!','Error al intentar crear programacion!','error');
		   }
		 }
  });
  }else{
    Swal.fire('Oops..!','No es posible crear esta programacion, esta fuera de fecha!','error');
  }
}
function ListarProg(){
  var fecha = $("#FechaProg").val();
  var ofic  = $("#OficinaSel").val();
  $.ajax({
	 url : "../models/ProgramacionCompras.php",
	 global: false,
	 type: "POST", 
	 data : ({ 
		op    : "LISTAR_PROG",
		fecha : fecha,
		ofic  : ofic,
		org   : $("#Organizacion").val()
	 }),
	 beforeSend: function(){
	   $("#dvLabProg").html('<div class="loader"></div>');
	 },
	 dataType: "json",
	 async:true,
	 success: function(data){
		/* alert(data);
		 return false;*/
	   if(data!='' && data !=null){
			var tabla = '<table class="form" align="center" width="100%">'+
						  '<thead>'+
							'<tr>'+
							 '<th>ID</th>'+
							 '<th>GRUPO ART.</th>'+
							 '<th>NOMBRE GRUPO</th>'+
							 '<th>OFICINA</th>'+
							 '<th>ATIENDE</th>'+
							 '<th>TIPO</th>'+
							 '<th>ESTADO</th>'+
				             '<th>CENTRO</th>'+
				             '<th>ALMACEN</th>'+
							 '<th style="display:none;">ELIMINAR</th>'+
							 '<th>APLAZAR</th>'+
							'</tr>'+
						  '</thead>'+
						  '<tbody>';
			var estado ='';
			for(var i=0; i<=data.length-1; i++){
			  switch(data[i].PROG_ESTADO){
				  //'<img src="../resources/icons/CirculoRojo.png"  align="absmiddle" width="12" height="12" onClick="AtenterProg(this)"/>' 
				  case 'I':{estado = '<span class="btn alert-danger   glyphicon glyphicon-remove" role="alert" onClick="AtenterProg(this)"></span>';}break;
				  case 'A':{estado = '<span class="btn alert-success  glyphicon glyphicon-ok" role="alert"></span>';}break;
			  }
			  tabla+= '<tr>'+
			             '<td align="center">'+data[i].PROG_ID+'</td>'+
						 '<td>'+data[i].PROG_GRUPO_ARTICULO+'</td>'+
						 '<td>'+data[i].NOMBRE_GRUPO+'</td>'+
						 '<td align="center" width="5%">'+data[i].PROG_OFICINA+'</td>'+
						 '<td align="center" width="5%">'+data[i].ATIENDE+'</td>'+
						 '<td align="center" width="5%">'+data[i].PROG_TIPO+'</td>'+
						 '<td align="center" width="5%">'+estado+'</td>'+
						 '<td align="center" width="5%" style="display:none;">'+
						  '<img src="../resources/icons/DeleteG.png" align="absmiddle" width="24" height="24" onclick="EliminarProg(this)"/>'+
						 '</td>'+                         
						 '<td style="display:none;">'+data[i].PROG_ESTADO+'</td>'+
						 '<td style="display:none;">'+data[i].ELIMINAR+'</td>'+
				         '<td>'+data[i].CENTRO_SUMINISTRADOR+'</td>'+
				         '<td>'+data[i].ALMACEN+'</td>'+
						 '<td align="center" width="5%">'+
						   '<span class="btn alert-info glyphicon glyphicon-time" onclick="Aplazar(this)"></span>'
						 '</td>'+  
						 '<td style="display:none;">'+data[i].COMPROMISO_ANT+'</td>'+
					  '</tr>';
			}
			tabla+='</tbody></thead>';
			$("#dvLabProg").html(tabla);
			
	    }else{
			$("#dvLabProg").html('<div class="alert alert-danger" role="alert">'+
								  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>&nbsp;'+
								  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									                                 '</div>');
	    }
	 }
  });
}
function Aplazar(ob){
	var obj      = $(ob).parent().parent().find('td');
	var id       = obj.eq(0).html();
	var estado   = obj.eq(8).html();
	var eliminar = obj.eq(9).html();
	var centro   = obj.eq(10).html();
	var almacen  = obj.eq(11).html();
  
  if(eliminar == 'S' && estado == 'I'){
	  $("#tdProv").html(obj.eq(2).html());
	  $("#tdCodProv").html(obj.eq(1).html());
	  $("#ProgIdAplaza").val(obj.eq(0).html());
	  $("#dvAplazarProg").modal("show");
  }else{
    Swal.fire('Oops!','No es posible aplazar esta programacion','error');
  }
}
function GuardarAplazar(){
  var id    = $("#ProgIdAplaza").val();
  var grupo = $("#GrupoArt").val();
  var tipo  = $("#TipoProg").val();
  var ofic  = $("#Oficina").val();
  var fecha = $("#NewFecha").val();
 
  $.ajax({
		 url : "../models/ProgramacionCompras.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
			op    : "APLAZAR",
			grupo : grupo,
			tipo  : tipo,
			ofic  : ofic,
			fecha : fecha,
			id    : id,
			org   : $("#Organizacion").val()
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){//alert(data);
		   if(data == 1){
			Swal.fire('Excelente!','Programacion creada correctamente','success');
		   }else{
			Swal.fire('Oops..!','Error al intentar crear programacion!','error');
		   }
		 }
  });
}
async function AtenterProg(ob){
	var obj      = $(ob).parent().parent().find('td');
	var grupo    = obj.eq(1).html();
	var centro   = obj.eq(10).html();
	var almacen  = obj.eq(11).html();
	var oficina  = obj.eq(3).html();
	
	LimpiarGestion();
	$("#tdProveedor").html(obj.eq(2).html());
	$("#tdCodProveedor").html(obj.eq(1).html());
	$("#ProgId").val(obj.eq(0).html());
	$("#CompromisoAnt").val($.trim(obj.eq(13).html()));
	ListarRepresentante($.trim(obj.eq(1).html()))

	 try {
	   // if(obj.eq(9).html() == 'S'){
	      $("#AtenderProv").modal("show");
	   // }else{
	   //   Swal.fire('Oops..!','No es posible atender este proveedor!','warning'); 
	//    }

		 
		const Costo          = await CostoInventario(centro,grupo);
		const Promedio       = await PromedioRotacion(oficina,grupo);
		const Compras        = await ComprasFecha(centro, grupo);
		const Ordenes        = await SeleccionOC(centro, grupo);
		 
		var DiasInventario   = 0;
		if(Promedio > 0){
			DiasInventario   =  (Costo / Promedio) * 30;
		} 
		 
		
		var InventarioOptimo = (Promedio /30)*40;
		var InventarioExceso = 0;
		if((Costo - InventarioOptimo) > 0){
			InventarioExceso = Costo - InventarioOptimo;
		}
		if(Ordenes.length > 0){
			$("#GeneraOC").val('S');
			$("#txtNumeroOC").val(Ordenes[0].ORDEN);
			$("#txtValorOC").val(formatNumberES(Ordenes[0].VAL_NETO));
			//console.log(Ordenes);
		}else{
			$("#GeneraOC").val('N');
			$("#txtNumeroOC").val('');
			$("#txtValorOC").val('');
		}
		 
        $("#VlrInventario").val(formatNumberES(Costo));
		$("#RotPromedio").val(formatNumberES(Promedio));
		$("#DiasInventario").val(formatNumberES(DiasInventario,2,''));
		$("#txtComprasFecha").val(formatNumberES(Compras));		
		$("#InventarioOptimo").val(formatNumberES(InventarioOptimo));
		$("#Excesos").val(formatNumberES(InventarioExceso));
		
		UnloadImg();
	  } catch (error) {
		Swal.fire('Oops',error,'error');
	  }
  //-----------------------------------------------------------------------
  $.ajax({
		 url : "../models/ProgramacionCompras.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
			op    : "INICIO_ATENCION",
			id    : $.trim(obj.eq(0).html())
		 }),
		 dataType: "html",
		 async:true,
		 success: function(data){//alert(data);
		   
		 }
  });
 
}
function ValidarFormulario(){  
  if($("#txtTipoAtencion").val()=='N'){//No presencial
      if($("#VlrInventario").val() != '' &&
		 $("#RotPromedio").val() != '' &&
		 $("#DiasInventario").val() != '' &&
		 $("#txtNumeroOC").val() != '' &&
		 $("#txtValorOC").val() != '' &&
	     $("#Obs").val() != ''){
		   return true;
		 }else{
		   return false;
		 }
  }else{//Precencial
     if($("#txtRepresentante").val() != '' &&
		 $("#Plazo").val() != '' &&
		 $("#ProntoPago").val() != '' &&
		 $("#VlrInventario").val() != '' &&
		 $("#RotPromedio").val() != '' &&
		 $("#DiasInventario").val() != '' &&
		 $("#PySDev").val() != '' &&
		 $("#CompromisoAnt").val() != '' &&
		 $("#txtVlrCompras").val() != '' &&
		 $("#PlazoAdic").val() != '' &&
		 $("#DescuentoAdic").val() != '' &&
		 $("#RebateAdic").val() != '' &&
		 $("#txtCifras").val() != '' &&
		 $("#txtComprasFecha").val() != '' &&
		 $("#txtCumplimiento").val() != '' &&
		 $("#AccionesMejora").val() != '' &&
		 $("#ActividadMes").val() != '' &&
		 $("#Teleferias").val() != '' &&
		 $("#NegVolumen").val() != '' &&
		 $("#ProgBeneficios").val() != '' &&
		 $("#Excesos").val() != '' &&
		 $("#Rotacion").val() != '' &&
		 $("#Mercado").val() != '' &&
		 $("#Backorder").val() != '' &&
		 $("#GeneraOC").val() != '' &&
		 $("#txtValorOC").val() != '' &&
		 $("#txtNumeroOC").val() != '' &&
		 $("#txtFechaEntrega").val() != '' &&
		 $("#Compromisos").val() != '' &&
		// $("#fhReprogramar").val() != '' &&
	     $("#Obs").val() != ''){
		   return true;
		 }else{
		   return false;
		 }
  }
  
}
function GuardarAtender(){  
  if(ValidarFormulario()){
	  $.ajax({
		 url : "../models/ProgramacionCompras.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
			op  :"GUARDAR_ATENDER",
			id  :$("#ProgId").val(),
			t0  :$("#txtRepresentante").val(),
			t1  :$("#Plazo").val(),
			t2  :$("#ProntoPago").val(),
			t3  :unformatNum($("#VlrInventario").val()),
			t4  :unformatNum($("#RotPromedio").val()),
			t5  :$("#DiasInventario").val(),
			t6  :$("#PySDev").val(),
			t7  :$("#CompromisoAnt").val(),
			t8  :unformatNum($("#txtVlrCompras").val()),
			t9  :$("#PlazoAdic").val(),
			t10 :$("#DescuentoAdic").val(),
			t11 :$("#RebateAdic").val(),
			t12 :unformatNum($("#txtCifras").val()),
			t13 :unformatNum($("#txtComprasFecha").val()),
			t14 :$("#txtCumplimiento").val(),
			t15 :$("#AccionesMejora").val(),
			t16 :$("#ActividadMes").val(),
			t17 :$("#Teleferias").val(),
			t18 :$("#NegVolumen").val(),
			t19 :$("#ProgBeneficios").val(),
			t20 :unformatNum($("#Excesos").val()),
			t21 :unformatNum($("#Rotacion").val()),
			t22 :$("#Mercado").val(),
			t23 :$("#Backorder").val(),
			t24 :$("#GeneraOC").val(),
			t25 :unformatNum($("#txtValorOC").val()),
			t26 :$("#txtFechaEntrega").val(),
			t27 :$("#Compromisos").val(),
			//t28 :$("#fhReprogramar").val(),
			t29 :$("#Obs").val(),
			t30 :$("#txtRepresentante").val(),
			t31 :$("#txtTipoAtencion").val(),
			t32 :$("#GestionExcesos").val(),
			t33 :$("#txtNumeroOC").val(),
			org :$("#Organizacion").val()
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){//alert(data);
		   if(data == 1){
			Swal.fire('Excelente!','Atendido correctamente','success');
			$("#AtenderProv").modal("hide");
			ListarProg();
		   }else{
			   console.log(data);
			Swal.fire('Oops..!','Error al intentar atender al proveedor!','error');
		   }
		 }
	  });
  }else{
    Swal.fire('Oops..!','Existen campos obligatorios vacios\nVerifique e intente nuevamente','error');
  }
}
function GuardarVinculos(){
  var grupo   = $("#GrupoArtAsig").val();
  var atiende = $("#AsAtiende").val();
  var oficina = $("#OficinaAsig").val();
  if(grupo!='' && atiende!=''){
	  $.ajax({
			 url : "../models/ProgramacionCompras.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op : "GUARDAR_VINCULOS",
				grupo   : grupo,
				atiende : atiende,
				oficina : oficina,
				org : $("#Organizacion").val()
			 }),
			 dataType: "html",
			 async:false,
			 success: function(data){//alert(data);
			   if(data == 1){
				Swal.fire('Excelente!','Vinculacion creada correctamente','success');
			   }else{
				Swal.fire('Oops..!','Error al intentar crear vinculacion!','error');
			   }
			 }
	  });
  }
}
function Encargados(){
 $.ajax({
	 url : "../models/ProgramacionCompras.php",
	 global: false,
	 type: "POST", 
	 data : ({ 
		op      : "ENCARGADOS",
		oficina : $("#OficinaSel").val(),
		org     : $("#Organizacion").val()
	 }),
	 dataType: "json",
	 async:false,
	 success: function(data){
		var option = '<option value="TODOS">TODOS</option>';
		for(var i=0; i<=data.length-1; i++){
		  option +='<option value="'+data[i].ATIENDE+'">'+data[i].ATIENDE+'</option>';
		}
		$("#BsAsignados").html(option);
	 }
 });
}
function EliminarProg(ob){
  var obj      = $(ob).parent().parent().find('td');
  var id       = obj.eq(0).html();
  var estado   = obj.eq(8).html();
  var eliminar = obj.eq(9).html();
  if(eliminar == 'S' && estado == 'I'){
	  Swal.fire({title    : "Esta seguro de eliminar este registro?",   
			   text  : "Despues de aceptar no podra reversar la operacion!",   
			   type  : "warning",   
			   showCancelButton: true,   
			   confirmButtonColor: "#82ED81",   
			   cancelButtonColor: "#FFA3A4",
			   confirmButtonText: "Aceptar",   
			   cancelButtonText : "Cancelar",   
			   closeOnConfirm: true,   
			   closeOnCancel: false }, 
			   function(isConfirm){  
					 if(isConfirm){
						$.ajax({
								 url : "../models/ProgramacionCompras.php",
								 global: false,
								 type: "POST", 
								 data : ({ 
									op : "ELIMINAR_PROG",
									id:id
								 }),
								 dataType: "html",
								 async:false,
								 success: function(data){
								   if(data == 1){
									Swal.fire('Excelente!','Programacion eliminada correctamente','success');
									ListarProg();
								   }else{
									Swal.fire('Oops..!','Error al intentar eliminar programacion!','error');
								   }
								 }
						  });
					 }else{
						Swal.fire("Cancelado", "La operacion ha sido cancelada!", "error");  
					 }
				});
  }else{
	Swal.fire('Oops..!','No es posible eliminar este registro','error'); 
  }
}
function Reportes(){
	var fhIni  = $("#BsfhIni").val();
	var fhFin  = $("#BsfhFin").val();
	var Asig   = $("#BsAsignados").val();
	var Cod    = $("#GrupoArtRep").val();
	var Tipo   = $("#BsTipo").val(); 
	var Estado = $("#BsEstado").val();
    $.ajax({
	 url : "../models/ProgramacionCompras.php",
	 global: false,
	 type: "POST", 
	 data : ({ 
		op    : "REPORTES",
		fhIni : fhIni,
	    fhFin : fhFin,
		Asig  : Asig,
		Cod   : Cod,
		Tipo  : Tipo,
		Estado:Estado,
		org   : $("#Organizacion").val()
	 }),
	 beforeSend: function(){
	   $("#BsResultados").html('<div class="loader"></div>');
	 },
	 dataType: "json",
	 async:true,
	 success: function(data){// alert(data);; return false;

		if(data!='' && data !=null){
			var tabla = '<table class="form" align="center" width="100%" id="tdBsResultados">'+
						  '<thead>'+
							'<tr>'+
							      '<th>GRUPO ART.</th>'+
								  '<th>NOMBRE GRUPO</th>'+
								  '<th>FECHA</th>'+
								  '<th>ASIGNADO A</th>'+
								  '<th>TIPO</th>'+
								  '<th>OFICINA</th>'+
								  '<th>FECHA CREA.</th>'+
								  '<th>ESTADO</th>'+
								  '<th>FECHA ATEN.</th>'+
								  '<th>ORGANIZACION</th>'+
								  '<th>REPRESENTANTE</th>'+
								  '<th>PLAZO</th>'+
								  '<th>PT.PAGO</th>'+
								  '<th>VLR INV</th>'+
								  '<th>ROT. PROMEDIO</th>'+
								  '<th>DIAS INV</th>'+
								  '<th>PAZ/SALVO</th>'+
								  '<th>COMPROMISO ANT</th>'+
								  '<th>VLR COMPRAS</th>'+
								  '<th>PLAZO ADIC</th>'+
								  '<th>DCTO ADIC</th>'+
								  '<th>REBATE ADIC</th>'+
								  '<th>CIFRAS</th>'+
								  '<th>COMPRAS A FECHA</th>'+
								  '<th>CUMPLIMIENTO</th>'+
								  '<th>ACCIONES</th>'+
								  '<th>ACT.MES</th>'+
								  '<th>TELEFERIAS</th>'+
								  '<th>NEG. VOLUMEN</th>'+
								  '<th>BENEFICIOS</th>'+
								  '<th>EXCESOS</th>'+
								  '<th>GESTION EXCESOS</th>'+
								  '<th>BAJA ROTACION</th>'+
								  '<th>MERCADO</th>'+
								  '<th>BACKORDER</th>'+
								  '<th>OC</th>'+
								  '<th>NUMERO OC</th>'+
								  '<th>VALOR_OC</th>'+
								  '<th>FECHA ENTREGA</th>'+
								  '<th>COMPROMISO</th>'+
								  //'<th>FECHA REPROG</th>'+
								  '<th>INICIO ATENCION</th>'+
								  '<th>FIN ATENCION</th>'+
								  '<th>OBS</th>'+
			                      '<th>TIPO ATENCION</th>'+
							'</tr>'+
						  '</thead>'+
						  '<tbody>';
			var estado ='';
			for(var i=0; i<=data.length-1; i++){
			  switch(data[i].PROG_ESTADO){
				  case 'I':{estado = '<td align="center" width="5%" style="background-color:#FF5A5D;">ER</td>';}break;
				  case 'A':{estado = '<td align="center" width="5%" style="background-color:#66EF36;">OK</td>';}break;
			  }
			  tabla+= '<tr>'+
						  '<td>'+data[i].PROG_GRUPO_ARTICULO+'</td>'+
						  '<td>'+data[i].NOMBRE_GRUPO+'</td>'+
						  '<td>'+data[i].PROG_FECHA+'</td>'+
						  '<td>'+data[i].ATIENDE+'</td>'+
						  '<td>'+data[i].PROG_TIPO+'</td>'+
						  '<td>'+data[i].PROG_OFICINA+'</td>'+
						  '<td>'+data[i].PROG_FECHA_CREACION+'</td>'+
						  '<td>'+data[i].PROG_ESTADO+'</td>'+
						  '<td>'+data[i].PROG_FH_ATENCION+'</td>'+
						  '<td>'+data[i].PROG_ORGANIZACION+'</td>'+
						  '<td>'+data[i].PROG_REPRESENTANTE+'</td>'+
						  '<td>'+data[i].PROG_PLAZO+'</td>'+
						  '<td>'+data[i].PROG_PRONTO_PAGO+'</td>'+
						  '<td>'+formatNum(data[i].PROG_VALOR_INVENTARIO)+'</td>'+
						  '<td>'+formatNum(data[i].PROG_ROTACION_PROMEDIO)+'</td>'+
						  '<td>'+data[i].PROG_DIAS_INV+'</td>'+
						  '<td>'+data[i].PROG_PAZ_SALVO+'</td>'+
						  '<td>'+data[i].PROG_COMPROMISO_ANT+'</td>'+
						  '<td>'+formatNum(data[i].PROG_VALOR_COMPRAS)+'</td>'+
						  '<td>'+data[i].PROG_PLAZO_ADIC+'</td>'+
						  '<td>'+data[i].PROG_DESCUENTO_ADIC+'</td>'+
						  '<td>'+data[i].PROG_REBATE_ADIC+'</td>'+
						  '<td>'+formatNum(data[i].PROG_CIFRAS,'')+'</td>'+
						  '<td>'+formatNum(data[i].PROG_COMPRAS_ACTUAL)+'</td>'+
						  '<td>'+data[i].PROG_CUMPLIMIENTO+'</td>'+
						  '<td>'+data[i].PROG_ACCIONES+'</td>'+
						  '<td>'+data[i].PROG_ACT_MES+'</td>'+
						  '<td>'+data[i].PROG_TELEFERIAS+'</td>'+
						  '<td>'+data[i].PROG_NEGOCIOSVOL+'</td>'+
						  '<td>'+data[i].PROG_BENEFICIOS+'</td>'+
						  '<td>'+formatNum(data[i].PROG_EXCESOS)+'</td>'+
						  '<td>'+data[i].PROG_GESTION_EXCESOS+'</td>'+
						  '<td>'+formatNum(data[i].PROG_ROTACION)+'</td>'+
						  '<td>'+data[i].PROG_MERCADO+'</td>'+
						  '<td>'+data[i].PROG_BACKORDER+'</td>'+
						  '<td>'+data[i].PROG_OC+'</td>'+
						  '<td>'+data[i].PROG_NUMERO_OC+'</td>'+
						  '<td>'+formatNum(data[i].PROG_VALOR_OC)+'</td>'+
						  '<td>'+data[i].PROG_FECHA_ENTREGA+'</td>'+
						  '<td>'+data[i].PROG_COMPROMISO+'</td>'+
						  //'<td>'+data[i].PROG_FECHA_REPROG+'</td>'+
						  '<td>'+data[i].PROG_INICIO_ATENCION+'</td>'+
						  '<td>'+data[i].PROG_FIN_ATENCION+'</td>'+
						  '<td>'+data[i].PROG_OBS+'</td>'+
				          '<td>'+data[i].PROG_TIPO_ATENCION+'</td>'+
					   '</tr>';
			}
			tabla+='</tbody></thead>';
			$("#BsResultados").html(tabla);
			$("#tdBsResultados").tableExport({
								formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
								position: 'botton',  // Posicion que se muestran los botones puedes ser: (top, bottom)
								bootstrap: true,//Usar lo estilos de css de bootstrap para los botones (true, false)
								fileName: "Reporte de programacion de compras del "+fhIni+" al "+fhFin,    //Nombre del archivo 
							});
			ReportesConsolidado();
			
	    }else{
			$("#BsResultados").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
	    }
	 }
 });
}
function LimpiarReportes(){
  $("#BsResultados").html('');
}


function ReportesConsolidado(){
	var fhIni  = $("#BsfhIni").val();
	var fhFin  = $("#BsfhFin").val();
	var Asig   = $("#BsAsignados").val();
	var Cod    = $("#GrupoArtRep").val();
	var Tipo   = $("#BsTipo").val(); 
	var Estado = $("#BsEstado").val();
	
	$.ajax({
		type: "POST",
		encoding: "UTF-8",
		url: "../models/ProgramacionCompras.php",
		dataType: "json",
		data: {
		    op: "REPORTE_CONSOLIDADO",
			fhIni : fhIni,
			fhFin : fhFin,
			Asig  : Asig,
			Cod   : Cod,
			Tipo  : Tipo,
			Estado:Estado,
			org   : $("#Organizacion").val()
		},
		async: false,
		success: function (data) { 
		  if (data.length > 0) {
			 var tabla = `<table class="table table-sm" align="center">
								  <thead>
									<tr>
									 <th>Oficina</th>
									 <th>Atiende</th>
									 <th>Actividades</th>
									 <th>Teleferias</th>
									 <th>Neg.Volumen</th>
									 <th>Beneficios</th>
									 <th>Total</th>
									</tr>
								 </thead>
								 <tbody>`;
			data.forEach(function (row) {
			tabla += `<tr>
						<td>${row.OFICINA}</td>
						<td>${row.ATIENDE}</td>
						<td>${row.ACTIVIDADES}</td>
						<td>${row.TELEFERIAS}</td>
						<td>${row.NEGOCIOS_VOL}</td>
						<td>${row.BENEFICIOS}</td>
                        <td>${row.TOTAL}</td>
					  </tr>`;
			});
			tabla += `</tbody></table>`;
			$("#BsResultadosConsolidados").html(tabla);
		  } else {
			$("#BsResultadosConsolidados").html(`<div class="alert alert-danger" role="alert">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
						</div>`);
		  }
		}
	  });
}
	
function GuardarRepresentante(){
  var grupo    = $("#RepGrupoArticulo").val();
  var oficina  = $("#RepOficina").val();
  var nombres  = $("#RepNombre").val();
  var telefono = $("#RepCelular").val();
  var email    = $("#RepEmail").val();
  var cargo    = $("#RepCargo").val();
  if(nombres!='' && telefono!='' && email!='' && cargo !=''){
	  $.ajax({
			 url : "../models/ProgramacionCompras.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op : "G_REPRESENTANTE",
				grupo    : grupo,
				oficina  : oficina,
				nombres  : nombres,
				telefono : telefono,
				email    : email,
				cargo    : cargo,
				org : $("#Organizacion").val()
			 }),
			 dataType: "html",
			 async:false,
			 success: function(data){//alert(data);
			   if(data == 1){
				Swal.fire('Excelente!','Representante creada correctamente','success');
			   }else{
				Swal.fire('Oops..!','Error al intentar crear Representante!','error');
			   }
			 }
	  });
  }else{
    Swal.fire('Oops','Existen campos obligatorios vacios, verifique e intente nuevamente','error');
  }

}
function LimpiarRepresentante(){
  $("#RepNombre").val('');
  $("#RepCelular").val('');
  $("#RepEmail").val('');
  $("#RepCargo").val('');
  $("#DvReplista").html('');
}
function ListarRepresentante(grp){
	
  var oficina = $("#RepOficina").val();
  $.ajax({
	 url : "../models/ProgramacionCompras.php",
	 global: false,
	 type: "POST", 
	 data : ({ 
		op   : "S_REPRESENTANTE",
		ofic : oficina,
		org  : $("#Organizacion").val(),
		grp  : grp 
	 }),
	 beforeSend: function(){
	   $("#BsResultados").html('<div class="loader"></div>');
	 },
	 dataType: "json",
	 async:true,
	 success: function(data){// alert(data);; return false;
	    if(grp == ''){
					if(data!='' && data !=null){
							var tabla = '<table class="tab" align="center" width="90%" id="tdBsResultados">'+
										  '<thead>'+
											'<tr>'+
												  '<th>GRUPO ART.</th>'+
												  '<th>NOMBRE GRUPO</th>'+
												  '<th>REPRESENTANTE</th>'+
												  '<th>CARGO</th>'+
												  '<th>EMAIL</th>'+
												  '<th>TELEFONO</th>'+
												  '<th>FECHA CREACION</th>'+
											'</tr>'+
										  '</thead>'+
										  '<tbody>';
							var estado ='';
							for(var i=0; i<=data.length-1; i++){
							  switch(data[i].PROG_ESTADO){
								  case 'I':{estado = '<td align="center" width="5%" style="background-color:#FF5A5D;">ER</td>';}break;
								  case 'A':{estado = '<td align="center" width="5%" style="background-color:#66EF36;">OK</td>';}break;
							  }
							  tabla+= '<tr>'+
										  '<td>'+data[i].REP_GRUPO_ARTICULO+'</td>'+
										  '<td>'+data[i].NOMBRE_GRUPO+'</td>'+
										  '<td>'+data[i].REP_NOMBRES+'</td>'+
										  '<td>'+data[i].REP_CARGO+'</td>'+
										  '<td>'+data[i].REP_EMAIL+'</td>'+
										  '<td>'+data[i].REP_CELULAR+'</td>'+
										  '<td>'+data[i].REP_FECHA_CREACION+'</td>'+
									   '</tr>';
							}
							tabla+='</tbody></thead>';
							$("#DvReplista").html(tabla);
					
					}else{
						$("#DvReplista").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
					}
		}else{

			 var selected = '';
		     for(var i=0; i<=data.length-1; i++){
				 selected += '<option value="'+data[i].REP_ID+'">'+data[i].REP_NOMBRES+'</option>';
			 }
			 $("#txtRepresentante").html(selected);
		}
	 }
  });
}
function ProgramacionMasiva(){
  if($("#csvProg").html()!=''){
  $("#tdProgramacion tr:gt(0)").each(function(){
	  var grupo  = $.trim($(this).find("td").eq(0).html());
	  var fecha  = $.trim($(this).find("td").eq(1).html());
	  var ofic   = $.trim($(this).find("td").eq(2).html());	
	  var tipo   = $.trim($(this).find("td").eq(3).html());	
	  //alert(fecha);
			  $.ajax({
					 url : "../models/ProgramacionCompras.php",
					 global: false,
					 type: "POST", 
					 data : ({ 
						op : "GUARDAR_PROG",
						grupo : grupo,
						tipo  : tipo,
						ofic  : ofic,
						fecha : fecha,
						org   : $("#Organizacion").val()
					 }),
					 dataType: "html",
					 async:false,
					 success: function(data){
						 if(data == 1){
							 $("#tdProgramacion tr").each(function() {
                                  var codigo = $(this).find("td").eq(0).html();
								  if(grupo == codigo){
									  $(this).css('background-color', '#0C0');
									  $(this).focus();
								  }
                             });
						 }
					 }
			  });
  });
   alert('Proceso Finalizado');
   $("#csvProg").html('');
   $("#ExcelFile1").val('');
  }
  else{
   alert('Aun no se ha cargado ningun archivo');
  }
}

function VinculacionMasiva(){
  if($("#VinResultados").html()!=''){
  $("#tdCodigos tr:gt(0)").each(function(){
	  var grupo   = $.trim($(this).find("td").eq(0).html());
	  var atiende = $.trim($(this).find("td").eq(1).html());
	  var oficina = $.trim($(this).find("td").eq(2).html());	
	  $.ajax({
			 url : "../models/ProgramacionCompras.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op   : "GUARDAR_VINCULOS",
				grupo   : grupo,
				atiende : atiende,
				oficina : oficina,
				org : $("#Organizacion").val()
			 }),
			 dataType: "html",
			 async:false,
			 success: function(data){
			     if(data == 1){
					 $("#tdCodigos tr").each(function() {
						  var codigo = $(this).find("td").eq(0).html();
						  if(grupo == codigo){
							  $(this).css('background-color', '#0C0');
							  $(this).focus();
						  }
					 });
				 }
			 }
	  });
  });
   alert('Proceso Finalizado');
  }
  else{
   alert('Aun no se ha cargado ningun archivo');
  }
}
function ListarAsignados(){
 $.ajax({
	 url : "../models/ProgramacionCompras.php",
	 global: false,
	 type: "POST", 
	 data : ({ 
		op   : "S_ASIGNADOS",
		org  : $("#Organizacion").val(),
		ofic : $("#OficinaAsig").val()
	 }),
	 beforeSend: function(){
	   $("#VinResultados").html('<div class="loader"></div>');
	 },
	 dataType: "json",
	 async:true,
	 success: function(data){ //alert(data); return false;
		if(data!='' && data !=null){
			var tabla = '<table class="form" align="center" width="100%">'+
						  '<thead>'+
							'<tr>'+
							 '<th>GRUPO ART.</th>'+
							 '<th>NOMBRE ART.</th>'+
							 '<th>ASIGNADO.</th>'+
							 '<th>OFICINA.</th>'+
							 '<th>ORGANIZACION.</th>'+
							'</tr>'+
						  '</thead>'+
						  '<tbody>';
		    for(var i=0; i<=data.length-1; i++){
			  tabla+= '<tr>'+
			             '<td>'+data[i].GRUPO_ARTICULO+'</td>'+
			             '<td>'+data[i].NOMBRE_GRUPO+'</td>'+
						 '<td>'+data[i].ATIENDE+'</td>'+
						 '<td>'+data[i].OFICINA_VENTAS+'</td>'+
						 '<td>'+data[i].ORGANIZACION_VENTAS+'</td>'+				  
					   '</tr>';
			}
			tabla+='</tbody></thead>';
			$("#VinResultados").html(tabla);
		}else{
		  $("#VinResultados").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
		}
		
	 }
 });
}


function LoadImg(texto) {
  html = '<center>'
    + '<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'
    + '<figcaption>' + texto + '</figcaption>'
    + '</center>';
  $(".centrado-porcentual").html(html);
  $(".form-control").attr("disabled", true);
  $(".centrado-porcentual").show();
  $("#Bloquear").show();
}

function UnloadImg() {
  $("#Bloquear").hide();
  $(".centrado-porcentual").hide();
  $(".form-control").attr("disabled", false);
}
//Nuevas funciones Hana SAP

 async function CostoInventario(centro, grupo){
	var CostoInventario = 0;
	await $.ajax({
				 url : "../models/ProgramacionCompras.php",
				 global: false,
				 type: "POST", 
				 data : ({ 
					op   : "S_INV_COSTO",
					centro : $.trim(centro),
					grupo  : $.trim(grupo)
				 }),
				 beforeSend: function(){
				   LoadImg('Cargando costo del inventario.');
				 },
				 dataType: "json",
				 async:true,
				 success: function(data){
					 if(data.length > 0){
						 CostoInventario = data[0].COSTOTOTAL;
					 }
					
				 }
			})
	return CostoInventario;
}

async function PromedioRotacion(oficina, grupo){
	var PromedioRotacion = 0;
	await $.ajax({
			 url : "../models/ProgramacionCompras.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op   : "S_PROM_ROTACION",
				oficina : $.trim(oficina),
				grupo  : $.trim(grupo)
			 }),
			 beforeSend: function(){
				LoadImg('Cargando promedio de rotación');
			 },
			 dataType: "json",
			 async:true,
			 success: function(data){
				 if(data.length > 0){
				    PromedioRotacion = data[0].PROMEDIO_3_MESES;
				 }
			 }
			});
    return PromedioRotacion;
	
}

async function ComprasFecha(centro, grupo){
	var ComprasFecha = 0;
	await $.ajax({
			 url : "../models/ProgramacionCompras.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op   : "S_COMPRAS_ANIO",
				grupo  : $.trim(grupo),
				centro : $.trim(centro)
			 }),
			 beforeSend: function(){
				LoadImg('Cargando las compras a la fecha');
			 },
			 dataType: "json",
			 async:true,
			 success: function(data){
				 if(data.length > 0){
				   ComprasFecha = data[0].VAL_NETO;
				 }
			 }
			});
    return ComprasFecha;
	
}


async function SeleccionOC(centro, grupo){
	var OC = new Array();;
	await $.ajax({
			 url : "../models/ProgramacionCompras.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op   : "S_OC",
				grupo  : $.trim(grupo),
				centro : $.trim(centro)
			 }),
			 beforeSend: function(){
				LoadImg('Cargando las compras el dia de hoy');
			 },
			 dataType: "json",
			 async:true,
			 success: function(data){
				 if(data.length > 0){
				    OC = data;
				 }
			 }
			});
    return OC;
	
}
