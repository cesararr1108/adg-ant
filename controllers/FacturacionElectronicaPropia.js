$(function(){	

h_scr=$(document).height()-($(document).height()*0.12);
h_div_t=$("#totales").height();
h_filtros=$("#filtros").height();
//$("#Result").height(h_scr-h_filtros-h_div_t);	
 $("#tabs").tabs({});
 carga_anios('Anio');
 carga_mes('Mes');
 carga_dias('Dia',$("#Anio").val(),$("#Mes").val());
 Consultar();
});
function Consultar(){
	
    $.ajax({
		url: "../models/FacturacionElectronicaPropia.php",
		global		 : false,
		type         : "POST",
        contentType  : 'application/x-www-form-urlencoded; charset=UTF-8',
		beforeSend   : function(){
		  LoadImg('Consultando información...');  
		},
		data : ({ 
			op     : 'consulta_documentos',
			org    : $("#Organizacion").val(),
			anio   : $("#Anio").val(),
		  	mes    : $("#Mes").val(),
			dia    : $("#Dia").val(),
			status : $("#Status").val()	
		}),
		dataType : "json",
		async	 : false,	
		success: function(data){ //alert(data); return false
			
		   var xml  = '';
		   var pdf  = '';
		   var proc = '';
			
		   if(data!='' && data !=null){
			   
			    var tabla='<table align="center" width="100%" id="tdResult1" class="table table-sm	table-striped">'+
						   '<thead class="thead-light">'+
							'<tr>'+
							  '<th>SOCIEDAD</th>'+
							  '<th>TIPO</th>'+
							  '<th>NUMERO</th>'+
							  '<th>CLIENTE</th>'+
							  '<th>EMAIL</th>'+						  
							  '<th>FECHA</th>'+
							  '<th>PDF</th>'+
							  '<th>XML</th>'+
							  '<th>MAIL</th>'+
							  '<th>STATUS</th>'+
							 '</tr>'+
							'</thead>'+
							'<tbody>';
				var cont = 0;
				for(var i=0; i<=data.length-1; i++){
				 cont++;	
			     var mail = '';
				 if(data[i].z_envio_mail == 1){
					mail = 'btn-success';
				 }else{
				    mail = 'btn-danger';
				 }
				 // alert(xml);
				  tabla+='<tr>'+ 
							/*00*/'<td >'+data[i].org+'</td>'+
							/*01*/'<td>'+data[i].tipo+'</td>'+
							/*02*/'<td>'+data[i].numero+'</td>'+
							/*03*/'<td>'+data[i].nombres+'</td>'+
							/*04*/'<td>'+data[i].email+'</td>'+
							/*05*/'<td>'+data[i].fecha+'</td>'+
							/*06*/'<td align="center">'+
							       '<button class="btn btn-default btn-sm" type="button" onClick="VerPDF(\''+$.trim(data[i].numero)+'\')">'+
							            '<img src="../resources/icons/icons/pdf_icon.png" width="16" heigth="16">'+
								   '</button>'+
								  '</td>'+	
						    /*07*/'<td align="center">'+
							      '<a href="../../../XML_DIAN/'+$.trim(data[i].tipo+data[i].numero)+'.xml" download>'+ 
									   '<button class="btn btn-default btn-sm" type="button" onClick="">'+
											'<img src="../resources/icons/icons/xml_icon.png" width="16" heigth="16">'+
									   '</button>'+
								   '</a>'+
								  '</td>'+	
						    /*08*/'<td align="center">'+
							       '<button class="btn '+mail+' btn-sm" type="button" onClick="EnviarMail(\''+data[i].numero+'\');">'+
							            '<span class="glyphicon glyphicon-send" aria-hidden="true"></span>'+
								   '</button>'+
								  '</td>'+	
							/*09*/'<td align="center">'+$.trim(data[i].factelectronica)+'</td>'+			
							/*10*/'<td align="center" style="display:none;">'+$.trim(data[i].z_envio_mail)+'</td>'+						
						  '</tr>';
				}
				tabla+='</table>';
				
			 $("#Result").html(tabla);
			 $("#totales").html('Total documentos : '+cont);
			// RecorrerGrid();
		   }else{
		     $("#Result").html('<h3>No hay resultados para las condiciones seleccionadas.</h3>');
		   }		   
		}
	}).always(function(data){
		UnloadImg();
	});
}
function VerPDF(numero){
 $("#ContenidoPDF").html('<embed src="../resources/tcpdf/FacturaNew.php?num='+numero+'&tipo=I" frameborder="0" width="100%" height="400px">');
 $("#ModalContenidoPDF").modal('show');
}
function EnviarMail(numero){
 $.ajax({ 
	type: "GET",
	encoding:"UTF-8",
	url: "../resources/tcpdf/FacturaNew.php",
	global: false,
	error: function(OBJ, ERROR, JQERROR){
	 alert(JQERROR+" ");
	},
	data : ({
		  num  : numero,
		  tipo : 'E'
	}),
	dataType: "html",
	async:false,
	success: function(data){
		if(data==''){
		  $("#tdResult1 tr").each(function(index, element) {
				 var num = $.trim($(this).find('td').eq(2).html());				 
				 if(num == numero){
					$(this).find('td').eq(8).html('<button class="btn btn-success btn-sm" type="button" onClick="EnviarMail(\''+numero+'\');">'+
							                        '<span class="glyphicon glyphicon-send" aria-hidden="true"></span>'+
								                  '</button>');
				 }
			 });
		}
	}
 }).done(function(data){
 });
}
function Status(ob){
	var obj     = $(ob).parent().parent();	
	var doc     = $.trim(obj.find("td").eq(5).html());
    $("#ModalInfo").modal("show");
	
	$.ajax({
		url: "../models/FacturacionElectronicaPropia.php",
		global		 : false,
		type         : "POST",
        contentType  : 'application/x-www-form-urlencoded; charset=UTF-8',
		beforeSend   : function(){ 
		},
		data : ({ 
			op     : 'status_documentos',
			org    : $("#Organizacion").val(),
			doc    : doc
		}),
		dataType : "json",
		async	 : true,	
		success: function(data){ 
		  if(data!='' && data!=null){
		   var tabla = '<table class="form" width="100%">'+
		                '<tbody>';
						for(var i=0; i<=data.length-1; i++){
						  var span = '';
						  if(data[i].CODIGO === '200'){
						     span='<td colspan="2" class="alert-success">'+
							          '<span class="alert-success glyphicon glyphicon-ok-sign" aria-hidden="true"></span>Exitoso'+
								  '</td>'; 
						  }else{
						     span='<td colspan="2" class="alert-warning">'+
							          '<span class="alert-warning glyphicon glyphicon-remove-sign" aria-hidden="true"></span>Con errores'+
								  '</td>'; 
						  }
						  tabla += '<tr>'+span+'</tr>'+
						           '<tr>'+
									 '<td>NUMERO</td>'+
									 '<td>'+data[i].NUMERO+'</td>'+
								   '</tr>'+
								   '<tr>'+
									 '<td>CODIGO</td>'+
									 '<td>'+data[i].CODIGO+'</td>'+
								   '</tr>'+
								   '<tr>'+
									 '<td>MENSAJE</td>'+
									 '<td>'+data[i].MENSAJE+'</td>'+
								   '</tr>'+
								   '<tr>'+
									 '<td>FECHA</td>'+
									 '<td>'+data[i].FECHA+'</td>'+
								   '</tr>'+
								   '<tr>'+
									 '<td>TIPO</td>'+
									 '<td>'+data[i].TIPO+'</td>'+
								   '</tr>'+
								   '<tr>'+
									 '<td>CUFE</td>'+
									 '<td>'+data[i].CUFE+'</td>'+
								   '</tr>'+
								   '<tr><td colspan="2"><hr/></td></tr>';
						}						  
			  tabla+= '</tbody>'+
					  '</table>';
			  $("#ModalContenido").html(tabla);
		  }else{
		    $("#ModalContenido").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									                                        '</div>');
		  }
	    }
	});
	
	
}
//
function GenerarProceso(ob){

var boton=$(ob);
	
var obj     = $(ob).parent().parent();	
var tipo    = parseInt($.trim(obj.find("td").eq(1).html()));
var doc     = $.trim(obj.find("td").eq(5).html());
var prefix  = $.trim(obj.find("td").eq(6).html());
var ref     = $.trim(obj.find("td").eq(7).html());
var soc     = parseInt($.trim(obj.find("td").eq(0).html()));
var Email   = $.trim(obj.find("td").eq(9).html());
	
 if(boton.hasClass("btn-info")){
	   swal('Excelente','Documento exitoso','success');
 }else{
       //verificar si ya se envio el documento
	 if(VerificarDoc(doc,ref)==0){
		/*
		@Datos de integracion
		*/
		var tokenEmpresa         = $.trim($("#tokenEmpresa").val());
		var tokenPassword        = $.trim($("#tokenPassword").val());
		
		var RangoNumeracion      = '';//SETT-1
		switch(soc){
		 case 1000:{
		   switch(prefix){
		       case 'FA':{RangoNumeracion = 'FA-26038532';   } break;
               case 'FE':{RangoNumeracion = 'FE-2500001946'; } break;
               case 'FI':{RangoNumeracion = 'FI-27034378';   } break;
               case 'FO':{RangoNumeracion = 'FO-2300149871'; } break;
               case 'FU':{RangoNumeracion = 'FU-800212361';  } break;
			   case 'FS':{RangoNumeracion = 'FS-290000001'; } break;
               case 'FC':{RangoNumeracion = 'FC-280000001';  } break;
		   }
		 }break;
		 case 2000:{
			switch(prefix){
		       case 'FA':{RangoNumeracion = 'FA-500230924'; } break;
               case 'LE':{RangoNumeracion = 'LE-700001676'; } break;
               case 'FI':{RangoNumeracion = 'FI-1100153501';} break;
               case 'FO':{RangoNumeracion = 'FO-1200023963';} break;
               case 'FU':{RangoNumeracion = 'FU-600025997'; } break;
			}
		  }break;
		}
		var consecutivoDocumento = '';
		if(tipo == 1){//Facturas
		  consecutivoDocumento = prefix+ref;//SETT1
		}else{//Notas y devoluciones
		  consecutivoDocumento = prefix+doc;//SETT1
		}
		var enviarAdjunto        = 0;
	//	var Email                = 'sistemas@multidrogas.com';//$.trim(obj.find("td").eq(8).html());   
		/*
		Tipos de documentos 
		 1 : Factura
		 2 : Devolucion
		 3 : Nota Credito
		*/  		
		var _link='';
			switch($.trim($("#TipoDoc").val())){
				case 'RV':
					_link='../../DEMO/ProcesarFacturas.php';
				break;
				case 'DA':
					_link='../../DEMO/ProcesarDevolucion.php';
				break;
				case 'NC':
					_link='../../DEMO/ProcesarNotas.php';
				break;

			 }
		/*alert(      'tokenEmpresa         :'+ tokenEmpresa+'\n'+
					 'tokenPassword        :'+ tokenPassword+'\n'+
					 'RangoNumeracion      :'+ RangoNumeracion+'\n'+
					 'consecutivoDocumento :'+ consecutivoDocumento+'\n'+
					 'enviarAdjunto        :'+ enviarAdjunto+'\n'+
					 'correo               :'+ Email+'\n'+
					 'Check                :'+ 0+'\n'+
					 'factura              :'+ ref+'\n'+ //numero de factura,
					 'documento            :'+ doc+'\n'+
					 'soc                  :'+ soc);
		return false;*/
		$.ajax({
				url		: _link,
				type	: "POST",
				encoding: "UTF-8",
				onbeforeunload:function(){
					$("input,select,button").attr("disabled",true);
				},
				error:function(){
					$("input,select,button").attr("disabled",false);
				}, 
				beforeSend: function(){
				  LoadImg('Enviando información...');  
			    },
				data : ({ 

					 tokenEmpresa         : tokenEmpresa,
					 tokenPassword        : tokenPassword,
					 RangoNumeracion      : RangoNumeracion,
					 consecutivoDocumento : consecutivoDocumento,
					 enviarAdjunto        : enviarAdjunto,
					 correo               : Email,
					 Check                : 0,
					 factura              : ref, //numero de factura,
					 documento            : doc,
					 soc				  : soc
				}),
				dataType : "json",
				async	 : true,	
				success: function(data){ //alert(data);
					console.log(data);
					codigo      = String(data.codigo);
					mensaje     = String(data.mensaje);
					consecutivo = data.consecutivoDocumento;
					cufe        = data.cufe;
					tipo		= $.trim($("#TipoDoc").val());
					numero		= doc;
					
					if(codigo==200){				
						swal(codigo,mensaje,'success');
						$("input,select,button").attr("disabled",false);
						//consecutivo
						//$("#consecutivoDocumento").val(consecutivo);
						boton.removeClass("btn-success");
						boton.addClass("btn-info");
						boton.text("Exitosa");
					}else if(codigo==201){
					    swal(codigo,mensaje,'success');
						$("input,select,button").attr("disabled",false);
						//consecutivo
						//$("#consecutivoDocumento").val(consecutivo);
						boton.removeClass("btn-success");
						boton.addClass("btn-warning");
						boton.text("Enviado");
					}else{
						swal(codigo,mensaje,'error');
						$("input,select,button").attr("disabled",false);
					}
					GuardarResDian(tipo,numero,codigo,mensaje,consecutivo,cufe);
					//Consultar();

				}
		}).always(function(data){
		   UnloadImg();
		}).fail(function(data){
			console.log(data);
			$("input,select,button").attr("disabled",false);
		});		  
   }else{
	   swal('Oops','Documento enviado previamente','warning');
	   Consultar();
   }
	
 }

}


function VerificarDoc(doc,ref){
	
var sw=0;
	
$.ajax({
		url		: '../models/FacturacionElectronicaPropia.php',
		type	: "POST",
	    encoding: "UTF-8",
		data : ({ 
			 op          : "V_DOC",
			 doc         : doc,
			 ref         : ref
		}),
		dataType : "json",
		async	 : false,	
		success: function(data){
		
		   if(data.length){
			
			   sw=1;
			}  
		}
	}).fail(function(data){
	  console.log(data);
	});
return sw;	
}
function GuardarResDian(tipo,numero,codigo,mensaje,consecutivo,cufe){
	
	$.ajax({
		url		: '../models/FacturacionElectronicaPropia.php',
		type	: "POST",
	    encoding: "UTF-8",
		data : ({ 
				 op          : "I",
				 tipo        : tipo,
				 numero      : numero,
				 codigo      : codigo,
				 mensaje     : mensaje,
				 consecutivo : consecutivo,
				 cufe        : cufe
		}),
		dataType : "html",
		async	 : false,	
		success: function(data){
		 
			if(data>0){
			   
			 }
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

function EnviarCorreoMasivo(){
  var cont = 0;
  $("#tdResult1 tr").each(function(index, element) {
	     var status = parseInt($.trim($(this).find('td').eq(9).html()));
		 var zenvio = parseInt($.trim($(this).find('td').eq(10).html()));
		 if(status == 1 && zenvio == 0){
			cont++;
		 }
   });	
  $("#div_espera").html('<div class="alert alert-danger" role="alert">'+
									  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
									  '<span class="sr-only">Error:</span>  SE PROCESARAN '+cont+' EMAILS ESTE PROCESO PUEDE TARDAR VARIOS MINUTOS, POR FAVOR NO CIERRE LA VENTANA HASTA QUE EL PROCESO FINALICE.'+									  
									 '</div>');
 setTimeout(function(){
	 $("#tdResult1 tr").each(function(index, element) {
		 var numero = $.trim($(this).find('td').eq(2).html());
		 var status = parseInt($.trim($(this).find('td').eq(9).html()));
		 var zenvio = parseInt($.trim($(this).find('td').eq(10).html()));
		 if(status == 1 && zenvio == 0){
			EnviarMail(numero); 
		 }
	 });
	  $("#div_espera").html('<div class="alert alert-success" role="alert">'+
									  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
									  '<span class="sr-only">Error:</span>PROCESO FINALIZADO.'+									  
									 '</div>');
 }, 3000);


}
