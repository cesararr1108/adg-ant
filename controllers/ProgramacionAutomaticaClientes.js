bloquear =true;

$(document).ready(function(e) {
/*
	if($("#TxtRolId").val()!=1){
		$("body").html(`
		    <div class=" d-flex justify-content-center flex-column align-items-center">
					<img src="../resources/images/handyman_2767694.png" width="200" class="img-fluid">
					<h4>Este modulo se encuentra actualmente en modificacion ! . 
					<br><small class="text-center  font-weight-light">Estaremos informando en tanto este listo!</small>
					</h4> 
			</div>
		`);
	}*/

	$(document).keydown(function(event) {
		if (event.key === "Escape" || event.keyCode === 27) {
			$("#handsontable").removeClass("full-screen");
		}
	});


 $("#lockInput").click(async function(){
	
	bloquear=!bloquear;
  //background-color: transparent !important;
	$(".swal2-modal ,.swal2-show ,.swal2-loading").css('background-color','#ffff !important')

	texto = bloquear ? 'Desbloqueando casillas':'Bloqueando casillas'
	showLoadingSwalAlert2(texto+' casillas',false)

	setTimeout(async function(){
		if(!bloquear){
			$(this).html(`<i class="bi bi-unlock"></i>`)
			$(this).removeClass("btn-outline-danger").addClass("btn-outline-success")
			await $('#TableView tbody tr td').find("input").attr("disabled",bloquear).removeClass("disabled");
			dissminSwal();
			$(".swal2-modal ,.swal2-show ,.swal2-loading").css('background-color','transparent  !important')
		}else{
			$(this).html(`<i class="bi bi-lock"></i>`)
			$(this).removeClass("btn-outline-success").addClass("btn-outline-danger")
			await $('#TableView tbody tr td').find("input").attr("disabled",bloquear).addClass("disabled");
			dissminSwal();
			$(".swal2-modal ,.swal2-show ,.swal2-loading").css('background-color','transparent  !important')
		}
		
		
	},500)
	
	

 })

 $(".select2").change(function(){

	texto =$.trim($(".select2 option:selected").text());
	nuevo = dataPost.filter(item=> item.ZONA == texto )
	renderTable(nuevo)
 });

   $("#SlcOficina").html(OficinasVentas('S'));   
   $("#SlcOficina").change(function(){
	  ZonasVentas($(this).val())
   });
	
	ZonasVentas($("#Organizacion").val());
	// consulta la informacion
	$("#btn_consultar").click( function(){
		ListarClientes();
	}) ; 

	expandir =false;
	
	$("#expandir").click(function(){
		$("#handsontable").addClass("full-screen");
	})
	$('#TableView').on('focusout','input',function(){
		$input = $(this);
		$input.parent().parent().removeClass("alert-primary")
	});

	$('#TableView').on('focus','input',function(){
		 $input = $(this);
         $td = $input.closest('td');
		 $td.closest('tr').addClass("alert-primary");
	})

});
function PermisosZonas(){
	var rol = $("#TxtRolId").val();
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

textocontact=''

const filtroArray = (dato) => {
    return new Promise((resolve, reject) => {
        try {
            // Asegúrate de que dataPost es accesible aquí y es un arreglo
            const newArr = dataPost.filter(item => 
                item.NOMBRES.includes(dato) || 
                item.RAZON_COMERCIAL.includes(dato) || 
                item.ZONA.includes(dato)
            );
            resolve(newArr);
        } catch (error) {
            reject(error); // Maneja cualquier error que pueda ocurrir
        }
    });
};



async function filterTable(query, columnIndexes) {
    const rows = document.querySelectorAll('#TableView tbody tr');
    query = query.toLowerCase(); // Normaliza la consulta para evitar problemas de mayúsculas/minúsculas

    rows.forEach(async (row) => {
        const cells = row.querySelectorAll('td');
        const matches = await Array.from(cells).some((cell, index) => {
            return columnIndexes.includes(index) && cell.textContent.toLowerCase().includes(query);
        });
        row.style.display = matches ? '' : 'none';
    });
}



const tabularInput =(ob,e)=>{
	
	tecla = (document.all) ? e.keyCode : e.which; // 2

	var $input = $(ob);

	// Encontrar el <td> que contiene el <input>
	var $td = $input.closest('td');

	// Encontrar la fila (tr) que contiene el <td>
	var $tr = $td.closest('tr');

	// Encontrar el índice del <td> dentro de la fila
	var columnIndex = $tr.find('td').index($td);
	var rowIndex    = $tr.index();
/*
		if (tecla < 48 || tecla > 57) {
			//$("#text-search").text($input.val()).show();
			var valortecla= e.key;

            // Mostrar el valor de la tecla en el div
			textocontact=textocontact+valortecla;
			textocontact= textocontact.toUpperCase()
            document.getElementById('text-search').textContent = textocontact;
			//busco en la columna de cliente y de zona 

			$("#text-search").show();
			
			setTimeout(function(){
				

				$("#text-search").hide();
				textocontact=''
			
			},1500)
		}
	
*/
	switch(tecla){
		case 37:console.log(tecla)
			$('#TableView tbody tr').eq(rowIndex).find("td").eq(columnIndex-1).find("input").focus().select();
		break;
		case 38: 
			//$tr.prev().find("td").eq(columnIndex).find("input").focus();
			$('#TableView tbody tr').eq(rowIndex-1).find("td").eq(columnIndex).find("input").focus().select();
		break;
		case 39: 
		    $('#TableView tbody tr').eq(rowIndex).find("td").eq(columnIndex+1).find("input").focus().select();
		break;
		case 40:
			$('#TableView tbody tr').eq(rowIndex+1).find("td").eq(columnIndex).find("input").focus().select();
		break;
	}
	
	e.preventDefault();
}

dataPost =[];

const renderTable =(resp)=>{

	if(resp.length>0){

		zonas_resp = resp.map(item=> $.trim(item.ZONA))

		const uniqueArray = [...new Set(zonas_resp)];
		const uniqueKeys = Array.from(new Set(
			resp.flatMap(item => Object.keys(item))
		));

		const example = document.getElementById("handsontable");
		let isProcessingChange = false; // Bandera para controlar el estado del cambio
		
		let colWidthsArr =[];
		let colHeadersArr =[];
		let columnsArr =[];

		if($("#rol_venta").val()==12){
			colWidthsArr = [60,50,60,300,300,200,100,150,120,120,120,120,120,120];
			colHeadersArr = ['C.SAP',
			'ORG',
			'OFICINA',
			'NOMBRES',
			'RAZÓN',
			'ZONA',
			'CLASIFICACION',
			'SEMANA',
			'TEL. LUNES',
			'TEL. MARTES',
			'TEL. MIERCOLES',
			'TEL. JUEVES',
			'TEL. VIERNES',
			'TEL. SABADO'];
			columnsArr=[
				{ data: "CODIGO_SAP", type: "text" ,readOnly:true},
				{ data: "ORG", type: "text",readOnly:true },
				{ data: "OFICINA_VENTAS", type: "text",readOnly:true },
				{ data: "NOMBRES", type: "text",readOnly:true},
				{ data: "RAZON_COMERCIAL", type: "text",readOnly:true },
				{ data: "ZONA", type: "text" ,readOnly:true},
				{ data: "CLASIFICACION", type: "text",readOnly:true,className: 'text-center'},
				{ data: "SEMANA", type: "numeric",readOnly:true,className: 'text-center font-weight-bold'},
				{ data: "T_LUNES", type: "checkbox" , className: 'text-center'},
				{ data: "T_MARTES", type: "checkbox" , className: 'text-center'},
				{ data: "T_MIERCOLES", type: "checkbox" , className: 'text-center'},
				{ data: "T_JUEVES", type: "checkbox" , className: 'text-center'},
				{ data: "T_VIERNES", type: "checkbox" , className: 'text-center'},
				{ data: "T_SABADO", type: "checkbox" , className: 'text-center'}
			]


		}else if($("#rol_venta").val()==14){
			colWidthsArr = [60,50,60,300,300,200,100,150,120,120,120,120,120,120];
			colHeadersArr = ['C.SAP',
			'ORG',
			'OFICINA',
			'NOMBRES',
			'RAZÓN',
			'ZONA',
			'CLASIFICACION',
			'SEMANA',
			'VEN. LUNES',
			'VEN. MARTES',
			'VEN. MIERCOLES',
			'VEN. JUEVES',
			'VEN. VIERNES',
			'VEN. SABADO'];
			columnsArr=[
				{ data: "CODIGO_SAP", type: "text" ,readOnly:true},
				{ data: "ORG", type: "text",readOnly:true },
				{ data: "OFICINA_VENTAS", type: "text",readOnly:true },
				{ data: "NOMBRES", type: "text",readOnly:true},
				{ data: "RAZON_COMERCIAL", type: "text",readOnly:true },
				{ data: "ZONA", type: "text" ,readOnly:true},
				{ data: "CLASIFICACION", type: "text",readOnly:true,className: 'text-center'},
				{ data: "SEMANA", type: "numeric",readOnly:true,className: 'text-center font-weight-bold'},
				{ data: "V_LUNES", type: "checkbox" , className: 'text-center' },
				{ data: "V_MARTES", type: "checkbox" , className: 'text-center'},
				{ data: "V_MIERCOLES", type: "checkbox" , className: 'text-center'},
				{ data: "V_JUEVES", type: "checkbox" , className: 'text-center'},
				{ data: "V_VIERNES", type: "checkbox" , className: 'text-center'},
				{ data: "V_SABADO", type: "checkbox" , className: 'text-center'}
			]

		}else{
			colWidthsArr = [60,50,60,300,300,200,100,150,120,120,120,120,120,120,120,120,120,120,120,120];
			colHeadersArr = ['C.SAP',
			'ORG',
			'OFICINA',
			'NOMBRES',
			'RAZÓN',
			'ZONA',
			'CLASIFICACION',
			'SEMANA',
			'VEN. LUNES',
			'VEN. MARTES',
			'VEN. MIERCOLES',
			'VEN. JUEVES',
			'VEN. VIERNES',
			'VEN. SABADO',
			'TEL. LUNES',
			'TEL. MARTES',
			'TEL. MIERCOLES',
			'TEL. JUEVES',
			'TEL. VIERNES',
			'TEL. SABADO'];

			columnsArr=[
				{ data: "CODIGO_SAP", type: "text" ,readOnly:true},
				{ data: "ORG", type: "text",readOnly:true },
				{ data: "OFICINA_VENTAS", type: "text",readOnly:true },
				{ data: "NOMBRES", type: "text",readOnly:true},
				{ data: "RAZON_COMERCIAL", type: "text",readOnly:true },
				{ data: "ZONA", type: "text" ,readOnly:true},
				{ data: "CLASIFICACION", type: "text",readOnly:true,className: 'text-center'},
				{ data: "SEMANA", type: "numeric",readOnly:true,className: 'text-center font-weight-bold'},
				{ data: "V_LUNES", type: "checkbox" , className: 'text-center' },
				{ data: "V_MARTES", type: "checkbox" , className: 'text-center'},
				{ data: "V_MIERCOLES", type: "checkbox" , className: 'text-center'},
				{ data: "V_JUEVES", type: "checkbox" , className: 'text-center'},
				{ data: "V_VIERNES", type: "checkbox" , className: 'text-center'},
				{ data: "V_SABADO", type: "checkbox" , className: 'text-center'},
				{ data: "T_LUNES", type: "checkbox" , className: 'text-center'},
				{ data: "T_MARTES", type: "checkbox" , className: 'text-center'},
				{ data: "T_MIERCOLES", type: "checkbox" , className: 'text-center'},
				{ data: "T_JUEVES", type: "checkbox" , className: 'text-center'},
				{ data: "T_VIERNES", type: "checkbox" , className: 'text-center'},
				{ data: "T_SABADO", type: "checkbox" , className: 'text-center'}
			]
		}


		const hot=new Handsontable(example, {
		  data:resp,
		  height: $(window).height()-10,
		  colWidths: colWidthsArr,
		  colHeaders: colHeadersArr,
		  columns: columnsArr,
		  //cell: customConfigArray,
		  cells(row, col, prop) {
			const cellProperties = {};
			const columnsToStyle = [8, 9, 10, 11, 12, 13]; // Índices de columnas que deseas estilizar
			const columnsToStyle2 = [14, 15, 16, 17, 18, 19]; // Índices de columnas que deseas estilizar

			if($("#rol_venta").val()!=12 && $("#rol_venta").val()!=14){

				if (columnsToStyle.includes(col)) {
					cellProperties.className = 'td-success'; // Aplica la clase de fondo
				}
				if (columnsToStyle2.includes(col)) {
					cellProperties.className = 'td-danger'; // Aplica la clase de fondo
				}
				return cellProperties;
			}

			if($("#rol_venta").val()==12 || $("#rol_venta").val()==14 ){

				if (columnsToStyle.includes(col)) {
					if($("#rol_venta").val()==12 ){
						cellProperties.className = 'td-success'; // Aplica la clase de fondo
					}else{
						cellProperties.className = 'td-danger'; // Aplica la clase de fondo
					}
				}
				return cellProperties;
			}

		},
		afterChange:async  function(changes, source) {
			if (source === 'loadData' || isProcessingChange) {
				return; // Ignorar cambios causados por la carga de datos inicial
			}

			isProcessingChange = true; 	

			if (changes) {
				//changes.forEach(async ([row, prop, oldValue, newValue]) => {
				for (const [row, prop, oldValue, newValue] of changes) {
				//const colIndex = hot.getCoords(); // Obtener índice de columna basado en nombre
					const rowData = hot.getDataAtRow(row);
					console.log({
						rowData
					})
					dataSend ={
						dia :prop,
						valor:newValue,
						semana:rowData[7],
						codigo_sap : rowData[0],
						organizacion_ventas :rowData[1],
						dias: rowData.slice(8),// Toma los datos desde la posición 7,
					}
					console.log({dataSend})
					  try {
                            const resp = await enviarPeticion({
                                        link: '../models/ProgramacionAutomaticaClientes.php',
                                        op: 'changeProg',
                                        dataSend,
										rol:$("#rol_venta").val()
                            });

                        if (!resp.ok) {
                            throw new Error('Error en la petición');
                        }
                    } catch (error) {
                                    // Revertir el valor a su estado anterior en caso de error
                        // hot.setDataAtCell(row, colIndex, oldValue);
						hot.setDataAtRowProp(row, prop, oldValue);
                        console.error('Error al guardar el cambio:', error);
                    }
				};
			}
			isProcessingChange = false; // Restablecer la bandera
		}/*
		  afterChange(change, source) {
			console.log({
				data : JSON.stringify({ data: change })
			})
		  }*/,
		  dropdownMenu: true,
		  hiddenColumns: {
			indicators: true,
		  },
		  contextMenu: true,
		  multiColumnSorting: true,
		  filters: true,
		  rowHeaders: true,
		  manualRowMove: true,
		  autoWrapCol: true,
		  autoWrapRow: true,
		  licenseKey: "non-commercial-and-evaluation",
		});
		$("#handsontable").addClass("full-screen");

	
	/*
		document.getElementById('filterInput').addEventListener('keyup',async  function(event) {
			if (event.key === 'Enter') {
				const inputValue = event.target.value.toLowerCase();
	
				showLoadingSwalAlert2('Buscando',false)
				await filterTable(inputValue,[2,3,4]);
				dissminSwal()
			}
		});
		*/

/**
 * 
OFICINA	CODIGO	NOMBRES	RAZON	ZONA DE VENTAS        	CLASIFICACION	VEN. LUNES	VEN. MARTES	VEN. MIERCOLES	VEN. JUEVES	VEN. VIERNES	VEN. SABADO	TEL. LUNES	TEL. MARTES	TEL. MIERCOLES	TEL. JUEVES	TEL. VIERNES	TEL. SABADO

 */
/*
		tabla = `<table class="" >
					 <thead>
					 	<tr>
							<th>OFICINA</th>
							<th>CODIGO</th>
							<th>NOMBRES</th>
							<th>RAZON</th>
							<th>ZONA DE VENTAS</th>
							<th>CLASIFICACION</th>
							<th>VEN. LUNES</th>
							<th>VEN. MARTES</th>
							<th>VEN. MIERCOLES</th>
							<th>VEN. JUEVES</th>
							<th>VEN. VIERNES</th>
							<th>VEN. SABADO</th>
							<th>TEL. LUNES</th>
							<th>TEL. MARTES</th>
							<th>TEL. MIERCOLES</th>
							<th>TEL. JUEVES</th>
							<th>TEL. VIERNES</th>
							<th>TEL. SABADO</th>
						</tr>
					 </thead>`

		resp.forEach(item=>{

		})
   		*/

		/*
		if ( $.fn.dataTable.isDataTable( '#TableView' ) ) {
			table.destroy();	
		}
		
		if($("#lockInput").find("i").hasClass("bi-lock")){
			disabled='disabled'
		}else{
			disabled ='';
		}

		table=$('#TableView').DataTable({
			data: resp,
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
						search: 'Filtro : '
				
			 },
			buttons: [
			//	'copy', 'excel' //, 'pdf', 'print'
					$.extend(true, {}, {
							extend: 'excel',
							text: 'Descargar Excel',
							title: 'PROGRAMACION AUTOMÁTICA DE CLIENTES',
							exportOptions: {
								columns: [0,1, 2, 3, 4, 5, 6, 7,8,9,10,11,12,13,14,15,16,17,18],
								format: {
									body: function (data, row, column, node) {

										if (column >= 7) {

											var html = $.parseHTML(data);
											var celda = "";
											$.each(html, function (i, elemento) {
												celda = elemento.value;
											});									

											return data = celda;

										} else {
											return data;
										}
									}
								}
							}
						})
			],
			footerCallback: function ( row, data, start, end, display ) {
			},
			columns: [							
				{  
				   data      : 'ORG',
				   title     : 'ORG' ,
			
				},
				{  
				   data      : 'OFICINA_VENTAS',
				   title     : 'OFICINA' ,
				},
				{  
				   data      : 'CODIGO_SAP',
				   title     : 'CODIGO' ,
				   //render	 : $.fn.dataTable.render.number('.', ',', 0, '$')

				},
				{  
				   data      : 'NOMBRES',
				   title     : 'NOMBRES' ,
				},
				{  
				   data      : 'RAZON_COMERCIAL',
				   title     : 'RAZON' ,

				},
				{  
					data      : 'ZONA',
					title     : 'ZONA DE VENTAS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' ,

				 },
				{  
					data      : 'CLASIFICACION',
					title     : 'CLASIFICACION' ,
					className:'text-center'
				 },
				{  
				   data      : 'V_LUNES',
				   title     : 'VEN. LUNES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'V_LUNES\')"  class="dias_vendedor '+disabled+'" value="'+data+'">';
				   },
				   className : 'ventas '

				},
				{   
				   data      : 'V_MARTES',
				   title     : 'VEN. MARTES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'V_MARTES\')"  class="dias_vendedor '+disabled+'" value="'+data+'">';
				   },
				   className : 'ventas'

				},
				{  
				   data      : 'V_MIERCOLES',
				   title     : 'VEN. MIERCOLES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'V_MIERCOLES\')"  class="dias_vendedor '+disabled+'" value="'+data+'">';
				   },
				   className : 'ventas'

				},
				{  
				   data      : 'V_JUEVES',
				   title     : 'VEN. JUEVES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'V_JUEVES\')"  class="dias_vendedor '+disabled+'" value="'+data+'">';
				   },
				   className : 'ventas'

				},
				{  
				   data      : 'V_VIERNES',
				   title     : 'VEN. VIERNES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'V_VIERNES\')"  class="dias_vendedor '+disabled+'" value="'+data+'">';
				   },
				   className : 'ventas'

				},
				{  
				   data      : 'V_SABADO',
				   title     : 'VEN. SABADO' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'V_SABADO\')"  class="dias_vendedor '+disabled+'" value="'+data+'">';
				   },
				   className : 'ventas'

				},
				{  
				   data      : 'T_LUNES',
				   title     : 'TEL. LUNES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'T_LUNES\')"  class="dias_televendedor '+disabled+'" value="'+data+'">';
				   },
				   className : 'televentas'

				},
				{  
				   data      : 'T_MARTES',
				   title     : 'TEL. MARTES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+' onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'T_MARTES\')"  class="dias_televendedor disabled" value="'+data+'">';
				   },
				   className : 'televentas'

				},
				{  
				   data      : 'T_MIERCOLES',
				   title     : 'TEL. MIERCOLES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+'  onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'T_MIERCOLES\')"  class="dias_televendedor disabled" value="'+data+'">';
				   },
				   className : 'televentas'

				},
				{  
				   data      : 'T_JUEVES',
				   title     : 'TEL. JUEVES' ,
				   render    : function (data, type, row) {
						  return '<input   type="text" '+disabled+'  onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'T_JUEVES\')"  class="dias_televendedor disabled" value="'+data+'">';
				   },
				   className : 'televentas'

				},
				{  
				   data      : 'T_VIERNES',
				   title     : 'TEL. VIERNES' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+'  onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'T_VIERNES\')"  class="dias_televendedor disabled" value="'+data+'">';
				   },
				   className : 'televentas'

				},
				{  
				   data      : 'T_SABADO',
				   title     : 'TEL. SABADO' ,
				   render    : function (data, type, row) {
						  return '<input  type="text" '+disabled+'  onKeyUp="tabularInput(this,event)" onKeyPress="return vnumeros(event)" onBlur="UpdProg(this,this.value,\'T_SABADO\')"  class="dias_televendedor disabled" value="'+data+'">';
				   },
				   className : 'televentas'

				},
			],
			createdRow: function(row, data, dataIndex) {
				// Asigna un tabindex a la fila
				$(row).attr('tabindex', '0'); // O cualquier valor que necesites
				
				// Puedes asignar un tabindex dinámico si lo prefieres
				// $(row).attr('tabindex', dataIndex + 1); // Por ejemplo, asignar un tabindex basado en el índice de datos
			}
		 
		});*/
		$('input[type="search"]').remove();
		p=''
		uniqueArray.forEach(element => {
			p+=`<option value="${element}">${element}</option>`
		});
		$("#TableView thead th:eq(5)").css("width","20%")
		/*$("#TableView thead th:eq(5)").html( `<select class="form-select select2" style="width:auto"  > 
			${p}
		</select>` );
		$(".select2").select2();*/

		p2='';

		$("#clasificacion").each(function(){
			p2+=`<option value="${$(this).text()}">${$(this).text()}</option>`
		})

		
	}


}

const ListarClientes = async()=>{
	showLoadingSwalAlert2('Cargando información',true)
	$('#TableView tbody').empty();
	const resp =await enviarPeticion({
		op      : "S_ZONAS_VENTAS2",
		zona    : $("#txtZonas").val(),
		oficina : $("#SlcOficina").val() ,
		clasificacion:$("#clasificacion").val(),
		link:"../models/ProgramacionAutomaticaClientes.php"
	});
	
	dataPost=resp;
	renderTable(resp);					 
	dissminSwal();

	/*
	$.ajax({     
		  url      : "../models/ProgramacionAutomaticaClientes.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			            op      : "S_ZONAS_VENTAS",
			            zona    : $("#txtZonas").val(),
			            oficina : $("#SlcOficina").val() ,
						clasificacion:$("#clasificacion").val()
					 }),
		  dataType : "json",
		  beforeSend: function(){
		    
			  $('#TableView tbody').empty();
		  },
		  async    : true,
		  success  : function(resp){//console.log(resp); //return false; 
		
				renderTable(resp);					
			    UnloadImg();  
				
				dataPost=resp;
				
		  }
	});*/

}
function UpdProg(ob,valor,campo){
    let codigo_sap = $.trim($(ob).parent().parent().find('td').eq(2).html());
	let org = $.trim($(ob).parent().parent().find('td').eq(0).html());
	//console.log(codigo_sap+' - '+campo+' - '+org+' - '+valor);
	$.ajax({
		type    : "POST",
		encoding: "UTF-8",
		url     : "../models/ProgramacionAutomaticaClientes.php",
		async   : true,
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		},
		beforeSend : function(){
		},
		data: {
			op          : "U_PROG_CLIENTE",
			codigo_sap  : codigo_sap,
			org         : org,
			valor       : valor,
			campo       : campo
		},
		success: function(data){
			//Swal.fire(data.Tipo,data.Msj,data.Tipo)
		}
	}).fail(function(data){
	    console.error(data);
	});
}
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

const clasificacion =async ()=>{
	try{
		const resp =await enviarPeticion({
			link : '../models/ProgramacionAutomaticaClientes.php',
			op   : 'S_CLASIFICACION'
		});
		
		p='<option value="">Todas</option>';
		resp.forEach(element => {
			p+=`<option value="${element.clasificacion}">${element.clasificacion}</option>`
		});
		$("#clasificacion").html(p);
	}catch(e){
		console.error(e)
	}

}

clasificacion();