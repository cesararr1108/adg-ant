function ListarArchivos(id){
	  $("#Id_doc").val(id);
  $.ajax({     
		    url      : "../../models/calidad.php",
			global   : false,
			type     : "POST",
			data     : ({
						  op        : "cal_sol_doc_lis_adj",
						  id        :id
					}),
			dataType : "json",
			async    : false,
			success  : function(data){
			    //alert(data);
				if(data.length>0){
					tb='<table width="100%" class="form">'+
					     '<tr>'+
						    '<thead>'+
							   '<th>FECHA</th>'+
							   '<th>CODIGO</th>'+
							   '<th>NOMBRE</th>'+
							   '<th>FUENTE</th>'+
							   '<th>PDF</th>'+
							 '</thead>'+
						 '</tr>';						 
						 for(var i=0;i<data.length;i++){
							 d=data[i];
							 $(".id_arch_Adjunto").val(d.id);
							
							 tb+='<tr>'+
							        '<td>'+d.fecha+'</td>'+
									'<td>'+d.codigo+'</td>'+
									'<td>'+d.nombre+'</td>';
							if(d.fuente!=""){
                           //$("#nombre_adjun").val(d.fuente.substring(0,d.fuente.length -4));

							tb+='<td align="center">'+
							      '<a href="../../../Documentos/calidad/1000408/'+d.fuente+'" download>'+
								    '<img src="../../resources/icons/adjuntar.png" width="30" height="30"/>'+
								  '</a>'+
								 '</td>';	
							}else{
							  tb+='<td></td>';	
							}
							if(d.pdf!=""){
                                //$("#nombre_adjun").val(d.pdf.substring(0,d.pdf.length -4));
                                
							  tb+='<td align="center">'+
							        '<a href="../../../Documentos/calidad/1000408/'+d.pdf+'" download>'+
									  '<img src="../../resources/icons/pdf.png" width="30" height="30"/>'+
									'</a>'+
								   '</td>';
							}else{
								tb+='<td></td>';
							}
							
						    tb+='</tr>';
						 }
						 tb+='</table>';
						$("#Listado_archivos").html(tb);
				}
			}
		}).always(function(data){
			 console.log(data);
		 });	
}
function NombreFichero(fic) {
  fic = fic.split('\\');
  return fic[fic.length-1];
}
function InsertarAdjutno(opc,id,id_adj){
  id_return=0;
  switch (opc){
	case 1 :
	   var original = NombreFichero($("#Farchivo").val());
	   var adjunto  = NombreFichero($("#Farchivo2").val());	      
	break;
	case 2:
	   var adjunto  = NombreFichero($("#Adjunto").val());
	   var original = '';	
	break;
  }
	
  $.ajax({     
	url      : "../../models/calidad.php",
	global   : false,
	type     : "POST",
	data     : ({
				 op        :"cal_sol_doc_adj_i",
				 adjunto   :adjunto,
				 original  :original,
				 id_doc    :id,
				 id_adj    :id_adj
				}),
	dataType : "html",
	async    : false,
	success  : function(data){
		id_return=data;
	}	
  });
	
}


function ValidarDocAdj(arch){
	
	sw=false;
	
	 $.ajax({     
			url      : "../../models/calidad.php",
			global   : false,
			type     : "POST",
			data     : ({
						 op     :"V_DOC",
						 arch   :arch
						
						}),
			dataType : "html",
			async    : false,
			success  : function(data){
			
				if(data==1){
				   sw=true;
				 }
			}	
		  });
	return sw;
}
