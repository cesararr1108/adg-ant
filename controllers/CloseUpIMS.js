var data1=new Array();
var data2=new Array();
var data3=new Array();
var limite=200;


function Paginacion(pgi,pgf,id,id_p){
    
	 switch (parseInt(id)){
		 
		 case 1:
		    paginas_total=data1.length; 
			 tb='<table width="100%" class="form">'+
				           '<thead>'+
						      '<tr>'+
							     '<th>n°</th>'+
							     '<th>Nit</th>'+
								 '<th>Código material</th>'+
								 '<th>Cantidad</th>'+
								 '<th>Valor unit.</th>'+
								 '<th>Fecha Ini.</th>'+
								 '<th>Organización.</th>'+
								 '<th>Oficina.</th>'+
								'</tr>'+
							  '</thead>';				 

				   for(var p=0;p<paginas_total-1;p++){
					     
						  d=data1[p];
					  
					     tb+='<tr style="display:">';
					  	 tb+=
					           '<td>'+p+'</td>'+
					           '<td align="left">'+d.NIT+'</td>'+
							   '<td align="left">'+d.CODIGO_MATERIAL+'</td>'+
							   '<td align="center">'+d.CANTIDAD+'</td>'+
							   '<td align="right">'+formatNum(d.VALOR_UNITARIO,'$')+'</td>'+
							   '<td align="right">'+d.FECHA_INICIO+'</td>'+
							   '<td align="right">'+d.organizacion+'</td>'+
							   '<td align="right">'+d.oficina+'</td>'+
							 '</tr>'; 
				   }//for
		 break;
		 case 2:
		    paginas_total=data2.length;
					tb='<table width="100%" class="form">'+
				           '<thead>'+
						      '<tr>'+
							     '<th>n°</th>'+
							     '<th>Nit</th>'+
								 '<th>Nombres</th>'+
								 '<th>Razón comercial</th>'+
								 '<th>Dirección </th>'+
								 '<th>Ciudad</th>'+
								 '<th>Departamento</th>'+
								 '<th>Teléfono 1</th>'+
								 '<th>Organización.</th>'+
								 '<th>Oficina.</th>'+
								'</tr>'+
							  '</thead>';
					 

				   for(var p=0;p<paginas_total-1;p++){
					    d=data2[p];
					  
					     tb+='<tr style="display:">';
					  	 tb+=
					           '<td>'+p+'</td>'+
					           '<td align="left">'+d.NIT+'</td>'+
							   '<td align="left">'+d.NOMBRES+'</td>'+
							   '<td align="left">'+d.RAZON_COMERCIAL+'</td>'+
							   '<td align="left">'+d.DIRECCION+'</td>'+
							   '<td align="left">'+d.CIUDAD+'</td>'+
							   '<td align="left">'+d.DEPARTAMENTO+'</td>'+
							   '<td align="left">'+d.TELEFONO1+'</td>'+
							   '<td align="right">'+d.organizacion+'</td>'+
							   '<td align="right">'+d.oficina+'</td>'+
							 '</tr>'; 
				   }//for 
				   tb+='</table>';
		 break;
		 case 3:
		    paginas_total=data3.length; 
			tb='<table width="100%" class="form">'+
				           '<thead>'+
						      '<tr>'+
							     '<th>n°</th>'+
							     '<th>Cod. material</th>'+
								 '<th>EAN</th>'+
								 '<th>Descripción</th>'+
								 '<th>Laboratorio</th>'+
								 '<th>Valor Unit.</th>'+
								 '<th>CUM</th>'+
								 '<th>Organización.</th>'+
								 '<th>Oficina.</th>'+
								'</tr>'+
							  '</thead>';
			 for(var p=0;p<paginas_total-1;p++){
					    d=data3[p];
					  
					     tb+='<tr style="display:">';
					  	 tb+=
					           '<td>'+p+'</td>'+
					           '<td align="left">'+d.CODIGO_MATERIAL+'</td>'+
							   '<td align="left">'+d.EAN+'</td>'+
							   '<td align="left">'+d.DESCRIPCION+'</td>'+
							   '<td align="left">'+d.labora+'</td>'+
							   '<td align="left">'+d.VALOR_UNITARIO+'</td>'+
							   '<td align="left">'+d.CUM+'</td>'+
							   '<td align="right">'+d.organizacion+'</td>'+
							   '<td align="right">'+d.oficina+'</td>'+
							 '</tr>'; 
				   }//for 
				   tb+='</table>';
					 
		 break;
	 }
     $("#Result").html(tb);
				 
}

function Consultar(){
	var opc = '';
	switch (parseInt($("#pos_act").val())){
		case 1:opc = "proc_Close_UP_IMS_FACMES";break;
		case 2:opc = "proc_Close_UP_IMS_MAECLI";break;
		case 3:opc = "proc_Close_UP_IMS_MAEPRO";break;			
	}
	var Ofc    = $("#ofc_ventas").val();
	var Org    = $("#Org").val();
	var fecIni = $("#fecha_ini").val();
	var fecFin = $("#fecha_fin").val();
   $.ajax({     
		  url      : "../models/CloseUpIMS.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:opc,Ofc:Ofc,Org:Org,fecIni:fecIni,fecFin:fecFin}),
		  dataType : "json",
		  async    : false,
		  success  : function(data){ 
			  //return false;
			  switch ($.trim(opc)){
			     case "proc_Close_UP_IMS_FACMES":		   
				   data1 = data;
				   Paginacion(1,limite,1,1);
				 break;
				 case "proc_Close_UP_IMS_MAECLI":	   
				   data2 = data;
				   Paginacion(1,limite,2,1);
				 break;
				 case "proc_Close_UP_IMS_MAEPRO":			   	
				   data3 = data;
				   Paginacion(1,limite,3,1);
				 break;
				 
			  }
			  
			}
   });
 
}
//


//
function CargarOficina(org){

	html="";
	if(parseInt(org)==1000){
		html='<option value="1100">1100</option>';
		html+='<option value="1200">1200</option>';
		$("#ofc_ventas").html(html);
	}else{
	    html='<option value="2100">2100</option>';
		html+='<option value="2200">2200</option>';
		$("#ofc_ventas").html(html);	
	}
}

//
$(document).ready(function(e) {
    
	$("#Consultar").click(function(){
		Consultar();		
	});
	
$("#Exportar").click(function(e){
	if($("#Result").html()!=''){
	 window.open('data:application/vnd.ms-excel,' + encodeURIComponent($("#Result").html()));
     e.preventDefault(); 
	}else{
	 swal('Oops','No hay nada que exportar','error');
	}
 });
	
	
	 $('#fecha_ini,#fecha_fin').datepicker({
	     changeMonth: true,
	     changeYear: true,
			gotoCurrent: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'dd-mm-yy',
		 width:100,
		 heigth:100});
		 $('#fecha_ini,#fecha_fin').datepicker('setDate', new Date());
	//
	if($("#Organizacion").val()){
		
		if($(this).val()==1000){
		  	$("#Org option[value='1000']").select();
		}else{
			$("#Org option[value='2000']").select();
		}
		CargarOficina($("#Org").val());
	}
	
	$("#Org").change(function(){
		CargarOficina($(this).val());
	});
	$("#tabs").tabs();
});