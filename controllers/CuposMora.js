var table=null;

function LoadImg(texto){
	html='<img src="../resources/icons/preloader.gif" class="img-fluid "/><div>'+texto+'</div>';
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

//Funcion para carga de zonas de ventas para consulta de pedidos
function PermisosZonas(){
	var rol = $("#Rol").val();
	var sw  = 0;
	$.ajax({
		type    : "POST",
		encoding: "UTF-8",
		url     : "../models/PW-SAP.php",
		async   : false,
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		},
		beforeSend : function(){
		},
		data: {
			op  : "S_PERMISO_ZONA",
			rol : rol
		},
		success: function(data){
			if(data.length > 0){sw = 1}
		}
	}).fail(function(data){
	console.error(data);
	});
	return sw;
}
function ZonasVentas(oficina){
	
	var sw    = PermisosZonas();

	var idUsr = $("#TxtIdu").val();
    $.ajax({
			type    : "POST",
			url     : "../models/Presupuesto.php",
			async   : false,
			dataType: "json",
			beforeSend : function(){
			},
			data: {
				op    : "S_ZONAS_VENTA",
				sw    : sw,
				idUsr : idUsr,
				oficina:oficina
			},
			success: function(data){
			   var zonas = '';
			   if(data.length > 0){
				   if(sw == 1){
					 zonas = '<option value="0">000000 - TODAS</option>'; 
				   }
				   for(var i=0;i<data.length;i++){
					   zonas+='<option value="'+data[i].zona+'">'+data[i].zona+' - '+data[i].descripcion+'</option>';
				   }//for	
			   }else{
			     zonas = '<option value="999999">NO TIENE ZONA ASIGNADA SOLICITAR AL ADMINISTRADOR</option>';
			   }
			   $("#txtZonas").html(zonas);
			}
	}).fail(function(data){
		console.error(data);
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
						$("#meses").append('<option value="'+j+'" selected>'+ObtenerMes(j)+' (Actual)</option>');
					}else{
						$("#meses").append('<option value="'+j+'">'+ObtenerMes(j)+'</option>');
					}
					
					
				  }
				   
			   }
			}
		});
	
}
//
function sortJSON(data, key, orden) {
    return data.sort(function (a, b) {
        var x = a[key],
        y = b[key];

        if (orden === 'asc') {
            return ((x < y) ? -1 : ((x > y) ? 1 : 0));
        }

        if (orden === 'desc') {
            return ((x > y) ? -1 : ((x < y) ? 1 : 0));
        }
    });
}



//
function ConsultarPresupuesto(pag){
	
  var mes         = $("#meses").val();
  var anio        = $("#ano").val();
  var zona        = $("#txtZonas").val();
  var Oficina     = $("#SlcOficina").val();	
  var PagActual   = pag;  
  var Filtro      = $("#FiltroFechas").val();
  var fhIni       = $("#fhIni").val();
  var fhFin       = $("#fhFin").val();
  var ClasePedido = $("#txtClasePedido").val();

 $.ajax({     
		  url      : "../models/CuposMora.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			           op          : "S_CUMPLIMIENTO_CARTERA" ,
		               mes         : mes,
					   anio        : anio,
					   zona        : zona,
					   pag         : pag,
					   Oficina     : Oficina,
					   Filtro      : Filtro,
					   fhIni       : fhIni,
					   fhFin       : fhFin,
					   ClasePedido : ClasePedido
					 }),
		  dataType : "json",
		  beforeSend: function(){
		     LoadImg('CONSULTANDO INFORMACIÓN...');
			  $('#TableView tbody').empty();
		  },
		  async    : true,
		  success  : function(resp){//console.log(resp); //return false; 
			    UnloadImg();  
			    data = resp.datos;
			  
				sortJSON(data,'prom_venta_3mes','desc');
			  			    
			    if(data.length>0){
					//variables 
					let sum_prom_vta_3             = 0;
					let sum_prom_vta_6             = 0;
					let total_trimestre            = 0;
					let total_presupuesto_cartera  = 0;
					let total_recaudo              = 0;  
					let suma_part                  = 0;
					let DiasLaborales              = 0;
					let DiasLaboralesTranscurridos = 0;
					let vlr_participacion		   = 0;					
					let PromDiaVentas              = 0;
				    let PromDiaTeleVentas          = 0;
					let NewArray                   = [];
					let NewArrayReal               = [];
					let TotalCupos                 = 0;
					let TotalCupoCompometido       = 0;
					let TotalCartera_10_dias       = 0;
					let TotalRecaudoReal           = 0;
					
					for(var i=0;i<data.length;i++){
						 
					var d = data[i];
					let fecha = new Date();
					let diaActual = fecha.getDate();

					suma_part = suma_part+parseFloat(d.participacion);
				    suma_part = Math.round(suma_part*100)/100;	
					TotalCupos = TotalCupos + parseFloat(d.cupo_credito);
					TotalCupoCompometido = TotalCupoCompometido + parseFloat(d.cupo_comprometido);
					TotalCartera_10_dias = TotalCartera_10_dias + parseFloat(d.cartera_10_dias);
						
					TotalRecaudoReal     = TotalRecaudoReal +(parseFloat(d.presupuesto_cartera) - parseFloat(d.recaudo_real))	
					var pcj_cupo_comprometido = 0;
					if(d.cupo_credito > 0){
						pcj_cupo_comprometido = ((d.cupo_comprometido / d.cupo_credito)*100);
					}
		
						  let  det ={
							   'n_filas'           : d.n_filas,
							   'codigo_sap'        : d.codigo_sap,
							   'nit'               : d.nit,
							   'nombres'           : d.nombres,
							   'razon_comercial'   : d.razon_comercial,
							   'departamento'      : d.departamento,
							   'ciudad'            : d.ciudad,
							   'pre_cartera'       : d.presupuesto_cartera,
							   'recaudo'           : d.recaudo,
							   'recaudo_real'      : d.recaudo_real,
							   'vis_vendedor'      : d.vis_vendedor,
							   'vis_televendedor'  : d.vis_televendedor,
							   'vis_vendedor_c'    : d.vis_vendedor_c,
							   'vis_televendedor_c': d.vis_televendedor_c,
							   'vendedor'          : d.vendedor,
							   'televendedor'      : d.televendedor,
							   'prom_venta_3mes'   : d.prom_venta_3mes,
							   'prom_venta_6mes'   : d.prom_venta_6mes,
							   'oficina_ventas'    : d.oficina_ventas,
							   'participacion' 	   : d.participacion,
							   'ac_participacion'  : suma_part,
							   'zona_ventas' 	   : d.zona_ventas,
							   'zona_descripcion'  : d.zona_descripcion,
							   'obj_televentas'    : d.objetivo_televentas,
							   'obj_ventas'        : d.objetivo_ventas,
							   'grupo1'            : d.grupo1,
							   'desc_grupo1'       : d.desc_grupo1,
							   'grupo2'            : d.grupo2,
							   'cupo_credito'      : d.cupo_credito,
						       'cupo_comprometido' : d.cupo_comprometido,
							   'cupo_disponible'   : (parseFloat(d.cupo_credito)-parseFloat(d.cupo_comprometido) ),
						       'cartera_10_dias'   : d.cartera_10_dias,
							   'lista'             : d.lista,
							  
							   'tipo'  			   : d.clasificacion,
							   'pcj_comprometido'  : pcj_cupo_comprometido,
							  
						   }//det={
						  
						  SlcClasifica = $("#Clasificaciones").val();
						
						  if(SlcClasifica != '-'){
							if(Cla == SlcClasifica){
								NewArray.push(det);
							}   
						  }else{
							   NewArray.push(det);
						  }
			               
						      DiasLaborales  = (d.DiasLaborales);
							  DiasLaboralesTranscurridos = (d.DiasLaboralesTranscurridos);
							  total_presupuesto_cartera=total_presupuesto_cartera+parseFloat(d.presupuesto_cartera);
							  total_recaudo=total_recaudo+parseFloat(d.recaudo);
							    
					    }// for

			        
		$("#p_cump_cartera").html(formatNum(total_recaudo,'$'));
		$("#p_pres_cartera").html(formatNum(total_presupuesto_cartera,'$'));		
		$("#p_pcj_cartera").html((Math.round(((total_recaudo/total_presupuesto_cartera)*100)*100)/100)+'%');
		//-------			
		$("#p_dias_laborales").html(DiasLaborales);
		$("#p_dias_transcurridos").html(DiasLaboralesTranscurridos);
		$("#p_dias_restantes").html(parseFloat(DiasLaborales)-parseFloat(DiasLaboralesTranscurridos));
		//-------
		$("#p_cupo_otorgados").html(formatNum(TotalCupos,'$'));
		$("#p_cupos_usados").html(formatNum(TotalCupoCompometido,'$'));
	    $("#p_pcj_disponible").html((100-Math.round(((TotalCupoCompometido/TotalCupos)*100)*100)/100)+'%');
		//-------
		$("#ven_cupo_comprometido").html(formatNum(TotalCupoCompometido,'$'));
		$("#ven_10_dias").html(formatNum(TotalCartera_10_dias,'$'));
		$("#ven_cartera_vencida").html((Math.round(((TotalCartera_10_dias/TotalCupoCompometido)*100)*100)/100)+'%');
		//-------
		$("#meta_pres_cartera").html(formatNum(total_presupuesto_cartera,'$'));
		$("#meta_recaudo_cartera").html(formatNum(TotalRecaudoReal,'$'));
		$("#meta_cumple_cartera").html((Math.round(((TotalRecaudoReal/total_presupuesto_cartera)*100)*100)/100)+'%');
					
					
					
					
	
		if ( $.fn.dataTable.isDataTable( '#TableView' ) ) {
			table.destroy();	
		 }
					table=$('#TableView').DataTable({
						data: NewArray,
						dom: 'Bfrtip',
						processing: true,
						deferRender: true,
						pageLength: 1000,
						scrollX: true, 
						scrollCollapse: true,  
						scrollY: "54vh", 
						fixedHeader: true,
						ordering: false,
						language: {
									info: '[ _START_ A _END_ ] De _TOTAL_ Registros',
									infoEmpty:      '0 A 0 De 0 ',
									infoFiltered:   '( Total _MAX_ )',
									zeroRecords:    'No se encontraron registros',
									paginate: {
											first:      'Prr<span>T</span>',
											last:       'Ult',
											next:       'Sig',
											previous:   'Ant'
									},
									processing:     "Procesando...",						
						 },
						buttons: [
							'copy', 'csv', 'excel' //, 'pdf', 'print'
						],
						footerCallback: function ( row, data, start, end, display ) {
                        },
						columns: [
							{  
							   data      : 'n_filas',
							   title     : 'FILAS' ,
							   className : ''//,
							   //render	 : $.fn.dataTable.render.number('.', ',', 0, '$')

							},
							{ 
								data : 'codigo_sap',
								title: 'CODIGO' 
							},
							{ 
								data : 'nit',
								title: 'NIT' 
							},
							{ 
								data : 'nombres',
								title: 'CLIENTE' 
							},
							{ 
								data : 'razon_comercial',
								title: 'RAZON' 
							},
							{ 
								data : 'departamento',
								title: 'DEPARTAMENTO' 
							},
							{ 
								data  : 'ciudad', 
								title : 'CIUDAD' 
							},
							//Nuevo cambio de raul 2022-11-19
							{
								data : 'tipo',
								title: 'TIPO CLIENTE' 
							},
							{ 
								data   : 'pre_cartera',//10
								title  : 'PRESUPUESTO CARTERA',
								render: $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							{ 
								data   : 'recaudo',//11
								title  : 'RECAUDO',
								render: $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							{ 
								data   : 'recaudo_real',//12
								title  : 'PENDIENTE RECAUDO',
								render: $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							
							{ 
								data : 'vendedor',//15
								title: 'VENDEDOR' 
							},
							{ 
								data : 'televendedor',//16
								title: 'TELEVENDEDOR' 
							},
							{ 
								data   : 'prom_venta_3mes',//17
								title  : 'PROM VTA 3 MESES',
								render : $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							{ 
								data   : 'prom_venta_6mes',//18
								title  : 'PROM VTA 6 MESES',
								render : $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							{ 
								data : 'oficina_ventas',
								title: 'OFICINA' 
							},
							{
								data : 'participacion',
								title: 'PARTICIPACION ' 
							},
							{
								data : 'ac_participacion',
								title: 'ACUM. PARTICIPACION ' 
							},
							
							{
								data : 'zona_ventas',
								title: 'ZONA' 
							}
							,
							{
								data : 'zona_descripcion',
								title: 'ZONA DESCRIPCION' 
							},
							{ 
								data : 'grupo1',
								title: 'GRUPO1' 
							},
							{ 
								data : 'desc_grupo1',
								title: 'GRUPO1 DESCRIPCION' 
							},
							
							//Cupo de credito modificacion 2023-06-20
							
							{ 
								data : 'lista',
								title: 'LISTA'
							},
							{ 
								data : 'cupo_credito',
								title: 'CUPO CREDITO',
								render: $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							
							{ 
								data : 'cupo_comprometido',
								title: 'CUPO COMPROMETIDO',
								render: $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							
							{ 
								data : 'cupo_disponible',
								title: 'CUPO DISPONIBLE',
								render: $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							
							{ 
								data : 'cartera_10_dias',
								title: 'VEN.> 10 DIAS',
								render: $.fn.dataTable.render.number(',', '.', 0, '$')
							},
							{ 
								data : 'pcj_comprometido',
								title: 'PCJ CUPO COMPROMETIDO',
								render: $.fn.dataTable.render.number(',', '.', 2, '')
							},
							

						]
					 
					});
					
					$("#result").html("");
					$("#FilaTotales").show();

					$('#TableView').on('dblclick','tr',function(e){
						e.stopPropagation()                       
						let rowID = $(this).find('td').eq(0).html();            
						alert(rowID);
					})

				 }else{
					 
					 table = $('#TableView').DataTable(); 
                     table.clear().draw().destroy();						
					 $("#result").html("<div class='alert alert-danger'>NO SE ENCONTRARON REGISTROS...</div>");
				 	 $("#Paginacion").html(""); 
					 $("#FilaTotales").hide();
				 }
			}
	   }).fail(function(data){
		   console.error(data);
	 	   UnloadImg();// return false;
	       $("#result").html("<div class='alert alert-danger'>LA CONSULTA HA TARDADO DEMASIADO, SALGA Y VUELVA A INTENTARLO...</div>");
	   });
}

function AddObjVisita(ob,valor,tipo){
  
  let codigo_sap = $.trim($(ob).parent().parent().find('td').eq(1).html());
  let oficina    = $.trim($(ob).parent().parent().find('td').eq(28).html());
  let org        = $.trim($("#Organizacion").val());
  let RolId      = $.trim($("#TxtRolId").val());
  const fecha    = new Date();
  const hoy      = fecha.getDate();

  if(parseInt(hoy) <= 6){
		  if(RolId == 1 ||
			 RolId == 3 ||
			 RolId == 13 ){
			$.ajax({     
				  url      : "../models/Presupuesto.php",
				  global   : false,
				  type     : "POST",
				  data     : ({
					   op         : "u_terceros_visita_objetivos",
					   codigo_sap : codigo_sap,
					   oficina    : oficina,
					   org        : org,
					   valor      : valor,
					   tipo       : tipo
				  }),
				  dataType : "json",
				  async    : false,
				  success  : function(data){
					   console.log(data);
				  }
			});
		  }else{
			  Swal.fire('Oops','No esta autorizado a modificar esto','error');
		  }
	}else{
	  Swal.fire('Oops','No es posible modificarlo en esta fecha  / Solo se permiten el primer dia de cada mes','error');
	}
}

function CalcularClasificacion(valor,prom_3_mes){
	cl="";
	
	if(valor>=0 && valor<=30){
		cl="AA";
	}
	if(valor>30 && valor<=50){
		cl="A";
	}
	if(valor>50 && valor<=80){
		cl="B";
	}
	if(valor>80){
		if(parseFloat(prom_3_mes) >= 2000000){
			cl="C";
		}else if(parseFloat(prom_3_mes) >= 500000 && parseFloat(prom_3_mes) < 2000000){
			cl="D";	 
	    }else if(parseFloat(prom_3_mes) < 500000){
			cl="E";	 
		}
		
	}
	return cl;
}
function Exportar(){
  var mes = $("#meses").val();
  var ano = $("#ano").val();
  var zona = $("#txtZonas").val(); 
  var oficina = $("#SlcOficina").val();
  window.open("../resources/Excel/ExcelCumplimientoPresupuesto.php?ano="+ano+"&mes="+mes+"&zona="+zona+"&oficina="+oficina,"_self");
 
}

function ExportExcel(e){
	window.open('data:application/vnd.ms-excel;base64,' + $.base64.encode($("#result").html()));
    e.preventDefault(); 	
}


function exportTableToExcel(tableID, filename = ''){
    var downloadLink;
    var dataType = 'application/vnd.ms-excel;base64';
    var tableSelect = document.getElementById(tableID);
    var tableHTML = $.base64.encode(tableSelect.outerHTML.replace(/ /g, '%20'));
    
    // Specify file name
    filename = filename?filename+'.xls':'excel_data.xls';
    
    // Create download link element
    downloadLink = document.createElement("a");
    
    document.body.appendChild(downloadLink);
    
    if(navigator.msSaveOrOpenBlob){
        var blob = new Blob(['ufeff', tableHTML], {
            type: dataType
        });
        navigator.msSaveOrOpenBlob( blob, filename);
    }else{
        // Create a link to the file
        downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
    
        // Setting the file name
        downloadLink.download = filename;
        
        //triggering the function
        downloadLink.click();
    }
}


//
$(document).ready(function(e){
	
	$("#btn_exportar").click(function(e){
		d=new Date();
		fnExcelReport('tdPresupuesto');
	});
	
	$("#fhIni,#fhFin").val(FechaActual2());
	$("#fhIni,#fhFin").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'yy-mm-dd',
			 width:100,
			 heigth:100
	 });
	if($("#FiltroFechas").val() == 'N'){
	  $("#fhIni").attr('disabled',true);
	  $("#fhFin").attr('disabled',true);
	}else{
	  $("#fhIni").attr('disabled',false);
	  $("#fhFin").attr('disabled',false);
	}
	$("#FiltroFechas").change(function(){
		if($("#FiltroFechas").val() == 'N'){
		  $("#fhIni").attr('disabled',true);
		  $("#fhFin").attr('disabled',true);
		}else{
		  $("#fhIni").attr('disabled',false);
		  $("#fhFin").attr('disabled',false);
		}	
	})
    $("#Clasificaciones").change(function(){
		$(".tdPresupuesto tr:gt(0)").show();
		 filas=$(".tdPresupuesto tr:gt(0)").length;
		 Cla=$.trim($(this).val());
		 if(filas>0){
			 $(".tdPresupuesto tr:gt(0)").each(function(index, element) {
				 tmp=$(this).find("td").eq(20).html();
				 if($("#Clasificaciones").val()!='-'){
				   if(Cla==tmp){
						$(this).show();
				   }else{
						  $(this).hide();	
						}
				 }else{
					 $(this).show();
				 }
            });
		 }else{
			 $(".tdPresupuesto tr:gt(0)").show();
		 }
	});
   $("#SlcOficina").html(OficinasVentas('S'));
   $("#SlcOficina").change(function(){
	 ZonasVentas( $(this).val() );
   })
   ZonasVentas($("#Organizacion").val());
   CargarDate();
   $("#btn_consultar").click(function(){
	$("#contenedor_cvolante1").hide();
	$("#contenedor_cvolante2").hide();
	$("#contenedor_cvolante3").hide();
	  ConsultarPresupuesto(1);
   });
	 //LoadImg('Prueba de texto ...');
});