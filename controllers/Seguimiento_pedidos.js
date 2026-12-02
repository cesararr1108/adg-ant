// JavaScript Document
$(function(){
	$('input[type="checkbox"]').click(function(){
		var group = $(this).attr('name');
		$('input[name="'+group+'"]').not(this).prop('checked', false);
	  });
	$("#Organizacion").val(parent.parent.$("#org").val());
	$("#fhini,#fhfin").val();
	$('#fhini,#fhfin').datepicker({
		   changeMonth: true,
		   changeYear: true,
		   monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		   monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		   dateFormat: 'yy-mm-dd',
		   width:100,
		   heigth:100}).datepicker("setDate",'now');;
  
	$("#oficina").html(OficinasVentas('N'));
 	 $("#oficina").on('change',function(){
		ZonasVentas();
	  });  
	  ZonasVentas();  
  });
  function ZonasVentas(){  
    $.ajax({
        url: "../models/AcuerdoComercial.php",
        global: false,
        type: "POST",
        data : ({ 
            op: "ZonasVentas",
            ofi_ventas : $("#oficina").val()
        }),
        dataType: "json",
        success: function(data){
            var tmp = '';
            var zonas = '';
            tmp = '<option value="TODAS">TODAS LAS ZONAS</option>';
            for(var i = 0; i < data.length; i++){ 
                tmp += '<option value="'+data[i].ZONA_VENTAS+'">'+data[i].ZONA_VENTAS+' - '+data[i].ZONA_DESCRIPCION+'</option>';
            }  
            zonas += tmp;  
			$("#zonas").html(tmp);

        }
    }).fail(function(data){
        console.error(data);
    });	 
}
function Consultar() {
	var zonas = $("#zonas").val();
	var oficina = $("#oficina").val();
	var org = $("#Organizacion").val();
	var fhini = $("#fhini").val();
	var fhfin = $("#fhfin").val();    
	var soloPendientes = $("#soloPendientes").is(':checked') ? 1 : 0;
	var soloPFact = $("#soloPFact").is(':checked') ? 1 : 0;
	var soloPOt = $("#soloPOt").is(':checked') ? 1 : 0;
	var soloPEntrega = $("#soloPEntrega").is(':checked') ? 1 : 0;
	var soloPEmpaque = $("#soloPEmpaque").is(':checked') ? 1 : 0;
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/Seguimiento_pedido.php",
        dataType: "json",
        error: function (OBJ, ERROR, JQERROR) {
            swal('Error al consultar', ERROR + ' - ' + JQERROR, 'error');
        },
        beforeSend: function () {
            // Aquí puedes agregar algún indicador de carga si lo deseas
        },
        data: {
            op: "Seguimiento_pedidos",
            zonas: zonas,
            fhini: fhini,
            fhfin: fhfin,
			org : '1000',
			oficina : oficina,
			soloPendientes: soloPendientes,
			soloPFact : soloPFact,
			soloPOt : soloPOt,
			soloPEntrega : soloPEntrega, 
			soloPEmpaque : soloPEmpaque
        },
        async: true,
        success: function (data) {
            // Crear el encabezado de la tabla
            var tableHtml = '<table class="table table-striped">';
            tableHtml += '<thead>';
            tableHtml += '<tr>';
            tableHtml += '<th>CODIGO_SAP</th>';
            tableHtml += '<th>NOMBRES</th>';
            tableHtml += '<th>RAZON_COMERCIAL</th>';
            tableHtml += '<th>ZONA_VENTAS</th>';
            tableHtml += '<th>ZONA_DESCRIPCION</th>';
            tableHtml += '<th>PEDIDO</th>';
            tableHtml += '<th>VALOR PED</th>'; 	
            tableHtml += '<th>FECHA_PEDIDO</th>';
            tableHtml += '<th>ENTREGA</th>';
            tableHtml += '<th>FECHA_HORA_ENTREGA</th>';
            tableHtml += '<th>NUMERO_OT</th>';
            tableHtml += '<th>CREACION_OT</th>';
            tableHtml += '<th>INICIO_PICKING</th>';
            tableHtml += '<th>FIN_PICKING</th>';
            tableHtml += '<th>TIPO_FACTURA</th>';
            tableHtml += '<th>NUMERO_FACTURA</th>';
            tableHtml += '<th>HORA_FACT</th>';
            tableHtml += '<th>INICIO_EMPAQ</th>';
            tableHtml += '<th>FIN_EMPAQ</th>';
            tableHtml += '</tr>';
            tableHtml += '</thead>';
            tableHtml += '<tbody>';

            // Llenar la tabla con los datos recibidos
			for (var i = 0; i < data.length; i++) {
				tableHtml += '<tr>';
				tableHtml += '<td>' + data[i].CODIGO_SAP + '</td>';
				tableHtml += '<td>' + data[i].NOMBRES + '</td>';
				tableHtml += '<td>' + data[i].RAZON_COMERCIAL + '</td>';
				tableHtml += '<td>' + data[i].ZONA_VENTAS + '</td>';
				tableHtml += '<td>' + data[i].ZONA_DESCRIPCION + '</td>';
				tableHtml += '<td>' + data[i].PEDIDO + '</td>';                
				tableHtml += '<td>' + data[i].VALOR_PEDIDO + '</td>';
				tableHtml += '<td>' + data[i].FECHA_PEDIDO + '</td>';
				if (data[i].ENTREGA_ANULADA == 1) {
					tableHtml += '<td class="bg-danger text-white">' + data[i].ENTREGA + '</td>';
				} else {
					tableHtml += '<td>' + data[i].ENTREGA + '</td>';
				}                
				tableHtml += '<td>' + data[i].FECHA_HORA_ENTREGA + '</td>';
				if (data[i].OT_ANULADA == 1) {
					tableHtml += '<td class="bg-danger text-white">' + data[i].NUMERO_OT + '</td>';
				} else {
					tableHtml += '<td>' + data[i].NUMERO_OT + '</td>';
				}                        
				tableHtml += '<td>' + data[i].CREACION_OT + '</td>';
				tableHtml += '<td>' + data[i].INICIO_PICKING + '</td>';
				tableHtml += '<td>' + data[i].FIN_PICKING + '</td>';
				tableHtml += '<td>' + data[i].TIPO_FACTURA + '</td>';
				tableHtml += '<td>' + data[i].NUMERO_FACTURA + '</td>';
				tableHtml += '<td>' + data[i].HORA_FACT + '</td>';
				tableHtml += '<td>' + data[i].INICIO_EMPAQ + '</td>';
				tableHtml += '<td>' + data[i].FIN_EMPAQ + '</td>';
				tableHtml += '</tr>';
			}
             tableHtml += '</tbody>';
            tableHtml += '</table>';

            // Escribir la tabla en el elemento con el ID "tablaResultado"
            $("#Resultado").html(tableHtml);
        }
    });
}
