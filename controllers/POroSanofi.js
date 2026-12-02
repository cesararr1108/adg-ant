function cargarUsuario(){
	 $.ajax({
		type: "POST",
		url: "../models/POroSanofi.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 //alert(JQERROR);
		},
		data: {
			op      : "cargar_ven",
			cod_sap : $("#codigo_sap").val(),
			rol     : $("#rol").val()
		},
		async:false,
		success: function(data){
		    
			for(var i=0;i<data.length;i++){
				d=data[i];
				$("#vendedor").text(d.NOMBRES+'  '+d.APELLIDOS);
			}
		}
	 }).fail(function(data){
		 console.error(data);
	 });;
}
//
function editarCampos(){
	
	if($("#id_enc").val()!=""){
		
		  id  =$("#id_enc").val();
		  codigo_lab  =$("#codigo_lab").val();
		  cod_sap     =$("#e_codigo").val();
		  cliente     =$("#e_cliente").text();
		  televendedor=$("#e_televendedor").text();
		  oficina     =$("#e_oficina").text();
		  cop1        =unformatNum($("#e_monto1").val());
		  nt1         =$("#e_nota1").val();
		  cop2        =unformatNum($("#e_monto2").val());
		  nt2         =$("#e_nota2").val();
		  cop3        =unformatNum($("#e_monto3").val());
		  nt3         =$("#e_nota3").val(); 
		  
		  //
		 $.ajax({
				type    : "POST",
				url     : "../models/POroSanofi.php",
				dataType: "json",
				error: function(OBJ, ERROR, JQERROR){
				 //alert(JQERROR);
				},
				data    : {
							op          : "editar",
							id          : id,
							codigo_lab  : codigo_lab,
							cod_sap     : cod_sap,
							cop1        : cop1,
							nt1         : nt1,
							cop2        : cop2,
							nt2         : nt2,
							cop3        : cop3,
							nt3         : nt3
				},
				async:false,
				success: function(data){
					
					if(data>0){
						alert("Se edito correctamente el registro");
						  $("#dialog").modal('hide');
						  $("#e_codigo").val("");
						  $("#e_cliente").text("");
						  $("#e_televendedor").text("");
						  $("#e_oficina").text("");
						  $("#e_monto1").val("");
						  $("#e_nota1").val("");
						  $("#e_monto2").val("");
						  $("#e_nota2").val("");
						  $("#e_monto3").val("");
						  $("#e_nota3").val("");
						  $("#id_enc").val("");
						  consultar(); 
					}else{
					     alert("Error al editar el registro \n"+data);
					  }
				}
			 }).fail(function(data){
				 console.error(data);
			 });;
	}
}

function eliminar(){
    

       id     =$("#id_enc").val();
	
		$.ajax({
				type    : "POST",
				url     : "../models/POroSanofi.php",
				dataType: "json",
				error: function(OBJ, ERROR, JQERROR){
				 //alert(JQERROR);
				},
				data    : {
							op  : "eliminar",
							id  : id
				},
				async:false,
				success: function(data){
					if(data>0){
						alert("Registro eliminado correctamente!");
						  $("#dialog").modal('hide');
                          $("#e_codigo").val("");
						  $("#e_cliente").text("");
						  $("#e_televendedor").text("");
						  $("#e_oficina").text("");
						  $("#e_monto1").val("");
						  $("#e_nota1").val("");
						  $("#e_monto2").val("");
						  $("#e_nota2").val("");
						  $("#e_monto3").val("");
						  $("#e_nota3").val("");
						  $("#id_enc").val("");
						  consultar(); 
					}
				}
		});
}
//
function EditarFila(ob){
	
	var fila         = $(ob).parent().parent();
	var id           = $.trim(fila.find("td").eq(15).html());
	var cliente      = $.trim(fila.find("td").eq(1).html());	
	var cod_sap      = $.trim(fila.find("td").eq(0).html());	
	var televendedor = $.trim(fila.find("td").eq(2).html());
	var oficina      = $.trim(fila.find("td").eq(3).html());	
	var cop1		 = $.trim(fila.find("td").eq(4).html());
	var nt1		     = $.trim(fila.find("td").eq(5).html());
	var cop2		 = $.trim(fila.find("td").eq(6).html());
	var nt2		     = $.trim(fila.find("td").eq(7).html());
	var cop3		 = $.trim(fila.find("td").eq(8).html());
	var nt3		     = $.trim(fila.find("td").eq(9).html());
	var codigo_lab   = $.trim(fila.find("td").eq(14).html());
	
	$("#id_enc").val(id);
	$("#codigo_lab").val(codigo_lab);
	$("#e_codigo").val(cod_sap);
	$("#e_cliente").text(cliente);
	$("#e_televendedor").text(televendedor);
	$("#e_oficina").text(oficina);
	$("#e_monto1").val(cop1);
	$("#e_nota1").val(unformatNum(nt1));
	$("#e_monto2").val(cop2);
	$("#e_nota2").val(unformatNum(nt2));
	$("#e_monto3").val(cop3);
	$("#e_nota3").val(unformatNum(nt3)); 
    $("#dialog").modal('show');
}
//
function consultar(){
	
	 $.ajax({
		type: "POST",
		url: "../models/POroSanofi.php",
		dataType: "json",
		beforeSend: function(){
		  $("#resultados").html("<h3 style='text-align:center'>CARGANDO...</h3>");
		},
		error: function(OBJ, ERROR, JQERROR){
		 //alert(JQERROR);
		},
		data: {
			op      	   : "cargar_datos",
			codigo_sap 	   : $("#codigo_sap").val(),
			rol     	   : $("#rol").val(),
			oficina_ventas : $("#oficina_ventas").val(),
			ano            :$("#ano").val(),
			mesIni         :$("#mesIni").val(),
			mesFin         :$("#mesFin").val()
		},
		async:false,
		success: function(data){
			//alert(data);
			//return false;
			tb='<table class="form tabla_r"  border="0" cellpadding="4" cellspacing="0" width="100%">'+
			        '<tr>'+
					    '<thead>'+
							'<th>CODIGO_SAP_CLI</th>'+
							'<th>CLIENTE</th>'+
							'<th>TELEVENDEDOR</th>'+
							'<th>OFICINA</th>'+
							'<th>COMPRA OPC1.</th>'+
							'<th>100% - 105.99%</th>'+
							'<th>106% - 110.99%</th>'+
							'<th>111%+</th>'+
							'<th>COMPRAS</th>'+
							'<th>FALTA</th>'+
							'<th>NOTA %</th>'+
							'<th>VLR. NOTA</th>'+
						'</thead>'+
				    '</tr>';
			tb+='<tbody>';
			compras_totales=0;
			valores_pcj_totales=0;
			if(data.length>0){
				
				    t_monto1=0;
					t_monto2=0;
					t_monto3=0;
					contador = 0;
					for(var i=0;i<data.length;i++){
						d=data[i];
						nota=0;
						color="";
						t_monto1=t_monto1+parseFloat(d.MONTO1);
					    t_monto2=t_monto2+parseFloat(d.MONTO2);
					    t_monto3=t_monto3+parseFloat(d.MONTO3);
				
						/*if(parseFloat(d.COMPRAS)>=parseFloat(d.MONTO1)){
							nota=d.PCJ1;
							color="#FFC2B7";
						}
						if(parseFloat(d.COMPRAS)>=parseFloat(d.MONTO2)){
							nota=d.PCJ2;
							color="#F6FF9C";
						}
						if(parseFloat(d.COMPRAS)>=parseFloat(d.MONTO3)){
							nota=d.PCJ3;
							color="#CCFFD3";
						}*/
						if((parseFloat(d.COMPRAS)>=parseFloat(d.MONTO1)) && (parseFloat(d.COMPRAS) < parseFloat(d.MONTO2))){
							nota=d.PCJ1;
							color="#FFC2B7";
						}
						if((parseFloat(d.COMPRAS)>=parseFloat(d.MONTO2)) && (parseFloat(d.COMPRAS) < parseFloat(d.MONTO3))){
							nota=d.PCJ2;
							color="#F6FF9C";
						}
						if(parseFloat(d.COMPRAS) > parseFloat(d.MONTO3)){
							nota=d.PCJ3;
							color="#CCFFD3";
						}
						valor_pcj=d.COMPRAS*(nota/100);
						valor_pcj=Math.round(valor_pcj);
						
						compras_totales    =compras_totales    +parseFloat(d.COMPRAS);
						valores_pcj_totales=valores_pcj_totales+parseFloat(valor_pcj);
						if(d.CODIGO_SAP=='10235915'){
							d.CLIENTE="DANY'S";
						}
						
						if($.trim($('#login').val())=="LGENFAR11" || $.trim($('#login').val())=="ADMIN"){
							tb+='<tr ondblclick ="EditarFila(this)">';
						}else{
							tb+='<tr >';
						}
						
					/*0*/  tb+= '<td>'+d.CODIGO_SAP+'</td>'+
					/*1*/	    '<td>'+d.CLIENTE+'</td>'+
					/*2*/	    '<td>'+d.TELEVENDEDOR+'</td>'+
					/*3*/	    '<td>'+d.OFICINA_NOMBRE+'</td>'+
					/*4*/	    '<td style="background-color:#FFC2B7">'+formatNum(d.MONTO1,'$')+'</td>'+
					/*5*/	    '<td>'+d.PCJ1+'%</td>'+
					/*6*/	    '<td style="background-color:#F6FF9C; display:none;">'+formatNum(d.MONTO2,'$')+'</td>'+
					/*7*/	    '<td>'+d.PCJ2+'%</td>'+
					/*8*/	    '<td style="background-color:#CCFFD3; display:none;">'+formatNum(d.MONTO3,'$')+'</td>'+
					/*9*/	    '<td>'+d.PCJ3+'%</td>'+
					/*10*/	    '<td style="background-color:#454545;color:#F0F0F0;font-weight:700;">'+formatNum(d.COMPRAS,'$')+'</td>'+
					/*11*/	    '<td style="font-weight:700;">'+formatNum(d.MONTO1-d.COMPRAS,'$')+'</td>'+
					/*12*/	    '<td style="background-color:'+color+';font-weight:700;">'+nota+'%</td>'+
					/*13*/	    '<td>'+formatNum(valor_pcj,'$')+'</td>'+
					/*14*/	    '<td style="display:none">'+d.CODIGO_SAP_LAB+'</td>'+
					/*15*/	    '<td style="display:none">'+d.ID+'</td>'
						     '</tr>';
							 contador++;
					}//for	
					tb+='</tbody>';
					tb+='<tr>'+
							'<th colspan="3" align="rigth">TOTAL CLIENTES</th>'+
							'<th>'+contador+'</th>'+
							'<th>'+formatNum(t_monto1,'$')+'</th>'+
							'<th></th>'+/*
							'<td>'+formatNum(t_monto2,'$')+'</td>'+
							'<td></td>'+
							'<td>'+formatNum(t_monto3,'$')+'</td>'+
							'<td></td>'+*/
							'<th>'+formatNum(compras_totales,'$')+'</th>'+
							'<th></th>'+
							'<th></th>'+
							'<th>'+formatNum(valores_pcj_totales,'$')+'</th>'+
			         '</tr>';
					
					$("#resultados").html(tb);			
			 }else{
				 $("#resultados").html("<h3>No se encontraron resultados!</h3>");
			 }

			
		}
	 }).fail(function(data){
		  console.error(data);
		  $("#resultados").html("<h3 style='text-align:center'>ERROR AL CARGAR LOS DATOS...<button value='Intentar nuevamente' onclick='consultar()'></button></h3>");
	 });;
}

$(function(){
	  carga_mes('mesIni');
	  carga_mes('mesFin');
	  
	  $("#mesIni").val(2);
	  $("#mesFin").val(4);
	  carga_anios('ano');
	  p="";
	  if($("#rol").val()==1 || $("#rol").val()==9){
	     if($("#org").val()=='1000'){
		       p+='<option value="1100">MONTERIA</option>'+
				  '<option value="1200">CARTAGENA</option>';
		   }else{
               p+='<option value="2100">MEDELLIN</option>'+
				  '<option value="2200">BOGOTA</option>';   
		   }
		   $("#oficina_ventas").html(p); 
		   $("#SlcOficina").html(p);
		   $("#oficina_rep_general").html(p); 

  }else{
	     switch ($.trim($("#oficina").val())){
		 case "1100":
			ofc="MONTERIA";
		 break;	
		 case "1200":
			ofc="CARTAGENA";
		 break;	
		 case "2100":
			ofc="MEDELLIN";
		 break;	
		 case "2200":
			ofc="BOGOTA";
		 break;	
		}
		
		p+='<option value="'+$("#oficina").val()+'">';
		  p+=ofc;
		p+='</option>';
		$("#oficina_ventas").html(p);
		$("#SlcOficina").html(p); 
	
  }
  
	$("#Guardar").click(function(){
		editarCampos();
	});
	
	$("#Eliminar").click(function(){
		
		if(confirm("Desea eliminar el registro?")){
			eliminar();
		}
	});
	
	
	//
	$(".editCli").click(function(){
		$(this).select();
		
	});
	$("#e_monto1,#e_monto2,#e_monto3").focusout(function(){
		$(this).val(formatNum($(this).val(),'$'));
	});
	
   $("#e_monto1,#e_monto2,#e_monto3").focus(function(){
		$(this).val(unformatNum($(this).val()));
	});
	
	//
	$("#oficina_ventas").change(function(){
		consultar();
	});
	
	$("#Exportar").click(function(){
		Exportar("resultados",event);
	});
 $("#cliente").keyup(function(e){
	  

			  tecla = (document.all) ? e.keyCode : e.which; // 2
			  if(tecla==13){
				
				texto=$.trim($(this).val()).toUpperCase();
				
				if(texto!=""){
					
				  if(texto.length>=2){			  
				  
					  $(".tabla_r tbody tr:gt(0)").each(function(index, element) {
						  
						  sap=$.trim($(this).find("td").eq(0).html());
						  cli=$.trim($(this).find("td").eq(1).html());
						  
						  if(sap.indexOf(texto)!=-1 || cli.indexOf(texto)!=-1){
							  //encontrado
							  $(this).show("slow");
						  }else{
							
							  $(this).hide("slow");  
						  }
					});	
				  }else{
					  $(".tabla_r tr:gt(0)").show("slow");
				  }
			  }else{
				  $(".tabla_r tr:gt(0)").show("slow");
			  }
				  
			}//13
 });	


 if($("#rol").val()==12 || $("#rol").val()==1 || $("#rol").val()==14 || $("#rol").val()==3 || $("#rol").val()==6){
	 consultar();
     cargarUsuario(); 
 }else{
	  //$("body").html("<h1 style='text-align:center'>No cuentas por permisos para ver este reporte!</h1>");
	  if(      $.trim($("#login").val())=='LBGENFAR'   
	        || $.trim($("#login").val())=='LBSANOFI' 
	        || $.trim($("#login").val())=='LBSANOFI1'
	        || $.trim($("#login").val())=='LBSANOFI2'
			|| $.trim($("#login").val())=='LBSANOFI3'
			|| $.trim($("#login").val())=='LBSANOFI4'
			|| $.trim($("#login").val())=='LBSANOFI5'
			|| $.trim($("#login").val())=='LBSANOFI6'
			|| $.trim($("#login").val())=='LBSANOFI7'
			|| $.trim($("#login").val())=='LBSANOFI8'
			|| $.trim($("#login").val())=='LBSANOFI9'
			|| $.trim($("#login").val())=='LBSANOFI10'
			|| $.trim($("#login").val())=='LBSANOFI11'
			|| $.trim($("#login").val())=='LBSANOFI12'
			|| $.trim($("#login").val())=='LBSANOFI13'
			|| $.trim($("#login").val())=='LBSANOFI14'
			|| $.trim($("#login").val())=='LBSANOFI15'
			|| $.trim($("#login").val())=='LBSANOFI16'
			|| $.trim($("#login").val())=='LBSANOFI17'
			|| $.trim($("#login").val())=='LBGENFAR'
	        || $.trim($('#login').val())=='LGENFAR1' 
			|| $.trim($('#login').val())=='LGENFAR2' 
			|| $.trim($('#login').val())=='LGENFAR3' 
			|| $.trim($('#login').val())=='LGENFAR5' 
			|| $.trim($('#login').val())=='LGENFAR7' 
			|| $.trim($("#login").val())=='LGENFAR11'
			|| $.trim($('#login').val())=='LGENFAR12' 
			|| $.trim($('#login').val())=='LGENFAR13'  
			|| $.trim($('#login').val())=='LGENFAR14' 
			|| $.trim($('#login').val())=='LGENFAR15' 
			|| $.trim($('#login').val())=='LGENFAR16' 
			|| $.trim($('#login').val())=='LGENFAR02' 
			|| $.trim($('#login').val())=='LGENFAR03' 
			|| $.trim($('#login').val())=='LGENFAR17'
			|| $.trim($('#login').val())=='LGENFAR17' 
			|| $.trim($('#login').val())=='LGENFAR9' 
			|| $.trim($('#login').val())=='LSANOFI2'
			|| $.trim($('#login').val())=='LSANOFI3'
			|| $.trim($('#login').val())=='LSANOFI4'
			|| $.trim($('#login').val())=='LSANOFI5'
			|| $.trim($('#login').val())=='LSANOFI18'
			|| $.trim($('#login').val())=='LSANOFI19'
			|| $.trim($('#login').val())=='LBGENFAR36'
			|| $.trim($('#login').val())=='LBGENFAR'
			|| $.trim($('#login').val())=='LBSANOFI'
			|| $.trim($('#login').val())=='LGENFAR11'
			|| $.trim($('#login').val())=='LBSANOFI01'
	  ){
	       consultar();
	  } 
 }
 
 
 $("#ano,#mes").change(function(){
	  if($("#rol").val()==12 || $("#rol").val()==1 || $("#rol").val()==14 || $("#rol").val()==3 || $("#rol").val()==6){
	 consultar();
     cargarUsuario(); 
 }else{
	  //$("body").html("<h1 style='text-align:center'>No cuentas por permisos para ver este reporte!</h1>");
	  if(      $.trim($("#login").val())=='LBGENFAR'   
	        || $.trim($("#login").val())=='LBSANOFI' 
	        || $.trim($("#login").val())=='LBSANOFI1'
	        || $.trim($("#login").val())=='LBSANOFI2'
			|| $.trim($("#login").val())=='LBSANOFI3'
			|| $.trim($("#login").val())=='LBSANOFI4'
			|| $.trim($("#login").val())=='LBSANOFI5'
			|| $.trim($("#login").val())=='LBSANOFI6'
			|| $.trim($("#login").val())=='LBSANOFI7'
			|| $.trim($("#login").val())=='LBSANOFI8'
			|| $.trim($("#login").val())=='LBSANOFI9'
			|| $.trim($("#login").val())=='LBSANOFI10'
			|| $.trim($("#login").val())=='LBSANOFI11'
			|| $.trim($("#login").val())=='LBSANOFI12'
			|| $.trim($("#login").val())=='LBSANOFI13'
			|| $.trim($("#login").val())=='LBSANOFI14'
			|| $.trim($("#login").val())=='LBSANOFI15'
			|| $.trim($("#login").val())=='LBSANOFI16'
			|| $.trim($("#login").val())=='LBSANOFI17'
			|| $.trim($("#login").val())=='LBGENFAR'
	        || $.trim($('#login').val())=='LGENFAR1' 
			|| $.trim($('#login').val())=='LGENFAR2' 
			|| $.trim($('#login').val())=='LGENFAR3' 
			|| $.trim($('#login').val())=='LGENFAR5' 
			|| $.trim($('#login').val())=='LGENFAR7' 
			|| $.trim($("#login").val())=='LGENFAR11'
			|| $.trim($('#login').val())=='LGENFAR12' 
			|| $.trim($('#login').val())=='LGENFAR13'  
			|| $.trim($('#login').val())=='LGENFAR14' 
			|| $.trim($('#login').val())=='LGENFAR15' 
			|| $.trim($('#login').val())=='LGENFAR16' 
			|| $.trim($('#login').val())=='LGENFAR02' 
			|| $.trim($('#login').val())=='LGENFAR03' 
			|| $.trim($('#login').val())=='LGENFAR17'
			|| $.trim($('#login').val())=='LGENFAR17' 
			|| $.trim($('#login').val())=='LGENFAR9' 
			|| $.trim($('#login').val())=='LSANOFI2'
			|| $.trim($('#login').val())=='LSANOFI3'
			|| $.trim($('#login').val())=='LSANOFI4'
			|| $.trim($('#login').val())=='LSANOFI5'
			|| $.trim($('#login').val())=='LSANOFI18'
			|| $.trim($('#login').val())=='LSANOFI19'
			|| $.trim($('#login').val())=='LBGENFAR36'
			|| $.trim($('#login').val())=='LBGENFAR'
			|| $.trim($('#login').val())=='LBSANOFI'
			|| $.trim($('#login').val())=='LGENFAR11'

	  ){
	       consultar();
	  } 
 }
 });
 
 
});