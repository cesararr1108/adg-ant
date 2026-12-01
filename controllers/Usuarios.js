
/*
@RolesPermitidos
Roles permitidos para modificacion a usuarios diferentes a administradores.
	10  Clientes
	14  Vendedores
	12  Televendedores
	120 Transferencistas internas
	11  Transferencistas externas
	9   Proveedores
*/
let RolesPermitidos = Array(10,14,12,120,11,9,21,13);
/*
 @RolesAprueban
 Roles autorizados para crear usuarios con roles diferentes a los permitidos
	1 Administradores
	73 Gerencias Administrativas	
*/
let RolesAprueban = Array(1,73,21);
/*Nuevas funciones 2022-02-28*/
function Emparejar(){
 var Idusu = $("#Idusu").val();
 if(Idusu > 0){
	  $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			data : ({
				op : "15",
		        id : Idusu
			}),
			dataType: "json",
			async:false,
			success: function(data){   
              swal(
					data.Tipo,
					data.Msj +' '+data.Id,
					data.Tipo
			   );
			   Nuevo(1);
			}
		});	
 }else{
   swal('Oops','No hay un usuario que emparejar','error');
 }
}
function EliminarUsuario(){
 var Idusu = $("#Idusu").val();
 if(Idusu > 0){
	 swal({
	  title: 'Esta seguro de eliminar este usuario?',
	  text: "",
	  type: 'question',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si',
	  cancelButtonText: 'No'
	}).then((result) => { console.log(result);
	  if(result.value) {	
			  $.ajax({     
				  url: "../models/Usuarios.php",
					global: false,
					type: "POST",
					data : ({
						op : "16",
						id : Idusu
					}),
					dataType: "html",
					async:false,
					success: function(data){   console.log(data);
					  swal(
							data.Tipo,
							data.Msj +' '+data.Id,
							data.Tipo
					   );
					   Nuevo(1);
					}
				});	
	  }
	});
 }else{
   swal('Oops','No hay un usuario que eliminar','error');
 }
}
/*funciones*/
function LoadImg(texto){
	 html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".form-control").attr("disabled",true);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
}

function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
	$(".form-control").attr("disabled",false);
	return ;
}

function Nuevo(op){
	
   if($("#Idusu").val()>0){	
	if(op==1){
		$("#TxtUsuario").val("");//usuario
	}
   }
  $("#Idusu").val("");
  $("#TxtClave").val(""); 
  $("#TxtClave").attr("disabled",true);  
  $("#TxtNombres").val("");
  $("#TxtNombres").attr("disabled",true);
  $("#TxtApellidos").val("");
  $("#TxtApellidos").attr("disabled",true);
  $("#TxtEmail").val("");
  $("#TxtEmail").attr("disabled",true);
  $("#TxtIdent").val("");
  $("#TxtIdentProv").val("");
  $("#TxtCodSap").val("");
  $("#SlcEstado").val('A');
  $("#SlcRoles").val(1);
  $("#SlcEstado").attr("disabled",true);
  $("#SlcRoles").attr("disabled",true);
  $("#SlcOrganizacion option").remove();
  $("#SlcOficinaVentas option").remove();
  $("#SpanBtnGuardar").text("Guardar");
  $("#TxtIdent").attr("disabled",false);
  $("#TxtIdentProv").attr("disabled",false);
  $("#TxtIdent").removeClass("TrueIdent");
  $("#TxtIdentProv").removeClass("TrueIdent");
  $("#SlcDpto").attr("disabled",false);
  $("#SpanNombreIdentProv").text("");
  $("#SpanNombreIdent").text("");
  $("#SpanNombreIdentProv").hide();
  $("#SpanNombreIdent").hide();
  $("#span_ofi_vent").text("");
  $("#Ext").val("");
  $("#TxtCelular").val(""); 
  $("#Calle").val(""); 
  $("#TxtGrupo1").val("");
  $("#TxtGrupo2").val("");
  $("#TxtGrupo3").val("");
}
// CAMPO QUE HABILITA Y DESHABILITA LOS CAMPOS DE NOMBRE APELLIDOS Y EMAIL
function DesabledEbable(estado){
  //if(estado){readonly="readonly";}else{readonly="";}
  $("#TxtNombres").attr("disabled",estado);
  $("#TxtApellidos").attr("disabled",estado);
  $("#TxtEmail").attr("disabled",estado);	
  $("#SlcOrganizacion").attr("disabled",estado);
  $("#SlcEstado").attr("disabled",estado);
  $("#TxtClave").attr("disabled",estado); 
  $("#SlcEstado").attr("disabled",estado); 
  $("#SlcRoles").attr("disabled",estado); 
}


//VALIDADOR DE DATOS
function ValidarForm(){
	sw       = true;
	array_d  = new Array("TxtIdent","TxtUsuario","TxtClave","TxtNombres","TxtApellidos","TxtEmail","TxtCodSap");//ID DE LOS CAMPOS QU SE VAN A VALIDAR
	des_camp = new Array("Identificacion","Usuario","Clave","Nombres","Apellidos","Correo Electronico","Codigo SAP"); // DESCRIPCION DEL CAMPO EN LA ALERTA
	id       = $("#SlcDpto").val();
	
	if(id==11  || id==9 || idtdp==13){
	 array_d.unshift("TxtIdentProv");
	 des_camp.unshift("Identificacion de Proveedor");
	}
	
	
	for(var i=0;i<array_d.length;i++){         //RECORRO  LOS CAMPOS
	  vlr=$.trim($("#"+array_d[i]).val());   //CAPTURO EL  VALOR Y QUITO ESPACION EN BLANCO EN EXTREMOS	  
	  if(vlr==""){          
		  swal('Oops','No se ha digitado '+des_camp[i],'warning'); 
		  $("#"+array_d[i]).focus();
		  sw=false;
		  return false;
	  }
	}
	array_d.splice(1,array_d.length);
	des_camp.splice(1,des_camp.length);
	
	/*
	if (/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/.test($("#TxtEmail").val())){		
	  
	}else{
	   sw = false
	}*/

	return sw;
}

//funcion que abre la bsuqeda del identificador en sap
function CargarDpto(){

   $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			data : ({op:"1"}),
			dataType: "json",
			async:false,
			success: function(data){
			   var DptoFiltro = '';   
               for(var i=0;i<data.length;i++){
				   cadena=data[i];
				   $("#SlcDpto").append("<option  value='"+cadena.ID+"'>"+cadena.DESCRIPCION+"</option>"); 
				   DptoFiltro+="<option  value='"+cadena.ID+"'>"+cadena.DESCRIPCION+"</option>";
			   }
			   $("#txtDptoFiltro").html(DptoFiltro);
			}
		});	
}
// CARGA LOS REOLES
function CargarRoles(){
	var RolId = $.trim($("#Ses_rol").val());
   $.ajax({     
		  url: "../models/Roles.php",
			global: false,
			type: "POST",
			data : ({op:"2"}),
			dataType: "json",
			async:false,
			success: function(data){ 
				
debugger;
               for(var i=0;i<data.length;i++){
				   cadena=data[i];		
				   
				   if(RolesAprueban.includes(parseInt(RolId))){
					   $("#SlcRoles").append("<option  value='"+cadena.ID+"'>"+cadena.TITULO+"</option>"); 
				   }else{
				   
					   if(RolesPermitidos.includes(parseInt(cadena.ID))){
						   $("#SlcRoles").append("<option  value='"+cadena.ID+"'>"+cadena.TITULO+"</option>"); 
					   }
				   }
			   }
			   
			}
		});	
}

//
function BuscarIdent(nit){
	idtdp=parseInt($("#SlcDpto").val());
	  $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			encoding:"UTF-8",
			data : ({op :"2",
					 nit:nit,
					 idtdp:idtdp,
					 org : $("#IdOrganizacion").val()
					 }),
			dataType: "json",
			async:false,
			success: function(data){
				//alert(data); return false;
				console.log(data)
             if(data.length>0){
				 
					 var coma     ="";
					 var OrgCadena="";
					 var StrinOrg ="";
					 var LongSl=0;
					 //RECORRO EL JSNO QUE TRAJO
				  for(var i=0;i<data.length;i++){
						 var datos=data[i];
						$("#TxtCodSap").val(datos.CODIGO_SAP);
						$("#SpanNombreIdent").text(datos.TERCERO);
					    $("#TxtGrupo1").val(datos.GRUPO1_CLIENTE);
					    $("#TxtGrupo2").val(datos.GRUPO2_CLIENTE);
					    $("#TxtGrupo3").val(datos.GRUPO3_CLIENTE);
						$("#SpanNombreIdent").show();//MUESTRO EL NOMBRE DEL IDENTIFICADOR 
						/**/
						coma=",";
						if(datos.ORGANIZACION_VENTAS!=undefined){
						  OrgCadena+=datos.ORGANIZACION_VENTAS+",";//CONCATENO LOS CODIGOS DE ORGANIZACION DE VENTAS
						}
					 }//for 1
					$("#SlcOficinaVentas").append("<option value='"+datos.OFICINA_VENTAS+"'>"+datos.OFICINA_VENTAS+"</option>");
					DesabledEbable(false); //HABILITO LOS CAMPOS PARA DIGITAR DATOS DE USUARIO
					$("#TxtIdent").removeClass("FalseIdent");
					$("#TxtIdent").addClass("TrueIdent");
				    $("#TxtClave").focus(); 
					if($("#Idusu").val()==""){
					// Nuevo();
					 //ocultar las organizaciones que no se debe mostrar
				     d=OrgCadena.split(","); // SEPARO LOS CODIGOS DE ORGANIZACION DE VENTAS QUE TIENE PERMISO EL USUARIO
					 $("#SlcOrganizacion option").remove();//REMUEVO LOS OPTION DEL SELECT DE ORGANIZACIONES
					 //RECORRO LAS ORGANIZACIONES QUE TRAJO LA CONSULTA
			        
					 if(OrgCadena.length>0){
						
						for(var i=0;i<d.length;i++)
						{//
						   //VERIFICO SI LAS ORGANIZACIONES SON MAS DE 1 
						   if(d[i]==1000){
							 StrinOrg+='<option value="1000">Comercializadora Multidrogas</option>';//ADICIONO AL SELECT 
							 LongSl++; 
						   }	
						   if(d[i]==2000){
							  StrinOrg+='<option value="2000">Distribuidora Farmaceutica Roma</option>';//ADICIONO AL SELECT
							  LongSl++; 
						   }	
						}//for
						$("#SlcOrganizacion").append(StrinOrg);//ADICIONO LOS OPTION AL SELECT DE ORGANIZACIONES
						//VERIFICO CUANTAS ORGANIZACIONES QUEDARON EN EL SELECTY
						if(LongSl>1){
							$("#SlcOrganizacion").val($("#IdOrganizacion").val());//SI ES MAYOR QUE 1 DEBO SELECCIONAR POR DEFECTO LA MISMA ORGANIZACION DEL USUARIO LOGUEADO
						}else{
							   $("#SlcOrganizacion option").first().attr("selected","selected");//SINO SELECCIONO LA UNICA QUE TIENE
						      }
						}else{
						   swal('Oops','No existe una Organizacion de Ventas asociada a esta Identificacion!','info');
						   $("#TxtIdent").addClass("FalseIdent");
					       $("#TxtIdent").removeClass("TrueIdent");
						   $("#TxtIdentProv").removeClass("FalseIdent");
					       $("#TxtIdentProv").removeClass("TrueIdent");
						 }
					}//////
					
				  }else{
					      swal('Oops','No se encontro esta identificacion en el sistema','info');
						  $("#TxtIdent").addClass("FalseIdent");
					      $("#TxtIdent").removeClass("TrueIdent");
						  $("#TxtIdentProv").removeClass("FalseIdent");
					      $("#TxtIdentProv").removeClass("TrueIdent");
			         }

			}
		}).fail(function(err){ console.error(err) });	 //ajax
	 
 }
//

function BuscarIdentProv(nit){
 
 idtdp=parseInt($("#SlcDpto").val());
 
 $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			encoding:"UTF-8",
			data : ({op :"2",
					 nit:nit,idtdp:idtdp}),
			dataType: "json",
			async:false,
			success: function(data)
			{
			   //alert(data); return false;
			  var coma     ="";
			  var OrgCadena="";
			  var StrinOrg ="";
			  var LongSl   =0;
             	 if(data.length>0){
					 
					  for(var i=0;i<data.length;i++)
					  {
						var datos=data[i];
						$("#TxtCodSap").val(datos.CODIGO_SAP);
						$("#SpanNombreIdentProv").text(datos.TERCERO);
						//aGREGOS LOS CODIGOS DE LA ORGANIZACIONES
						
						
						 if(idtdp==11 || idtdp==9 || idtdp==13){

						   OrgCadena=" ";							
						
						  }else{
									if(datos.ORGANIZACION_VENTAS!=undefined){
								      OrgCadena+=datos.ORGANIZACION_VENTAS+",";//CONCATENO LOS CODIGOS DE ORGANIZACION DE VENTAS
								   }
							 }
						}//for1
						
						 if(idtdp==11 || idtdp==9 || idtdp==13){
							   $("#SlcOrganizacion option").remove();//ELIMINO LOS OPCTION DE LAS ORGANIZACIONES
							   StrinOrg+='<option value="1000">Comercializadora Multidrogas</option>';
							   StrinOrg+='<option value="2000">Distribuidora Farmaceutica Roma</option>';
						       $("#SlcOrganizacion").append(StrinOrg);//ADICIONO LOS OPTIONS AL SELECT  
							   // verifico la organiacion del usuaurio logueado para hacerla default en el mod de usuarios
							  
							   if($("#IdOrganizacion").val()=='1000'){
								  
									$("#SlcOrganizacion").val(1000);
							   }else{
								    $("#SlcOrganizacion").val(2000 );
							   }
							   //verifico la organiacion seleccionada para cargar la oficina de ventas por defecto 
							 /*  if($("#SlcOrganizacion").val()==1000){
								   $("#SlcOficinaVentas").append("<option value='1100'>1100</option>");
								   $("#SlcOficinaVentas").append("<option value='1200'>1200</option>");
							   }else{
								   $("#SlcOficinaVentas").append("<option value='2100'>2100</option>");
								   $("#SlcOficinaVentas").append("<option value='2200'>2200</option>");								   
							   }*/
							 const OfcN = OficinasVentas('N');
							 $("#SlcOficinaVentas").html(OfcN);
						 }
						   else{}
						
						//MUESTRO EL NOMBRE DEL PROVEEDOR
						$("#SpanNombreIdentProv").show();
						$("#TxtIdentProv").removeClass("FalseIdent");
						$("#TxtIdentProv").addClass("TrueIdent");
						$("#TxtIdent").focus(); 
						DesabledEbable(false);// SI EXISTE HABILITO LOS CAMPOS
					  
					if(idtdp==11 || idtdp==9 || idtdp==13){
						$("#SlcOrganizacion").attr("disabled",false);
					 }else{}
					 
				  }else{
					       
					      swal('Oops','No se encontro esta identificacion de Proveedor en el sistema','info');
						   $("#TxtIdentProv").addClass("FalseIdent");
					       $("#TxtIdentProv").removeClass("TrueIdent");
						   $("#TxtIdentProv").val("");
						   return false;
					  }

			}
		}).fail(function(err){
	  console.error(err)
 });	 //ajax
}
function ZonasVentas(){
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
				op : "S_ZONAS_VENTA",
				sw : 1
			},
			success: function(data){ 
			   var zonas = '';//'<option value="\'0\'">000000 - TODAS</option>';
			   for(var i=0;i<data.length;i++){
				   zonas+='<option value="'+data[i].zona+'">'+data[i].zona+' - '+data[i].descripcion+'</option>';
			   }//for	
			   $("#txtZonas").html(zonas);	
			}
	}).fail(function(data){
		console.error(data);
	});
}
function BuscarZona(id_usr){
	  $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			encoding: "UTF-8",
			data : ({
				 op : "13",
				 id : id_usr
			}),
			dataType: "json",
			async:false,
			success: function(data){  	
				var selectedValues = new Array();
				for(var i=0; i<=data.length-1; i++){
				  selectedValues[i] = data[i].zona_ventas;
				}
				$("#txtZonas").val(selectedValues).change();
		    }
	  });

}
function BuscarUsuario(dato,tbp){
idtdp=parseInt($("#SlcDpto").val());
   $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			encoding: "UTF-8",
			data : ({op :"3",
					 dato:dato,tbp:tbp}),
			dataType: "json",
			async:false,
			success: function(data){  // alert(data); return false;
				  if(data!=null){
					 var coma     ="";
					 var OrgCadena="";
					 var StrinOrg ="";
					 var LongSl=0;
					 var OrgDefault=0;
					 var SwModifica = 0;
					 // debugger;
					 var RolId = parseInt($.trim($("#Ses_rol").val())); 
					  if(!RolesPermitidos.includes(parseInt(data[0].ROLES_ID))){
						  if(!RolesAprueban.includes(RolId)){
							  SwModifica = 1;
						  }
					  }
				     
					 
					  
					  
					   if(data.length > 0 ){
						  
							if(SwModifica == 0){
								  for(var i=0;i<data.length;i++){							  
									  var datos=data[i];
									  Nuevo(0);							  
									  $("#Idusu").val(datos.ID);
									  $("#TxtClave").val(datos.CLAVE);
									  $("#TxtIdentProv").val(datos.IDENTIFICACION_PROVEEDOR);
									  $("#TxtIdent").val(datos.IDENTIFICACION);
									  $("#SlcDpto").val(datos.ID_DPTO);
									  $("#TxtNombres").val(datos.NOMBRES);
									  $("#TxtUsuario").val(datos.LOGIN);
									  $("#TxtApellidos").val(datos.APELLIDOS);
									  $("#TxtEmail").val(datos.EMAIL);	
									  $("#TxtCodSap").val(datos.CODIGO_SAP);
									  $("#SlcRoles").val(parseInt(datos.ROLES_ID));
									  $("#TxtCelular").val(datos.CELULAR);
									  $("#TxtGrupo1").val(datos.GRUPO1_CLIENTE);
									  $("#TxtGrupo2").val(datos.GRUPO2_CLIENTE);
									  $("#TxtGrupo2").val(datos.GRUPO3_CLIENTE);
									  ////////$("#txtZonas").val($.trim(datos.ZONA_VENTAS));
									  BuscarZona(datos.ID);

									  $("#Hijos").val(datos.HIJOS);
									  $("#Sexo").val(datos.SEXO);
									  $("#fhNacimiento").val(datos.FECHA_NACIMIENTO);
									  $("#Calle").val(datos.CALLE);
									  $("#Ext").val(parseInt(datos.EXT));
									  $("#TxtUsuarioSAP").val(datos.USUARIO_SAP);

									  if(datos.ROLES_ID==9  || datos.ROLES_ID==11 || idtdp==13){
										 $("#SpanNombreIdentProv").show();
										 $("#SpanNombreIdentProv").text(datos.RAZON_COMERCIAL); 
									  }else{
										  $("#SpanNombreIdent").show();//MUESTRO EL NOMBRE DEL IDENTIFICADOR 
										  if(datos.RAZON_COMERCIAL!=""){
											  $("#SpanNombreIdent").text(datos.RAZON_COMERCIAL);//MUESTRO EL NOMBRE DEL IDENTIFICADOR 
										  }else{
											  $("#SpanNombreIdent").text(datos.CLIENTE);//MUESTRO EL NOMBRE DEL IDENTIFICADOR
										  }

									  }

									  ///("#SlcEstado option[id='"+$.trim(dato.ESTADO)+"']").attr("selected","selected");
									 //$("#SlcEstado  option:contains('"+$.trim(datos.ESTADO)+"')").attr("selected" , "selected" );
									 $("#SlcEstado").val(datos.ESTADO);

									 coma=",";
									 OrgCadena+=datos.ORGANIZACION_VENTAS+coma;
									 OrgDefault=datos.ORG_VENTA_USU;
								   }//for
								  // cierro el dialog de la busqueda de usuario
								 if($("#DlgBuscar").is(":visible")){
									 $("#DlgBuscar").dialog("close");
								 }
								 if(datos.ID_DPTO==11 || datos.ID_DPTO==9 || datos.ID_DPTO==13){
									$("#TrIdentProv").show(); 
									$("#TxtIdent").removeClass("FalseIdent");
									$("#TxtIdentProv").removeClass("FalseIdent");
									$("#TxtIdent").addClass("TrueIdent"); 
									$("#TxtIdentProv").addClass("TrueIdent"); 

								  }else{
										 $("#TrIdentProv").hide(); 
										 $("#TxtIdentProv").val(""); 
										 $("#TxtIdent").removeClass("FalseIdent");  
										 $("#TxtIdent").addClass("TrueIdent"); 
									  }
								  $("#SpanBtnGuardar").text("Actualizar");
								   //SE DESHABILIATA PARA PODER MODIFICAR EL PROVEEDOR AL QUE TRABAJA EL USUARIO
								   //$("#TxtIdentProv").attr("disabled",true); 
								   $("#TxtIdent").attr("disabled",true);
								   DesabledEbable(false);

								  /*******/
								  $("#SlcOrganizacion option").remove();
								  d=OrgCadena.split(",");
								  //*************************************************
								  for(var i=0;i<d.length;i++){
									   if(d[i]==1000){
										 StrinOrg+='<option value="1000">MULTIDROGAS</option>';
										 LongSl++; 
									   }	
									   if(d[i]==2000){
										  StrinOrg+='<option value="2000">ROMA</option>';
										  LongSl++; 
									   }

								  }//for
								   $("#SlcOrganizacion").append(StrinOrg);
								   $("#SlcOrganizacion").val(datos.ORGANIZACION_VENTAS);
								   //
								   $("#SlcOficinaVentas option").remove();
								   //
									if(datos.OFICINA_VENTAS!=''){
										 $("#SlcOficinaVentas").append("<option value='"+datos.OFICINA_VENTAS+"'>"+datos.OFICINA_VENTAS+"</option>");
										 $("#span_ofi_vent").text("");
									  }else{

											 if(datos.ORGANIZACION_VENTAS==1000){
												$("#SlcOficinaVentas").append("<option value='1100'>1100</option>");     
												$("#SlcOficinaVentas").append("<option value='1200'>1200</option>");

											 }else{
												$("#SlcOficinaVentas").append("<option value='2100'>2100</option>");     
												$("#SlcOficinaVentas").append("<option value='2200'>2200</option>");				
												$("#SlcOficinaVentas").append("<option value='2300'>2300</option>");							 
											 }
											 $("#span_ofi_vent").text("No se asignado Oficina Ventas( por favor asignar)"); 

									  }

									$('.nav-tabs a[href="#DivUsuarios"]').tab('show');
								  //*************************************************
								  //bloqueo las identificaciones 


								  new QRious({
									  element: document.querySelector("#codigo"),
									  value: "https://www.pwmultiroma.com/bussines_card/index.php?op="+datos.ID, // La URL o el texto
									  size: 100,
									  backgroundAlpha: 0, // 0 para fondo transparente
									  foreground: "#2E2E2E", // Color del QR
									  level: "H", // Puede ser L,M,Q y H (L es el de menor nivel, H el mayor)
									});

							}else{
								   Nuevo(0);
								   if($("#Idusu").val()){$("#TxtCodSap").val("");}
									$("#SlcOrganizacion option").remove();
									$("#TxtIdentProv").val("");
									$("#TxtIdent").val("");
									$("#TxtIdentProv").attr("disabled",false);
									$("#TxtIdent").attr("disabled",false);
									$("#TxtIdent").removeClass("FalseIdent");
									$("#TxtIdentProv").removeClass("FalseIdent");
									$("#TxtIdent").removeClass("TrueIdent");
									$("#TxtIdentProv").removeClass("TrueIdent");
									$("#TxtCodSap").val("");
									$("#Calle").val("");
									DesabledEbable(true);
								    swal('Oops','Sin autorizacion para modificar este tipo de usuario!','error');
							}//If SwModifica 

					  }//data.lenght
					  else{
						   Nuevo(0);
						   if($("#Idusu").val()){$("#TxtCodSap").val("");}
						    $("#SlcOrganizacion option").remove();
							$("#TxtIdentProv").val("");
							$("#TxtIdent").val("");
							$("#TxtIdentProv").attr("disabled",false);
							$("#TxtIdent").attr("disabled",false);
							$("#TxtIdent").removeClass("FalseIdent");
							$("#TxtIdentProv").removeClass("FalseIdent");
							$("#TxtIdent").removeClass("TrueIdent");
							$("#TxtIdentProv").removeClass("TrueIdent");
							$("#TxtCodSap").val("");
							$("#Calle").val("");
							DesabledEbable(true);
					  }
					 
				  }//dta!=null
				  else{
					    Nuevo(0);
						if($("#Idusu").val()){$("#TxtCodSap").val("");}
						    $("#SlcOrganizacion option").remove();
							$("#TxtIdentProv").val("");
							$("#TxtIdent").val("");
							$("#TxtIdentProv").attr("disabled",false);
							$("#TxtIdent").attr("disabled",false);
							$("#TxtIdent").removeClass("FalseIdent");
							$("#TxtIdentProv").removeClass("FalseIdent");
							$("#TxtIdent").removeClass("TrueIdent");
							$("#TxtIdentProv").removeClass("TrueIdent");
							$("#TxtCodSap").val("");
							$("#Calle").val("");
							DesabledEbable(true);
				  }
			}//data
   }).fail(function(err){
	  console.error(err)
 });;
}

////funcion que abre la ventana de bsuqueda de usuarios
function ListarUsuarios(dato){
	
	$("#TrUsuarios tr:gt(0)").remove();	 
	var dpto = new Array();
	$("#txtDptoFiltro option").each(function(){			 
		if($(this).is(":selected")){
			dpto.push($(this).val());
		}
	});
	

	 $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			data : ({
				op     : "6",
				dato   : dato,
				org    : $("#org_filtro").val(),
				status : $("#Stado").val(),
				dpto   : dpto
			}),
			beforeSend: function(){
			   //LoadImg('Cargando..')
				$("#OpBusquedas").html('<div class="alert alert-info">Cargando...</div>');
			},
			dataType: "json",
			async:true,
			success: function(data){
				  if(data!=null){
					  if(data.length>0){
						  var tr='<table class="form" width="100%" id="TrUsuarios">'+
                                   '<thead>'+
                                     '<tr>'+
									    '<th>SAP</th>'+
										'<th>Usuario</th>'+
							  			'<th>Identificación</th>'+
										'<th>Nombres</th>'+
										'<th>Apellidos</th>'+
										'<th>Org</th>'+
										'<th>Ofc</th>'+
										'<th>Email</th>'+
										'<th>Dpto</th>'+
										'<th>Creacion</th>'+
										'<th>Laboratorio</th>'+
										'<th>Estado</th>'+
										'<th>Zona Ventas</th>'+
										'<th>Zona Desc</th>'+
										'<th>Celular SMS</th>'+
                                     '</tr>'+
                                   '</thead>'+
                                  '<tbody>';
						  for(var i=0;i<data.length;i++){
							  var datos=data[i];
							  tr+='<tr onDblClick="BuscarUsuario('+datos.ID_USUARIO+',\'i\')">'+
							           '<td>'+datos.CODIGO_SAP+'</td>'+
							           '<td>'+datos.LOGIN+'</td>'+
								  	   '<td>'+datos.IDENTIFICACION+'</td>'+
									   '<td>'+datos.NOMBRES+'</td>'+
									   '<td>'+datos.APELLIDOS+'</td>'+
									   '<td>'+datos.ORGANIZACION_VENTA+'</td>'+
									   '<td>'+datos.OFICINA_VENTAS+'</td>'+
									   '<td>'+datos.EMAIL+'</td>'+
									   '<td>'+datos.DPTO+'</td>'+
									   '<td>'+datos.FECHA_CREACION+'</td>'+
									   '<td>'+datos.PROVEEDOR+'</td>'+
									   '<td>'+datos.ESTADO+'</td>'+
									   '<td>'+datos.ZONA_VENTAS+'</td>'+
									   '<td>'+datos.ZONA_DESCRIPCION+'</td>'+
									   '<td>'+datos.CELULAR+'</td>'+
									 '</tr>'
						  }//for
						  tr+='</tbody>'+
						      '</table>';
						  
						  $("#OpBusquedas").html(tr);
						  /*$("#TrUsuarios").append(tr);
						  $("#TrUsuarios").show();
						  $("#H3Msj").hide();*/
						  $("#TrUsuarios").tableExport({
								formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
								position: 'botton',  // Posicion que se muestran los botones puedes ser: (top, bottom)
								bootstrap: true,//Usar lo estilos de css de bootstrap para los botones (true, false)
								fileName: "Usuarios ADG",    //Nombre del archivo 
						  });
						  
					  }else{
						$("#OpBusquedas").html('<h3>No existen registros para las condiciones seleccionadas</h3>');  
					  }
					}//if(data!=null){
			}//data
			}).fail(function(e){
			//  UnloadImg();
		 console.log(e)
			})
}
//
function InsertarZonas(id_usr){
	var zonas = new Array();
	$("#txtZonas option").each(function(){			 
		if($(this).is(":selected")){
			zonas.push($(this).val());
		}
	});
	$.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			encoding: "UTF-8",
			data : ({
				 op    : "14",
				 id    : id_usr,
				 zonas : zonas
			}),
			dataType: "html",
			async:false,
			success: function(data){  	
				console.log(data)
		    }
	  });
}
function EnviarUsuarios(caso){
 	var Login     = $.trim($("#TxtUsuario").val());
	var Nombres   = $.trim($("#TxtNombres").val());
	var Apellidos = $.trim($("#TxtApellidos").val());
	var Clave     = $.trim($("#TxtClave").val());
	var Email     = $.trim($("#TxtEmail").val());
	var IdDpto    = $.trim($("#SlcDpto").val());
	var CodSap    = $.trim($("#TxtCodSap").val());
	var Estado    = $.trim($("#SlcEstado").val());
	var OrgVentas = $.trim($("#SlcOrganizacion").val());
	var Ident     = $.trim($("#TxtIdent").val());
	var IdentProv = $.trim($("#TxtIdentProv").val());
	var IdRoles   = $("#SlcRoles").val();
	var OfiVent   = $("#SlcOficinaVentas").val();
	var SolCambio = $("#SolCambio").val();
	var Celular   = $("#TxtCelular").val();
    var Ext       = $("#Ext").val();
    var Calle     = $("#Calle").val();
	//-----Nuevos campos----//
		var fhNace    = $("#fhNacimiento").val();
		var sexo      = $("#Sexo").val();
		var hijos     = $("#Hijos").val();
		var zona      = '';
		var UsuSAP    = $("#TxtUsuarioSAP").val();
		
	//----Nuevos campos----//
	//console.log('Estado: '+Estado+ ' Caso : '+caso+ ' Zona : '+zona);
	swal({
	  title: 'Desea actualizar la contraseña?',
	  text: "",
	  type: 'question',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Si',
	  cancelButtonText: 'No'
	}).then((result) => {
	  if(result.value) {		
				$.ajax({     
				  url: "../models/Usuarios.php",
					global: false,
					type: "POST",
					data : ({op        : caso,
							 IdUsu     : $("#Idusu").val(),
							 Login     : Login,
							 Nombres   : Nombres,
							 Apellidos : Apellidos,
							 Clave     : Clave,
							 Email     : Email,
							 IdDpto    : IdDpto,
							 CodSap    : CodSap,
							 Estado    : Estado,
							 OrgVentas : OrgVentas,
							 Ident     : Ident,
							 IdentProv : IdentProv,
							 IdRoles   : IdRoles,
							 OfiVent   : OfiVent,
							 SolCambio : SolCambio,
							 Celular   : Celular,
							 UpdPass   : 1,
							 Ext       : Ext,
							 fhNace    : fhNace,
							 sexo      : sexo,
							 hijos     : hijos,
							 Calle     : Calle,
							 zona      : zona,
							 UsuSAP    : UsuSAP
							 }),
					dataType: "html",
					async:false,
					success: function(data){
						if(data > 0){
							$("#Idusu").val(data);
							console.log($.trim($("#Idusu").val()));
							InsertarZonas($.trim($("#Idusu").val()));
							if(op == 4){
							  swal('Excelente','Se guardó correctamente el usuario!','success');
							}else{
							  swal('Excelente','Se Actualizó correctamente el usuario!','success');
							}
						}else{
							swal('Error','Ocurrió un error al insertar el usuario! \n Error:'+data,'error');	
						}
					}
			 });
	  }else{
	    $.ajax({     
				  url: "../models/Usuarios.php",
					global: false,
					type: "POST",
					data : ({op        : caso,
							 IdUsu     : $("#Idusu").val(),
							 Login     : Login,
							 Nombres   : Nombres,
							 Apellidos : Apellidos,
							 Clave     : Clave,
							 Email     : Email,
							 IdDpto    : IdDpto,
							 CodSap    : CodSap,
							 Estado    : Estado,
							 OrgVentas : OrgVentas,
							 Ident     : Ident,
							 IdentProv : IdentProv,
							 IdRoles   : IdRoles,
							 OfiVent   : OfiVent,
							 SolCambio : SolCambio,
							 Celular   : Celular,
							 UpdPass   :  0,
							 Ext       : Ext,
							 fhNace    : fhNace,
							 sexo      : sexo,
							 hijos     : hijos,
							 Calle     : Calle,
							 zona      : zona,
							 UsuSAP    : UsuSAP
							 }),
					dataType: "html",
					async:false,
					success: function(data){
						if(data>0){
							$("#Idusu").val(data);
							InsertarZonas($.trim($("#Idusu").val()));
							if(op==4){
							  swal('Excelente','Se guardó correctamente el usuario!','success');
							}else{
							  swal('Excelente','Se Actualizó correctamente el usuario!','success');
							}
						}else{
							swal('Error','Ocurrió un error al insertar el usuario! \n Error:'+data,'error');	
						}
					}
			 });
	  }
	});
	
}

//funcion que busca un usuario por EL LOGIN, NOMBRE,APELLIDOS
function enter2tab(e) 
{
 if (e.keyCode == 13) 
 {
  cb = parseInt($(this).attr('tabindex'));
  if ($(':input[tabindex=\'' + (cb + 1) + '\']') != null) 
  {
   $(':input[tabindex=\'' + (cb + 1) + '\']').focus();
   $(':input[tabindex=\'' + (cb + 1) + '\']').select();
   e.preventDefault();
   return false;
  }
 }
} 
//


function ConsultarFidelizados(){
	var anio     = $.trim($("#SlcAnioFidelizados").val());
	var oficina  = $.trim($("#SlcOficinaVentasFidelizados").val());
	
	 $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			data : ({
				op      : "19",
				anio    : anio,
				oficina : oficina
			}),
			beforeSend: function(){
			  LoadImg('Cargando..')
			},
			dataType: "json",
			async:true,
			success: function(data){ 
				console.log(data);
				  if(data!=null){
					  if(data.length>0){
						  var tr='<table class="form" width="100%" id="TrClientesFidelizados">'+
                                   '<thead>'+
                                     '<tr>'+
									    '<th>ZONA</th>'+
										'<th>DESCRIPCION</th>'+
										'<th>CODIGO</th>'+
										'<th>NOMBRES</th>'+
										'<th>RAZON</th>'+
										'<th>USUARIO</th>'+
										'<th>ESTADO</th>'+
										'<th>VENTA_AÑO</th>'+
										'<th>ENERO</th>'+
										'<th>FEBRERO</th>'+
							            '<th>MARZO</th>'+
									    '<th>ABRIL</th>'+
									    '<th>MAYO</th>'+
									    '<th>JUNIO</th>'+
									    '<th>JULIO</th>'+
									    '<th>AGOSTO</th>'+
									    '<th>SEPTIEMBRE</th>'+
									    '<th>OCTUBRE</th>'+
									    '<th>NOVIEMBRE</th>'+
									    '<th>DICIEMBRE</th>'+
							         '</tr>'+
                                   '</thead>'+
                                  '<tbody>';
						  for(var i=0;i<data.length;i++){
							  var datos=data[i];
							  tr+='<tr>'+
							           '<td>'+datos.ZONA_VENTAS+'</td>'+
							           '<td>'+datos.ZONA_DESCRIPCION+'</td>'+
									   '<td>'+datos.CODIGO_SAP+'</td>'+
									   '<td>'+datos.NOMBRES+'</td>'+
									   '<td>'+datos.RAZON_COMERCIAL+'</td>'+
									   '<td>'+datos.USUARIO_ADG+'</td>'+
									   '<td>'+datos.ESTADO+'</td>'+
									   '<td>'+formatNum(datos.VENTA_ANO,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_01,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_02,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_03,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_04,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_05,'$')+'</td>'+
								       '<td>'+formatNum(datos.VENTA_MES_06,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_07,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_08,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_09,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_10,'$')+'</td>'+
									   '<td>'+formatNum(datos.VENTA_MES_11,'$')+'</td>'+
								       '<td>'+formatNum(datos.VENTA_MES_12,'$')+'</td>'+
									 '</tr>'
						  }//for
						  tr+='</tbody>'+
						      '</table>';
						  
						  $("#dvResultFidelizados").html(tr);
						  
						  $("#TrClientesFidelizados").tableExport({
								formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
								position: 'botton',  // Posicion que se muestran los botones puedes ser: (top, bottom)
								bootstrap: true,//Usar lo estilos de css de bootstrap para los botones (true, false)
								fileName: "Usuarios fidelizados ADG",    //Nombre del archivo 
						  });
						  
					  }else{
						$("#dvResultFidelizados").html('<div class="alert alert-danger" role="alert">'+
														  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
														  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+  
													   '</div>');  
					  }
					}//if(data!=null){
			}//data
			}).always(function(){
			  UnloadImg();
			})
	.fail(function(data){
		 console.error(data)
	 })
}

const validarEmailPorUsuario =async (email)=>{

	const data={
		link	:'../models/Usuarios.php',
		email,
		op:'valid_email_por_usuario'
	}
	const resp =await enviarPeticion(data);
	
	if(resp.existe){
	   swal("Advertencia","El email "+email +" ya se encuentra asignado al usuario "+resp.usuario+" ("+resp.nombres+" "+resp.apellidos+" )","warning");
	}
}

const obtenerCargos =async ()=>{
	const cargos =await enviarPeticion({
		link:'../models/Usuarios.php',
		op:'get-cargos'
	})

	if(cargos.length==0){
		return;
	}

	p= `<option value="0">Todos</option><option value="-1">Sin asignar</option>
		`

	cargos.forEach(element => {
		p+=`<option value="${element.id}">${element.cargo}</option>`
	});

	$("#cargos").html(p)
}

const obtenerProcesos =async ()=>{
	const procesos =await enviarPeticion({
		link:'../models/Usuarios.php',
		op:'get-procesos'
	})

	if(procesos.length==0){
		return;
	}

	p= `<option value="0">Todos</option><option value="-1">Sin asignar</option>
		`
		procesos.forEach(element => {
		p+=`<option value="${element.id}">${element.proceso}</option>`
	});

	$("#procesos").html(p)
}
const obtenerRolesEstrategicos=async ()=>{
	const roles =await enviarPeticion({
		link:'../models/Usuarios.php',
		op:'get-roles-estrategicos'
	})

	if(roles.length==0){
		return;
	}

	p= `<option value="0">Todos</option><option value="-1">Sin asignar</option>
		`
		roles.forEach(element => {
		p+=`<option value="${element.id}">${element.rol}</option>`
	});

	$("#roles-estrategicos").html(p)
}

const asignarRol=async (usuario_id,titulo,nombres)=>{

	$("#id_usuario_rol").val(usuario_id)
	$("#nombres_usuario_rol").val(nombres)
	$("#ModalRolesUsuariosRoles").modal("show")

	const roles =await enviarPeticion({
		link:'../models/Usuarios.php',
		op:'get-roles-estrategicos'
	})
	p= `<option value="0">Todos</option>
		`
	roles.forEach(element => {
		  p+=`<option value="${element.id}">${element.rol}</option>`
	});

	$("#select-roles-estrategicos").html(p)
}

const asignarCargo=async (usuario_id,titulo,nombres)=>{

	$("#id_usuario_cargos").val(usuario_id)
	$("#nombres_usuario_cargos").val(nombres)
	$("#ModalRolesUsuariosCargos").modal("show")
	const cargos =await enviarPeticion({
		link:'../models/Usuarios.php',
		op:'get-cargos'
	})

	p= `<option value="0">Todos</option>
		`
	cargos.forEach(element => {
		p+=`<option value="${element.id}">${element.cargo}</option>`
	});

	$("#select-cargos").html(p)
}
const asignarProceso=async (usuario_id,titulo,nombres)=>{

	$("#id_usuario_proceso").val(usuario_id)
	$("#nombres_usuario_proceso").val(nombres)
	$("#ModalRolesUsuariosProcesos").modal("show")
	const procesos =await enviarPeticion({
		link:'../models/Usuarios.php',
		op:'get-procesos'
	})
	p= `<option value="0">Todos</option>
		`
		procesos.forEach(element => {
		p+=`<option value="${element.id}">${element.proceso}</option>`
	});

	$("#select-procesos").html(p)
}


const usuariosRolesEstrategicos =async ()=>{

	const proceso = $("#procesos").val()
	const roles   = $("#roles-estrategicos").val()
	const cargo   = $("#cargos").val()
	const oficina = $("#oficina-roles-usuarios").val()

	try {
		const resp =await enviarPeticion({
			link:'../models/Usuarios.php',
			op:'usuarios-roles-estrategicos',
			proceso,
			roles,
			cargo,
			oficina
		})

		if(resp.length==0){
			$("#result-usuarios-roles").html(`<div class="alert alert-info">Sin resultados</div>`)
			return;
		}

		tb= `<table class="table table-sm table-bordered" border="1">
				<thead>
					<tr>
						<th>Identificación</th>
						<th>Apellidos</th>
						<th>Nombres</th>
						<th>Rol</th>
						<th>Cargo</th>
						<th>Proceso</th>
					</tr>
				</thead>
				<tbody>`
		resp.forEach(item=>{
			tb+=`<tr>
				<td>${item.identificacion}</td>
				<td>${item.apellidos}</td>
				<td>${item.nombres}</td>
				<td class="alert-danger" onclick="asignarRol(${item.id_usuario},'Rol','${item.nombres} ${item.apellidos}')">${item.rol}</td>
				<td class="alert-primary" onclick="asignarCargo(${item.id_usuario},'Cargo','${item.nombres} ${item.apellidos}')">${item.cargo}</td>
				<td class="alert-success" onclick="asignarProceso(${item.id_usuario},'Proceso','${item.nombres} ${item.apellidos}')">${item.proceso}</td>
			</tr>`
		})
		tb+=`</tbody></table>	`
		$("#result-usuarios-roles").html(tb)

	} catch (error) {
		console.error(error)
		$("#result-usuarios-roles").html(`<div class="alert alert-danger">Error al cargar la información</div>`)
		
	}
	
}

const listarDptoBiometrico =async ()=>{
	try {

		const resp = await enviarPeticion({
			link:'../models/Usuarios.php',
			op:'listar-dpto-biometrico'
		})

		if(resp.length==0){
			$("#result-usuarios-roles").html(`<div class="alert alert-info">Sin resultados</div>`)
			return;
		}
		

		let option = `<option value="0">Todos</option><option value="-1">Sin asignar</option>`

		resp.forEach(item=>{
			option+=`<option value="${item.id}">${item.departamento}</option>`
		})

		$("#txtDptoFiltro").html(option)	
		

	} catch (error) {
		console.error(error)
		$("#result-usuarios-roles").html(`<div class="alert alert-danger">Error al cargar la información</div>`)
	}
}

$(document).ready(function(e) {

	//agregado por cesar arroyo
	obtenerCargos();
	obtenerProcesos()
	obtenerRolesEstrategicos()

	$("#asignarRol").click(async function(){
		const usuario =$("#id_usuario_rol").val()
		const id_rol =$("#select-roles-estrategicos").val()

		if(id_rol=='0'){
			return;
		}

		const resp =await enviarPeticion({
			link : '../models/Usuarios.php',
			op:'asignar-rol',
			usuario,
			id_rol
		})

		if(!resp.ok){
			alert("ERROR AL ASIGNAR EL ROL");
			return ;
		}
		$("#ModalRolesUsuariosRoles").modal("hide")
		$("#select-roles-estrategicos").val(0)
		$("#id_usuario_rol").val(0)
		$("#nombres_usuario_rol").val('')
		usuariosRolesEstrategicos()
	})
	$("#asignarProceso").click(async function(){
		const usuario =$("#id_usuario_proceso").val()
		const id_proceso =$("#select-procesos").val()
		if(id_proceso=='0'){
			return;
		}
		const resp =await enviarPeticion({
			link : '../models/Usuarios.php',
			op:'asignar-proceso',
			usuario,
			id_proceso
		});

		if(!resp.ok){
			alert("ERROR AL ASIGNAR EL PROCESO");
			return ;
		}
		$("#ModalRolesUsuariosProcesos").modal("hide")
		$("#select-procesos").val(0)
		$("#id_usuario_proceso").val(0)
		$("#nombres_usuario_proceso").val('')
		usuariosRolesEstrategicos()
	})
	$("#asignarCargo").click(async function(){
		const usuario =$("#id_usuario_cargos").val()
		const id_cargo =$("#select-cargos").val()
		if(id_cargo=='0'){
			return;
		}
		const resp =await enviarPeticion({
			link : '../models/Usuarios.php',
			op:'asignar-cargo',
			usuario,
			id_cargo
		})
		if(!resp.ok){
			alert("ERROR AL ASIGNAR EL CARGO");
			return ;
		}
		$("#ModalRolesUsuariosCargos").modal("hide")
		$("#select-cargos").val(0)
		$("#id_usuario_cargos").val(0)
		$("#nombres_usuario_cargos").val('')
		usuariosRolesEstrategicos()
	})

	$("#oficina-roles-usuarios").html(OficinasVentas('N'));

	$("#exportar-roles-usuarios").click(function(){
		fnExcelReport('result-usuarios-roles')
	})
	$("#consultar-roles-usuarios").click(async function(){
		$("#result-usuarios-roles").html(`<div class="alert alert-warning">Cargando informacion</div>`)
		await usuariosRolesEstrategicos();
		
	})
	$("#filtro-roles-usuarios").keyup(function(e){
		const filtro=$.trim($(this).val())
		if(filtro.length==0){
			$("#result-usuarios-roles table tbody tr").show()
			return;
		}
		if(e.key=='Enter'){
			
			$("#result-usuarios-roles table tbody tr").each(function(){
				tr =$(this);
				const nombres = $.trim(tr.find("td").eq(1).html()).toUpperCase()
				const apellidos = $.trim(tr.find("td").eq(2).html()).toUpperCase()
				const rol = $.trim(tr.find("td").eq(3).html()).toUpperCase()
				const cargo = $.trim(tr.find("td").eq(4).html()).toUpperCase()
				const proceso = $.trim(tr.find("td").eq(5).html()).toUpperCase()


				if( nombres.indexOf(filtro)!=-1 || 
					apellidos.indexOf(filtro)!=-1 || 
					rol.indexOf(filtro)!=-1 || 
					cargo.indexOf(filtro)!=-1 || 
					proceso.indexOf(filtro)!=-1
					){
				   tr.show()
				}else{
					tr.hide()
				}
			})
		}
	})

	$("#TxtEmail").focusout(function(){
		
		const email =$.trim($(this).val());
		
		if(email.length>0){
		   validarEmailPorUsuario(email);
		 }
		
	});
	
	$("#ConsultarFidelizados").on('click',function(){
		ConsultarFidelizados();
		return;
	})
	
	$("#IdOrganizacion").val(parent.parent.$("#org").val());
	$("#fhNacimiento").val(FechaActual());
	$('#fhNacimiento').datepicker({
		 autoclose   : true, 
	     multidate   : false,
	     changeMonth : true,
	     changeYear  : true,
		 useCurrent  : true,
	     format      : 'dd-mm-yyyy'
    });
	ZonasVentas();
	
	$("#txtZonas").select2({
	   placeholder: 'Seleccione una o varias zonas'
	});
	
	 
	 

    DesabledEbable(true);   
    // funciones dde carga
   CargarDpto();
   CargarRoles();
   $("#txtDptoFiltro").select2({
	   placeholder: 'Seleccione dptos'
	});
//******************************
// EVENTOS KEYUP
$("#TxtBuscarUsuario").keyup(function(){
	dato=$.trim($(this).val());
	if(dato!=""){
		if(dato.length>3){
		   ListarUsuarios(dato);
		}
	}else{
	     $("#TrUsuarios tr:gt(0)").remove();
		 $("#H3Msj").hide();
		 $("#TrUsuarios").hide();
	}
});

/************************************/
//EVENTOS CLICK
$("#ListUserAll").click(function(){
	$("#TxtBuscarUsuario").val("");
	 ListarUsuarios("");
	 $("#TxtBuscarUsuario").focus();
});



$("#btnGuardar").click(function(){
  
  //valido que el identificador este en la base de datos
 	IdDpto=$("#SlcDpto").val(); 
	if(IdDpto==11 || IdDpto==9 || idtdp==13){
		 cl=$("#TxtIdentProv").attr("class");
		 t="Identificacion de proveedor";
	}else{
		cl=$("#TxtIdent").attr("class");
		t="Identificacion";
	}
	if(cl.indexOf("FalseIdent")!=-1){
		swal('Oops','No se puede actualizar porque no se encontro una '+t+' relacionada en el sistema !!','warning');
	}else{
		  //valido que este toda la informacion
		  
		  if(ValidarForm()){  
			 //envio lo datos
			  if($("#Idusu").val()>0){
				   op = "5";
			  }else{ 
				   op = "4";
				 
			  }
				EnviarUsuarios(op);
		  }else{
		    swal('Oops','No se puede actualizar o crear este usuario, campos incompletos o invalidos','warning');
		  }		
		
	} 
  

	
});	

$("#btnNuevo").click(function(){
	
	Nuevo(1);
	$("#TxtCodSap").val("");
	$("#TxtIdent").val("");
	$("#TxtIdent").removeClass("TrueIdent");
    $("#TxtIdent").removeClass("FalseIdent"); 
	
	$("#SlcEstado  option:contains('A')").attr("selected" , "selected" );
    $("#SlcOrganizacion").val($("#IdOrganizacion").val());
	$("#SlcOrganizacion option").remove();
	IdDpto=$("#SlcDpto").val(); 
	if(IdDpto==11 || IdDpto==9 || idtdp==13){
	  $("#TrIdentProv").show(); 
      $("#TxtIdentProv").val("");
	  $("#TxtUsuario").focus();
    }else{
	     $("#TrIdentProv").hide(); 
	     $("#TxtIdentProv").val(""); 
		 $("#TxtUsuario").focus();
	    } 
    DesabledEbable(true);
});
/******************************************/
$("#btnBuscar").click(function(){
	$("#ModalBuscar").modal("show");
	$("#TxtBuscarUsuario").focus();
    $("#TrUsuarios").hide();
	$("#H3Msj").hide();  
});
$("#btnBInfo").click(function(){
  var idUsr = $("#Idusu").val();
  if(idUsr!=''){
     $.ajax({     
		  url: "../models/Usuarios.php",
			global: false,
			type: "POST",
			data : ({
			  op : 10,
			  id : idUsr    
			}),
			dataType: "json",
			async:false,
			success: function(data){
				$("#I_UsrCrea").html(data[0].USUARIO_CREA);
				$("#I_NombreCrea").html(data[0].NOMBRES_CREA);
				$("#I_FechaCrea").html(data[0].FECHA_CREACION);
				table = '<table width="100%" class="form">'+
				          '<thead>'+
						    '<tr>'+
							 '<th>FECHA</th>'+
							 '<th>CONCEPTO</th>'+
							 '<th>MODULO</th>'+
							 '<th>USUARIO</th>'+
							 '<th>NOMBRES</th>'+
							'</tr>'+
						  '</thead>'+
						  '<tbody>';
				for(var i=0; i<=data.length-1; i++){
				  if(data[i]!=''){
				  table += '<tr>'+
				            '<td>'+data[i].FECHA+'</td>'+
							'<td>'+data[i].CONCEPTO+'</td>'+
							'<td>'+data[i].MODULO+'</td>'+
							'<td>'+data[i].USUARIO_MODIFICA+'</td>'+
							'<td>'+data[i].NOMBRES_MODIFICA+'</td>'+
						   '</tr>';
						  }
				}
				table+='</tbody></table>';
				$("#DlgInfoDet").html(table);
			}
	 });
	 $("#ModalInfo").modal("show");
  }else{
    swal('Oops','Debe cargar un usuario','warning');
  }
});
$("#ExportUserAll").click(function(){
	if($("#TrUsuarios").html() != ''){
	  fnExcelReport('TrUsuarios');
	}else{
	   swal('Oops','No hay nada que exportar!','warning');
	}
});



/*********************************/
//FOCUS

//EVENTOS FOCUSOUT
$("#TxtUsuario").on('focusout',function(){
	//si el valor no es vacio	
	dato=$.trim($(this).val());
	if(dato!=""){
		BuscarUsuario(dato,'u'); 
	}
});

//
//identificacion
$("#TxtIdent").focusout(function(){
	dato  =$.trim($(this).val());
	IdDpto=parseInt($("#SlcDpto").val());
	
	if(dato!=""){
		
		if(IdDpto==11 || IdDpto==9 ){
	       //VERIFICO SI HAY UN IDENT DE PROVEEDOR Y QUE EXISTA EN TERCEROS
		   cl=$("#TxtIdentProv").attr("class");
		   if(cl.indexOf("FalseIdent")!=-1){
			 swal('Oops','Por favor digite una Identificacion de Proveedor correcta!','info');
		   }else{
				if($("#TxtIdentProv").val()==""){
					swal('Error','La Identificacion de Proveedor no se encontro en el Sistema','error');
					$("#TxtIdent").val("");
					$("#TxtIdentProv").val("");
					$("#TxtIdentProv").focus();
				}
		   }
		  
		}else{
		      BuscarIdent(dato);	
		}
	}//
});

//identificacion
$("#TxtIdentProv").focusout(function(){
	dato  =$.trim($(this).val());
	IdDpto=$("#SlcDpto").val();
	if(dato!=""){
		if(IdDpto==11 || IdDpto==9 || IdDpto==13){
	       BuscarIdentProv(dato);	
		}
	}
});

//EVENTOS .SELECT


//EVENTOS CHANGE
$("#SlcDpto").change(function(){
	
id=$(this).val();
	
   if(id==11 || id==9 || id==13){	
   
     if($("#Idusu").val()==""){
		Nuevo(1);
		     $("#TxtUsuario").focus(); 
		   	 $("#SpanNombreIdentProv").text("");
			 $("#SpanNombreIdentProv").hide();
			 $("#TrIdentProv").show(); 
			 $("#TxtIdentProv").attr("disabled",false); 
	 }else{
		   	 $("#SpanNombreIdentProv").text("");
			 $("#SpanNombreIdentProv").hide();
			 $("#TrIdentProv").show(); 
			 $("#TxtIdentProv").attr("disabled",false); 
			 $("#TxtIdentProv").focus(); 
	     }


   }else{
		  $("#SpanNombreIdent").text("");
	      $("#SpanNombreIdent").hide();
		  $("#TrIdentProv").hide();
		  $("#TxtIdent").focus();
		  $("#TxtIdent").attr("disabled",false);
	   }
	
});
//
$("#SlcOrganizacion").change(function(){
	$("#SlcOficinaVentas option").remove();
	iddpto=$("#SlcDpto").val();
	if(iddpto==11 || iddpto==9  || idtdp==13){
		idOrg=$(this).val();//
		
		if(idOrg==1000){
			$("#SlcOficinaVentas").append("<option value='1100'>1100</option>");
			$("#SlcOficinaVentas").append("<option value='1200'>1200</option>");	
		}else{
			$("#SlcOficinaVentas").append("<option value='2100'>2100</option>");
			$("#SlcOficinaVentas").append("<option value='2200'>2200</option>");
			$("#SlcOficinaVentas").append("<option value='2300'>2300</option>");
			$("#SlcOficinaVentas").append("<option value='2400'>2400</option>");
		}
		
	}
	
	

});
OfcN = OficinasVentas('N');	
$("#SlcOficinaVentasFidelizados").html(OfcN);	
carga_anios('SlcAnioFidelizados');

/************************************/	
//asigno la organizacion venta por defecto del suuario que se logueo
if($("#IdOrganizacion").val()!=""){
	$("#SlcOrganizacion").val($("#IdOrganizacion").val());
}
$("#SlcEstado  option:contains('A')").attr("selected" , "selected" );
//
});