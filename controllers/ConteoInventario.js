$(function () {
  $("#Usuario").keypress(function (e) {
    if (e.which == 13) {
      LoadUser();
    }
  });
  $("#Usuario").focusout(function (e) {
      LoadUser();
  });
 });
function LoadImg(texto) {
  html = '<center>'
    + '<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'
    + '<figcaption>' + texto + '</figcaption>'
    + '</center>';
  $(".centrado-porcentual").html(html);
  $(".form-control").attr("disabled", true);
  $(".centrado-porcentual").show();
  $("#Bloquear").show();
}

function UnloadImg() {
  $("#Bloquear").hide();
  $(".centrado-porcentual").hide();
  $(".form-control").attr("disabled", false);
}
function LoadUser() {
  let user = $("#Usuario").val();
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/ConteoInventario.php",
    dataType: "json",
    async: true,
    beforeSend: function () {
      LoadImg('CARGANDO USUARIO...');
    },
    data: {
      op: "S_USER",
      user: user
    },
    success: function (data) {
      if (data.length > 0) { console.log(data)
		  $("#Almacen").val(data[0].LGNUM);
		  $("#Ubicacion").attr('disabled',false);
		  $("#Ubicacion").attr('readonly',false);
		  if(data[0].PRIMERO == 'X'){
			  $("#radio1").attr('checked',true);
		  }else{
			  $("#radio1").attr('checked',false);
		  }
		  if(data[0].PRIMERO == 'X'){
			  $("#radio1").attr('checked',true);
		  }else{
			  $("#radio1").attr('checked',false);
		  }
		  if(data[0].SEGUNDO == 'X'){
			  $("#radio2").attr('checked',true);
		  }else{
			  $("#radio2").attr('checked',false);
		  }
		  if(data[0].TERCERO == 'X'){
			  $("#radio3").attr('checked',true);
		  }else{
			  $("#radio3").attr('checked',false);
		  }
		  if(data[0].CUARTO == 'X'){
			  $("#radio4").attr('checked',true);
		  }else{
			  $("#radio4").attr('checked',false);
		  }
      }else{
		  $("#Almacen").val('');
		  $("#Ubicacion").attr('disabled',true);
		  swal("Oops", "El usuario ingresado no es válido!", "error");
	  }

    }
  }).done(function () {
    UnloadImg();
  }).fail(function (data) {
    console.error(data);
  });
}
