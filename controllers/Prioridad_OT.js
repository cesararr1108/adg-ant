// JavaScript Document
$(function(){
	$("#Organizacion").val(parent.parent.$("#org").val());
	$("#fh_ini,#fh_fin").val(FechaActual());
	$('#fh_ini,#fh_fin').datepicker({
		   changeMonth: true,
		   changeYear: true,
		   monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		   monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		   dateFormat: 'dd-mm-yy',
		   width:100,
		   heigth:100});
  
	$("#oficina").html(OficinasVentas('N'));
	$("#almacen").html(Almacenes($("#oficina").val()));
	Consultar();
	$("#oficina").on('change',function(){
	  $("#almacen").html(Almacenes($("#oficina").val()));
	  Consultar();
	  AsignarHora();
	});
	$("#almacen").on('change',function(){
	  Consultar();
	});
	theTable = $("#td_result");
	 
	
  }); 
  function Consultar(){
	  $.ajax({
		  type: "POST",
		  url: "../models/Prioridad_OT.php",
		  dataType: "json",
		  beforeSend: function(){
		   LoadImg('Cargando información');
		  },
		  data: {
			  op      : "Buscar_OT",
			  fh_ini  : $("#fh_ini").val(),
			  fh_fin  : $("#fh_fin").val(),
			  oficina : $("#oficina").val(),
			  almacen : $("#almacen").val()
		  },
		  async:true,
		  success: function(data){
			  if(data!='' && data !=null){
					  var tabla = '<table class="tablexpand" align="center" width="100%" id="td_result">'+
									'<thead>'+
									  '<tr>'+
									   '<th>NUMERO OT</th>'+
									   '<th>NOMBRE</th>'+
									   '<th>FECHA CREACION</th>'+
									   '<th>HORA</th>'+
									   '<th>CIUDAD</th>'+
									   '<th>PED TEMP</th>'+ 
									   '<th>NOTAS</th>'+ 
									   '<th>PRIORIDAD</th>'+
									   '<th></th>'+
									  '</tr>'+
									'</thead>'+
									'<tbody id="td_body">'; 
					 for(var i=0; i<=data.length-1; i++){  
					  
					  tabla+='<tr '+css+'>'+
									'<td>'+data[i].NUMERO_OT+'</td>'+									
									'<td>'+data[i].NOMBRES+'</td>'+
									'<td>'+data[i].FECHA_CREACION+'</td>'+
									'<td>'+data[i].HORA_CREACION+'</td>'+
									'<td>'+data[i].CIUDAD+'</td>'+
									'<td>'+data[i].NUMERO+'</td>'+
									'<td>'+data[i].NOTAS+'</td>'+ 
									'<td><select name="select">'+
									'<option value="'+data[i].PRIORIDAD+'">'+data[i].PRIORIDAD+'</option>'+
								  '</select></td>'+  
								  '<td><select id="cambiar_prioridad" ONCHANGE=" Cambiar_prioridad('+data[i].NUMERO_OT+',this)" >'+
								  '<option value=""></option>'+
								  '<option value="1">1</option>'+
								  '<option value="2">2</option>'+
								  '<option value="3">3</option>'+
								  '<option value="4">4</option>'+
								  '<option value="5">5</option>'+
								'</select></td>'+   
								   '</tr>'; 
					  } 
					 tabla+='</tbody></table>';
					 $("#result").html(tabla);	
					 //Reincializar el filtro
					 UnloadImg();
					 theTable = $("#td_result"); 
			  }else{
				 $("#result").html('<div class="alert alert-danger" role="alert">'+
											'<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
											'<span class="sr-only">Error:</span>SIN RESULTADOS '+									                                        '</div>');
			  }
		  }
	  }).fail(function(data){ console.error(data);
		  UnloadImg();
	  });
	  UnloadImg();
  }


  function Cambiar_prioridad(ot,prio){
  
	   sl=$(prio).val();
		  console.log(ot+"VALOR DEL SELECT  ",sl);
   
	  $.ajax({
		  type: "POST",
		  url: "../models/Prioridad_OT.php",
		  dataType: "json",
		  beforeSend: function(){
		   LoadImg('Cargando información');
		  },
		  data: {
			  op      : "Cambiar_prioridad",
			  prioridad : $(prio).val(),
			  ot      : ot
		  },
		  async:true,
		  success: function(data){ 
			  Consultar();	 
				   
		  }
	  }).fail(function(data){ console.error(data);
		  UnloadImg();
	  });
	  UnloadImg();
  }
  var hexDigits = new Array("0","1","2","3","4","5","6","7","8","9","a","b","c","d","e","f"); 
  //Function to convert rgb color to hex format
  function rgb2hex(rgb) {
   rgb = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
   return "#" + hex(rgb[1]) + hex(rgb[2]) + hex(rgb[3]);
  }
  function hex(x) {
	return isNaN(x) ? "00" : hexDigits[(x - x % 16) / 16] + hexDigits[x % 16];
   }
  function FiltroColor(color){
	$("#td_body tr").each(function(index, element) {
	  var estilo = (rgb2hex($(this).css('background-color')).toUpperCase());
	  if (estilo == color || color == '#CCCCCC'){
		$(this).show();
	  }else{
		$(this).hide();
	  }
	});
  }
  function FiltroHora(tipo){
	$("#td_body tr").each(function(index, element) {
	  var OTHora     = $.trim($(this).find("td").eq(40).html());
	  var OTDespacho = $.trim($(this).find("td").eq(34).html());
	  var OTZona     = $.trim($(this).find("td").eq(41).html());
	  var Hora = '';
		  if(tipo == 'C'){Hora = $("#hora_ciudad").val();}else{Hora = $("#hora_poblacion").val();}
			  if(OTHora<=Hora && OTDespacho == '' && OTZona == tipo){
				 $(this).show();
			  }else{
				 $(this).hide();
			  }
	});
  }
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