function ObtenerFecha(){
	$.ajax({     
		  url: "../models/Encuesta.php",
			global: false,
			type: "POST",
			data : ({ op:'Fecha',
			          
					}),
			dataType: "html",
			async:false,
			success: function(data)
			{
				$("#TxtFechaEnt").val(data);
			}
	});
}


function Limpiar(){
	
 $("#IdEnc").val("");
 $("#IdCli").val("");
 $("#TxtNit").val("");
 $("#TxtEstado").val("No Encuestado");
 $("#TxtCliente").val("");
 $("#TxtRazonSocial").val("");
 $("#Txtrte_legal").val("");
 $("#TxtRealizaEncuesta").val("");
 $("#SlcEstado option[value='N']").attr("selected","selected")	;
 $(".DivCheckBox").removeClass("DivCheckBoxTrue");
 $("#DvChkModReg2").addClass("DivCheckBoxTrue");
 $("#DvChkModReg4").addClass("DivCheckBoxTrue");
 $("#DvChkModReg6").addClass("DivCheckBoxTrue");
 $("#DvChkModReg8").addClass("DivCheckBoxTrue");
 $('#TxtFActaSen').attr({  value: '' });
 $('#TxtFEncuesta').attr({ value: '' });
 $('#TxtFoto').attr({      value: '' });
 $('#TxtFActaComp').attr({ value: '' });
 $("#div1").removeClass("DocUpLoad");
 $("#div2").removeClass("DocUpLoad");
 $("#div3").removeClass("DocUpLoad");
 $("#div4").removeClass("DocUpLoad");
 $("#btnSubirAll").hide();
 $("#btnAnular").hide();
 $("#SpanBtnGuardar").text("Guardar");
 $("#tabs").tabs('disable','#encuesta');
 $("#IdEncForm").val("");
 $("#TxtCliente").focus();
}

function limpiarEncuestForm(){
	
	$("#TxtEstablecimiento").val("");	
	$("#TxtmuniBarrio").val("");	
	$("#TxtDireccion").val("");	
	$("#TxtTelefono").val("");
	$("#apertura").val("");		
	$("#Txtn_empleado").val("");
	$("#TxtPropietario").val("");
	$("#TxtNivelEduPro").val("");
	$("#Txtnomb_software").val("");
	$("#TxtRbleEstablecimiento").val("");
	$("#TxtNivelEduResp").val("");
    $("#Txtpcj_faltantes").val("");
	$("#Txtpcj_vencimientos").val("");
	$("#Txtpcj_precios").val("");
	$("#Txtpcj_descuadre").val("");
	$("#Txtpcj_margen").val("");
    $("#Txtpromediound").val("");
	$("#promedio_ven").val("");
    ObtenerFecha();
	$('#poseepc_no').attr("checked","checked");
	$('#acces_int_no').attr("checked","checked");
	$('#compras_m').attr("checked","checked");
	$('#inventario_m').attr("checked","checked");
	$('#software_no').attr("checked","checked");
	$('#labora_no').attr("checked","checked");
	$('#responsable_no').attr("checked","checked");
	$('#satisfaccion_n').attr("checked","checked");
	$('#contar_soft_si').attr("checked","checked");
    $('#domicilio_no').attr("checked","checked");
	$('#capacitacion_si').attr("checked","checked");
	$('#promedio_ven_5').attr("checked","checked");
	
}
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


function bloquearform(valor){
	
  $("#TxtCliente").attr("disabled",valor);
  $("#TxtRealizaEncuesta").attr("disabled",valor);	
  $("#Txtrte_legal").attr("disabled",valor);	
  $("#TxtCliente").attr("disabled",valor);	
  $("#DvChkModReg1").attr("disabled",valor);
  $("#DvChkModReg2").attr("disabled",valor);	
  $("#DvChkModReg3").attr("disabled",valor);	
  $("#DvChkModReg4").attr("disabled",valor);	
  $("#DvChkModReg5").attr("disabled",valor);	
  $("#DvChkModReg6").attr("disabled",valor);	
  $("#DvChkModReg7").attr("disabled",valor);	
  $("#DvChkModReg8").attr("disabled",valor);
  $("#TxtFActaSen").attr("disabled",valor);	
  $("#TxtFEncuesta").attr("disabled",valor);	
  $("#TxtFActaComp").attr("disabled",valor);	
  $("#TxtFoto").attr("disabled",valor);	
  $("#btnNuevo").attr("disabled",valor);
  $("#btnGuardar").attr("disabled",valor);	
  
	  //
	$("#TxtEstablecimiento").attr("disabled",valor);	
	$("#TxtmuniBarrio").attr("disabled",valor);	
	$("#TxtDireccion").attr("disabled",valor);	
	$("#TxtTelefono").attr("disabled",valor);	
	$("#Txtn_empleado").attr("disabled",valor);
	$("#TxtPropietario").attr("disabled",valor);
	$("#TxtNivelEduPro").attr("disabled",valor);
	$('input:radio[name=labora]').attr("disabled",valor);
	$('input:radio[name=responsable]').attr("disabled",valor);
	$("#TxtRbleEstablecimiento").attr("disabled",valor);
	$("#TxtNivelEduResp").attr("disabled",valor);
	$('input:radio[name=poseepc]').attr("disabled",valor);
	$('input:radio[name=acces_int]').attr("disabled",valor);
	$('input:radio[name=compras]').attr("disabled",valor);
	$('input:radio[name=inventario]').attr("disabled",valor);
	$('input:radio[name=software]').attr("disabled",valor);
	$("#Txtnomb_software").attr("disabled",valor);
	$('input:radio[name=satisfaccion]').attr("disabled",valor);
	$('input:radio[name=contar_soft]').attr("disabled",valor);
	$("#Txtpcj_faltantes").attr("disabled",valor);
	$("#Txtpcj_vencimientos").attr("disabled",valor);
	$("#Txtpcj_precios").attr("disabled",valor);
	$("#Txtpcj_descuadre").attr("disabled",valor);
	$("#Txtpcj_margen").attr("disabled",valor);
	$("#Txtpromediound").attr("disabled",valor);
	$("#promedio_ven").attr("disabled",valor);
	$('input:radio[name=domicilio]').attr("disabled",valor);
	$("#TxtFechaEnt").attr("disabled",valor);
	event.preventDefault();
  
}

function desbloquearform(){
	
}


function GuardarEncuesta(){
	
 //realizo encuesta
 if($("#DvChkModReg1").attr("class").indexOf("DivCheckBoxTrue")!=-1){
	r_encuesta=1; 
 }else{
	r_encuesta=0; 
 }
 //sencibilizacion proyecto
  if($("#DvChkModReg3").attr("class").indexOf("DivCheckBoxTrue")!=-1){
	s_proyecto=1; 
 }else{
	s_proyecto=0; 
 }
  //acta compromiso
  if($("#DvChkModReg5").attr("class").indexOf("DivCheckBoxTrue")!=-1){
	a_compromiso=1; 
 }else{
	a_compromiso=0; 
 }
   //material didactico
  if($("#DvChkModReg7").attr("class").indexOf("DivCheckBoxTrue")!=-1){
	m_didactico=1; 
 }else{
	m_didactico=0; 
 }
 if($("#IdEnc").val()>0){
   op='Editar';
   desp='Actualizado !!';
 }else{
	 op='Guardar'; 
	 desp='Guardado !!';
 }


 $.ajax({     
		  url: "../models/Encuesta.php",
			global: false,
			type: "POST",
			beforeSend: function(){
				bloquearform(true);
			},
			data : ({ op:op,
			          IdEnc         :$("#IdEnc").val(),
					  IdCli     	:$("#IdCli").val(),
					  Encuestado  	:$("#TxtRealizaEncuesta").val(),
					  r_encuesta	:r_encuesta,
					  s_proyecto    :s_proyecto,
					  a_compromiso	:a_compromiso,
					  m_didactico	:m_didactico,
					  link_acta_s   :$("#TxtFActaSen").val(),
					  link_doc_enc  :$("#TxtFEncuesta").val(),
					  link_acta_comp:$("#TxtFActaComp").val(),
					  link_foto     :$("#TxtFoto").val(),
					  estado        :parseInt($("#SlcEstado").val()),
					  rte_legal     :$("#Txtrte_legal").val()
					}),
			dataType: "html",
			async:false,
			success: function(data,e)
			{
				if(data>0){
					$("#IdEnc").val(data);
					$("#TxtEstado").val("Encuestado");
					$("#SpanBtnGuardar").text("Editar");
					bloquearform(false);
					
					$("#tabs").tabs('enable','#encuesta');
					$("#tabs").tabs({active:1});
					// subo los archivos
					if(op=='Guardar'){
						
						// id de las cajas de texto dode esta la ruta de los archivos 
						idsfiles=new Array('TxtFActaSen','TxtFEncuesta','TxtFoto','TxtFActaComp');
						// posiciones que me indican que campo debo actualizar
						updates =new Array(1,2,3,4);
					
						// recorro los ids
					 	for(var i=0;i<idsfiles.length;i++){
						 //for
						  	var dato = document.getElementById(idsfiles[i]);
					  		var file = dato.files[0];
					   		var data = new FormData();
							    
						    data.append('archivo',file);			// archivos ruta
						    data.append('nit',$("#IdCli").val());	// nir del cliente
							data.append('op_up',updates[i]);		// opcion de campo actulizar
							data.append('id',$("#IdEnc").val());	// id de la tabla t_encuesta
							data.append('nomacrh',$("#"+idsfiles[i]).val()); //nombre real del archivo 
						   // DETERMINO EL SISTEMA OPERATIVO PARA SABER SI LA RUTA ES CON / O CON \
						   var navInfo = window.navigator.appVersion.toLowerCase();// determino el s.o.
						   if(navInfo.indexOf('win') != -1)
							{
								so = "w";//windows
							}
							else if(navInfo.indexOf('linux') != -1)
							{
								so = 'l';// linux
							}	
							data.append('so',so);	
					        var url = "../models/Upload.php";
						  
								$.ajax({
										url:url,
										type:"POST",
										beforeSend: function(){
											$("#div"+(i+1)).removeClass("DocUpLoad");
											 $("#div"+(i+1)).addClass("loader");
										},
										contentType:false,
										data : data ,
										processData:false,
										cache:false,
										async:false,
										success: function(data)
										{  
										  //alert(data);
										   if(data>0){
											  $("#div"+(i+1)).removeClass("loader");
											  $("#div"+(i+1)).addClass("DocUpLoad");
										   }else{
											   $("#div"+(i+1)).removeClass("loader");
										       $("#div"+(i+1)).removeClass("DocUpLoad");
											   return false;
										   }
										}
							     });//ajax
								
					     }//for
						 if(op=='Guardar'){
							  alert("Registro Guardado!");
							  limpiarEncuestForm();
							  //$("#TxtEstablecimiento").focus();
						 }else{
							 alert("Registro Actualizado!"); 
						 }
						 
					}// guardar
				}//si data mayor 0 
				else{
				    bloquearform(false);	
				}
			}//data
 });// ajax insert
}
function subirArchivo(ob){
	obj=$(ob);
	idtxt=obj.attr("id");
	idenc=$("#IdEnc").val();
	 switch (idtxt){
		 case 'TxtFActaSen':
		   op_up=1;
		 break; 
		 case 'TxtFEncuesta':
		    op_up=2;
		 break;
		 case 'TxtFoto':
		    op_up=3;
		 break;
		 case 'TxtFActaComp':
		    op_up=4;
		 break;
	 }
	 if(idenc>0){
		
		// id de las cajas de texto dode esta la ruta de los archivos 
		idsfiles=new Array('TxtFActaSen','TxtFEncuesta','TxtFoto','TxtFActaComp');
		// posiciones que me indican que campo debo actualizar
		updates =new Array(1,2,3,4);
		// recorro los ids
	
			var dato = document.getElementById(idtxt);
			var file = dato.files[0];
			var data = new FormData();
								
			data.append('archivo',file);			// archivos ruta
			data.append('nit',$("#IdCli").val());	// nir del cliente
			data.append('op_up',op_up);		// opcion de campo actulizar
			data.append('id',$("#IdEnc").val());	// id de la tabla t_encuesta
			data.append('nomacrh',$("#"+idtxt).val()); //nombre real del archivo 
		   // DETERMINO EL SISTEMA OPERATIVO PARA SABER SI LA RUTA ES CON / O CON \
		   var navInfo = window.navigator.appVersion.toLowerCase();// determino el s.o.
		   if(navInfo.indexOf('win') != -1)
			{
				so = "w";//windows
			}
			else if(navInfo.indexOf('linux') != -1)
				{
					so = 'l';// linux
				}	
		  data.append('so',so);	
		  var url = "../models/Upload.php";

			$.ajax({
					url:url,
					type:"POST",
					beforeSend: function(){
					   
					   $("#div"+op_up).removeClass("DocUpLoad");
					   $("#div"+op_up).addClass("loader");
					},
					contentType:false,
					data : data ,
					processData:false,
					cache:false,
					async:false,
					success: function(data)
					{// alert(data);
					   if(data>0){
						  $("#div"+op_up).removeClass("loader");
						  $("#div"+op_up).addClass("DocUpLoad");
					   }else{
						    $("#div"+op_up).removeClass("loader");
						    $("#div"+op_up).removeClass("DocUpLoad");
						    return false;  
					   }
					}
			 });//ajax
	
   }
}



function validarNombre(){
 
  nombre=$.trim($("#TxtRealizaEncuesta").val());
  nombre=nombre.split(" ");
  //alert(nombre[0]+'   '+nombre[1]+'   '+nombre[2]+'   '+nombre[3]);
  newcadena=" ";
  if(nombre.length>1){
	 for(var i=0; i<nombre.length;i++){
		  tmp=nombre[i];
		  if(tmp==""){
			nombre.splice(i,1);
		  }  
	  }	  
  }

}
function validarInfo(){
   sw=true;
  //valido que alla un encuestado
 
   if($("#Txtrte_legal").val()=="" /*|| validarNombre()*/){
	  sw=false;
	  msj="Debe digitar el nombre del representante legal!";
	  idf= "Txtrte_legal";
	  alert(msj);
	  $("#"+idf).focus()
	return false;
  }
   if($("#TxtRealizaEncuesta").val()=="" /*|| validarNombre()*/){
	 sw=false;
	 msj="Debe digitar el nombre de la persona que esta encuestando!";
	 idf= "TxtRealizaEncuesta";
	 alert(msj);
	 $("#"+idf).focus()
	return false;
  }

return sw;
}



function uploadAjax(id)
{
   var dato = document.getElementById(id);
   var file = dato.files[0];
   var data = new FormData();
	data.append('archivo',file);
    data.append('nit',$("#IdCli").val());
var url = "../models/Upload.php";
$.ajax({
        url:url,
        type:"POST",
        contentType:false,
        data : data ,
        processData:false,
        cache:false,
		success: function(data)
		{
		//salert(data);
			if(data=="true")
			{
				
				switch (id){
					case 'TxtFActaSen':
					    $("#divTxtFActaSen_up").addClass("DocUpLoad");
					break;
					case 'TxtFEncuesta':
					    $("#divTxtFEncuesta_up").addClass("DocUpLoad");
					break;
					case 'TxtFoto':
				    	$("#divTxtFoto_up").addClass("DocUpLoad");
					break;
					case 'TxtFActaComp':
					    $("#divTxtFActaComp_up").addClass("DocUpLoad");
					break;
				}//swicth
			  
			}//data==true
		}
	   });
}
//

// funcion que guarda la encuesta
function GuardarFormularioEncuesta(op){
 codigo_sap    =$("#IdCli").val();
 id_t_encuenta =$("#IdEnc").val();	
 idEncForm     =$("#IdEncForm").val();
 if(idEncForm>0){
	//op='update';
	 process=' Actualizar ';
 }else{
	 //op='EncuestaForm';
	 process=' Guardar ';
 }
	if(codigo_sap!=''){
		
		if(id_t_encuenta>0){
			
			 encuestado    = $("#TxtEstablecimiento").val();	    // establecimiento
			 if(encuestado==''){
				 encuestado='';
			 }
			 municipio     =$("#TxtmuniBarrio").val();          // municipio
			 if(municipio==''){
				 municipio='';
			 }
			 direccion     =$("#TxtDireccion").val();       // direccion
			 if(direccion==''){
				 direccion='';
			 }
			 telefono      =$("#TxtTelefono").val();        // TxtTelefono
			 if(telefono==''){
				 telefono='';
			 }
			 apertura      =$("#apertura").val();
			 if(apertura==''){
				 apertura='';
			 }
			 n_empleados   =$("#Txtn_empleado").val();
			 if(n_empleados==''){
				 n_empleados='';
			 }
			 nombrepro     =$("#TxtPropietario").val();
			 if(nombrepro==''){
				 nombrepro='';
			 }
			 nivelpropi    =$("#TxtNivelEduPro").val();
			 if(nivelpropi==''){
			   nivelpropi='';
			 }
			 labora        =$('input:radio[name=labora]:checked').val();
			 responsable   =$('input:radio[name=responsable]:checked').val();
			 nomrespon     =$("#TxtRbleEstablecimiento").val();
			 if(nomrespon==''){
				 nomrespon='';
			 }
			 nivel_resp    =$("#TxtNivelEduResp").val();
			 if(nivel_resp==''){
			   nivel_resp='';
			 }
			 posee_pc      =$('input:radio[name=poseepc]:checked').val();
			 acceso_int    =$('input:radio[name=acces_int]:checked').val();
			 compras       =$('input:radio[name=compras]:checked').val();
			 inventario    =$('input:radio[name=inventario]:checked').val();
			 posee_software=$('input:radio[name=software]:checked').val();
			 nombre_software=$("#Txtnomb_software").val();
			 if(nombre_software==''){
			   nombre_software='';
			 }
			 nivel_satisfacion =$('input:radio[name=satisfaccion]:checked').val();
			 contar_software   =$('input:radio[name=contar_soft]:checked').val();
			 pcj_faltantes     =$("#Txtpcj_faltantes").val();
			 if(pcj_faltantes==''){
				 pcj_faltantes='';
			 }
			 pcj_vencimiento   =$("#Txtpcj_vencimientos").val();
			 if(pcj_vencimiento==''){
				 pcj_vencimiento='';
			 }
			 pcj_competitividad=$("#Txtpcj_precios").val();
			 if(pcj_competitividad==''){
				 pcj_competitividad='';
			 }
			 pcj_descuadre     =$("#Txtpcj_descuadre").val();
			 if(pcj_descuadre==''){
				 pcj_descuadre='';
			 }
			 pcj_margen        =$("#Txtpcj_margen").val();
			 if(pcj_margen==''){
				 pcj_margen='';
			 }
			 promediound       =$("#Txtpromediound").val();
			 if(promediound==''){
				 promediound='0';
			 }
			 promedio_ventas   =$('input:radio[name=promedio_ven]:checked').val();
			 domicilio         =$('input:radio[name=domicilio]:checked').val();
			 fecha             =$("#TxtFechaEnt").val();	
			 capacitacion=$('input:radio[name=capacitacion]:checked').val();
			 
			 
				   $.ajax({     
						  url: "../models/Encuesta.php",
							global: false,
							type: "POST",
							beforeSend: function(e){
								bloquearform(true);
							},
							data : ({ op:op,
							             idencfrom     :$("#IdEncForm").val(),
										 codigo_sap    :codigo_sap,
										 id_t_encuenta :id_t_encuenta,
									     encuestado    :encuestado,
										 municipio     :municipio,
										 direccion     :direccion,
										 telefono      :telefono,
										 apertura      :apertura,
										 n_empleados   :n_empleados,
										 nombrepro     :nombrepro,
										 nivelpropi    :nivelpropi,
										 labora        :labora,
										 responsable   :responsable,
										 nomrespon     :nomrespon,
										 nivel_resp    :nivel_resp,
										 posee_pc      :posee_pc,
										 acceso_int    :acceso_int,
										 compras       :compras,
										 inventario    :inventario,
										 posee_software:posee_software,
										 nombre_software:nombre_software,
										 nivel_satisfacion :nivel_satisfacion,
										 contar_software   :contar_software,
										 pcj_faltantes     :pcj_faltantes,
										 pcj_vencimiento   :pcj_vencimiento,
										 pcj_competitividad:pcj_competitividad,
										 pcj_descuadre     :pcj_descuadre,
										 pcj_margen        :pcj_margen,
										 promediound       :promediound,
										 promedio_ventas   :promedio_ventas,
										 domicilio         :domicilio,
										 fecha             :fecha,
										 capacitacion      :capacitacion
									}),
							dataType: "html",
							async:false,
							success: function(data,e)
							
							{  
								   //$("#data").html(data);
								if(data>0){
									if(op=='EncuestaForm'){
										
									   $("#IdEncForm").val(data); 
									}
									bloquearform(false);
								}else{
								      //alert("Error al "+process+" la encuesta!");
									  bloquearform(false);	
								}
							}
				   });// ajax
			 
		}
	}
		 
}
//

$(function(){
//
if($("#encuesta").is(":visible")){
  $("#TxtEstablecimiento").focus();
	
}	
	
//	
$("input[type='radio']").change(function(){
  if($("#IdEncForm").val()>0){
	  GuardarFormularioEncuesta('update');
  } 	
});

//
  $(".out").focusout(function(){
	vlr=$(this).val();
	tmp=$.trim($("#tmp_vlr").val());
	id =$("#IdEncForm").val();
	if(id>0){
		if(tmp!=vlr){
			GuardarFormularioEncuesta('update');
		}
	}else{
		  if($.trim(vlr)){
			  GuardarFormularioEncuesta('EncuestaForm');
		  }
		
	}
  });
  
  $(".out").focus(function(){
	$("#tmp_vlr").val("");  
	$("#tmp_vlr").val($.trim($(this).val()));
  });
//fecha
 $('#TxtFechaEnt').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 width:100,
		 heigth:100
 });	
	
//opcion
$("#responsable_si").click(function(){
	
	$("#TxtRbleEstablecimiento").attr("readonly","readonly");
	$("#TxtNivelEduResp").attr("readonly","readonly");
	
});
$("#responsable_no").click(function(){
	
	$("#TxtRbleEstablecimiento").attr("readonly",false);
	$("#TxtNivelEduResp").attr("readonly",false);
	
});
	
$("#software_si").click(function(){
	$("#Txtnomb_software").attr("readonly",false);
});	

$("#software_no").click(function(){
	$("#Txtnomb_software").attr("readonly","readonly");
});
   ObtenerFecha();						   
  /* tab como enter*/
  tb = $('input,select');
  if ($.browser.mozilla) 
  {
	  $(tb).keypress(enter2tab);
  } 
  else {$(tb).keydown(enter2tab);}
  /* tab como enter*/ 

$("#tabs").tabs();	
$("#tabs").tabs('disable','#encuesta');		
//subida de archivos
$("#TxtFActaSen,#TxtFoto,#TxtFActaComp,#TxtFEncuesta").click(function(){
	if($("#IdCli").val()==""){
		alert("Debe cargar un cliente primero");
		$("#TxtCliente").focus();
		return false;
	}
});


$(".DivCheckBox").click(function(){
 //
  id=$(this).attr("id");
  
  // REALIZO ENCUESTA
  if(id=="DvChkModReg1" || id=="DvChkModReg2"){
	  
	  if(id=="DvChkModReg1"){
		  $("#DvChkModReg2").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg1").addClass("DivCheckBoxTrue");
	  }else{
		  $("#DvChkModReg1").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg2").addClass("DivCheckBoxTrue");
	  }
  }
  // SENCIBILACION PROYECTO
  if(id=="DvChkModReg3" || id=="DvChkModReg4"){
	  if(id=="DvChkModReg3"){
		  $("#DvChkModReg4").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg3").addClass("DivCheckBoxTrue");
	  }else{
		  $("#DvChkModReg3").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg4").addClass("DivCheckBoxTrue");
	  }
  }
  
  // ACTA COMPROMISO
  if(id=="DvChkModReg5" || id=="DvChkModReg6"){
	  if(id=="DvChkModReg5"){
		  $("#DvChkModReg6").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg5").addClass("DivCheckBoxTrue");
	  }else{
		  $("#DvChkModReg5").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg6").addClass("DivCheckBoxTrue");
	  }
  }
  // ACTA COMPROMISO
  if(id=="DvChkModReg7" || id=="DvChkModReg8"){
	  if(id=="DvChkModReg7"){
		  $("#DvChkModReg8").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg7").addClass("DivCheckBoxTrue");
	  }else{
		  $("#DvChkModReg7").removeClass("DivCheckBoxTrue");
		  $("#DvChkModReg8").addClass("DivCheckBoxTrue");
	  }
  }
  
});  
//
$("#btnNuevo").click(function(){
 Limpiar();	
 limpiarEncuestForm();	
});  
//
$("#TxtCliente").autocomplete({
			       source : function(request,response) {
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/Encuesta.php",
						dataType: "json",
						data: {
							op  : "CargarClient",
							term: request.term
						},
						success: function(data){
							response(data); 
						}
					});
				},
			minLength: 3,
			search : function(){ },
			open   : function(){ },
			select : function(event, ui){
				 
				 Limpiar();
				 $("#IdCli").val(ui.item.CODIGO_SAP);
				 $("#TxtCliente").val(ui.item.NOMBRES);
				 $("#TxtRazonSocial").val(ui.item.CLIENTE);
				 $("#TxtNit").val(ui.item.NIT+'-'+ui.item.NIT_DIGITO);
				 limpiarEncuestForm();
				 
				 //VERIFICO SI TIENE RELACION CON LA TABLA DE ENCUESTA
				 if(ui.item.ID_ENC>0){
					 
					 $("#TxtFEncuesta option[value='1']").attr("selected","selected");
					 $("#TxtRealizaEncuesta").val(ui.item.ENCUESTADO);
					 $("#IdEnc").val(ui.item.ID_ENC);
					 $("#TxtEstado").val(ui.item.ESTADO);
					 $("#Txtrte_legal").val(ui.item.REPRESENTANTE_LEGAL);
					 $("#btnAnular").show();
					 $("#btnSubirAll").show();
					 //REALIZO ENCUESTA
					
					 if($.trim(ui.item.R_ENCUESTA)==1){
						 $("#DvChkModReg1").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg2").removeClass("DivCheckBoxTrue");
					 }else{
						 $("#DvChkModReg2").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg1").removeClass("DivCheckBoxTrue");					 }
					 //SENCIBILIZACION PROYECTO
					
					 if($.trim(ui.item.S_PROYECTO)==1){
						 $("#DvChkModReg3").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg4").removeClass("DivCheckBoxTrue");
					 }else{
						 $("#DvChkModReg4").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg3").removeClass("DivCheckBoxTrue"); 
					 }
					 //ACTA DE COMPROMISO
					 if($.trim(ui.item.A_COMPROMISO)==1){
						 $("#DvChkModReg5").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg6").removeClass("DivCheckBoxTrue");
					 }else{
						 $("#DvChkModReg6").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg5").removeClass("DivCheckBoxTrue");						 
					 }
					 //MATERIAL DIDACTICO
					 if($.trim(ui.item.M_DIDACTICO)==1){
						 $("#DvChkModReg7").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg8").removeClass("DivCheckBoxTrue");						 
					 }else{
						 $("#DvChkModReg8").addClass("DivCheckBoxTrue");
						 $("#DvChkModReg7").removeClass("DivCheckBoxTrue");						 
					 }
					
					 // Acta Sencibilizacion
					 cont=0;
					 if($.trim(ui.item.LINK_ACTA_S)!=""){
						
						  $("#div1").addClass("DocUpLoad");
						  cont++;
					 }
					 //Encuesta
					 
					 if($.trim(ui.item.LINK_DOC_ENC)!=""){
						 //$("#TxtFEncuesta").attr({value:ui.item.LINK_DOC_ENC});
						 $("#div2").addClass("DocUpLoad"); 
						 cont++;
					 }
					 //Foto Visita
				
					 if($.trim(ui.item.LINK_FOTO)!=""){
						//$("#TxtFoto").val(ui.item.LINK_FOTO);
						$("#div3").addClass("DocUpLoad"); 
						cont++;
					 }
					 //Acta Compromiso
					  
					 if($.trim(ui.item.LINK_ACTA_COMP)!=""){
						// $("#TxtFActaComp").val(ui.item.LINK_ACTA_COMP);
						 $("#div4").addClass("DocUpLoad"); 
						 cont++;
					 }
				     $("#tabs").tabs('enable','#encuesta');
					 
				 }// ID T_ENC >0
				 // CARGO LO E LA ENCUESTA
				 if(ui.item.ID_ENCUESTA_FROM>0){
					 
					 //id
					 $("#IdEncForm").val(ui.item.ID_ENCUESTA_FROM);
					 // FECHA
					 $("#TxtFechaEnt").val(ui.item.FECHA);
					 //establecimiento
					 $("#TxtEstablecimiento").val(ui.item.ESTABLECIMIENTO);
					 //municipio/barrio
					 $("#TxtmuniBarrio").val(ui.item.MUNICIPIO_BARRIO);
					 //direccion
					 $("#TxtDireccion").val(ui.item.DIRECCION);
					 //telefono
					 $("#TxtTelefono").val(ui.item.TELEFONO);
					 //AÑO APERTURA
					 $("#apertura").val(ui.item.ANIO_APERTURA);
					 //numero de empleados
					 $("#Txtn_empleado").val(ui.item.N_EMPLEADOS);
					 //NOMBRE PROPIETARIO
					 $("#TxtPropietario").val(ui.item.NOMBRE_PROPIETARIO);
					 //NIVEL DE EDUCACION
					 $("#TxtNivelEduPro").val(ui.item.NIVEL_EDUCACION_PROPI);
					 // si la bora en el establecimiento
					
					 if(ui.item.LABORA_ESTABLECIMIENTO>0){
						$("#labora_si").attr("checked","checked"); 
					 }else{
						 $("#labora_no").attr("checked","checked");
					 }
					 //
					 if(ui.item.ES_REPONSABLE_EST==0){
						 
						$("#responsable_no").attr("checked","checked"); 
						//responsable
					    $("#TxtRbleEstablecimiento").val(ui.item.RESPONSABLE_EST);
					    //nivel educacion responsable
					    $("#TxtNivelEduResp").val(ui.item.NIVEL_EDUCACION_RESP);
						//limpio los campos
						$("#TxtRbleEstablecimiento").attr("readonly",false);
						$("#TxtNivelEduResp").attr("readonly",false);
					 }else{
						 $("#responsable_si").attr("checked","checked");
						 $("#TxtRbleEstablecimiento").attr("readonly","readonly");
						 $("#TxtNivelEduResp").attr("readonly","readonly");
						 //responsable
					     $("#TxtRbleEstablecimiento").val("");
					     //nivel educacion responsable
					     $("#TxtNivelEduResp").val("");
					 }

					 //posee computador
					 if(ui.item.POSEE_PC>0){
						$("#poseepc_si").attr("checked","checked"); 
					 }else{
						 $("#poseepc_no").attr("checked","checked");
					 }
					 //tiene acceso a internet
					if(ui.item.ACCESO_INTERNET>0){
						$("#acces_int_si").attr("checked","checked"); 
					 }else{
						 $("#acces_int_no").attr("checked","checked");
					 } 
					 //realizar compras 
					 if($.trim(ui.item.COMPRAS) == 'm'){
						$("#compras_m").attr("checked","checked"); 
					 }else{
						 $("#compras_s").attr("checked","checked");
					 } 
					 // realiza inventario
					 if($.trim(ui.item.INVENTARIO) == 'm'){
						$("#inventario_m").attr("checked","checked"); 
					 }else{
						 $("#inventario_s").attr("checked","checked");
					 } 
					 // posee software
					 if($.trim(ui.item.POSEE_SOFTWARE)>0){
						$("#software_si").attr("checked","checked");
						$("#Txtnomb_software").attr("readonly","");
						$("#Txtnomb_software").val(ui.item.NOMBRE_SOFTWARE);
					 }else{
						 $("#software_no").attr("checked","checked");
						 $("#Txtnomb_software").val("");
						 $("#Txtnomb_software").attr("readonly","readonly");
					 } 
					 //en case de tener 
					 switch ($.trim(ui.item.NIVEL_SATISFACCION)){
						case 'i':
						   $("#satisfaccion_i").attr("checked","checked");
						break;
						case 'n':
						  $("#satisfaccion_n").attr("checked","checked");
						break;
						case 'm':
						  $("#satisfaccion_m").attr("checked","checked");
						break; 
					 }
					 //contar con un software
					 if(ui.item.CONTAR_SOFTWARE>0){
						 $("#contar_soft_si").attr("checked","checked");
					 }else{
						 $("#contar_soft_no").attr("checked","checked");
					 }
					 //pcj ventas per por faltantes
					 $("#Txtpcj_faltantes").val(ui.item.PCJ_FALTANTES);
					 $("#Txtpcj_vencimientos").val(ui.item.PCJ_VENCIMIENTO);
					 $("#Txtpcj_precios").val(ui.item.PCJ_COMPETITIVIDAD);
					 $("#Txtpcj_descuadre").val(ui.item.PCJ_DESCUADRE);
					 $("#Txtpcj_margen").val(ui.item.PCJ_MARGEN);
					 //
					 $("#Txtpromediound").val(ui.item.PROMEDIO_UND);
					 //
					 
					 switch ($.trim(ui.item.PROMEDIO_VENTAS)){
						  case '5':
						     $("#promedio_ven_5").attr("checked","checked");
						  break;
						  case '5-1':
						     $("#promedio_ven_5-1").attr("checked","checked");
						  break;
						  case '1-2':
						     $("#promedio_ven_1-2").attr("checked","checked");
						  break;
						  case '2':
						     $("#promedio_ven_2").attr("checked","checked");
						  break;
						 
					 }//swict
					 // presta domicilio
					 if(ui.item.DOCIMILIO>0){
						 $("#domicilio_si").attr("checked","checked");
					 }else{
						 $("#domicilio_no").attr("checked","checked");
					 }
					 //participar en capacitaciones
					 if(ui.item.PARTICIPAR_CAPACITACION>0){
						 $("#capacitacion_si").attr("checked","checked");
					 }else{
						 $("#capacitacion_no").attr("checked","checked");
					 }

				 }
				 
				 
				 else{
					   $("#tabs").tabs('disable','#encuesta');
				 }
				 $("#Txtrte_legal").focus();
				 // event.preventDefault(); 
			}//DATA
});

//CUANDO LE DOI CLICK EN GUARDAR
$("#btnGuardar").click(function(){
	id=$("#IdCli").val();
	
	if(id!=""){
		if(validarInfo()){
			
			GuardarEncuesta();
		}
	}else{
	   alert("Debe Cargar un Cliente!!");
	   $("#TxtCliente").val("");
	   $("#TxtCliente").focus();	
	}
});



			
});