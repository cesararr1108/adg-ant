
const consultarDatos =async()=>{
	
	$("#result").html(``)
	try{
		
	  const  data={
		  link 			:  '../models/comprasClientesClasificacion.php',
		  clasificacion	:  $("#clasificacion").val(),
		  oficinas		:  $("#oficinas").val(),
		  semanas		:  $("#semanas").val()
	  }
	  $("#consultar").html(`Cargando...<i class="fa-solid fa-spinner fa-spin-pulse"></i>`).attr("disabled",true);
	  const resp =await enviarPeticion(data);
	  $("#consultar").html(`Consultar <i class="fa-solid fa-arrow-right"></i>`).attr("disabled",false);
		// Obtén las columnas dinámicas
		const columnas = [];

		resp.forEach((item) => {
		  Object.keys(item).forEach((key) => {
			if (!columnas.includes(key)) {
			  columnas.push(key);
			}
		  });
		});

		// Construye la tabla HTML
		const tabla = document.createElement('table');
		const thead = tabla.createTHead();
		const tbody = tabla.createTBody();

		// Crea la fila de encabezado
		const encabezadoRow = thead.insertRow();
		columnas.forEach((columna,index) => {
		  const th = document.createElement('th');
		  //remuevo  2 primero caracteres
		  text_th=columna
		  if(index>1){
			 columna=columna.substring(2,columna.length);
			 mes   = columna[0];
			 semana= "Semana "+columna[1];
			 dia   = " Día";
			 text_th = mes+'<br>'+semana+'<br>'+dia;
		   }
		   
		 
		  th.innerHTML = text_th;
		  encabezadoRow.appendChild(th);
		});

		// Crea las filas de datos
		resp.forEach((item) => {
		  const fila = tbody.insertRow();
		  columnas.forEach((columna) => {
			const cell = fila.insertCell();
			cell.textContent = item[columna] || ''; // Manejar valores nulos o faltantes
		  });
		});

		// Agrega la tabla al elemento HTML deseado
		const contenedorTabla = document.getElementById('result'); // Reemplaza con tu ID de contenedor
		contenedorTabla.appendChild(tabla);
	
		
	}catch(e){
		console.error(e)
		$("#consultar").html(`Consultar <i class="fa-solid fa-arrow-right"></i>`);
		$("#result").html(`<div class="alert alert-danger d-flex align-items-center" role="alert">
							    <i class="fa-solid fa-triangle-exclamation m-1"></i>
							  <div>
								Se genero un erro interno
							  </div>
							</div>`).attr("disabled",false);
	}

}

const ObtenerOficinas =async ()=>{
	
	try{
		
		data={
			link	: '../models/Usuarios.php',
			op:18
		}
		const oficinas =await enviarPeticion(data);

		p=`<option value=''>Seleccione</option>`;
		if(oficinas.length>0){
			oficinas.forEach(oficina=>{
				 p+=`<option value="${oficina.OFICINA_VENTAS}">${oficina.DESCRIPCION}</option>`
			})
			
		}

		$("#oficinas").html(p);		
		
	}catch(e){
		console.error(e);
	}

}

$(function(){
	ObtenerOficinas();
	$("#consultar").click(function(){
		
		if($("#oficinas").val()==''){
		   Swal.fire("Alerta","Debe selecionar una oficina de ventas","warning"); 
			return ;
		}
		consultarDatos();
	})
})
