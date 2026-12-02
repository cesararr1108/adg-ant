//funcion que carga los Modulos
function CargarModulos(){
	
	$.ajax({     
		  url: "../models/CrearModulos.php",
			global: false,
			type: "POST",
			data : ({op:"CargarModulos"}),
			dataType: "json",
			async:true,
			success: function(data)
			{   
			   var tb="";
			   $("#TbPermisos tr:gt(0)").remove();
               for(var i=0;i<data.length;i++){
				  cadena=data[i];
				  tb+="<tr onclick='CargarModuloFrom("+cadena.ID+")'>"+ 
				         "<td>"+cadena.ID+"</td>"+
						 "<td>"+cadena.TITULO+"</td>"+
						 "<td>"+cadena.DESCRIPCION+"</td>"+
						 "<td>"+cadena.GRUPO+"</td>"+
						 "<td>"+cadena.numero_modulo+"</td>"+
						 "<td>"+cadena.NUMERO+"</td>"+
						 "<td>"+cadena.ARCHIVO+"</td>"+
					  "</tr>";
				  
			   }//for
				$("#TbModulos").empty()
			   $("#TbModulos").append(tb);  
			}
		});	  	
}
function CargarModuloFrom(id){
  $.ajax({     
   		  url: "../models/CrearModulos.php",
			global: false,
			type: "POST",
			data : ({op:"CargarModuloFrom",dato:id}),
			dataType: "json",
			async:false,
			success: function(data)
			{ 
			  //alert(data); return false;  
			  for(var i=0;i<data.length;i++){
				  var datos=data[i];
				  $("#IdModulo").val(datos.ID);
				  $("#TxtTitulo").val(datos.TITULO);
				  $("#ListaGrupos").val(datos.GRUPO);
				  $("#NombreArchivo").val(datos.ARCHIVO);
				  $("#Numero").val(datos.numero_modulo);
				  $("#TxtDescripcion").val(datos.DESCRIPCION);
				  $("#SpanButtonText").text("Actualizar");
			  }
				
	Ult_modulo();
			}
   });
}
//FUNCION QUE GUARDA UN PERMISO  LO ACTUALIZA
function EnviarModulo(){
 //valido si se debe guardar o eliminar
 if($("#IdModulo").val()>0){
	 opc="ActualizarModulo";
	 t="Actualizado!!";
 }else{
	 opc="GuardarModulo"; 
	 console.log('guardando')
	 t="Guardado!!";
 }
	var Titulo     		=		$("#TxtTitulo").val();
	var Descripcion		=		$("#TxtDescripcion").val();  
	var IdPer      		=		$("#IdModulo").val();
	var Grupo	   		=		$("#ListaGrupos").val();
	var Nombre	   		=		$("#NombreArchivo").val();
	var Numero     		=		$("#Numero").val();
	console.log('Inicio almacenamiento imagen')
	if($("#icono").val()!=''){uploadAjax();}else{console.log('No se sube imagen. Selecciona una primero')}
		console.log('Inicio almacenamiento del registro')

	  $.ajax({     
   		  url: "../models/CrearModulos.php",
			global: false,
			type: "POST",
			data : ({op:opc,Titulo:Titulo,Descripcion:Descripcion,IdPer:IdPer,Grupo:Grupo,Nombre:Nombre,Numero:Numero}),
			dataType: "json",
			async:false,
			success: function(data)
			{  
				console.log(data)
			    if(data>0){
					alert("Registro "+t);				
					Limpiar();
				}
			}
	  });
	CargarModulos(); 
}
//Listar Grupos
function uploadAjax()
{
var inputFileImage = document.getElementById('icono');
var file = inputFileImage.files[0];
var data = new FormData();
data.append('archivo',file);
data.append('op','subir');
data.append('grupo',$("#ListaGrupos").val());
data.append('modulo',$("#Numero").val());
var url = "../models/CrearModulos.php";
$.ajax({
        url:url,
        type:"POST",
        contentType:false,
        data:data,
        processData:false,
        cache:false,
		success: function(data)
		{ console.log(data)
			if(data=="true")
			{
			console.log("Se a cargado correctamente la imagen")	
			}
		}
	   });
}
function ListarGrupos(){ 
	var option='';
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CrearModulos.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op   : "ListarGrupos" 
		},
		async:false,
		success: function(data){ 
				for(var i=0; i<data.length; i++){
 				  option += '<option value="'+data[i].grupo+'">'+data[i].grupo+'</option>'
				}
				$("#ListaGrupos").html(option);
		}
    }).fail(function(data){
		console.log(data);
	});
}
//Listar ultimo modulo
function Ult_modulo(){ 
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CrearModulos.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op  	 : "Ult_modulo",
			Grupo 	 : $("#ListaGrupos").val() 
		},
		async:false,
		success: function(data){ 
				for(var i=0; i<data.length; i++){
 				  $("#Ult_modulo").html('ultimo creado el '+data[i].ult); 
				}
 		}
    }).fail(function(data){
		console.log(data);
	});
} 
function EliminarModulo(){
  
   $.ajax({     
   		  url: "../models/CrearModulos.php",
			global: false,
			type: "POST",
			data : ({op:"EliminarModulo",id:$("#IdModulo").val()}),
			dataType: "html",
			async:false,
			success: function(data)
			{console.log(data);
			  if(data>0){
				  if(data==1){
					  alert("Se elimino correctamente!!!");
					  CargarModulos();
					  Limpiar();
				  }else{
					   alert("No se puede eliminar este Modulo porque esta asociado a un registro!! ");  
				  }
			  }else{
				   alert("No se puedo eliminar el permisos!! ");  
			  }
			}
   }); 	
}


//funcion que limpia el form
function Limpiar(){
  $("#IdPermiso").val("");
  $("#TxtTitulo").val("");
  $("#TxtDescripcion").val("");	
  $("#NombreArchivo").val("");	
  $("#Numero").val("");	 
  $("#SpanButtonText").text("Guardar");
  $("#TxtTitulo").focus();	
}
//funcion qeu hace tab con el ENTER
function enter2tab(e) 
{
 if (e.keyCode == 13) 
 {
  cb = parseInt($(this).attr('tabindex'));
  if ($(':input[tabindex=\'' + (cb + 1) + '\']') != null) 
  {
   $(':input[tabindex=\'' + (cb + 1) + '\']').focus();
   $(':input[tabindex=\'' + (cb + 1) + '\']').select();
   e.preventDefault();
   return false;
  }
 }
} 
//*******************************/
//FUNCION QUE VALIDA LOS DATOS ANTES DE INSERTARLOS
function ValidarCampos(){
   sw=true;	
  if($.trim($("#TxtTitulo").val())==""){sw=false;alert("No se ha digitado un Titulo!");return false;}
  if($.trim($("#TxtDescripcion").val())==""){sw=false;alert("No se Ha digitado una Descripcion!!");return false;}	
  if($.trim($("#NombreArchivo").val())==""){sw=false;alert("No se Ha escrito el nombre del archivo!!");return false;}	
  if($.trim($("#Numero").val())==""){sw=false;alert("No se Ha digitado el numero del modulo!!");return false;}	
  //if($.trim($("#icono").val())==""){sw=false;alert("Por favor subir el icono!!");return false;}	
  return sw; 
}
//funcion que filtra un permiso x medio de descripcion o titulo
function FiltrarDatos(){
  
  cadena=$.trim($("#TxtFiltro").val());
	
   $("#TbPermisos tr:gt(0)").each(function(index, element) {
       txt1=$(this).find("td").eq(1).html();
	   txt2=$(this).find("td").eq(2).html();
	   id  =$(this).find("td").eq(0).html();
	   //alert(txt1);
	 
	   if(txt2.indexOf(cadena)!=-1  || txt1.indexOf(cadena)!=-1 ){
		   $(this).show();
	   }else{
		   $(this).hide();   
	   }

    });
	 //valido si la tabla quedo sin registros

}



$(document).ready(function(e) {
	
	ListarGrupos();
	CargarModulos();
	Ult_modulo();
//Eventos 
$("#btnGuardar").click(function(){
   if(ValidarCampos()){
	   EnviarModulo();
   }
});
$("#btnEliminar").click(function(){
   if(ValidarCampos()){
	   EliminarModulo();
	Ult_modulo();
   }
});
//carga de funciones	
 //CargarPermisosG();
 // 
	/*
 	tb = $('input,select');
	if ($.browser.mozilla) 
	{$(tb).keypress(enter2tab);
	} 
	else {$(tb).keydown(enter2tab);}

//funcion keyup
$("#TxtFiltro").keyup(function(){
	 dato=$.trim($(this).val());
	 if(dato!=""){
		 FiltrarDatos();
	 }else{
		$("#TbPermisos tr:gt(0)").show();
	 }
});
 
 

 
$("#btnEliminar").click(function(){
	
	if($("#IdPermiso").val()>0){
		EliminarPermiso($("#IdPermiso").val());
	}else{
	     alert("Debe cargar un Permiso!!");	
	}
});
 
$("#btnNuevo").click(Limpiar);	
	$("#TbGeneral").height($(document).height()-100);*/
});