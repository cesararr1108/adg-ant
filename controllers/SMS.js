function EnviarSMS(){
var telefonos = ($("#txtTelefonos").val()).split(";");
var mensaje   = $("#txtMensaje").val();

if(telefonos!='' && mensaje!=''){
	$.ajax({     
		url: "../models/WS-SMS.php",
		global: false,
		type: "POST",
		data : ({
				 telefonos  : telefonos,
				 mensaje    : mensaje
				}),
		dataType: "html",
		async:false,
		success: function(data){
			console.log(data)
			swal('SMS Enviados','Sus mensajes se han enviado','success');
			Limpiar();
		}
	});
}else{
  swal('Error','No se admiten espacios vacios','error');
}

}

function Limpiar(){
 $("#txtTelefonos").val('');
 $("#txtMensaje").val('');
}