// JavaScript Document
//funcion que carga los Permisos
function CargarPermisosG(){
	
	$.ajax({     
		  url: "../models/CrearPermisos.php",
			global: false,
			type: "POST",
			data : ({op:"1",dato:0}),
			dataType: "json",
			async:true,
			success: function(data)
			{   
			   var tb="";
			   $("#TbPermisos tr:gt(0)").remove();
               for(var i=0;i<data.length;i++){
				  cadena=data[i];
				  tb+="<tr onclick='CargarPermisoFrom("+cadena.ID+")'>"+ 
				         "<td>"+cadena.ID+"</td>"+
						 "<td>"+cadena.TITULO+"</td>"+
						 "<td>"+cadena.DESCRIPCION+"</td>"+
					  "</tr>";
				  
			   }//for
			   $("#TbPermisos").append(tb); 
			}
		});	  	
}
//
function CargarPermisoFrom(id){
	
  $.ajax({     
   		  url: "../models/CrearPermisos.php",
			global: false,
			type: "POST",
			data : ({op:"1",dato:id}),
			dataType: "json",
			async:false,
			success: function(data)
			{ 
			  //alert(data); return false;  
			  for(var i=0;i<data.length;i++){
				  var datos=data[i];
				  $("#IdPermiso").val(datos.ID);
				  $("#TxtTitulo").val(datos.TITULO);
				  $("#TxtDescripcion").val(datos.DESCRIPCION);
				  $("#SpanButtonText").text("Actualizar");
			  }
			}
   });
}
//FUNCION QUE GUARDA UN PERMISO  LO ACTUALIZA
function EnviarPermiso(){
 //valido si se debe guardar o eliminar
 if($("#IdPermiso").val()>0){
	 opc="3";
	 t="Actualizado!!";
 }else{
	 opc="2"; 
	 t="Guardado!!";
 }
	var Titulo     =$("#TxtTitulo").val();
	var Descripcion=$("#TxtDescripcion").val();  
	var IdPer      =$("#IdPermiso").val();
	
	  $.ajax({     
   		  url: "../models/CrearPermisos.php",
			global: false,
			type: "POST",
			data : ({op:opc,Titulo:Titulo,Descripcion:Descripcion,IdPer:IdPer}),
			dataType: "json",
			async:false,
			success: function(data)
			{  
			    if(data>0){
					alert("Registro "+t);
					CargarPermisosG();
					if(opc==3){
						Limpiar();
					}
				}
			}
	  });
}
//
function EliminarPermiso(){
  
   $.ajax({     
   		  url: "../models/CrearPermisos.php",
			global: false,
			type: "POST",
			data : ({op:"4",id:$("#IdPermiso").val()}),
			dataType: "html",
			async:false,
			success: function(data)
			{
			  if(data>0){
				  if(data==1){
					  alert("Se elimino correctamente!!!");
					  CargarPermisosG();
					  Limpiar();
				  }else{
					   alert("No se puede eliminar este Permiso porque esta asociado a un registro!! ");  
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
//carga de funciones	
 CargarPermisosG();
 // 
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
 
 
//EVENTOS CLICK
$("#btnGuardar").click(function(){
   if(ValidarCampos()){
	   EnviarPermiso();
   }
});
/***/
$("#btnEliminar").click(function(){
	
	if($("#IdPermiso").val()>0){
		EliminarPermiso($("#IdPermiso").val());
	}else{
	     alert("Debe cargar un Permiso!!");	
	}
});
/***/
$("#btnNuevo").click(Limpiar);	
	$("#TbGeneral").height($(document).height()-100);
});