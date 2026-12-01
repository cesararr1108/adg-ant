$(function(){
	$('#Oficina').on('change', function() {
		var selectedValue = $(this).val();
		// Agrega tus condiciones para asignar el nuevo título
		if (selectedValue == '1100') {
		  newTitle = 'Monteria';
		} else if (selectedValue == '1200') {
			newTitle = 'Cartagena';
		  }
		  else if (selectedValue == '2100') {
			newTitle = 'Medellin';
		  }
		  else if (selectedValue == '2200') {
			newTitle = 'Bogota';
		  }
		  else if (selectedValue == '2300') {
			newTitle = 'Cali';
		  }
		  else if (selectedValue == '2400') {
			newTitle = 'Barranquilla';
		  }
	  
 	  });
	   $('#Oficina, #Rol, #FhIni, #FhFin').on('change', function() {
		habiles_y_festivos();
		Consultar();
 	  });

	   switch ($.trim($("#org").val())){
		case "1000":
			op='<option value="1100">Oficina Montería</option>'+
			   '<option value="1200">Oficina Cartagena</option>';
			$("#Oficina").html(op);
		break;
		case "2000":
			op='<option value="2100">Oficina Medellín</option>'+
			'<option value="2200">Oficina Bogotá</option>'+
			'<option value="2300">Oficina Cali</option>'+
			'<option value="2400">Oficina Barranquilla</option>';
			$("#Oficina").html(op);	 
		break;
	  }	
	  op='<option value="12">TELEVENTAS</option>'+
	  '<option value="3">VENDEDOR</option>'+
	  '<option value="11">TRANSFERENCISTA</option>'+
	  '<option value="1">CARTERA</option>';
	  $("#Rol").html(op);
	  $.datepicker.setDefaults($.datepicker.regional['es']);    
 
	  $("#FhFin,#FhIni").datepicker({
		changeMonth: true,
		changeYear: true,
		monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		dayNamesShort: ['Do','Lu','Mar','Mie','Jue','Vie', 'Sab'],
		monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		dateFormat: 'yy-mm-dd',
		width:100,
		heigth:100});
$("#FhFin,#FhIni").val(FechaActualAmd());
habiles_y_festivos();
Consultar();
   // Función para generar el gráfico
    // Asignar evento de clic a los encabezados de tabla
  $('#historial_estados th').click(function() {
	var columnIndex = $(this).index() + 1;
	var columnName = $(this).text();

	generarGrafico(columnIndex, columnName);
  });
  
})
function generarGrafico(columnIndex, columnName) {
	var data = [];
	$('#historial_estados tbody tr').each(function() {
	  var estado = $(this).find('td:nth-child(1)').text();
	  var value = parseInt($(this).find('td:nth-child(' + columnIndex + ')').text());
	  data.push([estado, value]);
	});

	var chartConfig = {
	  chart: {
		renderTo: 'grafica',
		type: 'pie'
	  },
	  title: {
		text: 'Gráfico de Estados por ' + columnName
	  },
	  series: [{
		name: columnName,
		data: data
	  }]
	};

	$('#grafica').empty();
	$('<div id="grafica"></div>').appendTo('#contenidoDiv');
	var chart = new Highcharts.Chart(chartConfig);
  }

 
function habiles_y_festivos(){ 
 
    var FhIni = $("#FhIni").val(); 
    var FhFin = $("#FhFin").val(); 
	var Habiles = 0;
	var Sabado  = 0;
	var Horas_laborales  = 0;
	  $.ajax({
		type: "POST",
		url: "../models/Historial_estados.php",
		dataType: "json",
		data: ({
			op   : "Calculo_dias_habiles_y_festivos",
			FhIni : FhIni,
			FhFin : FhFin
	
		}),
		async:false,
		success: function(data){
			console.log(data)
		 
            for (var i = 0; i < data.length; i++) {
				if(data[i].DiaSemana=='Lunes a Viernes'){
					Habiles=data[i].TotalDias;
				}
				if(data[i].DiaSemana=='Sabado'){
					Sabado=data[i].TotalDias;
				}
				if(data[i].DiaSemana=='Festivo'){
					console.log('festivo')
 				}
              }
			  $("#Habiles").val(Habiles)  ;
			  $("#Sabado").val(Sabado);
			  Horas_laborales=((Habiles*8)+(Sabado*5.5));
			  $("#Horas_laborales").val(Horas_laborales);
			  
		}

	}).fail(function(e){
		console.error(e)
	})
}

  function Consultar(){
    var Oficina = $("#Oficina").val(); 
    var FhIni = $("#FhIni").val(); 
    var FhFin = $("#FhFin").val(); 
    var Rol = $("#Rol").val(); 
	console.log("consultar")
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Historial_estados.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 console.log(JQERROR);
		},
		beforeSend: function(){
		//  $("#Result").html('<div class="loader"></div>');
		},
		data: {
			op   : "Historial_estados",
			Oficina  : Oficina,
			FhIni : FhIni,
			FhFin : FhFin,
			Rol : Rol
			
		},
		async:false,
		success: function(data){
			console.log(data);
			   // Asumiendo que data es un array de objetos con propiedades como "MIN_TIEMPO_GESTION", "estado" y "usuario"

          // Obtén una lista de estados únicos y usuarios únicos
          var estadosUnicos = [...new Set(data.map(item => item.estado))];
          var usuariosUnicos = [...new Set(data.map(item => item.usuario))];

          // Crear la tabla pivot
          var table = $('<table class="table">').attr('id', 'pivot-table');
          var thead = $('<thead>').appendTo(table);
          var tbody = $('<tbody>').appendTo(table);

          // Encabezado de la tabla
          var headerRow = $('<tr>');
          $('<th>').text('Usuarios/Estados').appendTo(headerRow);
          usuariosUnicos.forEach(function (usuario) {
            $('<th>').text(usuario).appendTo(headerRow);
          });
          headerRow.appendTo(thead);

          // Cuerpo de la tabla
          estadosUnicos.forEach(function (estado) {
            var estadoRow = $('<tr>');
            $('<td>').text(estado).appendTo(estadoRow);
            usuariosUnicos.forEach(function (usuario) {
              var cellData = data.find(item => item.usuario === usuario && item.estado === estado);
              var cellValue = cellData ? cellData.MIN_TIEMPO_GESTION : 0;
              $('<td>').text(cellValue).appendTo(estadoRow);
            });
            estadoRow.appendTo(tbody);
          });

          // Agregar la tabla al div "contenido"
          $('#contenido').empty().append(table);
		}
    }).always(function(data){
 	});

}