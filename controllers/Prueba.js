  


$(function () {


	async function processMessages(mensajes) {

		const ul = $("<ul>");

		for (const element of mensajes) {
		  
		  // Muestra el mensaje y espera la interacción del usuario
		  await showSwal(element);
		   nfactura = parseInt(element.TextoM.split(" ")[1], 10);
		   if(nfactura>0){await Usuario_empaca(nfactura);} 
		  // Agrega elementos a la lista <ul>
		  const li = $("<li>").css("text-align", "left").text(element.TextoM);
		  ul.append(li);
		}

		// Muestra los mensajes después de procesarlos
		swal("mensajes", ul, "success");
		
	  }

	  async function showSwal(element) {

		console.log(element)

	  let cod_resp = "warning";
	  if (element.TipoM === "S") {
		cod_resp = "success";
	  }
	  if (element.TipoM === "I") {
		cod_resp = "error";
	  }

	  if (element.TipoM === "I" && element.NumeroM === "104") {
		await swal({
		  title: "Perfecto 0000",
		  text: element.TextoM,
		  icon: cod_resp,
		});
	  }

	  if (element.NumeroM === "002" && element.Id === "ZI05") {
		await swal({
		  title: "Perfecto 11111",
		  text: element.TextoM,
		  icon: "success",
		});
	  }

	  if (element.NumeroM === "311" && element.Id === "VF") {
		await swal({
		  title: "Perfecto 22222",
		  text: "Se genero la factura numero " + element.TextoM.split(" ")[1],
		  icon: "success",
		});
	  }
	}

	$.ajax({
	  url: "../models/WS-MULTIPICKING.php",
	  global: false,
	  type: "POST",
	  data: {
		op: "PRUEBA_RECORRIDO",
	  },
	  dataType: "json",
	  async: false,
	  beforeSend: function () {},
	  success: function (data) {
		console.log(data);
		resp = data[0];
  
		NumeroOT = resp.NumeroOT;
		mensajes = resp.Mensajes;
  
		
  
		// Inicia el proceso de procesamiento de mensajes
		processMessages(mensajes);
	  },
	}).fail(function (err) {
	  console.log(err);
	});
  });

 
  async function Usuario_empaca(nfactura) {
	try {
	  const { value: confirmResult } = await swal({
		title: 'Esta factura no está siendo empacada.',
		text: "¿Deseas asignarla a un empacador?",
		type: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Aceptar',
		cancelButtonText: "Cancelar"
	  });
  
	  if (confirmResult) {
		const lempacador=Listar_empacadores(1);
		const empacadorResult = await swal({
		  title: 'Seleccione el empacador.',
		  html: '<select id="listempacador" class="form-control input-sm">'+lempacador+'</select>',
		  type: 'warning',
		  showCancelButton: true,
		  confirmButtonColor: '#3085d6',
		  cancelButtonColor: '#d33',
		  confirmButtonText: 'Continuar',
		  cancelButtonText: "Cancelar",
		  focusConfirm: false,
		  onOpen: function () {
			$('.select2').select2({
			  minimumResultsForSearch: 15,
			  width: '100%',
			  placeholder: "Seleccione",
			  language: "es"
			});
		  },
		});
  
		if (empacadorResult.value) {
		  // El usuario seleccionó un empacador, maneja la selección aquí
		  const selectedEmpacadorId = $('#listempacador').val();
		  Asignar_empacador();
		  // ... Haz algo con el ID del empacador seleccionado
		} else {
		  // El usuario canceló la selección del empacador
		  $('#canasta').val('');
		  $("#ot").val('');
		  $("#calle_consolidado").val('');
		}
	  } else {
		$('#canasta').val('');
		$("#ot").val('');
		$("#calle_consolidado").val('');
	  }
	} catch (error) {
	  // Maneja cualquier error que ocurra durante los diálogos swal
	  console.error(error);
	}
  }

  function Asignar_empacador()
  { 
	console.log('Asignando empacador')
  }
  function Listar_empacadores(){
	var opt='';
 		$.ajax({
		  url: "../models/ConsolidadorWeb.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op           : "Listar_empacadores",
			  oficina      : '1200'
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){ 
			if(data.length>0){ 
			  for(var i=0; i<=data.length-1; i++){
				 opt += '<option value="'+data[i].ID+'">('+data[i].EMPACANDO+')'+data[i].LOGIN+'</option>'; 
			  }
		  }
		  else
		  { 
			  opt=0;
		  }
			   
		  }
	  });
	$("#listempacador").html(opt);
	return opt;  
	  
  }
  