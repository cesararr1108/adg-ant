<?php
require('../models/funciones.php');
$sql=" Select   
 	                cartera.MANDT, 
 	                cartera.BELNR, 
 	                cartera.BUZEI, 
 	                cartera.BUKRS,
 	                cartera.GJAHR, 
 	                cartera.H_BUDAT,
 	                cartera.H_BLDAT,
 	                cartera.H_BLART,
					cartera.ZBD2T,
					cartera.ZBD1T,
					cartera.VBELN,
					cartera.AUGBL,
					cartera.AUGDT,
					cartera.AUGCP,
					cartera.ZFBDT,
					cartera.WAERS,
					cartera.SGTXT,
					cartera.KUNNR,
					cartera.BKTXT,
					cartera.SHKZG,
					cartera.DMBTR,
					cartera.WRBTR,
					cartera.VALOR_SIGNO, 
					'K4' as VARIT,
/* datos del cliente comercial*/
					cliente.VKORG,
					cliente.VTWEG,
					cliente.SPART,
					cliente.BZIRK,
					cliente.KDGRP,
					cliente.VKBUR,
					cliente.KVGR1,
					cliente.KVGR2,
					cliente.PLTYP,
					cliente.ZTERM,
/* datos de cuenta contable*/					
					cartera.hkont, 'PUC' as KTOPL, VENCI, 
					case when 
						DAYS_BETWEEN (VENCI,now()) < 0 
					 then
					 	0
					 else
						DAYS_BETWEEN (VENCI,now())
					end as DIAS_MORA,					
/* Datos de FActura */
					Factura.NETWR,
					Factura.MWSBK
				 from ".'"'."_SYS_BIC".'"'.".".'"'."BI-Reporting/AV_CARTERA".'"'." as cartera
				 left join ".'"'."_SYS_BIC".'".'.'"'."BI-Reporting/ATV_CUSTOMERSALES".'"'." as cliente on (cartera.KUNNR = cliente.KUNNR and 
				                                                                      cartera.BUKRS = cliente.BUKRS)
				 left join ".'"'."SAPABAP1".'"."'."VBRK".'"'." as Factura on ( cartera.VBELN = Factura.VBELN)
				 where 
				   H_BLART IN('RV','SI','DZ','AB','DG','ND','NC','DA','NO','SA') ";


$result=generarArrayHana($sql);
echo  json_encode($result);