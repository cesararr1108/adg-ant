function datePicketSet(starDate){

    $('#FhInicial,#FhFinal,#FhContable,#FhProveedor').val(FechaActual());
	$('#FhInicial,#FhFinal,#FhContable,#FhProveedor').datepicker({ 
		 startDate:  starDate,
	 	 minDate: 0,
	     multidate: false,
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'], 
	     format: 'dd-mm-yyyy',
		 width:100,
		 heigth:100,});
	
}


function previewImage(event,id){

     let  file = event.target.files[0];
	 let reg=/.(jpeg|jpg|png)$/i.test(file.name)
	
	if (!reg)
	{
		alert('Comprueba la extensión de tus imagenes, recuerda que los formatos aceptados son, .jpeg, .jpg y .png');
		$("#ImgPublicidad").val('');
		$("#imgPreview").prop("src","");
		return;
	}
	//let imagen = NombreFichero($.trim($("#ImgPublicidad").val()));
	//Recuperamos el input que desencadeno la acción
	const input = event.target;
	//Recuperamos la etiqueta img donde cargaremos la imagen
	$imgPreview = document.querySelector(id);
	// Verificamos si existe una imagen seleccionada
	if(!input.files.length) return
	//Recuperamos el archivo subido
	file = input.files[0];
	//Creamos la url
	objectURL = URL.createObjectURL(file);
	//Modificamos el atributo src de la etiqueta img
	$imgPreview.src = objectURL;
                
}


$(function(){
	carga_mes('mes');
	carga_anios('ano');
	datePicketSet("-0d");
	Limpiar();
	
	
	$("#ImgPublicidad").change(function(e){
		//previewImage(e);
	})
	
	$("#tipo").change(function(){
		d=new Date();
		let starDay = $(this).val()=='L' ? "-0d":"-"+d.getDay()+"d";
		datePicketSet(starDay);	
	});
	
	
	$("#btn2").on('click',function(){
		Listar();
	});
	$("#mes,#mes").on('change',function(){
		Listar();
	});
});
function Listar(){
 var org     = $("#Organizacion").val();
 var mes     = $("#mes").val();
 var ano     = $("#ano").val();
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/ImagenesPublicitarias.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op   : "S_PUBLICIDAD",
			org  : org,
			mes  : mes,
			ano  : ano
		},
		async:false,
		success: function(data){console.log(data)
	  /*I.FECHA_INICIAL,
		I.FECHA_FINAL,
		I.GRUPO_ARTICULO,
		I.FECHA_CREACION,
		I.URL_IMG,
		I.NOTAS,
		I.ID*/
		  var table = '<table class="form" width="100%">'+
			           '<thead>'+
			             '<tr>'+
							'<th>ID</th>'+
							'<th>GRUPO ARTICULO</th>'+
							'<th>FECHA INICIAL</th>'+
							'<th>FECHA FINAL</th>'+
							'<th>CREADO</th>'+
							'<th>NOTA</th>'+
			                '<th>IMAGEN</th>'+
			                '<th>OPCIONES</th>'+
			             '</tr>'+
			           '</thead>'+
			           '<tbody>';
		  for(var i = 0; i<=data.length-1; i++){
			  table+='<tr>'+
						'<td>'+data[i].ID+'</td>'+
						'<td>'+data[i].GRUPO_ARTICULO+'</td>'+
						'<td>'+data[i].FECHA_INICIAL+'</td>'+
						'<td>'+data[i].FECHA_FINAL+'</td>'+
						'<td>'+data[i].FECHA_CREACION+'</td>'+
						'<td>'+data[i].NOTAS+'</td>'+
				        '<td><img src="../../ImagenesPublicitarias/'+data[i].URL_IMG+'.png" width="100px" height ="100px" ></td>'+
				        '<td style="display:none">'+data[i].URL_IMG+'</td>'+
				  		'<td style="display:none">'+data[i].TIPO+'</td>'+/*8*/
				        '<td align="center">'+
				          '<div class="btn-group btn-group-toggle" data-toggle="buttons">'+
				           '<button class="btn btn-success" onclick="CargarEditar(this)">Editar</button>'+
				           '<button class="btn btn-danger" onclick="Eliminar('+data[i].ID+')">Eliminar</button>'+
				          '</div>'+
			            '</td>'+			            
				     '</tr>';
		  }
			table+='</tbody></table>';
			$("#Result").html(table);
			
		}
 }).always(function(data){
	 console.log(data);
 });
}
function Limpiar(){
    GrupoArticulo();
	$('#FhInicial,#FhFinal,#FhContable,#FhProveedor').val(FechaActual());
	$("#ImgPublicidad").val('');
	$("#Descripcion").val('');
	$("#IdPublicidad").val(0);
	$("#imgPreview").attr("src","");
	$("#tipo").val("L")
}
function CargarEditar(ob){
  var obj    = $(ob).parent().parent().parent();
  var id     = obj.find('td').eq(0).html();
  var grupo  = obj.find('td').eq(1).html();
  var fhini  = obj.find('td').eq(2).html();
  var fhfin  = obj.find('td').eq(3).html();
  var notas  = obj.find('td').eq(5).html();
  var tipo   = obj.find('td').eq(8).html();
  var img    = obj.find('td').eq(7).html();
  $("#tipo").val(tipo);
  $("#imgPreview").attr("src","../../ImagenesPublicitarias/"+img+".png");
  $("#GrupoArticulo").val(grupo);
  $("#FhInicial").val(fhini);
  $("#FhFinal").val(fhfin);
  $("#Descripcion").html(notas);
  $("#IdPublicidad").val(id);
  $('.nav-tabs a[href="#dvCreacion"]').tab('show');
  //alert(id+' - '+grupo+' - '+fhini+' - '+fhfin+' - '+img+' - '+notas);
}
function Eliminar(id){
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/ImagenesPublicitarias.php",
		dataType: "html",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op  : "D_PUBLICIDAD",
			id  : id
		},
		async:false,
		success: function(data){//alert(data);
			if(data==1){
				swal('Registro eliminado','Se ha eliminado de manera correcta.','success');
			}else{
				swal('Error','Ha ocurrido un error al intentar eliminar el regitro','error');
			}
			Listar();
		}
	}).always(function(data){
	 console.log(data);
 });
}
function GrupoArticulo(){
	"use strict";
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Eventos.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op   : "B_GARTICULOS"
		},
		async:false,
		success: function(data){
		   var option = '';
			for(var i=0; i<=data.length-1; i++){
			  option += '<option value="'+data[i].GRUPO_ARTICULO+'">'+data[i].DESCRIPCION1+'</option>'
			}
			$("#GrupoArticulo").html(option);
		}
    });
}
function uploadAjax(){
	var inputFileImage = document.getElementById('ImgPublicidad');
	var file = inputFileImage.files[0];
	var data = new FormData();
	var date = new Date();
	var nombre = 'IMG_'+$.trim($("#GrupoArticulo").val())+date.getDate()+date.getDay()+date.getFullYear()+date.getSeconds();
	data.append('archivo',file);
	data.append('op','SUBIR');
	data.append('nombre',nombre);
	var url = "../models/ImagenesPublicitarias.php";
	$.ajax({
		url:url,
		type:"POST",
		contentType:false,
		data:data,
		processData:false,
		cache:false,
		success: function(data){ 
			console.log(data)
			if(data != "true"){
			  nombre = '';
			}
		}
	}).always(function(data){
		console.log(data);
	});
	return nombre;
}
function Guardar(){
	"use strict";
	var grupo   = $("#GrupoArticulo").val();
	var fhini   = $("#FhInicial").val();
	var fhfin   = $("#FhFinal").val();
	var img     = $("#ImgPublicidad").val();
	var desc    = $("#Descripcion").val();
	var usuario = $("#UsrId").val(); 
	var org     = $("#Organizacion").val();
	var id      = $("#IdPublicidad").val();
	let tipo    = $("#tipo").val();
	
    if(grupo!='' && img!=''){
	     var nombre  = uploadAjax();	
		 $.ajax({
				type: "POST",
				url: "../models/ImagenesPublicitarias.php",
				dataType: "html",
				data: {
					op   : "G_PUBLICIDAD",
					grupo   : grupo,
					fhini   : fhini,
					fhfin   : fhfin,
					usuario : usuario,
					desc    : desc,
					org     : org,
					nombre  : nombre,
					id      : id,
					tipo:tipo
				},
				async:false,
				success: function(data){
					if(data>0){
						swal('Registro guardado','Se ha actualizado correctamente','success');
						Limpiar();
					}else{
						swal('Ha ocurrido un error','Verifique e intente nuevamente','error');
					}

				}
		 }).always(function(data){
			 console.log(data);
		 });
	}else{
		swal('Campos vacios','Por favor verifique e intente nuevamente.','error')
	}
}