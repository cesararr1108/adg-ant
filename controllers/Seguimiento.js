// JavaScript Document
function cargar_datos(){
 
  fecha_ini  =$("#TxtFechIni").val();
  fecha_final=$("#TxtFechFin").val();
  des        =$.trim($("#TxtFiltro").val());
  zona       =$("#SlcEstadosProc").val();
  realizo_encuesta    =0;
  sencibilizacion     =0;
  acta_compromiso     =0;
  material_didactico  =0;
  
  //
  up_a_sencibilizacion=0;
  up_foto             =0;
  up_doc_encuesta     =0;
  up_a_compromiso     =0;
  
  if($("#realizo_encuesta").is(":checked"))  {realizo_encuesta  =1;}
  if($("#sencibilizacion").is(":checked"))   {sencibilizacion   =1;}
  if($("#acta_compromiso").is(":checked"))   {acta_compromiso   =1;}
  if($("#material_didactico").is(":checked")){material_didactico=1;}
  //
  if($("#up_a_sencibilizacion").is(":checked"))  {up_a_sencibilizacion =1;}
  if($("#up_foto").is(":checked"))               {up_foto              =1;}
  if($("#up_doc_encuesta").is(":checked"))       {up_doc_encuesta      =1;}
  if($("#up_a_compromiso").is(":checked"))       {up_a_compromiso      =1;}
  alert("asdasdasdas");
  $.ajax({     
		  url: "../models/Encuesta.php",
			global: false,
			type: "POST",
			data : ({ op:'en',
			          fecha_ini  :fecha_ini,
			          fecha_final:fecha_final,
			          des:des,
					  zona:zona,
					  realizo_encuesta  :realizo_encuesta,
					  sencibilizacion   :sencibilizacion,
					  acta_compromiso   :acta_compromiso,
					  material_didactico:material_didactico,
					  up_a_sencibilizacion:up_a_sencibilizacion,
					  up_foto:up_foto,
					  up_doc_encuesta:up_doc_encuesta,
					  up_a_compromiso:up_a_compromiso
					}),
			dataType: "json",
			async:false,
			success: function(data)
			{  // alert(data); return false;
				if(data.length>0){
					
					tb='<table style="width:1900px" border="0" class="form" align="center">'+
					      '<thead>'+
						      '<th>Nit</th>'+
						 	 '<th>Cliente</th>'+
							 '<th>Telefono</th>'+
							 '<th>Representante</th>'+
							 '<th>R. Encuesta</th>'+
							 '<th>A. Sencibilizacion</th>'+
							 '<th>A. Compromiso</th>'+
							 '<th>M. Didactico</th>'+
							 '<th>Subio A. Senci.</th>'+
							 '<th>Subio A. Comp.</th>'+
							 '<th>Subio Encuesta</th>'+
							 '<th>Subio Foto</th>'+
							 '<th>Digito. Encuesta</th>'+
							 '<th>Fecha</th>'+
							'<thead>';
					d_encuesta=0;
					s_senci   =0;
					s_comp    =0;
					s_encuesta=0;
					s_foto    =0;
					total_reg=0;
					n_d_encuesta=0;
					completos=0;
					meta=1000;
					pcj_cumplidos=0;
					pcj_dilig=0;
					for(var i=0;i<data.length;i++){
						dato=data[i];
						
						tb+='<tr class="sobre">'+
						       '<td>'+dato.NIT+'</td>'+
							   '<td>'+dato.CLIENTE+'</td>'+
							   '<td>'+dato.TELEFONO1+'</td>'+
							   '<td>'+dato.REPRESENTANTE_LEGAL+'</td>'+
							   '<td align="center" class="'+dato.SW_R_ENCUESTA+'">'+dato.SW_R_ENCUESTA+'</td>'+
							   '<td align="center" class="'+dato.SW_S_PROYECTO+'">'+dato.SW_S_PROYECTO+'</td>'+
							   '<td align="center" class="'+dato.SW_A_COMP+'">'+dato.SW_A_COMP+'</td>'+
							   '<td align="center" class="'+dato.SW_M_DIDAC+'">'+dato.SW_M_DIDAC+'</td>'+
							   '<td align="center" class="'+dato.ACTA_SENCIBILIZACION+'">'+dato.ACTA_SENCIBILIZACION+'</td>'+
							   '<td align="center" class="'+dato.ACTA_COMPROMISO+'">'+dato.ACTA_COMPROMISO+'</td>'+
							   '<td align="center" class="'+dato.ENCUESTA+'">'+dato.ENCUESTA+'</td>'+
							   '<td align="center" class="'+dato.FOTO+'">'+dato.FOTO+'</td>'+
							   '<td align="center" class="'+dato.ID_ED+'">'+dato.ID_ED+'</td>'+
							   '<td align="center" >'+dato.FECHA_CREACION+'</td>'+
							 '</tr>';
						if( dato.SW_R_ENCUESTA=='S' && 
							dato.SW_S_PROYECTO=='S' && 
							dato.SW_A_COMP=='S' && 
							dato.SW_M_DIDAC=='S' && 
							dato.ACTA_SENCIBILIZACION=='S' && 
							dato.ACTA_COMPROMISO=='S' && 
							dato.ENCUESTA=='S' && 
							dato.FOTO=='S' 
						  ){
							completos++;
						 }
							 
						if(dato.ID_ED=='Digitado'){d_encuesta++;}
						if(dato.ACTA_SENCIBILIZACION=='Digitado'){s_senci++;}
						if(dato.ACTA_COMPROMISO=='Digitado'){s_comp++;}
						if(dato.ENCUESTA=='Digitado'){s_encuesta++;}
						if(dato.FOTO=='Digitado'){s_foto++;}
						total_reg++;
						n_d_encuesta =total_reg-d_encuesta;
						
					}//for
					// calculo
					if(completos>0){
						 pcj_cumplidos=parseInt(( (completos/meta))*100);
					}
					if(total_reg>0){
						 pcj_dilig    =parseInt(((total_reg/meta))*100);
					}
					
					tb+='</table>';
					$("#resultados").html(tb);
					// coloco os resultados
					$("#total_reg").text(total_reg);
					$("#completos").text(completos);
					$("#pcj_cumplidos").text(pcj_cumplidos+"%");
					$("#pcj_dilig").text(pcj_dilig+"%");
					//
					$("#d_encuesta").text(d_encuesta);
					$("#n_d_encuesta").text(n_d_encuesta);
					$("#s_senci").text(s_senci);
					$("#s_comp").text(s_comp);
					$("#s_encuesta").text(s_encuesta);
					$("#s_foto").text(s_foto);
				}else{
				        $("#resultados").html("Sin resultados!!!");
					    $("#total_reg").text("");
						$("#completos").text("");
						$("#pcj_cumplidos").text("");
						$("#pcj_dilig").text("");
						//
						$("#d_encuesta").text("");
						$("#n_d_encuesta").text("");
						$("#s_senci").text("");
						$("#s_comp").text("");
						$("#s_encuesta").text("");
						$("#s_foto").text("");
					 
				}
			}
	});	
	
}

function ExportExcel(e){
	window.open('data:application/vnd.ms-excel;base64,' + $.base64.encode($("#resultados").html()));
    e.preventDefault(); 	
}

$(function(){

//FECHA INICIAL
 $('#TxtFechIni').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 width:100,
		 heigth:100
 });
 $("#TxtFechIni").datepicker('setDate', new Date());	
 //FECHA FINAL 
 $('#TxtFechFin').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 width:100,
		 heigth:100
 });	
$("#TxtFechFin").datepicker('setDate', new Date());

$("input[type='checkbox']").change(cargar_datos);
$("#SlcEstadosProc").change(cargar_datos);
cargar_datos();

$("#resultados").width($(window).width()-10);
$("#resultados").height($(document).height()-$("#filtros").innerHeight()-$("#totales").innerHeight()-40);

$(window).resize(function(){
$("#resultados").width($(window).width()-10);
$("#resultados").height($(document).height()-$("#filtros").innerHeight()-$("#totales").innerHeight()-40);	
});
});