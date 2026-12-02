<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<title>Comparativo indicadores Cartera</title>
</head>
<style>
	html{
		font-size: 0.8em;
	}
	.thead_fijo{
		position: sticky;
		top:80px;
		border:10px solid #1B75CE;
		display:inline-block;
	}
</style>
<body>
	
<div class="container-fluid m-2">
	
<div class="card">
  <div class="card-header text-center">
    <h4>Comparativo de indicadores de cartera</h4> 
  </div>
  <div class="card-body">
    <h5 class="card-title">Filtros de búsqueda<hr></h5>
		  <div class="row">
			  <div class="col-12">
				<label for="org" class="form-label">Organización</label>
				<select class="form-control m-2" id="org" required>
				  <option selected disabled value="">Seleccionar...</option>
				  <option class="" value="1000">1000-MULTIDROGAS</option>
				  <option class="" value="2000">2000-ROMA</option>
				</select>
				<div class="invalid-feedback">
				  Por favor seleccionar la organización.
				</div>
			  </div>			  
	      </div>
	     <div class="row">
			  <div class="col-6">
				  <label for="org" class="form-label">Año</label>
				  <select class="form-control m-2" id="ano" >
				  </select>
			  </div>
			  <div class="col-6">
				  <label for="org" class="form-label">Mes</label>
				  <select class="form-control m-2" id="mes" >
					  <option value="1">Enero</option>
					  <option value="2">Febrero</option>
					  <option value="3">Marzo</option>
					  <option value="4">Abril</option>
					  <option value="5">Mayo</option>
					  <option value="6">Junio</option>
					  <option value="7">Julio</option>
					  <option value="8">Agosto</option>
					  <option value="9">Septiembre</option>
					  <option value="10">Octubre</option>
					  <option value="11">Noviembre</option>
					  <option value="10">Diciembre</option>
				  </select>
			  </div>
	     </div>
	  	<div class="row">
		  <div class="col-12">
			<button class="btn btn-info text-white" id="consultar" ><i class="fa fa-search p-1"></i>Consultar</button>
			<button class="btn btn-success text-white" id="exportar" ><i class="fa fa-file-excel p-1" aria-hidden="true"></i>Exportar</button>
		  </div>  
	    </div>
  </div>

</div>

<div class="card  " id="contenedor">
	
	
	<table class="" border="1">
	  <tr>
		<td valign="top" width="50%">
			<div class="row">
				<div class="col-sm-12 col-md-12 col-lg-12">
					
				   <h5 class="card-title ">MONTERIA</h5>
					  <p class="card-text">

						<table class="table table-borderless table-sm" cellpadding="2">
							<thead>		 
							 <tr>
								<th class="border-1 bg-warning text-white">PRESUPUESTO DE RECAUDO</th>
								<th class="border-1 bg-warning text-white mes_selected"></th>
								<th class="border-1 bg-warning text-white">PRE ANT</th>
								<th class="border-1 bg-warning text-white">DIF</th>
								<th class="border-1 bg-warning text-white">VARIACION</th>	
							 </tr>
							</thead>
							<tbody>
								<tr>
									<td>VALOR PRESUPUESTO</td>
									<td id="vlr_presupuesto_monteria"></td>
									<td id="vlr_presupuesto_monteria_ant"></td>
									<td id="vlr_dif_presupuesto_monteria"></td>
									<td id="var_presupuesto_monteria"></td>
								</tr>
								<tr>
									<td>VALOR RECAUDO</td>
									<td id="vlr_recaudo_monteria"></td>
									<td id="vlr_recaudo_monteria_ant"></td>
									<td id="vlr_dif_recaudo_monteria"></td>
									<td id="var_recaudo_monteria"></td>
								</tr>
								<tr>
									<td>CUMPLIMIENTO RECAUDO</td>
									<td id="vlr_cumplimiento_monteria" colspan="3"></td>
								</tr>
								<tr>
									<td class="alert-warning "><b>VALOR RECAUDO REAL</b></td>
									<td id="vlr_recaudo_real_monteria" class="alert-warning "></td>
									<td id="vlr_recaudo_real_monteria_ant" class="alert-warning "></td>
									<td id="vlr_dif_recaudo_real_monteria" class="alert-warning "></td>
									<td id="var_recaudo_real_monteria" class="alert-warning "></td>
								</tr>
								<tr>
									<td class="alert-warning "><b>CUMPLIMIENTO RECAUDO REAL</b></td>
									<td id="vlr_cumplimiento_real_monteria" class="alert-warning " colspan="4"></td>
								</tr>
								<tr>
									<td>PROM. VENTA AÑO</td>
									<td id="prom_venta_mont">$0</td>
								</tr>
							</tbody>

						</table>

					  </p>				
					
				</div>
			    <div class="col-sm-12 col-md-12 col-lg-12">
			
			        <h5 class="card-title">CARTAGENA</h5>
					
					  <p class="card-text">

						<table class="table table-borderless table-sm">
							<thead>		 
							 <tr>
								<th class="border-1 bg-warning text-white">PRESUPUESTO DE RECAUDO</th>
								<th class="border-1 bg-warning text-white mes_selected"></th>
								<th class="border-1 bg-warning text-white">PRE ANT</th>
								<th class="border-1 bg-warning text-white">DIF</th>
								<th class="border-1 bg-warning text-white">VARIACION</th>		
							 </tr>
							</thead>
							<tbody>
								<tr>
									<td>VALOR PRESUPUESTO</td>
									<td id="vlr_presupuesto_cartagena"></td>
									<td id="vlr_presupuesto_cartagena_ant"></td>
									<td id="vlr_dif_presupuesto_cartagena"></td>
									<td id="var_presupuesto_cartagena"></td>
								</tr>
								<tr>
									<td>VALOR RECAUDO</td>
									<td id="vlr_recaudo_cartagena"></td>
									<td id="vlr_recaudo_cartagena_ant"></td>
									<td id="vlr_dif_recaudo_cartagena"></td>
									<td id="var_recaudo_cartagena"></td>
								</tr>
								<tr>
									<td>CUMPLIMIENTO RECAUDO</td>
									<td id="vlr_cumplimiento_cartagena" colspan="4"></td>
								</tr>
								<tr>
									<td class="alert-warning"><b>VALOR RECAUDO REAL</b></td>
									<td id="vlr_recaudo_real_cartagena" class="alert-warning"></td>
									<td id="vlr_recaudo_real_cartagena_ant" class="alert-warning "></td>
									<td id="vlr_dif_recaudo_real_cartagena" class="alert-warning "></td>
									<td id="var_recaudo_real_cartagena" class="alert-warning "></td>
								</tr>
								<tr>
									<td class="alert-warning"><b>CUMPLIMIENTO RECAUDO REAL</b></td>
									<td id="vlr_cumplimiento_real_cartagena" class="alert-warning" colspan="4"></td>
								</tr>
								<tr>
									<td>PROM. VENTA AÑO</td>
									<td id="prom_venta_cart" colspan="4">$0</td>
								</tr>
							</tbody>

						</table>

					  </p>			
			
				</div>
			</div>	
		</td>
		<td  width="50%">
			
			<div class="row">
				
				<div class="col-sm-12 col-md-12 col-lg-12">
				  
				  <h5 class="card-title">MEDELLIN</h5>
						  <p class="card-text">

							<table class="table table-borderless table-sm">
								<thead>		 
								 <tr>
									<th class="border-1 bg-info text-white">PRESUPUESTO DE RECAUDO</th>
									<th class="border-1 bg-info text-white mes_selected"></th>
									<th class="border-1 bg-info text-white">PRE ANT</th>
									<th class="border-1 bg-info text-white">DIF</th>
									<th class="border-1 bg-info text-white">VARIACION</th>	
								 </tr>
								</thead>
								<tbody>
									<tr>
										<td>VALOR PRESUPUESTO</td>
										<td id="vlr_presupuesto_medellin"></td>
										<td id="vlr_presupuesto_medellin_ant"></td>
										<td id="vlr_dif_presupuesto_medellin"></td>
										<td id="var_presupuesto_medellin"></td>
									</tr>
									<tr>
										<td>VALOR RECAUDO</td>
										<td id="vlr_recaudo_medellin"></td>
										<td id="vlr_recaudo_medellin_ant"></td>
										<td id="vlr_dif_recaudo_medellin"></td>
										<td id="var_recaudo_medellin"></td>
									</tr>
									<tr>
										<td>CUMPLIMIENTO RECAUDO</td>
										<td id="vlr_cumplimiento_medellin" colspan="4"></td>
									</tr>
									<tr>
										<td  class="alert-info"><b>VALOR RECAUDO REAL</b></td>
										<td  class="alert-info" id="vlr_recaudo_real_medellin"></td>
										<td id="vlr_recaudo_real_medellin_ant" class="alert-info "></td>
										<td id="vlr_dif_recaudo_real_medellin" class="alert-info "></td>
										<td id="var_recaudo_real_medellin" class="alert-info "></td>
									</tr>
									<tr>
										<td class="alert-info   "><b>CUMPLIMIENTO RECAUDO REAL</b></td>
										<td class="alert-info   " id="vlr_cumplimiento_real_medellin" colspan="4"></td>
									</tr>
									<tr>
										<td>PROM. VENTA AÑO</td>
										<td id="prom_venta_med" colspan="4">$0</td>
									</tr>
								</tbody>

							</table>

						  </p> 
				
				</div>
				<div class="col-sm-12 col-md-12 col-lg-12">
			
				  <h5 class="card-title">BOGOTA</h5>
					  <p class="card-text">

						<table class="table table-borderless table-sm">
							<thead>		 
							 <tr>
									<th class="border-1 bg-info text-white">PRESUPUESTO DE RECAUDO</th>
									<th class="border-1 bg-info text-white mes_selected"></th>
									<th class="border-1 bg-info text-white">PRE ANT</th>
									<th class="border-1 bg-info text-white">DIF</th>
									<th class="border-1 bg-info text-white">VARIACION</th>	
							 </tr>
							</thead>
								<tbody>
									<tr>
										<td>VALOR PRESUPUESTO</td>
										<td id="vlr_presupuesto_bogota"></td>
										<td id="vlr_presupuesto_bogota_ant"></td>
										<td id="vlr_dif_presupuesto_bogota"></td>
										<td id="var_presupuesto_bogota"></td>
									</tr>
									<tr>
										<td>VALOR RECAUDO</td>
										<td id="vlr_recaudo_bogota"></td>
										<td id="vlr_recaudo_bogota_ant"></td>
										<td id="vlr_dif_recaudo_bogota"></td>
										<td id="var_recaudo_bogota"></td>
									</tr>
									<tr>
										<td>CUMPLIMIENTO RECAUDO</td>
										<td id="vlr_cumplimiento_bogota" colspan="4"></td>
									</tr>
									<tr>
										<td  class="alert-info"><b>VALOR RECAUDO REAL</b></td>
										<td  class="alert-info" id="vlr_recaudo_real_bogota"></td>
										<td id="vlr_recaudo_real_bogota_ant" class="alert-info "></td>
										<td id="vlr_dif_recaudo_real_bogota" class="alert-info "></td>
										<td id="var_recaudo_real_bogota" class="alert-info "></td>
									</tr>
									<tr>
										<td class="alert-info   "><b>CUMPLIMIENTO RECAUDO REAL</b></td>
										<td class="alert-info   " id="vlr_cumplimiento_real_bogota" colspan="4"></td>
									</tr>
									<tr>
										<td>PROM. VENTA AÑO</td>
										<td id="prom_venta_bog" colspan="4">$0</td>
									</tr>
								</tbody>

						</table>

					  </p>
				</div>
				<div class="col-sm-12 col-md-12 col-lg-12">
				  <h5 class="card-title">CALI</h5>
				  <p class="card-text">
					<table class="table table-borderless table-sm">
						<thead>		 
						 <tr>
									<th class="border-1 bg-info text-white">PRESUPUESTO DE RECAUDO</th>
									<th class="border-1 bg-info text-white mes_selected"></th>
									<th class="border-1 bg-info text-white">PRE ANT</th>
									<th class="border-1 bg-info text-white">DIF</th>
									<th class="border-1 bg-info text-white">VARIACION</th>	
						 </tr>
						</thead>
								<tbody>
									<tr>
										<td>VALOR PRESUPUESTO</td>
										<td id="vlr_presupuesto_cali"></td>
										<td id="vlr_presupuesto_cali_ant"></td>
										<td id="vlr_dif_presupuesto_cali"></td>
										<td id="var_presupuesto_cali"></td>
									</tr>
									<tr>
										<td>VALOR RECAUDO</td>
										<td id="vlr_recaudo_cali"></td>
										<td id="vlr_recaudo_cali_ant"></td>
										<td id="vlr_dif_recaudo_cali"></td>
										<td id="var_recaudo_cali"></td>
									</tr>
									<tr>
										<td>CUMPLIMIENTO RECAUDO</td>
										<td id="vlr_cumplimiento_cali" colspan="4"></td>
									</tr>
									<tr>
										<td  class="alert-info"><b>VALOR RECAUDO REAL</b></td>
										<td  class="alert-info" id="vlr_recaudo_real_cali"></td>
										<td id="vlr_recaudo_real_cali_ant" class="alert-info "></td>
										<td id="vlr_dif_recaudo_real_cali" class="alert-info "></td>
										<td id="var_recaudo_real_cali" class="alert-info "></td>
									</tr>
									<tr>
										<td class="alert-info   "><b>CUMPLIMIENTO RECAUDO REAL</b></td>
										<td class="alert-info   " id="vlr_cumplimiento_real_cali" colspan="4"></td>
									</tr>
									<tr>
									  <td>PROM. VENTA AÑO</td>
									  <td id="prom_venta_cal" colspan="4">$0</td>
								   </tr>
								</tbody>
					</table>
				  </p>
				</div>
	
				<div class="col-sm-12 col-md-12 col-lg-12">
				  <h5 class="card-title">BARRANQUILLA</h5>
				  <p class="card-text">
					<table class="table table-borderless table-sm">
						<thead>		 
						 <tr>
									<th class="border-1 bg-info text-white">PRESUPUESTO DE RECAUDO</th>
									<th class="border-1 bg-info text-white mes_selected"></th>
									<th class="border-1 bg-info text-white">PRE ANT</th>
									<th class="border-1 bg-info text-white">DIF</th>
									<th class="border-1 bg-info text-white">VARIACION</th>	
						 </tr>
						</thead>
								<tbody>
									<tr>
										<td>VALOR PRESUPUESTO</td>
										<td id="vlr_presupuesto_barranquilla"></td>
										<td id="vlr_presupuesto_barranquilla_ant"></td>
										<td id="vlr_dif_presupuesto_barranquilla"></td>
										<td id="var_presupuesto_barranquilla"></td>
									</tr>
									<tr>
										<td>VALOR RECAUDO</td>
										<td id="vlr_recaudo_barranquilla"></td>
										<td id="vlr_recaudo_barranquilla_ant"></td>
										<td id="vlr_dif_recaudo_barranquilla"></td>
										<td id="var_recaudo_barranquilla"></td>
									</tr>
									<tr>
										<td>CUMPLIMIENTO RECAUDO</td>
										<td id="vlr_cumplimiento_barranquilla" colspan="4"></td>
									</tr>
									<tr>
										<td  class="alert-info"><b>VALOR RECAUDO REAL</b></td>
										<td  class="alert-info" id="vlr_recaudo_real_barranquilla"></td>
										<td id="vlr_recaudo_real_barranquilla_ant" class="alert-info "></td>
										<td id="vlr_dif_recaudo_real_barranquilla" class="alert-info "></td>
										<td id="var_recaudo_real_barranquilla" class="alert-info "></td>
									</tr>
									<tr>
										<td class="alert-info   "><b>CUMPLIMIENTO RECAUDO REAL</b></td>
										<td class="alert-info   " id="vlr_cumplimiento_real_barranquilla" colspan="4"></td>
									</tr>
									<tr>
									  <td>PROM. VENTA AÑO</td>
									  <td id="prom_venta_bar" colspan="4">$0</td>
								   </tr>
								</tbody>
					</table>
				  </p>
				</div>
				
			</div>
	
		</td>
	</tr>
	<tr>
		<td><div class="alert alert-warning text-center"><b>CUMPLIMIENTOS</b></div></td>
		<td><div class="alert-info p-3 text-center"><b>CUMPLIMIENTOS</b></div></td>
	</tr>
	<tr>
		<td valign="top">
		
			<div class="row">
				
				<div class="col-sm-12 col-md-12 col-lg-12 ">
					<div class="spinner-border text-info spinner_cumplimientos_1100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
				 <table class="table table-sm table_cumplimientos_1100 table-bordered">
					<thead  class="bg-light">
						<tr>
							<th colspan="5">MONTERIA</th>
						</tr>
						<tr>
							<th>CUMPLIMIENTO POR ZONAS</th>
							<th>VALOR</th>
							<th>CANTIDAD</th>
							<th>PARTICIPACION%</th>
							<th>VARIACION%</th>
						</tr>
					</thead>
					<tbody>

						<tr>
							<td>CANTIDAD DE ZONAS QUE CUMPLIERON</td>
							<td id="vlr_zonas_cumplidas_mont"></td>
							<td id="cant_zonas_cumplidas_mont" 		class="text-center"></td>
							<td id="part_zonas_cumplidas_mont" 		class="text-center"></td>
							<td id="variacion_zonas_cumplidas_mont" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS ENTRE EL 90% Y 99.99%</td>
							<td id="vlr_zonas_cumplidas_9_99_mont"></td>
							<td id="cant_zonas_cumplidas_9_99_mont" 		class="text-center"></td>
							<td id="part_zonas_cumplidas_9_99_mont" 		class="text-center"></td>
							<td id="variacion_zonas_cumplidas_9_99_mont"	class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS DE MENOS DEL 90%</td>
							<td id="vlr_zonas_cumplidas_m_90_mont"></td>
							<td id="cant_zonas_cumplidas_m_90_mont" 		class="text-center"></td>
							<td id="part_zonas_cumplidas_m_90_mont" 		class="text-center"></td>
							<td id="variacion_zonas_cumplidas_m_90_mont" 	class="text-center"></td>
						</tr>
						<tr>
							<td><b>TOTAL ZONAS</b></td>
							<td id="vlr_total_zonas_mont"></td>
							<td id="cant_total_zonas_mont" class="text-center"></td>
							<td id="part_total_zonas_mont" class="text-center"></td>
							<td></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS QUE PARTICIPAN CON EL 50% DEL VALOR RECAUDADO</td>
							<td id="vlr_zonas_cumplidas_50_mont"></td>
							<td id="cant_zonas_cumplidas_50_mont" 		class="text-center"></td>
							<td id="part_zonas_cumplidas_50_mont" 		class="text-center"></td>
							<td id="variacion_zonas_cumplidas_50_mont"  class="text-center"></td>
						</tr>
					</tbody>
				</table>			
				</div>
				<div class="col-sm-12 col-md-12 col-lg-12 ">
				
				  <table class="table table-sm table_cumplimientos_1200 table-bordered" width="100%">
					<thead class="bg-light p-2">
						<tr>
							<th colspan="5">CARTAGENA</th>
						</tr>
						<tr>
							<th>CUMPLIMIENTO POR ZONAS</th>
							<th>VALOR</th>
							<th>CANTIDAD</th>
							<th>PARTICIPACION%</th>
							<th>VARIACION%</th>
						</tr>
					</thead>
					<tbody>
						<tr></tr>

						<tr>
							<td>CANTIDAD DE ZONAS QUE CUMPLIERON</td>
							<td id="vlr_zonas_cumplidas_cart"></td>
							<td id="cant_zonas_cumplidas_cart" class="text-center"></td>
							<td id="part_zonas_cumplidas_cart" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_cart"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS ENTRE EL 90% y 99.99%</td>
							<td id="vlr_zonas_cumplidas_9_99_cart"></td>
							<td id="cant_zonas_cumplidas_9_99_cart" class="text-center"></td>
							<td id="part_zonas_cumplidas_9_99_cart" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_9_99_cart"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS DE MENOS DEL 90%</td>
							<td id="vlr_zonas_cumplidas_m_90_cart"></td>
							<td id="cant_zonas_cumplidas_m_90_cart" class="text-center"></td>
							<td id="part_zonas_cumplidas_m_90_cart" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_m_90_cart"></td>
						</tr>
						<tr>
							<td><b>TOTAL ZONAS</b></td>
							<td id="vlr_total_zonas_cart"></td>
							<td id="cant_total_zonas_cart" class="text-center"></td>
							<td id="part_total_zonas_cart" class="text-center"></td>
							<td></td>

						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS QUE PARTICIPAN CON EL 50% DEL VALOR RECAUDADO</td>
							<td id="vlr_zonas_cumplidas_50_cart"></td>
							<td id="cant_zonas_cumplidas_50_cart" class="text-center"></td>
							<td id="part_zonas_cumplidas_50_cart" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_50_cart"> </td>
						</tr>
					</tbody>
				</table>
				
				</div>
			</div>
		
		</td>
		<td valign="top">
		
			<div class="row">
			
				<div class="col-sm-12 col-md-12 col-lg-12">
				   <div class="spinner-border text-info spinner_cumplimientos_2100" style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
				  <table class="table table-sm table_cumplimientos_2100 table-bordered">
					<thead  class="bg-light">
						<tr>
							<th colspan="5">MEDELLIN</th>
						</tr>
						<tr>
							<th>CUMPLIMIENTO POR ZONAS</th>
							<th>VALOR</th>
							<th>CANTIDAD</th>
							<th>PARTICIPACION%</th>
							<th>VARIACION%</th>
						</tr>
					</thead>
					<tbody>

						<tr>
							<td>CANTIDAD DE ZONAS QUE CUMPLIERON</td>
							<td id="vlr_zonas_cumplidas_med"></td>
							<td id="cant_zonas_cumplidas_med" class="text-center"></td>
							<td id="part_zonas_cumplidas_med" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_med"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS ENTRE EL 90% y 99.99%</td>
							<td id="vlr_zonas_cumplidas_9_99_med"></td>
							<td id="cant_zonas_cumplidas_9_99_med" class="text-center"></td>
							<td id="part_zonas_cumplidas_9_99_med" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_9_99_med" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS DE MENOS DEL 90%</td>
							<td id="vlr_zonas_cumplidas_m_90_med"></td>
							<td id="cant_zonas_cumplidas_m_90_med" class="text-center"></td>
							<td id="part_zonas_cumplidas_m_90_med" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_m_90_med" class="text-center"></td>
						</tr>
						<tr>
							<td><b>TOTAL ZONAS</b></td>
							<td id="vlr_zonas_total_med"></td>
							<td id="cant_zonas_total_med" class="text-center"></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS QUE PARTICIPAN CON EL 50% DEL VALOR RECAUDADO</td>
							<td id="vlr_zonas_cumplidas_50_med"></td>
							<td id="cant_zonas_cumplidas_50_med" class="text-center"></td>
							<td id="part_zonas_cumplidas_50_med" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_50_med" class="text-center"></td>
						</tr>
					</tbody>
				 </table>
				
				</div>
				<div class="col-sm-12 col-md-12 col-lg-12">
				  <div class="spinner-border text-info spinner_cumplimientos_2200" id="" style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
				  <table class="table table-sm table_cumplimientos_2200 table-bordered" width="100%">
					<thead  class="bg-light">
						<tr>
							<th colspan="5">BOGOTA</th>
						</tr>
						<tr>
							<th>CUMPLIMIENTO POR ZONAS</th>
							<th>VALOR</th>
							<th>CANTIDAD</th>
							<th>PARTICIPACION%</th>
							<th>VARIACION%</th>
						</tr>
					</thead>
					<tbody>

						<tr>
							<td>CANTIDAD DE ZONAS QUE CUMPLIERON</td>
							<td id="vlr_zonas_cumplidas_bog"></td>
							<td id="cant_zonas_cumplidas_bog" class="text-center"></td>
							<td id="part_zonas_cumplidas_bog" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_bog" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS ENTRE EL 90% y 99.00%</td>
							<td id="vlr_zonas_cumplidas_9_99_bog"></td>
							<td id="cant_zonas_cumplidas_9_99_bog" class="text-center"></td>
							<td id="part_zonas_cumplidas_9_99_bog" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_9_99_bog" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS DE MENOS DEL 90%</td>
							<td id="vlr_zonas_cumplidas_m_90_bog"></td>
							<td id="cant_zonas_cumplidas_m_90_bog" class="text-center"></td>
							<td id="part_zonas_cumplidas_m_90_bog" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_m_90_bog" class="text-center"></td>
						</tr>
						<tr>
							<td><b>TOTAL ZONAS</b></td>
							<td id="vlr_zonas_total_bog"></td>
							<td id="cant_zonas_total_bog" class="text-center"></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS QUE PARTICIPAN CON EL 50% DEL VALOR RECAUDADO</td>
							<td id="vlr_zonas_cumplidas_50_bog"></td>
							<td id="cant_zonas_cumplidas_50_bog" class="text-center"></td>
							<td id="part_zonas_cumplidas_50_bog" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_50_bog" class="text-center"></td>
						</tr>
					</tbody>
				  </table>
				
				</div>
				<div class="col-sm-12 col-md-12 col-lg-12">
				  <div class="spinner-border text-info spinner_cumplimientos_2300"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
				  <table class="table table-sm table_cumplimientos_2300 table-bordered" width="100%">

					<thead  class="bg-light">
						<tr>
							<th colspan="5">CALI</th>
						</tr>
						<tr>
							<th>CUMPLIMIENTO POR ZONAS</th>
							<th>VALOR</th>
							<th>CANTIDAD</th>
							<th>PARTICIPACION%</th>
							<th>VARIACION%</th>
						</tr>
					</thead>
					<tbody>

						<tr>
							<td>CANTIDAD DE ZONAS QUE CUMPLIERON</td>
							<td id="vlr_zonas_cumplidas_cal"></td>
							<td id="cant_zonas_cumplidas_cal" class="text-center"></td>
							<td id="part_zonas_cumplidas_cal" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_cal" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS ENTRE EL 90% Y EL 99.99%</td>
							<td id="vlr_zonas_cumplidas_9_99_cal"></td>
							<td id="cant_zonas_cumplidas_9_99_cal" class="text-center"></td>
							<td id="part_zonas_cumplidas_9_99_cal" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_9_99_cal" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS DE MENOS DEL 90%</td>
							<td id="vlr_zonas_cumplidas_m_90_cal"></td>
							<td id="cant_zonas_cumplidas_m_90_cal" class="text-center"></td>
							<td id="part_zonas_cumplidas_m_90_cal" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_m_90_cal" class="text-center"></td>
						</tr>
						<tr>
							<td><b>TOTAL ZONAS</b></td>
							<td id="vlr_zonas_total_cal"></td>
							<td id="cant_zonas_total_cal" class="text-center"></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS QUE PARTICIPAN CON EL 50% DEL VALOR RECAUDADO</td>
							<td id="vlr_zonas_cumplidas_50_cal"></td>
							<td id="cant_zonas_cumplidas_50_cal" class="text-center"></td>
							<td id="part_zonas_cumplidas_50_cal" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_50_cal" class="text-center"></td>
						</tr>
					</tbody>
				  </table>
				</div>
				
				<div class="col-sm-12 col-md-12 col-lg-12">
				  <div class="spinner-border text-info spinner_cumplimientos_2400"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
				  <table class="table table-sm table_cumplimientos_2400 table-bordered" width="100%">

					<thead  class="bg-light">
						<tr>
							<th colspan="5">BARRANQUILLA</th>
						</tr>
						<tr>
							<th>CUMPLIMIENTO POR ZONAS</th>
							<th>VALOR</th>
							<th>CANTIDAD</th>
							<th>PARTICIPACION%</th>
							<th>VARIACION%</th>
						</tr>
					</thead>
					<tbody>

						<tr>
							<td>CANTIDAD DE ZONAS QUE CUMPLIERON</td>
							<td id="vlr_zonas_cumplidas_bar"></td>
							<td id="cant_zonas_cumplidas_bar" class="text-center"></td>
							<td id="part_zonas_cumplidas_bar" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_bar" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS ENTRE EL 90% Y EL 99.99%</td>
							<td id="vlr_zonas_cumplidas_9_99_bar"></td>
							<td id="cant_zonas_cumplidas_9_99_bar" class="text-center"></td>
							<td id="part_zonas_cumplidas_9_99_bar" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_9_99_bar" class="text-center"></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS DE MENOS DEL 90%</td>
							<td id="vlr_zonas_cumplidas_m_90_bar"></td>
							<td id="cant_zonas_cumplidas_m_90_bar" class="text-center"></td>
							<td id="part_zonas_cumplidas_m_90_bar" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_m_90_bar" class="text-center"></td>
						</tr>
						<tr>
							<td><b>TOTAL ZONAS</b></td>
							<td id="vlr_zonas_total_bar"></td>
							<td id="cant_zonas_total_bar" class="text-center"></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>CANTIDAD DE ZONAS QUE PARTICIPAN CON EL 50% DEL VALOR RECAUDADO</td>
							<td id="vlr_zonas_cumplidas_50_bar"></td>
							<td id="cant_zonas_cumplidas_50_bar" class="text-center"></td>
							<td id="part_zonas_cumplidas_50_bar" class="text-center"></td>
							<td id="variacion_zonas_cumplidas_50_bar" class="text-center"></td>
						</tr>
					</tbody>
				  </table>
				</div>
				
			</div>
		
		</td>
		</tr>
		
		<tr>
			<td><div class="alert alert-warning text-center"><b>PARTICIPACION</b></div></td>
			<td><div class="alert alert-info text-center"><b>PARTICIPACION</b></div></td>
		</tr>

		<tr>
			<td valign="top">
				
			  <div class="row">
				  <div class="col-sm-12 col-md-12 col-lg-12">
				     <div class="spinner-border text-info spinner_participacion_1100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					 
					<table class="table table-sm table_participacion_1100 table-bordered" width="100%">
					<thead>
						<tr>
							<th colspan="4">MONTERIA</th>
						</tr>
						<tr>
							<th>PARTICIPACION DE CARTERA TOTAL</th>
							<th>VALOR</th>
							<th>PARTICIPACION</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>VALOR TOTAL </td>
							<td id="vlr_cartera_total_mont"></td>
							<td></td>
						</tr>
						<tr>
							<td>CORRIENTE </td>
							<td id="vlr_cartera_corriente_mont"></td>
							<td id="pcj_participacion_corriente_mont" class="text-center"></td>
						</tr>
						<tr>
							<td>0 A 30 DIAS </td>
							<td id="vlr_cartera_1_30_mont"></td>
							<td id="pcj_participacion_1_30_mont" class="text-center"></td>
						</tr>
						<tr>
							<td>31 A 60 DIAS </td>
							<td id="vlr_cartera_31_60_mont"></td>
							<td id="pcj_participacion_31_60_mont" class="text-center"></td>
						</tr>
						<tr>
							<td>61 A 90 DIAS </td>
							<td id="vlr_cartera_61_90_mont"></td>
							<td id="pcj_participacion_61_90_mont" class="text-center" ></td>
						</tr>
						<tr>
							<td>91 A 120 DIAS </td>
							<td id="vlr_cartera_91_120_mont"></td>
							<td id="pcj_participacion_91_120_mont"  class="text-center"></td>
						</tr>
						<tr>
							<td>A MAS DE  120 DIAS </td>
							<td id="vlr_cartera_m_120_mont"></td>
							<td id="pcj_participacion_m_120_mont"  class="text-center"></td>
						</tr>
						<tr>
							<td>DIAS DE CARTERA</td>
							<td id="dias_cartera_mont"></td>
						</tr>
					</tbody>
				</table>				 
					  
				</div>
				<div class="col-sm-12 col-md-12 col-lg-12">
					<div class="spinner-border text-info spinner_participacion_1200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					
				  <table class="table table-sm table_participacion_1200 table-bordered" width="100%">
					<thead>
						<tr>
							<th colspan="4">CARTAGENA</th>
						</tr>
						<tr>
							<th>PARTICIPACION DE CARTERA TOTAL</th>
							<th>VALOR</th>
							<th>PARTICIPACION</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>VALOR TOTAL </td>
							<td id="vlr_cartera_total_cart"></td>
							<td ></td>
						</tr>
						<tr>
							<td>CORRIENTE </td>
							<td id="vlr_cartera_corriente_cart"></td>
							<td id="pcj_participacion_corriente_cart"  class="text-center"></td>
						</tr>
						<tr>
							<td>0 A 30 DIAS </td>
							<td id="vlr_cartera_1_30_cart"></td>
							<td id="pcj_participacion_1_30_cart"  class="text-center"></td>
						
						</tr>
						<tr>
							<td>31 A 60 DIAS </td>
							<td id="vlr_cartera_31_60_cart"></td>
							<td id="pcj_participacion_31_60_cart"  class="text-center"></td>
						</tr>
						<tr>
							<td>61 A 90 DIAS </td>
							<td id="vlr_cartera_61_90_cart"></td>
							<td id="pcj_participacion_61_90_cart"  class="text-center"></td>
						</tr>
						<tr>
							<td>91 A 120 DIAS </td>
							<td id="vlr_cartera_91_120_cart"></td>
							<td id="pcj_participacion_91_120_cart"  class="text-center"></td>
						</tr>
						<tr>
							<td>A MAS DE  120 DIAS </td>
							<td id="vlr_cartera_m_120_cart"></td>
							<td id="pcj_participacion_m_120_cart"  class="text-center"></td>
						</tr>
						<tr>
							<td>DIAS DE CARTERA</td>
							<td id="dias_cartera_cart"></td>
						</tr>
					</tbody>
				</table>
				  
				</div>
			  </div>
			</td>
			<td>
				<div class="row">
					
					<div class="col-sm-12 col-md-12 col-lg-6">
					
					  <div class="spinner-border text-info spinner_participacion_2100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					<table class="table table-sm table_participacion_2100 table-bordered" width="100%">
						<thead class="bg-light">
							<tr>
								<th colspan="4">MEDELLIN</th>
							</tr>
							<tr>
								<th>PARTICIPACION DE CARTERA TOTAL</th>
								<th>VALOR</th>
								<th>PARTICIPACION</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>VALOR TOTAL </td>
								<td id="vlr_cartera_total_med"></td>
								<td ></td>
							</tr>
							<tr>
								<td>CORRIENTE </td>
								<td id="vlr_cartera_corriente_med"></td>
								<td id="pcj_participacion_corriente_med" class="text-center"></td>
							</tr>
							<tr>
								<td>0 A 30 DIAS </td>
								<td id="vlr_cartera_1_30_med"></td>
								<td id="pcj_participacion_1_30_med" class="text-center"></td>
							</tr>
							<tr>
								<td>31 A 60 DIAS </td>
								<td id="vlr_cartera_31_60_med"></td>
								<td id="pcj_participacion_31_60_med" class="text-center"></td>
							</tr>
							<tr>
								<td>61 A 90 DIAS </td>
								<td id="vlr_cartera_61_90_med"></td>
								<td id="pcj_participacion_61_90_med" class="text-center"></td>
							</tr>
							<tr>
								<td>91 A 120 DIAS </td>
								<td id="vlr_cartera_91_120_med"></td>
								<td id="pcj_participacion_91_120_med" class="text-center"></td>
							</tr>
							<tr>
								<td>A MAS DE  120 DIAS </td>
								<td id="vlr_cartera_m_120_med"></td>
								<td id="pcj_participacion_m_120_med"  class="text-center"></td>
							</tr>
							<tr>
								<td>DIAS DE CARTERA</td>
								<td id="dias_cartera_med"></td>
							</tr>
						</tbody>
					</table>	
						
				 </div>
				 <div class="col-sm-12 col-md-12 col-lg-6">
					 <div class="spinner-border text-info spinner_participacion_2200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					 
					<table class="table table-sm table_participacion_2200 table-bordered" width="100%">
						<thead class="bg-light">
							<tr>
								<th colspan="4">BOGOTA</th>
							</tr>
							<tr>
								<th>PARTICIPACION DE CARTERA TOTAL</th>
								<th>VALOR</th>
								<th>PARTICIPACION</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>VALOR TOTAL </td>
								<td id="vlr_cartera_total_bog"></td>
								<td ></td>
							</tr>
							<tr>
								<td>CORRIENTE </td>
								<td id="vlr_cartera_corriente_bog"></td>
								<td id="pcj_participacion_corriente_bog" class="text-center"></td>

							</tr>
							<tr>
								<td>0 A 30 DIAS </td>
								<td id="vlr_cartera_1_30_bog"></td>
								<td id="pcj_participacion_1_30_bog" class="text-center"></td>

							</tr>
							<tr>
								<td>31 A 60 DIAS </td>
								<td id="vlr_cartera_31_60_bog"></td>
								<td id="pcj_participacion_31_60_bog" class="text-center"></td>

							</tr>
							<tr>
								<td>61 A 90 DIAS </td>
								<td id="vlr_cartera_61_90_bog"></td>
								<td id="pcj_participacion_61_90_bog" class="text-center"></td>

							</tr>
							<tr>
								<td>91 A 120 DIAS </td>
								<td id="vlr_cartera_91_120_bog"></td>
								<td id="pcj_participacion_91_120_bog" class="text-center"></td>

							</tr>
							<tr>
								<td>A MAS DE  120 DIAS </td>
								<td id="vlr_cartera_m_120_bog"></td>
								<td id="pcj_participacion_m_120_bog"  class="text-center"></td>
							</tr>
							<tr>
							 <td>DIAS DE CARTERA</td>
							 <td id="dias_cartera_bog"></td>
						   </tr>
						</tbody>
					</table>						 
					 
				 </div>
					
				 <div class="col-sm-12 col-md-12 col-lg-12">

					<div class="spinner-border text-info spinner_participacion_2300"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					<table class="table table-sm table_participacion_2300 table-bordered" width="100%">
						<thead class="bg-light">
							<tr>
								<th colspan="4">CALI</th>
							</tr>
							<tr>
								<th>PARTICIPACION DE CARTERA TOTAL</th>
								<th>VALOR</th>
								<th>PARTICIPACION</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>VALOR TOTAL </td>
								<td id="vlr_cartera_total_cal"></td>
							</tr>
							<tr>
								<td>CORRIENTE </td>
								<td id="vlr_cartera_corriente_cal"></td>
								<td id="pcj_participacion_corriente_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>0 A 30 DIAS </td>
								<td id="vlr_cartera_1_30_cal"> </td>
								<td id="pcj_participacion_1_30_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>31 A 60 DIAS </td>
								<td id="vlr_cartera_31_60_cal"></td>
								<td id="pcj_participacion_31_60_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>61 A 90 DIAS </td>
								<td id="vlr_cartera_61_90_cal"></td>
								<td id="pcj_participacion_61_90_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>91 A 120 DIAS </td>
								<td id="vlr_cartera_91_120_cal"></td>
								<td id="pcj_participacion_91_120_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>A MAS DE  120 DIAS </td>
								<td id="vlr_cartera_m_120_cal"></td>
								<td id="pcj_participacion_m_120_cal"  class="text-center"></td>
							</tr>
							<tr>
							   <td>DIAS DE CARTERA</td>
							   <td id="dias_cartera_cal"></td>
						   </tr>
						</tbody>
					</table>					 
					 
				 </div>
					
				 <div class="col-sm-12 col-md-12 col-lg-12">

					<div class="spinner-border text-info spinner_participacion_2400"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					<table class="table table-sm table_participacion_2400 table-bordered" width="100%">
						<thead class="bg-light">
							<tr>
								<th colspan="4">BARRANQUILLA</th>
							</tr>
							<tr>
								<th>PARTICIPACION DE CARTERA TOTAL</th>
								<th>VALOR</th>
								<th>PARTICIPACION</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>VALOR TOTAL </td>
								<td id="vlr_cartera_total_bar"></td>
							</tr>
							<tr>
								<td>CORRIENTE </td>
								<td id="vlr_cartera_corriente_bar"></td>
								<td id="pcj_participacion_corriente_bar" class="text-center"></td>
							</tr>
							<tr>
								<td>0 A 30 DIAS </td>
								<td id="vlr_cartera_1_30_bar"> </td>
								<td id="pcj_participacion_1_30_bar" class="text-center"></td>
							</tr>
							<tr>
								<td>31 A 60 DIAS </td>
								<td id="vlr_cartera_31_60_bar"></td>
								<td id="pcj_participacion_31_60_bar" class="text-center"></td>
							</tr>
							<tr>
								<td>61 A 90 DIAS </td>
								<td id="vlr_cartera_61_90_bar"></td>
								<td id="pcj_participacion_61_90_bar" class="text-center"></td>
							</tr>
							<tr>
								<td>91 A 120 DIAS </td>
								<td id="vlr_cartera_91_120_bar"></td>
								<td id="pcj_participacion_91_120_bar" class="text-center"></td>
							</tr>
							<tr>
								<td>A MAS DE  120 DIAS </td>
								<td id="vlr_cartera_m_120_bar"></td>
								<td id="pcj_participacion_m_120_bar"  class="text-center"></td>
							</tr>
							<tr>
							  <td>DIAS DE CARTERA</td>
							  <td id="dias_cartera_bar"></td>
						    </tr>
						</tbody>
					</table>					 
					 
				 </div>
				
			  </div>
			</td>
		</tr>
		<tr>
		   	<td><div class="alert alert-warning text-center"><b>CLIENTES Y VENCIMIENTOS</b></div></td>
			<td><div class="alert alert-info text-center"><b>CLIENTES Y VENCIMIENTOS</b></div></td>
		</tr>
		<tr>
			<td valign="top">
				<div class="row">
					<div class="col-sm-12 col-md-12 col-lg-12">
						 <div class="spinner-border text-info spinner_vencimientos_1100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_vencimientos_1100 table-bordered" width="100%">
							<thead>
								<tr>
									<th colspan="4">MONTERIA</th>
								</tr>
								<tr>
									<th></th>
									<th>VALOR</th>
									<th>CANTIDAD</th>
									<th>PARTICIPACION</th>
								</tr>
								<tr>
									<td>CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR</td>
									<td id="vlr_clientes_61_120_mont"></td>
									<td id="n_clientes_61_120_mont" class="text-center"></td>
									<td></td>
								</tr>
								<tr>
									<td>CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR</td>
									<td id="vlr_clientes_m_120_mont"></td>
									<td id="n_clientes_m_120_mont" class="text-center"></td>
									<td></td>
								</tr>						
								<tr>
									<td>CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS</td>
									<td id="vlr_zonas_10_120_mont"></td>
									<td id="n_zonas_10_120_mont" class="text-center"></td>
									<td></td>
								</tr>
							</thead>
						</table>
						
					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="spinner-border text-info spinner_vencimientos_1200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>	
						<table class="table table-sm table_vencimientos_1200 table-bordered" width="100%">
							<thead>
								<tr>
									<th colspan="4">CARTAGENA</th>
								</tr>
								<tr>
									<th></th>
									<th>VALOR</th>
									<th>CANTIDAD</th>
									<th>PARTICIPACION</th>
								</tr>
								<tr>
									<td>CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR</td>
									<td id="vlr_clientes_61_120_cart"></td>
									<td id="n_clientes_61_120_cart" class="text-center"></td>
									<td></td>
								</tr>
								<tr>
									<td>CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR</td>
									<td id="vlr_clientes_m_120_cart"></td>
									<td id="n_clientes_m_120_cart" class="text-center"></td>
									<td></td>
								</tr>						
								<tr>
									<td>CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS</td>
									<td id="vlr_zonas_10_120_cart"></td>
									<td id="n_zonas_10_120_cart" class="text-center"></td>
									<td></td>
								</tr>
							</thead>
						</table>
					
					</div>
				</div>
			</td>
			<td>
			
				<div class="row">
					
					<div class="col-sm-12 col-md-12 col-lg-12">
					  <div class="spinner-border text-info spinner_vencimientos_2100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					<table class="table table-sm table_vencimientos_2100 table-bordered">
						<thead>
							<tr>
								<th colspan="4">MEDELLIN</th>
							</tr>
							<tr>
								<th></th>
								<th>VALOR</th>
								<th>CANTIDAD</th>
								<th>PARTICIPACION</th>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR</td>
								<td id="vlr_clientes_61_120_med"></td>
								<td id="n_clientes_61_120_med" class="text-center"></td>
								<td></td>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR</td>
								<td id="vlr_clientes_m_120_med"></td>
								<td id="n_clientes_m_120_med" class="text-center"></td>
								<td></td>
							</tr>						
							<tr>
								<td>CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS</td>
								<td id="vlr_zonas_10_120_med"></td>
								<td id="n_zonas_10_120_med" class="text-center"></td>
								<td></td>
							</tr>
						</thead>
					</table>	
						
					</div>
				 <div class="col-sm-12 col-md-12 col-lg-12">
					<div class="spinner-border text-info spinner_vencimientos_2200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					<table class="table table-sm table_vencimientos_2200 table-bordered">
						<thead>
							<tr>
								<th colspan="4">BOGOTA</th>
							</tr>
							<tr>
								<th></th>
								<th>VALOR</th>
								<th>CANTIDAD</th>
								<th>PARTICIPACION</th>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR</td>
								<td id="vlr_clientes_61_120_bog"></td>
								<td id="n_clientes_61_120_bog" class="text-center"></td>
								<td></td>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR</td>
								<td id="vlr_clientes_m_120_bog"></td>
								<td id="n_clientes_m_120_bog" class="text-center"></td>
								<td></td>
							</tr>						
							<tr>
								<td>CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS</td>
								<td id="vlr_zonas_10_120_bog"></td>
								<td id="n_zonas_10_120_bog" class="text-center"></td>
								<td></td>
							</tr>
						</thead>
					</table>
						
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
					
					<div class="spinner-border text-info spinner_vencimientos_2300"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						
					<table class="table table-sm table_vencimientos_2300 table-bordered">
						<thead>
							<tr>
								<th colspan="4">CALI</th>
							</tr>
							<tr>
								<th></th>
								<th>VALOR</th>
								<th>CANTIDAD</th>
								<th>PARTICIPACION</th>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR</td>
								<td id="vlr_clientes_61_120_cal"></td>
								<td id="n_clientes_61_120_cal" class="text-center"></td>
								<td></td>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR</td>
								<td id="vlr_clientes_m_120_cal"></td>
								<td id="n_clientes_m_120_cal" class="text-center"></td>
								<td></td>
							</tr>						
							<tr>
								<td>CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS</td>
								<td id="vlr_zonas_10_120_cal"></td>
								<td id="n_zonas_10_120_cal" class="text-center"></td>
								<td></td>
							</tr>
						</thead>
					 </table>
					</div>
					
					<div class="col-sm-12 col-md-12 col-lg-12">
					
					<div class="spinner-border text-info spinner_vencimientos_2400"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						
					<table class="table table-sm table_vencimientos_2400 table-bordered">
						<thead>
							<tr>
								<th colspan="4">BARRANQUILLA</th>
							</tr>
							<tr>
								<th></th>
								<th>VALOR</th>
								<th>CANTIDAD</th>
								<th>PARTICIPACION</th>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR</td>
								<td id="vlr_clientes_61_120_bar"></td>
								<td id="n_clientes_61_120_bar" class="text-center"></td>
								<td></td>
							</tr>
							<tr>
								<td>CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR</td>
								<td id="vlr_clientes_m_120_bar"></td>
								<td id="n_clientes_m_120_bar" class="text-center"></td>
								<td></td>
							</tr>						
							<tr>
								<td>CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS</td>
								<td id="vlr_zonas_10_120_bar"></td>
								<td id="n_zonas_10_120_bar" class="text-center"></td>
								<td></td>
							</tr>
						</thead>
					 </table>
					</div>					
					
				</div>
			</td>
		</tr>
		<tr>
			<td><div class="alert alert-warning p2 text-center"><b>CUPOS</b></div></td>
			<td><div class="alert alert-info p2 text-center"><b>CUPOS</b></div></td>
		</tr>
		<tr>
			<td valign="top">
				
				<div class="row">
					
					<div class="col-sm-12 col-md-12 col-lg-6">
					
						 <div class="spinner-border text-info spinner_cupos_1100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_cupos_1100 table-bordered" width="100%">
							<thead>
								<tr>
									<th>MONTERIA</th>
									<th>VALOR</th>
									<th>PART</th>
								</tr>
							</thead>
							<tr>
								<td>VALOR CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_total_mont"></td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR CUPOS UTILIZADOS</td>
								<td id="vlr_cupos_utilizado_mont"></td>
								<td id="part_cupos_utilizados_mont"></td>
							</tr>
							<tr>
								<td>VALOR SOBRECUPOS</td>
								<td id="vlr_cupos_sobrecupo_mont"></td>
								<td id="part_cupos_sobrecupo_mont"></td>
							</tr>
							<tr>
								<td>VALOR DISPONIBLE</td>
								<td id="vlr_cupos_disponible_mont"></td>
								<td id="part_cupos_disponible_mont"></td>
							</tr>
						</table>					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-6">
						<div class="spinner-border text-info spinner_cupos_1200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
								
						<table class="table table-sm table_cupos_1200 table-bordered" width="100%">
							<thead>
								<tr>
									<th>CARTAGENA</th>
									<th>VALOR</th>
									<th>PART</th>
								</tr>
							</thead>
							<tr>
								<td>VALOR CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_total_cart"></td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR CUPOS UTILIZADOS</td>
								<td id="vlr_cupos_utilizado_cart"></td>
								<td id="part_cupos_utilizados_cart"></td>
							</tr>
							<tr>
								<td>VALOR SOBRECUPOS</td>
								<td id="vlr_cupos_sobrecupo_cart"></td>
								<td id="part_cupos_sobrecupo_cart"></td>
							</tr>
							<tr>
								<td>VALOR DISPONIBLE</td>
								<td id="vlr_cupos_disponible_cart"></td>
								<td id="part_cupos_disponible_cart"></td>
							</tr>
						</table>
					
					</div>
				
				</div>	
			</td>
			<td valign="top">
			
				<div class="row">
				
					<div class="col-sm-12 col-md-12 col-lg-6">

					<div class="spinner-border text-info spinner_cupos_2100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					<table class="table table-sm table_cupos_2100 table-bordered" width="100%">
						<thead>
							<tr>
								<th>MEDELLIN</th>
								<th>VALOR</th>
								<th>PART</th>
							</tr>
						</thead>
						<tr>
							<td>VALOR CUPOS AUTORIZADOS</td>
							<td id="vlr_cupos_total_med"></td>
							<td></td>
						</tr>
						<tr>
							<td>VALOR CUPOS UTILIZADOS</td>
							<td id="vlr_cupos_utilizado_med"></td>
							<td id="part_cupos_utilizados_med"></td>
						</tr>
						<tr>
							<td>VALOR SOBRECUPOS</td>
							<td id="vlr_cupos_sobrecupo_med"></td>
							<td id="part_cupos_sobrecupos_med"></td>
						</tr>
						<tr>
							<td>VALOR DISPONIBLE</td>
							<td id="vlr_cupos_disponible_med"></td>
							<td id="part_cupos_disponible_med"></td>
						</tr>
					</table>	
					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-6">
					
						<div class="spinner-border text-info spinner_cupos_2200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div> 
						<table class="table table-sm table_cupos_2200 table-bordered" width="100%">
							<thead>
								<tr>
									<th>BOGOTA</th>
									<th>VALOR</th>
									<th>PART</th>
								</tr>
							</thead>
							<tr>
								<td>VALOR CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_total_bog"></td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR CUPOS UTILIZADOS</td>
								<td id="vlr_cupos_utilizado_bog"></td>
								<td id="part_cupos_utilizados_bog"></td>
							</tr>
							<tr>
								<td>VALOR SOBRECUPOS</td>
								<td id="vlr_cupos_sobrecupo_bog"></td>
								<td id="part_cupos_sobrecupos_bog"></td>
							</tr>
							<tr>
								<td>VALOR DISPONIBLE</td>
								<td id="vlr_cupos_disponible_bog"></td>
								<td id="part_cupos_disponible_bog"></td>
							</tr>
						</table>						
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">

					 <div class="spinner-border text-info spinner_cupos_2300"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_cupos_2300 table-bordered" width="100%">
							<thead>
								<tr>
									<th>CALI</th>
									<th>VALOR</th>
									<th>PART</th>
								</tr>
							</thead>
							<tr>
								<td>VALOR CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_total_cal"></td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR CUPOS UTILIZADOS</td>
								<td id="vlr_cupos_utilizado_cal"></td>
								<td id="part_cupos_utilizados_cal"></td>
							</tr>
							<tr>
								<td>VALOR SOBRECUPOS</td>
								<td id="vlr_cupos_sobrecupo_cal"></td>
								<td id="part_cupos_sobrecupos_cal"></td>
							</tr>
							<tr>
								<td>VALOR DISPONIBLE</td>
								<td id="vlr_cupos_disponible_cal"></td>
								<td id="part_cupos_disponible_cal"></td>
							</tr>
						</table>					
					</div>
					
					<div class="col-sm-12 col-md-12 col-lg-6">

					<div class="spinner-border text-info spinner_cupos_2400"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
					<table class="table table-sm table_cupos_2400 table-bordered" width="100%">
						<thead>
							<tr>
								<th>BARRANQUILLA</th>
								<th>VALOR</th>
								<th>PART</th>
							</tr>
						</thead>
						<tr>
							<td>VALOR CUPOS AUTORIZADOS</td>
							<td id="vlr_cupos_total_bar"></td>
							<td></td>
						</tr>
						<tr>
							<td>VALOR CUPOS UTILIZADOS</td>
							<td id="vlr_cupos_utilizado_bar"></td>
							<td id="part_cupos_utilizados_bar"></td>
						</tr>
						<tr>
							<td>VALOR SOBRECUPOS</td>
							<td id="vlr_cupos_sobrecupo_bar"></td>
							<td id="part_cupos_sobrecupos_bar"></td>
						</tr>
						<tr>
							<td>VALOR DISPONIBLE</td>
							<td id="vlr_cupos_disponible_bar"></td>
							<td id="part_cupos_disponible_bar"></td>
						</tr>
					</table>	
					
					</div>					
					
				</div>
			
			</td>
		</tr>
		<tr>
			<td> <div class="alert alert-warning p2 text-center"><b>VISITAS</b></div></td>
			<td> <div class="alert alert-info p2 text-center"><b>VISITAS</b></div></td>
		</tr>
		<tr>
			<td valign="top">
				<div class="row">
					
				  <div class="col-sm-12 col-md-12 col-lg-12">

					 <div class="spinner-border text-info spinner_visitas_1100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_visitas_1100 table-bordered" width="100%" >
							<thead>
								<tr>
									<th colspan="2"><b>MONTERIA</b> ( Solo tipo programdas presenciales)</th>
								</tr>
							</thead>
							<tr>
								<td>CANTIDAD DE VISITAS A CLIENTES</td>
								<td id="cant_visitas_clientes_mont">
								
									<table class="table table-sm">
										<thead>
											<tr>
												<th>C=Contactados</th>
												<th>V=Gestionados</th>
												<th>Programados</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td id="cant_visitas_clientes_mont_c"></td>
												<td id="cant_visitas_clientes_mont_v"></td>
												<td id="cant_visitas_clientes_mont_p"></td>
											</tr>
										</tbody>	
										
									</table>
								</td>
							</tr>
							<tr>
								<td>CANTIDAD DE ZONAS VISITADAS</td>
								<td id="cant_visitas_zonas_mont"></td>
							</tr>
							<tr>
								<td>AUDITORIA TOTAL A ZONAS</td>
								<td></td>
							</tr>
						</table>

					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">

						 <div class="spinner-border text-info spinner_visitas_1200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_visitas_1200 table-bordered" width="100%" >
							<thead>
								<tr>
									<th colspan="2"><b>CARTAGENA</b> ( Solo tipo programdas presenciales)</th>
								</tr>
							</thead>
							<tr>
								<td>CANTIDAD DE VISITAS A CLIENTES</td>
								<td >
									<table class="table table-sm">
										<thead>
											<tr>
												<th>C=Contactados</th>
												<th>V=Gestionados</th>
												<th>Programados</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td id="cant_visitas_clientes_cart_c"></td>
												<td id="cant_visitas_clientes_cart_v"></td>
												<td id="cant_visitas_clientes_cart_p"></td>
											</tr>
										</tbody>	
										
									</table>
								</td>
							</tr>
							<tr>
								<td>CANTIDAD DE ZONAS VISITADAS</td>
								<td id="cant_visitas_zonas_cart"></td>
							</tr>
							<tr>
								<td>AUDITORIA TOTAL A ZONAS</td>
								<td></td>
							</tr>
						</table>
					</div>					
					
				</div>
			</td>
			<td valign="top">
					<!--  VISITAS 2000 -->
				<div class="row">
					
					<div class="col-sm-12 col-md-12 col-lg-6">
						 <div class="spinner-border text-info spinner_visitas_2100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_visitas_2100 table-bordered" width="100%" >
							<thead>
								<tr>
									<th colspan="2">MEDELLIN</th>
								</tr>
							</thead>
							<tr>
								<td>CANTIDAD DE VISITAS A CLIENTES</td>
								<td >
									<table class="table table-sm">
										<thead>
											<tr>
												<th>C=Contactados</th>
												<th>V=Gestionados</th>
												<th>Programados</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td id="cant_visitas_clientes_med_c"></td>
												<td id="cant_visitas_clientes_med_v"></td>
												<td id="cant_visitas_clientes_med_p"></td>
											</tr>
										</tbody>	
										
									</table>
								</td>
							</tr>
							<tr>
								<td>CANTIDAD DE ZONAS VISITADAS</td>
								<td id="cant_visitas_zonas_med"></td>
							</tr>
							<tr>
								<td>AUDITORIA TOTAL A ZONAS</td>
								<td></td>
							</tr>
						</table>					
					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-6">
						 <div class="spinner-border text-info spinner_visitas_2200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_visitas_2200 table-bordered" >
							<thead>
								<tr>
									<th colspan="2">BOGOTA</th>
								</tr>
							</thead>
							<tr>
								<td>CANTIDAD DE VISITAS A CLIENTES</td>
								<td >
								
									<table class="table table-sm">
										<thead>
											<tr>
												<th>C=Contactados</th>
												<th>V=Gestionados</th>
												<th>Programados</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td id="cant_visitas_clientes_bog_c"></td>
												<td id="cant_visitas_clientes_bog_v"></td>
												<td id="cant_visitas_clientes_bog_p"></td>
											</tr>
										</tbody>	
										
									</table>
								
								</td>
							</tr>
							<tr>
								<td>CANTIDAD DE ZONAS VISITADAS</td>
								<td  id="cant_visitas_zonas_bog"></td>
							</tr>
							<tr>
								<td>AUDITORIA TOTAL A ZONAS</td>
								<td></td>
							</tr>
						</table>					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-6">
					
						 <div class="spinner-border text-info spinner_visitas_2300"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_visitas_2300 table-bordered" >
							<thead>
								<tr>
									<th colspan="2">CALI</th>
								</tr>
							</thead>
							<tr>
								<td>CANTIDAD DE VISITAS A CLIENTES</td>
								<td >
								
									<table class="table table-sm">
										<thead>
											<tr>
												<th>C=Contactados</th>
												<th>V=Gestionados</th>
												<th>Programados</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td id="cant_visitas_clientes_cal_c"></td>
												<td id="cant_visitas_clientes_cal_v"></td>
												<td id="cant_visitas_clientes_cal_p"></td>
											</tr>
										</tbody>	
										
									</table>								
								</td>
							</tr>
							<tr>
								<td>CANTIDAD DE ZONAS VISITADAS</td>
								<td id="cant_visitas_zonas_cal"></td>
							</tr>
							<tr>
								<td>AUDITORIA TOTAL A ZONAS</td>
								<td></td>
							</tr>
						</table>						
					</div>
					
				  <div class="col-sm-12 col-md-12 col-lg-6">

					 <div class="spinner-border text-info spinner_visitas_2400"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_visitas_2400 table-bordered" width="100%" >
							<thead>
								<tr>
									<th colspan="2">BARRANQUILLA</th>
								</tr>
							</thead>
							<tr>
								<td>CANTIDAD DE VISITAS A CLIENTES</td>
								<td id="cant_visitas_clientes_bar">
								
									<table class="table table-sm">
										<thead>
											<tr>
												<th>C=Contactados</th>
												<th>V=Gestionados</th>
												<th>Programados</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td id="cant_visitas_clientes_bar_c"></td>
												<td id="cant_visitas_clientes_bar_v"></td>
												<td id="cant_visitas_clientes_bar_p"></td>
											</tr>
										</tbody>	
										
									</table>									
								</td>
							</tr>
							<tr>
								<td>CANTIDAD DE ZONAS VISITADAS</td>
								<td id="cant_visitas_zonas_bar"></td>
							</tr>
							<tr>
								<td>AUDITORIA TOTAL A ZONAS</td>
								<td></td>
							</tr>
						</table>

					</div>
					
				</div>
			</td>
		</tr>
		<tr>
			<td><div class="alert alert-warning p2 text-center"><b>CLIENTES NUEVOS</b></div></td>
			<td><div class="alert alert-info p2 text-center"><b>CLIENTES NUEVOS</b></div></td>
		</tr>
		<tr>
			<td valign="top">
				
				<div class="row">
					
					<div class="col-sm-12 col-md-12 col-lg-12">
						
						 <div class="spinner-border text-info spinner_nuevos_1100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

						<table class="table table-sm table_nuevos_1100" style="width: 100%">
							<thead class="alert-warning">
								<tr>
									<th colspan="3">MONTERIA</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>CANTIDAD</td>
								<td>PARTICIPACIÓN</td>
							</tr>
							<tr>
								<td>CANT SOLICITUDES RECIBIDAS</td>
								<td id="cant_sol_recibidas_mont"></td>
								<td id="part_sol_recibidas_mont" class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE CLIENTES APROBADOS</td>
								<td id="cant_sol_aprobadas_mont"></td>
								<td id="part_sol_aprobadas_mont"  class="text-center"></td>
							</tr>
							<tr>
								<td>VALOR DE CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_aprobados_mont"></td>
								<td ></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES APLAZADAS</td>
								<td id="cant_sol_aplazadas_mont"></td>
								<td id="part_sol_aplazadas_mont"  class="text-center"></td>
							</tr>
						</table>
						
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
						
			
						 <div class="spinner-border text-info spinner_nuevos_1200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

						<table class="table table-sm table_nuevos_1200"  style="width: 100%">
							<thead class="alert-warning">
								<tr>
									<th colspan="3" >CARTAGENA</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>CANTIDAD</td>
								<td>PARTICIPACIÓN</td>
							</tr>
							<tr>
								<td>CANT SOLICITUDES RECIBIDAS</td>
								<td id="cant_sol_recibidas_cart" class="text-center"></td>
								<td id="part_sol_recibidas_cart"  class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE CLIENTES APROBADOS</td>
								<td id="cant_sol_aprobadas_cart" class="text-center"></td>
								<td id="part_sol_aprobadas_cart"  class="text-center"></td>
							</tr>
							<tr>
								<td>VALOR DE CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_aprobados_cart"></td>
								<td ></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES RECHAZADAS</td>
								<td id="cant_sol_rechazadas_cart" class="text-center"></td>
								<td id="part_sol_rechazadas_cart"  class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES APLAZADAS</td>
								<td id="cant_sol_aplazadas_cart" class="text-center"></td>
								<td id="part_sol_aplazadas_cart"  class="text-center"></td>
							</tr>
						</table>
						
					</div>
					
				</div>
			
			</td>
			<td>
			
				<div class="row">
				
					<div class="col-sm-12 col-md-12 col-lg-12">

						 <div class="spinner-border text-info spinner_nuevos_2100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

						<table class="table table-sm table_nuevos_2100"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="3">MEDELLIN</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>CANTIDAD</td>
								<td>PARTICIPACIÓN</td>
							</tr>
							<tr>
								<td>CANT SOLICITUDES RECIBIDAS</td>
								<td id="cant_sol_recibidas_med" class="text-center"></td>
								<td id="part_sol_recibidas_med"  class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE CLIENTES APROBADOS</td>
								<td id="cant_sol_aprobadas_med" class="text-center"></td>
								<td id="part_sol_aprobadas_med"  class="text-center"></td>
							</tr>
							<tr>
								<td>VALOR DE CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_aprobados_med"></td>
								<td ></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES RECHAZADAS</td>
								<td id="cant_sol_rechazadas_med" class="text-center"></td>
								<td id="part_sol_rechazadas_med"  class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES APLAZADAS</td>
								<td id="cant_sol_aplazadas_med" class="text-center"></td>
								<td id="part_sol_aplazadas_med"  class="text-center"></td>
							</tr>
						</table>					

					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">

					 <div class="spinner-border text-info spinner_nuevos_2200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

					<table class="table table-sm table_nuevos_2200"  style="width: 100%">
						<thead>
							<tr>
								<th colspan="3">BOGOTA</th>
							</tr>
						</thead>
						<tr>
							<td></td>
							<td>CANTIDAD</td>
							<td>PARTICIPACIÓN</td>
						</tr>
						<tr>
							<td>CANT SOLICITUDES RECIBIDAS</td>
							<td id="cant_sol_recibidas_bog" class="text-center"></td>
							<td id="part_sol_recibidas_bog" class="text-center"></td>
						</tr>
						<tr>
							<td>CANT DE CLIENTES APROBADOS</td>
							<td id="cant_sol_aprobadas_bog"  class="text-center"></td>
							<td id="part_sol_aprobadas_bog"  class="text-center"></td>
						</tr>
						<tr>
							<td>VALOR DE CUPOS AUTORIZADOS</td>
							<td id="vlr_cupos_aprobados_bog"></td>
							<td ></td>
						</tr>
						<tr>
							<td>CANT DE SOLICITUDES RECHAZADAS</td>
							<td id="cant_sol_rechazadas_bog" class="text-center"></td>
							<td id="part_sol_rechazadas_bog" class="text-center"></td>
						</tr>
						<tr>
							<td>CANT DE SOLICITUDES APLAZADAS</td>
							<td id="cant_sol_aplazadas_bog" class="text-center"></td>
							<td id="part_sol_aplazadas_bog" class="text-center"></td>
						</tr>
					</table>
					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
					
						 <div class="spinner-border text-info spinner_nuevos_2300"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

						<table class="table table-sm table_nuevos_2300"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="3">CALI</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>CANTIDAD</td>
								<td>PARTICIPACIÓN</td>
							</tr>
							<tr>
								<td>CANT SOLICITUDES RECIBIDAS</td>
								<td id="cant_sol_recibidas_cal" class="text-center"></td>
								<td id="part_sol_recibidas_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE CLIENTES APROBADOS</td>
								<td id="cant_sol_aprobadas_cal" class="text-center"></td>
								<td id="part_sol_aprobadas_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>VALOR DE CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_aprobados_cal"></td>
								<td ></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES RECHAZADAS</td>
								<td id="cant_sol_rechazadas_cal" class="text-center"></td>
								<td id="part_sol_rechazadas_cal" class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES APLAZADAS</td>
								<td id="cant_sol_aplazadas_cal" class="text-center"></td>
								<td id="part_sol_aplazadas_cal" class="text-center"></td>
							</tr>
						</table>					
					</div>
					
					<div class="col-sm-12 col-md-12 col-lg-12">

						 <div class="spinner-border text-info spinner_nuevos_2400"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

						<table class="table table-sm table_nuevos_2400"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="3">MEDELLIN</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>CANTIDAD</td>
								<td>PARTICIPACIÓN</td>
							</tr>
							<tr>
								<td>CANT SOLICITUDES RECIBIDAS</td>
								<td id="cant_sol_recibidas_bar" class="text-center"></td>
								<td id="part_sol_recibidas_bar"  class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE CLIENTES APROBADOS</td>
								<td id="cant_sol_aprobadas_bar" class="text-center"></td>
								<td id="part_sol_aprobadas_bar"  class="text-center"></td>
							</tr>
							<tr>
								<td>VALOR DE CUPOS AUTORIZADOS</td>
								<td id="vlr_cupos_aprobados_bar"></td>
								<td ></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES RECHAZADAS</td>
								<td id="cant_sol_rechazadas_bar" class="text-center"></td>
								<td id="part_sol_rechazadas_bar"  class="text-center"></td>
							</tr>
							<tr>
								<td>CANT DE SOLICITUDES APLAZADAS</td>
								<td id="cant_sol_aplazadas_bar" class="text-center"></td>
								<td id="part_sol_aplazadas_bar"  class="text-center"></td>
							</tr>
						</table>					

					</div>
					
				</div>
			
			</td>
		</tr>
	<!--	<tr style="display: none">
			<td><div class="alert alert-warning p2 text-center"><b>JURIDICA</b></div></td>
			<td><div class="alert alert-info p2 text-center"><b>JURIDICA</b></div></td>
		</tr>
		<tr style="display: none"> 
			<td valign="top">
			
				<div class="row">
					<div class="col-sm-12 col-md-12 col-lg-12">

						<div class="spinner-border text-info spinner_juridica_1100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_juridica_1100 table-bordered"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="2">MONTERIA</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>VALOR</td>
							</tr>
							<tr>
								<td>VALOR ENVIADO A JURIDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECUPERADO DE JURÍDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR TOTAL EN JURIDICO - ACUMULADO AÑO</td>
								<td></td>
							</tr>
							<tr>
								<td colspan="2"></td>
							</tr>
							<tr>
								<td>VALOR TOTAL ACUMULADOS ACUERDOS DE PAGO ACTIVOS </td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR ACUERDOS POR RECAUDAR MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECAUDADO ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR INCUMPLIMIENTO DE ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
						</table>
						
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="spinner-border text-info spinner_juridica_1200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_juridica_1200 table-bordered"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="2">MONTERIA</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>VALOR</td>
							</tr>
							<tr>
								<td>VALOR ENVIADO A JURIDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECUPERADO DE JURÍDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR TOTAL EN JURIDICO - ACUMULADO AÑO</td>
								<td></td>
							</tr>
							<tr>
								<td colspan="2"></td>
							</tr>
							<tr>
								<td>VALOR TOTAL ACUMULADOS ACUERDOS DE PAGO ACTIVOS </td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR ACUERDOS POR RECAUDAR MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECAUDADO ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR INCUMPLIMIENTO DE ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
						</table>					
					</div>
				</div>
			</td>
			<td>
			
				<div class="row">
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="spinner-border text-info spinner_juridica_2100"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_juridica_2100 table-bordered"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="2">MEDELLIN</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>VALOR</td>
							</tr>
							<tr>
								<td>VALOR ENVIADO A JURIDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECUPERADO DE JURÍDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR TOTAL EN JURIDICO - ACUMULADO AÑO</td>
								<td></td>
							</tr>
							<tr>
								<td colspan="2"></td>
							</tr>
							<tr>
								<td>VALOR TOTAL ACUMULADOS ACUERDOS DE PAGO ACTIVOS </td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR ACUERDOS POR RECAUDAR MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECAUDADO ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR INCUMPLIMIENTO DE ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
						</table>						
					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="spinner-border text-info spinner_juridica_2200"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_juridica_2200 table-bordered"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="2">BOGOTA</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>VALOR</td>
							</tr>
							<tr>
								<td>VALOR ENVIADO A JURIDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECUPERADO DE JURÍDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR TOTAL EN JURIDICO - ACUMULADO AÑO</td>
								<td></td>
							</tr>
							<tr>
								<td colspan="2"></td>
							</tr>
							<tr>
								<td>VALOR TOTAL ACUMULADOS ACUERDOS DE PAGO ACTIVOS </td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR ACUERDOS POR RECAUDAR MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECAUDADO ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR INCUMPLIMIENTO DE ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
						</table>					
					
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="spinner-border text-info spinner_juridica_2300"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_juridica_2300 table-bordered"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="2">CALI</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>VALOR</td>
							</tr>
							<tr>
								<td>VALOR ENVIADO A JURIDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECUPERADO DE JURÍDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR TOTAL EN JURIDICO - ACUMULADO AÑO</td>
								<td></td>
							</tr>
							<tr>
								<td colspan="2"></td>
							</tr>
							<tr>
								<td>VALOR TOTAL ACUMULADOS ACUERDOS DE PAGO ACTIVOS </td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR ACUERDOS POR RECAUDAR MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECAUDADO ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR INCUMPLIMIENTO DE ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
						</table>					
					
					</div>
					
					
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="spinner-border text-info spinner_juridica_2400"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
						<table class="table table-sm table_juridica_2400 table-bordered"  style="width: 100%">
							<thead>
								<tr>
									<th colspan="2">BARRANQUILLA</th>
								</tr>
							</thead>
							<tr>
								<td></td>
								<td>VALOR</td>
							</tr>
							<tr>
								<td>VALOR ENVIADO A JURIDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECUPERADO DE JURÍDICO EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR TOTAL EN JURIDICO - ACUMULADO AÑO</td>
								<td></td>
							</tr>
							<tr>
								<td colspan="2"></td>
							</tr>
							<tr>
								<td>VALOR TOTAL ACUMULADOS ACUERDOS DE PAGO ACTIVOS </td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR ACUERDOS POR RECAUDAR MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR RECAUDADO ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
							<tr>
								<td>VALOR INCUMPLIMIENTO DE ACUERDOS EN EL MES</td>
								<td></td>
							</tr>
						</table>						
					
					</div>					
				</div>
			</td>
		</tr>-->
</table>
 	

<script
  src="https://code.jquery.com/jquery-3.6.1.js"
  integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
  crossorigin="anonymous"></script>	
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<script type="text/javascript" src="../lib/js/funciones.js"></script>
<script src="../controllers/comparativoIndCartera2.js?<?php echo rand(); ?>"></script>
</body>
</html>
