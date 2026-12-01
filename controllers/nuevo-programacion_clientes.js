
urlProg ="../models/ProgramacionCliente.php";

const eliminarProductoSugerido=async (id)=>{
	
	try{
		const data={
			op	:'eliminarProductosSugeridos',
			link:urlProg,
			id	:id
		}
		return await enviarPeticion(data);
        	
	}catch(e){
		
		throw(e.message);
	}
}

const removeFilaProductosSugeridos=(ob,id=0)=>{ 
	
  $(ob).parent().parent().remove();	
  total= $(".row_productos_sugeridos div.padre").length;
	
  if(id>0){
	  eliminarProductoSugerido(id); 
  }
	
  $(".row_productos_sugeridos div.padre").each(function(index){

	  if(index==total-1){
	     $(this).find("div:nth-child(4)").html(`
			<button class="btn btn-sm btn-default add-productos-sug" onclick="addFilaProductosSugeridos(this)" ><i class="fa fa-plus text-info"></i></button>
			<button class="btn btn-sm btn-default remove-prod-sug"  onclick="removeFilaProductosSugeridos(this)"><i class="fa fa-minus text-danger"></i></button>`)	 
      }
  })
}

const addFilaProductosSugeridos=(ob,eliminarReg=0)=>{


let html=`
<div class="padre col-md-12">
	<div class="col-xs-12 col-sm-4 col-md-4 colum-1">
			<input type="text" class="form-control">
	</div>
	<div class="col-xs-12 col-sm-3 col-md-3 colum-2">
		<select name="" class="form-control">
			<option value="CAJA">CAJA</option>
			<option value="TABLETA">TABLETA</option>
			<option  value="JARABE">JARABE</option>
			<option  value="CAPSULA">CAPSULA</option>
			<option  value="SACHET">SACHET</option>
			<option  value="FRASCO">FRASCO</option>
			<option  value="UNGUENTO">UNGUENTO</option>
			<option  value="AMPOLLA">AMPOLLA</option>
			<option  value="TUBO">TUBO</option>
			<option  value="OTRO">OTRO</option>
		</select>
	</div>
	<div class="col-xs-12 col-sm-3 col-md-3 colum-3">
		<input type="text" class="form-control laboratorio" >
	</div>
	<div class="col-xs-12 col-sm-2 col-md-2 colum-4">
		<button class="btn btn-sm btn-default add-productos-sug" onclick="addFilaProductosSugeridos(this)" ><i class="fa fa-plus text-info"></i></button>
		<button class="btn btn-sm btn-default remove-prod-sug"  onclick="removeFilaProductosSugeridos(this)"><i class="fa fa-minus text-danger"></i></button>
	</div>
</div>
`;
		
$(".row_productos_sugeridos").append(html);
	
autocompleteLab();

$(ob).remove()	

}


const valorPedidosDia=async (codigo_sap)=>{
	
	data={
		link:urlProg,
		op:'venta_cliente_usuario',
		codigo_sap
	}
	respuesta=await enviarPeticion(data);
	
	if(respuesta.compra){
		if(respuesta.compra>0){
		   $("#valor_pedidos_tomados").val(formatNum(respuesta.compra,'$'));
		}
	 
	}
	
}

const resetButtonContactoVentas=()=>{
	
	$(".btn-hubo-contacto").removeClass("btn-info").prop("disabled",true);
	$(".hubo_venta button").removeClass("btn-info").attr("disabled",true);
	//$(".logro_objetivo button").removeClass("btn-info").prop("disabled",true);
	$(".btn-logro-objetivo").removeClass("btn-info").prop("disabled",true);
	
	$(".row_motivo_no_venta").hide();
	$("#motivo_no_venta").val("");
	$(".row_motivos_cartera").hide();
	$("#motivo_no_venta_cartera").val("");
	$(".row_motivos_cartera_saldo").hide();
	$("#motivo_no_venta_cartera_saldo").val("");
}

const respuestaAutomaticaPosVenta=(respuesta,respuesta2)=>{
	
	
	if(respuesta==''){
	    $(".btn-pos-llego-tiempo button i").removeClass("fa-check");
		$(".btn-pos-llego-completo button i").removeClass("fa-check");
		$(".btn-pos-precio button i").removeClass("fa-check");
		$(".btn-pos-buen-estado button i").removeClass("fa-check");
	 }
	
	switch(respuesta){
		case "NR":
			$(".btn-pos-llego-tiempo button:nth-child(1) i").addClass("fa-check");
			$(".btn-pos-llego-completo button:nth-child(1) i").addClass("fa-check");
			$(".btn-pos-precio button:nth-child(1) i").addClass("fa-check");
			$(".btn-pos-buen-estado button:nth-child(1) i").addClass("fa-check");
		break;
		case "N":
			$(".btn-pos-llego-tiempo button:nth-child(2) i").addClass("fa-check");
			$(".btn-pos-llego-completo button:nth-child(2) i").addClass("fa-check");
			$(".btn-pos-precio button:nth-child(2) i").addClass("fa-check");
			$(".btn-pos-buen-estado button:nth-child(2) i").addClass("fa-check");
		break;
		case "S":
			$(".btn-pos-llego-tiempo button:nth-child(3) i").addClass("fa-check");
			$(".btn-pos-llego-completo button:nth-child(3) i").addClass("fa-check");
			$(".btn-pos-precio button:nth-child(3) i").addClass("fa-check");
			$(".btn-pos-buen-estado button:nth-child(3) i").addClass("fa-check");
		break;
    }
	/*
	$("#llego_pedido").val(respuesta);
	$("#llego_completo").val(respuesta);
	$("#precio_acordado").val(respuesta);
	$("#llego_buen_estado").val(respuesta);*/
	$("#g_surtido").val(respuesta2);
	$("#g_servicio").val(respuesta2);
	$("#g_precio").val(respuesta2);
}

const bloqueoCamposProductosSugeridos=(sw)=>{
	console.log({sw});
	$(".cl_prod_sug").attr("disabled",sw);
}

const bloqueoNotas=(sw)=>{
	
	if(Rol!=17 || Rol!=48){
	   $(".notas").attr("disabled",sw);
	}
	
}

const gestionPosVentaAlert=(pregunta,respuesta,ob)=>{
	
	$(ob).parent().find("button").removeClass("btn-info")
	
	switch(parseInt(pregunta)){
		case 1:
			 $(ob).addClass("btn-info");
			 $(".btn-pos-llego-tiempo").find("button:nth-child("+respuesta+")").trigger("click")
		break;
		case 2:
			 $(ob).addClass("btn-info");
			 $(".btn-pos-llego-completo").find("button:nth-child("+respuesta+")").trigger("click")
		break;
		case 3:
			 $(ob).addClass("btn-info"); 
			 $(".btn-pos-precio").find("button:nth-child("+respuesta+")").trigger("click")
		break;
		case 4:
			 $(ob).addClass("btn-info"); 
			 $(".btn-pos-buen-estado").find("button:nth-child("+respuesta+")").trigger("click")
		break;
   }
}

var noPosVenta =false;
var mostrarPosventa=false;
var timpo_mostrar_alerta =1200000;
var timeInterval;


const insertarFacturaPosVenta =async ()=>{
	
	try{
		
		//valido si hay pos venta 
		
		if($("#no-pos-venta").is(":checked")){
			 const tableFacturas 	= document.getElementById('table-list-facturas');

			 if (tableFacturas.rows.length > 1) {

				 const firstRow 		= tableFacturas.rows[1];
				 const factura          = firstRow.cells[0].innerHTML;
				 const id_gestion 		= $("#g_vis_id").val()

				const data={
					id_gestion,
					factura,
					link:urlProg,
					op  :'insert_factura_pos_venta'
				}

				enviarPeticion(data);
			 }		   
		 }
		
	}catch(e){
		console.error(e)
	}

}

function Verfactura(num){

  window.open('../resources/tcpdf/Factura.php?num='+num, "Factura");
}


const cargarFacturasPosVenta =async (codigo_sap)=>{
	
	enviarPeticion({
		link:urlProg,
		op  :'facturaPosVenta',
		codigo_sap
	})
	.then(respuesta=>{
		$("#table-list-facturas tbody tr").remove();

		if(respuesta.numero_factura){

			 tieneposventa ='NO';  

			if(respuesta.posventa!='0'){
			  tieneposventa ='SI';   
			}

			$("#table-list-facturas tbody").html(`<tr>
				<td>${respuesta.numero_factura}</td>
				<td>${respuesta.fecha}</td>
				<td>${formatNum(respuesta.valor,'$')}</td>
				<td><button class="btn btn-sm btn-default" onclick="Verfactura(${respuesta.numero_factura})" ><i class="fa fa-file-pdf text-danger"></i></button></td>
				<td>${tieneposventa}</td>
			</tr>`);  
		}		
	})
	.catch(e=>{
		console.error(e)
	})

	
}

const carteraMas10dias=async (codigo_sap,org)=>{

	 $("#cartera_10_dias").val("Obteniendo info...");
	 enviarPeticion({
		link:"../models/comparativoIndCarter.php",
		op  :'C_X_E',
		org,
		codigo_sap
	})
	.then(respuesta=>{
		$("#cartera_10_dias").val("$0");
		if(respuesta.length>0){
		   $("#cartera_10_dias").val(formatNum(Math.round(respuesta[0].c_1_10),'$'));   
		}		 
	 })

}


const mostrarOcultarPosVenta=()=>{
	
	timpo_mostrar_alerta=1200000;
	mostrarPosventa=!mostrarPosventa;
	 
	sw_pos_req_1=$(".btn-pos-llego-tiempo button").find("i.fa-check").attr("class");
	sw_pos_req_2=$(".btn-pos-llego-completo button").find("i.fa-check").attr("class");
	sw_pos_req_3=$(".btn-pos-precio button").find("i.fa-check").attr("class");
	sw_pos_req_4=$(".btn-pos-buen-estado button").find("i.fa-check").attr("class");
	
	//*LLego en el tiempo acordado? 
	sw_pos_req_1_1='';
	sw_pos_req_1_2='';
	sw_pos_req_1_3='';
	
	if(sw_pos_req_1!=undefined){
		if(sw_pos_req_1.indexOf("face-meh-blank")!=-1){
		  sw_pos_req_1_1='btn-info'; 
		}
		if(sw_pos_req_1.indexOf("fa-face-smile")!=-1){
		   sw_pos_req_1_2='btn-info'; 
		}
		if(sw_pos_req_1.indexOf("fa-face-angry")!=-1){
		   sw_pos_req_1_3='btn-info'; 
		}	   
	 }

	
	//*Lo facturado llego completo? 
	sw_pos_req_2_1='';
	sw_pos_req_2_2='';
	sw_pos_req_2_3='';
	
	if(sw_pos_req_2!=undefined){
		if(sw_pos_req_2.indexOf("face-meh-blank")!=-1){
		  sw_pos_req_2_1='btn-info'; 
		}
		if(sw_pos_req_2.indexOf("fa-face-smile")!=-1){
		   sw_pos_req_2_2='btn-info'; 
		}
		if(sw_pos_req_2.indexOf("fa-face-angry")!=-1){
		   sw_pos_req_2_3='btn-info'; 
		}
	}
	//*LLego al precio acordado?
	sw_pos_req_3_1='';
	sw_pos_req_3_2='';
	sw_pos_req_3_3='';
	
	if(sw_pos_req_3!=undefined){
		if(sw_pos_req_3.indexOf("face-meh-blank")!=-1){
		  sw_pos_req_3_1='btn-info'; 
		}
		if(sw_pos_req_3.indexOf("fa-face-smile")!=-1){
		   sw_pos_req_3_2='btn-info'; 
		}
		if(sw_pos_req_3.indexOf("fa-face-angry")!=-1){
		   sw_pos_req_3_3='btn-info'; 
		}		
	}

	//*LLego en buen estado?
	sw_pos_req_4_1='';
	sw_pos_req_4_2='';
	sw_pos_req_4_3='';
	
	if(sw_pos_req_4!=undefined){
		if(sw_pos_req_4.indexOf("face-meh-blank")!=-1){
		  sw_pos_req_4_1='btn-info'; 
		}
		if(sw_pos_req_4.indexOf("fa-face-smile")!=-1){
		   sw_pos_req_4_2='btn-info'; 
		}
		if(sw_pos_req_4.indexOf("fa-face-angry")!=-1){
		   sw_pos_req_4_3='btn-info'; 
		}		
	}


	if(mostrarPosventa){
	
    // $(".iframe").width( $(window).width()*0.7).animate("show"); 

	 $(".col-iframe-left").addClass("col-md-9");
	 $(".row_iframe").append(`
			<div class="col-md-3 col-iframe-right">
				 <h5>Gestion POS VENTA</h5>
			   <div class="alert " style="-webkit-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
-moz-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);">
				<div class="row" style="margin-bottom:5px">
					<div class="col-md-12">
						*LLego en el tiempo acordado? 
					</div>
				</div>
 			    <div class="row">
					<div class="btn-group btn-group-md col-md-12 btn-llego-tiempo-alert ">
                        <button class="btn btn-default ${sw_pos_req_1_1}" onclick="gestionPosVentaAlert(1,1,this)">NA</button>
					    <button class="btn btn-default ${sw_pos_req_1_2}" onclick="gestionPosVentaAlert(1,2,this)">Si</button>
					    <button class="btn btn-default ${sw_pos_req_1_3}" onclick="gestionPosVentaAlert(1,3,this)">No</button>
					</div>
				</div>
			  </div>

			   <div class="alert " style="-webkit-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
-moz-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);">
				<div class="row" style=" margin-bottom:  5px">
					<div class="col-md-12">
						*Lo facturado llego completo? 
					</div>
				</div>
 			    <div class="row">
					<div class="btn-group btn-group-md col-md-12">
                        <button class="btn btn-default ${sw_pos_req_2_1}" onclick="gestionPosVentaAlert(2,1,this)">NA</button>
					    <button class="btn btn-default ${sw_pos_req_2_2}" onclick="gestionPosVentaAlert(2,2,this)">Si</button>
					    <button class="btn btn-default ${sw_pos_req_2_3}" onclick="gestionPosVentaAlert(2,3,this)">No</button>
					</div>
				</div>
			  </div>

			   <div class="alert " style="-webkit-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
-moz-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);">
				<div class="row" style=" margin-bottom:  5px">
					<div class="col-md-12">
						*LLego al precio acordado?
					</div>
				</div>
 			    <div class="row">
					<div class="btn-group btn-group-md col-md-12">
                        <button class="btn btn-default ${sw_pos_req_3_1}" onclick="gestionPosVentaAlert(3,1,this)">NA</button>
					    <button class="btn btn-default ${sw_pos_req_3_2}" onclick="gestionPosVentaAlert(3,2,this)">Si</button>
					    <button class="btn btn-default ${sw_pos_req_3_3}" onclick="gestionPosVentaAlert(3,3,this)">No</button>
					</div>
				</div>
			  </div>

			   <div class="alert " style="-webkit-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
-moz-box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);
box-shadow: 10px 10px 5px 0px rgba(240,240,240,1);">
				<div class="row" style=" margin-bottom:  5px">
					<div class="col-md-12">
						*LLego en buen estado? 
					</div>
				</div>
 			    <div class="row">
					<div class="btn-group btn-group-md col-md-12">
                        <button class="btn btn-default ${sw_pos_req_4_1}" onclick="gestionPosVentaAlert(4,1,this)">NA</button>
					    <button class="btn btn-default ${sw_pos_req_4_2}" onclick="gestionPosVentaAlert(4,2,this)">Si</button>
					    <button class="btn btn-default ${sw_pos_req_4_3}" onclick="gestionPosVentaAlert(4,3,this)">No</button>
					</div>
				</div>
			  </div>

			</div>
		`).fadeIn();
		 $("#alerta-pos-venta").fadeIn();
	}else{
	
		// $(".iframe").width( $(window).width()*97).show("slow");
		 $(".row_iframe").find(".col-iframe-right").remove();
		 $(".col-iframe-left").removeClass("col-md-9").addClass("col-md-12");
		 $("#alerta-pos-venta").fadeOut();
	}
}


const validarNoPosVenta=()=>{
	
	con=0;
	
	$("body button.btn-pos").each(function(){
		
		btn =$(this)
		
		if(btn.find("i").hasClass("fa-check")){
			btnCheck =$(this);
			
			if(btnCheck.find("i").hasClass("fa-face-meh-blank")){
			   con++;   
		    }
		}
		
	})
	console.log(con)
	if(con==4){
	  $("#no-pos-venta").prop("checked",true);   
    }else{
		$("#no-pos-venta").prop("checked",false);
	}
}

$(function(){
	
 $("#alerta-pos-venta").click(function(){
	 mostrarOcultarPosVenta();
 })

 $("#btn-pos-venta-header").click(function(){
	 mostrarPosventa=false;
	 mostrarOcultarPosVenta();
 })
	
 $("#abrir-pw-cotizacion").click(function(){
	 
	 $("button,select,input").attr("disabled",true)
	 $("#ModalPedidos").modal("show")
	 $("#span-titulo-modulo").text("Cotización");
	 $(".iframe").attr('src','PW-SAP_test.php?link_prog='+$("#g_codigo_sap").val()+"&tipo_documento=C&emailCliente="+$("#emailCliente").val()).show();
	 $("button,select,input").attr("disabled",false)	 
 })	
	/*
 $("#abrir-pw-pedido").click(function(){
	contacto =$.trim($("#nombre_contacto").val()); 

	if(contacto==''){
		Swal.fire("Alerta","Debe digitar el nombre del contacto","warning");
		return ;
	}
	 clearInterval(timeInterval);
	 mostrarPosventa=true;
	 mostrarOcultarPosVenta();
	 $("button,select,input").attr("disabled",true)
	 $("#ModalPedidos").modal("show")
	 $("#span-titulo-modulo").text("Pedido Web");
	 $(".iframe").attr('src','PW-SAP.php?link_prog='+$("#g_codigo_sap").val()+"&tipo_documento=P&emailCliente="+$("#emailCliente").val()).show();
	 $("button,select,input").attr("disabled",false)
	 
	 
	 timeInterval=setInterval(function(){
		 
		sw_pos_req_1=$(".btn-pos-llego-tiempo button").find("i").hasClass("fa-check");
		sw_pos_req_2=$(".btn-pos-llego-completo button").find("i").hasClass("fa-check");
		sw_pos_req_3=$(".btn-pos-precio button").find("i").hasClass("fa-check")
		sw_pos_req_4=$(".btn-pos-buen-estado button").find("i").hasClass("fa-check")
		
		 mostrar_alarma= sw_pos_req_1 && sw_pos_req_2 && sw_pos_req_3 && sw_pos_req_4 ;
		
		 if(mostrar_alarma){ 
		    clearInterval(timeInterval);
			$("#btn-pos-venta-header").hide();
	     }else{
			
			 if(!$("#alerta-pos-venta").is(":visible")){
				 mostrarPosventa=false;
			     mostrarOcultarPosVenta();
				 $("#alerta-pos-venta").fadeIn("slow");
		     }			
		 }
		 
	 },timpo_mostrar_alerta);
 })
	
*/
	
 $("#abrir-pw-pedido").click(function(){

	contacto =$.trim($("#nombre_contacto").val()); 

	if(contacto==''){
		Swal.fire("Alerta","Debe digitar el nombre del contacto","warning");
		return ;
	}
	 clearInterval(timeInterval);
	 mostrarPosventa=true;
	 mostrarOcultarPosVenta();
	 $("button,select,input").attr("disabled",true)
	// $("#ModalPedidos").modal("show")
	 $("#span-titulo-modulo").text("Pedido Web");
	 
	 ida= $(this).attr("id");
	 
	 if(ida=='no_integracion'){
		integracion='N'
     }else{
		 integracion='N'
	 }
	 const ancho = window.innerWidth;
	 const alto = window.innerHeight;
	 
	 // Opciones para la ventana emergente (ancho y alto del dispositivo)
	 const opciones = "width=" + ancho + ",height=" + alto;
	 $(".iframe").attr('src', '');
	 window.open('PW-SAP_test.php?link_prog='+$("#g_codigo_sap").val()+"&tipo_documento=P&emailCliente="+$("#emailCliente").val()+'&pedido_integracion='+integracion+"&cliente="+$("#g_cliente").text(),"",opciones);
	// $(".iframe").attr('src','PW-SAP.php?link_prog='+$("#g_codigo_sap").val()+"&tipo_documento=P&emailCliente="+$("#emailCliente").val()+'&pedido_integracion='+integracion).show();
	 $("button,select,input").attr("disabled",false)
	 
	 /*
	 timeInterval=setInterval(function(){
		 
		sw_pos_req_1=$(".btn-pos-llego-tiempo button").find("i").hasClass("fa-check");
		sw_pos_req_2=$(".btn-pos-llego-completo button").find("i").hasClass("fa-check");
		sw_pos_req_3=$(".btn-pos-precio button").find("i").hasClass("fa-check")
		sw_pos_req_4=$(".btn-pos-buen-estado button").find("i").hasClass("fa-check")
		
		 mostrar_alarma= sw_pos_req_1 && sw_pos_req_2 && sw_pos_req_3 && sw_pos_req_4 ;
		
		 if(mostrar_alarma){ 
		    clearInterval(timeInterval);
			$("#btn-pos-venta-header").hide();
	     }else{
			
			 if(!$("#alerta-pos-venta").is(":visible")){
				 mostrarPosventa=false;
			     mostrarOcultarPosVenta();
				 $("#alerta-pos-venta").fadeIn("slow");
		     }			
		 }
		 
	 },timpo_mostrar_alerta);*/
 })	
	
	
$("#content-gestion").height($(window).height()-50)
$(".iframe").height($(window).height()-90)


$("#no-pos-venta").change(function(){
	$(".btn-pos").find("i").removeClass("fa-check");
	
	if($(this).is(":checked")){
	  $('.btn-pos-llego-tiempo button:nth-child(1)').find("i").addClass("fa-check"); 
      $('.btn-pos-llego-completo button:nth-child(1)').find("i").addClass("fa-check");
	  $('.btn-pos-precio button:nth-child(1)').find("i").addClass("fa-check");
	  $('.btn-pos-buen-estado button:nth-child(1)').find("i").addClass("fa-check");
	}else{
	  $('.btn-pos-llego-tiempo button:nth-child(1)').find("i").removeClass("fa-check"); 
      $('.btn-pos-llego-completo button:nth-child(1)').find("i").removeClass("fa-check");
	  $('.btn-pos-precio button:nth-child(1)').find("i").removeClass("fa-check");
	  $('.btn-pos-buen-estado button:nth-child(1)').find("i").removeClass("fa-check");	
	}

})
	
	
	
	
$(".btn-pos").click(function(){
	 
     
	 padre=$(this).parent();
	 
	 if($(this).find("i").hasClass("fa-check")){
		$(this).find("i").removeClass("fa-check");
		return;
     }
	 padre.find("button").find("i").removeClass("fa-check");
	 
	 $(this).find("i").addClass("fa-check");
	
	 validarNoPosVenta();
 })
	
	
/*nueva programacion */
$(".venta_concluida_por").click(function(){
	$(".venta_concluida_por").removeClass("btn-info");
	$(this).addClass("btn-info");
	esWhatsApp=$(this).find("i").hasClass("fa-whatsapp");
	/*nogestionado=$(this).find("i").hasClass("fa-xmark");
	if(nogestionado){
	     $(".btns-contesto button:nth-child(2)").trigger("click");
		return ;
	}*/
	
	if(esWhatsApp){
	   $("#collapseExample").show();
	}else{
		$("#collapseExample").hide();
	}
})
	
$(".btn-hubo-contacto").click(function(){
	$(".btn-hubo-contacto").removeClass("btn-info");
	
	$(this).addClass("btn-info");
	
	if($("#g_codigo_sap").val()!='' && $("#g_codigo_sap").val()!='0'){
		
		if($(this).text()=='Si'){
		   $("#btn-tomar-pedido").show();
		}else{
			$("#btn-tomar-pedido").hide();
		}	   
	 }

})	
	
$(".btn-contesto").click(function(){
	
	seleccionado =$(this).hasClass("btn-info");
	
	$(".btn-contesto").removeClass("btn-info");
	$(this).addClass("btn-info");
	
	if(seleccionado){ 
		$(this).removeClass("btn-info");  
		respuestaAutomaticaPosVenta('','');
	    $(".hubo_contacto button").removeClass("btn-info").prop("disabled",true);
	    $(".hubo_venta button").removeClass("btn-info").prop("disabled",true);
		$(".row_valor_venta").hide();
		bloqueoCamposProductosSugeridos(false);
		$(".btn-invito_evento").prop("disabled",false);
		$(".logro_objetivo button").removeClass("btn-info");
		bloqueoNotas(false);
		return ; 
	}
	
	if($(this).text()=='No'){
	   resetButtonContactoVentas(); 
	   $(this).addClass("btn-info");
	   $(".btn-hubo-contacto").prop("disabled",true);
	   $(".hubo_contacto button:nth-child(2)").addClass("btn-info");
	   $(".hubo_venta button:nth-child(2)").addClass("btn-info");
	   $(".row_valor_venta").hide();
	   respuestaAutomaticaPosVenta('NR','N');
	   $(".logro_objetivo button:nth-child(2)").addClass("btn-info");
	   bloqueoCamposProductosSugeridos(true);
	   $(".btn-invito_evento").prop("disabled",true);
	   $(".btn-logro-objetivo").removeClass("btn-info");
	   $(".btn-logro-objetivo:contains('No')").removeClass("btn-info");
		bloqueoNotas(true);
	   //  $(".logro_objetivo button:nth-child(2)").addClass("btn-info");
		return;
	 }
	

	$(".btn-logro-objetivo").prop("disabled",false);
	$(".btn-hubo-venta").prop("disabled",false);
	//$(".logro_objetivo button:nth-child(2)").removeClass("btn-info");
	$(".btn-hubo-contacto").prop("disabled",false);
	
	$(".hubo_contacto button").removeClass("btn-info");
	$(".hubo_venta button").removeClass("btn-info");
	$("#label_nombre_contacto").hide();
	respuestaAutomaticaPosVenta('','');
	bloqueoCamposProductosSugeridos(false);
	$(".btn-invito_evento").prop("disabled",false);
	$(".btn-logro-objetivo").removeClass("btn-info").attr("disabled",false);
	bloqueoNotas(false);

});
	
	
$(".btn-hubo-venta").click(async function(){
	
	seleccionado=$(this).hasClass("btn-info")
	$(".btn-hubo-venta").removeClass("btn-info");
	$(this).addClass("btn-info");
	
	if(seleccionado){
	    $(this).removeClass("btn-info");
		$(".opciones_hubo_venta").hide();
		$(".row_motivos_cartera").hide();
		$(".row_motivos_cartera_saldo").hide();
		$(".row_motivo_no_venta").hide();
		$(".row_valor_venta").hide();
		$("#valor_pedidos_tomados").val(0);
		return;
	}
	
	if( $(this).text().trim()=='No'){ 
	    $(".opciones_hubo_venta").show();
		$(".row_motivo_no_venta").show();
		$(".row_valor_venta").hide();
		$("#motivo_no_venta").val("");
		return ;
	 }
	

	$(".opciones_hubo_venta").show();
	$(".row_motivos_cartera").hide();
	$(".row_valor_venta").show();
	$(".row_motivo_no_venta").hide();
	$(".row_motivos_cartera_saldo").hide();
	await valorPedidosDia($("#g_codigo_sap").val());
	
});
	
$(".btn-logro-objetivo").click(function(){
	$(".btn-logro-objetivo").removeClass("btn-info");
	$(this).addClass("btn-info");
});
	
$(".btn-invito_evento").click(function(){
	$(".btn-invito_evento").removeClass("btn-info");
	$(this).addClass("btn-info");
});	
	
$(".btn-recaudo-cartera").click(function(){
	$(".btn-recaudo-cartera").removeClass("btn-info");
	$(this).addClass("btn-info");
	
	if($(this).text()=='Si'){
	   $(".row_causales_no_recaudo").hide()
	   $("#TipoRecaudo").prop("disabled",false);
	   //$("#g_criterio_cartera").val("0");
	}else{
	   $(".row_causales_no_recaudo").show();
	   $("#TipoRecaudo").prop("disabled",true).val("N");
	}
});		
	

$("#motivo_no_venta").change(function(){
	if($(this).val()==4){
	  $("#motivo_no_venta_cartera").prop("disabled",false);
	  $(".row_motivos_cartera").show();
	}else{
		$("#motivo_no_venta_cartera").prop("disabled",true);
	    $(".row_motivos_cartera").hide();
		$(".row_motivos_cartera_saldo").hide();
		$("#motivo_no_venta_cartera").val("");
		$("#motivo_no_venta_cartera_saldo").val("");
	}
})	
	
$("#motivo_no_venta_cartera").change(function(){
	
	if($(this).val()==1){
	   $("#motivo_no_venta_cartera_saldo").prop("disabled",false);
	   $(".row_motivos_cartera_saldo").show()
	}else{
		$("#motivo_no_venta_cartera_saldo").prop("disabled",true);
		$(".row_motivos_cartera_saldo").hide();
		$("#motivo_no_venta_cartera_saldo").val("")
	}
	
});
	
$("#g_cartera").change(function(){
	
	if($(this).val()==1){
	   $("#motivo_no_venta_cartera_saldo2").prop("disabled",false);
	   $(".row_motivos_cartera_saldo2").show()
	}else{
		$("#motivo_no_venta_cartera_saldo2").prop("disabled",true);
		$(".row_motivos_cartera_saldo2").hide();
		$("#motivo_no_venta_cartera_saldo2").val("")
	}
	
});


$('.laboratorio').autocomplete({
			source : function(request,response){
					$.ajax({
						type: "POST",
						url:  urlProg,
						dataType: "json",
						data:{
							op:"list_proveedor",
							term: request.term
						},
						success:function(data){
							response(data);
						}
					}).fail(function(data){
						console.error(data);
					});  
				},
			minLength: 2,
			search : function(){/*$(this).addClass('cargando');*/},
			open   : function(){/*$(this).removeClass('cargando');*/},
			select : function(event,ui){
				
			}
	 });
	
})
