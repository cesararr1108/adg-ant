//
var log_roles=0;
var Ids=new Array();
//funcion que me trae el mes y ano actual
function CargarRoles(){
	
	 $.ajax({     
		  url      : "../models/Tabulaciones.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"roles"}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
		  {  //alert(data); return false;
			 if(data.length>0){
				 op='';
				 log_roles=data.length;
				 
			    for(var i=0;i<data.length;i++){
					d=data[i];
					op+='<option value="'+d.id+'">'+d.rol+'</option>';
					Ids.push(d.id);
				}//for
				$("#rol").html(op);
				
			 }
		  }
	 });
}

//
function CargarDate(){
	 $.ajax({     
		  url      : "../models/Presupuesto.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"l_date"}),
		  dataType : "html",
		  async    : false,
		  success  : function(data)
			{
			   if(data!=""){
				   datos=data.split("%&");
				
				   max_a=parseInt(datos[1]);
		           max_m=parseInt(datos[0]);
		
				   for(var i=max_a;i>=2008 ;i--){
	
					   $("#ano").append('<option value="'+i+'">'+i+'</option>');
				   }
				  for(var j=1;j<=12;j++){
					 
					if(j==max_m){
						$("#mes_ini").append('<option value="'+j+'" selected>'+ObtenerMes(j)+' (Actual)</option>');
						$("#mes_fin").append('<option value="'+j+'" selected>'+ObtenerMes(j)+' (Actual)</option>');
					}else{
						$("#mes_ini").append('<option value="'+j+'">'+ObtenerMes(j)+'</option>');
						$("#mes_fin").append('<option value="'+j+'">'+ObtenerMes(j)+'</option>');
					}
					
				  }
				   
			   }
			}
		});
	
}
//
function GenerarTabulacion(){
	
   mes_ini=$("#mes_ini").val();
   mes_fin=$("#mes_fin").val();	
   anio   =$("#ano").val();
   rol      =$.trim($('#rol').multipleSelect('getSelects'));

   if(rol==""){
	   long_text=0;
	   alert("debe seleccionar un rol");
       return false;
   } else{
	     ar1      =rol.split(",");
         long_text=ar1=ar1.length; 
   }

   //alert(mes_ini+'    '+mes_fin+'    '+anio);
   $.ajax({     
		  url      : "../models/Tabulaciones.php",
		  global   : false,
		  type     : "POST",
		  beforeSend: function(){
		   $("#result").html('<div class="loader"></div>');
		   $("#btn_consultar").attr("disabled",true);
		},
		
		  data     : ({op       :"e1",
		               mes_ini  :mes_ini,
		               mes_fin  :mes_fin,
					   anio     :anio,
					   oficina  :$("#oficina").val(),
					   rol      :rol
					  }),
		  dataType : "json",
		  error: function(OBJ, ERROR, JQERROR){
			$("#btn_consultar").attr("disabled",false);
			$("#result").html('');
		    alert("La operacion ha sido cancelada!", "error \n"+JQERROR,"error");  
		  },
		  async    : false,
		  success  : function(data)
			{   //alert(data);return false;
				if(data.length>0){
					tb='<table class="form" width="100%" >'+
					      '<thead>'+
					        '<tr>'+
						       '<th colspan="4">VENDEDORES</th>'+
							   '<th colspan="4">SURTIDOS</th>'+
							   '<th colspan="4">SERVICIO</th>'+
							   '<th colspan="4">PRECIO</th>'+
							  '</tr>'+
							  '<tr>'+
							     '<th>N°</th>'+
								 '<th>Rol</th>'+
								 '<th>Vendedor</th>'+
								 '<th>Visitas</th>'+
								 '<th>Excelente</th>'+
								 '<th>Bueno</th>'+
								 '<th>Regular</th>'+
								 '<th>No Realiza</th>'+
								 '<th>Excelente</th>'+
								 '<th>Bueno</th>'+
								 '<th>Regular</th>'+
								 '<th>No Realiza</th>'+
								 '<th>Excelente</th>'+
								 '<th>Bueno</th>'+
								 '<th>Regular</th>'+
								 '<th>No Realiza</th>'+
							  '</tr>'+
							 '</thead>';
					   var total_visita   =0;
					   var pluginArrayArg = new Array();
					   var total_reg      = data.length;
					   //serv
					   var s_serv_v_e=0;
					   var s_serv_v_b=0;
					   var s_serv_v_r=0;
					   var s_serv_v_n=0;
					   //surti
					   var s_surti_v_e=0;	
					   var s_surti_v_b=0;
					   var s_surti_v_r=0;
					   var s_surti_v_n=0;	
					   //PRECIO
					   var s_pre_v_e=0;
					   var s_pre_v_b=0;
					   var s_pre_v_r=0;
					   var s_pre_v_n=0;
					   
					   for(var i=0;i<data.length;i++){
						   dato  = new Object();
						   d     = data[i];
						   //lleno los datos de la grafica nombre dele vendedor
						   dato.name    = d.nombres;
						   dato.y       = d.total_v;
						   //*******************************************************************
						   pluginArrayArg.push(dato);
						   //*******************************************************************
						   total_serv_v = d.total_serv_v;
						   total_surti_v= d.total_surti_v;
						   total_pre_v  = d.total_pre_v;
						   total        = d.total_v;
						   total_visita = total_visita+parseInt(d.total_v);
						   
						   
					       //SERVICIO
						   serv_v_e=Math.round(((d.serv_v_e/total_serv_v)*100)*100)/100;
						   s_serv_v_e=s_serv_v_e+serv_v_e;
						   serv_v_b=Math.round(((d.serv_v_b/total_serv_v)*100)*100)/100;
						   s_serv_v_b=s_serv_v_b+serv_v_b;
						   serv_v_r=Math.round(((d.serv_v_r/total_serv_v)*100)*100)/100;
						   s_serv_v_r=s_serv_v_r+serv_v_r;
						   serv_v_n=Math.round(((d.serv_v_n/total_serv_v)*100)*100)/100;
						   s_serv_v_n=s_serv_v_n+serv_v_n;
						   
						   
				          //SURTIDO
						   surti_v_e=Math.round(((d.surt_v_e/total_surti_v)*100)*100)/100;
						   s_surti_v_e=s_surti_v_e+surti_v_e;
						   surti_v_b=Math.round(((d.surt_v_b/total_surti_v)*100)*100)/100;
						   s_surti_v_b=s_surti_v_b+surti_v_b;
						   surti_v_r=Math.round(((d.surt_v_r/total_surti_v)*100)*100)/100;
						   s_surti_v_r=s_surti_v_r+surti_v_r;
						   surti_v_n=Math.round(((d.surt_v_n/total_surti_v)*100)*100)/100; 
						   s_surti_v_n=s_surti_v_r+surti_v_r;
						   //precio
						   
						   pre_v_e=Math.round(((d.pre_v_e/total_pre_v)*100)*100)/100;
						   s_pre_v_e=s_pre_v_e+pre_v_e;
						   pre_v_b=Math.round(((d.pre_v_b/total_pre_v)*100)*100)/100;
						   s_pre_v_b=s_pre_v_b+pre_v_b;
						   pre_v_r=Math.round(((d.pre_v_r/total_pre_v)*100)*100)/100;
						   s_pre_v_r=s_pre_v_r+pre_v_r;
						   pre_v_n=Math.round(((d.pre_v_n/total_pre_v)*100)*100)/100; 
						   s_pre_v_n=s_pre_v_n+pre_v_n;
						   						   
						   tb+='<tr>'+ 
						           '<td>'+d.n_filas+'</td>'+
								   '<td>'+d.titulo+'</td>'+
								   '<td>'+d.nombres+'</td>'+
								   '<td>'+total+'</td>'+
								   
								   '<td>'+serv_v_e+'</td>'+
								   '<td>'+serv_v_b+'</td>'+
								   '<td>'+serv_v_r+'</td>'+
								   '<td>'+serv_v_n+'</td>'+
								   
								   '<td>'+surti_v_e+'</td>'+
								   '<td>'+surti_v_b+'</td>'+
								   '<td>'+surti_v_r+'</td>'+
								   '<td>'+surti_v_n+'</td>'+
								   
								   '<td>'+pre_v_e+'</td>'+
								   '<td>'+pre_v_b+'</td>'+
								   '<td>'+pre_v_r+'</td>'+
								   '<td>'+pre_v_n+'</td>'+
								  '</tr>';
					   }//for
					   var jsonArray  = JSON.parse(JSON.stringify(pluginArrayArg));
					   
					   //arrays de las grafficas
					   
					   //SERVICIOS***********************************************************
					   var dato1  =new Object();
					   var dato12 =new Object();
					   var dato13 =new Object();
					   var dato14 =new Object();
					   var pluginArrayArg1=new Array();
                       //lleno los datos de la grafica nombre dele vendedor
					   dato1.name    = 'Execelente';
					   dato1.y       = Math.round(((s_serv_v_e/total_reg))*100)/100;
					   pluginArrayArg1.push(dato1);
				
					   dato12.name    = 'Bueno';
					   dato12.y       = Math.round(((s_serv_v_b/total_reg))*100)/100;
					   pluginArrayArg1.push(dato12);
					   
					   
					   dato13.name    = 'Regular';
					   dato13.y       = Math.round(((s_serv_v_r/total_reg))*100)/100;
					   pluginArrayArg1.push(dato13);
					   
					   dato14.name    = 'No Realiza';
					   dato14.y       = Math.round(((s_serv_v_n/total_reg))*100)/100;
					   pluginArrayArg1.push(dato14);
					   
					   var jsonArray1  = JSON.parse(JSON.stringify(pluginArrayArg1));
					   //*********************************************************************
					   //SURTIDOS ***********************************************************
					   
					   
					   var dato21=new Object();
					   var dato22=new Object();
					   var dato23=new Object();
					   var dato24=new Object();
					   var pluginArrayArg2=new Array();
                       //lleno los datos de la grafica nombre dele vendedor
					   dato21.name    = 'Execelente';
					   dato21.y       = Math.round(((s_surti_v_e/total_reg))*100)/100;
					   pluginArrayArg2.push(dato21);
					   
					   dato22.name    = 'Bueno';
					   dato22.y       = Math.round(((s_surti_v_b/total_reg))*100)/100;
					   pluginArrayArg2.push(dato22);
					   
					   dato23.name    = 'Regular';
					   dato23.y       = Math.round(((s_surti_v_r/total_reg))*100)/100;
					   pluginArrayArg2.push(dato23);
					   
					   dato24.name    = 'No Realiza';
					   dato24.y       = Math.round(((s_surti_v_n/total_reg))*100)/100;
					   pluginArrayArg2.push(dato24);
					   //*******************************************************************
					  
					   var jsonArray2  = JSON.parse(JSON.stringify(pluginArrayArg2));
					   //*********************************************************************
					   //PRECIOS  **********************************************************************
					   var dato31=new Object();
					   var dato32=new Object();
					   var dato33=new Object();
					   var dato34=new Object();
					   
					   
					   var pluginArrayArg3=new Array();
                       //lleno los datos de la grafica nombre dele vendedor
					   dato31.name    = 'Execelente';
					   dato31.y       = Math.round(((s_surti_v_e/total_reg))*100)/100;
					   pluginArrayArg3.push(dato31);
					   
					   dato32.name    = 'Bueno';
					   dato32.y       = Math.round(((s_surti_v_b/total_reg))*100)/100;
					   pluginArrayArg3.push(dato32);
					   
					   dato33.name    = 'Regular';
					   dato33.y       = Math.round(((s_surti_v_r/total_reg))*100)/100;
					   pluginArrayArg3.push(dato33);
					   
					   dato34.name    = 'No Realiza';
					   dato34.y       = Math.round(((s_surti_v_n/total_reg))*100)/100;
					   pluginArrayArg3.push(dato34);
					   //*******************************************************************
					
					   var jsonArray3  = JSON.parse(JSON.stringify(pluginArrayArg3));
					   //*********************************************************************
					   
					   
					   tb+='<thead>'+
					          '<tr>'+
							     '<th></th>'+
								 '<th></th>'+
								 '<th></th>'+
							     
								 '<th>'+total_visita+'</th>'+
								 //SERVICIOS TOTALES DE LOS PORCENTAHJES
								 '<th>'+Math.round(((s_serv_v_e/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_serv_v_b/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_serv_v_r/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_serv_v_n/total_reg))*100)/100+'</th>'+
								 //SURTIDO TOTALES DE LOS PORCENTAJES
								 '<th>'+Math.round(((s_surti_v_e/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_surti_v_b/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_surti_v_r/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_surti_v_n/total_reg))*100)/100+'</th>'+
								 //PRECIO TOTAL DE LOS PORCEBTAJES
								 '<th>'+Math.round(((s_pre_v_e/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_pre_v_b/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_pre_v_r/total_reg))*100)/100+'</th>'+
								 '<th>'+Math.round(((s_pre_v_n/total_reg))*100)/100+'</th>'+
							  '</tr>'+
							  '<tr>'+
							     '<th colspan="4"></th>'+
								 '<th colspan="4" style="text-align:center">100</th>'+
								 '<th colspan="4" style="text-align:center">100</th>'+
								 '<th colspan="4" style="text-align:center">100</th>'+
							  '</tr>'
							  
							'</thead>';
					   $("#result").html(tb);
					   $("#btn_consultar").attr("disabled",false);
					   if(mes_ini==mes_fin){
						   msj=' mes de '+ObtenerMes(mes_ini);
					   }else{
						  msj=' mes de '+ObtenerMes(mes_ini)+' al mes de '+ObtenerMes(mes_fin);   
					   }
					   Grafica(jsonArray,'N° DE VISITAS POR VENDEDOR DEL '+msj,'grafica','barra');
					   Grafica(jsonArray1,'Porcentajes de Calidad de servicios del '+msj,'g_serv','pie');
					   Grafica(jsonArray2,'Porcentajes de Calidad de surtidos del  '+msj,'g_surti','pie');
					   Grafica(jsonArray3,'Porcentajes de Calidad de precios del   '+msj,'g_precios','pie');
					   $("#DvTabs").show();
				}else{
					    $("#DvTabs").hide();
				      	$("#btn_consultar").attr("disabled",false);
			            $("#result").html('');	
				}
			}//DATA
   });
}
//

function Grafica(jsonArray,titulo,container,tipo){


//alert(JSON.stringify(jsonArray));
if(tipo == 'barra'){//GRAFICA DE BARRAS
		Highcharts.chart(container, {
			chart: {
				type: 'column'
			},
			title: {
				text: titulo
			},
			subtitle: {
				text: ''
			},
			xAxis: {
				type: 'category'
			},
			yAxis: {
				title: {
					text: 'Cantidad de visitas'
				}
		
			},
			legend: {
				enabled: false
			},
			plotOptions: {
				series: {
					borderWidth: 0,
					dataLabels: {
						enabled: true,
						format: '{point.y:f}'
					}
				}
			},
		
			tooltip: {
				headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
				pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:f}</b> visitas <br/>'
			},
		
			series: [{
				name: '',
				colorByPoint: true,
				data:  jsonArray
				}]
		 
		});
}else{//GRAFICA DE PIE
		Highcharts.chart(container, {
			chart: {
				plotBackgroundColor: null,
				plotBorderWidth: null,
				plotShadow: false,
				type: 'pie'
			},
			title: {
				text: titulo
			},
			tooltip: {
				pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
			},
			plotOptions: {
				pie: {
					allowPointSelect: true,
					cursor: 'pointer',
					dataLabels: {
						enabled: true,
						format: '<b>{point.name}</b>: {point.percentage:.1f} %',
						style: {
							color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
						}
					}
				}
			},
			series: [{
				name: 'Brands',
				colorByPoint: true,
				data: jsonArray
			}]
		});
}
}
//
$(document).ready(function(e) {
 CargarRoles();
 CargarDate();   
//consultar
$("#btn_consultar").click(function(){
	GenerarTabulacion();
});

//verifico la organizacion de ventas para determinar la oficina
var OfcN = OficinasVentas('N');
$("#oficina").html(OfcN);
  //$('#rol').multipleSelect();
  $("#rol").multipleSelect({
            width: '100%',
            multiple: true,
            multipleWidth: 250
        });

$("#rol").multipleSelect("setSelects",Ids);
$("#tabs").hide();

});