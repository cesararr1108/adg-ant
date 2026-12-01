<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
     case 'USUARIO':{
		$sql = "SELECT 
					U.ID,
					U.LOGIN,
					upper(U.NOMBRES+' '+U.APELLIDOS+'->'+T.NOMBRES) AS NOMBRES
					 
				FROM T_USUARIOS U
				INNER JOIN T_TERCEROS T ON U.IDENTIFICACION_PROVEEDOR = T.NIT
				WHERE";
				switch($_SESSION["ses_RolesId"]){
					case '14':{$sql .=" U.ID =".$_SESSION["ses_Id"]." AND";}break;//VENTAS EXTERNAS
					case '11':{$sql .=" U.ID =".$_SESSION["ses_Id"]." AND";}break;//TRANSF. INTERNAS
					default  :{$sql .=" U.ID_DPTO IN(14,11) AND";}break;
				}
				$sql.=" U.ORGANIZACION_VENTA = '2000' AND U.ESTADO ='A' ORDER BY NOMBRES";
		//echo $sql;
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
	case 'VENTAS':{
		/*$sql ="select 
				p.numero,
				p.numero_sap,
				t.nombres as cliente,
				t.razon_comercial as razon,
				p.valor_total,
				isnull(f.numero_factura,0) as  numero_factura
				from t_pedidos_tmp p 
				inner join t_terceros t on t.codigo_sap = p.codigo_sap
				left join t_pedidos_factura f on f.numero_pedido = p.numero_sap
				where 
				p.usuario ='".$_POST['login']."' and 
				cast(p.fecha_pedido as date) between '20170429' and '20170531'";*/
		$sql ="select 
				p.numero,
				p.numero_sap,
				t.nombres as cliente,
				t.razon_comercial as razon,
				p.valor_total,
				numero_factura = ISNULL((select top 1 f.numero_factura from t_pedidos_factura f where f.numero_pedido = p.numero_sap),0)
				from t_pedidos_tmp p 
				inner join t_terceros t on t.codigo_sap = p.codigo_sap
				where 
				p.usuario ='".$_POST['login']."' and 
				cast(p.fecha_pedido as date) between '20170429' and '20170531'";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
}
